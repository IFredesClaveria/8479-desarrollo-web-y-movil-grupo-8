<?php
/**
 * navbar.php - Barra de navegación superior y Modal de Login
 * Taquería "El Mariachi"
 */
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-mariachi sticky-top shadow-sm">
    <div class="container">
        <!-- Logo con la fuente temática "El Mariachi" (RanchoCamino) -->
        <a class="navbar-brand logo-mariachi d-flex align-items-center" href="index.php">
            <span class="fs-2 me-2">🌮</span>
            <span class="brand-text">El Mariachi</span>
        </a>

        <!-- Botón Menú Colapsable para Móviles (Responsive Hamburger) -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMariachi" aria-controls="navbarMariachi" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Enlaces de Navegación -->
        <div class="collapse navbar-collapse" id="navbarMariachi">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-semibold align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link px-3" href="index.php">
                        <i class="bi bi-house-door me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="delivery.php">
                        <i class="bi bi-menu-button-wide me-1"></i> Delivery / Menú
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="nosotros.php">
                        <i class="bi bi-people me-1"></i> Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="contacto.php">
                        <i class="bi bi-envelope me-1"></i> Contacto
                    </a>
                </li>
                <!-- Carrito posicionado antes del botón de acceso -->
                <li class="nav-item">
                    <a class="nav-link px-3 position-relative" href="carrito.php">
                        <i class="bi bi-cart3 me-1"></i> Carrito
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm" id="cart-badge">
                            0
                        </span>
                    </a>
                </li>

                <!-- Acceso Directo al Panel de Administración -->
                <li class="nav-item">
                    <a class="nav-link px-3 text-warning fw-bold" href="admin/index.php">
                        <i class="bi bi-shield-lock-fill me-1"></i> Admin
                    </a>
                </li>
                
                <!-- Botón de Acceso (Modal de Login CU1) -->
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <button class="btn btn-gold text-dark font-weight-bold rounded-pill px-4 shadow-sm w-100 w-lg-auto" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="bi bi-person-circle me-1"></i> Iniciar Sesión
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Modal de Iniciar Sesión (CU1: Acceso por Perfiles) -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-mariachi text-white">
                <h5 class="modal-title font-mariachi fs-3" id="loginModalLabel">
                    <i class="bi bi-shield-lock me-2"></i>Acceso - El Mariachi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formLogin" action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label fw-bold">Correo Electrónico / Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope-fill text-muted"></i></span>
                            <input type="email" class="form-control" id="loginEmail" name="email" placeholder="ejemplo@elmariachi.cl" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label fw-bold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-muted"></i></span>
                            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="loginPerfil" class="form-label fw-bold">Perfil de Usuario</label>
                        <select class="form-select" id="loginPerfil" name="perfil">
                            <option value="cliente" selected>Cliente</option>
                            <option value="cajero">Cajero Virtual</option>
                            <option value="despacho">Encargado de Despacho</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-mariachi btn-lg font-weight-bold">Ingresar</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-between bg-light">
                <a href="admin/index.php" class="text-decoration-none text-muted small"><i class="bi bi-gear-fill me-1"></i> Ir al Panel Admin</a>
                <p class="mb-0 text-muted small">
                    ¿Aún no tienes cuenta? <a href="login.php?action=register" class="text-mariachi fw-bold">Regístrate (CU3)</a>
                </p>
            </div>
        </div>
    </div>
</div>
