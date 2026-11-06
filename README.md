# 🌮 Taquería "El Mariachi" - Arquitectura Backend & Microservicios (Evaluación 2)

Bienvenido a la documentación de arquitectura e implementación backend del proyecto **Taquería "El Mariachi"**, desarrollado para la **Evaluación 2** de la asignatura **Desarrollo Web y Móvil (2026)**.

Este documento consolida la primera fase del backend (Módulos 1, 2 y 3), conectando las pantallas maquetadas en el frontend con una arquitectura distribuida de **4 microservicios privados independientes** (`clients`, `inventory`, `orders` y `payments`), sus contratos JSON, diagramas UML de dominio y esquemas de persistencia real.

---

## 📋 Tabla de Contenidos
- [Estructura General del Repositorio Backend](#-estructura-general-del-repositorio-backend)
- [Módulo 1: Servicios Derivados del Frontend & Contratos JSON](#-módulo-1-servicios-derivados-del-frontend--contratos-json)
- [Módulo 2: Diagrama UML de Clases del Dominio & Cardinalidades](#-módulo-2-diagrama-uml-de-clases-del-dominio--cardinalidades)
- [Módulo 3: Microservicios Privados & Modelos de Datos Base](#-módulo-3-microservicios-privados--modelos-de-datos-base)
- [Guía de Inicio Rápido & Próximos Pasos](#-guía-de-inicio-rápido--próximos-pasos)

---

## 📂 Estructura General del Repositorio Backend

```text
backend/
├── microservices/
│   ├── clients/                # Subsistema de Gestión de Clientes y Autenticación
│   │   ├── main.py
│   │   └── models.py
│   ├── inventory/              # Subsistema de Catálogo del Menú y Stock
│   │   ├── main.py
│   │   └── models.py
│   ├── orders/                 # Subsistema de Control de Pedidos y Despacho
│   │   ├── main.py
│   │   └── models.py
│   └── payments/               # Subsistema de Procesamiento de Pagos (WebPay/Efectivo)
│       ├── main.py
│       └── models.py
└── README.md                   # Documentación Oficial de Arquitectura
```

---

## 📊 Módulo 1: Servicios Derivados del Frontend & Contratos JSON

### 1.1 Matriz de Trazabilidad y Servicios REST

| ID Servicio | Requisito / CU | Pantalla Origen | Propósito del Servicio | Verbo y Ruta HTTP | Parámetros / Body | Respuesta Exitosa | Errores Posibles | Clasificación Datos | Acceso |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **SVC-CLI-01** | CU1 (RF12) | `login.php` | Autenticar usuario y emitir sesión | `POST /api/v1/clients/login` | Body: `email`, `password`, `perfil` | `200 OK` <br> `{ token, client_id, rol }` | `400 Bad Request`<br>`401 Unauthorized` | Restringido (Credenciales) | Anónimo |
| **SVC-CLI-02** | CU3 (RF5, RF6) | `login.php?action=register` | Registrar nuevo cliente | `POST /api/v1/clients/register` | Body: `rut`, `nombre`, `email`, `telefono`, `direccion`, `password` | `201 Created` <br> `{ client_id, status }` | `400 Bad Request`<br>`409 Conflict (RUT/Email)` | Restringido (PII) | Anónimo |
| **SVC-CLI-03** | CU1 / General | `index.php` / Header | Consultar perfil del cliente | `GET /api/v1/clients/profile` | Header: `Authorization: Bearer <token>` | `200 OK` <br> Objeto Cliente | `401 Unauthorized`<br>`404 Not Found` | Restringido (PII) | Autenticado |
| **SVC-CLI-04** | CU2 (RF10) | `admin/usuarios.php` | Listar usuarios registrados | `GET /api/v1/clients` | Query: `page`, `limit`, `rol` | `200 OK` <br> Array de Clientes | `401 Unauthorized`<br>`403 Forbidden` | Restringido (PII) | Admin |
| **SVC-CLI-05** | CU2 (RF10) | `admin/usuarios.php` | Modificar rol / permisos de usuario | `PUT /api/v1/clients/{id}/role` | Path: `id`<br>Body: `rol`, `estado` | `200 OK` <br> `{ id, rol, updated_at }` | `400 Bad Request`<br>`403 Forbidden`<br>`404 Not Found` | Restringido | Admin |
| **SVC-INV-01** | CU4 (RF7) | `delivery.php` | Consultar catálogo del menú | `GET /api/v1/inventory/products` | Query: `category`, `available_only` | `200 OK` <br> Array de Productos | `400 Bad Request` | Público | Anónimo |
| **SVC-INV-02** | CU4 (RF7) | `delivery.php` (Modal) | Detalle de un platillo por ID | `GET /api/v1/inventory/products/{id}` | Path: `id` | `200 OK` <br> Objeto Producto | `400 Bad Request`<br>`404 Not Found` | Público | Anónimo |
| **SVC-INV-03** | CU4 (RF7) | `admin/productos.php` | Crear producto en el menú | `POST /api/v1/inventory/products` | Body: `nombre`, `categoria`, `precio`, `stock`, `descripcion`, `imagen_url` | `201 Created` <br> Producto Creado | `400 Bad Request`<br>`401 Unauthorized`<br>`403 Forbidden` | Público | Admin |
| **SVC-INV-04** | CU4 (RF7) | `admin/productos.php` | Actualizar precio / stock / disponibilidad | `PUT /api/v1/inventory/products/{id}` | Path: `id`<br>Body: Campos a modificar | `200 OK` <br> Producto Actualizado | `400 Bad Request`<br>`403 Forbidden`<br>`404 Not Found` | Público | Admin |
| **SVC-INV-05** | CU4 (RF7) | `admin/productos.php` | Deshabilitar producto del menú | `DELETE /api/v1/inventory/products/{id}` | Path: `id` | `200 OK` <br> `{ message, id, status }` | `403 Forbidden`<br>`404 Not Found` | Público | Admin |
| **SVC-ORD-01** | CU5 (RF8) | `carrito.php` | Crear pedido y reservar stock | `POST /api/v1/orders` | Body: `client_id`, `direccion_despacho`, `items` | `201 Created` <br> Objeto Pedido | `400 Bad Request`<br>`401 Unauthorized`<br>`409 Stock Insuficiente` | Personal | Autenticado |
| **SVC-ORD-02** | CU5 / General | `delivery.php` | Consultar estado de pedido | `GET /api/v1/orders/{id}` | Path: `id` | `200 OK` <br> Detalle Pedido | `401 Unauthorized`<br>`404 Not Found` | Personal | Autenticado |
| **SVC-ORD-03** | CU2 (RF10) | `admin/ventas.php` | Control global de pedidos | `GET /api/v1/orders` | Query: `status`, `page`, `limit` | `200 OK` <br> Array de Pedidos | `401 Unauthorized`<br>`403 Forbidden` | Restringido | Admin / Despacho |
| **SVC-ORD-04** | CU2 (RF10) | `admin/ventas.php` | Actualizar estado de despacho | `PUT /api/v1/orders/{id}/status` | Path: `id`<br>Body: `estado` | `200 OK` <br> Objeto Actualizado | `400 Bad Request`<br>`403 Forbidden`<br>`404 Not Found` | Restringido | Admin / Despacho |
| **SVC-PAY-01** | CU6 (RF9) | `carrito.php` | Procesar pago (WebPay/Efectivo) | `POST /api/v1/payments` | Body: `order_id`, `monto`, `medio_pago` | `201 Created` <br> Comprobante Pago | `400 Bad Request`<br>`402 Payment Required` | Restringido | Autenticado |
| **SVC-PAY-02** | CU6 (RF9) | `admin/ventas.php` | Ver comprobante de pago por pedido | `GET /api/v1/payments/order/{order_id}` | Path: `order_id` | `200 OK` <br> Transacción de Pago | `404 Not Found` | Restringido | Autenticado |

---

### 1.2 Especificación de Contratos JSON de los 16 Servicios

#### 🔑 Microservicio `clients`

##### **`SVC-CLI-01`: POST `/api/v1/clients/login`**
```json
// Request Payload
{
  "email": "juan.perez@email.com",
  "password": "Password123!",
  "perfil": "cliente"
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Autenticación exitosa",
  "data": {
    "client_id": "CLI-1042",
    "nombre": "Juan Pérez",
    "email": "juan.perez@email.com",
    "rol": "cliente",
    "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "expires_in": 3600
  }
}
```

##### **`SVC-CLI-02`: POST `/api/v1/clients/register`**
```json
// Request Payload
{
  "rut": "18.452.109-2",
  "nombre": "Juan Pérez",
  "email": "juan.perez@email.com",
  "telefono": "+56912345678",
  "direccion": "Av. México #1910, Providencia",
  "password": "Password123!"
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Cliente registrado exitosamente",
  "data": {
    "client_id": "CLI-1042",
    "rut": "18.452.109-2",
    "nombre": "Juan Pérez",
    "email": "juan.perez@email.com",
    "created_at": "2026-11-06T10:00:00Z"
  }
}
```

##### **`SVC-CLI-03`: GET `/api/v1/clients/profile`**
```json
// Request Headers
// Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

// Response Body (200 OK)
{
  "status": "success",
  "data": {
    "client_id": "CLI-1042",
    "rut": "18.452.109-2",
    "nombre": "Juan Pérez",
    "email": "juan.perez@email.com",
    "telefono": "+56912345678",
    "direccion": "Av. México #1910, Providencia",
    "rol": "cliente"
  }
}
```

##### **`SVC-CLI-04`: GET `/api/v1/clients?page=1&limit=10&rol=cliente`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "page": 1,
  "limit": 10,
  "total_records": 1,
  "data": [
    {
      "client_id": "CLI-1042",
      "rut": "18.452.109-2",
      "nombre": "Juan Pérez",
      "email": "juan.perez@email.com",
      "rol": "cliente",
      "estado": "activo"
    }
  ]
}
```

##### **`SVC-CLI-05`: PUT `/api/v1/clients/CLI-1042/role`**
```json
// Request Payload
{
  "rol": "cajero",
  "estado": "activo"
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Rol de usuario actualizado correctamente",
  "data": {
    "client_id": "CLI-1042",
    "rol_nuevo": "cajero",
    "updated_at": "2026-11-06T10:15:00Z"
  }
}
```

---

#### 🌮 Microservicio `inventory`

##### **`SVC-INV-01`: GET `/api/v1/inventory/products?category=Tacos&available_only=true`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "total_items": 2,
  "data": [
    {
      "id": "PROD-001",
      "nombre": "Tacos al Pastor",
      "categoria": "Tacos",
      "precio": 5990,
      "disponible": true,
      "stock": 45,
      "imagen_url": "assets/img/tacos_pastor.jpg"
    },
    {
      "id": "PROD-002",
      "nombre": "Tacos de Birria",
      "categoria": "Tacos",
      "precio": 6490,
      "disponible": true,
      "stock": 30,
      "imagen_url": "assets/img/tacos_birria.jpg"
    }
  ]
}
```

##### **`SVC-INV-02`: GET `/api/v1/inventory/products/PROD-001`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "data": {
    "id": "PROD-001",
    "nombre": "Tacos al Pastor",
    "categoria": "Tacos",
    "precio": 5990,
    "stock": 45,
    "disponible": true,
    "descripcion": "Tortilla de maíz casera, carne de cerdo marinada al achiote, piña asada, cilantro y cebolla.",
    "imagen_url": "assets/img/tacos_pastor.jpg"
  }
}
```

##### **`SVC-INV-03`: POST `/api/v1/inventory/products`**
```json
// Request Payload
{
  "nombre": "Burrito Supreme",
  "categoria": "Burritos",
  "precio": 6990,
  "stock": 50,
  "descripcion": "Tortilla gigante de trigo con carne asada, frijoles refritos y queso cheddar.",
  "imagen_url": "assets/img/burrito_supreme.jpg"
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Producto agregado exitosamente al catálogo",
  "data": {
    "id": "PROD-003",
    "nombre": "Burrito Supreme",
    "categoria": "Burritos",
    "precio": 6990,
    "stock": 50,
    "disponible": true,
    "created_at": "2026-11-06T10:20:00Z"
  }
}
```

##### **`SVC-INV-04`: PUT `/api/v1/inventory/products/PROD-001`**
```json
// Request Payload
{
  "precio": 6290,
  "stock": 60
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Producto actualizado correctamente",
  "data": {
    "id": "PROD-001",
    "precio": 6290,
    "stock": 60,
    "updated_at": "2026-11-06T11:00:00Z"
  }
}
```

##### **`SVC-INV-05`: DELETE `/api/v1/inventory/products/PROD-003`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "message": "Producto desactivado del menú",
  "data": {
    "id": "PROD-003",
    "disponible": false,
    "deleted_at": "2026-11-06T11:05:00Z"
  }
}
```

---

#### 📦 Microservicio `orders`

##### **`SVC-ORD-01`: POST `/api/v1/orders`**
```json
// Request Payload
{
  "client_id": "CLI-1042",
  "direccion_despacho": "Av. México #1910, Providencia",
  "items": [
    { "product_id": "PROD-001", "cantidad": 2, "precio_unitario": 5990 },
    { "product_id": "PROD-002", "cantidad": 1, "precio_unitario": 6490 }
  ]
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Pedido registrado exitosamente",
  "data": {
    "order_id": "MAR-1042",
    "client_id": "CLI-1042",
    "total": 18470,
    "estado": "en_preparacion",
    "created_at": "2026-11-06T14:15:00Z"
  }
}
```

##### **`SVC-ORD-02`: GET `/api/v1/orders/MAR-1042`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "data": {
    "order_id": "MAR-1042",
    "client_id": "CLI-1042",
    "direccion_despacho": "Av. México #1910, Providencia",
    "total": 18470,
    "estado": "en_preparacion",
    "created_at": "2026-11-06T14:15:00Z",
    "items": [
      { "product_id": "PROD-001", "cantidad": 2, "precio_unitario": 5990, "subtotal": 11980 },
      { "product_id": "PROD-002", "cantidad": 1, "precio_unitario": 6490, "subtotal": 6490 }
    ]
  }
}
```

##### **`SVC-ORD-03`: GET `/api/v1/orders?status=en_preparacion&page=1&limit=10`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "page": 1,
  "limit": 10,
  "total_records": 1,
  "data": [
    {
      "order_id": "MAR-1042",
      "client_id": "CLI-1042",
      "total": 18470,
      "estado": "en_preparacion",
      "created_at": "2026-11-06T14:15:00Z"
    }
  ]
}
```

##### **`SVC-ORD-04`: PUT `/api/v1/orders/MAR-1042/status`**
```json
// Request Payload
{
  "estado": "en_camino"
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Estado del pedido actualizado a en_camino",
  "data": {
    "order_id": "MAR-1042",
    "estado_anterior": "en_preparacion",
    "estado_nuevo": "en_camino",
    "updated_at": "2026-11-06T14:30:00Z"
  }
}
```

---

#### 💳 Microservicio `payments`

##### **`SVC-PAY-01`: POST `/api/v1/payments`**
```json
// Request Payload
{
  "order_id": "MAR-1042",
  "monto": 18470,
  "medio_pago": "webpay"
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Pago procesado y aprobado mediante WebPay",
  "data": {
    "payment_id": "PAY-8841",
    "order_id": "MAR-1042",
    "monto": 18470,
    "medio_pago": "webpay",
    "estado": "aprobado",
    "transaction_date": "2026-11-06T14:16:00Z"
  }
}
```

##### **`SVC-PAY-02`: GET `/api/v1/payments/order/MAR-1042`**
```json
// Response Body (200 OK)
{
  "status": "success",
  "data": {
    "payment_id": "PAY-8841",
    "order_id": "MAR-1042",
    "monto": 18470,
    "medio_pago": "webpay",
    "estado": "aprobado",
    "transaction_date": "2026-11-06T14:16:00Z"
  }
}
```

---

## 🎨 Módulo 2: Diagrama UML de Clases del Dominio & Cardinalidades

### 2.1 Diagrama UML en Mermaid (Editable)

```mermaid
classDiagram
    direction TB
    
    class Cliente {
        +String id
        +String rut
        +String nombre
        +String email
        +String telefono
        +String passwordHash
        +Rol rol
    }

    class Direccion {
        +String id
        +String calle
        +String numero
        +String comuna
        +String ciudad
    }

    class Categoria {
        +String id
        +String nombre
        +String descripcion
    }

    class Producto {
        +String id
        +String nombre
        +Double precio
        +Int stock
        +Boolean disponible
        +String imagenUrl
    }

    class Pedido {
        +String id
        +DateTime fechaHora
        +EstadoPedido estado
        +Double total
    }

    class DetallePedido {
        +String id
        +Int cantidad
        +Double precioUnitario
        +Double subtotal
    }

    class Pago {
        +String id
        +Double monto
        +MedioPago medioPago
        +EstadoPago estado
        +DateTime fecha
    }

    class ClientsService {
        <<service>>
        +login(email, password, perfil)
        +register(rut, nombre, email, telefono, direccion, password)
        +getProfile(token)
        +listUsers(page, limit, rol)
        +updateUserRole(id, rol, estado)
    }

    class InventoryService {
        <<service>>
        +getProducts(category, availableOnly)
        +getProductById(id)
        +createProduct(nombre, categoria, precio, stock, descripcion, imagenUrl)
        +updateProduct(id, campos)
        +deleteProduct(id)
    }

    class OrdersService {
        <<service>>
        +createOrder(clientId, items, direccionId)
        +getOrderById(id)
        +listOrders(status, page, limit)
        +updateOrderStatus(id, nuevoEstado)
    }

    class PaymentsService {
        <<service>>
        +processPayment(orderId, medioPago, monto)
        +getPaymentByOrderId(orderId)
    }

    Cliente "1" -- "0..*" Direccion : posee
    Cliente "1" -- "0..*" Pedido : realiza
    Pedido "1" -- "1..*" DetallePedido : contiene
    Producto "1" -- "0..*" DetallePedido : es_referenciado_en
    Categoria "1" -- "0..*" Producto : agrupa
    Pedido "1" -- "0..1" Pago : registra

    ClientsService ..> Cliente : usa
    InventoryService ..> Producto : usa
    InventoryService ..> Categoria : usa
    OrdersService ..> Pedido : usa
    OrdersService ..> DetallePedido : usa
    PaymentsService ..> Pago : usa
```

---

### 2.2 Tabla de Relaciones & Multiplicidades Explícitas

| Clase Origen | Clase Destino | Multiplicidad | Regla de Negocio / Justificación |
| :--- | :--- | :--- | :--- |
| **Cliente** | **Dirección** | `1` a `0..*` | Todo registro de dirección pertenece obligatoriamente a `1` cliente. Un cliente nuevo puede tener `0` direcciones guardadas o registrar `*` direcciones de despacho. |
| **Cliente** | **Pedido** | `1` a `0..*` | Cada pedido es realizado por exactamente `1` cliente identificado. Un cliente puede tener `0` pedidos históricos o haber realizado `*` compras. |
| **Pedido** | **DetallePedido** | `1` a `1..*` | Un pedido verificado contiene obligatoriamente `1..*` ítems de consumo (no existen pedidos vacíos). Cada detalle pertenece a `1` solo pedido. |
| **Producto** | **DetallePedido** | `1` a `0..*` | Cada línea de detalle hace referencia a `1` producto del catálogo. Un producto puede aparecer en `0` detalles (si es nuevo) o en `*` pedidos históricos. |
| **Categoría** | **Producto** | `1` a `0..*` | Una categoría (ej: *Tacos, Bebidas*) agrupa `0..*` productos. Todo producto pertenece obligatoriamente a `1` categoría base. |
| **Pedido** | **Pago** | `1` a `0..1` | Un pedido recién creado tiene `0` pagos (estado pendiente); al procesarse la transacción se asocia exactamente `1` pago. Un pago responde a `1` solo pedido. |

---

## 💻 Módulo 3: Microservicios Privados & Modelos de Datos Base

### 3.1 Modelos de Datos en Python (Pydantic / FastAPI)

#### 1. Microservicio `clients` (`microservices/clients/models.py`)
```python
from pydantic import BaseModel, EmailStr
from typing import Optional

class ClientBase(BaseModel):
    rut: str
    nombre: str
    email: EmailStr
    telefono: str
    direccion: str
    rol: str = "cliente"

class ClientCreate(ClientBase):
    password: str

class ClientOut(ClientBase):
    id: str
    created_at: str

class LoginRequest(BaseModel):
    email: EmailStr
    password: str
    perfil: str = "cliente"
```

#### 2. Microservicio `inventory` (`microservices/inventory/models.py`)
```python
from pydantic import BaseModel
from typing import Optional

class ProductBase(BaseModel):
    nombre: str
    categoria: str
    precio: float
    stock: int
    descripcion: Optional[str] = None
    imagen_url: Optional[str] = None

class ProductCreate(ProductBase):
    pass

class ProductOut(ProductBase):
    id: str
    disponible: bool = True
```

#### 3. Microservicio `orders` (`microservices/orders/models.py`)
```python
from pydantic import BaseModel
from typing import List

class OrderItem(BaseModel):
    product_id: str
    cantidad: int
    precio_unitario: float

class OrderCreate(BaseModel):
    client_id: str
    direccion_despacho: str
    items: List[OrderItem]

class OrderOut(BaseModel):
    id: str
    client_id: str
    total: float
    estado: str = "en_preparacion"
    created_at: str
    items: List[OrderItem]
```

#### 4. Microservicio `payments` (`microservices/payments/models.py`)
```python
from pydantic import BaseModel

class PaymentRequest(BaseModel):
    order_id: str
    monto: float
    medio_pago: str  # webpay, efectivo

class PaymentOut(BaseModel):
    id: str
    order_id: str
    monto: float
    estado: str = "aprobado"
    fecha: str
```

---

## 🚀 Guía de Inicio Rápido & Próximos Pasos

### Ejecución Local de los Microservicios
```bash
# Navegar a la carpeta del microservicio correspondiente
cd backend/microservices/clients
uvicorn main:app --reload --port 8001

cd backend/microservices/inventory
uvicorn main:app --reload --port 8002

cd backend/microservices/orders
uvicorn main:app --reload --port 8003

cd backend/microservices/payments
uvicorn main:app --reload --port 8004
```

---

👥 **Asignatura:** Desarrollo Web y Móvil (2026)  
🌮 **Proyecto:** Taquería "El Mariachi" - Backend Evaluación 2


