<h2>Nuevo Proveedor</h2>

<form method="POST" action="?controller=provider&action=store">

    <label>Nombre:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="phone"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="?controller=provider&action=index">← Volver al listado</a>
