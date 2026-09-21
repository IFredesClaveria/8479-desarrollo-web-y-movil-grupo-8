<?php
/**
 * nosotros.php - Página Institucional: Historia, Misión y Valores
 * Taquería "El Mariachi"
 */
$pageTitle = "Nuestra Historia & Valores";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section Institucional -->
<section class="hero-mariachi text-white py-5 position-relative">
    <div class="container py-lg-4 text-center">
        <span class="hero-badge mb-3">
            🌮 Pasión y Sazón Tradicional
        </span>
        <h1 class="display-3 font-mariachi text-gold mb-3">Nuestra Historia</h1>
        <p class="lead text-light max-w-700 mx-auto mb-0" style="max-width: 750px;">
            Desde nuestros humildes comienzos hasta convertirnos en la taquería favorita de la ciudad, 
            preservando las recetas autóctonas del corazón de México.
        </p>
    </div>
</section>

<!-- Sección Historia y Orígenes -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=800&q=80" 
                     alt="Tradición Taquera El Mariachi" 
                     class="img-fluid rounded-4 shadow-lg border border-3 border-warning">
            </div>
            <div class="col-lg-6">
                <span class="badge bg-danger mb-2">100% Auténtico</span>
                <h2 class="display-5 font-mariachi text-mariachi mb-3">Del Trompo a tu Mesa</h2>
                <p class="text-muted lead mb-3">
                    En <strong>El Mariachi</strong> nacimos con una misión clara: rendir homenaje a la auténtica gastronomía de barrio mexicana. Cada receta ha sido heredada y perfeccionada por generaciones.
                </p>
                <p class="text-muted mb-4">
                    Comenzamos con un pequeño local familiar preparado con amor y condimentos importados directamente de México. Hoy nos hemos adaptado a los nuevos tiempos ofreciendo una experiencia digital rápida, segura y deliciosa para llevar el auténtico sazón directamente a tu hogar.
                </p>
                <div class="d-flex gap-4">
                    <div class="border-start border-4 border-warning ps-3">
                        <h4 class="fw-bold text-mariachi mb-0">+10 Años</h4>
                        <small class="text-muted">De experiencia culinaria</small>
                    </div>
                    <div class="border-start border-4 border-success ps-3">
                        <h4 class="fw-bold text-mariachi mb-0">100% Fresco</h4>
                        <small class="text-muted">Ingredientes del día</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Misión, Visión y Valores -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 font-mariachi text-mariachi mb-2">Lo Que Nos Mueve</h2>
            <p class="text-muted lead">Nuestros pilares fundamentales en cada platillo</p>
            <div class="divider-mariachi mx-auto"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-card text-center">
                    <div class="bg-light p-3 rounded-circle d-inline-block mx-auto mb-3 text-mariachi" style="width: 70px; height: 70px;">
                        <i class="bi bi-bullseye fs-2"></i>
                    </div>
                    <h4 class="fw-bold text-mariachi mb-3">Misión</h4>
                    <p class="text-muted mb-0">
                        Entregar una experiencia gastronómica mexicana inolvidable, combinando ingredientes de primera calidad, sabor autóctono y un servicio de despacho veloz.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-card text-center">
                    <div class="bg-light p-3 rounded-circle d-inline-block mx-auto mb-3 text-gold" style="width: 70px; height: 70px;">
                        <i class="bi bi-eye-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold text-mariachi mb-3">Visión</h4>
                    <p class="text-muted mb-0">
                        Ser la plataforma líder de comida rápida mexicana delivery en la región, reconocida por nuestra innovación tecnológica y fidelidad a la sazón tradicional.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-card text-center">
                    <div class="bg-light p-3 rounded-circle d-inline-block mx-auto mb-3 text-danger" style="width: 70px; height: 70px;">
                        <i class="bi bi-heart-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold text-mariachi mb-3">Valores</h4>
                    <p class="text-muted mb-0">
                        Pasión por la cocina, higiene impecable, rapidez en la entrega, transparencia con nuestros clientes y amor por las tradiciones mexicanas.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pilares de Calidad -->
<section class="py-5 bg-mariachi text-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <i class="bi bi-patch-check-fill display-4 text-gold mb-3"></i>
                <h5 class="fw-bold">Tortillas Nixtamalizadas</h5>
                <p class="text-white-50 mb-0">Elaboradas a mano diariamente con maíz nativo para lograr la textura y resistencia perfecta.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-fire display-4 text-gold mb-3"></i>
                <h5 class="fw-bold">Carnes Marinaras</h5>
                <p class="text-white-50 mb-0">Adobos secretos preparados con chiles secos importados y reposados por más de 12 horas.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-box2-heart-fill display-4 text-gold mb-3"></i>
                <h5 class="fw-bold">Empaque Eco-Térmico</h5>
                <p class="text-white-50 mb-0">Cajas diseñadas para mantener la temperatura y textura crujiente sin generar condensación.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-light text-center">
    <div class="container py-3">
        <h2 class="display-6 font-mariachi text-mariachi mb-3">¿Se te hizo agua la boca?</h2>
        <p class="lead text-muted mb-4">Haz tu pedido ahora y disfruta del auténtico sabor en la comodidad de tu hogar.</p>
        <a href="delivery.php" class="btn btn-gold btn-lg fw-bold rounded-pill px-5 shadow">
            <i class="bi bi-truck me-2"></i> Ir al Menú & Delivery
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
