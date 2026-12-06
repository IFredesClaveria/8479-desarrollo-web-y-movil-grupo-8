from fastapi import FastAPI, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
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

client = MongoClient(MONGO_URI)
db = client[DB_NAME]
orders_collection = db["orders"]
orders_collection.create_index("id", unique=True)

@app.get("/")
def health_check():
    total = orders_collection.count_documents({})
    return {
        "service": "orders",
        "status": "healthy",
        "total_orders": total
    }

# SVC-ORD-01: POST /api/v1/orders
@app.post("/api/v1/orders", status_code=status.HTTP_201_CREATED)
def create_order(payload: OrderCreate):
    if not payload.items:
        raise HTTPException(status_code=status.HTTP_400_BAD_REQUEST, detail="El pedido debe contener al menos 1 ítem.")
    
    total = sum(item.cantidad * item.precio_unitario for item in payload.items)
    
    count_existing = orders_collection.count_documents({})
    new_num = count_existing + 1040 + 1
    order_id = f"MAR-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    items_list = [
        {
            "product_id": it.product_id,
            "nombre": it.nombre or f"Producto {it.product_id}",
            "cantidad": it.cantidad,
            "precio_unitario": it.precio_unitario
        }
        for it in payload.items
    ]
    
    cliente_nombre = getattr(payload, 'cliente_nombre', None) or f"Cliente {payload.client_id}"
    
    new_order = {
        "id": order_id,
        "client_id": payload.client_id,
        "cliente_nombre": cliente_nombre,
        "direccion_despacho": payload.direccion_despacho,
        "total": total,
        "estado": "en_preparacion",
        "motivo_anulacion": None,
        "created_at": now_iso,
        "items": items_list
    }
    
    orders_collection.insert_one(new_order)

    try:
        products_col = db["products"]
        for it in payload.items:
            base_pid = it.product_id.split("_custom_")[0] if "_custom_" in it.product_id else it.product_id
            qty = int(it.cantidad) if it.cantidad else 1
            products_col.update_one(
                {"id": base_pid},
                {"$inc": {"stock": -qty}}
            )
            prod = products_col.find_one({"id": base_pid})
            if prod and prod.get("stock", 0) <= 0:
                products_col.update_one({"id": base_pid}, {"$set": {"disponible": False, "stock": 0}})
    except Exception as err:
        print(f"Error al descontar stock en MongoDB: {err}")
    
    return {
        "status": "success",
        "message": "Pedido registrado exitosamente y almacenado en MongoDB",
        "data": {
            "order_id": order_id,
            "client_id": payload.client_id,
            "total": total,
            "estado": "en_preparacion",
            "created_at": now_iso
        }
    }


# SVC-ORD-02: GET /api/v1/orders/{id}
@app.get("/api/v1/orders/{id}", status_code=status.HTTP_200_OK)
def get_order_by_id(id: str):
    order = orders_collection.find_one({"id": id}, {"_id": 0})
    if not order:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Pedido con ID '{id}' no encontrado.")
    return {
        "status": "success",
        "data": order
    }


# SVC-ORD-03: GET /api/v1/orders
@app.get("/api/v1/orders", status_code=status.HTTP_200_OK)
def list_orders(
    status_filter: Optional[str] = Query(None, alias="status"),
    client_id: Optional[str] = Query(None),
    page: int = Query(1, ge=1),
    limit: int = Query(10, ge=1, le=100)
):
    query = {}
    if status_filter and status_filter.lower() != "todos":
        query["estado"] = status_filter.lower()
    if client_id:
        query["client_id"] = client_id
    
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
@app.put("/api/v1/orders/{id}/status", status_code=status.HTTP_200_OK)
def update_order_status(id: str, payload: OrderStatusUpdate):
    order = orders_collection.find_one({"id": id}, {"_id": 0})
    if not order:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Pedido con ID '{id}' no encontrado.")
    
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    update_fields = {
        "estado": payload.estado,
        "updated_at": now_iso
    }
    if payload.motivo_anulacion:
        update_fields["motivo_anulacion"] = payload.motivo_anulacion

    orders_collection.update_one({"id": id}, {"$set": update_fields})
    
    return {
        "status": "success",
        "message": f"Estado del pedido actualizado a '{payload.estado}'",
        "data": {
            "order_id": id,
            "estado": payload.estado,
            "motivo_anulacion": payload.motivo_anulacion or order.get("motivo_anulacion"),
            "updated_at": now_iso
        }
    }
