<h2>Lista de Usuarios</h2>

<table class="striped highlight">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['name'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['role'] ?></td>

            <!-- ESTADO ENUM -->
            <td>
                <?php if ($u['status'] === "activo"): ?>
                    <span style="color: green; font-weight:bold;">Activo</span>
                <?php else: ?>
                    <span style="color: red; font-weight:bold;">Inactivo</span>
                <?php endif; ?>
            </td>

            <!-- BOTONES ENUM -->
            <td>
                <?php if ($u['status'] === "activo"): ?>
                    <a class="btn red"
                       href="?controller=user&action=toggleStatus&id=<?= $u['id'] ?>&status=0">
                        Desactivar
                    </a>
                <?php else: ?>
                    <a class="btn green"
                       href="?controller=user&action=toggleStatus&id=<?= $u['id'] ?>&status=1">
                        Activar
                    </a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
