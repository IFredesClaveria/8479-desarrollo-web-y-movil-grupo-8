from fastapi import FastAPI, Request, Body
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, Any, List
from config import SERVICES
from services import ServiceTarget
import strawberry
from strawberry.fastapi import GraphQLRouter
import httpx
try:
    from gateway_secrets import SecretProvider
except ImportError:
    from secrets import SecretProvider


app = FastAPI(
    title="API Gateway - Taquería El Mariachi",
    description="Punto único de entrada, enrutamiento REST y agregación GraphQL para microservicios",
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

@app.get("/health")
def health_check():
    return {"service": "api-gateway", "status": "healthy", "port": 8000}

# ==========================================
# AGREGADOR GRAPHQL MULTI-MICROSERVICIO
# ==========================================

secret_provider = SecretProvider()

@strawberry.type
class OrderItemGraphQL:
    producto_id: str
    nombre: str
    cantidad: int
    precio_unitario: float

@strawberry.type
class OrderGraphQL:
    id: str
    fecha: str
    total: float
    estado: str
    items: List[OrderItemGraphQL]

@strawberry.type
class ClientSummaryGraphQL:
    client_id: str
    user_id: str
    rut: str
    nombre: str
    email: str
    telefono: Optional[str]
    rol: str
    estado: str
    orders: List[OrderGraphQL]

# ========================================================
# Consulta datos del cliente y su historial de compras
# ========================================================

@strawberry.type
class Query:
    @strawberry.field
    async def resumen_cliente(self, client_id: str) -> Optional[ClientSummaryGraphQL]:
        headers = {
            "X-Gateway-Secret": secret_provider.get_gateway_internal_secret()
        }

        async with httpx.AsyncClient(timeout=10.0) as client:
            # 1. Consulta al microservicio de Clientes
            url_clients = f"{SERVICES['clients']}/api/v1/clients/{client_id}"
            res_clients = await client.get(url_clients, headers=headers)

            if res_clients.status_code != 200:
                return None
            
            client_json = res_clients.json().get("data", {}) if res_clients.status_code == 200 else {}

            # 2. Consulta al microservicio de Pedidos (Orders)
            url_orders = f"{SERVICES['orders']}/api/v1/orders?client_id={client_id}"
            res_orders = await client.get(url_orders, headers=headers)
            
            orders_list = []
            if res_orders.status_code == 200:
                raw_orders = res_orders.json().get("data", [])
                for o in raw_orders:
                    items = [
                        OrderItemGraphQL( 
                            producto_id=str(item.get("product_id", item.get("producto_id", ""))),
                            nombre=str(item.get("nombre", "")),
                            cantidad=int(item.get("cantidad", 1)),
                            precio_unitario=float(item.get("precio_unitario", 0.0))
                        ) for item in o.get("items", [])
                    ]
                    orders_list.append(
                        OrderGraphQL(
                            id=str(o.get("id", "")),
                            fecha=str(o.get("created_at", o.get("fecha", ""))),
                            total=float(o.get("total", 0.0)),
                            estado=str(o.get("estado", "")),
                            items=items
                        )
                    )

            return ClientSummaryGraphQL(
                client_id=str(client_json.get("client_id", client_id)),
                user_id=str(client_json.get("user_id", client_json.get("id", ""))),
                rut=str(client_json.get("rut", "")),
                nombre=str(client_json.get("nombre", "")),
                email=str(client_json.get("email", "")),
                telefono=client_json.get("telefono"),
                rol=str(client_json.get("rol", "")),
                estado=str(client_json.get("estado", "")),
                orders=orders_list
            )

schema = strawberry.Schema(query=Query)
graphql_app = GraphQLRouter(schema)

app.include_router(graphql_app, prefix="/graphql")

def normalize_target_path(service_prefix: str, path: str) -> str:
    target = f"api/v1/{service_prefix}/{path}"
    return target.rstrip("/")

# ==========================================
# PROXY CLIENTS
# ==========================================
@app.get("/api/v1/clients")
@app.get("/api/v1/clients/{path:path}")
async def proxy_clients_get(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, normalize_target_path("clients", path))

@app.post("/api/v1/clients")
@app.post("/api/v1/clients/{path:path}")
async def proxy_clients_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, normalize_target_path("clients", path))

@app.put("/api/v1/clients")
@app.put("/api/v1/clients/{path:path}")
async def proxy_clients_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, normalize_target_path("clients", path))

@app.delete("/api/v1/clients")
@app.delete("/api/v1/clients/{path:path}")
async def proxy_clients_delete(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["clients"]).forward_request(request, normalize_target_path("clients", path))

# ==========================================
# PROXY INVENTORY
# ==========================================
@app.get("/api/v1/inventory")
@app.get("/api/v1/inventory/{path:path}")
async def proxy_inventory_get(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, normalize_target_path("inventory", path))

@app.post("/api/v1/inventory")
@app.post("/api/v1/inventory/{path:path}")
async def proxy_inventory_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, normalize_target_path("inventory", path))

@app.put("/api/v1/inventory")
@app.put("/api/v1/inventory/{path:path}")
async def proxy_inventory_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, normalize_target_path("inventory", path))

@app.delete("/api/v1/inventory")
@app.delete("/api/v1/inventory/{path:path}")
async def proxy_inventory_delete(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["inventory"]).forward_request(request, normalize_target_path("inventory", path))

# ==========================================
# PROXY ORDERS
# ==========================================
@app.get("/api/v1/orders")
@app.get("/api/v1/orders/{path:path}")
async def proxy_orders_get(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, normalize_target_path("orders", path))

@app.post("/api/v1/orders")
@app.post("/api/v1/orders/{path:path}")
async def proxy_orders_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, normalize_target_path("orders", path))

@app.put("/api/v1/orders")
@app.put("/api/v1/orders/{path:path}")
async def proxy_orders_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, normalize_target_path("orders", path))

@app.delete("/api/v1/orders")
@app.delete("/api/v1/orders/{path:path}")
async def proxy_orders_delete(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["orders"]).forward_request(request, normalize_target_path("orders", path))

# ==========================================
# PROXY PAYMENTS
# ==========================================
@app.get("/api/v1/payments")
@app.get("/api/v1/payments/{path:path}")
async def proxy_payments_get(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, normalize_target_path("payments", path))

@app.post("/api/v1/payments")
@app.post("/api/v1/payments/{path:path}")
async def proxy_payments_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, normalize_target_path("payments", path))

@app.put("/api/v1/payments")
@app.put("/api/v1/payments/{path:path}")
async def proxy_payments_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, normalize_target_path("payments", path))

@app.delete("/api/v1/payments")
@app.delete("/api/v1/payments/{path:path}")
async def proxy_payments_delete(request: Request, path: str = ""):
    return await ServiceTarget(SERVICES["payments"]).forward_request(request, normalize_target_path("payments", path))
