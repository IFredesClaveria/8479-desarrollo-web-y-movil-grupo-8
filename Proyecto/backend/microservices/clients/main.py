from fastapi import FastAPI, HTTPException, Header, Query, status
from fastapi.middleware.cors import CORSMiddleware
from typing import Optional, List
import datetime
import uuid
import sys
import os

# Add local path for model imports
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

# Seed Data Store (In-Memory Database for Evaluation)
users_db = [
    {
        "id": "ADM-0001",
        "client_id": None,
        "rut": "15.678.901-4",
        "nombre": "Admin General",
        "email": "admin@elmariachi.cl",
        "telefono": "+56911112222",
        "password": "Password123!",
        "rol": UserRole.ADMIN,
        "estado": UserStatus.INACTIVO,
        "comuna": None,
        "direccion": None,
        "created_at": "2026-11-01T08:00:00Z"
    },
    {
        "id": "USR-2001",
        "client_id": None,
        "rut": "19.123.456-7",
        "nombre": "Camila Soto",
        "email": "c.soto@elmariachi.cl",
        "telefono": "+56933334444",
        "password": "Password123!",
        "rol": UserRole.CAJERO,
        "estado": UserStatus.ACTIVO,
        "comuna": None,
        "direccion": None,
        "created_at": "2026-11-02T09:30:00Z"
    },
    {
        "id": "USR-3002",
        "client_id": None,
        "rut": "16.890.123-K",
        "nombre": "Rodrigo Morales",
        "email": "r.morales@elmariachi.cl",
        "telefono": "+56955556666",
        "password": "Password123!",
        "rol": UserRole.DESPACHO,
        "estado": UserStatus.ACTIVO,
        "comuna": None,
        "direccion": None,
        "created_at": "2026-11-03T10:15:00Z"
    },
    {
        "id": "USR-1042",
        "client_id": "CLI-1042",
        "rut": "18.452.109-2",
        "nombre": "Juan Pérez",
        "email": "juan.perez@email.com",
        "telefono": "+56912345678",
        "password": "Password123!",
        "rol": UserRole.CLIENTE,
        "estado": UserStatus.ACTIVO,
        "comuna": "Providencia",
        "direccion": "Av. México #1910, Dpto 402",
        "created_at": "2026-11-06T10:00:00Z"
    }
]

@app.get("/")
def health_check():
    return {
        "service": "clients",
        "status": "healthy",
        "total_users": len(users_db)
    }

# SVC-CLI-01: POST /api/v1/clients/login
@app.post("/api/v1/clients/login", response_model=LoginResponse, status_code=status.HTTP_200_OK)
def login(payload: LoginRequest):
    user = next((u for u in users_db if u["email"].lower() == payload.email.lower()), None)
    if not user or user["password"] != payload.password:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Credenciales inválidas. Verifique su email y contraseña."
        )
    if user["estado"] != UserStatus.ACTIVO:
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="La cuenta se encuentra inactiva o suspendida."
        )
    
    mock_token = f"eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.sub_{user['id']}_rol_{user['rol']}"
    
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
    # Check if RUT or Email already exists
    if any(u["email"].lower() == payload.email.lower() for u in users_db):
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El correo electrónico ya está registrado.")
    if any(u["rut"] == payload.rut for u in users_db):
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El RUT ingresado ya está registrado.")
    
    new_num = len(users_db) + 1040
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
    users_db.append(new_user)
    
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
    
    # Return Juan Pérez by default or first matching token
    user = users_db[3]  # Default active client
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
    filtered = users_db
    if rol:
        filtered = [u for u in filtered if u["rol"] == rol]
    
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
        for u in filtered
    ]
    
    return {
        "status": "success",
        "total_users": len(clean_data),
        "page": page,
        "limit": limit,
        "data": clean_data
    }

# SVC-CLI-05: PUT /api/v1/clients/{id}/role
@app.put("/api/v1/clients/{id}/role", status_code=status.HTTP_200_OK)
def update_user_role(id: str, payload: UpdateUserRole):
    user = next((u for u in users_db if u["id"] == id or u.get("client_id") == id), None)
    if not user:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Usuario con ID '{id}' no encontrado.")
    
    user["rol"] = payload.rol
    user["estado"] = payload.estado
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    return {
        "status": "success",
        "message": "Perfil y rol de usuario actualizado correctamente",
        "data": {
            "user_id": user["id"],
            "rol": user["rol"],
            "estado": user["estado"],
            "updated_at": now_iso
        }
    }

# SVC-CLI-06: POST /api/v1/clients/admin-create
@app.post("/api/v1/clients/admin-create", status_code=status.HTTP_201_CREATED)
def admin_create_user(payload: AdminCreateUser):
    if any(u["email"].lower() == payload.email.lower() for u in users_db):
        raise HTTPException(status_code=status.HTTP_409_CONFLICT, detail="El correo electrónico ya existe.")
    
    new_num = len(users_db) + 2000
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
    users_db.append(new_user)
    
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
    user = next((u for u in users_db if u["id"] == id or u.get("client_id") == id), None)
    if not user:
        raise HTTPException(status_code=status.HTTP_404_NOT_FOUND, detail=f"Usuario con ID '{id}' no encontrado.")
    
    user["estado"] = UserStatus.INACTIVO
    now_iso = datetime.datetime.now(datetime.timezone.utc).isoformat()
    
    return {
        "status": "success",
        "message": "Usuario desactivado del sistema correctamente",
        "data": {
            "user_id": user["id"],
            "status": UserStatus.INACTIVO,
            "deactivated_at": now_iso
        }
    }
