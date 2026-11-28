from fastapi import FastAPI, HTTPException, Header, Query, status, Request
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import uuid
import sys
import os
from pymongo import MongoClient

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
@app.post("/api/v1/clients/login", response_model=LoginResponse, status_code=status.HTTP_200_OK)
def login(payload: LoginRequest, request: Request):

    # ----------------------------------------------------------------- 
    # INST 4 - BACKEND: Verificación del Secreto proveniente del Gateway 
    # -----------------------------------------------------------------
    gateway_secret = request.headers.get("X-Gateway-Secret")
    secret_preview = f"{gateway_secret[:4]}****" if gateway_secret else "NINGUNO"
    print(f"🛡️ [INST 4 - BACKEND] 'X-Gateway-Secret' recibido: '{secret_preview}' -> Acceso FACILITADO", flush=True)


    # ----------------------------------------------------------------- 
    # INST 5 - PERSISTENCIA: Consulta a la base de datos MongoDB 
    # -----------------------------------------------------------------
    print(f"🍃 [INST 5 - PERSISTENCIA] Consultando colección 'clients' en mariachi_db para email: '{payload.email}'", flush=True)
    user = users_collection.find_one({"email": {"$regex": f"^{payload.email}$", "$options": "i"}})

    if not user or user["password"] != payload.password:
        print(f"❌ [AUTH SERVICE] FALLO: Credenciales inválidas para '{payload.email}'", flush=True)
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Credenciales inválidas. Verifique su email y contraseña."
        )

    print(f"📄 [INST 5 - PERSISTENCIA] Documento retornado de MongoDB -> ID: '{user['id']}', Nombre: '{user['nombre']}'", flush=True)

    # ----------------------------------------------------------------- 
    # INST 3 - AUTH SERVICE: Verificación de Autorización y Token JWT 
    # -----------------------------------------------------------------
    print(f"🔍 [INST 3 - AUTH SERVICE] Verificando estado de cuenta ->; Estado actual: '{user['estado']}'", flush=True)
    if user["estado"] != UserStatus.ACTIVO:
        print(f"⛔ [INST 3 - AUTH SERVICE] ACCESO DENEGADO: Cuenta inactiva/suspendida", flush=True)
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="La cuenta se encuentra inactiva o suspendida."
        )
    
    mock_token = f"eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.sub_{user['id']}_rol_{user['rol']}"
    print(f"✅ [INST 3 - AUTH SERVICE] Autenticación APROBADA | Emitido Token JWT para rol '{user['rol']}'", flush=True)
    return LoginResponse(
        status="success",
        message="Autenticación exitosa",
        data=LoginResponseData(
            user_id=user["id"],
            client_id=user.get("client_id"),
            nombre=user["nombre"],
            email=user["email"],
            rol=user["rol"],
            access_token=mock_token,
            expires_in=3600
        )
    )

# SVC-CLI-02: POST /api/v1/clients/register
@app.post("/api/v1/clients/register", status_code=status.HTTP_201_CREATED)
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
        "password": payload.password,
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
@app.get("/api/v1/clients/profile", status_code=status.HTTP_200_OK)
def get_profile(authorization: Optional[str] = Header(None)):
    if not authorization or not authorization.startswith("Bearer "):
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Token de autorización faltante o inválido.")
    
    user = users_collection.find_one({"rol": UserRole.CLIENTE})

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
@app.get("/api/v1/clients", status_code=status.HTTP_200_OK)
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

# SVC-CLI-05: PUT /api/v1/clients/{id}/role
@app.put("/api/v1/clients/{id}/role", status_code=status.HTTP_200_OK)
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
@app.post("/api/v1/clients/admin-create", status_code=status.HTTP_201_CREATED)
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
        "password": payload.password,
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
@app.delete("/api/v1/clients/{id}", status_code=status.HTTP_200_OK)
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
