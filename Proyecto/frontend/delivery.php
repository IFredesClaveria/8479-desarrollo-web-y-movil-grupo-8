<?php

$GATEWAY_URL = getenv('GATEWAY_URL') ?: 'http://localhost:8000';

$pageTitle = "Catálogo de Delivery - Menú Completo";

// Inclusión adaptable de cabecera y navegación
if (file_exists('includes/header.php')) {
    include 'includes/header.php';
} elseif (file_exists('header.php')) {
    include 'header.php';
}

if (file_exists('includes/navbar.php')) {
    include 'includes/navbar.php';
} elseif (file_exists('navbar.php')) {
    include 'navbar.php';
}

// Categorías en duro (Mantener hasta que se resuelva en backend)

$categorias = [
    'tacos' => [
        'nombre' => 'Tacos Tradicionales',
        'icono' => '🌮',
        'descripcion' => 'Preparados al instante en tortillas de maíz o trigo artesanales'
    ],
    'burritos' => [
        'nombre' => 'Burritos Gigantes',
        'icono' => '🌯',
        'descripcion' => 'En tortilla de trigo de 30cm repleta de sabor mexicano'
    ],
    'nachos' => [
        'nombre' => 'Nachos & Totopos',
        'icono' => '🧀',
        'descripcion' => 'Ideales para compartir, con abundantes quesos y guacamole'
    ],
    'bebidas' => [
        'nombre' => 'Bebidas & Aguas Frescas',
        'icono' => '🥤',
        'descripcion' => 'Aguas tradicionales elaboradas diariamente y refrescos helados'
    ],
    'promociones' => [
        'nombre' => 'Promociones & Combos Especiales',
        'icono' => '🔥',
        'descripcion' => 'Los mejores packs con descuentos exclusivos para pedidos web'
    ]
];

// Plantilla de extras/ingredientes por categoría (Mantener hasta que se resuelva en backend)
$recetasComplementarias = [
    'tacos' => [
        'ingredientes_base' => ['Tortillas de maíz nixtamalizado (3)', 'Cilantro fresco', 'Cebolla fina', 'Salsa especial'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Guacamole Casero', 'precio' => 1000],
            ['nombre' => 'Extra Queso Oaxaca Fundido', 'precio' => 800],
            ['nombre' => 'Salsa Habanero Extra Picosa', 'precio' => 500],
            ['nombre' => 'Doble Porción de Carne', 'precio' => 1800]
        ]
    ],
    'burritos' => [
        'ingredientes_base' => ['Tortilla de trigo 30cm', 'Frijoles refritos', 'Arroz mexicano', 'Guacamole artesanal', 'Mezcla de quesos'],
        'ingredientes_extra' => [
            ['nombre' => 'Salsa Chipotle Crema Extra', 'precio' => 600],
            ['nombre' => 'Tocino Crujiente Picado', 'precio' => 1000],
            ['nombre' => 'Extra Guacamole', 'precio' => 1000],
            ['nombre' => 'Doble Carne Asada', 'precio' => 2000]
        ]
    ],
    'nachos' => [
        'ingredientes_base' => ['Totopos de maíz artesanales', 'Salsa de queso cheddar tibia', 'Jalapeños encurtidos', 'Crema agria'],
        'ingredientes_extra' => [
            ['nombre' => 'Pote Extra de Guacamole (100g)', 'precio' => 1200],
            ['nombre' => 'Pote Extra de Queso Cheddar Caliente', 'precio' => 1000],
            ['nombre' => 'Porción Extra de Jalapeños', 'precio' => 500]
        ]
    ],
    'bebidas' => [
        'ingredientes_base' => ['Bebida helada de la casa (500ml)'],
        'ingredientes_extra' => [
            ['nombre' => 'Vaso con Hielo y Limón', 'precio' => 200],
            ['nombre' => 'Agrandar a 750ml', 'precio' => 800]
        ]
    ],
    'promociones' => [
        'ingredientes_base' => ['Combo completo con acompañamientos y bebidas'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Pote de Guacamole Grande', 'precio' => 1800],
            ['nombre' => 'Salsas Surtidas Especiales', 'precio' => 1500]
        ]
    ]
];

// Petición cURL al microservicio de inventario para obtener los datos en tiempo real de MongoDB

$ch = curl_init($GATEWAY_URL . '/api/v1/inventory/products');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 4);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$apiProducts = [];
if ($httpCode === 200 && $response) {
    $decoded = json_decode($response, true);
    if (isset($decoded['data']) && is_array($decoded['data'])) {
        $apiProducts = $decoded['data'];
    }
}

$productosMenu = [];

if (!empty($apiProducts)) {
    foreach ($apiProducts as $item) {
        $id = $item['id'] ?? $item['product_id'] ?? uniqid('prod-');
        $nombre = $item['nombre'] ?? 'Producto Mariachi';
        $catRaw = strtolower($item['categoria'] ?? 'tacos');
        $precio = (int)($item['precio'] ?? 0);
        $stock = (int)($item['stock'] ?? 0);
        $disponibleBool = isset($item['disponible']) ? (bool)$item['disponible'] : ($stock > 0);
        $descripcion = !empty($item['descripcion']) ? $item['descripcion'] : 'Delicioso platillo tradicional preparado al momento con ingredientes 100% frescos.';
        $imagen = !empty($item['imagen_url']) ? $item['imagen_url'] : 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80';

        $categoriaKey = 'tacos';
        foreach (array_keys($categorias) as $key) {
            if (strpos($catRaw, substr($key, 0, 4)) !== false) {
                $categoriaKey = $key;
                break;
            }
        }
        $categoriaNombre = $categorias[$categoriaKey]['nombre'];

        // Estado de disponibilidad basado en stock de MongoDB
        if (!$disponibleBool || $stock <= 0) {
            $disponibilidad = 'agotado';
            $stockTexto = 'Agotado por hoy';
            $badgeClass = 'bg-danger';
        } elseif ($stock <= 5) {
            $disponibilidad = 'pocas_unidades';
            $stockTexto = "¡Últimas {$stock} unidades!";
            $badgeClass = 'bg-warning text-dark';
        } else {
            $disponibilidad = 'disponible';
            $stockTexto = "En Stock ({$stock} un.)";
            $badgeClass = 'bg-success';
        }

        $receta = $recetasComplementarias[$categoriaKey] ?? $recetasComplementarias['tacos'];

        $productosMenu[] = [
            'id' => $id,
            'nombre' => $nombre,
            'stock' => $stock,
            'categoria' => $categoriaKey,
            'categoria_nombre' => $categoriaNombre,
            'precio' => $precio,
            'descripcion' => $descripcion,
            'disponibilidad' => $disponibilidad,
            'stock_texto' => $stockTexto,
            'badge_class' => $badgeClass,
            'imagen' => $imagen,
            'destacado' => ($stock > 20),
            'ingredientes_base' => $receta['ingredientes_base'],
            'ingredientes_extra' => $receta['ingredientes_extra']
        ];
    }
}

// Función Auxiliar PHP para Renderizar Tarjetas de Producto

function renderCardProducto($producto) {
    $id = htmlspecialchars($producto['id']);
    $nombre = htmlspecialchars($producto['nombre']);
    $precio = number_format($producto['precio'], 0, ',', '.');
    $descripcion = htmlspecialchars($producto['descripcion']);
    $stockTexto = htmlspecialchars($producto['stock_texto']);
    $badgeClass = htmlspecialchars($producto['badge_class']);
    $imagen = htmlspecialchars($producto['imagen']);
    $disponible = ($producto['disponibilidad'] !== 'agotado');
    $rawPrecio = $producto['precio'];
    ?>
    <div class="col-12 col-md-6 col-lg-4 product-card-col" 
         data-product-id="<?php echo $id; ?>"
         data-initial-stock="<?php echo (int)($producto['stock'] ?? 0); ?>"
         data-product-name="<?php echo strtolower($nombre); ?>" 
         data-product-desc="<?php echo strtolower($descripcion); ?>"
         data-category="<?php echo $producto['categoria']; ?>">
        <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden position-relative">
            
            <div class="position-absolute top-0 end-0 m-3" style="z-index: 5;">
                <span class="badge <?php echo $badgeClass; ?> stock-badge shadow-sm px-3 py-2 rounded-pill">
                    <?php echo $stockTexto; ?>
                </span>
            </div>

            <div class="position-relative overflow-hidden bg-light" style="height: 210px;">
                <img src="<?php echo $imagen; ?>" 
                     class="card-img-top w-100 h-100" 
                     style="object-fit: cover;"
                     alt="<?php echo $nombre; ?>"
                     loading="lazy"
                     onerror="this.src='https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80'">
            </div>

            <div class="card-body d-flex flex-column p-4">
                <h3 class="card-title h5 fw-bold text-mariachi mb-2">
                    <?php echo $nombre; ?>
                </h3>
                <p class="card-text text-muted small flex-grow-1 mb-3">
                    <?php echo $descripcion; ?>
                </p>
                
                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto flex-wrap gap-2">
                    <div>
                        <span class="text-muted small d-block">Precio base:</span>
                        <span class="text-gold fw-bold fs-4">$<?php echo $precio; ?></span>
                    </div>

                    <div class="d-flex gap-1">
                        <button type="button" 
                                class="btn btn-outline-success btn-sm fw-bold rounded-pill px-3 py-2 shadow-sm"
                                onclick="abrirVistaRapida('<?php echo $id; ?>')">
                            <i class="bi bi-eye-fill me-1"></i> Ver
                        </button>

                        <?php if ($disponible): ?>
                            <button type="button" 
                                    class="btn btn-gold btn-sm btn-add-cart text-dark fw-bold rounded-pill px-3 py-2 shadow-sm"
                                    onclick="agregarAlCarrito('<?php echo $id; ?>', '<?php echo addslashes($nombre); ?>', <?php echo $rawPrecio; ?>, '<?php echo $imagen; ?>')">
                                <i class="bi bi-cart-plus me-1"></i> +Carrito
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-secondary btn-sm text-white fw-bold rounded-pill px-3 py-2" disabled>
                                Agotado
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>

<!-- Banner de Encabezado del Catálogo -->
<section class="bg-mariachi text-white py-4 shadow-sm border-bottom border-warning">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
                <h1 class="display-5 font-mariachi text-gold mb-1">
                    <i class="bi bi-journal-richtext me-2"></i>Catálogo de Delivery
                </h1>
                <p class="lead mb-0 text-light opacity-90">
                    Sabor 100% artesanal a la puerta de tu casa. Personaliza tus productos con ingredientes adicionales.
                </p>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <span class="badge bg-gold text-dark fs-6 px-3 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-clock-history me-1"></i> Tiempo estimado: 25-40 min
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Barra de Filtros por Categoría y Buscador -->
<section class="py-3 bg-white sticky-top shadow-sm border-bottom" style="top: 70px; z-index: 990;">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start" id="category-filters">
                    <button type="button" class="btn btn-mariachi btn-sm rounded-pill px-3 py-2 active filter-btn" data-category="todos">
                        <i class="bi bi-grid-fill me-1"></i> Todos
                    </button>
                    <?php foreach ($categorias as $catKey => $catInfo): ?>
                        <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 filter-btn" data-category="<?php echo $catKey; ?>">
                            <?php echo $catInfo['icono'] . ' ' . htmlspecialchars($catInfo['nombre']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="searchMenu" class="form-control border-start-0 ps-0" placeholder="Buscar por nombre o ingrediente..." aria-label="Buscar productos">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contenido Principal -->
<main class="py-5" style="background-color: var(--color-bg-light, #FDFCF7);">
    <div class="container">
        
        <?php if (empty($productosMenu)): ?>
            <div class="alert alert-warning text-center py-5 rounded-4 shadow-sm border-0 my-4" role="alert">
                <i class="bi bi-box-seam display-3 text-mariachi mb-3 d-block"></i>
                <h3 class="font-mariachi text-mariachi fw-bold">No hay productos registrados</h3>
                <p class="text-muted fs-5 mb-0">Actualmente no existen productos disponibles en la base de datos del menú.</p>
            </div>
        <?php else: ?>

        <!-- Búsqueda Sin Resultados -->
        <div id="no-results" class="text-center py-5 d-none">
            <i class="bi bi-search-heart display-1 text-muted mb-3 d-block"></i>
            <h3 class="font-mariachi text-mariachi">No encontramos productos con esa búsqueda</h3>
            <p class="text-muted">Intenta buscar otro término o selecciona una categoría arriba.</p>
            <button class="btn btn-gold btn-sm rounded-pill px-4 mt-2" onclick="resetSearch()">Ver Todo el Menú</button>
        </div>

        <!-- Recorrido de secciones por categoría -->
        <?php foreach ($categorias as $catKey => $catInfo): ?>
                <?php 
                $prodsCat = array_filter($productosMenu, function($p) use ($catKey) {
                    return $p['categoria'] === $catKey;
                });
                if (empty($prodsCat)) continue;
                ?>
                <div class="category-section mb-5" id="sec-<?php echo $catKey; ?>" data-category-sec="<?php echo $catKey; ?>">
                    <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-warning">
                        <span class="fs-1 me-3"><?php echo $catInfo['icono']; ?></span>
                        <div>
                            <h2 class="h3 font-mariachi text-mariachi mb-0"><?php echo htmlspecialchars($catInfo['nombre']); ?></h2>
                            <p class="text-muted mb-0 small"><?php echo htmlspecialchars($catInfo['descripcion']); ?></p>
                        </div>
                    </div>
                    
                    <div class="row g-4">
                        <?php foreach ($prodsCat as $producto): ?>
                            <?php renderCardProducto($producto); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</main>

<!-- VISTA RÁPIDA E INGREDIENTES -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-mariachi text-white py-3">
                <h5 class="modal-title font-mariachi fs-3 text-gold" id="quickViewModalLabel">
                    <i class="bi bi-journal-check me-2"></i>Vista Rápida & Personalización
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 align-items-center">
                    <!-- Columna Izquierda: Imagen y Estado -->
                    <div class="col-md-5 text-center">
                        <div class="position-relative overflow-hidden rounded-4 shadow-sm bg-light mb-3" style="height: 250px;">
                            <img id="qv-imagen" src="" class="w-100 h-100" style="object-fit: cover;" alt="Producto">
                        </div>
                        <span id="qv-badge" class="badge bg-success px-3 py-2 rounded-pill fs-6 shadow-sm">En Stock</span>
                    </div>
                    
                    <!-- Columna Derecha: Detalle e Ingredientes Adicionales -->
                    <div class="col-md-7">
                        <span id="qv-categoria" class="badge bg-light text-mariachi border fw-bold text-uppercase px-2 py-1 mb-2">Categoría</span>
                        <h3 id="qv-nombre" class="font-mariachi text-mariachi mb-2 display-6">Nombre Producto</h3>
                        <p id="qv-descripcion" class="text-muted small mb-3">Descripción detallada del producto...</p>
                        
                        <!-- Sección: Ingredientes Base -->
                        <div class="mb-3">
                            <h6 class="fw-bold text-dark mb-1 small text-uppercase tracking-wider">
                                <i class="bi bi-basket-fill text-mariachi me-1"></i> Ingredientes Incluidos:
                            </h6>
                            <div id="qv-ingredientes-base" class="d-flex flex-wrap gap-1">
                                <!-- Dinámico -->
                            </div>
                        </div>

                        <!-- Sección: Ingredientes Adicionales / Extras -->
                        <div class="mb-3">
                            <h6 class="fw-bold text-dark mb-2 small text-uppercase tracking-wider">
                                <i class="bi bi-plus-circle-fill text-warning me-1"></i> Agregar Extras / Adicionales:
                            </h6>
                            <div id="qv-ingredientes-extra" class="bg-light p-3 rounded-3 border" style="max-height: 160px; overflow-y: auto;">
                                <!-- Dinámico con checkboxes -->
                            </div>
                        </div>

                        <!-- Indicaciones especiales -->
                        <div class="mb-3">
                            <label for="qv-notas" class="form-label fw-bold text-dark small mb-1">
                                <i class="bi bi-pencil-square me-1"></i> Notas especiales para cocina:
                            </label>
                            <input type="text" id="qv-notas" class="form-control form-control-sm" placeholder="Ej: Sin cebolla, salsa verde aparte...">
                        </div>

                        <!-- Totalizador y Control de Cantidad -->
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-3 flex-wrap gap-2">
                            <div>
                                <span class="text-muted small d-block">Precio Final:</span>
                                <span id="qv-precio-total" class="text-gold fw-bold fs-2">$0</span>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <div class="input-group input-group-sm" style="width: 110px;">
                                    <button class="btn btn-outline-secondary fw-bold" type="button" onclick="cambiarCantidadQV(-1)">-</button>
                                    <input type="text" id="qv-cantidad" class="form-control text-center fw-bold bg-white" value="1" readonly>
                                    <button class="btn btn-outline-secondary fw-bold" type="button" onclick="cambiarCantidadQV(1)">+</button>
                                </div>
                                <button type="button" id="qv-btn-agregar" class="btn btn-gold text-dark fw-bold rounded-pill px-4 py-2 shadow-sm" onclick="agregarDesdeQV()">
                                    <i class="bi bi-cart-plus-fill me-1"></i> Añadir al Carrito
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notificación de "Agregar al Carrito" -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="toastCart" class="toast align-items-center text-white bg-mariachi border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fs-6 fw-bold">
                <i class="bi bi-check-circle-fill text-gold fs-5 me-2"></i>
                <span id="toast-message">¡Producto agregado al carrito!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Interacción Dinámica y Vista Rápida -->
<script>

const productosData = <?php echo json_encode($productosMenu); ?>;
let currentQVProduct = null;
let currentQVCantidad = 1;

// Descuenta del stock en pantalla las unidades agregadas al carrito
function syncStockWithCart() {
    const cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    const cartCounts = {};
    
    cart.forEach(item => {
        const baseId = item.base_id || item.id;
        const qty = parseInt(item.cantidad) || 1;
        cartCounts[baseId] = (cartCounts[baseId] || 0) + qty;
    });

    const cardCols = document.querySelectorAll('.product-card-col');
    cardCols.forEach(col => {
        const prodId = col.getAttribute('data-product-id');
        const initialStock = parseInt(col.getAttribute('data-initial-stock')) || 0;
        const inCart = cartCounts[prodId] || 0;
        const remainingStock = Math.max(0, initialStock - inCart);

        const badgeSpan = col.querySelector('.stock-badge');
        const addBtn = col.querySelector('.btn-add-cart');

        if (badgeSpan) {
            if (remainingStock <= 0) {
                badgeSpan.className = 'badge bg-danger stock-badge shadow-sm px-3 py-2 rounded-pill';
                badgeSpan.textContent = inCart > 0 ? 'Agotado (en tu carrito)' : 'Agotado por hoy';
            } else if (remainingStock <= 5) {
                badgeSpan.className = 'badge bg-warning text-dark stock-badge shadow-sm px-3 py-2 rounded-pill';
                badgeSpan.textContent = `¡Últimas ${remainingStock} un.!`;
            } else {
                badgeSpan.className = 'badge bg-success stock-badge shadow-sm px-3 py-2 rounded-pill';
                badgeSpan.textContent = `En Stock (${remainingStock} un.)`;
            }
        }

        if (addBtn) {
            if (remainingStock <= 0) {
                addBtn.disabled = true;
                addBtn.className = 'btn btn-secondary btn-sm btn-add-cart text-white fw-bold rounded-pill px-3 py-2';
                addBtn.innerHTML = 'Agotado';
            } else {
                addBtn.disabled = false;
                addBtn.className = 'btn btn-gold btn-sm btn-add-cart text-dark fw-bold rounded-pill px-3 py-2 shadow-sm';
                addBtn.innerHTML = '<i class="bi bi-cart-plus me-1"></i> +Carrito';
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    // 🔄 [CORRECCIÓN V9]: Sincroniza el stock visual con el carrito al cargar la página
    syncStockWithCart();

    // 1. Filtrado por Categorías
    const filterButtons = document.querySelectorAll('.filter-btn');
    const categorySections = document.querySelectorAll('.category-section');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => {
                b.classList.remove('btn-mariachi', 'active');
                b.classList.add('btn-outline-success');
            });

            btn.classList.remove('btn-outline-success');
            btn.classList.add('btn-mariachi', 'active');

            const cat = btn.getAttribute('data-category');

            categorySections.forEach(sec => {
                if (cat === 'todos' || sec.getAttribute('data-category-sec') === cat) {
                    sec.style.display = 'block';
                } else {
                    sec.style.display = 'none';
                }
            });

            document.getElementById('no-results').classList.add('d-none');
        });
    });

    // 2. Buscador
    const searchInput = document.getElementById('searchMenu');
    const productCards = document.querySelectorAll('.product-card-col');

    if (searchInput) {
        searchInput.addEventListener('keyup', (e) => {
            const query = e.target.value.toLowerCase().trim();
            let matches = 0;

            productCards.forEach(card => {
                const name = card.getAttribute('data-product-name') || '';
                const desc = card.getAttribute('data-product-desc') || '';

                if (name.includes(query) || desc.includes(query)) {
                    card.style.display = 'block';
                    matches++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Mostrar todas las secciones si hay búsqueda activa
            categorySections.forEach(sec => sec.style.display = 'block');

            const noResults = document.getElementById('no-results');
            if (matches === 0 && query !== '') {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        });
    }
});


// Función Vista Rápida e Ingredientes

function abrirVistaRapida(id) {
    const prod = productosData.find(p => p.id === id);
    if (!prod) return;

    currentQVProduct = prod;
    currentQVCantidad = 1;

    document.getElementById('qv-nombre').textContent = prod.nombre;
    document.getElementById('qv-categoria').textContent = prod.categoria_nombre || prod.categoria;
    document.getElementById('qv-descripcion').textContent = prod.descripcion;
    document.getElementById('qv-imagen').src = prod.imagen;
    document.getElementById('qv-cantidad').value = 1;
    document.getElementById('qv-notas').value = '';

    const badgeEl = document.getElementById('qv-badge');
    badgeEl.textContent = prod.stock_texto;
    badgeEl.className = `badge ${prod.badge_class} px-3 py-2 rounded-pill fs-6 shadow-sm`;

    const btnAgregar = document.getElementById('qv-btn-agregar');
    if (prod.disponibilidad === 'agotado') {
        btnAgregar.disabled = true;
        btnAgregar.innerHTML = '<i class="bi bi-x-circle me-1"></i> Agotado';
        btnAgregar.className = 'btn btn-secondary text-white fw-bold rounded-pill px-4 py-2';
    } else {
        btnAgregar.disabled = false;
        btnAgregar.innerHTML = '<i class="bi bi-cart-plus-fill me-1"></i> Añadir al Carrito';
        btnAgregar.className = 'btn btn-gold text-dark fw-bold rounded-pill px-4 py-2 shadow-sm';
    }

    // Renderizar Ingredientes Base
    const baseContainer = document.getElementById('qv-ingredientes-base');
    baseContainer.innerHTML = '';
    if (prod.ingredientes_base && prod.ingredientes_base.length > 0) {
        prod.ingredientes_base.forEach(ing => {
            const span = document.createElement('span');
            span.className = 'badge bg-light text-dark border me-1 mb-1 font-weight-normal';
            span.innerHTML = `<i class="bi bi-check2 text-success me-1"></i>${ing}`;
            baseContainer.appendChild(span);
        });
    } else {
        baseContainer.innerHTML = '<span class="text-muted small">Receta estándar de la casa</span>';
    }

    // Renderizar Ingredientes Extra / Adicionales
    const extraContainer = document.getElementById('qv-ingredientes-extra');
    extraContainer.innerHTML = '';
    if (prod.ingredientes_extra && prod.ingredientes_extra.length > 0) {
        prod.ingredientes_extra.forEach((ext, idx) => {
            const div = document.createElement('div');
            div.className = 'form-check d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom border-light';
            div.innerHTML = `
                <div>
                    <input class="form-check-input qv-extra-check" type="checkbox" data-nombre="${ext.nombre}" data-precio="${ext.precio}" id="extra_${idx}" onchange="recalcularTotalQV()">
                    <label class="form-check-label small text-dark fw-semibold" for="extra_${idx}">
                        ${ext.nombre}
                    </label>
                </div>
                <span class="badge bg-gold text-dark fw-bold">+${ext.precio.toLocaleString('es-CL')}</span>
            `;
            extraContainer.appendChild(div);
        });
    } else {
        extraContainer.innerHTML = '<p class="text-muted small mb-0">Sin extras disponibles para este producto.</p>';
    }

    recalcularTotalQV();

    const qvModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    qvModal.show();
}
// Recalcula el precio total 

function recalcularTotalQV() {
    if (!currentQVProduct) return;

    let unitPrice = currentQVProduct.precio;
    const extraChecks = document.querySelectorAll('.qv-extra-check:checked');

    extraChecks.forEach(chk => {
        const precioExtra = parseInt(chk.getAttribute('data-precio')) || 0;
        unitPrice += precioExtra;
    });

    const total = unitPrice * currentQVCantidad;
    document.getElementById('qv-precio-total').textContent = `$${total.toLocaleString('es-CL')}`;
}

// Incrementa o decrementa la cantidad en el modal
function cambiarCantidadQV(delta) {
    currentQVCantidad += delta;
    if (currentQVCantidad < 1) currentQVCantidad = 1;
    document.getElementById('qv-cantidad').value = currentQVCantidad;
    recalcularTotalQV();
}

// Agrega el producto configurado con extras al carrito en localStorage

function agregarDesdeQV() {
    if (!currentQVProduct) return;

    let cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];

    // Recopilar extras seleccionados
    const extraChecks = document.querySelectorAll('.qv-extra-check:checked');
    let extraNombres = [];
    let extraTotal = 0;

    extraChecks.forEach(chk => {
        extraNombres.push(chk.getAttribute('data-nombre'));
        extraTotal += parseInt(chk.getAttribute('data-precio')) || 0;
    });

    const unitPrice = currentQVProduct.precio + extraTotal;
    const notas = document.getElementById('qv-notas').value.trim();

    // Generar un ID compuesto o único para productos con extras o notas diferentes
    const extrasKey = extraNombres.sort().join('|') + (notas ? `|nota:${notas}` : '');
    const itemId = extrasKey ? `${currentQVProduct.id}_custom_${md5Hash(extrasKey)}` : currentQVProduct.id;

    // Nombre compuesto descriptivo
    let itemNombre = currentQVProduct.nombre;
    if (extraNombres.length > 0) {
        itemNombre += ` (+ ${extraNombres.join(', ')})`;
    }
    if (notas) {
        itemNombre += ` [Nota: ${notas}]`;
    }

    const existingIndex = cart.findIndex(item => item.id === itemId);
    if (existingIndex > -1) {
        cart[existingIndex].cantidad += currentQVCantidad;
    } else {
        cart.push({
            id: itemId,
            base_id: currentQVProduct.id,
            nombre: itemNombre,
            precio: unitPrice,
            imagen: currentQVProduct.imagen,
            cantidad: currentQVCantidad,
            extras: extraNombres,
            notas: notas
        });
    }

    localStorage.setItem('mariachi_cart', JSON.stringify(cart));

    syncStockWithCart();

    // Actualizar badge
    if (typeof updateCartBadge === 'function') {
        updateCartBadge();
    } else {
        const totalItems = cart.reduce((sum, item) => sum + item.cantidad, 0);
        const badge = document.getElementById('cart-badge');
        if (badge) badge.textContent = totalItems;
    }

    // Cerrar Modal
    const qvModalEl = document.getElementById('quickViewModal');
    const modalInstance = bootstrap.Modal.getInstance(qvModalEl);
    if (modalInstance) modalInstance.hide();

    // Mostrar Notificación 
    const toastMsg = document.getElementById('toast-message');
    if (toastMsg) {
        toastMsg.innerHTML = `<strong>${currentQVProduct.nombre}</strong> (x${currentQVCantidad}) agregado al carrito ($${(unitPrice * currentQVCantidad).toLocaleString('es-CL')}).`;
    }

    const toastEl = document.getElementById('toastCart');
    if (toastEl && window.bootstrap) {
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    }
}

function md5Hash(str) {
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
        hash = (hash << 5) - hash + str.charCodeAt(i);
        hash |= 0;
    }
    return Math.abs(hash).toString(36);
}

// Agregar rápido
function agregarAlCarrito(id, nombre, precio, imagen) {
    let cart = JSON.parse(localStorage.getItem('mariachi_cart')) || [];
    
    const existingIndex = cart.findIndex(item => item.id === id);
    if (existingIndex > -1) {
        cart[existingIndex].cantidad += 1;
    } else {
        cart.push({
            id: id,
            nombre: nombre,
            precio: precio,
            imagen: imagen,
            cantidad: 1
        });
    }

    localStorage.setItem('mariachi_cart', JSON.stringify(cart));

    syncStockWithCart();

    if (typeof updateCartBadge === 'function') {
        updateCartBadge();
    } else {
        const totalItems = cart.reduce((sum, item) => sum + item.cantidad, 0);
        const badge = document.getElementById('cart-badge');
        if (badge) badge.textContent = totalItems;
    }

    const toastMsg = document.getElementById('toast-message');
    if (toastMsg) {
        toastMsg.innerHTML = `<strong>${nombre}</strong> agregado al carrito ($${precio.toLocaleString('es-CL')}).`;
    }

    const toastEl = document.getElementById('toastCart');
    if (toastEl && window.bootstrap) {
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    }
}

function resetSearch() {
    const searchInput = document.getElementById('searchMenu');
    if (searchInput) {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('keyup'));
    }
}
</script>

<?php
if (file_exists('includes/footer.php')) {
    include 'includes/footer.php';
} elseif (file_exists('footer.php')) {
    include 'footer.php';
}
?>
