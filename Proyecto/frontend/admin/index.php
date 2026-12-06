<?php

// admin/index.php - Dashboard Principal de Administración

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['access_token']) || ($_SESSION['rol'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$GATEWAY_URL = getenv('GATEWAY_URL') ?: 'http://localhost:8000';
$token = $_SESSION['access_token'];

function adminApiGet($url, $token) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($code === 200 && $res) ? json_decode($res, true) : null;
}

$ordersRes = adminApiGet($GATEWAY_URL . '/api/v1/orders?limit=50', $token);
$clientsRes = adminApiGet($GATEWAY_URL . '/api/v1/clients?limit=1', $token);
$productsRes = adminApiGet($GATEWAY_URL . '/api/v1/inventory/products?available_only=false', $token);

$ordersList = $ordersRes['data'] ?? [];
$totalClientes = $clientsRes['total_users'] ?? 0;
$totalProductos = isset($productsRes['data']) ? count($productsRes['data']) : 0;

$ventasTotales = 0;
$pedidosActivos = 0;
foreach ($ordersList as $ord) {
    $est = strtolower($ord['estado'] ?? '');
    if ($est !== 'anulado' && $est !== 'cancelado') {
        $ventasTotales += (float)($ord['total'] ?? 0);
    }
    if (!in_array($est, ['entregado', 'anulado', 'cancelado'], true)) {
        $pedidosActivos++;
    }
}
$recentOrders = array_slice($ordersList, 0, 8);

$pageTitle = "Panel de Administración - Dashboard";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Dashboard -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">Dashboard General</h2>
                    <p class="text-muted mb-0">Resumen operativo y métricas reales desde MongoDB</p>
                </div>
                <span class="badge bg-success fs-6 px-3 py-2 rounded-pill"><i class="bi bi-circle-fill me-1 fs-6"></i> Sistema En Línea</span>
            </div>

            <!-- Tarjetas de Métricas (KPIs) -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase fw-bold">Ventas Totales</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">$<?php echo number_format($ventasTotales, 0, ',', '.'); ?></h3>
                            </div>
                            <div class="bg-light p-3 rounded-circle text-success"><i class="bi bi-currency-dollar fs-3"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-warning">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase fw-bold">Pedidos Activos</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1"><?php echo $pedidosActivos; ?></h3>
                            </div>
                            <div class="bg-light p-3 rounded-circle text-warning"><i class="bi bi-truck fs-3"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase fw-bold">Usuarios Reg.</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1"><?php echo (int)$totalClientes; ?></h3>
                            </div>
                            <div class="bg-light p-3 rounded-circle text-primary"><i class="bi bi-people fs-3"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-danger">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase fw-bold">Productos Menú</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1"><?php echo (int)$totalProductos; ?></h3>
                            </div>
                            <div class="bg-light p-3 rounded-circle text-danger"><i class="bi bi-journal-richtext fs-3"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla Actividad Reciente -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-mariachi mb-0"><i class="bi bi-clock-history me-2"></i>Pedidos Recientes</h5>
                    <a href="ventas.php" class="btn btn-sm btn-outline-mariachi rounded-pill">Ver Todos</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th># Pedido</th>
                                    <th>Cliente</th>
                                    <th>Dirección</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentOrders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No hay pedidos registrados aún en MongoDB.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentOrders as $ord):
                                        $est = strtolower($ord['estado'] ?? 'en_preparacion');
                                        if ($est === 'entregado') {
                                            $badge = '<span class="badge bg-success">Entregado</span>';
                                        } elseif ($est === 'en_camino') {
                                            $badge = '<span class="badge bg-info text-dark">En Camino</span>';
                                        } elseif ($est === 'anulado' || $est === 'cancelado') {
                                            $badge = '<span class="badge bg-danger">Anulado</span>';
                                        } else {
                                            $badge = '<span class="badge bg-warning text-dark">En Preparación</span>';
                                        }
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo htmlspecialchars($ord['id'] ?? ''); ?></strong></td>
                                        <td><?php echo htmlspecialchars($ord['cliente_nombre'] ?? 'Cliente'); ?></td>
                                        <td><?php echo htmlspecialchars($ord['direccion_despacho'] ?? '-'); ?></td>
                                        <td class="fw-bold text-success">$<?php echo number_format((float)($ord['total'] ?? 0), 0, ',', '.'); ?></td>
                                        <td><?php echo $badge; ?></td>
                                        <td><a href="ventas.php" class="btn btn-sm btn-outline-mariachi rounded-pill">Gestionar</a></td>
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
</div>

<?php include '../includes/admin-footer.php'; ?>
