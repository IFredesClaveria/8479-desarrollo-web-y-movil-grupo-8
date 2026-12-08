from fastapi import FastAPI, APIRouter, Depends, Header, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional
import datetime
import hmac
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

client = MongoClient(MONGO_URI)
db = client[DB_NAME]
payments_collection = db["payments"]
orders_collection = db["orders"]
payments_collection.create_index("payment_id", unique=True)
payments_collection.create_index("order_id")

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
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    if payload.monto <= 0:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail="El monto del pago debe ser mayor a 0."
        )

    order = orders_collection.find_one({"id": payload.order_id})
    if not order:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"El pedido '{payload.order_id}' no existe en la base de datos."
        )
    if x_user_role == "cliente" and not _is_owner(order.get("client_id", ""), x_user_id, x_client_id):
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="No tiene permiso para pagar un pedido ajeno."
        )
    if x_user_role not in {"cliente", "cajero", "admin"}:
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="Rol sin permiso para procesar pagos."
        )

    medio = payload.medio_pago.strip().lower()
    if medio == "webpay":
        estado_pago = "aprobado"
    elif medio == "efectivo":
        estado_pago = "pendiente_contra_entrega"
    elif medio in ("servipag", "transferencia"):
        estado_pago = "pendiente_validacion"
    else:
        estado_pago = "aprobado"

    count_existing = payments_collection.count_documents({})
    new_num = count_existing + 8840 + 1
    payment_id = f"PAY-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()

    new_payment = {
        "payment_id": payment_id,
        "order_id": payload.order_id,
        "monto": float(payload.monto),
        "medio_pago": medio,
        "estado": estado_pago,
        "transaction_date": now_iso
    }

    payments_collection.insert_one(new_payment)
    new_payment.pop("_id", None)

    # Vincular comprobante y estado de pago al pedido en MongoDB
    orders_collection.update_one(
        {"id": payload.order_id},
        {
            "$set": {
                "payment_id": payment_id,
                "medio_pago": medio,
                "estado_pago": estado_pago,
                "payment_updated_at": now_iso
            }
        }
    )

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
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    if x_user_role == "cliente":
        order = orders_collection.find_one({"id": order_id}, {"_id": 0, "client_id": 1})
        if order and not _is_owner(order.get("client_id", ""), x_user_id, x_client_id):
            raise HTTPException(
                status_code=status.HTTP_403_FORBIDDEN,
                detail="No tiene permiso para consultar el pago de un pedido ajeno."
            )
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
