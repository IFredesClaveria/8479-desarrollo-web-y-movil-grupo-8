<?php
/**
 * header.php - Encabezado principal y recursos estáticos
 * Taquería "El Mariachi"
 */

// Detectar dinámicamente si la página se encuentra dentro del subdirectorio admin/
$basePath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " - El Mariachi" : "El Mariachi - Tacos, Burritos & Nachos"; ?></title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Fuentes de Google para estilo mexicano / Rancho -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rancho&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Estilos Personalizados de la Taquería (Ruta Dinámica) -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/styles.css">
</head>
<body>

