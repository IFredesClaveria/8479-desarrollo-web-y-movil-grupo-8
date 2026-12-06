<?php

// admin/usuarios.php - Gestión de Usuarios y Permisos de Perfil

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

function callClientsApi($method, $url, $token, $payload = null) {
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

// CRUD Usuarios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $payload = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'rut'      => trim($_POST['rut'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'rol'      => trim($_POST['rol'] ?? 'cliente'),
            'password' => $_POST['password'] ?? ''
        ];
        $resp = callClientsApi('POST', $GATEWAY_URL . '/api/v1/clients/admin-create', $token, $payload);
        if ($resp['code'] === 201) {
            $mensajeExito = "Usuario <strong>" . htmlspecialchars($payload['nombre']) . "</strong> creado exitosamente en MongoDB.";
        } else {
            $mensajeError = $resp['body']['detail'] ?? "Error al crear usuario (HTTP {$resp['code']}).";
        }
    } elseif ($action === 'update') {
        $uid = trim($_POST['user_id'] ?? '');
        $payload = [
            'rol'    => trim($_POST['rol'] ?? 'cliente'),
            'estado' => trim($_POST['estado'] ?? 'activo')
        ];
        $resp = callClientsApi('PUT', $GATEWAY_URL . '/api/v1/clients/' . urlencode($uid) . '/role', $token, $payload);
        if ($resp['code'] === 200) {
            $mensajeExito = "Permisos y estado del usuario <strong>" . htmlspecialchars($uid) . "</strong> actualizados.";
        } else {
            $mensajeError = $resp['body']['detail'] ?? "Error al actualizar usuario (HTTP {$resp['code']}).";
        }
    } elseif ($action === 'delete') {
        $uid = trim($_POST['user_id'] ?? '');
        $resp = callClientsApi('DELETE', $GATEWAY_URL . '/api/v1/clients/' . urlencode($uid), $token);
        if ($resp['code'] === 200) {
            $mensajeExito = "Usuario <strong>" . htmlspecialchars($uid) . "</strong> desactivado del sistema.";
        } else {
            $mensajeError = $resp['body']['detail'] ?? "Error al desactivar usuario (HTTP {$resp['code']}).";
        }
    }
}

// Consultar lista de usuarios
$listResp = callClientsApi('GET', $GATEWAY_URL . '/api/v1/clients?limit=50', $token);
$usuarios = $listResp['body']['data'] ?? [];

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
                    <p class="text-muted mb-0">Alta, modificación de perfiles y permisos asignados en MongoDB</p>
                </div>
                <div>
                    <button class="btn btn-mariachi font-weight-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
                        <i class="bi bi-person-plus-fill me-2"></i>+ Crear Nuevo Usuario
                    </button>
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
                            <?php if (empty($usuarios)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No hay usuarios registrados en la base de datos.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($usuarios as $usr):
                                    $uid = $usr['id'] ?? '';
                                    $rol = strtolower($usr['rol'] ?? 'cliente');
                                    $est = strtolower($usr['estado'] ?? 'activo');

                                    if ($rol === 'admin') {
                                        $rolBadge = '<span class="badge bg-danger-subtle text-danger fw-bold px-3 py-2 rounded-pill"><i class="bi bi-shield-lock-fill me-1"></i>Administrador</span>';
                                    } elseif ($rol === 'cajero') {
                                        $rolBadge = '<span class="badge bg-warning-subtle text-dark fw-bold px-3 py-2 rounded-pill"><i class="bi bi-calculator-fill me-1"></i>Cajero Virtual</span>';
                                    } elseif ($rol === 'despacho') {
                                        $rolBadge = '<span class="badge bg-info-subtle text-info-emphasis fw-bold px-3 py-2 rounded-pill"><i class="bi bi-truck me-1"></i>Encargado Despacho</span>';
                                    } else {
                                        $rolBadge = '<span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill"><i class="bi bi-person-fill me-1"></i>Cliente</span>';
                                    }
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($usr['nombre'] ?? ''); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($uid); ?></small></td>
                                    <td><?php echo htmlspecialchars($usr['rut'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($usr['email'] ?? ''); ?></td>
                                    <td><?php echo $rolBadge; ?></td>
                                    <td>
                                        <?php if ($est === 'activo'): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-warning rounded-pill me-1"
                                                onclick='abrirEditarUsuario(<?php echo json_encode($usr, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                                title="Editar Rol / Estado">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                                onclick="abrirEliminarUsuario('<?php echo htmlspecialchars($uid, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($usr['nombre'] ?? '', ENT_QUOTES); ?>')"
                                                title="Desactivar Usuario">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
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

<!-- MODAL 1: CREAR NUEVO USUARIO -->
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
                <form id="formNuevoUsuario" action="usuarios.php" method="POST">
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

<!-- MODAL 2: EDITAR USUARIO Y ROL -->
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
                <form id="formEditarUsuario" action="usuarios.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="user_id" id="editUserId" value="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editNombre" class="form-label fw-bold">Nombre Completo</label>
                            <input type="text" class="form-control bg-light" id="editNombre" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label fw-bold">Correo Electrónico</label>
                            <input type="email" class="form-control bg-light" id="editEmail" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="editPerfil" class="form-label fw-bold">Modificar Perfil / Rol</label>
                            <select class="form-select fw-bold" id="editPerfil" name="rol">
                                <option value="cliente">Cliente</option>
                                <option value="cajero">Cajero Virtual</option>
                                <option value="despacho">Encargado de Despacho</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editEstado" class="form-label fw-bold">Estado de Cuenta</label>
                            <select class="form-select" id="editEstado" name="estado">
                                <option value="activo">Activo</option>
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

<!-- MODAL 3: ELIMINAR / DAR DE BAJA USUARIO -->
<div class="modal fade" id="modalEliminarUsuario" tabindex="-1" aria-labelledby="modalEliminarUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEliminarUsuarioLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar Desactivación de Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="usuarios.php" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" id="deleteUserId" value="">
                <div class="modal-body p-4 text-center bg-white">
                    <i class="bi bi-person-x-fill text-danger display-1 mb-3"></i>
                    <h4 class="fw-bold mb-2">¿Dar de baja a <span id="deleteUserName">este usuario</span>?</h4>
                    <p class="text-muted mb-0">El usuario perderá el acceso inmediato al sistema y a sus permisos asignados.</p>
                </div>
                <div class="modal-footer justify-content-center bg-light border-0 p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                        <i class="bi bi-trash-fill me-1"></i>Sí, Desactivar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Cargar datos del usuario al editar o desactivar
function abrirEditarUsuario(usr) {
    document.getElementById('editUserId').value = usr.id || '';
    document.getElementById('editNombre').value = usr.nombre || '';
    document.getElementById('editEmail').value = usr.email || '';
    document.getElementById('editPerfil').value = (usr.rol || 'cliente').toLowerCase();
    document.getElementById('editEstado').value = (usr.estado || 'activo').toLowerCase();
    new bootstrap.Modal(document.getElementById('modalEditarUsuario')).show();
}

function abrirEliminarUsuario(id, nombre) {
    document.getElementById('deleteUserId').value = id;
    document.getElementById('deleteUserName').textContent = nombre;
    new bootstrap.Modal(document.getElementById('modalEliminarUsuario')).show();
}
</script>


<?php include '../includes/admin-footer.php'; ?>
