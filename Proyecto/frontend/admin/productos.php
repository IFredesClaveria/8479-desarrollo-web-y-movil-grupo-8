<?php

// admin/productos.php - Mantenedor de Productos del Menú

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

function callInventoryApi($method, $url, $token, $payload = null) {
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

// CRUD Inventario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $payload = [
            'nombre'      => trim($_POST['nombre'] ?? ''),
            'categoria'   => trim($_POST['categoria'] ?? 'Tacos'),
            'precio'      => (float)($_POST['precio'] ?? 0),
            'stock'       => (int)($_POST['stock'] ?? 0),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'imagen_url'  => trim($_POST['imagen_url'] ?? '') ?: 'assets/img/default_food.jpg'
        ];
        $resp = callInventoryApi('POST', $GATEWAY_URL . '/api/v1/inventory/products', $token, $payload);
        if ($resp['code'] === 201) {
            $mensajeExito = "Producto <strong>" . htmlspecialchars($payload['nombre']) . "</strong> agregado correctamente a MongoDB.";
        } else {
            $mensajeError = $resp['body']['detail'] ?? "Error al crear el producto (HTTP {$resp['code']}).";
        }
    } elseif ($action === 'update') {
        $prodId = trim($_POST['product_id'] ?? '');
        $payload = [
            'precio'     => (float)($_POST['precio'] ?? 0),
            'stock'      => (int)($_POST['stock'] ?? 0),
            'disponible' => (($_POST['disponible'] ?? '1') === '1')
        ];
        $resp = callInventoryApi('PUT', $GATEWAY_URL . '/api/v1/inventory/products/' . urlencode($prodId), $token, $payload);
        if ($resp['code'] === 200) {
            $mensajeExito = "Producto <strong>" . htmlspecialchars($prodId) . "</strong> actualizado correctamente en MongoDB.";
        } else {
            $mensajeError = $resp['body']['detail'] ?? "Error al actualizar el producto (HTTP {$resp['code']}).";
        }
    } elseif ($action === 'delete') {
        $prodId = trim($_POST['product_id'] ?? '');
        $resp = callInventoryApi('DELETE', $GATEWAY_URL . '/api/v1/inventory/products/' . urlencode($prodId), $token);
        if ($resp['code'] === 200) {
            $mensajeExito = "Producto <strong>" . htmlspecialchars($prodId) . "</strong> desactivado del menú.";
        } else {
            $mensajeError = $resp['body']['detail'] ?? "Error al desactivar el producto (HTTP {$resp['code']}).";
        }
    }
}

// Obtener el catálogo
$listResp = callInventoryApi('GET', $GATEWAY_URL . '/api/v1/inventory/products?available_only=false', $token);
$productos = $listResp['body']['data'] ?? [];

$pageTitle = "Panel de Administración - Mantenedor de Productos";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Mantenedor de Productos -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">
                        <i class="bi bi-card-checklist me-2"></i>Mantenedor de Productos (Menú)
                    </h2>
                    <p class="text-muted mb-0">Gestión integral del catálogo, precios, stock y disponibilidad en MongoDB</p>
                </div>
                <div>
                    <button class="btn btn-mariachi font-weight-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoProducto">
                        <i class="bi bi-plus-lg me-1"></i>+ Agregar Producto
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

            <!-- Tabla de Productos -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre & Descripción</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($productos)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No hay productos registrados en el inventario.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($productos as $prod):
                                    $pid = $prod['id'] ?? '';
                                    $disp = !empty($prod['disponible']);
                                    $stk = (int)($prod['stock'] ?? 0);
                                ?>
                                <tr>
                                    <td><small class="fw-bold text-muted"><?php echo htmlspecialchars($pid); ?></small></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($prod['nombre'] ?? ''); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($prod['descripcion'] ?? ''); ?></small>
                                    </td>
                                    <td><span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill"><?php echo htmlspecialchars($prod['categoria'] ?? ''); ?></span></td>
                                    <td class="fw-bold text-dark">$<?php echo number_format((float)($prod['precio'] ?? 0), 0, ',', '.'); ?></td>
                                    <td><span class="fw-bold <?php echo ($stk > 0) ? 'text-primary' : 'text-danger'; ?>"><?php echo $stk; ?> un.</span></td>
                                    <td>
                                        <?php if ($disp && $stk > 0): ?>
                                            <span class="badge bg-success">Disponible</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Agotado / Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-warning rounded-pill me-1"
                                                onclick='abrirEditarProducto(<?php echo json_encode($prod, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                                title="Editar Producto">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                                onclick="abrirEliminarProducto('<?php echo htmlspecialchars($pid, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($prod['nombre'] ?? '', ENT_QUOTES); ?>')"
                                                title="Desactivar Producto">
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

<!-- MODAL 1: AGREGAR NUEVO PRODUCTO -->
<div class="modal fade" id="modalNuevoProducto" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalNuevoProductoLabel">
                    <i class="bi bi-plus-circle-fill me-2"></i>Agregar Nuevo Producto al Menú
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="formNuevoProducto" action="productos.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="prodNombre" class="form-label fw-bold">Nombre del Producto *</label>
                            <input type="text" class="form-control" id="prodNombre" name="nombre" placeholder="Ej: Tacos de Birria" required>
                        </div>
                        <div class="col-md-6">
                            <label for="prodCategoria" class="form-label fw-bold">Categoría *</label>
                            <select class="form-select fw-bold text-mariachi" id="prodCategoria" name="categoria" required>
                                <option value="" disabled selected>Selecciona categoría...</option>
                                <option value="Tacos">Tacos</option>
                                <option value="Burritos">Burritos</option>
                                <option value="Entradas">Entradas / Nachos</option>
                                <option value="Bebidas">Bebidas & Cocteles</option>
                                <option value="Promociones">Promociones Especiales</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="prodPrecio" class="form-label fw-bold">Precio Unitario ($) *</label>
                            <input type="number" class="form-control" id="prodPrecio" name="precio" placeholder="6490" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label for="prodStock" class="form-label fw-bold">Stock Inicial (Unidades) *</label>
                            <input type="number" class="form-control" id="prodStock" name="stock" placeholder="50" min="0" required>
                        </div>
                        <div class="col-12">
                            <label for="prodDescripcion" class="form-label fw-bold">Descripción Corta / Ingredientes *</label>
                            <textarea class="form-control" id="prodDescripcion" name="descripcion" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="prodImagen" class="form-label fw-bold">Ruta o URL de Imagen</label>
                            <input type="text" class="form-control" id="prodImagen" name="imagen_url" placeholder="assets/img/tacos_birria.jpg">
                        </div>
                    </div>
                    <div class="modal-footer px-0 pb-0 pt-4 border-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-mariachi font-weight-bold rounded-pill px-4 shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i>Guardar en Menú
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 2: EDITAR PRODUCTO Y STOCK -->
<div class="modal fade" id="modalEditarProducto" tabindex="-1" aria-labelledby="modalEditarProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-mariachi text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEditarProductoLabel">
                    <i class="bi bi-pencil-square me-2"></i>Editar Producto y Control de Stock
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="formEditarProducto" action="productos.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" id="editProdId" value="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editProdNombre" class="form-label fw-bold">Nombre del Producto</label>
                            <input type="text" class="form-control bg-light" id="editProdNombre" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="editProdPrecio" class="form-label fw-bold">Precio Unitario ($)</label>
                            <input type="number" class="form-control" id="editProdPrecio" name="precio" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editProdStock" class="form-label fw-bold">Stock Disponible (Unidades)</label>
                            <input type="number" class="form-control" id="editProdStock" name="stock" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editProdEstado" class="form-label fw-bold">Disponibilidad</label>
                            <select class="form-select" id="editProdEstado" name="disponible">
                                <option value="1">Disponible</option>
                                <option value="0">Agotado / Sin Stock</option>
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

<!-- MODAL 3: ELIMINAR / DESACTIVAR PRODUCTO -->
<div class="modal fade" id="modalEliminarProducto" tabindex="-1" aria-labelledby="modalEliminarProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEliminarProductoLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar Desactivación de Producto
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="productos.php" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="product_id" id="deleteProdId" value="">
                <div class="modal-body p-4 text-center bg-white">
                    <i class="bi bi-trash3-fill text-danger display-1 mb-3"></i>
                    <h4 class="fw-bold mb-2">¿Quitar <span id="deleteProdNombre">este platillo</span> del menú?</h4>
                    <p class="text-muted mb-0">El producto dejará de estar disponible para pedidos en la sección de delivery.</p>
                </div>
                <div class="modal-footer justify-content-center bg-light border-0 p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                        <i class="bi bi-trash-fill me-1"></i>Sí, Desactivar del Menú
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    
// Cargar datos reales de cada producto al abrir Editar o Desactivar
function abrirEditarProducto(prod) {
    document.getElementById('editProdId').value = prod.id || '';
    document.getElementById('editProdNombre').value = prod.nombre || '';
    document.getElementById('editProdPrecio').value = prod.precio || 0;
    document.getElementById('editProdStock').value = prod.stock || 0;
    document.getElementById('editProdEstado').value = prod.disponible ? '1' : '0';
    new bootstrap.Modal(document.getElementById('modalEditarProducto')).show();
}

function abrirEliminarProducto(id, nombre) {
    document.getElementById('deleteProdId').value = id;
    document.getElementById('deleteProdNombre').textContent = nombre;
    new bootstrap.Modal(document.getElementById('modalEliminarProducto')).show();
}
</script>


<?php include '../includes/admin-footer.php'; ?>


