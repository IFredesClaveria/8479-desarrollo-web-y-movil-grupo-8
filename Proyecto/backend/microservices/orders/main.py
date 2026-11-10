from fastapi import FastAPI, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import sys
import os

sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from models import OrderItem, OrderCreate, OrderStatusUpdate, OrderOut

app = FastAPI(
    title="Taquería El Mariachi - Microservicio Orders & Despacho",
    description="Subsistema de Control de Pedidos, Cálculo de Totales y Seguimiento de Despacho (Evaluación 2)",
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
orders_db = [
    {
        "id": "MAR-1040",
        "client_id": "CLI-1040",
        "cliente_nombre": "Rodrigo Morales",
        "direccion_despacho": "Av. Las Condes #8000",
        "total": 24990.0,
        "estado": "entregado",
        "motivo_anulacion": None,
        "created_at": "2026-11-06T12:10:00Z",
        "items": [
            {"product_id": "PROD-003", "nombre": "Burrito Supremo Res", "cantidad": 2, "precio_unitario": 7990.0},
            {"product_id": "PROD-001", "nombre": "Tacos al Pastor", "cantidad": 1, "precio_unitario": 5990.0},
            {"product_id": "PROD-005", "nombre": "Agua de Horchata 500ml", "cantidad": 1, "precio_unitario": 3020.0}
        ]
    },
    {
        "id": "MAR-1041",
        "client_id": "CLI-1041",
        "cliente_nombre": "Camila Soto",
        "direccion_despacho": "Av. Andrés Bello #2200",
        "total": 12480.0,
        "estado": "en_camino",
        "motivo_anulacion": None,
        "created_at": "2026-11-06T13:40:00Z",
        "items": [
            {"product_id": "PROD-002", "nombre": "Tacos de Birria", "cantidad": 1, "precio_unitario": 6490.0},
            {"product_id": "PROD-001", "nombre": "Tacos al Pastor", "cantidad": 1, "precio_unitario": 5990.0}
        ]
    },
    {
        "id": "MAR-1042",
        "client_id": "CLI-1042",
        "cliente_nombre": "Juan Pérez",
        "direccion_despacho": "Av. México #1910, Providencia",
        "total": 18470.0,
        "estado": "en_preparacion",
        "motivo_anulacion": None,
        "created_at": "2026-11-06T14:15:00Z",
        "items": [
            {"product_id": "PROD-001", "nombre": "Tacos al Pastor", "cantidad": 2, "precio_unitario": 5990.0},
            {"product_id": "PROD-002", "nombre": "Tacos de Birria", "cantidad": 1, "precio_unitario": 6490.0}
        ]
    }
]

@app.get("/")
def health_check():
    return {
        "service": "orders",
        "status": "healthy",
        "total_orders": len(orders_db)
    }

# SVC-ORD-01: POST /api/v1/orders
@app.post("/api/v1/orders", status_code=status.HTTP_201_CREATED)
def create_order(payload: OrderCreate):
    if not payload.items:
        raise HTTPException(status_code=status.HTTP_400_BAD_REQUEST, detail="El pedido debe contener al menos 1 ítem.")
    
    total = sum(item.cantidad * item.precio_unitario for item in payload.items)
    new_num = len(orders_db) + 1040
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
    
    new_order = {
        "id": order_id,
        "client_id": payload.client_id,
        "cliente_nombre": "Cliente " + payload.client_id,
        "direccion_despacho": payload.direccion_despacho,
        "total": total,
        "estado": "en_preparacion",
        "motivo_anulacion": None,
        "created_at": now_iso,
        "items": items_list
    }
    orders_db.append(new_order)
    
    return {
        "status": "success",
        "message": "Pedido registrado exitosamente y stock reservado",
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
    order = next((o for o in orders_db if o["id"] == id), None)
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
    page: int = Query(1, ge=1),
    limit: int = Query(10, ge=1, le=100)
):
    filtered = orders_db
    if status_filter and status_filter.lower() != "todos":
        filtered = [o for o in filtered if o["estado"].lower() == status_filter.lower()]
    
    return {
        "status": "success",
        "total_orders": len(filtered),
        "page": page,
        "limit": limit,
        "data": filtered
    }

# SVC-ORD-04: PUT /api/v1/orders/{id}/status
@app.put("/api/v1/orders/{id}/status", status_code=status.HTTP_200_OK)
def update_order_status(id: str, payload: OrderStatusUpdate):
    order = next((o for o in orders_db if o["id"] == id), None)
    if not order:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Pedido con ID '{id}' no encontrado.")
    
    order["estado"] = payload.estado
    if payload.motivo_anulacion:
        order["motivo_anulacion"] = payload.motivo_anulacion
    
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    order["updated_at"] = now_iso
    
    return {
        "status": "success",
        "message": f"Estado del pedido actualizado a {payload.estado}",
        "data": {
            "order_id": order["id"],
            "estado": order["estado"],
            "motivo_anulacion": order.get("motivo_anulacion"),
            "updated_at": now_iso
        }
    }
