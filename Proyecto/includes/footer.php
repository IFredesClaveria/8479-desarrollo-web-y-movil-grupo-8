<?php
/**
 * footer.php - Pie de página y scripts JavaScript
 * Taquería "El Mariachi"
 */
?>
<footer class="footer-mariachi text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <!-- Columna 1: Branding y Descripción -->
            <div class="col-lg-4 col-md-6">
                <h4 class="font-mariachi text-gold display-6 mb-3">El Mariachi 🌮</h4>
                <p class="text-white-50">
                    Auténtico sabor mexicano a tu puerta. Especialistas en los mejores tacos, burritos artesanales y nachos con queso derretido.
                </p>
                <div class="d-flex gap-3 fs-5 mt-3">
                    <a href="#" class="text-white text-decoration-none hover-gold"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white text-decoration-none hover-gold"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white text-decoration-none hover-gold"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Columna 2: Navegación Rápida -->
            <div class="col-lg-4 col-md-6">
                <h5 class="text-gold fw-bold mb-3 border-bottom border-warning pb-2 d-inline-block">Enlaces Rápidos</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right text-gold me-1"></i> Inicio</a></li>
                    <li class="mb-2"><a href="delivery.php" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right text-gold me-1"></i> Delivery / Catálogo</a></li>
                    <li class="mb-2"><a href="carrito.php" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right text-gold me-1"></i> Mi Carrito de Compras</a></li>
                    <li class="mb-2"><a href="login.php" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right text-gold me-1"></i> Mi Cuenta / Acceso</a></li>
                    <li class="mb-2"><a href="admin/index.php" class="text-gold fw-semibold text-decoration-none"><i class="bi bi-shield-lock-fill text-gold me-1"></i> Panel de Administración</a></li>
                </ul>
            </div>

            <!-- Columna 3: Horarios y Cobertura -->
            <div class="col-lg-4 col-md-12">
                <h5 class="text-gold fw-bold mb-3 border-bottom border-warning pb-2 d-inline-block">Horario & Cobertura</h5>
                <p class="text-white-50 mb-1"><i class="bi bi-clock-history text-gold me-2"></i><strong>Lunes a Domingo:</strong> 12:00 - 23:30 hrs</p>
                <p class="text-white-50 mb-1"><i class="bi bi-truck text-gold me-2"></i><strong>Delivery Rápido:</strong> Cobertura en toda la comuna</p>
                <p class="text-white-50"><i class="bi bi-geo-alt-fill text-gold me-2"></i>Av. México #1910, Local 9</p>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start text-white-50 small">
                © <?php echo date('Y'); ?> <strong>El Mariachi</strong>. Todos los derechos reservados. Desarrollo Web & Móvil.
            </div>
            <div class="col-md-6 text-center text-md-end text-white-50 small mt-2 mt-md-0">
                <span>Diseñado para evaluación de Desarrollo Frontend</span>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle CDN (incluye Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Principal de Lógica Frontend -->
<script src="assets/js/main.js"></script>

</body>
</html>
