<h2>Nuevo Cliente</h2>

<form method="POST" action="?controller=customer&action=store">

    <label>Nombre:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="phone"><br><br>

    <label>Dirección:</label><br>
    <textarea name="address"></textarea><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="?controller=customer&action=index">← Volver al listado</a>
