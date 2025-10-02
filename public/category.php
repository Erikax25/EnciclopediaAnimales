
<?php
$titulo_pagina = "Categoría - Enciclopedia de Animales";
include '../includes/header.php';
include '../data/datos.php';
// Recuperar y validar el ID de la categoría desde la URL
$id_categoria = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id_categoria === false || $id_categoria === null) {
    echo "<p>ID de categoría no válido.</p>";
    include '../includes/footer.php';
    exit;
}
$id_categoria = $_GET['id'];
// Buscar la categoría en el array
$categoria = null;
foreach ($categorias as $cat) {
    if ($cat['id'] == $id_categoria) {
        $categoria = $cat;
        break;
    }
}
if (!$categoria) {
    echo "<p>Categoría no encontrada.</p>";
    include '../includes/footer.php';
    exit;
}
// Mostrar la información de la categoría
?>
<main class="container">
    <h2><?php echo $categoria['nombre']; ?></h2>
    <p><?php echo $categoria['descripcion']; ?></p>
    <h3>Animales en esta categoría:</h3>
    <ul>
        <?php
        $animales_en_categoria = array_filter($animales, function($animal) use ($id_categoria) {
            return $animal['categoria_id'] == $id_categoria;
        });
        foreach ($animales_en_categoria as $animal) {
                $nombre = htmlspecialchars($animal['nombre'] ?? 'Sin nombre');
                if (isset($animal['id'])) {
                    $idAnimal = (int)$animal['id'];
                    echo "<li><a href=\"animal.php?id={$idAnimal}\">{$nombre}</a></li>";
                } else {
                    echo "<li>{$nombre} (sin ID)</li>";
                }
            }
        ?>
    </ul>
</main>

<?php include '../includes/footer.php'; ?>

