<h2 style="font-size: 32px; font-weight:700; margin-bottom: 25px;">
    Listado de Categorías
</h2>

<div style="margin-bottom: 20px;">
    <a href="?controller=category&action=create"
       style="
            background:#007bff;
            padding:10px 18px;
            color:white;
            border-radius:6px;
            text-decoration:none;
            font-weight:600;
       ">
        + Crear nueva categoría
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
        <th style="padding:15px; text-align:left;">Código</th>
        <th style="padding:15px; text-align:left;">Producto</th>
        <th style="padding:15px; text-align:left;">Detalle</th>
        <th style="padding:15px; text-align:center;">Opciones</th>
    </tr>
</thead>


    <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr style="border-top:1px solid #eee; transition:0.2s;"
                onmouseover="this.style.background='#f9fbff'"
                onmouseout="this.style.background='white'">

                <td style="padding:14px;"><?= $cat['id'] ?></td>
                <td style="padding:14px; font-weight:600;"><?= $cat['name'] ?></td>
                <td style="padding:14px; color:#555;"><?= $cat['description'] ?></td>

                <td style="padding:14px; text-align:center;">

                    <a href="?controller=category&action=edit&id=<?= $cat['id'] ?>"
                       style="color:#007bff; font-weight:600; margin-right:10px;">
                        ✏ Editar
                    </a>

                    <a href="?controller=category&action=delete&id=<?= $cat['id'] ?>"
                       style="color:#d9534f; font-weight:600;"
                       onclick="return confirm('¿Seguro que deseas eliminar esta categoría?')">
                        🗑 Eliminar
                    </a>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>
