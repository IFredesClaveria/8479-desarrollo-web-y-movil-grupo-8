from fastapi import FastAPI, APIRouter, Depends, Header, HTTPException, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import hmac
import sys
import os
from pymongo import MongoClient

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

MONGO_URI = os.getenv("MONGO_URI", "mongodb://mariachi-mongodb:27017")
DB_NAME = os.getenv("MONGO_DB_NAME", "mariachi_db")

client = MongoClient(MONGO_URI)
db = client[DB_NAME]
products_collection = db["products"]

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


def require_admin(x_user_role: Optional[str] = Header(None, alias="X-User-Role")):
    if x_user_role != "admin":
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="Acceso denegado: se requiere rol de administrador."
        )


router = APIRouter(dependencies=[Depends(verify_gateway_secret)])

@app.get("/")
def health_check():
    total_count = products_collection.count_documents({})
    return {
        "service": "inventory",
        "status": "healthy",
        "database": "mongodb",
        "total_products": total_count
    }

# SVC-INV-01: GET /api/v1/inventory/products
@router.get("/api/v1/inventory/products", status_code=status.HTTP_200_OK)
def get_products(
    category: Optional[str] = None,
    available_only: bool = Query(True),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
):
    query = {}
    if available_only or x_user_role != "admin":
        query["disponible"] = True

    if category and category.strip() != "":
        query["categoria"] = {"$regex": f"^{category.strip()}$", "$options": "i"}

    products = list(products_collection.find(query, {"_id": 0}))
    
    return {
        "status": "success",
        "total_items": len(products),
        "data": products
    }

# SVC-INV-02: GET /api/v1/inventory/products/{id}
@router.get("/api/v1/inventory/products/{id}", status_code=status.HTTP_200_OK)
def get_product_by_id(id: str):
    product = products_collection.find_one({"id": id}, {"_id": 0})
    if not product:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Producto con ID '{id}' no encontrado.")
    return {
        "status": "success",
        "data": product
    }

# SVC-INV-03: POST /api/v1/inventory/products
@router.post("/api/v1/inventory/products", status_code=status.HTTP_201_CREATED, dependencies=[Depends(require_admin)])
def create_product(payload: ProductCreate):
    count = products_collection.count_documents({}) + 1
    prod_id = f"PROD-{count:03d}"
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
    
    products_collection.insert_one(new_prod)
    
    # Retornar objeto limpio sin _id de MongoDB
    new_prod_clean = products_collection.find_one({"id": prod_id}, {"_id": 0})
    
    return {
        "status": "success",
        "message": "Producto creado e incorporado al menú exitosamente",
        "data": new_prod_clean
    }

# SVC-INV-04: PUT /api/v1/inventory/products/{id}
@router.put("/api/v1/inventory/products/{id}", status_code=status.HTTP_200_OK, dependencies=[Depends(require_admin)])
def update_product(id: str, payload: ProductUpdate):
    product = products_collection.find_one({"id": id})
    if not product:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Producto con ID '{id}' no encontrado.")
    
    update_fields = {}
    if payload.precio is not None:
        update_fields["precio"] = payload.precio
    if payload.stock is not None:
        update_fields["stock"] = payload.stock
    if payload.disponible is not None:
        update_fields["disponible"] = payload.disponible
        
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    update_fields["updated_at"] = now_iso
    
    products_collection.update_one({"id": id}, {"$set": update_fields})
    
    updated_prod = products_collection.find_one({"id": id}, {"_id": 0})
    
    return {
        "status": "success",
        "message": "Producto actualizado correctamente en MongoDB",
        "data": updated_prod
    }


# SVC-INV-05: DELETE /api/v1/inventory/products/{id}
@router.delete("/api/v1/inventory/products/{id}", status_code=status.HTTP_200_OK, dependencies=[Depends(require_admin)])
def delete_product(id: str):
    product = products_collection.find_one({"id": id})
    if not product:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Producto con ID '{id}' no encontrado.")
    
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    products_collection.update_one({"id": id}, {"$set": {"disponible": False, "disabled_at": now_iso}})
    
    return {
        "status": "success",
        "message": "Producto deshabilitado del menú de delivery en MongoDB",
        "data": {
            "id": id,
            "disponible": False,
            "disabled_at": now_iso
        }
    }


app.include_router(router)
