from fastapi import FastAPI, Request
from fastapi.middleware.cors import CORSMiddleware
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

@app.api_route("/api/v1/clients/{path:path}", methods=["GET", "POST", "PUT", "DELETE"])
async def proxy_clients(request: Request, path: str):
    target = ServiceTarget(SERVICES["clients"])
    return await target.forward_request(request, f"api/v1/clients/{path}")

@app.api_route("/api/v1/inventory/{path:path}", methods=["GET", "POST", "PUT", "DELETE"])
async def proxy_inventory(request: Request, path: str):
    target = ServiceTarget(SERVICES["inventory"])
    return await target.forward_request(request, f"api/v1/inventory/{path}")

@app.api_route("/api/v1/orders/{path:path}", methods=["GET", "POST", "PUT", "DELETE"])
async def proxy_orders(request: Request, path: str):
    target = ServiceTarget(SERVICES["orders"])
    return await target.forward_request(request, f"api/v1/orders/{path}")

@app.api_route("/api/v1/payments/{path:path}", methods=["GET", "POST", "PUT", "DELETE"])
async def proxy_payments(request: Request, path: str):
    target = ServiceTarget(SERVICES["payments"])
    return await target.forward_request(request, f"api/v1/payments/{path}")
