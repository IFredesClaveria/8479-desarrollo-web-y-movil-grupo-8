# 🌮 Taquería "El Mariachi" - Arquitectura Backend & Microservicios (Evaluación 2)

Bienvenido a la documentación de arquitectura e implementación backend del proyecto **Taquería "El Mariachi"**, desarrollado para la **Evaluación 2** de la asignatura **Desarrollo Web y Móvil (2026)**.

Este documento consolida la primera fase del backend (Módulos 1, 2 y 3), conectando las pantallas maquetadas en el frontend con una arquitectura distribuida de **4 microservicios privados independientes** (`clients`, `inventory`, `orders` y `payments`), sus contratos JSON actualizados, diagramas UML de dominio con jerarquía de clases y esquemas de persistencia real.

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
│   ├── clients/                # Subsistema de Gestión de Clientes, Usuarios y Autenticación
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
| **SVC-CLI-01** | CU1 (RF12) | `login.php` | Autenticar usuario y emitir sesión JWT | `POST /api/v1/clients/login` | Body: `email`, `password` | `200 OK` <br> `{ access_token, client_id, rol }` | `400 Bad Request`<br>`401 Unauthorized` | Restringido (Credenciales) | Anónimo |
| **SVC-CLI-02** | CU3 (RF5, RF6) | `login.php?action=register` | Registro público de nuevo cliente | `POST /api/v1/clients/register` | Body: `rut`, `nombre`, `email`, `telefono`, `comuna`, `direccion`, `password` | `201 Created` <br> `{ client_id, status }` | `400 Bad Request`<br>`409 Conflict (RUT/Email)` | Restringido (PII) | Anónimo |
| **SVC-CLI-03** | CU1 / General | `perfil.php` / Header | Consultar perfil de usuario activo | `GET /api/v1/clients/profile` | Header: `Authorization: Bearer <token>` | `200 OK` <br> Objeto Cliente / Usuario | `401 Unauthorized`<br>`404 Not Found` | Restringido (PII) | Autenticado |
| **SVC-CLI-04** | CU2 (RF10) | `admin/usuarios.php` | Listar usuarios y perfiles registrados | `GET /api/v1/clients` | Query: `page`, `limit`, `rol` | `200 OK` <br> Array de Usuarios | `401 Unauthorized`<br>`403 Forbidden` | Restringido (PII) | Admin |
| **SVC-CLI-05** | CU2 (RF10) | `admin/usuarios.php` | Modificar perfil / rol / estado de usuario | `PUT /api/v1/clients/{id}/role` | Path: `id`<br>Body: `rol`, `estado` | `200 OK` <br> `{ id, rol, estado, updated_at }` | `400 Bad Request`<br>`403 Forbidden`<br>`404 Not Found` | Restringido | Admin |
| **SVC-CLI-06** | CU2 (RF10) | `admin/usuarios.php` | Alta de usuario con perfil administrativo | `POST /api/v1/clients/admin-create` | Body: `rut`, `nombre`, `email`, `telefono`, `rol`, `password` | `201 Created` <br> `{ id, rol, created_at }` | `400 Bad Request`<br>`403 Forbidden`<br>`409 Conflict` | Restringido (PII) | Admin |
| **SVC-CLI-07** | CU2 (RF10) | `admin/usuarios.php` | Dar de baja / desactivar usuario | `DELETE /api/v1/clients/{id}` | Path: `id` | `200 OK` <br> `{ message, id, status }` | `403 Forbidden`<br>`404 Not Found` | Restringido | Admin |
| **SVC-INV-01** | CU4 (RF7) | `delivery.php` | Consultar catálogo del menú | `GET /api/v1/inventory/products` | Query: `category`, `available_only` | `200 OK` <br> Array de Productos | `400 Bad Request` | Público | Anónimo |
| **SVC-INV-02** | CU4 (RF7) | `delivery.php` (Modal) | Detalle de un platillo por ID | `GET /api/v1/inventory/products/{id}` | Path: `id` | `200 OK` <br> Objeto Producto | `400 Bad Request`<br>`404 Not Found` | Público | Anónimo |
| **SVC-INV-03** | CU4 (RF7) | `admin/productos.php` | Crear producto en el menú | `POST /api/v1/inventory/products` | Body: `nombre`, `categoria`, `precio`, `stock`, `descripcion`, `imagen_url` | `201 Created` <br> Producto Creado | `400 Bad Request`<br>`401 Unauthorized`<br>`403 Forbidden` | Público | Admin |
| **SVC-INV-04** | CU4 (RF7) | `admin/productos.php` | Actualizar precio / stock / disponibilidad | `PUT /api/v1/inventory/products/{id}` | Path: `id`<br>Body: Campos a modificar | `200 OK` <br> Producto Actualizado | `400 Bad Request`<br>`403 Forbidden`<br>`404 Not Found` | Público | Admin |
| **SVC-INV-05** | CU4 (RF7) | `admin/productos.php` | Deshabilitar / eliminar platillo del menú | `DELETE /api/v1/inventory/products/{id}` | Path: `id` | `200 OK` <br> `{ message, id, status }` | `403 Forbidden`<br>`404 Not Found` | Público | Admin |
| **SVC-ORD-01** | CU5 (RF8) | `carrito.php` | Crear pedido y reservar stock | `POST /api/v1/orders` | Body: `client_id`, `direccion_despacho`, `items` | `201 Created` <br> Objeto Pedido | `400 Bad Request`<br>`401 Unauthorized`<br>`409 Stock Insuficiente` | Personal | Autenticado |
| **SVC-ORD-02** | CU5 / General | `perfil.php` / `delivery.php` | Consultar estado de pedido / historial | `GET /api/v1/orders/{id}` | Path: `id` | `200 OK` <br> Detalle Pedido | `401 Unauthorized`<br>`404 Not Found` | Personal | Autenticado |
| **SVC-ORD-03** | CU2 (RF10) | `admin/ventas.php` | Control global de pedidos | `GET /api/v1/orders` | Query: `status`, `page`, `limit` | `200 OK` <br> Array de Pedidos | `401 Unauthorized`<br>`403 Forbidden` | Restringido | Admin / Despacho |
| **SVC-ORD-04** | CU2 / CU7 | `admin/ventas.php` / `carrito.php` | Actualizar estado de despacho / Anulación | `PUT /api/v1/orders/{id}/status` | Path: `id`<br>Body: `estado`, `motivo_anulacion` | `200 OK` <br> Objeto Actualizado | `400 Bad Request`<br>`403 Forbidden`<br>`404 Not Found` | Restringido | Admin / Despacho / Cliente |
| **SVC-PAY-01** | CU6 (RF9) | `carrito.php` | Procesar pago (WebPay/Efectivo) | `POST /api/v1/payments` | Body: `order_id`, `monto`, `medio_pago` | `201 Created` <br> Comprobante Pago | `400 Bad Request`<br>`402 Payment Required` | Restringido | Autenticado |
| **SVC-PAY-02** | CU6 (RF9) | `admin/ventas.php` | Ver comprobante de pago por pedido | `GET /api/v1/payments/order/{order_id}` | Path: `order_id` | `200 OK` <br> Transacción de Pago | `404 Not Found` | Restringido | Autenticado |

---

### 1.2 Especificación de Contratos JSON Completo

#### 🔑 Microservicio `clients`

##### **`SVC-CLI-01`: POST `/api/v1/clients/login`**
```json
// Request Payload (Autenticación para cualquier rol: cliente, cajero, despacho, admin)
{
  "email": "juan.perez@email.com",
  "password": "Password123!"
}

// Response Body (200 OK - El backend retorna el rol validado)
{
  "status": "success",
  "message": "Autenticación exitosa",
  "data": {
    "user_id": "USR-1042",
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
// Request Payload (Público - Asigna rol "cliente" por defecto)
{
  "rut": "18.452.109-2",
  "nombre": "Juan Pérez",
  "email": "juan.perez@email.com",
  "telefono": "+56912345678",
  "comuna": "Providencia",
  "direccion": "Av. México #1910, Dpto 402",
  "password": "Password123!"
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Cliente registrado exitosamente",
  "data": {
    "client_id": "CLI-1042",
    "user_id": "USR-1042",
    "rut": "18.452.109-2",
    "nombre": "Juan Pérez",
    "email": "juan.perez@email.com",
    "rol": "cliente",
    "created_at": "2026-11-06T10:00:00Z"
  }
}
```

##### **`SVC-CLI-03`: GET `/api/v1/clients/profile`**
```json
// Header: Authorization: Bearer <access_token>

// Response Body (200 OK)
{
  "status": "success",
  "data": {
    "client_id": "CLI-1042",
    "user_id": "USR-1042",
    "rut": "18.452.109-2",
    "nombre": "Juan Pérez",
    "email": "juan.perez@email.com",
    "telefono": "+56912345678",
    "comuna": "Providencia",
    "direccion": "Av. México #1910, Dpto 402",
    "rol": "cliente",
    "created_at": "2026-11-06T10:00:00Z"
  }
}
```

##### **`SVC-CLI-04`: GET `/api/v1/clients?page=1&limit=10`**
```json
// Response Body (200 OK - Exclusivo Admin)
{
  "status": "success",
  "total_users": 4,
  "data": [
    { "id": "USR-1042", "nombre": "Juan Pérez", "rut": "18.452.109-2", "email": "juan.perez@email.com", "rol": "cliente", "estado": "activo" },
    { "id": "USR-2001", "nombre": "Camila Soto", "rut": "19.123.456-7", "email": "c.soto@elmariachi.cl", "rol": "cajero", "estado": "activo" },
    { "id": "USR-3002", "nombre": "Rodrigo Morales", "rut": "16.890.123-K", "email": "r.morales@elmariachi.cl", "rol": "despacho", "estado": "activo" },
    { "id": "ADM-0001", "nombre": "Admin General", "rut": "15.678.901-4", "email": "admin@elmariachi.cl", "rol": "admin", "estado": "activo" }
  ]
}
```

##### **`SVC-CLI-05`: PUT `/api/v1/clients/USR-2001/role`**
```json
// Request Payload (Modificación de Perfil/Estado por Admin)
{
  "rol": "cajero",
  "estado": "activo"
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Perfil de usuario actualizado correctamente",
  "data": {
    "user_id": "USR-2001",
    "rol": "cajero",
    "estado": "activo",
    "updated_at": "2026-11-06T11:20:00Z"
  }
}
```

##### **`SVC-CLI-06`: POST `/api/v1/clients/admin-create`**
```json
// Request Payload (Creación de Usuario Administrativo por Admin)
{
  "rut": "17.890.123-4",
  "nombre": "Carlos Mendoza",
  "email": "carlos.mendoza@elmariachi.cl",
  "telefono": "+56987654321",
  "rol": "cajero",
  "password": "Password123!"
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Usuario administrativo creado exitosamente",
  "data": {
    "user_id": "USR-2005",
    "rut": "17.890.123-4",
    "nombre": "Carlos Mendoza",
    "email": "carlos.mendoza@elmariachi.cl",
    "rol": "cajero",
    "estado": "activo",
    "created_at": "2026-11-06T11:30:00Z"
  }
}
```

##### **`SVC-CLI-07`: DELETE `/api/v1/clients/USR-2001`**
```json
// Response Body (200 OK - Desactivación lógica)
{
  "status": "success",
  "message": "Usuario desactivado del sistema correctamente",
  "data": {
    "user_id": "USR-2001",
    "status": "inactivo",
    "deactivated_at": "2026-11-06T11:35:00Z"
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
// Response Body (200 OK - Modal Vista Rápida)
{
  "status": "success",
  "data": {
    "id": "PROD-001",
    "nombre": "Tacos al Pastor",
    "categoria": "Tacos",
    "precio": 5990,
    "stock": 45,
    "disponible": true,
    "descripcion": "3 tacos tradicionales en tortilla de maíz, carne adobada de cerdo, piña asada, cilantro y cebolla picada.",
    "imagen_url": "assets/img/tacos_pastor.jpg"
  }
}
```

##### **`SVC-INV-03`: POST `/api/v1/inventory/products`**
```json
// Request Payload (Creación de Producto en Mantenedor)
{
  "nombre": "Tacos de Birria",
  "categoria": "Tacos",
  "precio": 6490,
  "stock": 30,
  "descripcion": "3 tacos con carne de res deshebrada en su jugo, queso Oaxaca y caldo para sumergir (consomé).",
  "imagen_url": "assets/img/tacos_birria.jpg"
}

// Response Body (201 Created)
{
  "status": "success",
  "message": "Producto creado e incorporado al menú exitosamente",
  "data": {
    "id": "PROD-002",
    "nombre": "Tacos de Birria",
    "categoria": "Tacos",
    "precio": 6490,
    "stock": 30,
    "disponible": true,
    "created_at": "2026-11-06T12:00:00Z"
  }
}
```

##### **`SVC-INV-04`: PUT `/api/v1/inventory/products/PROD-001`**
```json
// Request Payload (Edición de Precio / Stock / Estado)
{
  "precio": 6290,
  "stock": 50,
  "disponible": true
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Producto actualizado correctamente",
  "data": {
    "id": "PROD-001",
    "precio": 6290,
    "stock": 50,
    "disponible": true,
    "updated_at": "2026-11-06T12:10:00Z"
  }
}
```

##### **`SVC-INV-05`: DELETE `/api/v1/inventory/products/PROD-003`**
```json
// Response Body (200 OK - Desactivación de Producto)
{
  "status": "success",
  "message": "Producto deshabilitado del menú de delivery",
  "data": {
    "id": "PROD-003",
    "disponible": false,
    "disabled_at": "2026-11-06T12:15:00Z"
  }
}
```

---

#### 📦 Microservicio `orders`

##### **`SVC-ORD-01`: POST `/api/v1/orders`**
```json
// Request Payload (Checkout en carrito.php)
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
  "message": "Pedido registrado exitosamente y stock reservado",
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
// Response Body (200 OK - Consulta de Pedido en perfil.php / delivery.php)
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
      { "product_id": "PROD-001", "nombre": "Tacos al Pastor", "cantidad": 2, "precio_unitario": 5990 },
      { "product_id": "PROD-002", "nombre": "Tacos de Birria", "cantidad": 1, "precio_unitario": 6490 }
    ]
  }
}
```

##### **`SVC-ORD-03`: GET `/api/v1/orders?status=todos`**
```json
// Response Body (200 OK - Control Global en admin/ventas.php)
{
  "status": "success",
  "total_orders": 3,
  "data": [
    { "order_id": "MAR-1042", "cliente": "Juan Pérez", "total": 18470, "estado": "en_preparacion", "fecha": "2026-11-06T14:15:00Z" },
    { "order_id": "MAR-1041", "cliente": "Camila Soto", "total": 12480, "estado": "en_camino", "fecha": "2026-11-06T13:40:00Z" },
    { "order_id": "MAR-1040", "cliente": "Rodrigo Morales", "total": 24990, "estado": "entregado", "fecha": "2026-11-06T12:10:00Z" }
  ]
}
```

##### **`SVC-ORD-04`: PUT `/api/v1/orders/MAR-1042/status`**
```json
// Request Payload (Actualización de Despacho en admin/ventas.php o Anulación CU7)
{
  "estado": "en_camino"
}

// Response Body (200 OK)
{
  "status": "success",
  "message": "Estado del pedido actualizado a en_camino",
  "data": {
    "order_id": "MAR-1042",
    "estado": "en_camino",
    "updated_at": "2026-11-06T14:30:00Z"
  }
}
```

---

#### 💳 Microservicio `payments`

##### **`SVC-PAY-01`: POST `/api/v1/payments`**
```json
// Request Payload (Procesar Pago en carrito.php)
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
// Response Body (200 OK - Comprobante de Pago en admin/ventas.php)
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

### 2.1 Diagrama UML en Mermaid (Editable con Jerarquía `Usuario` → `Cliente`)

```mermaid
classDiagram
    direction TB

    class Usuario {
        +String id
        +String rut
        +String nombre
        +String email
        +String telefono
        +String passwordHash
        +RolEnum rol
        +EstadoCuenta estado
        +DateTime createdAt
        +autenticar(email, password)
    }

    class Cliente {
        +String comunaDespacho
        +String direccionDespacho
        +consultarHistorial()
        +actualizarDireccion(comuna, direccion)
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
        +String descripcion
        +String imagenUrl
    }

    class Pedido {
        +String id
        +DateTime fechaHora
        +EstadoPedido estado
        +Double total
        +String direccionDespacho
        +String motivoAnulacion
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

    class ClientAccountService {
        <<service>>
        +login(email, password)
        +registerClient(rut, nombre, email, telefono, comuna, direccion, password)
        +getUserProfile(token)
    }

    class AdminUserManagementService {
        <<service>>
        +listUsers(page, limit, rol)
        +updateUserRole(id, rol, estado)
        +adminCreateUser(rut, nombre, email, telefono, rol, password)
        +deactivateUser(id)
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
        +createOrder(clientId, items, direccionDespacho)
        +getOrderById(id)
        +listOrders(status, page, limit)
        +updateOrderStatus(id, nuevoEstado, motivoAnulacion)
    }

    class PaymentsService {
        <<service>>
        +processPayment(orderId, medioPago, monto)
        +getPaymentByOrderId(orderId)
    }

    Usuario <|-- Cliente : es_un
    Cliente "1" -- "0..*" Pedido : realiza
    Pedido "1" -- "1..*" DetallePedido : contiene
    Producto "1" -- "0..*" DetallePedido : es_referenciado_en
    Categoria "1" -- "0..*" Producto : agrupa
    Pedido "1" -- "0..1" Pago : registra

    ClientAccountService ..> Usuario : autentica_y_obtiene_perfil
    ClientAccountService ..> Cliente : registra_cliente
    AdminUserManagementService ..> Usuario : gestiona_cuentas_personal
    InventoryService ..> Producto : usa
    InventoryService ..> Categoria : usa
    OrdersService ..> Pedido : usa
    OrdersService ..> DetallePedido : usa
    PaymentsService ..> Pago : usa
```

> **📌 Nota de Arquitectura & Nomenclatura del Subsistema:**  
> Por cumplimiento estricto con los requerimientos obligatorios de la rúbrica de la Evaluación 2 (*`inventory`, `orders`, `clients`, `payments`*), el microservicio físico se conserva con el nombre **`clients`** (escuchando en `/api/v1/clients`), pero opera conceptualmente como el **Subsistema de Gestión de Identidad, Autenticación y Usuarios** (*User & Client Management Service*). Este subsistema encapsula tanto los servicios de cuenta para clientes (`ClientAccountService`) como los de administración interna de usuarios (`AdminUserManagementService`), apoyándose en la superclase `Usuario` y su especialización `Cliente`.

---

### 2.2 Tabla de Relaciones, Generalización & Multiplicidades Explícitas

| Clase Origen | Clase Destino | Tipo Relación | Multiplicidad | Regla de Negocio / Justificación |
| :--- | :--- | :--- | :--- | :--- |
| **Usuario** | **Cliente** | Generalización (Herencia) | `1` a `0..1` | `Usuario` es la superclase abstracta que define atributos comunes de acceso (RUT, Nombre, Email, PasswordHash, Rol: *Cliente, Cajero, Despacho, Admin*). `Cliente` es la especialización para consumidores finales, agregando datos de entrega. |
| **Cliente** | **Pedido** | Asociación | `1` a `0..*` | Cada pedido es realizado por exactamente `1` cliente autenticado. Un cliente nuevo posee `0` pedidos históricos o `*` compras registradas en `perfil.php`. |
| **Pedido** | **DetallePedido** | Composición | `1` a `1..*` | Un pedido verificado contiene obligatoriamente `1..*` ítems consumibles (no existen pedidos vacíos). Si se cancela o destruye la orden, sus líneas de detalle dejan de existir. |
| **Producto** | **DetallePedido** | Asociación | `1` a `0..*` | Cada línea de detalle hace referencia a `1` producto del catálogo. Un producto puede aparecer en `0` pedidos (si es nuevo) o en `*` transacciones históricas. |
| **Categoría** | **Producto** | Agregación | `1` a `0..*` | Una categoría (ej: *Tacos, Burritos, Bebidas*) agrupa `0..*` productos. Todo producto pertenece a `1` categoría base. |
| **Pedido** | **Pago** | Asociación | `1` a `0..1` | Un pedido recién creado tiene `0` pagos (estado pendiente); al procesar la transacción se asocia exactamente `1` pago. Un pago responde a `1` solo pedido. |

---

## 💻 Módulo 3: Microservicios Privados & Modelos de Datos Base

### 3.1 Modelos de Datos en Python (Pydantic / FastAPI)

#### 1. Microservicio `clients` (`microservices/clients/models.py`)
```python
from pydantic import BaseModel, EmailStr
from typing import Optional, List
from enum import Enum

class UserRole(str, Enum):
    CLIENTE = "cliente"
    CAJERO = "cajero"
    DESPACHO = "despacho"
    ADMIN = "admin"

class UserStatus(str, Enum):
    ACTIVO = "activo"
    INACTIVO = "inactivo"

# Clase Base de Usuario (Superclase)
class UserBase(BaseModel):
    rut: str
    nombre: str
    email: EmailStr
    telefono: Optional[str] = None
    rol: UserRole = UserRole.CLIENTE
    estado: UserStatus = UserStatus.ACTIVO

# Especialización de Cliente (Hereda de UserBase)
class ClientRegister(BaseModel):
    rut: str
    nombre: str
    email: EmailStr
    telefono: str
    comuna: str
    direccion: str
    password: str

# Modelo para Alta de Usuario por Administrador
class AdminCreateUser(BaseModel):
    rut: str
    nombre: str
    email: EmailStr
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
    email: EmailStr
    password: str

class UpdateUserRole(BaseModel):
    rol: UserRole
    estado: UserStatus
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

class ProductUpdate(BaseModel):
    precio: Optional[float] = None
    stock: Optional[int] = None
    disponible: Optional[bool] = None

class ProductOut(ProductBase):
    id: str
    disponible: bool = True
```

#### 3. Microservicio `orders` (`microservices/orders/models.py`)
```python
from pydantic import BaseModel
from typing import List, Optional

class OrderItem(BaseModel):
    product_id: str
    cantidad: int
    precio_unitario: float

class OrderCreate(BaseModel):
    client_id: str
    direccion_despacho: str
    items: List[OrderItem]

class OrderStatusUpdate(BaseModel):
    estado: str  # en_preparacion, en_camino, entregado, cancelado
    motivo_anulacion: Optional[str] = None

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
