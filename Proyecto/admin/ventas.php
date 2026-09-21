<?php
/**
 * admin/ventas.php - Control Global de Pedidos y Ventas
 * Taquería "El Mariachi"
 */
$pageTitle = "Panel de Administración - Control de Pedidos";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral Reutilizable -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Contenido Principal: Control de Pedidos -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">Control Global de Pedidos</h2>
                    <p class="text-muted mb-0">Seguimiento de compras, pagos y actualización de estados de envío</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th># Pedido</th>
                                <th>Fecha / Hora</th>
                                <th>Cliente</th>
                                <th>Pago</th>
                                <th>Total</th>
                                <th>Estado del Envío</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>#MAR-1042</strong></td>
                                <td>20/09 - 14:15</td>
                                <td>Juan Pérez<br><small class="text-muted">Providencia</small></td>
                                <td><span class="badge bg-success">WebPay Aprobado</span></td>
                                <td class="fw-bold text-mariachi">$18.470</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-warning" style="width: 160px;">
                                        <option value="preparacion" selected>En Preparación</option>
                                        <option value="camino">En Camino 🛵</option>
                                        <option value="entregado">Entregado</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </td>
                                <td class="text-end"><button class="btn btn-sm btn-mariachi rounded-pill">Actualizar</button></td>
                            </tr>
                            <tr>
                                <td><strong>#MAR-1041</strong></td>
                                <td>20/09 - 13:50</td>
                                <td>María González<br><small class="text-muted">Ñuñoa</small></td>
                                <td><span class="badge bg-success">WebPay Aprobado</span></td>
                                <td class="fw-bold text-mariachi">$12.990</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-info" style="width: 160px;">
                                        <option value="preparacion">En Preparación</option>
                                        <option value="camino" selected>En Camino 🛵</option>
                                        <option value="entregado">Entregado</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </td>
                                <td class="text-end"><button class="btn btn-sm btn-mariachi rounded-pill">Actualizar</button></td>
                            </tr>
                            <tr>
                                <td><strong>#MAR-1040</strong></td>
                                <td>20/09 - 12:30</td>
                                <td>Carlos Silva<br><small class="text-muted">Santiago Central</small></td>
                                <td><span class="badge bg-secondary">Efectivo contra Entrega</span></td>
                                <td class="fw-bold text-mariachi">$24.500</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-success" style="width: 160px;">
                                        <option value="preparacion">En Preparación</option>
                                        <option value="camino">En Camino 🛵</option>
                                        <option value="entregado" selected>Entregado</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </td>
                                <td class="text-end"><button class="btn btn-sm btn-mariachi rounded-pill">Actualizar</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
