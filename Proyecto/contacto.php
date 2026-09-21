<?php
/**
 * contacto.php - Página Institucional: Contacto, Ubicación y Preguntas Frecuentes
 * Taquería "El Mariachi"
 */
$pageTitle = "Contacto & Ubicación";
include 'includes/header.php';
include 'includes/navbar.php';

// Procesamiento del formulario de contacto
$mensajeEnviado = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $asunto = isset($_POST['asunto']) ? trim($_POST['asunto']) : '';
    $mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        $mensajeEnviado = true;
    }
}
?>

<div class="container py-5">
    <!-- Encabezado de la Sección -->
    <div class="text-center mb-5">
        <h1 class="display-5 font-mariachi text-mariachi mb-2">
            <i class="bi bi-envelope-heart me-2"></i>Contacto & Ubicación
        </h1>
        <p class="text-muted lead">¿Tienes dudas, sugerencias o quieres realizar un evento? ¡Escríbenos!</p>
        <div class="divider-mariachi mx-auto"></div>
    </div>

    <!-- Alerta de Éxito -->
    <?php if ($mensajeEnviado): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
            ¡Muchas gracias, <strong><?php echo htmlspecialchars($nombre); ?></strong>! Hemos recibido tu mensaje. Te responderemos a la brevedad.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <!-- Columna 1: Formulario de Contacto -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                <div class="card-header bg-mariachi text-white p-4 border-0">
                    <h4 class="font-mariachi fs-3 text-gold mb-0">
                        <i class="bi bi-send-fill me-2"></i>Envíanos un Mensaje
                    </h4>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="contacto.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombreContacto" class="form-label fw-bold">Nombre Completo *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-mariachi"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" class="form-control" id="nombreContacto" name="nombre" placeholder="Juan Pérez" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="emailContacto" class="form-label fw-bold">Correo Electrónico *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-mariachi"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="email" class="form-control" id="emailContacto" name="email" placeholder="juan@email.com" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="telefonoContacto" class="form-label fw-bold">Teléfono de Contacto</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-mariachi"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="tel" class="form-control" id="telefonoContacto" name="telefono" placeholder="+56 9 1234 5678">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="asuntoContacto" class="form-label fw-bold">Asunto *</label>
                                <select class="form-select" id="asuntoContacto" name="asunto" required>
                                    <option value="Consulta General" selected>Consulta General</option>
                                    <option value="Estado de Pedido">Estado de Pedido</option>
                                    <option value="Eventos & Banquetes">Eventos & Banquetes</option>
                                    <option value="Sugerencia o Reclamo">Sugerencia o Reclamo</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="mensajeContacto" class="form-label fw-bold">Mensaje *</label>
                                <textarea class="form-control" id="mensajeContacto" name="mensaje" rows="4" placeholder="Escribe aquí tu mensaje..." required></textarea>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-mariachi btn-lg font-weight-bold rounded-pill shadow-sm py-3">
                                <i class="bi bi-paperplane-fill me-2"></i>Enviar Mensaje
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna 2: Datos de Contacto y Horarios -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 bg-mariachi text-white">
                <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="font-mariachi fs-2 text-gold mb-4">Información de Atención</h4>

                        <div class="d-flex align-items-start mb-4">
                            <div class="bg-warning text-dark p-3 rounded-circle me-3">
                                <i class="bi bi-geo-alt-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-gold mb-1">Ubicación Central</h6>
                                <p class="mb-0 text-white-50">Av. México #1910, Local 9<br>Santiago, Chile</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="bg-warning text-dark p-3 rounded-circle me-3">
                                <i class="bi bi-telephone-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-gold mb-1">Central Telefónica / WhatsApp</h6>
                                <p class="mb-0 text-white-50">+56 9 1234 5678<br>+56 2 2987 6543</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="bg-warning text-dark p-3 rounded-circle me-3">
                                <i class="bi bi-clock-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-gold mb-1">Horario de Despacho</h6>
                                <p class="mb-0 text-white-50">Lunes a Domingo:<br>12:00 hrs - 23:30 hrs (Continuado)</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-warning text-dark p-3 rounded-circle me-3">
                                <i class="bi bi-envelope-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-gold mb-1">Correo Electrónico</h6>
                                <p class="mb-0 text-white-50">contacto@elmariachi.cl</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-top border-secondary mt-4 text-center">
                        <span class="text-gold fw-bold d-block mb-2">¡Síguenos en Redes Sociales!</span>
                        <div class="d-flex justify-content-center gap-3 fs-3">
                            <a href="#" class="text-white hover-gold"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-white hover-gold"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="text-white hover-gold"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preguntas Frecuentes (FAQ Accordion Bootstrap 5) -->
    <div class="row mt-5">
        <div class="col-12 text-center mb-4">
            <h2 class="display-6 font-mariachi text-mariachi">Preguntas Frecuentes (FAQ)</h2>
            <p class="text-muted">Respuestas rápidas a las dudas más comunes de nuestros clientes</p>
        </div>

        <div class="col-lg-10 mx-auto">
            <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                <!-- FAQ 1 -->
                <div class="accordion-item border-0 border-bottom">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button font-weight-bold fw-semibold text-mariachi" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <i class="bi bi-truck me-2 text-gold"></i> ¿Cuál es el tiempo estimado de entrega y cobertura?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Nuestro tiempo promedio de despacho es de <strong>30 a 45 minutos</strong> dependiendo de la distancia. Cubrimos comunas como Santiago Central, Providencia, Ñuñoa, Las Condes, La Florida y Maipú.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item border-0 border-bottom">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed fw-semibold text-mariachi" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <i class="bi bi-credit-card me-2 text-gold"></i> ¿Qué medios de pago aceptan?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Aceptamos pagos en línea seguros vía <strong>WebPay (Débito y Crédito)</strong> y pago en efectivo al momento de recibir tu pedido con nuestros repartidores.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed fw-semibold text-mariachi" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <i class="bi bi-box-seam me-2 text-gold"></i> ¿Cómo vienen empacados los alimentos?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Utilizamos empaques térmicos ecológicos diseñados especialmente para mantener la temperatura óptima de los tacos y burritos, asegurando que las tortillas y totopos lleguen crujientes.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
