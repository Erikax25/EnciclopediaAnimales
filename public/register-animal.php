<?php
$titulo_pagina = "Registrar Nuevo Animal - Enciclopedia de Animales";
include '../includes/header.php';
include '../data/datos.php';
?>
    <main class="container">
        <h2>Registrar Nuevo Animal</h2>
        <form action="process-animal.php" method="POST" enctype="multipart/form-data">
            <label for="categoria">Categoría:</label>
            <select name="categoria_id" id="categoria" required>
                <option value="">Seleccione una categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria['id']; ?>"><?php echo $categoria['nombre']; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="id">ID del Animal:</label>
            <input type="number" name="id" id="id" required>

            <label for="nombre">Nombre del Animal:</label>
            <input type="text" name="nombre" id="nombre" required>

            <label for="habitat">Hábitat:</label>
            <input type="text" name="habitat" id="habitat" required>

            <label for="caracteristicas">Características (separadas por comas):</label>
            <textarea name="caracteristicas" id="caracteristicas" rows="4" required></textarea>

            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen" id="imagen" accept="image/*" required>

            <label for="pdf">Descripción en PDF:</label>
            <input type="file" name="pdf" id="pdf" accept="application/pdf" required>

            <button type="submit">Registrar Animal</button>
        </form>
    </main>
<?php include '../includes/footer.php'; ?>
</body>
</html>