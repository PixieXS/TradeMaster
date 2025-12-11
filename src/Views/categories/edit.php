<h2>Editar Categoría</h2>

<form method="POST" action="?controller=category&action=update">
    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="name" value="<?php echo $category['name']; ?>" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="description"><?php echo $category['description']; ?></textarea><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="?controller=category&action=index">← Volver al listado</a>
