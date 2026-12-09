from fastapi import FastAPI, APIRouter, Depends, HTTPException, Header, Query, status, Request
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import hmac
import uuid
import sys
import os
from pymongo import MongoClient
from passlib.context import CryptContext
from jose import jwt, JWTError

sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from models import (
    UserRole, UserStatus, UserBase, ClientRegister, 
    AdminCreateUser, UserOut, ClientOut, LoginRequest, 
    LoginResponse, LoginResponseData, UpdateUserRole
)

app = FastAPI(
    title="Taquería El Mariachi - Microservicio Clients & Users",
    description="Subsistema de Gestión de Identidad, Autenticación, Clientes y Personal de Administración (Evaluación 2)",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

MONGO_URI = os.getenv("MONGO_URI", "mongodb://mariachi-mongodb:27017")
DB_NAME = os.getenv("MONGO_DB_NAME", "mariachi_db")

client = MongoClient(MONGO_URI)
db = client[DB_NAME]
users_collection = db["clients"]

users_collection.create_index("email", unique=True)
users_collection.create_index("rut", unique=True)

pwd_context = CryptContext(schemes=["bcrypt"], deprecated="auto")

JWT_SECRET = os.getenv("JWT_SECRET")
if not JWT_SECRET:
    raise RuntimeError("La variable de entorno requerida 'JWT_SECRET' no está configurada.")
JWT_ALGORITHM = os.getenv("JWT_ALGORITHM", "HS256")

GATEWAY_INTERNAL_SECRET = os.getenv("GATEWAY_INTERNAL_SECRET")
if not GATEWAY_INTERNAL_SECRET:
    raise RuntimeError("La variable de entorno requerida 'GATEWAY_INTERNAL_SECRET' no está configurada.")


def verify_gateway_secret(
    x_gateway_secret: Optional[str] = Header(None, alias="X-Gateway-Secret")
):
    if not x_gateway_secret or not hmac.compare_digest(x_gateway_secret, GATEWAY_INTERNAL_SECRET):
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="Acceso directo no autorizado: secreto de Gateway inválido o faltante."
        )


def require_admin(x_user_role: Optional[str] = Header(None, alias="X-User-Role")):
    if x_user_role != "admin":
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="Acceso denegado: se requiere rol de administrador."
        )


router = APIRouter(dependencies=[Depends(verify_gateway_secret)])

# Función para hashear password
def hash_password(password: str):
    return pwd_context.hash(password)

# Función para verificar password (solo hashes bcrypt válidos)
def verify_password(plain_password: str, hashed_password: str) -> bool:
    if not (hashed_password.startswith("$2b$") or hashed_password.startswith("$2a$")):
        return False
    return pwd_context.verify(plain_password, hashed_password)

# Función para emitir tokens JWT válidos
def create_access_token(data: dict, expires_delta: int = 3600) -> str:
    to_encode = data.copy()
    expire = datetime.datetime.now(datetime.timezone.utc) + datetime.timedelta(seconds=expires_delta)
    to_encode.update({"exp": expire})
    return jwt.encode(to_encode, JWT_SECRET, algorithm=JWT_ALGORITHM)

# HEALTH CHECK
@app.get("/")
def health_check():
    total = users_collection.count_documents({})
    return {
        "service": "clients",
        "status": "healthy",
        "database": "mongodb",
        "total_users": total
    }

# SVC-CLI-01: POST /api/v1/clients/login
@router.post("/api/v1/clients/login", response_model=LoginResponse, status_code=status.HTTP_200_OK)
def login(payload: LoginRequest, request: Request):
    cid = request.headers.get("X-Correlation-ID", "-")
    user = users_collection.find_one({"email": {"$regex": f"^{payload.email}$", "$options": "i"}})

    if not user or not verify_password(payload.password, user["password"]):
        print(f"[CLIENTS] cid={cid} login=failed reason=invalid_credentials", flush=True)
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Credenciales inválidas. Verifique su email y contraseña."
        )

    if user["estado"] != UserStatus.ACTIVO:
        print(f"[CLIENTS] cid={cid} login=denied user_id={user['id']} reason=inactive", flush=True)
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="La cuenta se encuentra inactiva o suspendida."
        )

    token_payload = {
        "sub": user["id"],
        "client_id": user.get("client_id"),
        "email": user["email"],
        "rol": user["rol"]
    }
    real_token = create_access_token(data=token_payload, expires_delta=3600)

    print(f"[CLIENTS] cid={cid} login=success user_id={user['id']} rol={user['rol']}", flush=True)
    return LoginResponse(
        status="success",
        message="Autenticación exitosa",
        data=LoginResponseData(
            user_id=user["id"],
            client_id=user.get("client_id"),
            nombre=user["nombre"],
            email=user["email"],
            rol=user["rol"],
            access_token=real_token,
            expires_in=3600
        )
    )

# SVC-CLI-02: POST /api/v1/clients/register
@router.post("/api/v1/clients/register", status_code=status.HTTP_201_CREATED)
def register_client(payload: ClientRegister):

    # Validar si el email o el rut ya existen en MongoDB
    if users_collection.find_one({"email": {"$regex": f"^{payload.email}$", "$options": "i"}}):
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El correo electrónico ya está registrado.")
    if users_collection.find_one({"rut": payload.rut}):
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El RUT ingresado ya está registrado.")

    total_docs = users_collection.count_documents({})
    new_num = total_docs + 1041
    user_id = f"USR-{new_num}"
    client_id = f"CLI-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    new_user = {
        "id": user_id,
        "client_id": client_id,
        "rut": payload.rut,
        "nombre": payload.nombre,
        "email": payload.email,
        "telefono": payload.telefono,
        "password": hash_password(payload.password),
        "rol": UserRole.CLIENTE,
        "estado": UserStatus.ACTIVO,
        "comuna": payload.comuna,
        "direccion": payload.direccion,
        "created_at": now_iso
    }

    # Guardar cliente en colección 'clients'
    users_collection.insert_one(new_user)
    
    return {
        "status": "success",
        "message": "Cliente registrado exitosamente",
        "data": {
            "client_id": client_id,
            "user_id": user_id,
            "rut": payload.rut,
            "nombre": payload.nombre,
            "email": payload.email,
            "rol": UserRole.CLIENTE,
            "created_at": now_iso
        }
    }

# SVC-CLI-03: GET /api/v1/clients/profile
@router.get("/api/v1/clients/profile", status_code=status.HTTP_200_OK)
def get_profile(authorization: Optional[str] = Header(None)):
    if not authorization or not authorization.startswith("Bearer "):
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Token de autorización faltante o inválido.")
    
    raw_token = authorization.split(" ")[1]
    try:
        decoded_payload = jwt.decode(raw_token, JWT_SECRET, algorithms=[JWT_ALGORITHM])
        user_id = decoded_payload.get("sub")
        user = users_collection.find_one({"id": user_id})
    except JWTError:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Token JWT inválido o expirado")

    if not user:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail="No hay usuarios registrados en la base de datos."
        )
    
    return {
        "status": "success",
        "data": {
            "client_id": user.get("client_id"),
            "user_id": user["id"],
            "rut": user["rut"],
            "nombre": user["nombre"],
            "email": user["email"],
            "telefono": user["telefono"],
            "comuna": user.get("comuna"),
            "direccion": user.get("direccion"),
            "rol": user["rol"],
            "estado": user["estado"],
            "created_at": user["created_at"]
        }
    }

# SVC-CLI-04: GET /api/v1/clients
@router.get("/api/v1/clients", status_code=status.HTTP_200_OK, dependencies=[Depends(require_admin)])
def list_users(
    page: int = Query(1, ge=1),
    limit: int = Query(10, ge=1, le=100),
    rol: Optional[str] = None
):
    query = {}
    if rol:
        query["rol"] = rol

    skip = (page - 1) * limit
    cursor = users_collection.find(query).skip(skip).limit(limit)
    total_count = users_collection.count_documents(query)
    
    clean_data = [
        {
            "id": u["id"],
            "client_id": u.get("client_id"),
            "nombre": u["nombre"],
            "rut": u["rut"],
            "email": u["email"],
            "telefono": u["telefono"],
            "rol": u["rol"],
            "estado": u["estado"],
            "created_at": u["created_at"]
        }
        for u in cursor
    ]
    
    return {
        "status": "success",
        "total_users": total_count,
        "page": page,
        "limit": limit,
        "data": clean_data
    }

@router.get("/api/v1/clients/{id}", status_code=status.HTTP_200_OK)
def get_client_by_id(
    id: str,
    x_user_id: Optional[str] = Header(None, alias="X-User-Id"),
    x_user_role: Optional[str] = Header(None, alias="X-User-Role"),
    x_client_id: Optional[str] = Header(None, alias="X-Client-Id"),
):
    if not x_user_role:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Identidad de usuario requerida.")
    if x_user_role != "admin" and id not in {x_user_id, x_client_id}:
        raise HTTPException(status_code=status.HTTP_403_FORBIDDEN, detail="No tiene permiso para consultar otro usuario.")
    user = users_collection.find_one({"$or": [{"id": id}, {"client_id": id}]})
    if not user:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Usuario con ID '{id}' no encontrado.")
    return {
        "status": "success",
        "data": {
            "client_id": user.get("client_id"),
            "user_id": user["id"],
            "rut": user.get("rut", ""),
            "nombre": user.get("nombre", ""),
            "email": user.get("email", ""),
            "telefono": user.get("telefono"),
            "comuna": user.get("comuna"),
            "direccion": user.get("direccion"),
            "rol": user.get("rol", ""),
            "estado": user.get("estado", ""),
            "created_at": user.get("created_at", "")
        }
    }

# SVC-CLI-05: PUT /api/v1/clients/{id}/role
@router.put("/api/v1/clients/{id}/role", status_code=status.HTTP_200_OK, dependencies=[Depends(require_admin)])
def update_user_role(id: str, payload: UpdateUserRole):
    user = users_collection.find_one({"$or": [{"id": id}, {"client_id": id}]})
    if not user:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Usuario con ID '{id}' no encontrado.")

    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()

    users_collection.update_one(
        {"_id": user["_id"]},
        {"$set": {
            "rol": payload.rol,
            "estado": payload.estado,
            "updated_at": now_iso
        }}
    )
    
    return {
        "status": "success",
        "message": "Perfil y rol de usuario actualizado correctamente",
        "data": {
            "user_id": user["id"],
            "rol": payload.rol,
            "estado": payload.estado,
            "updated_at": now_iso
        }
    }

# SVC-CLI-06: POST /api/v1/clients/admin-create
@router.post("/api/v1/clients/admin-create", status_code=status.HTTP_201_CREATED, dependencies=[Depends(require_admin)])
def admin_create_user(payload: AdminCreateUser):
    if users_collection.find_one({"email": {"$regex": f"^{payload.email}$", "$options": "i"}}):
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El correo electrónico ya existe.")

    total_docs = users_collection.count_documents({})
    new_num = total_docs + 2000
    user_id = f"USR-{new_num}"
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    new_user = {
        "id": user_id,
        "client_id": None,
        "rut": payload.rut,
        "nombre": payload.nombre,
        "email": payload.email,
        "telefono": payload.telefono,
        "password": hash_password(payload.password),
        "rol": payload.rol,
        "estado": UserStatus.ACTIVO,
        "comuna": None,
        "direccion": None,
        "created_at": now_iso
    }

    users_collection.insert_one(new_user)
    
    return {
        "status": "success",
        "message": "Usuario administrativo creado exitosamente",
        "data": {
            "user_id": user_id,
            "rut": payload.rut,
            "nombre": payload.nombre,
            "email": payload.email,
            "rol": payload.rol,
            "estado": UserStatus.ACTIVO,
            "created_at": now_iso
        }
    }

# SVC-CLI-07: DELETE /api/v1/clients/{id}
@router.delete("/api/v1/clients/{id}", status_code=status.HTTP_200_OK, dependencies=[Depends(require_admin)])
def deactivate_user(id: str):
    user = users_collection.find_one({"$or": [{"id": id}, {"client_id": id}]})
    if not user:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Usuario con ID '{id}' no encontrado.")
    
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()

    users_collection.update_one(
        {"_id": user["_id"]},
        {"$set": {
            "estado": UserStatus.INACTIVO,
            "deactivated_at": now_iso
        }}
    )
    
    return {
        "status": "success",
        "message": "Usuario desactivado del sistema correctamente",
        "data": {
            "user_id": user["id"],
            "status": UserStatus.INACTIVO,
            "deactivated_at": now_iso
        }
    }


app.include_router(router)
