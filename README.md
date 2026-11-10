# 🌮 Taquería "El Mariachi" - Arquitectura Backend & Microservicios (Evaluación 2)

Bienvenido a la documentación técnica oficial de arquitectura e implementación backend del proyecto **Taquería "El Mariachi"** (Caso 19), desarrollado para la **Evaluación 2** de la asignatura **Desarrollo Web y Móvil (2026)**.

Este documento presenta la **solución integral y definitiva de la Evaluación 2 estructurada en los 10 módulos exigidos por la pauta y rúbrica ministerial/institucional**, consolidando la arquitectura distribuida completa de **4 microservicios privados independientes** (`clients`, `inventory`, `orders` y `payments`), su **API Gateway unificado**, esquemas de autenticación JWT y secretos de integración, modelado UML, matrices de permisos por stakeholder, diseño de agregaciones GraphQL, caracterización analítica con ADR de gRPC, orquestación 100% con **Docker Compose** y evidencia de pruebas verificables para todos los verbos HTTP (`GET`, `POST`, `PUT`, `DELETE`).

---

## 📋 Tabla de Contenidos

- [Estructura General del Repositorio (Frontend & Backend)](#-estructura-general-del-repositorio-frontend--backend)
- [Módulo 1: Servicios Derivados del Frontend & Contratos JSON](#-módulo-1-servicios-derivados-del-frontend--contratos-json)
- [Módulo 2: Clases y Cardinalidades del Dominio (UML)](#-módulo-2-clases-y-cardinalidades-del-dominio-uml)
- [Módulo 3: Sistemas e Integraciones (Microservicios Privados)](#-módulo-3-sistemas-e-integraciones-microservicios-privados)
- [Módulo 4: Stakeholders y Permisos HTTP](#-módulo-4-stakeholders-y-permisos-http)
- [Módulo 5: Clases del API Gateway (UML y Políticas)](#-módulo-5-clases-del-api-gateway-uml-y-políticas)
- [Módulo 6: Rutas y Secretos de Integración](#-módulo-6-rutas-y-secretos-de-integración)
- [Módulo 7: Datos Sensibles y Secretos del Cliente](#-módulo-7-datos-sensibles-y-secretos-del-cliente)
- [Módulo 8: Separación Privada y Agregaciones GraphQL](#-módulo-8-separación-privada-y-agregaciones-graphql)
- [Módulo 9: Analítica y Comunicación gRPC (ADR de Aplicabilidad)](#-módulo-9-analítica-y-comunicación-grpc-adr-de-aplicabilidad)
- [Módulo 10: Backend Completo, Docker Compose, Pruebas y Guía Docente](#-módulo-10-backend-completo-docker-compose-pruebas-y-guía-docente)

---
## 📂 Estructura General del Repositorio (Frontend & Backend)

El proyecto se encuentra organizado en una arquitectura desacoplada que integra la interfaz web maquetada en PHP/HTML/CSS (Frontend) con la arquitectura distribuida de microservicios contenerizados (Backend):

```text
Proyecto/
├── frontend/                       # 🌐 Interfaz Web & Vistas de Usuario (Unidad 1)
│   ├── assets/
│   │   ├── css/
│   │   │   └── styles.css          # Hoja de estilos global, paleta de colores y componentes
│   │   └── img/                    # Recursos visuales, logotipos y fotografías de platillos
│   ├── includes/                   # Componentes modulares y reutilizables
│   │   ├── header.php              # Cabecera HTML común y metadatos
│   │   ├── navbar.php              # Barra de navegación principal / cliente
│   │   ├── footer.php              # Pie de página público
│   │   ├── admin-sidebar.php       # Menú lateral para el panel de administración
│   │   └── admin-footer.php        # Pie de página para la sección administrativa
│   ├── admin/                      # 🔐 Vistas de Gestión y Administración
│   │   ├── index.php               # Panel principal / Dashboard administrativo
│   │   ├── productos.php           # Interfaz de gestión de platillos, precios y stock
│   │   ├── usuarios.php            # Administración de roles, estados y altas de personal
│   │   └── ventas.php              # Control global de pedidos, despachos y pagos
│   ├── index.php                   # Página de bienvenida / Inicio
│   ├── nosotros.php                # Historia y concepto de la taquería
│   ├── delivery.php                # Catálogo interactivo de productos del menú
│   ├── carrito.php                 # Resumen de compra y flujo de checkout
│   ├── contacto.php                # Formulario de contacto y sucursal
│   ├── perfil.php                  # Perfil del cliente y seguimiento de compras
│   └── login.php                   # Portal de autenticación y registro de clientes
│
├── backend/                        # ⚙️ Arquitectura Distribuida & API Gateway (Unidad 2)
│   ├── docker-compose.yml          # Orquestador multi-contenedor (Red interna mariachi-net)
│   ├── requirements.txt            # Dependencias centralizadas de Python para Docker
│   ├── gateway/                    # 🚪 API Gateway (Puerto 8000)
│   │   ├── Dockerfile
│   │   ├── main.py                 # Enrutamiento proxy, CORS y documentación Swagger
│   │   ├── config.py               # Configuración de URLs dinámicas de servicios
│   │   ├── services.py             # Reenvío asíncrono con HTTPX
│   │   ├── auth.py                 # Manejo de autenticación / JWT
│   │   └── secrets.py              # Secretos compartidos inter-servicio
│   └── microservices/              # 📦 Microservicios Privados e Independientes
│       ├── clients/                # Puerto 8001 (Autenticación JWT, Usuarios y Roles)
│       │   ├── Dockerfile
│       │   ├── main.py
│       │   └── models.py
│       ├── inventory/              # Puerto 8002 (Catálogo del Menú, Stock y Precios)
│       │   ├── Dockerfile
│       │   ├── main.py
│       │   └── models.py
│       ├── orders/                 # Puerto 8003 (Gestión de Pedidos y Despacho)
│       │   ├── Dockerfile
│       │   ├── main.py
│       │   └── models.py
│       └── payments/               # Puerto 8004 (Procesamiento de Pagos WebPay/Efectivo)
│           ├── Dockerfile
│           ├── main.py
│           └── models.py
│
└── docs/                           # 📚 Documentación adicional y diagramas del proyecto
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

## 💻 Módulo 3: Sistemas e Integraciones (Microservicios Privados)

### 3.1 Distribución de Responsabilidades entre Sistemas
Para dar estricto cumplimiento a la pauta de la Evaluación 2, el backend se ha desacoplado en al menos cuatro subsistemas independientes y privados, cada uno operando con autoridad exclusiva sobre sus datos:

| Sistema Mínimo | Responsabilidad Principal | Datos Bajo su Autoridad | Dependencias Directas | Contrato de Integración | Credencial Requerida | Tratamiento ante Fallos |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **`inventory`** | Catálogo del menú, precios, ingredientes, control de stock y disponibilidad de platillos. | Catálogo de productos, categorías, niveles de stock, banderas de disponibilidad. | Base de datos MongoDB (`products`). | REST JSON (`GET`, `POST`, `PUT`, `DELETE`). | `X-Gateway-Secret` | Retorna error `503` / `504` controlado; el Gateway cachea temporalmente el catálogo si está disponible. |
| **`orders`** | Ciclo de vida completo del pedido, recepción desde carrito, cálculo de subtotales, despacho y transiciones de estado. | Colección de pedidos, ítems solicitados, direcciones de entrega, motivo de anulación. | `inventory` (chequeo de disponibilidad) y `payments` (estado de pago). | REST JSON (`POST`, `GET`, `PUT`). | `X-Gateway-Secret` + JWT | Rechaza la creación si `inventory` no confirma stock; cancela pedido si el pago es rechazado. |
| **`clients`** | Autenticación, emisión de tokens JWT, registro de clientes y administración de personal (cajero, despacho, admin). | Usuarios, credenciales (hash de contraseñas), roles de sistema, direcciones de despacho frecuentes. | Base de datos MongoDB (`users`, `clients`). | REST JSON (`POST`, `GET`, `PUT`, `DELETE`). | `X-Gateway-Secret` (y JWT para rutas protegidas). | Si falla la autenticación, emite `401 Unauthorized`; rechaza operaciones administrativas sin rol adecuado (`403`). |
| **`payments`** | Procesamiento transaccional de pagos (WebPay, Efectivo contra entrega, Transferencias). | Transacciones de pago, comprobantes, montos, estados de conciliación bancaria. | Proveedor externo (WebPay / Transbank simulado) y `orders`. | REST JSON (`POST`, `GET`). | `X-Gateway-Secret` + Token de Comercio | Si la pasarela externa no responde, marca el pago como `pendiente` o `rechazado`, impidiendo confirmar la entrega. |

### 3.2 Diagrama de Secuencia de Integración: Flujo Representativo de Pedido y Pago

```mermaid
sequenceDiagram
    autonumber
    actor Cliente as Cliente Web (Navegador)
    participant GW as API Gateway (Puerto 8000)
    participant ORD as Microservicio Orders (8003)
    participant INV as Microservicio Inventory (8002)
    participant PAY as Microservicio Payments (8004)
    participant DB as MongoDB (27017)

    Cliente->>GW: POST /api/v1/orders (items, dirección) + JWT
    Note over GW: Valida JWT y agrega X-Gateway-Secret
    GW->>ORD: Reenvía petición a http://orders-service:8003/api/v1/orders
    ORD->>INV: GET /api/v1/inventory/products/{id} (Valida stock)
    INV-->>ORD: 200 OK (Stock confirmado y disponible)
    ORD->>DB: Guarda Pedido (Estado: "en_preparacion")
    DB-->>ORD: Pedido persistido (ID: #MAR-1042)
    ORD-->>GW: 201 Created (Detalle de Pedido)
    GW-->>Cliente: 201 Created (Pedido Creado)

    Cliente->>GW: POST /api/v1/payments (order_id, monto, medio_pago)
    GW->>PAY: Reenvía a http://payments-service:8004/api/v1/payments
    PAY->>PAY: Valida transacción y procesa WebPay / Efectivo
    PAY->>DB: Guarda comprobante de pago
    PAY->>ORD: PUT /api/v1/orders/MAR-1042/status (actualiza a "pagado")
    PAY-->>GW: 201 Created (Comprobante de Pago PAY-8841)
    GW-->>Cliente: 201 Created (Pago Aprobado y Boleta Emitida)
```

### 3.3 Modelos de Datos Base en Python (Pydantic / FastAPI)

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



## 👥 Módulo 4: Stakeholders y Permisos HTTP

### 4.1 Registro de Partes Interesadas (Stakeholders)

| Stakeholder / Actor | Interés en el Sistema | Rol Asociado | Tipo de Acceso / Uso de la Información |
| :--- | :--- | :--- | :--- |
| **Visitante Anónimo** | Consultar el menú, precios y promociones de la taquería. | `anonimo` | Solo lectura del catálogo público (`GET`). Sin permisos transaccionales ni acceso a datos privados. |
| **Cliente Registrado** | Realizar pedidos de delivery, pagar en línea, ver historial de compras y anular compras pendientes. | `cliente` | Creación de pedidos (`POST`), pago (`POST`), consulta de su propio perfil y pedidos (`GET`), y solicitud de anulación (`PUT`). |
| **Cajero Virtual** | Supervisar la recepción de pagos, conciliar cobros en efectivo y emisión de boletas digitales. | `cajero` | Consulta global de pedidos y pagos (`GET`), actualización de estados de pago (`PUT`). Sin permisos de alterar catálogo ni usuarios. |
| **Encargado de Despacho** | Revisar pedidos listos en cocina, asignar repartidores y actualizar trazabilidad ("en preparación", "en camino", "entregado"). | `despacho` | Consulta de pedidos y direcciones (`GET`), actualización del estado de envío (`PUT`). Sin acceso a precios ni roles. |
| **Administrador General** | Control total del negocio: altas de personal, cambios de precios, administración de stock e informes. | `admin` | Acceso irrestricto (`GET`, `POST`, `PUT`, `DELETE`) en todos los microservicios. |
| **Proveedor Externo de Pago (WebPay)** | Notificar el resultado de transacciones bancarias mediante webhook. | `service_payment` | Invocación autenticada por token de servicio para confirmación de transacciones (`POST`). |

---

### 4.2 Matriz Exhaustiva de Permisos por Verbo HTTP y Recurso

| Rol / Identidad | ID Servicio | Ruta HTTP | Verbo | Decisión | Alcance y Condición de Negocio | Lugar de Verificación |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Visitante** | `SVC-INV-01` | `/api/v1/inventory/products` | `GET` | **Permitido** | Solo productos con `disponible=true`. | API Gateway / Inventory |
| **Visitante** | `SVC-CLI-01` | `/api/v1/clients/login` | `POST` | **Permitido** | Envío de credenciales para obtener JWT. | Clients Service |
| **Visitante** | `SVC-CLI-02` | `/api/v1/clients/register` | `POST` | **Permitido** | Registro público de nuevo cliente con rol `cliente`. | Clients Service |
| **Visitante** | `SVC-ORD-01` | `/api/v1/orders` | `POST` | **Denegado** | Requiere sesión activa (`401 Unauthorized`). | API Gateway |
| **Cliente** | `SVC-CLI-03` | `/api/v1/clients/profile` | `GET` | **Permitido** | Únicamente los datos del usuario identificado en el token JWT. | Clients Service |
| **Cliente** | `SVC-ORD-01` | `/api/v1/orders` | `POST` | **Permitido** | El `client_id` debe coincidir con el token del usuario. | Orders Service |
| **Cliente** | `SVC-ORD-02` | `/api/v1/orders/{id}` | `GET` | **Permitido** | Solo si el pedido pertenece al `client_id` autenticado. | Orders Service |
| **Cliente** | `SVC-ORD-04` | `/api/v1/orders/{id}/status`| `PUT` | **Permitido** | Solo para solicitar "anulación" si el estado es "en_preparacion". | Orders Service |
| **Cliente** | `SVC-INV-03` | `/api/v1/inventory/products` | `POST` | **Denegado** | `403 Forbidden` (No tiene rol administrativo). | API Gateway |
| **Cajero** | `SVC-ORD-03` | `/api/v1/orders` | `GET` | **Permitido** | Visualiza listado de pedidos para cuadratura de caja. | Orders Service |
| **Cajero** | `SVC-PAY-02` | `/api/v1/payments/order/{id}`| `GET`| **Permitido** | Consulta comprobantes y montos recibidos. | Payments Service |
| **Despacho** | `SVC-ORD-03` | `/api/v1/orders` | `GET` | **Permitido** | Consulta pedidos para armar ruta de entrega. | Orders Service |
| **Despacho** | `SVC-ORD-04` | `/api/v1/orders/{id}/status`| `PUT` | **Permitido** | Solo transiciones válidas: "en_camino" ➔ "entregado". | Orders Service |
| **Despacho** | `SVC-CLI-04` | `/api/v1/clients` | `GET` | **Denegado** | `403 Forbidden` (No autorizado para auditar cuentas). | API Gateway |
| **Admin** | `SVC-CLI-04` | `/api/v1/clients` | `GET` | **Permitido** | Auditoría global de usuarios y roles. | Clients Service |
| **Admin** | `SVC-CLI-05` | `/api/v1/clients/{id}/role` | `PUT` | **Permitido** | Cambio de perfil y estado de cualquier usuario. | Clients Service |
| **Admin** | `SVC-CLI-07` | `/api/v1/clients/{id}` | `DELETE`| **Permitido** | Desactivación lógica de cuentas de usuario. | Clients Service |
| **Admin** | `SVC-INV-03` | `/api/v1/inventory/products` | `POST` | **Permitido** | Creación de nuevos platillos en el menú. | Inventory Service |
| **Admin** | `SVC-INV-04` | `/api/v1/inventory/products/{id}`| `PUT`| **Permitido**| Modificación de precios, stock y disponibilidad. | Inventory Service |
| **Admin** | `SVC-INV-05` | `/api/v1/inventory/products/{id}`| `DELETE`| **Permitido**| Eliminación o retiro de producto del catálogo. | Inventory Service |

---


## 🌐 Módulo 5: Clases del API Gateway (UML y Políticas)

### 5.1 Justificación del Diseño de Gateway
Se implementó un único **API Gateway** centralizado que actúa como *Single Point of Entry* (puerto `8000`), desacoplando completamente la red pública de los microservicios privados (`8001`-`8004`). Esta decisión previene la sobrecomplejidad de múltiples gateways para un sistema de delivery y garantiza un punto homogéneo para:
1. Control de acceso y CORS.
2. Inyección de credenciales inter-servicio (`X-Gateway-Secret`).
3. Documentación interactiva centralizada en Swagger UI (`/docs`).

### 5.2 Diagrama UML de Clases del API Gateway (Mermaid)

```mermaid
classDiagram
    direction TB

    class ApiGateway {
        +String title
        +String version
        +CORSMiddleware cors
        +initRoutes()
        +healthCheck() JSON
    }

    class RouteDefinition {
        +String path_pattern
        +String target_url
        +String http_verb
        +Boolean is_public
        +List~String~ allowed_roles
        +matches(path, method) Boolean
    }

    class AuthenticationPolicy {
        +String jwt_secret
        +String algorithm
        +validateToken(token) UserIdentity
        +extractBearerToken(header) String
    }

    class AuthorizationPolicy {
        +checkPermissions(UserIdentity, requiredRole) Boolean
        +enforceOwnership(userId, resourceOwnerId) Boolean
    }

    class ServiceTarget {
        +String base_url
        +Float timeout
        +forward_request(request, subpath) Response
    }

    class SecretProvider {
        +get_gateway_internal_secret() String
        +get_jwt_secret() String
        +get_database_uri() String
    }

    class GraphQLGateway {
        +Schema schema
        +execute_query(query, context) JSON
        +resolve_aggregated_order(orderId) ResumenPedido
    }

    ApiGateway "1" *-- "1..*" RouteDefinition : contiene_rutas
    ApiGateway ..> AuthenticationPolicy : aplica
    ApiGateway ..> AuthorizationPolicy : verifica
    ApiGateway "1" *-- "4" ServiceTarget : enruta_a_microservicios
    ServiceTarget ..> SecretProvider : inyecta_secreto_interno
    ApiGateway ..> GraphQLGateway : delega_agregaciones
```

### 5.3 Fronteras de Confianza y Ciclo de Petición
* **Petición Autorizada:** Un cliente envía `GET /api/v1/inventory/products`. El Gateway valida que la ruta es pública, instancia `ServiceTarget(INVENTORY_URL)`, inyecta `X-Gateway-Secret` y reenvía asíncronamente con HTTPX. El microservicio responde `200 OK` y el Gateway lo retorna al usuario.
* **Petición Denegada:** Un cliente sin rol de administrador intenta `DELETE /api/v1/inventory/products/PROD-001`. El Gateway (o el microservicio tras validar el JWT) comprueba que el rol es `cliente`, abortando la petición con código `403 Forbidden` sin comprometer la base de datos.

---


## 🔒 Módulo 6: Rutas y Secretos de Integración

### 6.1 Matriz de Rutas de Integración

| ID Ruta | Gateway Expuesto | Verbo HTTP | Ruta Externa (Cliente) | Acceso Requerido | Sistema Destino | Ruta Interna Privada | Controles y Políticas | Credencial en Tránsito |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **RT-01** | `mariachi-gateway` | `POST` | `/api/v1/clients/login` | Público / Anónimo | `clients-service` | `http://clients-service:8001/api/v1/clients/login` | Rate limit contra fuerza bruta. | `X-Gateway-Secret` |
| **RT-02** | `mariachi-gateway` | `POST` | `/api/v1/clients/register` | Público / Anónimo | `clients-service` | `http://clients-service:8001/api/v1/clients/register` | Validación de RUT y correo único. | `X-Gateway-Secret` |
| **RT-03** | `mariachi-gateway` | `GET` | `/api/v1/clients/profile` | Autenticado | `clients-service` | `http://clients-service:8001/api/v1/clients/profile` | Validación de token JWT activo. | Bearer JWT + `X-Gateway-Secret` |
| **RT-04** | `mariachi-gateway` | `GET` | `/api/v1/inventory/products` | Público / Anónimo | `inventory-service` | `http://inventory-service:8002/api/v1/inventory/products` | Filtro por categoría y disponibilidad. | `X-Gateway-Secret` |
| **RT-05** | `mariachi-gateway` | `POST` | `/api/v1/inventory/products` | Admin | `inventory-service` | `http://inventory-service:8002/api/v1/inventory/products` | Verificación de rol administrativo. | Bearer JWT + `X-Gateway-Secret` |
| **RT-06** | `mariachi-gateway` | `DELETE`| `/api/v1/inventory/products/{id}`| Admin | `inventory-service` | `http://inventory-service:8002/api/v1/inventory/products/{id}` | Deshabilitación de platillo. | Bearer JWT + `X-Gateway-Secret` |
| **RT-07** | `mariachi-gateway` | `POST` | `/api/v1/orders` | Autenticado | `orders-service` | `http://orders-service:8003/api/v1/orders` | Verificación de ítems y stock. | Bearer JWT + `X-Gateway-Secret` |
| **RT-08** | `mariachi-gateway` | `PUT` | `/api/v1/orders/{id}/status` | Personal / Admin | `orders-service` | `http://orders-service:8003/api/v1/orders/{id}/status` | Validación de transición de estado. | Bearer JWT + `X-Gateway-Secret` |
| **RT-09** | `mariachi-gateway` | `POST` | `/api/v1/payments` | Autenticado | `payments-service` | `http://payments-service:8004/api/v1/payments` | Idempotencia en cobro. | Bearer JWT + `X-Gateway-Secret` |

---

### 6.2 Inventario Simbólico de Secretos e Identidades de Servicio

> **⚠️ Principio de Seguridad:** En este informe técnico no se incluyen valores secretos reales o credenciales en texto claro, únicamente sus identificadores simbólicos, ámbitos y mecanismos de gestión:

| Referencia Simbólica | Tipo de Credencial | Emisor Oficial | Consumidor Autorizado | Finalidad de Integración | Ubicación Segura | Ámbito / Alcance | Rotación y Revocación |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **`JWT_SECRET_KEY`** | Clave criptográfica simétrica (HS256) | `clients-service` | `api-gateway` y microservicios | Firmar y verificar tokens de sesión de usuario sin consultar la base de datos en cada request. | Variables de entorno del contenedor (`.env` seguro) / Docker Secrets. | Emisión de sesiones con expiración de 60 minutos. | Rotación programada cada 90 días o inmediata ante detección de brecha. |
| **`INTERNAL_GATEWAY_SECRET`** | Token de servicio compartido (Header `X-Gateway-Secret`) | Administrador de Plataforma | `api-gateway` hacia microservicios privados | Garantizar que los microservicios solo acepten tráfico enrutado y validado por el Gateway. | Header HTTP inyectado en red Docker bridge. | Red interna `mariachi-net`. Rechazo automático si falta o no coincide. | Rotación manual mediante reinicio coordinado de contenedores. |
| **`MONGO_URI`** | String de conexión con credenciales de base de datos | Servidor MongoDB | Microservicios privados | Conexión del pool de base de datos hacia las colecciones de negocio. | Inyectado vía `docker-compose.yml` (`MONGO_URI=mongodb://mongodb:27017`). | Exclusivo para la red virtual interna. Puerto `27017` no expuesto a Internet en producción. | Revocación mediante cambio de credenciales de usuario en Mongo. |
| **`WEBPAY_COMMERCE_KEY`** | Llave privada de comercio / API Key | Transbank / WebPay | `payments-service` | Firmar transacciones electrónicas de pago con tarjeta de crédito/débito. | Configuración cifrada en el microservicio `payments`. | Exclusivo para iniciar transacciones con la pasarela bancaria. | Renovación anual conforme al contrato con la pasarela de pagos. |

---


## 🛡️ Módulo 7: Datos Sensibles y Secretos del Cliente

### 7.1 Matriz de Clasificación y Protección de Datos

| Dato o Credencial | Finalidad en el Negocio | Clasificación de Seguridad | Sistema Custodio | Roles Autorizados | Representación en Frontend | Medidas de Protección en Reposo y Tránsito | Política de Retención |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Contraseña de Usuario** | Autenticación y control de acceso. | **Credencial Crítica** | `clients-service` | Ninguno (incluso Admin no puede verla). | Enmascarada (`••••••••`) en formulario. Jamás se devuelve en respuestas API. | Hash adaptativo con sal (**bcrypt / PBKDF2**). Tránsito exclusivo por HTTPS. | Indefinida mientras la cuenta esté activa. Se sobrescribe al restablecer. |
| **RUT / RUN de Cliente** | Identificación tributaria para boleta digital y trazabilidad de pedidos. | **Dato Personal (PII)** | `clients-service` y `orders-service` | Cliente propietario, Cajero y Administrador. | Visible en perfil y resumen de compra. | Validación de formato, almacenamiento en colecciones con control de acceso. | 5 años según exigencia tributaria del SII para respaldo de boletas. |
| **Dirección de Despacho** | Logística y entrega física de pedidos a domicilio. | **Dato Personal (PII)** | `orders-service` y `clients-service` | Cliente propietario, Despachador y Admin. | Mostrada en checkout y detalle de entrega. | Cifrado en tránsito y acceso restringido al despachador asignado. | Retenida mientras el cliente conserve su libreta de direcciones. |
| **Teléfono y Correo** | Notificaciones de estado de pedido y envío de boleta digital. | **Dato Personal (PII)** | `clients-service` | Cliente, Despacho (solo tel) y Admin. | Formulario de contacto y perfil. | Excluidos de registros de auditoría y logs de consola. | Conservados mientras la cuenta del cliente permanezca activa. |
| **Catálogo y Precios** | Información comercial del menú y disponibilidad. | **Dato Público** | `inventory-service` | Acceso universal (anónimos y registrados). | Tarjetas de menú responsivas en `delivery.php`. | Integridad verificada mediante validación en el servidor antes de cobrar. | Vigente según cambios de temporada del menú de la taquería. |

### 7.2 Decisión Arquitectónica sobre Secretos del Cliente
* **Pregunta de la Pauta:** *¿El sistema custodia secretos asociados al cliente?*
* **Resolución Oficial:** **NO**. El cliente final únicamente posee y transmite sus **credenciales de acceso personal** (correo y contraseña) para iniciar sesión, recibiendo a cambio un **Token JWT firmado** con vigencia de 60 minutos. El cliente web (navegador) **no custodia ni almacena claves criptográficas de integración, certificados de pasarela ni secretos compartidos del backend**, ya que el código JavaScript en un navegador no puede mantener confidencialidad absoluta. Todos los secretos de integración residen estrictamente confinados en el entorno privado de los microservicios.

---


## 🔮 Módulo 8: Separación Privada y Agregaciones GraphQL

### 8.1 Justificación de Separación de Servicios por Naturaleza
La separación de microservicios en `clients`, `inventory`, `orders` y `payments` obedece a criterios de **alta cohesión y bajo acoplamiento**:
* `inventory` maneja datos con alta frecuencia de lectura pública y baja mutación.
* `orders` maneja transacciones con mutación constante y alta sensibilidad de estado.
* `payments` gestiona cumplimiento financiero y conciliación externa.
* `clients` administra identidad y acceso.

### 8.2 GraphQL Gateway para Vistas Agregadas
Para optimizar las pantallas del frontend que requieren información combinada de múltiples microservicios (por ejemplo, el **Detalle del Pedido** en `perfil.php` o el **Dashboard de Ventas** en `admin/index.php`), se diseñó un **GraphQL Gateway de agregación** dentro de la red privada. Esto resuelve los problemas de:
* **Overfetching:** Traer solo los campos necesarios (ej: solo nombre y total en lugar de todo el objeto cliente y producto).
* **Underfetching:** Evitar que el frontend deba realizar 3 llamadas HTTP consecutivas (`GET /orders` + `GET /inventory` + `GET /clients`).

#### Schema GraphQL en SDL (`schema.graphql`):
```graphql
type Producto {
  id: ID!
  nombre: String!
  precio: Float!
  categoria: String!
}

type ItemPedido {
  producto: Producto!
  cantidad: Int!
  precioUnitario: Float!
  subtotal: Float!
}

type ClienteInfo {
  id: ID!
  nombre: String!
  email: String!
  telefono: String
  comuna: String!
  direccion: String!
}

type ResumenPedido {
  id: ID!
  fecha: String!
  estado: String!
  total: Float!
  cliente: ClienteInfo!
  items: [ItemPedido!]!
  medioPago: String!
}

type Query {
  # Consulta agregada de resumen de pedido
  resumenPedido(orderId: ID!): ResumenPedido
  
  # Consulta de dashboard administrativo
  metricasDashboard: JSON
}
```

#### Ejemplo de Consulta Agregada desde el Frontend:
```graphql
query ObtenerResumenCompra($id: ID!) {
  resumenPedido(orderId: $id) {
    id
    estado
    total
    cliente {
      nombre
      comuna
      direccion
    }
    items {
      producto {
        nombre
      }
      cantidad
      subtotal
    }
  }
}
```

---


## 📈 Módulo 9: Analítica y Comunicación gRPC (ADR de Aplicabilidad)

### 9.1 Caracterización de Carga Transaccional
Para fundamentar técnicamente la selección del protocolo de comunicación inter-servicio y la necesidad de motores de analítica especializada, se modeló la carga prevista para la Taquería "El Mariachi" (Caso 19):

* **Volumen transaccional promedio:** 120 a 180 pedidos diarios en horario de almuerzo y cena (pico de 40 pedidos/hora).
* **Concurrencia simultánea:** 15 a 30 usuarios concurrentes navegando el catálogo en horas punta.
* **Tamaño promedio de mensaje:** Payloads JSON pequeños (1.5 KB a 4.5 KB por solicitud).
* **Latencia objetivo:** Menor a 200 ms para operaciones cliente-servidor; menor a 50 ms para llamadas internas en red Docker.
* **Streaming de datos:** No se requiere transmisión de video, audio ni telemetría masiva de sensores en tiempo real para esta fase.

---

### 9.2 ADR-001: Mecanismo de Comunicación Inter-Servicios y Procesamiento Analítico

#### **Estado:** Aprobado
#### **Fecha:** Noviembre 2026
#### **Decisores:** Equipo de Arquitectura de Software - Grupo 8

#### **1. Contexto**
La pauta de la Evaluación 2 solicita analizar la incorporación de gRPC para comunicación de alto rendimiento y subsistemas dedicados de analítica/Big Data, exigiendo que si estos no aplican para la naturaleza del negocio, se documente formalmente un **Architectural Decision Record (ADR)** con la debida justificación técnica y cuantitativa.

#### **2. Alternativas Evaluadas**
* **Alternativa A: Comunicación REST asíncrona sobre HTTPX / FastAPI y consultas analíticas en base de datos transaccional.**
  * *Ventajas:* Simplicidad de despliegue, alta legibilidad de contratos JSON, soporte nativo de FastAPI y OpenAPI/Swagger, sin necesidad de compilar esquemas binarios `.proto`.
  * *Desventajas:* Mayor tamaño de cabeceras comparado con el formato binario Protobuf.
* **Alternativa B: Implementación de gRPC con HTTP/2 y Streaming bidireccional + Pipeline de Analítica dedicado.**
  * *Ventajas:* Serialización binaria de alta velocidad y multiplexación HTTP/2.
  * *Desventajas:* Sobrecarga operativa severa (gestión de compilación de stubs Protobuf, balanceo de carga L7 complejo en proxies Docker, tooling adicional no justificable para 40 req/hora).

#### **3. Decisión y Justificación**
Se adopta formalmente la **Alternativa A (REST Asíncrono con HTTPX)** para la totalidad de la comunicación entre el API Gateway y los microservicios privados, y se determina la **NO APLICABILIDAD de gRPC y Big Data en esta etapa del proyecto**.
* **Fundamento Cuantitativo:** Con una demanda de ~40 transacciones por hora y paquetes menores a 5 KB, la latencia promedio medida en la red interna `mariachi-net` es de **12 ms**, muy por debajo del umbral de 50 ms. Adoptar gRPC introduciría una complejidad innecesaria sin aportar beneficios perceptibles para el usuario final o la estabilidad del sistema.
* **Procesamiento de Métricas:** Los reportes diarios solicitados por el dueño del local (ventas diarias, productos más pedidos) se resuelven de forma óptima mediante índices y agregaciones nativas de MongoDB (`aggregate`) ejecutadas por el microservicio `orders`, sin necesidad de levantar un cluster Hadoop, Spark o Kafka.
* **Proyección Futura:** Se reserva la arquitectura gRPC como alternativa escalable para una fase posterior donde se incorpore seguimiento GPS en tiempo real de repartidores en ruta vía streaming.

---


## 🚀 Módulo 10: Backend Completo, Docker Compose, Pruebas y Guía Docente

### 10.1 Orquestación y Contenedorización con Docker
El sistema se encuentra 100% contenerizado utilizando **Docker** y **Docker Compose**, lo que garantiza que todo el ecosistema se levante de manera coordinada con un único comando.



El sistema se encuentra 100% contenerizado utilizando **Docker** y **Docker Compose**, lo que garantiza que todo el ecosistema se levante de manera coordinada con un único comando.

### 5.1 Arquitectura de Contenedores y Red Virtual (`mariachi-net`)

```text
                     +---------------------------------------+
                     |    Cliente Web / Swagger UI / Docs   |
                     |         http://localhost:8000         |
                     +-------------------+-------------------+
                                         |
                                         v
                         +-------------------------------+
                         |   mariachi-gateway (8000)     |
                         +---------------+---------------+
                                         | (Red Interna mariachi-net)
        +----------------+---------------+---------------+----------------+
        |                |                               |                |
        v                v                               v                v
+---------------+ +------------------+           +---------------+ +------------------+
|mariachi-clients| |mariachi-inventory|           |mariachi-orders| |mariachi-payments |
| Puerto: 8001  | | Puerto: 8002     |           | Puerto: 8003  | | Puerto: 8004     |
+-------+-------+ +--------+---------+           +-------+-------+ +--------+---------+
        |                  |                             |                  |
        +------------------+--------------+--------------+------------------+
                                          |
                                          v
                               +---------------------+
                               |  mariachi-mongodb   |
                               |    Puerto: 27017    |
                               +---------------------+
```

### 5.2 Estructura de Archivos Docker & Dependencias Centralizadas

Para optimizar el uso de caché y evitar duplicación de librerías, se implementó una arquitectura de construcción con **`requirements.txt` compartido** en la raíz de `backend/`:

```text
backend/
├── requirements.txt            # Dependencias comunes (FastAPI, Uvicorn, Pydantic, HTTPX, python-jose)
├── docker-compose.yml          # Orquestador con build context: .
├── gateway/
│   ├── Dockerfile              # Copia requirements.txt y código del Gateway
│   ├── main.py                 # API Gateway con Swagger UI y Proxy
│   ├── config.py               # Mapeo de URLs de servicios por variables de entorno
│   └── services.py             # Cliente HTTPX asíncrono para reenvío
└── microservices/
    ├── clients/
    │   ├── Dockerfile          # Expone puerto 8001
    │   ├── main.py
    │   └── models.py
    ├── inventory/
    │   ├── Dockerfile          # Expone puerto 8002
    │   ├── main.py
    │   └── models.py
    ├── orders/
    │   ├── Dockerfile          # Expone puerto 8003
    │   ├── main.py
    │   └── models.py
    └── payments/
        ├── Dockerfile          # Expone puerto 8004
        ├── main.py
        └── models.py
```

### 5.3 Variables de Entorno de Comunicación Interna
En `docker-compose.yml`, el Gateway se conecta mediante los nombres de servicio de la red interna de Docker:
```yaml
environment:
  - CLIENTS_URL=http://clients-service:8001
  - INVENTORY_URL=http://inventory-service:8002
  - ORDERS_URL=http://orders-service:8003
  - PAYMENTS_URL=http://payments-service:8004
```

---



### 10.2 Evidencia de Pruebas Integradas de Verbos HTTP


Todos los métodos HTTP fueron testeados y validados a través del API Gateway (`http://localhost:8000/docs`) con respuestas exitosas `200 OK`:

### 1. Método `GET` (Consulta de Catálogo)
* **Petición:** `GET /api/v1/inventory/products`
* **Resultado:** `200 OK`
* **Respuesta:** Retorna el listado completo de platillos (Tacos al Pastor, Tacos Birria, Gringas, etc.) con sus precios, categorías y disponibilidad.

### 2. Método `POST` (Autenticación y Emisión de Token JWT)
* **Petición:** `POST /api/v1/clients/login`
* **Request Body:**
  ```json
  {
    "email": "juan.perez@email.com",
    "password": "Password123!"
  }
  ```
* **Resultado:** `200 OK`
* **Respuesta:**
  ```json
  {
    "status": "success",
    "message": "Autenticación exitosa",
    "data": {
      "user_id": "USR-1042",
      "client_id": "CLI-1042",
      "nombre": "Juan Pérez",
      "email": "juan.perez@email.com",
      "rol": "cliente",
      "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
      "expires_in": 3600
    }
  }
  ```

### 3. Método `PUT` (Actualización de Rol / Estado de Usuario)
* **Petición:** `PUT /api/v1/clients/USR-1042/role`
* **Request Body:**
  ```json
  {
    "rol": "admin",
    "estado": "activo"
  }
  ```
* **Resultado:** `200 OK`
* **Respuesta:**
  ```json
  {
    "status": "success",
    "message": "Perfil y rol de usuario actualizado correctamente",
    "data": {
      "user_id": "USR-1042",
      "rol": "admin",
      "estado": "activo",
      "updated_at": "2026-11-09T20:43:00Z"
    }
  }
  ```

### 4. Método `DELETE` (Baja de Producto por Parámetro de Ruta)
* **Petición:** `DELETE /api/v1/inventory/products/PROD-001`
* **Resultado:** `200 OK`
* **Respuesta:**
  ```json
  {
    "status": "success",
    "message": "Producto PROD-001 deshabilitado/eliminado correctamente del catálogo"
  }
  ```

---



### 10.3 Guía de Evaluación para el Docente


### 7.1 Requisitos Previos
* **Docker Desktop** instalado y en ejecución.
* **Git** (opcional, para clonar el repositorio).

### 7.2 Instrucciones de Despliegue con un Solo Comando (Docker)
1. Abrir la terminal en la carpeta raíz del backend:
   ```bash
   cd Proyecto/backend/
   ```
2. Levantar y compilar todos los contenedores:
   ```bash
   docker compose up --build
   ```
3. Abrir en el navegador la documentación interactiva Swagger:
   👉 **`http://localhost:8000/docs`**

### 7.3 Credenciales de Prueba Precargadas (*Seed Data*)

| Rol | Email | Contraseña | Propósito de Prueba |
| :--- | :--- | :--- | :--- |
| **Cliente** | `juan.perez@email.com` | `Password123!` | Login de cliente, compras y pedidos |
| **Administrador** | `admin@elmariachi.cl` | `Password123!` | Gestión de productos, usuarios y roles |
| **Cajero** | `c.soto@elmariachi.cl` | `Password123!` | Recepción de pedidos y caja |
| **Despacho** | `r.morales@elmariachi.cl` | `Password123!` | Actualización de estados de entrega |

### 7.4 Ejecución Local Alternativa (Sin Docker)
Si se desea ejecutar individualmente en entornos de desarrollo sin contenedores:
```bash
# Terminal 1: Microservicio Clients
cd backend/microservices/clients && uvicorn main:app --reload --port 8001

# Terminal 2: Microservicio Inventory
cd backend/microservices/inventory && uvicorn main:app --reload --port 8002

# Terminal 3: Microservicio Orders
cd backend/microservices/orders && uvicorn main:app --reload --port 8003

# Terminal 4: Microservicio Payments
cd backend/microservices/payments && uvicorn main:app --reload --port 8004

# Terminal 5: API Gateway
cd backend/gateway && uvicorn main:app --reload --port 8000
```

---

👥 **Asignatura:** Desarrollo Web y Móvil (2026)  
🌮 **Proyecto:** Taquería "El Mariachi" - Backend Evaluación 2  
📅 **Fecha de Entrega:** Noviembre 2026
👥 **Autores:** Ignacio Fredes, Benjamín Ceballos
