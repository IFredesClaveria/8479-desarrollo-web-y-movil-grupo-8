<?php
/**
 * admin/index.php - Dashboard Principal de Administración
 * Taquería "El Mariachi"
 */
$pageTitle = "Panel de Administración - Dashboard";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral Reutilizable -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Contenido Principal: Dashboard -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">Dashboard General</h2>
                    <p class="text-muted mb-0">Resumen operativo y métricas principales del día</p>
                </div>
                <span class="badge bg-success fs-6 px-3 py-2 rounded-pill"><i class="bi bi-circle-fill me-1 fs-6"></i> Sistema En Línea</span>
            </div>

            <!-- Tarjetas de Métricas (KPIs) -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase fw-bold">Ventas Hoy</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">$184.900</h3>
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
                                <h3 class="fw-bold text-dark mb-0 mt-1">12</h3>
                            </div>
                            <div class="bg-light p-3 rounded-circle text-warning"><i class="bi bi-truck fs-3"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-uppercase fw-bold">Clientes Reg.</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">148</h3>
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
                                <h3 class="fw-bold text-dark mb-0 mt-1">18</h3>
                            </div>
                            <div class="bg-light p-3 rounded-circle text-danger"><i class="bi bi-journal-richtext fs-3"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla Actividad Reciente -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold text-mariachi mb-0"><i class="bi bi-clock-history me-2"></i>Pedidos Recientes</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th># Pedido</th>
                                    <th>Cliente</th>
                                    <th>Comuna / Dirección</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>#MAR-1042</strong></td>
                                    <td>Juan Pérez</td>
                                    <td>Av. México #1910, Providencia</td>
                                    <td class="fw-bold text-success">$18.470</td>
                                    <td><span class="badge bg-warning text-dark">En Preparación</span></td>
                                    <td><a href="ventas.php" class="btn btn-sm btn-outline-mariachi rounded-pill">Ver Detalle</a></td>
                                </tr>
                                <tr>
                                    <td><strong>#MAR-1041</strong></td>
                                    <td>María González</td>
                                    <td>Av. Italia #520, Ñuñoa</td>
                                    <td class="fw-bold text-success">$12.990</td>
                                    <td><span class="badge bg-info text-dark">En Camino</span></td>
                                    <td><a href="ventas.php" class="btn btn-sm btn-outline-mariachi rounded-pill">Ver Detalle</a></td>
                                </tr>
                                <tr>
                                    <td><strong>#MAR-1040</strong></td>
                                    <td>Carlos Silva</td>
                                    <td>Moneda #1120, Santiago</td>
                                    <td class="fw-bold text-success">$24.500</td>
                                    <td><span class="badge bg-success">Entregado</span></td>
                                    <td><a href="ventas.php" class="btn btn-sm btn-outline-mariachi rounded-pill">Ver Detalle</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
