from fastapi import FastAPI, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import sys
import os

sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from models import ProductBase, ProductCreate, ProductUpdate, ProductOut

app = FastAPI(
    title="Taquería El Mariachi - Microservicio Inventory & Menú",
    description="Subsistema de Catálogo del Menú, Precios y Control de Stock (Evaluación 2)",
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
products_db = [
    {
        "id": "PROD-001",
        "nombre": "Tacos al Pastor",
        "categoria": "Tacos",
        "precio": 5990.0,
        "stock": 45,
        "disponible": True,
        "descripcion": "3 tacos tradicionales en tortilla de maíz, carne adobada de cerdo, piña asada, cilantro y cebolla picada.",
        "imagen_url": "assets/img/tacos_pastor.jpg",
        "created_at": "2026-11-01T10:00:00Z"
    },
    {
        "id": "PROD-002",
        "nombre": "Tacos de Birria",
        "categoria": "Tacos",
        "precio": 6490.0,
        "stock": 30,
        "disponible": True,
        "descripcion": "3 tacos con carne de res deshebrada en su jugo, queso Oaxaca y caldo para sumergir (consomé).",
        "imagen_url": "assets/img/tacos_birria.jpg",
        "created_at": "2026-11-01T10:05:00Z"
    },
    {
        "id": "PROD-003",
        "nombre": "Burrito Supremo Res",
        "categoria": "Burritos",
        "precio": 7990.0,
        "stock": 25,
        "disponible": True,
        "descripcion": "Tortilla de harina gigante rellena de carne de res, frijoles refritos, arroz mexicano, guacamole y crema ácida.",
        "imagen_url": "assets/img/burrito_res.jpg",
        "created_at": "2026-11-01T10:10:00Z"
    },
    {
        "id": "PROD-004",
        "nombre": "Quesadilla Sincronizada",
        "categoria": "Quesadillas",
        "precio": 4990.0,
        "stock": 20,
        "disponible": True,
        "descripcion": "Tortilla de harina doblada a la plancha con queso derretido y jamón de pavo.",
        "imagen_url": "assets/img/quesadilla.jpg",
        "created_at": "2026-11-01T10:15:00Z"
    },
    {
        "id": "PROD-005",
        "nombre": "Agua de Horchata 500ml",
        "categoria": "Bebidas",
        "precio": 2500.0,
        "stock": 60,
        "disponible": True,
        "descripcion": "Bebida artesanal mexicana de arroz, leche, canela y vainilla.",
        "imagen_url": "assets/img/horchata.jpg",
        "created_at": "2026-11-01T10:20:00Z"
    }
]

@app.get("/")
def health_check():
    return {
        "service": "inventory",
        "status": "healthy",
        "total_products": len(products_db)
    }

# SVC-INV-01: GET /api/v1/inventory/products
@app.get("/api/v1/inventory/products", status_code=status.HTTP_200_OK)
def get_products(
    category: Optional[str] = None,
    available_only: bool = Query(True)
):
    filtered = products_db
    if available_only:
        filtered = [p for p in filtered if p["disponible"]]
    if category and category.strip() != "":
        filtered = [p for p in filtered if p["categoria"].lower() == category.lower()]
    
    return {
        "status": "success",
        "total_items": len(filtered),
        "data": filtered
    }

# SVC-INV-02: GET /api/v1/inventory/products/{id}
@app.get("/api/v1/inventory/products/{id}", status_code=status.HTTP_200_OK)
def get_product_by_id(id: str):
    product = next((p for p in products_db if p["id"] == id), None)
    if not product:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Producto con ID '{id}' no encontrado.")
    return {
        "status": "success",
        "data": product
    }

# SVC-INV-03: POST /api/v1/inventory/products
@app.post("/api/v1/inventory/products", status_code=status.HTTP_201_CREATED)
def create_product(payload: ProductCreate):
    new_num = len(products_db) + 1
    prod_id = f"PROD-{new_num:03d}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    new_prod = {
        "id": prod_id,
        "nombre": payload.nombre,
        "categoria": payload.categoria,
        "precio": payload.precio,
        "stock": payload.stock,
        "disponible": True,
        "descripcion": payload.descripcion,
        "imagen_url": payload.imagen_url or "assets/img/default_food.jpg",
        "created_at": now_iso
    }
    products_db.append(new_prod)
    
    return {
        "status": "success",
        "message": "Producto creado e incorporado al menú exitosamente",
        "data": new_prod
    }

# SVC-INV-04: PUT /api/v1/inventory/products/{id}
@app.put("/api/v1/inventory/products/{id}", status_code=status.HTTP_200_OK)
def update_product(id: str, payload: ProductUpdate):
    product = next((p for p in products_db if p["id"] == id), None)
    if not product:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Producto con ID '{id}' no encontrado.")
    
    if payload.precio is not None:
        product["precio"] = payload.precio
    if payload.stock is not None:
        product["stock"] = payload.stock
    if payload.disponible is not None:
        product["disponible"] = payload.disponible
    
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    product["updated_at"] = now_iso
    
    return {
        "status": "success",
        "message": "Producto actualizado correctamente",
        "data": product
    }

# SVC-INV-05: DELETE /api/v1/inventory/products/{id}
@app.delete("/api/v1/inventory/products/{id}", status_code=status.HTTP_200_OK)
def delete_product(id: str):
    product = next((p for p in products_db if p["id"] == id), None)
    if not product:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Producto con ID '{id}' no encontrado.")
    
    product["disponible"] = False
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    return {
        "status": "success",
        "message": "Producto deshabilitado del menú de delivery",
        "data": {
            "id": product["id"],
            "disponible": False,
            "disabled_at": now_iso
        }
    }
