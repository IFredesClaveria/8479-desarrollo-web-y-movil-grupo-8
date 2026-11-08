<?php

// admin/productos.php - Mantenedor de Productos del Menú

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
                    <p class="text-muted mb-0">Gestión integral del catálogo, precios, stock y disponibilidad</p>
                </div>
                <div>
                    <!-- Botón Crear Nuevo Producto -->
                    <button class="btn btn-mariachi font-weight-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoProducto">
                        <i class="bi bi-plus-lg me-1"></i>+ Agregar Producto
                    </button>
                </div>
            </div>

            <!-- Tabla de Productos -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre & Descripción</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="rounded-3 bg-mariachi text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px; font-size: 1.5rem;">🌮</div>
                                </td>
                                <td>
                                    <strong>Tacos al Pastor</strong><br>
                                    <small class="text-muted">3 tacos en tortilla de maíz, carne de cerdo adobada con piña y cilantro.</small>
                                </td>
                                <td><span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill">Tacos</span></td>
                                <td class="fw-bold text-dark">$5.990</td>
                                <td><span class="fw-bold text-primary">45 un.</span></td>
                                <td><span class="badge bg-success">Disponible</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarProducto" title="Editar Producto">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarProducto" title="Eliminar Producto">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="rounded-3 bg-warning text-dark d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px; font-size: 1.5rem;">🌯</div>
                                </td>
                                <td>
                                    <strong>Burrito Supreme</strong><br>
                                    <small class="text-muted">Tortilla gigante de trigo con carne asada, frijoles refritos y queso gouda.</small>
                                </td>
                                <td><span class="badge bg-warning-subtle text-dark fw-bold px-3 py-2 rounded-pill">Burritos</span></td>
                                <td class="fw-bold text-dark">$6.990</td>
                                <td><span class="fw-bold text-primary">28 un.</span></td>
                                <td><span class="badge bg-success">Disponible</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarProducto" title="Editar Producto">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarProducto" title="Eliminar Producto">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="rounded-3 bg-danger text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px; font-size: 1.5rem;">🧀</div>
                                </td>
                                <td>
                                    <strong>Nachos Especiales</strong><br>
                                    <small class="text-muted">Totopos crujientes bañados en queso cheddar caliente, jalapeños y guacamole.</small>
                                </td>
                                <td><span class="badge bg-info-subtle text-info-emphasis fw-bold px-3 py-2 rounded-pill">Entradas</span></td>
                                <td class="fw-bold text-dark">$5.490</td>
                                <td><span class="fw-bold text-danger">0 un.</span></td>
                                <td><span class="badge bg-danger">Agotado</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#modalEditarProducto" title="Editar Producto">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalEliminarProducto" title="Eliminar Producto">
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
<!-- MODAL 1: AGREGAR NUEVO PRODUCTO           -->
<!-- ========================================== -->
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
                <form id="formNuevoProducto" action="admin-productos.php" method="POST">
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
                            <textarea class="form-control" id="prodDescripcion" name="descripcion" rows="3" placeholder="Ingredientes principales, tipo de tortilla, salsa acompañante..." required></textarea>
                        </div>

                        <div class="col-md-8">
                            <label for="prodImagen" class="form-label fw-bold">Ruta o Nombre de Imagen</label>
                            <input type="text" class="form-control" id="prodImagen" name="imagen_url" placeholder="assets/img/tacos_birria.jpg">
                        </div>

                        <div class="col-md-4">
                            <label for="prodEstado" class="form-label fw-bold">Estado Inicial *</label>
                            <select class="form-select" id="prodEstado" name="disponible" required>
                                <option value="1" selected>Disponible</option>
                                <option value="0">Agotado / Desactivado</option>
                            </select>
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

<!-- ========================================== -->
<!-- MODAL 2: EDITAR PRODUCTO Y STOCK          -->
<!-- ========================================== -->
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
                <form id="formEditarProducto" action="admin-productos.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" id="editProdId" value="PROD-001">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editProdNombre" class="form-label fw-bold">Nombre del Producto</label>
                            <input type="text" class="form-control" id="editProdNombre" name="nombre" value="Tacos al Pastor" required>
                        </div>

                        <div class="col-md-6">
                            <label for="editProdCategoria" class="form-label fw-bold">Categoría</label>
                            <select class="form-select fw-bold" id="editProdCategoria" name="categoria">
                                <option value="Tacos" selected>Tacos</option>
                                <option value="Burritos">Burritos</option>
                                <option value="Entradas">Entradas / Nachos</option>
                                <option value="Bebidas">Bebidas & Cocteles</option>
                                <option value="Promociones">Promociones Especiales</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="editProdPrecio" class="form-label fw-bold">Precio Unitario ($)</label>
                            <input type="number" class="form-control" id="editProdPrecio" name="precio" value="5990" required>
                        </div>

                        <div class="col-md-6">
                            <label for="editProdStock" class="form-label fw-bold">Stock Disponible (Unidades)</label>
                            <input type="number" class="form-control" id="editProdStock" name="stock" value="45" required>
                        </div>

                        <div class="col-12">
                            <label for="editProdDescripcion" class="form-label fw-bold">Descripción Corta / Ingredientes</label>
                            <textarea class="form-control" id="editProdDescripcion" name="descripcion" rows="3">3 tacos en tortilla de maíz, carne de cerdo adobada con piña y cilantro.</textarea>
                        </div>

                        <div class="col-md-8">
                            <label for="editProdImagen" class="form-label fw-bold">Ruta o Nombre de Imagen</label>
                            <input type="text" class="form-control" id="editProdImagen" name="imagen_url" value="assets/img/tacos_pastor.jpg">
                        </div>

                        <div class="col-md-4">
                            <label for="editProdEstado" class="form-label fw-bold">Disponibilidad</label>
                            <select class="form-select" id="editProdEstado" name="disponible">
                                <option value="1" selected>Disponible</option>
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

<!-- ========================================== -->
<!-- MODAL 3: ELIMINAR / DESACTIVAR PRODUCTO   -->
<!-- ========================================== -->
<div class="modal fade" id="modalEliminarProducto" tabindex="-1" aria-labelledby="modalEliminarProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white p-3">
                <h5 class="modal-title font-mariachi fs-4" id="modalEliminarProductoLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar Desactivación de Producto
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-white">
                <i class="bi bi-trash3-fill text-danger display-1 mb-3"></i>
                <h4 class="fw-bold mb-2">¿Quitar este platillo del menú?</h4>
                <p class="text-muted mb-0">El producto dejará de estar disponible para pedidos en la sección de delivery de los clientes. Esta acción se puede revertir cambiando su estado a disponible.</p>
            </div>
            <div class="modal-footer justify-content-center bg-light border-0 p-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-trash-fill me-1"></i>Sí, Desactivar del Menú
                </button>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin-footer.php'; ?>


