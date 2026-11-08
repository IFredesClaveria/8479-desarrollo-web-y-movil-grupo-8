<?php

// admin/usuarios.php - Gestión de Usuarios y Permisos de Perfil

$pageTitle = "Panel de Administración - Gestión de Usuarios";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Gestión de Usuarios -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">
                        <i class="bi bi-people-fill me-2"></i>Gestión de Usuarios y Roles
                    </h2>
                    <p class="text-muted mb-0">Alta, modificación de perfiles y permisos asignados en el sistema</p>
                </div>
                <div>
                    <!-- Botón para Abrir Modal Nuevo Usuario (Solo Admin) -->
                    <button class="btn btn-mariachi font-weight-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
                        <i class="bi bi-person-plus-fill me-2"></i>+ Crear Nuevo Usuario
                    </button>
                </div>
            </div>

            <!-- Tabla de Usuarios -->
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
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Juan Pérez</strong></td>
                                <td>18.452.109-2</td>
                                <td>juan.perez@email.com</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill">
                                        <i class="bi bi-person-fill me-1"></i>Cliente
                                    </span>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario" title="Editar Usuario">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarUsuario" title="Eliminar Usuario">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Camila Soto</strong></td>
                                <td>19.123.456-7</td>
                                <td>c.soto@elmariachi.cl</td>
                                <td>
                                    <span class="badge bg-warning-subtle text-dark fw-bold px-3 py-2 rounded-pill">
                                        <i class="bi bi-calculator-fill me-1"></i>Cajero Virtual
                                    </span>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario" title="Editar Usuario">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarUsuario" title="Eliminar Usuario">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Rodrigo Morales</strong></td>
                                <td>16.890.123-K</td>
                                <td>r.morales@elmariachi.cl</td>
                                <td>
                                    <span class="badge bg-info-subtle text-info-emphasis fw-bold px-3 py-2 rounded-pill">
                                        <i class="bi bi-truck me-1"></i>Encargado Despacho
                                    </span>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario" title="Editar Usuario">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarUsuario" title="Eliminar Usuario">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Admin General</strong></td>
                                <td>15.678.901-4</td>
                                <td>admin@elmariachi.cl</td>
                                <td>
                                    <span class="badge bg-danger-subtle text-danger fw-bold px-3 py-2 rounded-pill">
                                        <i class="bi bi-shield-lock-fill me-1"></i>Administrador
                                    </span>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario" title="Editar Usuario">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarUsuario" title="Eliminar Usuario">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 1: CREAR NUEVO USUARIO (ADMIN)      -->
<!-- ========================================== -->
<div class="modal fade" id="modalNuevoUsuario" tabindex="-1" aria-labelledby="modalNuevoUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalNuevoUsuarioLabel">
                    <i class="bi bi-person-plus-fill me-2"></i>Crear Nuevo Usuario del Sistema
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="formNuevoUsuario" action="admin-usuarios.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="newNombre" class="form-label fw-bold">Nombre Completo *</label>
                            <input type="text" class="form-control" id="newNombre" name="nombre" placeholder="Ej. Carlos Mendoza" required>
                        </div>
                        <div class="col-md-6">
                            <label for="newRut" class="form-label fw-bold">RUT *</label>
                            <input type="text" class="form-control" id="newRut" name="rut" placeholder="17.890.123-4" required>
                        </div>
                        <div class="col-md-6">
                            <label for="newEmail" class="form-label fw-bold">Correo Electrónico *</label>
                            <input type="email" class="form-control" id="newEmail" name="email" placeholder="carlos.mendoza@elmariachi.cl" required>
                        </div>
                        <div class="col-md-6">
                            <label for="newTelefono" class="form-label fw-bold">Teléfono de Contacto</label>
                            <input type="tel" class="form-control" id="newTelefono" name="telefono" placeholder="+56 9 8765 4321">
                        </div>
                        <div class="col-md-6">
                            <label for="newPerfil" class="form-label fw-bold">Perfil / Rol Asignado *</label>
                            <select class="form-select fw-bold text-mariachi" id="newPerfil" name="rol" required>
                                <option value="" disabled selected>Selecciona un rol...</option>
                                <option value="cliente">Cliente</option>
                                <option value="cajero">Cajero Virtual</option>
                                <option value="despacho">Encargado de Despacho</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="newPass" class="form-label fw-bold">Contraseña Inicial *</label>
                            <input type="password" class="form-control" id="newPass" name="password" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="modal-footer px-0 pb-0 pt-4 border-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-mariachi font-weight-bold rounded-pill px-4 shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i>Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: EDITAR USUARIO Y ROL             -->
<!-- ========================================== -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEditarUsuarioLabel">
                    <i class="bi bi-pencil-square me-2"></i>Editar Usuario y Asignación de Rol
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="formEditarUsuario" action="admin-usuarios.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="user_id" id="editUserId" value="1">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editNombre" class="form-label fw-bold">Nombre Completo</label>
                            <input type="text" class="form-control" id="editNombre" name="nombre" value="Juan Pérez" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editRut" class="form-label fw-bold">RUT</label>
                            <input type="text" class="form-control" id="editRut" name="rut" value="18.452.109-2" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label fw-bold">Correo Electrónico</label>
                            <input type="email" class="form-control" id="editEmail" name="email" value="juan.perez@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editPerfil" class="form-label fw-bold">Modificar Perfil / Rol</label>
                            <select class="form-select fw-bold" id="editPerfil" name="rol">
                                <option value="cliente" selected>Cliente</option>
                                <option value="cajero">Cajero Virtual</option>
                                <option value="despacho">Encargado de Despacho</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editEstado" class="form-label fw-bold">Estado de Cuenta</label>
                            <select class="form-select" id="editEstado" name="estado">
                                <option value="activo" selected>Activo</option>
                                <option value="inactivo">Inactivo / Suspendido</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer px-0 pb-0 pt-4 border-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold font-weight-bold rounded-pill px-4 shadow-sm text-dark">
                            <i class="bi bi-save-fill me-1"></i>Actualizar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 3: ELIMINAR / DAR DE BAJA USUARIO    -->
<!-- ========================================== -->
<div class="modal fade" id="modalEliminarUsuario" tabindex="-1" aria-labelledby="modalEliminarUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEliminarUsuarioLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar Desactivación de Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-white">
                <i class="bi bi-person-x-fill text-danger display-1 mb-3"></i>
                <h4 class="fw-bold mb-2">¿Dar de baja este usuario?</h4>
                <p class="text-muted mb-0">El usuario perderá el acceso inmediato al sistema y a sus permisos asignados. Esta acción se registrará en los logs de auditoría del administrador.</p>
            </div>
            <div class="modal-footer justify-content-center bg-light border-0 p-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-trash-fill me-1"></i>Sí, Desactivar Usuario
                </button>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin-footer.php'; ?>
