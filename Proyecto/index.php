<?php
// * index.php - Página Principal (Landing Page)

$pageTitle = "Inicio";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero  -->
<section class="hero-mariachi text-white py-5 position-relative">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 text-center text-lg-start">
                <span class="hero-badge mb-3">
                    🇲🇽 ¡El auténtico sabor de México!
                </span>
                <h1 class="display-3 font-mariachi text-gold mb-3">EL MARIACHI</h1>
                <p class="lead text-light mb-4">
                    Tacos artesanales, burritos gigantes y los nachos más crujientes. 
                    Pide en línea y te lo llevamos directo a tu puerta con la rapidez y sazón tradicional.
                </p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="delivery.php" class="btn btn-gold btn-lg text-dark fw-bold px-4 py-3 rounded-pill shadow">
                        <i class="bi bi-truck me-2"></i> Pedir en Línea
                    </a>
                    <a href="#destacados" class="btn btn-outline-light btn-lg fw-bold px-4 py-3 rounded-pill">
                        Ver Menú <i class="bi bi-arrow-down-short ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="position-relative d-inline-block">
                    <img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=800&q=80" 
                         alt="Tacos El Mariachi" 
                         class="img-fluid rounded-4 shadow-lg border border-3 border-warning hero-img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Productos Destacados -->
<section id="destacados" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 font-mariachi text-mariachi mb-2">Nuestras Especialidades</h2>
            <p class="text-muted lead">Los favoritos de nuestros clientes, preparados al momento</p>
            <div class="divider-mariachi mx-auto"></div>
        </div>

        <div class="row g-4">
            <!-- Card 1: Tacos -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <img src="https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80" 
                         class="card-img-top" alt="Tacos al Pastor" style="height: 220px; object-fit: cover;">
                    <div class="card-body text-center p-4">
                        <span class="badge bg-danger mb-2">Más Vendido</span>
                        <h4 class="card-title fw-bold text-mariachi">Tacos al Pastor</h4>
                        <p class="card-text text-muted">3 tacos en tortilla de maíz nixtamalizado, carne adobada, piña asada, cilantro y cebolla picada.</p>
                        <h5 class="text-gold fw-bold fs-4 mb-3">$5.990</h5>
                        <a href="delivery.php" class="btn btn-mariachi w-100 rounded-pill font-weight-bold">
                            <i class="bi bi-cart-plus me-1"></i> Pedir Tacos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Burritos -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <img src="https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=600&q=80" 
                         class="card-img-top" alt="Burrito Supreme" style="height: 220px; object-fit: cover;">
                    <div class="card-body text-center p-4">
                        <span class="badge bg-warning text-dark mb-2">Recomendado</span>
                        <h4 class="card-title fw-bold text-mariachi">Burrito Supreme</h4>
                        <p class="card-text text-muted">Tortilla gigante de trigo rellenada con carne, frijoles refritos, arroz mexicano, guacamole y queso fundido.</p>
                        <h5 class="text-gold fw-bold fs-4 mb-3">$6.990</h5>
                        <a href="delivery.php" class="btn btn-mariachi w-100 rounded-pill font-weight-bold">
                            <i class="bi bi-cart-plus me-1"></i> Pedir Burritos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3: Nachos -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <img src="https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?auto=format&fit=crop&w=600&q=80" 
                         class="card-img-top" alt="Nachos Especiales" style="height: 220px; object-fit: cover;">
                    <div class="card-body text-center p-4">
                        <span class="badge bg-success mb-2">Para Compartir</span>
                        <h4 class="card-title fw-bold text-mariachi">Nachos Especiales</h4>
                        <p class="card-text text-muted">Totopos crujientes bañados en abundante queso cheddar derretido, jalapeños, crema agria y pico de gallo.</p>
                        <h5 class="text-gold fw-bold fs-4 mb-3">$5.490</h5>
                        <a href="delivery.php" class="btn btn-mariachi w-100 rounded-pill font-weight-bold">
                            <i class="bi bi-cart-plus me-1"></i> Pedir Nachos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Información -->
<section class="py-5 bg-mariachi text-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-fire display-4 text-gold mb-3"></i>
                    <h5 class="fw-bold">Ingredientes Frescos</h5>
                    <p class="text-white-50 mb-0">Sazón 100% mexicana con tortillas e ingredientes elaborados día a día.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-stopwatch display-4 text-gold mb-3"></i>
                    <h5 class="fw-bold">Envío Rápido</h5>
                    <p class="text-white-50 mb-0">Empaque térmico especial para que tus alimentos lleguen calientes y crujientes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-shield-check display-4 text-gold mb-3"></i>
                    <h5 class="fw-bold">Compra Segura</h5>
                    <p class="text-white-50 mb-0">Plataforma digital con seguimiento en tiempo real de tu pedido.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
