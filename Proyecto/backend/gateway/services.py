import uuid
from typing import Optional
import httpx
from fastapi import Request, Response, HTTPException, status
from gateway_secrets import SecretProvider

secret_provider = SecretProvider()

# Cabeceras internas que nunca deben aceptarse desde el cliente externo
INTERNAL_IDENTITY_HEADERS = {
    "host",
    "content-length",
    "x-gateway-secret",
    "x-user-id",
    "x-user-role",
    "x-client-id",
}


class ServiceTarget:
    def __init__(self, base_url: str):
        self.base_url = base_url

    async def forward_request(
        self,
        request: Request,
        subpath: str,
        user_context: Optional[dict] = None,
    ) -> Response:
        url = f"{self.base_url}/{subpath}"
        if request.url.query:
            url += f"?{request.url.query}"

        correlation_id = request.headers.get("X-Correlation-ID") or str(uuid.uuid4())

        # Descartar cabeceras de identidad interna enviadas por el cliente
        headers = {
            k: v
            for k, v in request.headers.items()
            if k.lower() not in INTERNAL_IDENTITY_HEADERS
        }
        headers["X-Gateway-Secret"] = secret_provider.get_gateway_internal_secret()
        headers["X-Correlation-ID"] = correlation_id

        if user_context:
            headers["X-User-Id"] = str(user_context.get("sub", ""))
            headers["X-User-Role"] = str(user_context.get("rol", ""))
            if user_context.get("client_id"):
                headers["X-Client-Id"] = str(user_context["client_id"])

        role_log = user_context.get("rol", "anonimo") if user_context else "anonimo"
        print(
            f"[GATEWAY] cid={correlation_id} method={request.method} target={subpath} role={role_log}",
            flush=True,
        )

        body = await request.body()

        try:
            async with httpx.AsyncClient(timeout=10.0) as client:
                response = await client.request(
                    method=request.method,
                    url=url,
                    headers=headers,
                    content=body,
                )
                resp_headers = {
                    k: v
                    for k, v in response.headers.items()
                    if k.lower() not in {"content-length", "transfer-encoding", "content-encoding"}
                }
                resp_headers["X-Correlation-ID"] = correlation_id
                return Response(
                    content=response.content,
                    status_code=response.status_code,
                    headers=resp_headers,
                )
        except httpx.RequestError:
            raise HTTPException(
                status_code=status.HTTP_504_GATEWAY_TIMEOUT,
                detail="Servicio interno temporalmente no disponible.",
            )
