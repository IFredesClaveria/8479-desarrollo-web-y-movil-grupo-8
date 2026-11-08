from pydantic import BaseModel

class PaymentRequest(BaseModel):
    order_id: str
    monto: float
    medio_pago: str  # webpay, efectivo

class PaymentOut(BaseModel):
    id: str
    order_id: str
    monto: float
    medio_pago: str
    estado: str = "aprobado"
    fecha: str
