<?php

// admin/ventas.php - Control Global de Pedidos y Ventas
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['access_token']) || ($_SESSION['rol'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$GATEWAY_URL = getenv('GATEWAY_URL') ?: 'http://localhost:8000';
$token = $_SESSION['access_token'];
$mensajeExito = '';
$mensajeError = '';

function callOrdersApi($method, $url, $token, $payload = null) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    if ($payload !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    }
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => json_decode($res, true)];
}

// Actualizar estado del pedido en mariachi-orders
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $orderId = trim($_POST['order_id'] ?? '');
    $nuevoEstado = trim($_POST['estado'] ?? 'en_preparacion');
    $resp = callOrdersApi('PUT', $GATEWAY_URL . '/api/v1/orders/' . urlencode($orderId) . '/status', $token, [
        'estado' => $nuevoEstado
    ]);
    if ($resp['code'] === 200) {
        $mensajeExito = "Estado del pedido <strong>#" . htmlspecialchars($orderId) . "</strong> actualizado a <strong>" . htmlspecialchars($nuevoEstado) . "</strong>.";
    } else {
        $mensajeError = $resp['body']['detail'] ?? "No se pudo actualizar el pedido (HTTP {$resp['code']}).";
    }
}

// Consultar pedidos
$ordersResp = callOrdersApi('GET', $GATEWAY_URL . '/api/v1/orders?limit=50', $token);
$pedidos = $ordersResp['body']['data'] ?? [];


$pageTitle = "Panel de Administración - Control de Pedidos";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Control de Pedidos -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">Control Global de Pedidos</h2>
                    <p class="text-muted mb-0">Seguimiento de compras, pagos y actualización de estados de envío en MongoDB</p>
                </div>
            </div>

            <?php if (!empty($mensajeExito)): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?php echo $mensajeExito; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($mensajeError)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $mensajeError; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th># Pedido</th>
                                <th>Fecha / Hora</th>
                                <th>Cliente & Dirección</th>
                                <th>Pago</th>
                                <th>Total</th>
                                <th>Estado del Envío</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pedidos)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No hay pedidos registrados en MongoDB.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pedidos as $ord):
                                    $oid = $ord['id'] ?? '';
                                    $formId = 'form-order-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $oid);
                                    $est = strtolower($ord['estado'] ?? 'en_preparacion');
                                    $fechaFmt = !empty($ord['created_at']) ? date('d/m/Y H:i', strtotime($ord['created_at'])) : '-';
                                    $medioPago = strtoupper($ord['medio_pago'] ?? 'N/A');
                                    $estadoPago = $ord['estado_pago'] ?? 'pendiente';
                                    $payBadgeClass = ($estadoPago === 'aprobado') ? 'bg-success' : 'bg-secondary';
                                ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($oid); ?></strong></td>
                                    <td><small><?php echo htmlspecialchars($fechaFmt); ?></small></td>
                                    <td>
                                        <?php echo htmlspecialchars($ord['cliente_nombre'] ?? 'Cliente'); ?><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($ord['direccion_despacho'] ?? '-'); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $payBadgeClass; ?>">
                                            <?php echo htmlspecialchars($medioPago . ' (' . $estadoPago . ')'); ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold text-mariachi">$<?php echo number_format((float)($ord['total'] ?? 0), 0, ',', '.'); ?></td>
                                    <td>
                                        <select name="estado" form="<?php echo htmlspecialchars($formId); ?>" class="form-select form-select-sm border-0 bg-light fw-bold" style="width: 165px;">
                                            <option value="en_preparacion" <?php echo ($est === 'en_preparacion') ? 'selected' : ''; ?>>En Preparación</option>
                                            <option value="en_camino" <?php echo ($est === 'en_camino') ? 'selected' : ''; ?>>En Camino 🛵</option>
                                            <option value="entregado" <?php echo ($est === 'entregado') ? 'selected' : ''; ?>>Entregado</option>
                                            <option value="anulado" <?php echo ($est === 'anulado') ? 'selected' : ''; ?>>Anulado</option>
                                        </select>
                                    </td>
                                    <td class="text-end">
                                        <form id="<?php echo htmlspecialchars($formId); ?>" action="ventas.php" method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($oid); ?>">
                                            <button type="submit" class="btn btn-sm btn-mariachi rounded-pill">Actualizar</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/admin-footer.php'; ?>

