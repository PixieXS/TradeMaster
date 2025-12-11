<h2>Nueva Categoría</h2>

<form method="POST" action="?controller=category&action=store">
    <label>Nombre:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="?controller=category&action=index">← Volver al listado</a>
