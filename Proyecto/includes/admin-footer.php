<?php
/**
 * footer.php - Cierre de página y scripts JavaScript para el Panel Administrativo
 * Taquería "El Mariachi"
 */

// Detectar si estamos dentro de la carpeta admin/ para ajustar la ruta relativa
$basePath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>

<!-- Bootstrap 5 JS Bundle (Requerido para el funcionamiento de Modales y Dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script de Lógica Frontend -->
<script src="<?php echo $basePath; ?>assets/js/main.js"></script>

</body>
</html>
