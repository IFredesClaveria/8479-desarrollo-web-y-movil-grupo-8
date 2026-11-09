from pydantic import BaseModel
from typing import List, Optional
import os

class RouteDefinition(BaseModel):
    path_pattern: str
    target_url: str
    http_verb: str
    is_public: bool = False
    allowed_roles: List[str] = []

SERVICES = {
    "clients": os.getenv("CLIENTS_URL", "http://localhost:8001"),
    "inventory": os.getenv("INVENTORY_URL", "http://localhost:8002"),
    "orders": os.getenv("ORDERS_URL", "http://localhost:8003"),
    "payments": os.getenv("PAYMENTS_URL", "http://localhost:8004"),
}
