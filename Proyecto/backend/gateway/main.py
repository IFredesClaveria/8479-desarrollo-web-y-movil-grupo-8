from fastapi import FastAPI, Request, Body
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, Any
from config import SERVICES
from services import ServiceTarget

app = FastAPI(
    title="API Gateway - Taquería El Mariachi",
    description="Punto único de entrada y enrutamiento para los microservicios",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

@app.get("/health")
def health_check():
    return {"service": "api-gateway", "status": "healthy", "port": 8000}

# ==========================================
# PROXY CLIENTS
# ==========================================
@app.get("/api/v1/clients/{path:path}")
async def proxy_clients_get(request: Request, path: str):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, f"api/v1/clients/{path}")

@app.post("/api/v1/clients/{path:path}")
async def proxy_clients_post(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, f"api/v1/clients/{path}")

@app.put("/api/v1/clients/{path:path}")
async def proxy_clients_put(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, f"api/v1/clients/{path}")

@app.delete("/api/v1/clients/{path:path}")
async def proxy_clients_delete(request: Request, path: str):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, f"api/v1/clients/{path}")

# ==========================================
# PROXY INVENTORY
# ==========================================
@app.get("/api/v1/inventory/{path:path}")
async def proxy_inventory_get(request: Request, path: str):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, f"api/v1/inventory/{path}")

@app.post("/api/v1/inventory/{path:path}")
async def proxy_inventory_post(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, f"api/v1/inventory/{path}")

@app.put("/api/v1/inventory/{path:path}")
async def proxy_inventory_put(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, f"api/v1/inventory/{path}")

@app.delete("/api/v1/inventory/{path:path}")
async def proxy_inventory_delete(request: Request, path: str):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, f"api/v1/inventory/{path}")

# ==========================================
# PROXY ORDERS
# ==========================================
@app.get("/api/v1/orders/{path:path}")
async def proxy_orders_get(request: Request, path: str):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, f"api/v1/orders/{path}")

@app.post("/api/v1/orders/{path:path}")
async def proxy_orders_post(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, f"api/v1/orders/{path}")

@app.put("/api/v1/orders/{path:path}")
async def proxy_orders_put(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, f"api/v1/orders/{path}")

@app.delete("/api/v1/orders/{path:path}")
async def proxy_orders_delete(request: Request, path: str):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, f"api/v1/orders/{path}")

# ==========================================
# PROXY PAYMENTS
# ==========================================
@app.get("/api/v1/payments/{path:path}")
async def proxy_payments_get(request: Request, path: str):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, f"api/v1/payments/{path}")

@app.post("/api/v1/payments/{path:path}")
async def proxy_payments_post(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, f"api/v1/payments/{path}")

@app.put("/api/v1/payments/{path:path}")
async def proxy_payments_put(request: Request, path: str, body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, f"api/v1/payments/{path}")

@app.delete("/api/v1/payments/{path:path}")
async def proxy_payments_delete(request: Request, path: str):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, f"api/v1/payments/{path}")
