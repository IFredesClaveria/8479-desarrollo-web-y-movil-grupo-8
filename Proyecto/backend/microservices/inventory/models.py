from pydantic import BaseModel, Field
from typing import List, Optional

class ProductBase(BaseModel):
    nombre: str
    categoria: str
    precio: float
    stock: int
    descripcion: Optional[str] = None
    imagen_url: Optional[str] = None

class ProductCreate(ProductBase):
    pass

class ProductUpdate(BaseModel):
    precio: Optional[float] = None
    stock: Optional[int] = None
    disponible: Optional[bool] = None

class ProductOut(ProductBase):
    id: str
    disponible: bool = True


class StockItemRequest(BaseModel):
    product_id: str
    cantidad: int = Field(gt=0)


class StockBatchRequest(BaseModel):
    items: List[StockItemRequest]
