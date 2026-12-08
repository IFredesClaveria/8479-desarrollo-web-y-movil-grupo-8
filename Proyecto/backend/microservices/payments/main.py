from fastapi import FastAPI, APIRouter, Depends, Header, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional
import datetime
import hmac
import httpx
import sys
import os
from pymongo import MongoClient

sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from models import PaymentRequest, PaymentOut

app = FastAPI(
    title="Taquería El Mariachi - Microservicio Payments & WebPay",
    description="Subsistema de Procesamiento de Pagos y Comprobantes Monetarios (Evaluación 2)",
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
ORDERS_URL = os.getenv("ORDERS_URL", "http://orders-service:8003")

client = MongoClient(MONGO_URI)
db = client[DB_NAME]
payments_collection = db["payments"]
payments_collection.create_index("payment_id", unique=True)
payments_collection.create_index("order_id")

GATEWAY_INTERNAL_SECRET = os.getenv("GATEWAY_INTERNAL_SECRET")
if not GATEWAY_INTERNAL_SECRET:
    raise RuntimeError("La variable de entorno requerida 'GATEWAY_INTERNAL_SECRET' no está configurada.")

ALLOWED_PAYMENT_METHODS = {"webpay", "efectivo", "servipag", "transferencia"}


def verify_gateway_secret(
    x_gateway_secret: Optional[str] = Header(None, alias="X-Gateway-Secret")
):
    if not x_gateway_secret or not hmac.compare_digest(x_gateway_secret, GATEWAY_INTERNAL_SECRET):
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="Acceso directo no autorizado: secreto de Gateway inválido o faltante."
        )


def _fetch_order_via_contract(
    order_id: str,
    x_user_id: Optional[str],
    x_user_role: Optional[str],
    x_client_id: Optional[str],
    x_correlation_id: Optional[str],
) -> dict:
    headers = {
        "X-Gateway-Secret": GATEWAY_INTERNAL_SECRET,
        "X-User-Role": x_user_role or "",
    }
    if x_user_id:
        headers["X-User-Id"] = x_user_id
    if x_client_id:
        headers["X-Client-Id"] = x_client_id
    if x_correlation_id:
        headers["X-Correlation-ID"] = x_correlation_id

    try:
        with httpx.Client(timeout=5.0) as http_client:
            resp = http_client.get(f"{ORDERS_URL}/api/v1/orders/{order_id}", headers=headers)
    except httpx.RequestError:
        raise HTTPException(
            status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
            detail="Servicio de pedidos temporalmente no disponible para validar el pago."
        )

    if resp.status_code != status.HTTP_200_OK:
        try:
            detail = resp.json().get("detail", "No se pudo validar el pedido.")
        except Exception:
            detail = "No se pudo validar el pedido."
        raise HTTPException(status_code=resp.status_code, detail=detail)

    return resp.json().get("data", {})


router = APIRouter(dependencies=[Depends(verify_gateway_secret)])


@app.get("/")
def health_check():
    total = payments_collection.count_documents({})
    return {
        "service": "payments",
        "status": "healthy",
        "total_payments": total
    }


# SVC-PAY-01: POST /api/v1/payments
@router.post("/api/v1/payments", status_code=status.HTTP_201_CREATED)
def process_payment(
    payload: PaymentRequest,
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
    x_correlation_id: Optional[str] = Header(None, alias="X-Correlation-ID"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    if x_user_role not in {"cliente", "cajero", "admin"}:
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Rol sin permiso para procesar pagos.")
    if payload.monto <= 0:
        raise HTTPException(status_code=status.HTTP_400_BAD_REQUEST, detail="El monto del pago debe ser mayor a 0.")

    medio = payload.medio_pago.strip().lower()
    if medio not in ALLOWED_PAYMENT_METHODS:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail=f"Medio de pago '{payload.medio_pago}' no soportado."
        )

    # 1. Consultar pedido y propiedad vía contrato HTTP con orders-service
    order = _fetch_order_via_contract(payload.order_id, x_user_id, x_user_role, x_client_id, x_correlation_id)

    if str(order.get("estado", "")).lower() in {"anulado", "cancelado"}:
        raise HTTPException(
            status_code=status.HTTP_409_CONFLICT,
            detail="No se puede registrar un pago para un pedido anulado."
        )

    # 2. Prevenir pagos duplicados sobre el mismo pedido
    existing_payment = payments_collection.find_one({
        "order_id": payload.order_id,
        "estado": {"$in": ["aprobado", "pendiente_contra_entrega", "pendiente_validacion"]},
    })
    if existing_payment:
        raise HTTPException(
            status_code=status.HTTP_409_CONFLICT,
            detail=f"El pedido '{payload.order_id}' ya posee un pago registrado ({existing_payment['payment_id']})."
        )

    # 3. Validar que el monto informado coincida con el total oficial calculado por orders-service
    official_total = float(order.get("total", 0))
    if abs(float(payload.monto) - official_total) > 0.01:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail=f"El monto informado ({payload.monto}) no coincide con el total oficial del pedido ({official_total})."
        )

    if medio == "webpay":
        estado_pago = "aprobado"
    elif medio == "efectivo":
        estado_pago = "pendiente_contra_entrega"
    else:
        estado_pago = "pendiente_validacion"

    count_existing = payments_collection.count_documents({})
    new_num = count_existing + 8840 + 1
    payment_id = f"PAY-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()

    new_payment = {
        "payment_id": payment_id,
        "order_id": payload.order_id,
        "monto": official_total,
        "medio_pago": medio,
        "estado": estado_pago,
        "transaction_date": now_iso
    }

    payments_collection.insert_one(new_payment)
    new_payment.pop("_id", None)

    # 4. Notificar comprobante al microservicio orders vía HTTP interno
    internal_headers = {"X-Gateway-Secret": GATEWAY_INTERNAL_SECRET}
    if x_correlation_id:
        internal_headers["X-Correlation-ID"] = x_correlation_id
    try:
        with httpx.Client(timeout=5.0) as http_client:
            http_client.put(
                f"{ORDERS_URL}/api/v1/orders/internal/{payload.order_id}/payment",
                json={
                    "payment_id": payment_id,
                    "medio_pago": medio,
                    "estado_pago": estado_pago,
                    "payment_updated_at": now_iso,
                },
                headers=internal_headers,
            )
    except httpx.RequestError:
        pass

    return {
        "status": "success",
        "message": f"Pago registrado ({estado_pago}) mediante {medio.upper()}",
        "data": new_payment
    }


# SVC-PAY-02: GET /api/v1/payments/order/{order_id}
@router.get("/api/v1/payments/order/{order_id}", status_code=status.HTTP_200_OK)
def get_payment_by_order_id(
    order_id: str,
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
    x_correlation_id: Optional[str] = Header(None, alias="X-Correlation-ID"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    if x_user_role == "cliente":
        _fetch_order_via_contract(order_id, x_user_id, x_user_role, x_client_id, x_correlation_id)
    elif x_user_role not in {"cajero", "admin"}:
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Rol sin permiso para consultar comprobantes de pago.")

    payment = payments_collection.find_one(
        {"order_id": order_id},
        {"_id": 0},
        sort=[("transaction_date", -1)]
    )
    if not payment:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"No se encontró registro de pago para el pedido '{order_id}'."
        )
    return {
        "status": "success",
        "data": payment
    }


# SVC-PAY-03: GET /api/v1/payments
@router.get("/api/v1/payments", status_code=status.HTTP_200_OK)
def list_payments(
    page: int = Query(1, ge=1),
    limit: int = Query(20, ge=1, le=100),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
):
    if x_user_role not in {"cajero", "admin"}:
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="Rol sin permiso para listar pagos.")
    total = payments_collection.count_documents({})
    skip = (page - 1) * limit
    cursor = payments_collection.find({}, {"_id": 0}).sort("transaction_date", -1).skip(skip).limit(limit)
    return {
        "status": "success",
        "total_payments": total,
        "page": page,
        "limit": limit,
        "data": list(cursor)
    }


app.include_router(router)
