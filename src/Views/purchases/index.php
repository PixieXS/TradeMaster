<h2 style="font-size: 32px; font-weight:700; margin-bottom: 25px;">
    Listado de Compras
</h2>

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
            <th style="padding:15px; text-align:left;">#</th>
            <th style="padding:15px; text-align:left;">Proveedor</th>
            <th style="padding:15px; text-align:left;">Total</th>
            <th style="padding:15px; text-align:left;">Impuesto</th>
            <th style="padding:15px; text-align:left;">Fecha</th>
            <th style="padding:15px; text-align:center;">Opciones</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($purchases as $p): ?>
        <tr style="border-top:1px solid #eee; transition:0.2s;"
            onmouseover="this.style.background='#f9fbff'"
            onmouseout="this.style.background='white'">

            <td style="padding:14px;"><?= $p['id'] ?></td>

            <td><?= $p['provider_name'] ?? $p['provider_id'] ?></td>

            <td style="padding:14px;">
                L. <?= number_format($p['total'], 2) ?>
            </td>

            <td style="padding:14px;">
                L. <?= number_format($p['tax_total'], 2) ?>
            </td>

            <td style="padding:14px;">
                <?= $p['created_at'] ?>
            </td>

            <td style="padding:14px; text-align:center;">

                <a href="?controller=purchase&action=show&id=<?= $p['id'] ?>"
                   style="color:#007bff; font-weight:600; margin-right:12px;">
                    👁 Ver
                </a>

                <a href="?controller=purchase&action=delete&id=<?= $p['id'] ?>"
                   style="color:#d9534f; font-weight:600;"
                   onclick="return confirm('¿Seguro que deseas eliminar esta compra?')">
                    🗑 Eliminar
                </a>

            </td>

        </tr>
        <?php endforeach; ?>

    </tbody>

</table>
