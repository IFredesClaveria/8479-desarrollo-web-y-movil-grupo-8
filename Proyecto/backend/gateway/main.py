from fastapi import FastAPI, Request, Body, HTTPException, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, Any, List
from config import SERVICES, find_matching_route
from services import ServiceTarget
from auth import AuthenticationPolicy, AuthorizationPolicy
import uuid
import strawberry
from strawberry.fastapi import GraphQLRouter
from strawberry.extensions import QueryDepthLimiter, MaxTokensLimiter
import httpx
from gateway_secrets import SecretProvider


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

async def get_graphql_context(request: Request) -> dict:
    token = auth_policy.extract_bearer_token(request.headers.get("Authorization"))
    if not token:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Se requiere token de autenticación Bearer para consultar GraphQL",
        )
    user_context = auth_policy.validate_token(token)
    correlation_id = request.headers.get("X-Correlation-ID") or str(uuid.uuid4())
    return {"user": user_context, "correlation_id": correlation_id}


@strawberry.type
class Query:
    @strawberry.field
    async def resumen_cliente(self, info: strawberry.Info, client_id: str) -> Optional[ClientSummaryGraphQL]:
        user = info.context["user"]
        correlation_id = info.context["correlation_id"]
        user_role = str(user.get("rol", ""))
        user_id = str(user.get("sub", ""))
        token_client_id = user.get("client_id")

        if user_role != "admin" and client_id not in {user_id, token_client_id}:
            raise Exception("Acceso denegado: no tiene permiso para consultar otro cliente.")

        headers = {
            "X-Gateway-Secret": secret_provider.get_gateway_internal_secret(),
            "X-User-Id": user_id,
            "X-User-Role": user_role,
            "X-Correlation-ID": correlation_id,
        }
        if token_client_id:
            headers["X-Client-Id"] = str(token_client_id)

        async with httpx.AsyncClient(timeout=5.0) as client:
            # 1. Consulta al microservicio de Clientes
            url_clients = f"{SERVICES['clients']}/api/v1/clients/{client_id}"
            try:
                res_clients = await client.get(url_clients, headers=headers)
            except httpx.RequestError:
                raise Exception("El servicio de clientes no está disponible en este momento.")

            if res_clients.status_code == 404:
                return None
            if res_clients.status_code != 200:
                raise Exception(f"Error al consultar el perfil del cliente (HTTP {res_clients.status_code}).")

            client_json = res_clients.json().get("data", {})

            # 2. Consulta al microservicio de Pedidos (Orders)
            url_orders = f"{SERVICES['orders']}/api/v1/orders?client_id={client_id}"
            try:
                res_orders = await client.get(url_orders, headers=headers)
            except httpx.RequestError:
                raise Exception("El servicio de pedidos no está disponible; historial incompleto.")

            if res_orders.status_code != 200:
                raise Exception(f"No se pudo obtener el historial de pedidos (HTTP {res_orders.status_code}).")

            orders_list = []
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


schema = strawberry.Schema(
    query=Query,
    extensions=[
        QueryDepthLimiter(max_depth=5),
        MaxTokensLimiter(max_token_count=150),
    ],
)
graphql_app = GraphQLRouter(schema, context_getter=get_graphql_context)

app.include_router(graphql_app, prefix="/graphql")

auth_policy = AuthenticationPolicy()
authz_policy = AuthorizationPolicy()


def normalize_target_path(service_prefix: str, path: str) -> str:
    target = f"api/v1/{service_prefix}/{path}"
    return target.rstrip("/")


async def authorize_and_forward(request: Request, service_name: str, path: str) -> Any:
    target_subpath = normalize_target_path(service_name, path)
    full_path = f"/{target_subpath}"
    route_policy = find_matching_route(request.method, full_path)

    if not route_policy:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail="Ruta o método HTTP no permitido por el API Gateway",
        )

    token = auth_policy.extract_bearer_token(request.headers.get("Authorization"))
    user_context: Optional[dict] = None

    if route_policy.is_public:
        if token:
            try:
                user_context = auth_policy.validate_token(token)
            except HTTPException:
                user_context = None
    else:
        if not token:
            raise HTTPException(
                status_code=status.HTTP_401_UNAUTHORIZED,
                detail="Se requiere token de autenticación Bearer",
            )
        user_context = auth_policy.validate_token(token)
        if not authz_policy.check_permission(user_context.get("rol", ""), route_policy.allowed_roles):
            raise HTTPException(
                status_code=status.HTTP_403_FORBIDDEN,
                detail="No tiene permisos suficientes para acceder a este recurso",
            )

    return await ServiceTarget(SERVICES[service_name]).forward_request(
        request, target_subpath, user_context=user_context
    )


# ==========================================
# PROXY CLIENTS
# ==========================================
@app.get("/api/v1/clients")
@app.get("/api/v1/clients/{path:path}")
async def proxy_clients_get(request: Request, path: str = ""):
    return await authorize_and_forward(request, "clients", path)


@app.post("/api/v1/clients")
@app.post("/api/v1/clients/{path:path}")
async def proxy_clients_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "clients", path)


@app.put("/api/v1/clients")
@app.put("/api/v1/clients/{path:path}")
async def proxy_clients_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "clients", path)


@app.delete("/api/v1/clients")
@app.delete("/api/v1/clients/{path:path}")
async def proxy_clients_delete(request: Request, path: str = ""):
    return await authorize_and_forward(request, "clients", path)


# ==========================================
# PROXY INVENTORY
# ==========================================
@app.get("/api/v1/inventory")
@app.get("/api/v1/inventory/{path:path}")
async def proxy_inventory_get(request: Request, path: str = ""):
    return await authorize_and_forward(request, "inventory", path)


@app.post("/api/v1/inventory")
@app.post("/api/v1/inventory/{path:path}")
async def proxy_inventory_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "inventory", path)


@app.put("/api/v1/inventory")
@app.put("/api/v1/inventory/{path:path}")
async def proxy_inventory_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "inventory", path)


@app.delete("/api/v1/inventory")
@app.delete("/api/v1/inventory/{path:path}")
async def proxy_inventory_delete(request: Request, path: str = ""):
    return await authorize_and_forward(request, "inventory", path)


# ==========================================
# PROXY ORDERS
# ==========================================
@app.get("/api/v1/orders")
@app.get("/api/v1/orders/{path:path}")
async def proxy_orders_get(request: Request, path: str = ""):
    return await authorize_and_forward(request, "orders", path)


@app.post("/api/v1/orders")
@app.post("/api/v1/orders/{path:path}")
async def proxy_orders_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "orders", path)


@app.put("/api/v1/orders")
@app.put("/api/v1/orders/{path:path}")
async def proxy_orders_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "orders", path)


@app.delete("/api/v1/orders")
@app.delete("/api/v1/orders/{path:path}")
async def proxy_orders_delete(request: Request, path: str = ""):
    return await authorize_and_forward(request, "orders", path)


# ==========================================
# PROXY PAYMENTS
# ==========================================
@app.get("/api/v1/payments")
@app.get("/api/v1/payments/{path:path}")
async def proxy_payments_get(request: Request, path: str = ""):
    return await authorize_and_forward(request, "payments", path)


@app.post("/api/v1/payments")
@app.post("/api/v1/payments/{path:path}")
async def proxy_payments_post(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "payments", path)


@app.put("/api/v1/payments")
@app.put("/api/v1/payments/{path:path}")
async def proxy_payments_put(request: Request, path: str = "", body: Optional[Any] = Body(None)):
    return await authorize_and_forward(request, "payments", path)


@app.delete("/api/v1/payments")
@app.delete("/api/v1/payments/{path:path}")
async def proxy_payments_delete(request: Request, path: str = ""):
    return await authorize_and_forward(request, "payments", path)
