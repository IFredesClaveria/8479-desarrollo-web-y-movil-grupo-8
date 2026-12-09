<?php

// perfil.php - Mi Perfil de Cliente e Historial de Pedidos

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['access_token']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$GATEWAY_URL = getenv('GATEWAY_URL') ?: 'http://localhost:8000';
$clientId = !empty($_SESSION['client_id']) ? $_SESSION['client_id'] : $_SESSION['user_id'];

$perfilData = [
    'nombre'    => $_SESSION['nombre'] ?? 'Usuario',
    'rut'       => !empty($_SESSION['rut']) ? $_SESSION['rut'] : 'No registrado',
    'email'     => $_SESSION['email'] ?? 'No registrado',
    'telefono'  => 'No registrado',
    'comuna'    => 'No registrada',
    'direccion' => 'No registrada',
    'rol'       => $_SESSION['rol'] ?? 'cliente',
    'orders'    => []
];

$graphqlQuery = json_encode([
    'query' => 'query($cid: String!) {
        resumenCliente(clientId: $cid) {
            clientId
            userId
            rut
            nombre
            email
            telefono
            rol
            estado
            orders {
                id
                fecha
                total
                estado
                items {
                    productoId
                    nombre
                    cantidad
                    precioUnitario
                }
            }
        }
    }',
    'variables' => ['cid' => $clientId]
]);

$gqlErrorMsg = '';
$ch = curl_init($GATEWAY_URL . '/graphql');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $_SESSION['access_token']
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $graphqlQuery);
$gqlResponse = curl_exec($ch);
$gqlHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($gqlHttpCode === 200 && $gqlResponse) {
    $gqlData = json_decode($gqlResponse, true);
    if (!empty($gqlData['errors'])) {
        $gqlErrorMsg = $gqlData['errors'][0]['message'] ?? 'Error al cargar el resumen del cliente.';
    }
    if (!empty($gqlData['data']['resumenCliente'])) {
        $rc = $gqlData['data']['resumenCliente'];
        $perfilData['nombre']   = !empty($rc['nombre']) ? $rc['nombre'] : $perfilData['nombre'];
        $perfilData['rut']      = !empty($rc['rut']) ? $rc['rut'] : $perfilData['rut'];
        $perfilData['email']    = !empty($rc['email']) ? $rc['email'] : $perfilData['email'];
        $perfilData['telefono'] = !empty($rc['telefono']) ? $rc['telefono'] : $perfilData['telefono'];
        $perfilData['rol']      = !empty($rc['rol']) ? $rc['rol'] : $perfilData['rol'];
        $perfilData['orders']   = $rc['orders'] ?? [];
    }
} elseif ($gqlHttpCode !== 200) {
    $gqlErrorMsg = "No se pudo consultar el historial de pedidos (HTTP {$gqlHttpCode}).";
}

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
                    <h3 class="font-mariachi text-gold mb-1"><?php echo htmlspecialchars($perfilData['nombre']); ?></h3>
                    <span class="badge bg-gold text-dark font-weight-bold px-3 py-2 rounded-pill">
                        <i class="bi bi-star-fill me-1"></i><?php echo ($perfilData['rol'] === 'admin') ? 'Administrador' : 'Cliente Registrado'; ?>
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
                                <strong><?php echo htmlspecialchars($perfilData['rut']); ?></strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-envelope-fill text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Correo Electrónico</small>
                                <strong><?php echo htmlspecialchars($perfilData['email']); ?></strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-telephone-fill text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Teléfono</small>
                                <strong><?php echo htmlspecialchars($perfilData['telefono']); ?></strong>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-person-badge-fill text-mariachi fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">ID de Cuenta</small>
                                <strong><?php echo htmlspecialchars($clientId); ?></strong>
                            </div>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <?php if (($perfilData['rol'] ?? '') === 'admin'): ?>
                            <a href="admin/index.php" class="btn btn-gold text-dark fw-bold rounded-pill shadow-sm">
                                <i class="bi bi-shield-lock-fill me-2"></i>Ir al Panel de Admin
                            </a>
                        <?php endif; ?>
                        <button class="btn btn-outline-mariachi font-weight-bold rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEditarPerfil">
                            <i class="bi bi-pencil-square me-2"></i>Editar Mis Datos
                        </button>
                        <a href="login.php?action=logout" class="btn btn-outline-danger font-weight-bold rounded-pill">
                            <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                        </a>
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
            <?php if (!empty($gqlErrorMsg)): ?>
                <div class="alert alert-warning shadow-sm border-0 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($gqlErrorMsg); ?>
                </div>
            <?php endif; ?>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Folio Pedido</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado Despacho</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($perfilData['orders'])): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-bag-x fs-1 d-block mb-2 opacity-50"></i>
                                        Aún no tienes pedidos registrados en el sistema.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($perfilData['orders'] as $ord):
                                    $estadoRaw = strtolower($ord['estado'] ?? 'en_preparacion');
                                    if ($estadoRaw === 'entregado') {
                                        $badgeHtml = '<span class="badge bg-success fw-bold px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i>Entregado 🛵</span>';
                                    } elseif ($estadoRaw === 'anulado') {
                                        $badgeHtml = '<span class="badge bg-danger fw-bold px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i>Anulado</span>';
                                    } elseif ($estadoRaw === 'en_camino') {
                                        $badgeHtml = '<span class="badge bg-info text-dark fw-bold px-3 py-2 rounded-pill"><i class="bi bi-truck me-1"></i>En Camino</span>';
                                    } else {
                                        $badgeHtml = '<span class="badge bg-warning-subtle text-warning-emphasis fw-bold px-3 py-2 rounded-pill"><i class="bi bi-fire me-1"></i>En Preparación</span>';
                                    }
                                    $fechaFmt = !empty($ord['fecha']) ? date('d M Y, H:i', strtotime($ord['fecha'])) : '-';
                                ?>
                                <tr>
                                    <td><strong class="text-mariachi">#<?php echo htmlspecialchars($ord['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($fechaFmt); ?></td>
                                    <td class="fw-bold text-success">$<?php echo number_format((float)($ord['total'] ?? 0), 0, ',', '.'); ?></td>
                                    <td><?php echo $badgeHtml; ?></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-mariachi rounded-pill px-3" onclick="verDetallePedido('<?php echo htmlspecialchars($ord['id'], ENT_QUOTES); ?>')">
                                            <i class="bi bi-eye-fill me-1"></i>Ver Detalle
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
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
                        <input type="text" class="form-control" id="editProfileNombre" value="<?php echo htmlspecialchars($perfilData['nombre']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProfileTel" class="form-label fw-bold">Teléfono de Contacto *</label>
                        <input type="tel" class="form-control" id="editProfileTel" value="<?php echo htmlspecialchars($perfilData['telefono']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProfileComuna" class="form-label fw-bold">Comuna de Despacho *</label>
                        <select class="form-select" id="editProfileComuna" required>
                            <option value="Providencia" <?php echo ($perfilData['comuna'] === 'Providencia') ? 'selected' : ''; ?>>Providencia</option>
                            <option value="Santiago Central" <?php echo ($perfilData['comuna'] === 'Santiago Central') ? 'selected' : ''; ?>>Santiago Central</option>
                            <option value="Ñuñoa" <?php echo ($perfilData['comuna'] === 'Ñuñoa') ? 'selected' : ''; ?>>Ñuñoa</option>
                            <option value="Las Condes" <?php echo ($perfilData['comuna'] === 'Las Condes') ? 'selected' : ''; ?>>Las Condes</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editProfileDir" class="form-label fw-bold">Dirección de Entrega *</label>
                        <input type="text" class="form-control" id="editProfileDir" value="<?php echo htmlspecialchars($perfilData['direccion']); ?>" required>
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
                    <i class="bi bi-receipt me-2"></i>Detalle de Pedido
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white" id="modalDetalleBody">
            </div>
            <div class="modal-footer justify-content-center bg-light border-0 p-3">
                <button type="button" class="btn btn-mariachi rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
const ordersData = <?php echo json_encode($perfilData['orders']); ?>;

function verDetallePedido(orderId) {
    const order = ordersData.find(o => o.id === orderId);
    if (!order) return;

    document.getElementById('modalDetallePedidoLabel').innerHTML = `<i class="bi bi-receipt me-2"></i>Detalle de Pedido #${order.id}`;

    let itemsHtml = '';
    if (order.items && order.items.length > 0) {
        order.items.forEach(it => {
            const sub = (it.cantidad || 1) * (it.precioUnitario || 0);
            itemsHtml += `
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div>
                        <strong>${it.cantidad}x ${it.nombre}</strong><br>
                        <small class="text-muted">$${Number(it.precioUnitario || 0).toLocaleString('es-CL')} c/u</small>
                    </div>
                    <span class="fw-bold">$${Number(sub).toLocaleString('es-CL')}</span>
                </li>`;
        });
    } else {
        itemsHtml = '<li class="list-group-item px-0 text-muted">Sin ítems registrados.</li>';
    }

    const fechaStr = order.fecha ? new Date(order.fecha).toLocaleString('es-CL') : '-';
    document.getElementById('modalDetalleBody').innerHTML = `
        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
            <span class="text-muted">Fecha de Pedido:</span>
            <strong>${fechaStr}</strong>
        </div>
        <h6 class="fw-bold text-mariachi mb-2">Desglose de Ítems:</h6>
        <ul class="list-group list-group-flush mb-3">${itemsHtml}</ul>
        <div class="bg-light p-3 rounded-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5 text-dark">Total Pagado:</span>
            <span class="fw-bold fs-4 text-mariachi">$${Number(order.total || 0).toLocaleString('es-CL')}</span>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('modalDetallePedido'));
    modal.show();
}
</script>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>
