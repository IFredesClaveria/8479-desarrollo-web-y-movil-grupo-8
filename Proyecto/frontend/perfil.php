<?php

// perfil.php - Mi Perfil de Cliente e Historial de Pedidos

$pageTitle = "Mi Perfil";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Columna Izquierda: Tarjeta de Perfil -->
        <div class="col-lg-4 col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-mariachi text-white text-center p-4 border-0">
                    <div class="avatar-circle mx-auto mb-3 bg-white text-mariachi rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 90px; height: 90px; font-size: 2.5rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h3 class="font-mariachi text-gold mb-1">Juan Pérez</h3>
                    <span class="badge bg-gold text-dark font-weight-bold px-3 py-2 rounded-pill">
                        <i class="bi bi-star-fill me-1"></i>Cliente Registrado
                    </span>
                </div>
                <div class="card-body p-4 bg-white">
                    <h5 class="fw-bold text-mariachi mb-3 pb-2 border-bottom border-warning d-flex align-items-center">
                        <i class="bi bi-person-vcard me-2"></i>Datos Personales
                    </h5>
                    
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-card-heading text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">RUT / Identificación</small>
                                <strong>18.452.109-2</strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-envelope-fill text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Correo Electrónico</small>
                                <strong>juan.perez@email.com</strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-telephone-fill text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Teléfono</small>
                                <strong>+56 9 1234 5678</strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Comuna de Despacho</small>
                                <strong>Providencia</strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-house-door-fill text-mariachi fs-5 me-3 mt-1"></i>
                            <div>
                                <small class="text-muted d-block">Dirección de Entrega</small>
                                <strong>Av. México #1910, Dpto 402</strong>
                            </div>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-mariachi font-weight-bold rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEditarPerfil">
                            <i class="bi bi-pencil-square me-2"></i>Editar Mis Datos
                        </button>
                        <button type="button" onclick="logout()" class="btn btn-outline-danger font-weight-bold rounder-pill">
                            <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Historial de Pedidos -->
        <div class="col-lg-8 col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">
                        <i class="bi bi-clock-history me-2"></i>Historial de Pedidos
                    </h2>
                    <p class="text-muted mb-0">Revisa el estado de tus compras y el seguimiento de tu despacho</p>
                </div>
                <a href="delivery.php" class="btn btn-gold font-weight-bold rounded-pill px-4 shadow-sm text-dark">
                    <i class="bi bi-cart-plus-fill me-2"></i>Hacer Nuevo Pedido
                </a>
            </div>

            <!-- Tabla de Pedidos -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Folio Pedido</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Medio Pago</th>
                                <th>Estado Despacho</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong class="text-mariachi">#MAR-1042</strong></td>
                                <td>06 Nov 2026, 14:15</td>
                                <td class="fw-bold text-success">$18.470</td>
                                <td><span class="badge bg-light text-dark border">WebPay Aprobado</span></td>
                                <td>
                                    <span class="badge bg-warning-subtle text-warning-emphasis fw-bold px-3 py-2 rounded-pill">
                                        <i class="bi bi-fire me-1"></i>En Preparación
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-mariachi rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalDetallePedido">
                                        <i class="bi bi-eye-fill me-1"></i>Ver Detalle
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong class="text-mariachi">#MAR-1020</strong></td>
                                <td>01 Nov 2026, 20:30</td>
                                <td class="fw-bold text-success">$12.480</td>
                                <td><span class="badge bg-light text-dark border">Efectivo</span></td>
                                <td>
                                    <span class="badge bg-success fw-bold px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i>Entregado 🛵
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalDetallePedido">
                                        <i class="bi bi-eye-fill me-1"></i>Ver Detalle
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Card Informativa del Proceso -->
            <div class="alert bg-mariachi text-white shadow-sm border-0 rounded-4 p-4 mt-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-shield-check fs-1 text-gold me-3"></i>
                    <div>
                        <h5 class="font-mariachi text-gold mb-1">¿Necesitas anular un pedido en preparación?</h5>
                        <p class="mb-0 text-white-50 small">Puedes realizar tu solicitud de anulación con tu Folio y RUT desde nuestro portal de devoluciones (Caso 19 / CU7).</p>
                    </div>
                </div>
                <a href="carrito.php#sec-anulacion" class="btn btn-gold text-dark font-weight-bold rounded-pill px-4 py-2">
                    Ir a Anulaciones
                </a>
            </div>

        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: EDITAR DATOS DE PERFIL             -->
<!-- ========================================== -->
<div class="modal fade" id="modalEditarPerfil" tabindex="-1" aria-labelledby="modalEditarPerfilLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEditarPerfilLabel">
                    <i class="bi bi-pencil-square me-2"></i>Editar Datos Personales
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="formEditarPerfil" action="perfil.php" method="POST">
                    <div class="mb-3">
                        <label for="editProfileNombre" class="form-label fw-bold">Nombre Completo</label>
                        <input type="text" class="form-control" id="editProfileNombre" value="Juan Pérez" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProfileTel" class="form-label fw-bold">Teléfono de Contacto *</label>
                        <input type="tel" class="form-control" id="editProfileTel" value="+56 9 1234 5678" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProfileComuna" class="form-label fw-bold">Comuna de Despacho *</label>
                        <select class="form-select" id="editProfileComuna" required>
                            <option value="Providencia" selected>Providencia</option>
                            <option value="Santiago Central">Santiago Central</option>
                            <option value="Ñuñoa">Ñuñoa</option>
                            <option value="Las Condes">Las Condes</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editProfileDir" class="form-label fw-bold">Dirección de Entrega *</label>
                        <input type="text" class="form-control" id="editProfileDir" value="Av. México #1910, Dpto 402" required>
                    </div>
                    <div class="modal-footer px-0 pb-0 pt-3 border-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold text-dark font-weight-bold rounded-pill px-4 shadow-sm">
                            <i class="bi bi-save-fill me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: VER DETALLE DEL PEDIDO             -->
<!-- ========================================== -->
<div class="modal fade" id="modalDetallePedido" tabindex="-1" aria-labelledby="modalDetallePedidoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalDetallePedidoLabel">
                    <i class="bi bi-receipt me-2"></i>Detalle de Pedido #MAR-1042
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Fecha de Pedido:</span>
                    <strong>06 Nov 2026, 14:15 hrs</strong>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Dirección de Despacho:</span>
                    <strong>Av. México #1910, Providencia</strong>
                </div>

                <h6 class="fw-bold text-mariachi mb-2">Desglose de Ítems:</h6>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>2x Tacos al Pastor</strong><br>
                            <small class="text-muted">$5.990 c/u</small>
                        </div>
                        <span class="fw-bold">$11.980</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>1x Burrito Supreme</strong><br>
                            <small class="text-muted">$6.490 c/u</small>
                        </div>
                        <span class="fw-bold">$6.490</span>
                    </li>
                </ul>

                <div class="bg-light p-3 rounded-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold fs-5 text-dark">Total Pagado:</span>
                    <span class="fw-bold fs-4 text-mariachi">$18.470</span>
                </div>
            </div>
            <div class="modal-footer justify-content-center bg-light border-0 p-3">
                <button type="button" class="btn btn-mariachi rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>
