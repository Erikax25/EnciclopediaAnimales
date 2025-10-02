
<?php
$titulo_pagina = "Inicio - Enciclopedia de Animales";
include '../includes/header.php';
include '../data/datos.php';

?>

<main class="container">
    <h2>Categorías</h2>
    <ul>
        <?php foreach ($categorias as $categoria): ?>
            <li>
                <a href="category.php?id=<?php echo $categoria['id']; ?>">
                    <?php echo $categoria['nombre']; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</main>

<?php include '../includes/footer.php'; ?>