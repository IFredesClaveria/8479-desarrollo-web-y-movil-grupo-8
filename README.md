# 🌮 Taquería "El Mariachi" - Plataforma Web & Delivery

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/XAMPP-Apache-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

Bienvenido al repositorio oficial del proyecto **Taquería "El Mariachi"**, desarrollado para la asignatura de **Desarrollo Web y Móvil (2026)**. Este sistema es una solución web integral diseñada para la transformación digital de una taquería tradicional hacia un modelo de **ventas en línea y delivery**, ofreciendo una experiencia fluida tanto para clientes como para el equipo administrativo.

---

## 📋 Tabla de Contenidos
- [Características Principales](#-características-principales)
- [Tecnologías Utilizadas](#-tecnologías-utilizadas)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Casos de Uso Implementados](#-casos-de-uso-implementados)
- [Requisitos e Instalación](#-requisitos-e-instalación)
- [Paleta de Colores e Identidad Visual](#-paleta-de-colores-e-identidad-visual)
- [Créditos y Evaluación](#-créditos-y-evaluación)

---

## 🚀 Características Principales

- **Diseño Responsive & Mobile-First**: Interfaz adaptable a dispositivos móviles, tablets y ordenadores gracias a Bootstrap 5.3.
- **Acceso por Perfiles de Usuario (CU1)**: Vistas y permisos diferenciados para:
  - 👤 **Cliente**: Pedidos en línea, historial y seguimiento de delivery.
  - 💵 **Cajero Virtual**: Gestión de cobros y validación de pagos.
  - 🛵 **Encargado de Despacho**: Control logístico y actualización de envíos.
  - ⚙️ **Administrador**: Control total de productos, usuarios y ventas.
- **Registro de Clientes (CU3)**: Captura de datos personales y dirección exacta de despacho por comuna.
- **Catálogo Digital Interactivo**: Menú estructurado por categorías (Tacos, Burritos, Entradas/Nachos, Bebidas) con filtros rápidos.
- **Panel Administrativo Modular**: Módulo `admin/` organizado con navegación lateral reutilizable mediante `includes/admin-sidebar.php`.
- **Páginas Institucionales**: Secciones dedicadas de historia (`nosotros.php`) y contacto con mapa/FAQ (`contacto.php`).

---

## 🛠️ Tecnologías Utilizadas

- **Frontend**:
  - **HTML5** (Semántico)
  - **CSS3** (Variables CSS globales, Grid & Flexbox)
  - **Bootstrap 5.3** (Framework CSS responsive)
  - **Bootstrap Icons 1.11** (Iconografía vectorial)
  - **JavaScript (ES6+)** (Manipulación dinámica del DOM)
  - **Tipografía Personalizada**: `RanchoCamino` (DaFont) y `Poppins` (Google Fonts)
- **Backend**:
  - **PHP 8.x** (Arquitectura modular con `include` y procesamiento de formularios `$_POST`)
- **Entorno de Desarrollo**:
  - **XAMPP** (Servidor Web Apache)
  - **Git & GitHub** (Control de versiones y colaboración)

---

## 📂 Estructura del Proyecto

```text
Proyecto/
├── admin/                        # Módulo del Panel Administrativo
│   ├── index.php                 # Dashboard general y métricas KPI
│   ├── productos.php             # Mantenedor CRUD del menú
│   ├── usuarios.php              # Gestión de perfiles y permisos
│   └── ventas.php                # Control global de pedidos y envíos
├── assets/                       # Recursos estáticos
│   ├── css/
│   │   └── styles.css            # Hoja de estilos principal (Paleta institucional)
│   ├── fonts/
│   │   └── RanchoCamino.ttf      # Fuente tipográfica del logotipo
│   ├── img/                      # Imágenes del proyecto
│   └── js/
│       └── main.js               # Lógica JavaScript cliente
├── includes/                     # Componentes PHP reutilizables
│   ├── admin-sidebar.php         # Menú lateral dinámico para el área Admin
│   ├── footer.php                # Pie de página global e inclusión de scripts
│   ├── header.php                # Encabezado HTML y llamadas a CDN / fuentes
│   └── navbar.php                # Barra de navegación principal y modal Login
├── index.php                     # Página principal / Landing Page (Hero y Especialidades)
├── login.php                     # Autenticación de usuarios (CU1) y Registro (CU3)
├── delivery.php                  # Catálogo de productos y selección
├── carrito.php                   # Resumen de compra y Checkout
├── nosotros.php                  # Historia, Misión y Pilares de Calidad
└── contacto.php                  # Formulario de contacto, ubicación y FAQ
```

---

## 📌 Casos de Uso Implementados

| Caso de Uso | Descripción | Archivo Principal |
| :--- | :--- | :--- |
| **CU1** | **Iniciar Sesión**: Autenticación de usuarios con selector de perfil. | `login.php` / `includes/navbar.php` |
| **CU3** | **Registrar Cliente**: Captura de datos de contacto y dirección de despacho. | `login.php?action=register` |
| **CU-Admin 1** | **Mantenedor de Productos**: Alta, baja, modificación y estado del menú. | `admin/productos.php` |
| **CU-Admin 2** | **Gestión de Roles**: Asignación de permisos a usuarios registrados. | `admin/usuarios.php` |
| **CU-Admin 3** | **Control de Despacho**: Actualización del flujo de entrega de pedidos. | `admin/ventas.php` |

---

## ⚙️ Requisitos e Instalación

### Requisitos Previos
1. Tener instalado [XAMPP](https://www.apachefriends.org/) (con Apache y PHP 8.0+).
2. Tener instalado [Git](https://git-scm.com/).

### Pasos de Instalación Local
1. **Clonar el repositorio** dentro de la carpeta `htdocs` de XAMPP:
   ```bash
   cd c:/xampp/htdocs/
   git clone https://github.com/TU_USUARIO/Proyecto.git
   ```
2. **Descargar la fuente tipográfica**:
   - Descarga `RanchoCamino.ttf` desde [DaFont](https://www.dafont.com/es/rancho-camino.font).
   - Colócala en la ruta: `Proyecto/assets/fonts/RanchoCamino.ttf`.
3. **Iniciar el Servidor**:
   - Abre el Panel de Control de XAMPP e inicia el servicio **Apache**.
4. **Probar en el Navegador**:
   - **Página pública**: `http://localhost/Proyecto/index.php`
   - **Panel Admin**: `http://localhost/Proyecto/admin/index.php`
   - **Acceso / Registro**: `http://localhost/Proyecto/login.php`

---

## 🎨 Paleta de Colores e Identidad Visual

El diseño visual sigue la paleta institucional de la taquería:

- 🟢 **Verde Mexicano** (`#1B5E20`): Color primario de la marca y fondos principales.
- 🟡 **Dorado Caléndula** (`#F59E0B`): Color de acento para botones principales y logotipo.
- 🔴 **Rojo Intenso** (`#C62828`): Badges de oferta y alertas.
- ⚪ **Blanco Hueso** (`#FDFCF7`): Fondo neutro para mejorar la legibilidad.

---

## 👥 Créditos y Evaluación

- **Asignatura**: Desarrollo Web y Móvil (2026)
- **Proyecto**: Taquería "El Mariachi"
- **Desarrollado por**: Equipo de Trabajo Frontend & Backend
