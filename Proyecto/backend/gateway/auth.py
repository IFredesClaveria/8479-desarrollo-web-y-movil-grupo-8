from fastapi import HTTPException, status
from jose import jwt, JWTError
from gateway_secrets import SecretProvider

secret_provider = SecretProvider()

class AuthenticationPolicy:
    def validate_token(self, token: str) -> dict:
        try:
            payload = jwt.decode(
                token, 
                secret_provider.get_jwt_secret(), 
                algorithms=[secret_provider.get_algorithm()]
            )
            return payload
        except JWTError:
            raise HTTPException(
                status_code=status.HTTP_401_UNAUTHORIZED,
                detail="Token de acceso inválido o expirado"
            )

class AuthorizationPolicy:
    def check_permission(self, user_role: str, allowed_roles: list) -> bool:
        if not allowed_roles:
            return True
        return user_role in allowed_roles
