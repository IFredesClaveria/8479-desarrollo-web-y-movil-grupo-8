import os


def _require_env(name: str) -> str:
    value = os.getenv(name)
    if not value:
        raise RuntimeError(f"La variable de entorno requerida '{name}' no está configurada.")
    return value


class SecretProvider:
    def get_jwt_secret(self) -> str:
        return _require_env("JWT_SECRET")

    def get_algorithm(self) -> str:
        return os.getenv("JWT_ALGORITHM", "HS256")

    def get_gateway_internal_secret(self) -> str:
        secret = os.getenv("GATEWAY_INTERNAL_SECRET") or os.getenv("X_GATEWAY_SECRET")
        if not secret:
            raise RuntimeError("La variable de entorno requerida 'GATEWAY_INTERNAL_SECRET' no está configurada.")
        return secret
