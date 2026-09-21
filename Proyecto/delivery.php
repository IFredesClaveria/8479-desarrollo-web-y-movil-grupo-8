<?php
/**
 * delivery-v2.php - Catálogo de Delivery y Menú Completo con Vista Rápida e Ingredientes Adicionales
 * Taquería "El Mariachi"
 * 
 * Cumple con los requerimientos de Desarrollo Web y Móvil:
 * - Vista del menú organizado por categorías (Tacos, Burritos, Nachos, Bebidas, Promociones).
 * - Tarjetas de producto con imagen, precio, descripción, disponibilidad.
 * - Modal de Vista Rápida ("Ver / Personalizar") para inspeccionar ingredientes base, seleccionar adicionales/extras, añadir notas para cocina y calcular el precio en tiempo real.
 * - Integración completa con localStorage (mariachi_cart) y actualización dinámica.
 */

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

// Estructura de Datos Ampliada del Menú con Ingredientes Base y Adicionales
$productosMenu = [
    // --- TACOS ---
    [
        'id' => 'tac-01',
        'nombre' => 'Tacos al Pastor',
        'categoria' => 'tacos',
        'categoria_nombre' => 'Tacos',
        'precio' => 5990,
        'descripcion' => '3 tacos en tortilla de maíz nixtamalizado, carne de cerdo adobada con achiote, piña asada, cilantro y cebolla picada.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['Tortillas de maíz nixtamalizado (3)', 'Carne de cerdo al pastor', 'Piña asada dulce', 'Cilantro fresco', 'Cebolla fina'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Guacamole Casero', 'precio' => 1000],
            ['nombre' => 'Extra Queso Oaxaca Fundido', 'precio' => 800],
            ['nombre' => 'Salsa Habanero Extra Picosa', 'precio' => 500],
            ['nombre' => 'Porción Adicional de Piña Asada', 'precio' => 400],
            ['nombre' => 'Doble Porción de Carne al Pastor', 'precio' => 1800]
        ]
    ],
    [
        'id' => 'tac-02',
        'nombre' => 'Tacos de Carnitas Michoacán',
        'categoria' => 'tacos',
        'categoria_nombre' => 'Tacos',
        'precio' => 6290,
        'descripcion' => '3 tacos con suculenta carne de cerdo confitada a fuego lento, servida con guacamole fresco y salsa verde martajada.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1615870216519-2f9fa575fa5c?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Tortillas de maíz', 'Carnitas de cerdo especiadas', 'Guacamole casero', 'Salsa verde martajada', 'Cilantro y cebolla'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Guacamole', 'precio' => 1000],
            ['nombre' => 'Chicharrón Crujiente Espolvoreado', 'precio' => 700],
            ['nombre' => 'Extra Queso Gouda Gratinado', 'precio' => 800],
            ['nombre' => 'Salsa Roja Asada Extra', 'precio' => 500]
        ]
    ],
    [
        'id' => 'tac-03',
        'nombre' => 'Tacos de Birria de Res con Consomé',
        'categoria' => 'tacos',
        'categoria_nombre' => 'Tacos',
        'precio' => 6990,
        'descripcion' => '3 tacos dorados a la plancha rellenos de carne deshebrada de res en adobo especiado, queso fundido y vaso de consomé para remojar.',
        'disponibilidad' => 'pocas_unidades',
        'stock_texto' => '¡Últimas 5 unidades!',
        'badge_class' => 'bg-warning text-dark',
        'imagen' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['3 Tortillas doradas en grasa de birria', 'Carne deshebrada de res', 'Queso fundido estilo Quesabirria', 'Cilantro y cebolla', 'Vaso de Consomé de Res (150ml)'],
        'ingredientes_extra' => [
            ['nombre' => 'Vaso Extra de Consomé Concentrado', 'precio' => 1200],
            ['nombre' => 'Doble Queso Fundido', 'precio' => 900],
            ['nombre' => 'Salsa Macha con Chiles Secos', 'precio' => 600],
            ['nombre' => 'Extra Guacamole', 'precio' => 1000]
        ]
    ],
    [
        'id' => 'tac-04',
        'nombre' => 'Tacos Veganos de Champiñones y Palta',
        'categoria' => 'tacos',
        'categoria_nombre' => 'Tacos',
        'precio' => 5490,
        'descripcion' => '3 tacos de maíz con salteado de champiñones al ajillo, pimientos asados, frijoles negros y láminas de palta fresca.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock (100% Vegano)',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1504544750208-dc0358e63f7f?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Tortillas de maíz nixtamalizado', 'Champiñones salteados al ajillo', 'Pimientos tricolores asados', 'Frijoles negros enteritos', 'Palta laminada fresca'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Palta Fileteada', 'precio' => 900],
            ['nombre' => 'Pico de Gallo Frijolero', 'precio' => 500],
            ['nombre' => 'Salsa Verde de Tomatillo', 'precio' => 400],
            ['nombre' => 'Queso Vegano a Base de Almendras', 'precio' => 1100]
        ]
    ],

    // --- BURRITOS ---
    [
        'id' => 'bur-01',
        'nombre' => 'Burrito Supreme El Mariachi',
        'categoria' => 'burritos',
        'categoria_nombre' => 'Burritos',
        'precio' => 6990,
        'descripcion' => 'Tortilla gigante de trigo rellena de carne asada, frijoles refritos, arroz cilantro, guacamole casero y mezcla de quesos.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock (Recomendado)',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['Tortilla de trigo de 30cm', 'Lomo de res asado en cubos', 'Frijoles refritos cremosos', 'Arroz verde al cilantro', 'Guacamole artesanal', 'Mezcla de quesos cheddar y gouda'],
        'ingredientes_extra' => [
            ['nombre' => 'Salsa Chipotle Crema Extra', 'precio' => 600],
            ['nombre' => 'Tocino Crujiente Picado', 'precio' => 1000],
            ['nombre' => 'Extra Guacamole', 'precio' => 1000],
            ['nombre' => 'Salsa Jalapeño Toreado', 'precio' => 500],
            ['nombre' => 'Doble Carne Asada', 'precio' => 2000]
        ]
    ],
    [
        'id' => 'bur-02',
        'nombre' => 'Burrito Norteño de Pollo Chipotle',
        'categoria' => 'burritos',
        'categoria_nombre' => 'Burritos',
        'precio' => 6490,
        'descripcion' => 'Pechuga de pollo marinada a la parrilla, choclo dulce, crema agria, lechuga crujiente, pico de gallo y salsa chipotle.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1584031036380-3fb6f23e7275?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Tortilla de trigo grande', 'Pechuga de pollo marinado', 'Choclo dulce salteado', 'Crema agria estilo México', 'Pico de gallo', 'Salsa chipotle cremosa'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Pollo a la Parrilla', 'precio' => 1500],
            ['nombre' => 'Extra Queso Fundido', 'precio' => 800],
            ['nombre' => 'Guacamole Fresco', 'precio' => 1000],
            ['nombre' => 'Papas Fritas Adentro del Burrito', 'precio' => 900]
        ]
    ],
    [
        'id' => 'bur-03',
        'nombre' => 'Burrito Veggie California',
        'categoria' => 'burritos',
        'categoria_nombre' => 'Burritos',
        'precio' => 5990,
        'descripcion' => 'Frijoles negros, fajitas de vegetales asados, arroz rojo, abundante palta molida y aderezo artesanal de la casa.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1566740933430-b5e70b06d9d5?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Tortilla de trigo integral', 'Frijoles negros guisados', 'Fajitas de cebolla y pimentón', 'Arroz mexicano rojo', 'Palta molida fresca'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Palta Molida', 'precio' => 900],
            ['nombre' => 'Champiñones al Ajillo', 'precio' => 1100],
            ['nombre' => 'Salsa Verde Agria', 'precio' => 500]
        ]
    ],
    [
        'id' => 'bur-04',
        'nombre' => 'Burrito Macho Picoso (Habanero)',
        'categoria' => 'burritos',
        'categoria_nombre' => 'Burritos',
        'precio' => 7490,
        'descripcion' => 'Carne deshebrada con chiles jalapeños capeados, salsa habanero de la casa, frijoles y queso cheddar derretido.',
        'disponibilidad' => 'agotado',
        'stock_texto' => 'Agotado por hoy',
        'badge_class' => 'bg-danger',
        'imagen' => 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Tortilla de trigo artesanal', 'Carne deshebrada picosa', 'Chiles habaneros y jalapeños', 'Frijoles refritos', 'Queso cheddar'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Salsa Habanero Fuego', 'precio' => 600]
        ]
    ],

    // --- NACHOS ---
    [
        'id' => 'nac-01',
        'nombre' => 'Nachos Especiales El Mariachi',
        'categoria' => 'nachos',
        'categoria_nombre' => 'Nachos',
        'precio' => 5490,
        'descripcion' => 'Totopos de maíz artesanales bañados en salsa de queso cheddar tibia, carne molida sazonada, jalapeños y crema agria.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock (Ideal compartir)',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['Totopos de maíz fritos al momento', 'Salsa de queso cheddar tibia', 'Carne molida sazonada Tex-Mex', 'Rodajas de jalapeños encurtidos', 'Crema agria'],
        'ingredientes_extra' => [
            ['nombre' => 'Pote Extra de Guacamole (100g)', 'precio' => 1200],
            ['nombre' => 'Pote Extra de Queso Cheddar Caliente', 'precio' => 1000],
            ['nombre' => 'Porción Extra de Jalapeños', 'precio' => 500],
            ['nombre' => 'Pico de Gallo Fresco', 'precio' => 600]
        ]
    ],
    [
        'id' => 'nac-02',
        'nombre' => 'Nachos Gratinados con Queso Oaxaca',
        'categoria' => 'nachos',
        'categoria_nombre' => 'Nachos',
        'precio' => 5990,
        'descripcion' => 'Cama de totopos horneados con doble queso gouda y oaxaca fundido, frijoles refritos, pico de gallo y ciboulette.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1582169505937-b9992bd01ed9?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Totopos horneados', 'Queso Oaxaca derretido', 'Queso Gouda gratinado', 'Frijoles refritos', 'Pico de gallo y ciboulette'],
        'ingredientes_extra' => [
            ['nombre' => 'Doble Gratinado de Queso Oaxaca', 'precio' => 1200],
            ['nombre' => 'Carne Molida o Pollo Adicional', 'precio' => 1500],
            ['nombre' => 'Guacamole Casero', 'precio' => 1000]
        ]
    ],
    [
        'id' => 'nac-03',
        'nombre' => 'Nachos Tex-Mex Pollo & Bacon',
        'categoria' => 'nachos',
        'categoria_nombre' => 'Nachos',
        'precio' => 6290,
        'descripcion' => 'Totopos crujientes con trozos de pechuga de pollo a la parrilla, tocino especiado, salsa BBQ chipotle y guacamole.',
        'disponibilidad' => 'pocas_unidades',
        'stock_texto' => 'Pocas Unidades',
        'badge_class' => 'bg-warning text-dark',
        'imagen' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Totopos crujientes de Maíz', 'Pollo a la parrilla picado', 'Tocino de cerdo especiado', 'Salsa BBQ Chipotle', 'Guacamole fresco'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Tocino Crujiente', 'precio' => 1100],
            ['nombre' => 'Salsa Cheddar Extra', 'precio' => 900],
            ['nombre' => 'Jalapeños en Rodajas', 'precio' => 500]
        ]
    ],

    // --- BEBIDAS ---
    [
        'id' => 'beb-01',
        'nombre' => 'Agua Fresca de Horchata (500ml)',
        'categoria' => 'bebidas',
        'categoria_nombre' => 'Bebidas',
        'precio' => 2490,
        'descripcion' => 'Bebida artesanal tradicional mexicana elaborada con arroz, leche, canela, vainilla y toque de azúcar rubia.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock (Hecha hoy)',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['Extracto de Arroz nixtamalizado', 'Leche entera', 'Canela molida de Ceylán', 'Extracto de Vainilla', 'Hielo frappé'],
        'ingredientes_extra' => [
            ['nombre' => 'Topping Extra de Canela en Polvo', 'precio' => 200],
            ['nombre' => 'Cambio a Leche de Almendras (Sin Lactosa)', 'precio' => 500],
            ['nombre' => 'Agrandar a 750ml (Edición Gigante)', 'precio' => 800]
        ]
    ],
    [
        'id' => 'beb-02',
        'nombre' => 'Agua Fresca de Jamaica (500ml)',
        'categoria' => 'bebidas',
        'categoria_nombre' => 'Bebidas',
        'precio' => 2290,
        'descripcion' => 'Infusión helada de flor de jamaica 100% natural, refrescante, agridulce y rica en antioxidantes.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Infusión concentrada de flor de jamaica', 'Agua purificada', 'Toque de zumo de limón', 'Azúcar rubia'],
        'ingredientes_extra' => [
            ['nombre' => 'Escarchado con Tajín en el Borde', 'precio' => 300],
            ['nombre' => 'Agrandar a 750ml', 'precio' => 800]
        ]
    ],
    [
        'id' => 'beb-03',
        'nombre' => 'Margarita Clásica Lime (Sin Alcohol)',
        'categoria' => 'bebidas',
        'categoria_nombre' => 'Bebidas',
        'precio' => 3290,
        'descripcion' => 'Cóctel refrescante con zumo natural de lima agria, pomelo rosa, hielo frappé y escarchado de sal de mar con tajín.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Zumo de lima agria natural', 'Néctar de pomelo rosa', 'Hielo frappé', 'Escarchado de sal marina y Tajín'],
        'ingredientes_extra' => [
            ['nombre' => 'Doble Escarchado con Tajín & Chile', 'precio' => 300],
            ['nombre' => 'Jarabe de Maracuyá Adicional', 'precio' => 600]
        ]
    ],
    [
        'id' => 'beb-04',
        'nombre' => 'Refrescos / Bebidas en Lata (350ml)',
        'categoria' => 'bebidas',
        'categoria_nombre' => 'Bebidas',
        'precio' => 1800,
        'descripcion' => 'Elige tu sabor preferido bien helado: Coca-Cola, Coca-Cola Sin Azúcar, Fanta Naranja o Sprite.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'En Stock',
        'badge_class' => 'bg-success',
        'imagen' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['Lata de 350ml helada a elección'],
        'ingredientes_extra' => [
            ['nombre' => 'Vaso con Hielo y Rodaja de Limón', 'precio' => 200]
        ]
    ],

    // --- PROMOCIONES ---
    [
        'id' => 'pro-01',
        'nombre' => 'Combo Mariachi Cuate (Para 2)',
        'categoria' => 'promociones',
        'categoria_nombre' => 'Promociones',
        'precio' => 14990,
        'descripcion' => 'Incluye: 6 Tacos a elección + 1 Nachos Especiales + 2 Aguas Frescas artesanales de 500ml a elección.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'Promoción Activa (-15% Dcto)',
        'badge_class' => 'bg-gold text-dark fw-bold',
        'imagen' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['6 Tacos (Pastor o Carnitas)', '1 Nachos Especiales con Queso Cheddar', '2 Aguas Frescas de 500ml (Horchata o Jamaica)'],
        'ingredientes_extra' => [
            ['nombre' => 'Cambiar Tacos a Tacos de Birria', 'precio' => 1200],
            ['nombre' => 'Extra Pote de Guacamole Grande (200g)', 'precio' => 1800],
            ['nombre' => 'Salsa Habanero Extra', 'precio' => 500]
        ]
    ],
    [
        'id' => 'pro-02',
        'nombre' => 'Fiesta Mexicana Pack (Para 4)',
        'categoria' => 'promociones',
        'categoria_nombre' => 'Promociones',
        'precio' => 26990,
        'descripcion' => 'Incluye: 2 Burritos Supreme + 6 Tacos al Pastor + 1 Nachos Gratinados + 1 Litro de Agua de Horchata.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'Ahorro de $5.000',
        'badge_class' => 'bg-gold text-dark fw-bold',
        'imagen' => 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80',
        'destacado' => true,
        'ingredientes_base' => ['2 Burritos Supreme de Lomo Res', '6 Tacos al Pastor con Piña', '1 Nachos Gratinados Oaxaca', 'Botella 1 Litro Horchata'],
        'ingredientes_extra' => [
            ['nombre' => 'Pote Familiar Guacamole & Totopos Extra', 'precio' => 2500],
            ['nombre' => 'Salsas Surtidas (Verde, Roja, Chipotle, Habanero)', 'precio' => 1500]
        ]
    ],
    [
        'id' => 'pro-03',
        'nombre' => 'MiercoTacos 3x2 en Tacos al Pastor',
        'categoria' => 'promociones',
        'categoria_nombre' => 'Promociones',
        'precio' => 3990,
        'descripcion' => 'Lleva 3 porciones de Tacos al Pastor al precio de 2. Válido exclusivamente para pedidos en línea de delivery.',
        'disponibilidad' => 'disponible',
        'stock_texto' => 'Oferta Exclusiva Web',
        'badge_class' => 'bg-danger text-white fw-bold',
        'imagen' => 'https://images.unsplash.com/photo-1504544750208-dc0358e63f7f?auto=format&fit=crop&w=600&q=80',
        'destacado' => false,
        'ingredientes_base' => ['9 Tacos al Pastor (3 porciones)', 'Piña asada, cilantro y cebolla', 'Salsas verde y roja'],
        'ingredientes_extra' => [
            ['nombre' => 'Extra Guacamole', 'precio' => 1000],
            ['nombre' => 'Extra Queso Fundido', 'precio' => 800]
        ]
    ]
];

/**
 * Función Auxiliar PHP para Renderizar Tarjetas de Producto
 */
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
         data-product-name="<?php echo strtolower($nombre); ?>" 
         data-product-desc="<?php echo strtolower($descripcion); ?>"
         data-category="<?php echo $producto['categoria']; ?>">
        <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden position-relative">
            
            <!-- Badge de Disponibilidad -->
            <div class="position-absolute top-0 end-0 m-3" style="z-index: 5;">
                <span class="badge <?php echo $badgeClass; ?> shadow-sm px-3 py-2 rounded-pill">
                    <?php echo $stockTexto; ?>
                </span>
            </div>

            <!-- Imagen del Producto -->
            <div class="position-relative overflow-hidden bg-light" style="height: 210px;">
                <img src="<?php echo $imagen; ?>" 
                     class="card-img-top w-100 h-100" 
                     style="object-fit: cover;"
                     alt="<?php echo $nombre; ?>"
                     loading="lazy"
                     onerror="this.src='https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80'">
            </div>

            <!-- Cuerpo de la Tarjeta -->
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
                        <!-- Botón 1: Vista Rápida / Personalizar (Apertura Modal) -->
                        <button type="button" 
                                class="btn btn-outline-success btn-sm fw-bold rounded-pill px-3 py-2 shadow-sm"
                                onclick="abrirVistaRapida('<?php echo $id; ?>')">
                            <i class="bi bi-eye-fill me-1"></i> Ver
                        </button>

                        <?php if ($disponible): ?>
                            <!-- Botón 2: Agregar Directo al Carrito -->
                            <button type="button" 
                                    class="btn btn-gold btn-sm text-dark fw-bold rounded-pill px-3 py-2 shadow-sm"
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

<!-- Barra de Filtros por Categoría y Buscador en Tiempo Real -->
<section class="py-3 bg-white sticky-top shadow-sm border-bottom" style="top: 70px; z-index: 990;">
    <div class="container">
        <div class="row g-3 align-items-center">
            <!-- Categorías (Navegación por Píldoras) -->
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start" id="category-filters">
                    <button type="button" class="btn btn-mariachi btn-sm rounded-pill px-3 py-2 active filter-btn" data-category="todos">
                        <i class="bi bi-grid-fill me-1"></i> Todos
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 filter-btn" data-category="tacos">
                        🌮 Tacos
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 filter-btn" data-category="burritos">
                        🌯 Burritos
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 filter-btn" data-category="nachos">
                        🧀 Nachos
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 py-2 filter-btn" data-category="bebidas">
                        🥤 Bebidas
                    </button>
                    <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-2 filter-btn text-dark fw-bold" data-category="promociones">
                        🔥 Promociones
                    </button>
                </div>
            </div>

            <!-- Buscador en tiempo real (Keyup Event) -->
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

<!-- Contenido Principal: Tarjetas de Productos Organizadas por Categoría -->
<main class="py-5" style="background-color: var(--color-bg-light, #FDFCF7);">
    <div class="container">
        
        <!-- Mensaje de Búsqueda Sin Resultados -->
        <div id="no-results" class="text-center py-5 d-none">
            <i class="bi bi-search-heart display-1 text-muted mb-3 d-block"></i>
            <h3 class="font-mariachi text-mariachi">No encontramos productos con esa búsqueda</h3>
            <p class="text-muted">Intenta buscar otro término o selecciona una categoría arriba.</p>
            <button class="btn btn-gold btn-sm rounded-pill px-4 mt-2" onclick="resetSearch()">Ver Todo el Menú</button>
        </div>

        <!-- CATEGORÍA 1: TACOS -->
        <div class="category-section mb-5" id="sec-tacos" data-category-sec="tacos">
            <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-warning">
                <span class="fs-1 me-3">🌮</span>
                <div>
                    <h2 class="h3 font-mariachi text-mariachi mb-0">Tacos Tradicionales</h2>
                    <p class="text-muted mb-0 small">Preparados al instante en tortillas de maíz o trigo artesanales</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($productosMenu as $producto): ?>
                    <?php if ($producto['categoria'] === 'tacos'): ?>
                        <?php renderCardProducto($producto); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CATEGORÍA 2: BURRITOS -->
        <div class="category-section mb-5" id="sec-burritos" data-category-sec="burritos">
            <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-warning">
                <span class="fs-1 me-3">🌯</span>
                <div>
                    <h2 class="h3 font-mariachi text-mariachi mb-0">Burritos Gigantes</h2>
                    <p class="text-muted mb-0 small">En tortilla de trigo de 30cm repleta de sabor mexicano</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($productosMenu as $producto): ?>
                    <?php if ($producto['categoria'] === 'burritos'): ?>
                        <?php renderCardProducto($producto); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CATEGORÍA 3: NACHOS -->
        <div class="category-section mb-5" id="sec-nachos" data-category-sec="nachos">
            <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-warning">
                <span class="fs-1 me-3">🧀</span>
                <div>
                    <h2 class="h3 font-mariachi text-mariachi mb-0">Nachos & Totopos</h2>
                    <p class="text-muted mb-0 small">Ideales para compartir, con abundantes quesos y guacamole</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($productosMenu as $producto): ?>
                    <?php if ($producto['categoria'] === 'nachos'): ?>
                        <?php renderCardProducto($producto); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CATEGORÍA 4: BEBIDAS -->
        <div class="category-section mb-5" id="sec-bebidas" data-category-sec="bebidas">
            <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-warning">
                <span class="fs-1 me-3">🥤</span>
                <div>
                    <h2 class="h3 font-mariachi text-mariachi mb-0">Bebidas & Aguas Frescas</h2>
                    <p class="text-muted mb-0 small">Aguas tradicionales elaboradas diariamente y refrescos helados</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($productosMenu as $producto): ?>
                    <?php if ($producto['categoria'] === 'bebidas'): ?>
                        <?php renderCardProducto($producto); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CATEGORÍA 5: PROMOCIONES -->
        <div class="category-section mb-5" id="sec-promociones" data-category-sec="promociones">
            <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-warning">
                <span class="fs-1 me-3">🔥</span>
                <div>
                    <h2 class="h3 font-mariachi text-mariachi mb-0">Promociones & Combos Especiales</h2>
                    <p class="text-muted mb-0 small">Los mejores packs con descuentos exclusivos para pedidos web</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach ($productosMenu as $producto): ?>
                    <?php if ($producto['categoria'] === 'promociones'): ?>
                        <?php renderCardProducto($producto); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</main>

<!-- MODAL DE VISTA RÁPIDA E INGREDIENTES ADICIONALES -->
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

<!-- Componente Toast para Notificación de "Agregar al Carrito" -->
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

<!-- JavaScript para Interacción Dinámica y Vista Rápida -->
<script>
// Exponer array completo de productos a JavaScript
const productosData = <?php echo json_encode($productosMenu); ?>;
let currentQVProduct = null;
let currentQVCantidad = 1;

document.addEventListener('DOMContentLoaded', () => {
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

    // 2. Buscador en Tiempo Real (Keyup Event)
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

/**
 * Función para abrir Modal de Vista Rápida e Ingredientes Adicionales
 */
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

/**
 * Recalcula el precio total del modal sumando extras y multiplicando por la cantidad
 */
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

/**
 * Incrementa o decrementa la cantidad en el modal
 */
function cambiarCantidadQV(delta) {
    currentQVCantidad += delta;
    if (currentQVCantidad < 1) currentQVCantidad = 1;
    document.getElementById('qv-cantidad').value = currentQVCantidad;
    recalcularTotalQV();
}

/**
 * Agrega el producto configurado con extras al carrito en localStorage
 */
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

    // Mostrar Notificación Toast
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

/**
 * Función auxiliar para generar un hash simple de cadena
 */
function md5Hash(str) {
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
        hash = (hash << 5) - hash + str.charCodeAt(i);
        hash |= 0;
    }
    return Math.abs(hash).toString(36);
}

/**
 * Agregar rápido estándar sin extras
 */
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
