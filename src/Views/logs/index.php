<h2>Registros del Sistema</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Acción</th>
        <th>Descripción</th>
        <th>Fecha</th>
    </tr>

    <?php foreach ($logs as $l): ?>
        <tr>
            <td><?php echo $l['id']; ?></td>
            <td><?php echo $l['user_name']; ?></td>
            <td><?php echo $l['action']; ?></td>
            <td><?php echo $l['description']; ?></td>
            <td><?php echo $l['created_at']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
