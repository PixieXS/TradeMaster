<h2 style="font-size: 32px; font-weight:700; margin-bottom: 25px;">
    Listado de Proveedores
</h2>

<div style="margin-bottom: 20px;">
    <a href="?controller=provider&action=create"
       style="
            background:#007bff;
            padding:10px 18px;
            color:white;
            border-radius:6px;
            text-decoration:none;
            font-weight:600;
       ">
        + Nuevo proveedor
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
            <th style="padding:15px; text-align:left;">Teléfono</th>
            <th style="padding:15px; text-align:left;">Email</th>
            <th style="padding:15px; text-align:center;">Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($providers as $p): ?>
        <tr style="border-top:1px solid #eee; transition:0.2s;"
            onmouseover="this.style.background='#f9fbff'"
            onmouseout="this.style.background='white'">

            <td style="padding:14px;"><?= $p['id'] ?></td>
            <td style="padding:14px; font-weight:600;"><?= $p['name'] ?></td>
            <td style="padding:14px;"><?= $p['phone'] ?></td>
            <td style="padding:14px;"><?= $p['email'] ?></td>

            <td style="padding:14px; text-align:center;">

                <a href="?controller=provider&action=edit&id=<?= $p['id'] ?>"
                   style="color:#007bff; font-weight:600; margin-right:12px;">
                    ✏ Editar
                </a>

                <a href="?controller=provider&action=delete&id=<?= $p['id'] ?>"
                   style="color:#d9534f; font-weight:600;"
                   onclick="return confirm('¿Seguro que deseas eliminar este proveedor?')">
                    🗑 Eliminar
                </a>

            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>
