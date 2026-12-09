from pydantic import BaseModel
from typing import List, Optional
import os
import re


class RouteDefinition(BaseModel):
    path_pattern: str
    service: str
    http_verb: str
    is_public: bool = False
    allowed_roles: List[str] = []

    def matches(self, method: str, path: str) -> bool:
        if self.http_verb.upper() != method.upper():
            return False
        return re.fullmatch(self.path_pattern, path) is not None


SERVICES = {
    "clients": os.getenv("CLIENTS_URL", "http://localhost:8001"),
    "inventory": os.getenv("INVENTORY_URL", "http://localhost:8002"),
    "orders": os.getenv("ORDERS_URL", "http://localhost:8003"),
    "payments": os.getenv("PAYMENTS_URL", "http://localhost:8004"),
}

ALL_AUTHENTICATED_ROLES = ["cliente", "cajero", "despacho", "admin"]

# Lista explícita de rutas, verbos y roles permitidos por el API Gateway
ROUTE_POLICIES: List[RouteDefinition] = [
    # --- CLIENTS ---
    RouteDefinition(http_verb="POST", path_pattern=r"/api/v1/clients/login", service="clients", is_public=True),
    RouteDefinition(http_verb="POST", path_pattern=r"/api/v1/clients/register", service="clients", is_public=True),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/clients/profile", service="clients", allowed_roles=ALL_AUTHENTICATED_ROLES),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/clients", service="clients", allowed_roles=["admin"]),
    RouteDefinition(http_verb="POST", path_pattern=r"/api/v1/clients/admin-create", service="clients", allowed_roles=["admin"]),
    RouteDefinition(http_verb="PUT", path_pattern=r"/api/v1/clients/[^/]+/role", service="clients", allowed_roles=["admin"]),
    RouteDefinition(http_verb="DELETE", path_pattern=r"/api/v1/clients/[^/]+", service="clients", allowed_roles=["admin"]),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/clients/[^/]+", service="clients", allowed_roles=ALL_AUTHENTICATED_ROLES),

    # --- INVENTORY ---
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/inventory/products", service="inventory", is_public=True),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/inventory/products/[^/]+", service="inventory", is_public=True),
    RouteDefinition(http_verb="POST", path_pattern=r"/api/v1/inventory/products", service="inventory", allowed_roles=["admin"]),
    RouteDefinition(http_verb="PUT", path_pattern=r"/api/v1/inventory/products/[^/]+", service="inventory", allowed_roles=["admin"]),
    RouteDefinition(http_verb="DELETE", path_pattern=r"/api/v1/inventory/products/[^/]+", service="inventory", allowed_roles=["admin"]),

    # --- ORDERS ---
    RouteDefinition(http_verb="POST", path_pattern=r"/api/v1/orders", service="orders", allowed_roles=["cliente", "admin"]),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/orders", service="orders", allowed_roles=ALL_AUTHENTICATED_ROLES),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/orders/[^/]+", service="orders", allowed_roles=ALL_AUTHENTICATED_ROLES),
    RouteDefinition(http_verb="PUT", path_pattern=r"/api/v1/orders/[^/]+/status", service="orders", allowed_roles=["cliente", "despacho", "admin"]),

    # --- PAYMENTS ---
    RouteDefinition(http_verb="POST", path_pattern=r"/api/v1/payments", service="payments", allowed_roles=["cliente", "cajero", "admin"]),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/payments", service="payments", allowed_roles=["cajero", "admin"]),
    RouteDefinition(http_verb="GET", path_pattern=r"/api/v1/payments/order/[^/]+", service="payments", allowed_roles=["cliente", "cajero", "admin"]),
]


def find_matching_route(method: str, full_path: str) -> Optional[RouteDefinition]:
    normalized = full_path.rstrip("/") or "/"
    for route in ROUTE_POLICIES:
        if route.matches(method, normalized):
            return route
    return None
