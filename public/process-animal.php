<?php
$titulo_pagina = "Procesar Animal - Enciclopedia de Animales";
include '../includes/header.php';
include '../data/datos.php';
// Recoger y validar datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nombre = trim($_POST['nombre'] ?? '');
    $habitat = trim($_POST['habitat'] ?? '');
    $caracteristicas = trim($_POST['caracteristicas'] ?? '');
    
    if ($categoria_id === false || $id === false || empty($nombre) || empty($habitat) || empty($caracteristicas)) {
        echo "<p>Por favor, complete todos los campos correctamente.</p>";
        include '../includes/footer.php';
        exit;
    }

    // Procesar archivos subidos
    $imagen_path = '';
    $pdf_path = '';

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $imagen_ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $imagen_path = "uploads/images/{$id}." . strtolower($imagen_ext);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../" . $imagen_path);
    } else {
        echo "<p>Error al subir la imagen.</p>";
        include '../includes/footer.php';
        exit;
    }

    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
        $pdf_ext = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
        $pdf_path = "uploads/pdfs/{$id}." . strtolower($pdf_ext);
        move_uploaded_file($_FILES['pdf']['tmp_name'], "../" . $pdf_path);
    } else {
        echo "<p>Error al subir el PDF.</p>";
        include '../includes/footer.php';
        exit;
    }

    // Mostrar datos recibidos
    echo "<main class=\"container\">";
    echo "<h2>{$nombre}</h2>";
    echo "<p><strong>Hábitat:</strong> {$habitat}</p>";
    echo "<img src=\"{$imagen_path}\" alt=\"{$nombre}\" style=\"max-width:300px;\">";
    echo "<h3>Características:</h3>";
    echo "<ul>";
    $caracteristicas_array = explode(',', $caracteristicas);
    foreach ($caracteristicas_array as $caracteristica) {
        echo "<li>" . htmlspecialchars(trim($caracteristica)) . "</li>";
    }
    echo "</ul>";
    echo "<p><a href=\"{$pdf_path}\" target=\"_blank\">Ver descripción en PDF</a></p>";
    echo "</main>";
    include '../includes/footer.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <header>
        <h1>Enciclopedia de Animales</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="register-animal.php">Registrar Nuevo Animal</a>
        </nav>
    </header>
    <main class="container">
        <h2>Procesar Animal - Enciclopedia de Animales</h2>
    </main>
</body>
</html>