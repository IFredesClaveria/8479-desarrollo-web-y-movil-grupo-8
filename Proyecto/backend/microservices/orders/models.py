from pydantic import BaseModel
from typing import List, Optional

class OrderItem(BaseModel):
    product_id: str
    cantidad: int
    precio_unitario: float
    nombre: Optional[str] = None

class OrderCreate(BaseModel):
    client_id: str
    direccion_despacho: str
    items: List[OrderItem]

class OrderStatusUpdate(BaseModel):
    estado: str  # en_preparacion, en_camino, entregado, cancelado
    motivo_anulacion: Optional[str] = None

class OrderOut(BaseModel):
    id: str
    client_id: str
    total: float
    estado: str = "en_preparacion"
    direccion_despacho: str
    created_at: str
    items: List[OrderItem]
