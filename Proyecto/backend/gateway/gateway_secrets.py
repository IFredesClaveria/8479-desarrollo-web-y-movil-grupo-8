import os

class SecretProvider:
    def get_jwt_secret(self) -> str:
        return os.getenv("JWT_SECRET", "mariachi-super-secret-jwt-key-2026")
    
    def get_algorithm(self) -> str:
        return os.getenv("JWT_ALGORITHM", "HS256")
    
    def get_gateway_internal_secret(self) -> str:
        secret = os.getenv("GATEWAY_INTERNAL_SECRET") or os.getenv("X_GATEWAY_SECRET")
        return secret or "mariachi-internal-gateway-token-xyz987"