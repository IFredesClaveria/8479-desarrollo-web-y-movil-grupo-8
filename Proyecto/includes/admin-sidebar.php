<?php
/**
 * admin-sidebar.php - Menú de Navegación Lateral Reutilizable para Administración
 * Taquería "El Mariachi"
 * Ubicación en el proyecto: Proyecto/includes/admin-sidebar.php
 */

// Detectar automáticamente la página activa usando el nombre de archivo ejecutable
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Menú Lateral Nivel Admin (Include Reutilizable) -->
<div class="col-lg-3 col-md-4">
    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center gap-2 mb-3 px-2">
                <i class="bi bi-shield-lock-fill text-mariachi fs-3"></i>
                <div>
                    <h6 class="fw-bold mb-0 text-mariachi">Panel Admin</h6>
                    <small class="text-muted">El Mariachi v1.0</small>
                </div>
            </div>
            <hr class="my-2">
            <div class="nav flex-column nav-pills gap-1">
                <a href="index.php" class="nav-link <?php echo ($currentPage === 'index.php') ? 'active bg-mariachi text-white fw-bold' : 'text-dark'; ?>">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="productos.php" class="nav-link <?php echo ($currentPage === 'productos.php') ? 'active bg-mariachi text-white fw-bold' : 'text-dark'; ?>">
                    <i class="bi bi-bag-check me-2"></i>Mantenedor Productos
                </a>
                <a href="usuarios.php" class="nav-link <?php echo ($currentPage === 'usuarios.php') ? 'active bg-mariachi text-white fw-bold' : 'text-dark'; ?>">
                    <i class="bi bi-people me-2"></i>Gestión Usuarios
                </a>
                <a href="ventas.php" class="nav-link <?php echo ($currentPage === 'ventas.php') ? 'active bg-mariachi text-white fw-bold' : 'text-dark'; ?>">
                    <i class="bi bi-receipt me-2"></i>Control de Pedidos
                </a>
            </div>
            <hr class="my-3">
            <a href="../index.php" class="btn btn-outline-danger w-100 rounded-pill btn-sm">
                <i class="bi bi-box-arrow-left me-1"></i> Volver a la Web
            </a>
        </div>
    </div>
</div>
