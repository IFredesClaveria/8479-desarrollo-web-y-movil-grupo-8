<?php
/**
 * navbar.php - Barra de navegación superior y Modal de Login
 * Taquería "El Mariachi"
 */
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-mariachi sticky-top shadow-sm">
    <div class="container">
        <!-- Logo con la fuente temática "El Mariachi" -->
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
                    <a class="nav-link px-3 <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        <i class="bi bi-house-door me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo (basename($_SERVER['PHP_SELF']) == 'delivery.php') ? 'active' : ''; ?>" href="delivery.php">
                        <i class="bi bi-menu-button-wide me-1"></i> Delivery / Menú
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 position-relative <?php echo (basename($_SERVER['PHP_SELF']) == 'carrito.php') ? 'active' : ''; ?>" href="carrito.php">
                        <i class="bi bi-cart3 me-1"></i> Carrito
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm" id="cart-badge">
                            0
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo (basename($_SERVER['PHP_SELF']) == 'nosotros.php') ? 'active' : ''; ?>" href="nosotros.php">
                        <i class="bi bi-people me-1"></i> Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo (basename($_SERVER['PHP_SELF']) == 'contacto.php') ? 'active' : ''; ?>" href="contacto.php">
                        <i class="bi bi-envelope me-1"></i> Contacto
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0 d-none" id="nav-admin-item">
                    <a id="nav-admin-btn" href="admin/index.php" class="btn btn-outline-warning text-gold fw-bold rounded-pill px-3 shadow-sm w-100 w-lg-auto text-center">
                        <i class="bi bi-shield-lock-fill me-1"></i> Panel Admin
                    </a>
                </li>
                <!-- Botón de Acceso -->
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a id="nav-auth-btn" href="login.php" class="btn btn-gold text-dark font-weight-bold rounded-pill px-4 shadow-sm w-100 w-lg-auto text-center">
                        <i class="bi bi-person-circle me-1"></i> Iniciar Sesión
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
function updateCartBadge() {
    try {
        const cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
        const totalItems = cart.reduce((sum, item) => sum + (parseInt(item.cantidad) || 1), 0);
        const badge = document.getElementById('cart-badge');
        if (badge) {
            badge.textContent = totalItems;
        }
    } catch(e) {
        console.error('Error actualizando contador del carrito:', e);
    }
}
document.addEventListener('DOMContentLoaded', updateCartBadge);
</script>

