<h2>Editar Proveedor</h2>

<form method="POST" action="?controller=provider&action=update">
    <input type="hidden" name="id" value="<?php echo $provider['id']; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="name" value="<?php echo $provider['name']; ?>" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="phone" value="<?php echo $provider['phone']; ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $provider['email']; ?>"><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="?controller=provider&action=index">← Volver al listado</a>
