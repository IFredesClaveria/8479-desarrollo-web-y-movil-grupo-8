from pydantic import BaseModel
from typing import Optional, List
from enum import Enum

# Roles de usuario
class UserRole(str, Enum):
    CLIENTE = "cliente"
    CAJERO = "cajero"
    DESPACHO = "despacho"
    ADMIN = "admin"

# Estado de usuario
class UserStatus(str, Enum):
    ACTIVO = "activo"
    INACTIVO = "inactivo"

# Modelo de usuario base (Superclase)
class UserBase(BaseModel):
    rut: str
    nombre: str
    email: str
    telefono: Optional[str] = None
    rol: UserRole = UserRole.CLIENTE
    estado: UserStatus = UserStatus.ACTIVO

# Registro público de clientes
class ClientRegister(BaseModel):
    rut: str
    nombre: str
    email: str
    telefono: str
    comuna: str
    direccion: str
    password: str

# Creación de usuarios (empleados) para el admin
class AdminCreateUser(BaseModel):
    rut: str
    nombre: str
    email: str
    telefono: Optional[str] = None
    rol: UserRole
    password: str

class UserOut(UserBase):
    id: str
    created_at: str

class ClientOut(UserOut):
    client_id: str
    comuna: str
    direccion: str

class LoginRequest(BaseModel):
    email: str
    password: str

class LoginResponseData(BaseModel):
    user_id: str
    client_id: Optional[str] = None
    nombre: str
    email: str
    rol: str
    access_token: str
    expires_in: int = 3600

class LoginResponse(BaseModel):
    status: str = "success"
    message: str
    data: LoginResponseData

class UpdateUserRole(BaseModel):
    rol: UserRole
    estado: UserStatus
