import httpx
from fastapi import Request, Response, HTTPException, status
from gateway_secrets import SecretProvider

secret_provider = SecretProvider()

class ServiceTarget:
    def __init__(self, base_url: str):
        self.base_url = base_url

    async def forward_request(self, request: Request, subpath: str) -> Response:
        url = f"{self.base_url}/{subpath}"
        if request.url.query:
            url += f"?{request.url.query}"

        headers = dict(request.headers)
        secret = secret_provider.get_gateway_internal_secret()
        headers["X-Gateway-Secret"] = secret
        headers.pop("host", None)

        # ================================================================= 
        # EVIDENCIA INSTRUCCIÓN 2: API GATEWAY (Secreto y Enrutamiento) 
        # =================================================================
        print(f"🔒 [GATEWAY SECRETS] Solicitada clave interna a SecretProvider -> Obtenida: {secret[:4]}****", flush=True)
        print(f"🔀 [GATEWAY ROUTER] Enrutando petición {request.method} hacia microservicio -> {url}", flush=True)
        # =================================================================

        body = await request.body()

        try:
            async with httpx.AsyncClient(timeout=10.0) as client:
                response = await client.request(
                    method=request.method,
                    url=url,
                    headers=headers,
                    content=body
                )
                return Response(
                    content=response.content,
                    status_code=response.status_code,
                    headers=dict(response.headers)
                )
        except httpx.RequestError as exc:
            raise HTTPException(
                status_code=status.HTTP_504_GATEWAY_TIMEOUT,
                detail=f"Error al comunicar con el microservicio interno: {str(exc)}"
            )
