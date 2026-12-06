<?php

// admin-sidebar.php - Menú de Navegación Lateral Reutilizable para Administración

// Detectar automáticamente la página activa usando el nombre de archivo ejecutable
$currentPage = basename($_SERVER['PHP_SELF']);
$adminName = $_SESSION['nombre'] ?? 'Administrador';
?>

<!-- Menú Lateral Nivel Admin -->
<div class="col-lg-3 col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 20px;">
        <div class="card-header bg-mariachi text-white p-3">
            <div class="d-flex align-items-center">
                <div class="bg-gold text-dark rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 42px; height: 42px;">
                    <i class="bi bi-shield-lock-fill fs-5"></i>
                </div>
                <div>
                    <h5 class="font-mariachi text-gold mb-0">Panel Admin</h5>
                    <small class="text-white-50">Hola, <?php echo htmlspecialchars($adminName); ?></small>
                </div>
            </div>
        </div>
        <div class="list-group list-group-flush p-2">
            <a href="index.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo ($currentPage === 'index.php') ? 'active bg-mariachi text-white fw-bold' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="productos.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo ($currentPage === 'productos.php') ? 'active bg-mariachi text-white fw-bold' : ''; ?>">
                <i class="bi bi-card-checklist me-2"></i>Mantenedor Productos
            </a>
            <a href="usuarios.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo ($currentPage === 'usuarios.php') ? 'active bg-mariachi text-white fw-bold' : ''; ?>">
                <i class="bi bi-people-fill me-2"></i>Gestión Usuarios
            </a>
            <a href="ventas.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 <?php echo ($currentPage === 'ventas.php') ? 'active bg-mariachi text-white fw-bold' : ''; ?>">
                <i class="bi bi-receipt me-2"></i>Control de Pedidos
            </a>
            <hr class="my-2">
            <a href="../index.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 text-mariachi fw-semibold">
                <i class="bi bi-box-arrow-left me-2"></i>Volver a la Web
            </a>
            <a href="../login.php?action=logout" class="list-group-item list-group-item-action border-0 rounded-3 text-danger fw-semibold">
                <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
            </a>
        </div>
    </div>
</div>
