<?php
/**
 * admin/usuarios.php - Gestión de Usuarios y Permisos de Perfil
 * Taquería "El Mariachi"
 */
$pageTitle = "Panel de Administración - Gestión de Usuarios";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral Reutilizable -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Contenido Principal: Gestión de Usuarios -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">Gestión de Usuarios y Roles</h2>
                    <p class="text-muted mb-0">Asignación de permisos por perfil (Cliente, Cajero, Despacho, Admin)</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Usuario</th>
                                <th>RUT</th>
                                <th>Correo Electrónico</th>
                                <th>Perfil Asignado</th>
                                <th>Estado</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Juan Pérez</strong></td>
                                <td>18.452.109-2</td>
                                <td>juan.perez@email.com</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-primary" style="width: 170px;">
                                        <option value="cliente" selected>Cliente</option>
                                        <option value="cajero">Cajero Virtual</option>
                                        <option value="despacho">Encargado Despacho</option>
                                        <option value="admin">Administrador</option>
                                    </select>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end"><button class="btn btn-sm btn-outline-secondary rounded-pill">Guardar</button></td>
                            </tr>
                            <tr>
                                <td><strong>Camila Soto</strong></td>
                                <td>19.123.456-7</td>
                                <td>c.soto@elmariachi.cl</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-warning" style="width: 170px;">
                                        <option value="cliente">Cliente</option>
                                        <option value="cajero" selected>Cajero Virtual</option>
                                        <option value="despacho">Encargado Despacho</option>
                                        <option value="admin">Administrador</option>
                                    </select>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end"><button class="btn btn-sm btn-outline-secondary rounded-pill">Guardar</button></td>
                            </tr>
                            <tr>
                                <td><strong>Rodrigo Morales</strong></td>
                                <td>16.890.123-K</td>
                                <td>r.morales@elmariachi.cl</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-info" style="width: 170px;">
                                        <option value="cliente">Cliente</option>
                                        <option value="cajero">Cajero Virtual</option>
                                        <option value="despacho" selected>Encargado Despacho</option>
                                        <option value="admin">Administrador</option>
                                    </select>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end"><button class="btn btn-sm btn-outline-secondary rounded-pill">Guardar</button></td>
                            </tr>
                            <tr>
                                <td><strong>Admin General</strong></td>
                                <td>15.678.901-4</td>
                                <td>admin@elmariachi.cl</td>
                                <td>
                                    <select class="form-select form-select-sm border-0 bg-light fw-bold text-danger" style="width: 170px;">
                                        <option value="cliente">Cliente</option>
                                        <option value="cajero">Cajero Virtual</option>
                                        <option value="despacho">Encargado Despacho</option>
                                        <option value="admin" selected>Administrador</option>
                                    </select>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end"><button class="btn btn-sm btn-outline-secondary rounded-pill">Guardar</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
