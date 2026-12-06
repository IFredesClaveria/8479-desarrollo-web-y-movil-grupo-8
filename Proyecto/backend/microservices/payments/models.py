from pydantic import BaseModel
from typing import Optional

class PaymentRequest(BaseModel):
    order_id: str
    monto: float
    medio_pago: str = "webpay"  # webpay, servipag, transferencia, efectivo

class PaymentOut(BaseModel):
    payment_id: str
    order_id: str
    monto: float
    medio_pago: str
    estado: str = "aprobado"
    transaction_date: str
