from fastapi import FastAPI, HTTPException, status
from fastapi.middleware.cors import CORSMiddleware
import datetime
import sys
import os

sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from models import PaymentRequest, PaymentOut

app = FastAPI(
    title="Taquería El Mariachi - Microservicio Payments & WebPay",
    description="Subsistema de Procesamiento de Pagos y Comprobantes Monetarios (Evaluación 2)",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Datos de ejemplo para la evaluación
payments_db = [
    {
        "payment_id": "PAY-8840",
        "order_id": "MAR-1040",
        "monto": 24990.0,
        "medio_pago": "webpay",
        "estado": "aprobado",
        "transaction_date": "2026-11-06T12:11:00Z"
    },
    {
        "payment_id": "PAY-8841",
        "order_id": "MAR-1042",
        "monto": 18470.0,
        "medio_pago": "webpay",
        "estado": "aprobado",
        "transaction_date": "2026-11-06T14:16:00Z"
    }
]

@app.get("/")
def health_check():
    return {
        "service": "payments",
        "status": "healthy",
        "total_payments": len(payments_db)
    }

# SVC-PAY-01: POST /api/v1/payments
@app.post("/api/v1/payments", status_code=status.HTTP_201_CREATED)
def process_payment(payload: PaymentRequest):
    if payload.monto <= 0:
        raise HTTPException(status_code=status.HTTP_400_BAD_REQUEST, detail="El monto del pago debe ser mayor a 0.")
    
    new_num = len(payments_db) + 8841
    payment_id = f"PAY-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    new_payment = {
        "payment_id": payment_id,
        "order_id": payload.order_id,
        "monto": payload.monto,
        "medio_pago": payload.medio_pago,
        "estado": "aprobado",
        "transaction_date": now_iso
    }
    payments_db.append(new_payment)
    
    return {
        "status": "success",
        "message": f"Pago procesado y aprobado mediante {payload.medio_pago.upper()}",
        "data": new_payment
    }

# SVC-PAY-02: GET /api/v1/payments/order/{order_id}
@app.get("/api/v1/payments/order/{order_id}", status_code=status.HTTP_200_OK)
def get_payment_by_order_id(order_id: str):
    payment = next((p for p in payments_db if p["order_id"] == order_id), None)
    if not payment:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"No se encontró registro de pago para el pedido '{order_id}'.")
    return {
        "status": "success",
        "data": payment
    }
