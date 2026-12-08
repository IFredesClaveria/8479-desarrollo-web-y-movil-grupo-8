from fastapi import FastAPI, APIRouter, Depends, Header, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import hmac
import httpx
import sys
import os
from pymongo import MongoClient

sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from models import OrderItem, OrderCreate, OrderStatusUpdate, OrderOut

app = FastAPI(
    title="Taquería El Mariachi - Microservicio Orders & Despacho",
    description="Subsistema de Control de Pedidos, Cálculo de Totales y Seguimiento de Despacho",
    version="1.0.0",
    redirect_slashes=False
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

MONGO_URI = os.getenv("MONGO_URI", "mongodb://mariachi-mongodb:27017")
DB_NAME = os.getenv("MONGO_DB_NAME", "mariachi_db")
INVENTORY_URL = os.getenv("INVENTORY_URL", "http://inventory-service:8002")

client = MongoClient(MONGO_URI)
db = client[DB_NAME]
orders_collection = db["orders"]
orders_collection.create_index("id", unique=True)

GATEWAY_INTERNAL_SECRET = os.getenv("GATEWAY_INTERNAL_SECRET")
if not GATEWAY_INTERNAL_SECRET:
    raise RuntimeError("La variable de entorno requerida 'GATEWAY_INTERNAL_SECRET' no está configurada.")


def verify_gateway_secret(
    x_gateway_secret: Optional[str] = Header(None, alias="X-Gateway-Secret")
):
    if not x_gateway_secret or not hmac.compare_digest(x_gateway_secret, GATEWAY_INTERNAL_SECRET):
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="Acceso directo no autorizado: secreto de Gateway inválido o faltante."
        )


def _is_owner(order_client_id: str, x_user_id: Optional[str], x_client_id: Optional[str]) -> bool:
    valid_ids = {i for i in (x_user_id, x_client_id) if i}
    return order_client_id in valid_ids


router = APIRouter(dependencies=[Depends(verify_gateway_secret)])

@app.get("/")
def health_check():
    total = orders_collection.count_documents({})
    return {
        "service": "orders",
        "status": "healthy",
        "total_orders": total
    }

# SVC-ORD-01: POST /api/v1/orders
@router.post("/api/v1/orders", status_code=status.HTTP_201_CREATED)
def create_order(
    payload: OrderCreate,
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
    x_correlation_id: Optional[str] = Header(None, alias="X-Correlation-ID"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    if x_user_role == "cliente" and not _is_owner(payload.client_id, x_user_id, x_client_id):
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="No puede crear pedidos a nombre de otro cliente.")
    if not payload.items:
        raise HTTPException(status_code=status.HTTP_400_BAD_REQUEST, detail="El pedido debe contener al menos 1 ítem.")

    # 1. Consultar precios oficiales y reservar stock vía contrato HTTP con inventory-service
    internal_headers = {"X-Gateway-Secret": GATEWAY_INTERNAL_SECRET}
    if x_correlation_id:
        internal_headers["X-Correlation-ID"] = x_correlation_id

    reserve_payload = {
        "items": [{"product_id": it.product_id, "cantidad": it.cantidad} for it in payload.items]
    }
    try:
        with httpx.Client(timeout=5.0) as http_client:
            inv_resp = http_client.post(
                f"{INVENTORY_URL}/api/v1/inventory/internal/reserve-stock",
                json=reserve_payload,
                headers=internal_headers,
            )
    except httpx.RequestError:
        raise HTTPException(
            status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
            detail="Servicio de inventario temporalmente no disponible para validar stock.",
        )

    if inv_resp.status_code != status.HTTP_200_OK:
        try:
            err_detail = inv_resp.json().get("detail", "Error al validar stock en inventario.")
        except Exception:
            err_detail = "Error al validar stock en inventario."
        raise HTTPException(status_code=inv_resp.status_code, detail=err_detail)

    resolved_items = inv_resp.json().get("data", [])

    # 2. Calcular precios y total exclusivamente en el servidor
    items_list = []
    total = 0.0
    for idx, it in enumerate(payload.items):
        official = resolved_items[idx]
        official_price = float(official["precio_oficial"])
        # Para productos estándar usamos el precio oficial del catálogo;
        # para personalizados (_custom_) nunca aceptamos un precio menor al base oficial.
        if "_custom_" in it.product_id and it.precio_unitario is not None:
            unit_price = max(official_price, float(it.precio_unitario))
            item_name = it.nombre or official["nombre"]
        else:
            unit_price = official_price
            item_name = official["nombre"]

        total += it.cantidad * unit_price
        items_list.append({
            "product_id": it.product_id,
            "nombre": item_name,
            "cantidad": it.cantidad,
            "precio_unitario": unit_price,
        })

    count_existing = orders_collection.count_documents({})
    new_num = count_existing + 1040 + 1
    order_id = f"MAR-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    cliente_nombre = getattr(payload, "cliente_nombre", None) or f"Cliente {payload.client_id}"

    new_order = {
        "id": order_id,
        "client_id": payload.client_id,
        "cliente_nombre": cliente_nombre,
        "direccion_despacho": payload.direccion_despacho,
        "total": total,
        "estado": "en_preparacion",
        "motivo_anulacion": None,
        "created_at": now_iso,
        "items": items_list,
    }

    try:
        orders_collection.insert_one(new_order)
    except Exception:
        # Compensación: si falla persistir el pedido, liberar el stock reservado
        try:
            with httpx.Client(timeout=5.0) as http_client:
                http_client.post(
                    f"{INVENTORY_URL}/api/v1/inventory/internal/release-stock",
                    json=reserve_payload,
                    headers=internal_headers,
                )
        except httpx.RequestError:
            pass
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail="No se pudo registrar el pedido.",
        )

    return {
        "status": "success",
        "message": "Pedido registrado exitosamente y stock reservado",
        "data": {
            "order_id": order_id,
            "client_id": payload.client_id,
            "total": total,
            "estado": "en_preparacion",
            "created_at": now_iso,
        },
    }


# SVC-ORD-02: GET /api/v1/orders/{id}
@router.get("/api/v1/orders/{id}", status_code=status.HTTP_200_OK)
def get_order_by_id(
    id: str,
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    order = orders_collection.find_one({"id": id}, {"_id": 0})
    if not order:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Pedido con ID '{id}' no encontrado.")
    if x_user_role == "cliente" and not _is_owner(order.get("client_id", ""), x_user_id, x_client_id):
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="No tiene permiso para consultar un pedido ajeno.")
    return {
        "status": "success",
        "data": order
    }


# SVC-ORD-03: GET /api/v1/orders
@router.get("/api/v1/orders", status_code=status.HTTP_200_OK)
def list_orders(
    status_filter: Optional[str] = Query(None, alias="status"),
    client_id: Optional[str] = Query(None),
    page: int = Query(1, ge=1),
    limit: int = Query(10, ge=1, le=100),
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    query = {}
    if status_filter and status_filter.lower() != "todos":
        query["estado"] = status_filter.lower()
    if x_user_role == "cliente":
        if client_id and not _is_owner(client_id, x_user_id, x_client_id):
            raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="No tiene permiso para listar pedidos de otro cliente.")
        query["client_id"] = client_id or x_client_id or x_user_id
    elif x_user_role in {"admin", "cajero", "despacho"}:
        if client_id:
            query["client_id"] = client_id
    else:
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Rol sin permiso para consultar pedidos.")
    
    total_matching = orders_collection.count_documents(query)
    skip = (page - 1) * limit
    
    cursor = orders_collection.find(query, {"_id": 0}).sort("created_at", -1).skip(skip).limit(limit)
    orders_list = list(cursor)
    
    return {
        "status": "success",
        "total_orders": total_matching,
        "page": page,
        "limit": limit,
        "data": orders_list
    }


# SVC-ORD-04: PUT /api/v1/orders/{id}/status
@router.put("/api/v1/orders/{id}/status", status_code=status.HTTP_200_OK)
def update_order_status(
    id: str,
    payload: OrderStatusUpdate,
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
    x_correlation_id: Optional[str] = Header(None, alias="X-Correlation-ID"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    order = orders_collection.find_one({"id": id}, {"_id": 0})
    if not order:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Pedido con ID '{id}' no encontrado.")

    nuevo_estado = payload.estado.strip().lower()
    if nuevo_estado == "cancelado":
        nuevo_estado = "anulado"
    if nuevo_estado not in {"en_preparacion", "en_camino", "entregado", "anulado"}:
        raise HTTPException(status_code=status.HTTP_400_BAD_REQUEST, detail=f"Estado de pedido inválido: '{payload.estado}'.")

    if x_user_role == "cliente":
        if not _is_owner(order.get("client_id", ""), x_user_id, x_client_id):
            raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="No tiene permiso para modificar un pedido ajeno.")
        if nuevo_estado != "anulado":
            raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Un cliente solo puede solicitar la anulación de su pedido.")
        if order.get("estado") != "en_preparacion":
            raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="Solo se pueden anular pedidos que estén 'en_preparacion'.")
    elif x_user_role == "despacho":
        if nuevo_estado not in {"en_preparacion", "en_camino", "entregado"}:
            raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Despacho solo puede actualizar estados de preparación o entrega.")
    elif x_user_role != "admin":
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Rol sin permiso para modificar el estado del pedido.")

    estado_anterior = str(order.get("estado", "")).lower()
    if nuevo_estado == "anulado" and estado_anterior in {"anulado", "cancelado"}:
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El pedido ya se encuentra anulado.")

    # Si se anula el pedido, restaurar stock en inventory-service
    if nuevo_estado == "anulado" and estado_anterior not in {"anulado", "cancelado"}:
        release_payload = {
            "items": [
                {"product_id": it["product_id"], "cantidad": int(it.get("cantidad", 1))}
                for it in order.get("items", [])
            ]
        }
        internal_headers = {"X-Gateway-Secret": GATEWAY_INTERNAL_SECRET}
        if x_correlation_id:
            internal_headers["X-Correlation-ID"] = x_correlation_id
        try:
            with httpx.Client(timeout=5.0) as http_client:
                http_client.post(
                    f"{INVENTORY_URL}/api/v1/inventory/internal/release-stock",
                    json=release_payload,
                    headers=internal_headers,
                )
        except httpx.RequestError:
            raise HTTPException(
                status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
                detail="No se pudo comunicar con inventario para restaurar el stock."
            )

    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    update_fields = {
        "estado": nuevo_estado,
        "updated_at": now_iso
    }
    if payload.motivo_anulacion:
        update_fields["motivo_anulacion"] = payload.motivo_anulacion

    orders_collection.update_one({"id": id}, {"$set": update_fields})
    
    return {
        "status": "success",
        "message": f"Estado del pedido actualizado a '{nuevo_estado}'",
        "data": {
            "order_id": id,
            "estado": nuevo_estado,
            "motivo_anulacion": payload.motivo_anulacion or order.get("motivo_anulacion"),
            "updated_at": now_iso
        }
    }


# Contrato interno (solo red privada con X-Gateway-Secret): registrar resultado de pago
@router.put("/api/v1/orders/internal/{id}/payment", status_code=status.HTTP_200_OK)
def attach_payment_info(id: str, payload: dict):
    order = orders_collection.find_one({"id": id}, {"_id": 0})
    if not order:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Pedido con ID '{id}' no encontrado.")

    now_iso = payload.get("payment_updated_at") or datetime.datetime.now(datetime.timezone.utc).isoformat()
    orders_collection.update_one(
        {"id": id},
        {
            "$set": {
                "payment_id": payload.get("payment_id"),
                "medio_pago": payload.get("medio_pago"),
                "estado_pago": payload.get("estado_pago"),
                "payment_updated_at": now_iso,
            }
        },
    )
    return {"status": "success", "message": "Información de pago vinculada al pedido."}


app.include_router(router)
