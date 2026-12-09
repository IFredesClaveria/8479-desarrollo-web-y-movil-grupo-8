<?php

$GATEWAY_URL = getenv('GATEWAY_URL') ?: 'http://localhost:8000';
$pageTitle = "Mi Carrito y Gestión de Pedidos - El Mariachi";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sessionToken    = $_SESSION['access_token'] ?? '';
$sessionUserId   = $_SESSION['user_id'] ?? '';
$sessionClientId = $_SESSION['client_id'] ?? '';
$sessionNombre   = $_SESSION['nombre'] ?? $_SESSION['user_name'] ?? '';
$sessionEmail    = $_SESSION['email'] ?? '';
$sessionRut      = $_SESSION['rut'] ?? '';

if (file_exists('includes/header.php')) {
    include 'includes/header.php';
} elseif (file_exists('header.php')) {
    include 'header.php';
}

if (file_exists('includes/navbar.php')) {
    include 'includes/navbar.php';
} elseif (file_exists('navbar.php')) {
    include 'navbar.php';
}
?>

<!-- Banner Superior -->
<section class="bg-mariachi text-white py-4 shadow-sm border-bottom border-warning">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8 text-center text-md-start">
                <h1 class="display-5 font-mariachi text-gold mb-1">
                    <i class="bi bi-cart-check-fill me-2"></i>Carrito y Gestión de Pedidos
                </h1>
                <p class="lead mb-0 text-light opacity-90">
                    Revisa tu pedido, ingresa tus datos de despacho o solicita la anulación de una compra.
                </p>
            </div>
            <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
                <a href="delivery.php" class="btn btn-outline-light rounded-pill px-4 py-2">
                    <i class="bi bi-arrow-left me-1"></i> Seguir Comprando
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contenido Principal -->
<main class="py-5" style="background-color: var(--color-bg-light, #FDFCF7);">
    <div class="container">

        <!-- Carrito + Proceso de Despacho -->
        <div class="row g-4" id="cart-main-container">

            <!-- Columna Izquierda: Tabla del Pedido y Solicitud de Anulación -->
            <div class="col-lg-8">

                <!-- CARD 1: DESGLOSE DEL PEDIDO -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-mariachi text-white p-3 d-flex justify-content-between align-items-center">
                        <h2 class="h5 font-mariachi text-gold mb-0">
                            <i class="bi bi-receipt me-2"></i>1. Desglose de Productos Seleccionados
                        </h2>
                        <span class="badge bg-gold text-dark fw-bold rounded-pill" id="cart-items-count-badge">0 ítems</span>
                    </div>

                    <div class="card-body p-0">
                        <!-- Vista cuando el Carrito tiene Productos -->
                        <div id="cart-table-wrapper" class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light border-bottom">
                                    <tr class="text-uppercase small text-muted">
                                        <th scope="col" class="ps-4 py-3" style="min-width: 200px;">Producto</th>
                                        <th scope="col" class="text-center py-3" style="min-width: 110px;">Precio</th>
                                        <th scope="col" class="text-center py-3" style="min-width: 140px;">Cantidad</th>
                                        <th scope="col" class="text-end py-3" style="min-width: 110px;">Subtotal</th>
                                        <th scope="col" class="text-center py-3 pe-4" style="width: 60px;">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="cart-table-body">
                                </tbody>
                            </table>
                        </div>

                        <!-- Vista cuando el Carrito está Vacío -->
                        <div id="cart-empty-message" class="text-center py-5 px-4 d-none">
                            <div class="mb-3">
                                <span class="display-1 text-muted opacity-50">🌮</span>
                            </div>
                            <h3 class="h4 font-mariachi text-mariachi mb-2">Tu carrito está vacío</h3>
                            <p class="text-muted mb-4">Aún no has agregado ningún producto delicioso a tu orden.</p>
                            <a href="delivery.php" class="btn btn-gold btn-lg text-dark fw-bold rounded-pill px-4 shadow-sm">
                                <i class="bi bi-journal-richtext me-2"></i>Ver Catálogo de Delivery
                            </a>
                        </div>
                    </div>

                    <!-- Footer Tabla de Productos -->
                    <div class="card-footer bg-light p-3 d-flex justify-content-between align-items-center flex-wrap gap-2" id="cart-table-footer">
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="confirmClearCart()">
                            <i class="bi bi-trash me-1"></i> Vaciar Carrito
                        </button>
                        <span class="text-muted small">
                            <i class="bi bi-info-circle text-primary me-1"></i> Modifica la cantidad con los botones (+) y (-)
                        </span>
                    </div>
                </div>

                <!-- CARD 2: ANULACIÓN DE COMPRA -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-mariachi-dark text-white p-3">
                        <h2 class="h5 font-mariachi text-gold mb-0">
                            <i class="bi bi-x-circle-fill me-2"></i>¿Necesitas cancelar o anular un pedido existente?
                        </h2>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <p class="text-muted small mb-3">
                            De acuerdo a nuestras políticas de servicio, puedes solicitar la anulación de tu pedido indicando el número de orden generado y el motivo correspondiente.
                        </p>

                        <form id="formAnulacion" onsubmit="processAnulacion(event)">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="anulacionFolio" class="form-label fw-bold small">Número de Pedido / Folio *</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-hash text-muted"></i></span>
                                        <input type="text" class="form-control" id="anulacionFolio" placeholder="Ej: ORD-2026-8942" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="anulacionRut" class="form-label fw-bold small">RUT / RUN del Cliente *</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-card-heading text-muted"></i></span>
                                        <input type="text" class="form-control" id="anulacionRut" placeholder="Ej: 19.876.543-2" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label for="anulacionMotivo" class="form-label fw-bold small">Motivo de la Anulación *</label>
                                    <select class="form-select form-select-sm" id="anulacionMotivo" required>
                                        <option value="" selected disabled>Selecciona un motivo...</option>
                                        <option value="Error en la dirección de despacho">Error en la dirección de despacho</option>
                                        <option value="Demora excesiva en la entrega">Demora excesiva en la entrega</option>
                                        <option value="Cambio de opinión o imprevisto personal">Cambio de opinión o imprevisto personal</option>
                                        <option value="Pedido duplicado por error">Pedido duplicado por error</option>
                                        <option value="Selección errónea de productos">Selección errónea de productos</option>
                                        <option value="Otro motivo">Otro motivo (especificar abajo)</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="anulacionDetalle" class="form-label fw-bold small">Detalle o Comentario Adicional</label>
                                    <textarea class="form-control form-control-sm" id="anulacionDetalle" rows="2" placeholder="Explica brevemente la razón de tu solicitud..."></textarea>
                                </div>
                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">
                                        <i class="bi bi-send-check me-1"></i> Enviar Solicitud de Anulación
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div id="anulacionAlert" class="alert alert-success mt-3 d-none rounded-3 small mb-0" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <span id="anulacionAlertMsg">Solicitud de anulación enviada correctamente.</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Formulario de Envío, Cupones y Confirmación de Compra -->
            <div class="col-lg-4">

                <!-- CARD 3: RESUMEN DE COMPRA -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-mariachi text-white p-3">
                        <h2 class="h5 font-mariachi text-gold mb-0">
                            <i class="bi bi-calculator me-2"></i>Resumen de la Orden
                        </h2>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal Productos:</span>
                            <span class="fw-bold" id="summary-subtotal">$0</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Despacho a Domicilio:</span>
                            <span class="fw-bold text-success" id="summary-shipping">$1.500</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2 d-none" id="discount-row">
                            <span class="text-success"><i class="bi bi-tag-fill me-1"></i>Descuento Cupón:</span>
                            <span class="fw-bold text-success" id="summary-discount">-$0</span>
                        </div>

                        <hr class="my-3">

                        <!-- Cupón -->
                        <div class="mb-3">
                            <label for="couponCode" class="form-label small fw-bold text-muted">¿Tienes un Cupón de Descuento?</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="couponCode" placeholder="Ej: MARIACHI10" style="text-transform: uppercase;">
                                <button class="btn btn-mariachi" type="button" onclick="applyCoupon()">Aplicar</button>
                            </div>
                            <div id="couponFeedback" class="form-text small"></div>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between align-items-center mb-0">
                            <span class="fs-5 fw-bold text-dark">Total a Pagar:</span>
                            <span class="fs-3 fw-bold text-gold" id="summary-total">$0</span>
                        </div>
                    </div>
                </div>

                <!-- CARD 4: ENVÍO Y MÉTODO DE PAGO -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-mariachi text-white p-3">
                        <h2 class="h5 font-mariachi text-gold mb-0">
                            <i class="bi bi-truck me-2"></i>2. Datos de Envío y Pago
                        </h2>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <form id="formCheckout" onsubmit="processOrder(event)">
                            
                            <!-- Datos del Cliente -->
                            <h6 class="fw-bold text-mariachi border-bottom pb-2 mb-3">
                                <i class="bi bi-person-fill me-1"></i> Información del Cliente
                            </h6>

                            <div class="mb-3">
                                <label for="clientNombre" class="form-label small fw-bold mb-1">Nombre Completo *</label>
                                <input type="text" class="form-control form-control-sm" id="clientNombre" placeholder="Ej: Pedro Pascal" required>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="clientRut" class="form-label small fw-bold mb-1">RUT *</label>
                                    <input type="text" class="form-control form-control-sm" id="clientRut" placeholder="12.345.678-9" required>
                                </div>
                                <div class="col-6">
                                    <label for="clientTelefono" class="form-label small fw-bold mb-1">Teléfono *</label>
                                    <input type="tel" class="form-control form-control-sm" id="clientTelefono" placeholder="+56 9 1234 5678" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="clientEmail" class="form-label small fw-bold mb-1">Correo Electrónico *</label>
                                <input type="email" class="form-control form-control-sm" id="clientEmail" placeholder="cliente@ejemplo.cl" required>
                                <div class="form-text small">Para el envío de tu boleta digital.</div>
                            </div>

                            <!-- Dirección -->
                            <h6 class="fw-bold text-mariachi border-bottom pb-2 mb-3 mt-4">
                                <i class="bi bi-geo-alt-fill me-1"></i> Dirección de Despacho
                            </h6>

                            <div class="mb-2">
                                <label for="shippingComuna" class="form-label small fw-bold mb-1">Comuna de Entrega *</label>
                                <select class="form-select form-select-sm" id="shippingComuna" onchange="updateShippingCost()" required>
                                    <option value="maipu" selected>Maipú ($1.500 - Zona Local)</option>
                                    <option value="pudahuel">Pudahuel ($2.000)</option>
                                    <option value="cerrillos">Cerrillos ($1.800)</option>
                                    <option value="estacion_central">Estación Central ($2.200)</option>
                                    <option value="santiago_centro">Santiago Centro ($2.500)</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label for="shippingCalle" class="form-label small fw-bold mb-1">Calle y Número *</label>
                                <input type="text" class="form-control form-control-sm" id="shippingCalle" placeholder="Ej: Av. Pajaritos #2140" required>
                            </div>

                            <div class="mb-3">
                                <label for="shippingDepto" class="form-label small fw-bold mb-1">Depto / Casa / Block (Opcional)</label>
                                <input type="text" class="form-control form-control-sm" id="shippingDepto" placeholder="Ej: Depto 502, Torre B">
                            </div>

                            <div class="mb-3">
                                <label for="shippingNotas" class="form-label small fw-bold mb-1">Indicaciones para Cocina / Repartidor</label>
                                <textarea class="form-control form-control-sm" id="shippingNotas" rows="2" placeholder="Ej: Dejar en conserjería, salsa extra picante, timbre malo..."></textarea>
                            </div>

                            <!-- Método de Pago -->
                            <h6 class="fw-bold text-mariachi border-bottom pb-2 mb-3 mt-4">
                                <i class="bi bi-credit-card-2-front-fill me-1"></i> Método de Pago
                            </h6>

                            <div class="d-flex flex-column gap-2 mb-4">
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="payWebpay" value="webpay" checked>
                                    <label class="form-check-label fw-bold small text-dark d-flex justify-content-between align-items-center w-100" for="payWebpay">
                                        <span>💳 Webpay / Débito - Crédito</span>
                                        <span class="badge bg-primary">En Línea</span>
                                    </label>
                                </div>
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="payServipag" value="servipag">
                                    <label class="form-check-label fw-bold small text-dark d-flex justify-content-between align-items-center w-100" for="payServipag">
                                        <span>🟧 Servipag / Portal de Pago</span>
                                        <span class="badge bg-warning text-dark">Externo</span>
                                    </label>
                                </div>
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="payTransfer" value="transferencia">
                                    <label class="form-check-label fw-bold small text-dark d-flex justify-content-between align-items-center w-100" for="payTransfer">
                                        <span>🏦 Transferencia Bancaria Directa</span>
                                        <span class="badge bg-secondary">Manual</span>
                                    </label>
                                </div>
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="payEfectivo" value="efectivo">
                                    <label class="form-check-label fw-bold small text-dark d-flex justify-content-between align-items-center w-100" for="payEfectivo">
                                        <span>💵 Efectivo / Pos contra entrega</span>
                                        <span class="badge bg-success">Al entregar</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Botón Confirmación -->
                            <div class="d-grid">
                                <button type="submit" id="btn-submit-order" class="btn btn-gold btn-lg text-dark fw-bold rounded-pill shadow-sm py-3">
                                    <i class="bi bi-bag-check-fill me-2"></i>Confirmar y Realizar Pedido
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</main>

<div class="modal fade" id="modalOrderSuccess" tabindex="-1" aria-labelledby="modalOrderSuccessLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white py-3">
                <h5 class="modal-title font-mariachi fs-3 text-gold" id="modalOrderSuccessLabel">
                    🎉 ¡Pedido Confirmado con Éxito!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modal-receipt-body">
                
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimir Boleta
                </button>
                <a href="delivery.php" class="btn btn-mariachi rounded-pill px-4 fw-bold" onclick="closeOrderModal()">
                    <i class="bi bi-check-lg me-1"></i> Entendido / Ir al Inicio
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSessionRequired" tabindex="-1" aria-labelledby="modalSessionRequiredLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white py-3">
                <h5 class="modal-title font-mariachi fs-3 text-gold" id="modalSessionRequiredLabel">
                    <i class="bi bi-shield-lock-fill me-2"></i>Inicia Sesión para Continuar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <span class="display-4 text-warning"><i class="bi bi-person-exclamation"></i></span>
                </div>
                <h5 class="fw-bold text-mariachi mb-2">No se detectó una sesión activa</h5>
                <p class="text-muted mb-0">
                    Para confirmar tu pedido y asociarlo a tu cuenta, necesitas iniciar sesión primero. Tus productos seguirán guardados en el carrito.
                </p>
            </div>
            <div class="modal-footer bg-light justify-content-center gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <a href="login.php" class="btn btn-gold text-dark fw-bold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Ir a Iniciar Sesión
                </a>
            </div>
        </div>
    </div>
</div>

<script>

const SESSION_DATA = {
    token: <?php echo json_encode($sessionToken); ?>,
    userId: <?php echo json_encode($sessionUserId); ?>,
    clientId: <?php echo json_encode($sessionClientId); ?>,
    nombre: <?php echo json_encode($sessionNombre); ?>,
    email: <?php echo json_encode($sessionEmail); ?>,
    rut: <?php echo json_encode($sessionRut); ?>
};

const GATEWAY_URL = '<?php echo $GATEWAY_URL; ?>';

let shippingCosts = {
    'maipu': 1500,
    'pudahuel': 2000,
    'cerrillos': 1800,
    'estacion_central': 2200,
    'santiago_centro': 2500
};

let appliedDiscount = 0;

document.addEventListener('DOMContentLoaded', () => {
    renderCart();
    autoFillUserData();
});

function autoFillUserData() {
    if (SESSION_DATA.token && !localStorage.getItem('access_token')) {
        localStorage.setItem('access_token', SESSION_DATA.token);
    }
    if (SESSION_DATA.clientId && !localStorage.getItem('client_id')) {
        localStorage.setItem('client_id', SESSION_DATA.clientId);
    }
    if (SESSION_DATA.userId && !localStorage.getItem('user_id')) {
        localStorage.setItem('user_id', SESSION_DATA.userId);
    }
    if (SESSION_DATA.nombre && !localStorage.getItem('user_name')) {
        localStorage.setItem('user_name', SESSION_DATA.nombre);
    }
    if (SESSION_DATA.email && !localStorage.getItem('user_email')) {
        localStorage.setItem('user_email', SESSION_DATA.email);
    }
    if (SESSION_DATA.rut && !localStorage.getItem('user_rut')) {
        localStorage.setItem('user_rut', SESSION_DATA.rut);
    }

    const savedName = localStorage.getItem('user_name') || SESSION_DATA.nombre;
    const savedEmail = localStorage.getItem('user_email') || SESSION_DATA.email;
    const savedRut = localStorage.getItem('user_rut') || SESSION_DATA.rut;
    
    if (savedName && document.getElementById('clientNombre')) document.getElementById('clientNombre').value = savedName;
    if (savedEmail && document.getElementById('clientEmail')) document.getElementById('clientEmail').value = savedEmail;
    if (savedRut && document.getElementById('clientRut')) document.getElementById('clientRut').value = savedRut;
}

 // Renderiza la tabla con los productos desde localStorage 
function renderCart() {
    const cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    const tbody = document.getElementById('cart-table-body');
    const emptyMsg = document.getElementById('cart-empty-message');
    const tableWrapper = document.getElementById('cart-table-wrapper');
    const tableFooter = document.getElementById('cart-table-footer');
    const itemsBadge = document.getElementById('cart-items-count-badge');
    const btnSubmit = document.getElementById('btn-submit-order');

    if (cart.length === 0) {
        tbody.innerHTML = '';
        if (tableWrapper) tableWrapper.classList.add('d-none');
        if (tableFooter) tableFooter.classList.add('d-none');
        if (emptyMsg) emptyMsg.classList.remove('d-none');
        if (itemsBadge) itemsBadge.textContent = '0 ítems';
        if (btnSubmit) btnSubmit.disabled = true;
        
        updateSummaryTotals(0);
        return;
    }

    if (tableWrapper) tableWrapper.classList.remove('d-none');
    if (tableFooter) tableFooter.classList.remove('d-none');
    if (emptyMsg) emptyMsg.classList.add('d-none');
    if (btnSubmit) btnSubmit.disabled = false;

    let totalQuantity = 0;
    let subtotal = 0;
    let rowsHtml = '';

    cart.forEach((item, index) => {
        const itemSubtotal = item.precio * item.cantidad;
        subtotal += itemSubtotal;
        totalQuantity += item.cantidad;

        rowsHtml += `
            <tr>
                <td class="ps-4 py-3">
                    <div class="d-flex align-items-center">
                        <img src="${item.imagen}" alt="${item.nombre}" 
                             class="rounded-3 me-3 shadow-sm" 
                             style="width: 55px; height: 55px; object-fit: cover;"
                             onerror="this.src='https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80'">
                        <div>
                            <h6 class="fw-bold mb-0 text-mariachi">${item.nombre}</h6>
                            <small class="text-muted">ID: ${item.id}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center py-3 fw-semibold text-muted">
                    $${item.precio.toLocaleString('es-CL')}
                </td>
                <td class="text-center py-3">
                    <div class="input-group input-group-sm justify-content-center mx-auto" style="max-width: 120px;">
                        <button class="btn btn-outline-secondary" type="button" onclick="changeQuantity(${index}, -1)">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="text" class="form-control text-center fw-bold bg-white" value="${item.cantidad}" readonly style="max-width: 45px;">
                        <button class="btn btn-outline-secondary" type="button" onclick="changeQuantity(${index}, 1)">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </td>
                <td class="text-end py-3 fw-bold text-dark fs-6">
                    $${itemSubtotal.toLocaleString('es-CL')}
                </td>
                <td class="text-center py-3 pe-4">
                    <button type="button" class="btn btn-outline-danger btn-sm border-0 rounded-circle" onclick="removeItem(${index})" title="Eliminar producto">
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = rowsHtml;
    if (itemsBadge) itemsBadge.textContent = `${totalQuantity} ${totalQuantity === 1 ? 'ítem' : 'ítems'}`;

    updateSummaryTotals(subtotal);
}


 // Modifica la cantidad de un producto (+1 / -1)
function changeQuantity(index, delta) {
    let cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    if (cart[index]) {
        cart[index].cantidad += delta;
        if (cart[index].cantidad <= 0) {
            cart.splice(index, 1);
        }
        localStorage.setItem('mariachi_cart', JSON.stringify(cart));
        renderCart();
        if (typeof updateCartBadge === 'function') updateCartBadge();
    }
}

// Elimina un producto específico del carrito
function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    if (cart[index]) {
        cart.splice(index, 1);
        localStorage.setItem('mariachi_cart', JSON.stringify(cart));
        renderCart();
        if (typeof updateCartBadge === 'function') updateCartBadge();
    }
}


// Vacía el carrito completo
function confirmClearCart() {
    if (confirm('¿Estás seguro de que deseas vaciar todos los productos del carrito?')) {
        localStorage.removeItem('mariachi_cart');
        renderCart();
        if (typeof updateCartBadge === 'function') updateCartBadge();
    }
}

// Actualiza los costos de envío según la comuna seleccionada
function updateShippingCost() {
    renderCart();
}

// Calcula y actualiza el desglose financiero del resumen
function updateSummaryTotals(subtotal) {
    const comunaSelect = document.getElementById('shippingComuna');
    const selectedComuna = comunaSelect ? comunaSelect.value : 'maipu';
    const shippingCost = subtotal > 0 ? (shippingCosts[selectedComuna] || 1500) : 0;
    
    let discountAmount = 0;
    if (appliedDiscount > 0 && subtotal > 0) {
        discountAmount = Math.round(subtotal * appliedDiscount);
    }

    const total = Math.max(0, subtotal + shippingCost - discountAmount);

    document.getElementById('summary-subtotal').textContent = `$${subtotal.toLocaleString('es-CL')}`;
    document.getElementById('summary-shipping').textContent = shippingCost > 0 ? `$${shippingCost.toLocaleString('es-CL')}` : '$0';
    
    const discountRow = document.getElementById('discount-row');
    if (discountAmount > 0) {
        discountRow.classList.remove('d-none');
        document.getElementById('summary-discount').textContent = `-$${discountAmount.toLocaleString('es-CL')}`;
    } else {
        discountRow.classList.add('d-none');
    }

    document.getElementById('summary-total').textContent = `$${total.toLocaleString('es-CL')}`;
}
// Aplicación de Cupón
function applyCoupon() {
    const input = document.getElementById('couponCode');
    const feedback = document.getElementById('couponFeedback');
    const code = input ? input.value.trim().toUpperCase() : '';

    if (code === 'MARIACHI10') {
        appliedDiscount = 0.10; // 10% Descuento
        feedback.className = 'form-text small text-success fw-bold';
        feedback.textContent = '¡Cupón MARIACHI10 aplicado! 10% de descuento en tus productos.';
    } else if (code === 'FIESTA20') {
        appliedDiscount = 0.20; // 20% Descuento
        feedback.className = 'form-text small text-success fw-bold';
        feedback.textContent = '¡Cupón FIESTA20 aplicado! 20% de descuento en tus productos.';
    } else if (code === '') {
        appliedDiscount = 0;
        feedback.className = 'form-text small text-muted';
        feedback.textContent = '';
    } else {
        appliedDiscount = 0;
        feedback.className = 'form-text small text-danger fw-bold';
        feedback.textContent = 'Código de cupón no válido. Intenta con MARIACHI10';
    }

    renderCart();
}

// Confirmación del Pedido 
async function processOrder(e) {
    e.preventDefault();

    const cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    if (cart.length === 0) {
        alert('Tu carrito está vacío. Agrega productos antes de confirmar el pedido.');
        return;
    }

     // Datos del formulario
    const nombre = document.getElementById('clientNombre').value.trim();
    const rut = document.getElementById('clientRut').value.trim();
    const telefono = document.getElementById('clientTelefono').value.trim();
    const email = document.getElementById('clientEmail').value.trim();
    const comunaSelect = document.getElementById('shippingComuna');
    const comunaNombre = comunaSelect.options[comunaSelect.selectedIndex].text;
    const calle = document.getElementById('shippingCalle').value.trim();
    const depto = document.getElementById('shippingDepto').value.trim();
    const notas = document.getElementById('shippingNotas').value.trim();
    
    const paymentRadio = document.querySelector('input[name="paymentMethod"]:checked');
    const paymentVal = paymentRadio ? paymentRadio.value : 'webpay';
    const paymentLabels = {
        'webpay': 'Webpay / Débito - Crédito (Pagado)',
        'servipag': 'Servipag (Pendiente de Validación)',
        'transferencia': 'Transferencia Bancaria Directa',
        'efectivo': 'Efectivo / POS Contra Entrega'
    };

    // Cálculos finales
    let subtotal = cart.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    const shippingCost = shippingCosts[comunaSelect.value] || 1500;
    const discountAmount = Math.round(subtotal * appliedDiscount);
    const total = Math.max(0, subtotal + shippingCost - discountAmount);

    const session = (typeof SESSION_DATA !== 'undefined') ? SESSION_DATA : {};
    const token = localStorage.getItem('access_token') || session.token;
    const clientId = localStorage.getItem('client_id') || localStorage.getItem('user_id') || session.clientId || session.userId;

    if (!clientId || !token) {
        localStorage.removeItem('user_name');
        localStorage.removeItem('user_email');
        localStorage.removeItem('user_rut');
        localStorage.removeItem('user_id');
        localStorage.removeItem('client_id');
        localStorage.removeItem('access_token');

        const sessionModalEl = document.getElementById('modalSessionRequired');
        if (sessionModalEl && window.bootstrap) {
            const sessionModal = new bootstrap.Modal(sessionModalEl);
            sessionModal.show();
        } else {
            window.location.href = 'login.php';
        }
        return;
    }

     // Construcción del payload para el microservicio mariachi-orders
    const orderPayload = {
        client_id: clientId,
        cliente_nombre: nombre,
        direccion_despacho: `${calle} ${depto ? '(' + depto + ')' : ''}, ${comunaNombre}`.trim(),
        items: cart.map(item => ({
            product_id: item.base_id || item.id || 'PROD-001',
            nombre: item.nombre,
            cantidad: parseInt(item.cantidad) || 1,
            precio_unitario: parseFloat(item.precio) || 0
        }))
    };

    const btnSubmit = document.getElementById('btn-submit-order');
    if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Procesando Pedido...';
    }

    try {
        const response = await fetch(`${GATEWAY_URL}/api/v1/orders`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(orderPayload)
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            const orderData = result.data;
            const orderFolio = orderData.order_id || 'MAR-1040';
            const fechaHora = new Date().toLocaleString('es-CL');

            const officialOrderTotal = Number(orderData.total ?? total);
            let paymentId = 'PENDIENTE';
            let paymentEstado = 'pendiente';
            try {
                const payResponse = await fetch(`${GATEWAY_URL}/api/v1/payments`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        order_id: orderFolio,
                        monto: officialOrderTotal,
                        medio_pago: paymentVal
                    })
                });
                const payResult = await payResponse.json();
                if (!payResponse.ok || payResult.status !== 'success' || !payResult.data) {
                    throw new Error(payResult.detail || 'No se pudo procesar el pago del pedido.');
                }
                paymentId = payResult.data.payment_id || 'PAY-OK';
                paymentEstado = payResult.data.estado || 'aprobado';
            } catch (payErr) {
                console.error('Error al registrar pago en mariachi-payments:', payErr);
                alert(`El pedido ${orderFolio} se creó, pero hubo un error al registrar el pago: ${payErr.message}`);
                return;
            }

            // Construir la Boleta Digital
            let receiptItemsHtml = '';
            cart.forEach(item => {
                receiptItemsHtml += `
                    <tr>
                        <td>${item.nombre} x${item.cantidad}</td>
                        <td class="text-end">$${(item.precio * item.cantidad).toLocaleString('es-CL')}</td>
                    </tr>
                `;
            });

            const receiptHtml = `
                <div class="border rounded-4 p-4 bg-white shadow-sm">
                    <div class="text-center border-bottom pb-3 mb-3">
                        <h3 class="font-mariachi text-mariachi mb-0">Taquería "El Mariachi" 🌮</h3>
                        <p class="small text-muted mb-1">Av. México #1910, Local 9, Maipú - Santiago</p>
                        <p class="small text-muted mb-0">RUT: 76.543.210-K | Giro: Restaurant y Delivery</p>
                        <span class="badge bg-gold text-dark font-weight-bold mt-2 px-3 py-2 rounded-pill">
                            BOLETA ELECTRÓNICA DIGITAL N° ${Math.floor(100000 + Math.random() * 900000)}
                        </span>
                    </div>

                    <div class="row small mb-3">
                        <div class="col-6">
                            <strong>N° Pedido / Folio:</strong> <span class="text-primary fw-bold">${orderFolio}</span><br>
                            <strong>Fecha / Hora:</strong> ${fechaHora}<br>
                            <strong>Cliente:</strong> ${nombre}<br>
                            <strong>RUT:</strong> ${rut}
                        </div>
                        <div class="col-6 text-end">
                            <strong>Teléfono:</strong> ${telefono}<br>
                            <strong>Email:</strong> ${email}<br>
                            <strong>Comuna:</strong> ${comunaNombre}<br>
                            <strong>Pago:</strong> ${paymentLabels[paymentVal]}<br>
                            <strong>ID Transacción:</strong> <span class="text-success fw-bold">${paymentId}</span> (${paymentEstado})
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-3 small">
                        <strong>Dirección de Despacho:</strong> ${calle} ${depto ? '(' + depto + ')' : ''}<br>
                        ${notas ? '<strong>Notas Repartidor:</strong> ' + notas : ''}
                    </div>

                    <h6 class="fw-bold border-bottom pb-1 mb-2 small text-uppercase">Detalle del Consumo</h6>
                    <table class="table table-sm border-0 small mb-3">
                        <tbody>
                            ${receiptItemsHtml}
                        </tbody>
                    </table>

                    <div class="border-top pt-2 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Subtotal Neto:</span>
                            <span>$${Math.round(subtotal / 1.19).toLocaleString('es-CL')}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>IVA (19%):</span>
                            <span>$${(subtotal - Math.round(subtotal / 1.19)).toLocaleString('es-CL')}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Costo de Envío:</span>
                            <span>$${shippingCost.toLocaleString('es-CL')}</span>
                        </div>
                        ${discountAmount > 0 ? `
                            <div class="d-flex justify-content-between mb-1 text-success fw-bold">
                                <span>Descuento Aplicado:</span>
                                <span>-$${discountAmount.toLocaleString('es-CL')}</span>
                            </div>
                        ` : ''}
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-5 fw-bold text-mariachi">
                            <span>TOTAL PAGADO:</span>
                            <span>$${total.toLocaleString('es-CL')}</span>
                        </div>
                    </div>

                    <div class="alert alert-success mt-3 mb-0 small text-center" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        ¡Pedido <strong>${orderFolio}</strong> registrado exitosamente en MongoDB! Copia enviada a <strong>${email}</strong>.
                    </div>
                </div>
            `;

            document.getElementById('modal-receipt-body').innerHTML = receiptHtml;

            // Guardar pedido en historial local
            let orders = JSON.parse(localStorage.getItem('mariachi_orders')) || [];
            orders.unshift({
                folio: orderFolio,
                rut: rut,
                cliente: nombre,
                total: total,
                fecha: fechaHora,
                estado: 'En Preparación / Cocina'
            });
            localStorage.setItem('mariachi_orders', JSON.stringify(orders));

            // Limpiar Carrito
            localStorage.removeItem('mariachi_cart');
            renderCart();
            if (typeof updateCartBadge === 'function') updateCartBadge();

            // Mostrar Modal Bootstrap
            const modalEl = document.getElementById('modalOrderSuccess');
            if (modalEl && window.bootstrap) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        } else {
            alert(result.detail || 'Error al procesar el pedido con el servidor.');
        }
    } catch(err){
        console.error('Error procesando pedido:', err);
        alert('No se pudo conectar con el microservicio de pedidos. Revisa la consola o conexión.');
    } finally {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="bi bi-bag-check-fill me-2"></i>Confirmar y Realizar Pedido';
        }
    }
}

function closeOrderModal() {
    window.location.href = 'delivery.php';
}

// Solicitud de Anulación de Compra 
async function processAnulacion(e) {
    e.preventDefault();

    const folio = document.getElementById('anulacionFolio').value.trim();
    const rut = document.getElementById('anulacionRut').value.trim();
    const motivo = document.getElementById('anulacionMotivo').value;
    const detalle = document.getElementById('anulacionDetalle').value.trim();

    const alertEl = document.getElementById('anulacionAlert');
    const alertMsg = document.getElementById('anulacionAlertMsg');
    const btnSubmit = document.getElementById('btn-submit-anulacion');

    if (!folio || !rut || !motivo) {
        alert('Por favor completa todos los campos obligatorios para solicitar la anulación.');
        return;
    }

    if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Procesando Anulación...';
    }

    try {
        const payload = {
            estado: 'anulado',
            motivo_anulacion: `${motivo}${detalle ? ' - ' + detalle : ''}`
        };

        const token = localStorage.getItem('access_token');
         const response = await fetch(`${GATEWAY_URL}/api/v1/orders/${encodeURIComponent(folio)}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': token ? `Bearer ${token}` : ''
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            // Actualizar estado en pedidos locales
            let orders = JSON.parse(localStorage.getItem('mariachi_orders')) || [];
            let found = orders.find(o => o.folio.toLowerCase() === folio.toLowerCase());
            if (found) {
                found.estado = 'Anulado (' + motivo + ')';
                localStorage.setItem('mariachi_orders', JSON.stringify(orders));
            }

            alertMsg.innerHTML = `Solicitud de anulación para el pedido <strong>${folio}</strong> procesada exitosamente en MongoDB. Motivo: <em>${motivo}</em>.`;
            alertEl.className = 'alert alert-success mt-3 rounded-3 small mb-0';
            alertEl.classList.remove('d-none');

            document.getElementById('formAnulacion').reset();
        } else {
            alertMsg.innerHTML = result.detail || `No se encontró el pedido <strong>${folio}</strong> en el sistema.`;
            alertEl.className = 'alert alert-danger mt-3 rounded-3 small mb-0';
            alertEl.classList.remove('d-none');
        }
    } catch (err) {
        console.error('Error enviando anulación:', err);
        alert('No se pudo conectar con el microservicio para procesar la anulación.');
    } finally {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="bi bi-send-check me-1"></i> Enviar Solicitud de Anulación';
        }
    }
}

</script>


<?php
if (file_exists('includes/footer.php')) {
    include 'includes/footer.php';
} elseif (file_exists('footer.php')) {
    include 'footer.php';
}
?>
