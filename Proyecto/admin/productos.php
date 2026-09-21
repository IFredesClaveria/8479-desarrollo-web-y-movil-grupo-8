<?php
/**
 * admin/productos.php - Mantenedor de Productos (CRUD del Menú)
 * Taquería "El Mariachi"
 */
$pageTitle = "Panel de Administración - Mantenedor de Productos";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Menú Lateral Reutilizable -->
        <?php include '../includes/admin-sidebar.php'; ?>

        <!-- Contenido Principal: Mantenedor de Productos -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-mariachi text-mariachi mb-1">Mantenedor de Productos (Menú)</h2>
                    <p class="text-muted mb-0">Gestión de catálogo, precios, descripciones y disponibilidad</p>
                </div>
                <button class="btn btn-gold fw-bold rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoProducto">
                    <i class="bi bi-plus-lg me-1"></i> Agregar Producto
                </button>
            </div>

            <!-- Tabla de Productos -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <img src="https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=100&q=80" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Tacos">
                                </td>
                                <td>
                                    <strong>Tacos al Pastor</strong><br>
                                    <small class="text-muted">3 tacos en tortilla de maíz, carne adobada, piña...</small>
                                </td>
                                <td><span class="badge bg-secondary">Tacos</span></td>
                                <td class="fw-bold text-success">$5.990</td>
                                <td><span class="badge bg-success">Disponible</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-pencil-fill"></i></button>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle ms-1"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=100&q=80" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Burritos">
                                </td>
                                <td>
                                    <strong>Burrito Supreme</strong><br>
                                    <small class="text-muted">Tortilla gigante con carne, frijoles refritos...</small>
                                </td>
                                <td><span class="badge bg-secondary">Burritos</span></td>
                                <td class="fw-bold text-success">$6.990</td>
                                <td><span class="badge bg-success">Disponible</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-pencil-fill"></i></button>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle ms-1"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?auto=format&fit=crop&w=100&q=80" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Nachos">
                                </td>
                                <td>
                                    <strong>Nachos Especiales</strong><br>
                                    <small class="text-muted">Totopos crujientes con queso cheddar derretido...</small>
                                </td>
                                <td><span class="badge bg-secondary">Entradas</span></td>
                                <td class="fw-bold text-success">$5.490</td>
                                <td><span class="badge bg-danger">Agotado</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-pencil-fill"></i></button>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle ms-1"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Agregar Nuevo Producto -->
<div class="modal fade" id="modalNuevoProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-mariachi text-white border-0">
                <h5 class="modal-title font-mariachi fs-3 text-gold mb-0"><i class="bi bi-plus-circle me-2"></i>Nuevo Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="productos.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Producto *</label>
                        <input type="text" class="form-control" placeholder="Ej: Tacos de Birria" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold">Categoría *</label>
                            <select class="form-select" required>
                                <option value="Tacos">Tacos</option>
                                <option value="Burritos">Burritos</option>
                                <option value="Entradas">Entradas / Nachos</option>
                                <option value="Bebidas">Bebidas & Cocteles</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Precio ($) *</label>
                            <input type="number" class="form-control" placeholder="6490" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción Corta</label>
                        <textarea class="form-control" rows="3" placeholder="Ingredientes y preparación..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">URL de la Imagen</label>
                        <input type="url" class="form-control" placeholder="https://ejemplo.com/imagen.jpg">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-mariachi btn-lg font-weight-bold rounded-pill">Guardar en Menú</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

