<h2 style="font-size: 32px; font-weight:700; margin-bottom: 25px;">
    Listado de Clientes
</h2>

<div style="margin-bottom: 20px;">
    <a href="?controller=customer&action=create"
       style="
            background:#007bff;
            padding:10px 18px;
            color:white;
            border-radius:6px;
            text-decoration:none;
            font-weight:600;
       ">
        + Nuevo cliente
    </a>
</div>

<table style="
        width:100%;
        border-collapse:collapse;
        background:white;
        border-radius:10px;
        overflow:hidden;
        box-shadow:0 2px 8px rgba(0,0,0,0.1);
    ">

    <thead style="background:#f4f6f9;">
        <tr>
            <th style="padding:15px; text-align:left;">ID</th>
            <th style="padding:15px; text-align:left;">Nombre</th>
            <th style="padding:15px; text-align:left;">Email</th>
            <th style="padding:15px; text-align:left;">Teléfono</th>
            <th style="padding:15px; text-align:left;">Dirección</th>
            <th style="padding:15px; text-align:center;">Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($customers as $c): ?>
        <tr style="border-top:1px solid #eee; transition:0.2s;"
            onmouseover="this.style.background='#f9fbff'"
            onmouseout="this.style.background='white'">

            <td style="padding:14px;"><?= $c['id'] ?></td>

            <td style="padding:14px; font-weight:600;">
                <?= htmlspecialchars($c['name']) ?>
            </td>

            <td style="padding:14px;"><?= htmlspecialchars($c['email']) ?></td>
            <td style="padding:14px;"><?= htmlspecialchars($c['phone']) ?></td>
            <td style="padding:14px;"><?= htmlspecialchars($c['address']) ?></td>

            <td style="padding:14px; text-align:center;">
                <a href="?controller=customer&action=edit&id=<?= $c['id'] ?>"
                   style="color:#007bff; font-weight:600; margin-right:12px;">
                    ✏ Editar
                </a>

                <a href="?controller=customer&action=delete&id=<?= $c['id'] ?>"
                   style="color:#d9534f; font-weight:600;"
                   onclick="return confirm('¿Eliminar este cliente?')">
                    🗑 Eliminar
                </a>
            </td>

        </tr>
        <?php endforeach; ?>
    </tbody>

</table>
