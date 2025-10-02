<?php
$titulo_pagina = "Animal - Enciclopedia de Animales";    
include '../includes/header.php';
include '../data/datos.php';
// Recuperar y validar el ID del animal desde la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>ID de animal no válido.</p>";
    include '../includes/footer.php';
    exit;
}
$id_animal = $_GET['id'];
// Buscar el animal en el array
$animal = null; 
foreach ($animales as $ani) {
    if ($ani['id'] == $id_animal) {
        $animal = $ani;
        break;
    }
}
if (!$animal) {
    echo "<p>Animal no encontrado.</p>";
    include '../includes/footer.php';
    exit;
}
// Mostrar la información del animal
?>
<main class="container">
    <h2><?php echo $animal['nombre']; ?></h2>
    <p><strong>Hábitat:</strong> <?php echo $animal['habitat']; ?></p>
    <img src="<?php echo $animal['imagen']; ?>" alt="<?php echo $animal['nombre']; ?>" style="max-width:300px;">
    <h3>Características:</h3>
    <ul>
        <?php foreach ($animal['caracteristicas'] as $caracteristica): ?>
            <li><?php echo $caracteristica; ?></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="<?php echo $animal['pdf']; ?>" target="_blank">Ver descripción en PDF</a></p>
    <p><a href="update-animal.php?id=<?php echo $animal['id']; ?>">Actualizar información del animal</a></p>
</main>
<?php include '../includes/footer.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="estilos.css">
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
        <h2>Animal - Enciclopedia de Animales</h2>
    </main>
</body> 
</html>