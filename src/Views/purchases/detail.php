<h4 style="margin-top:40px;">Productos</h4>

<table class="highlight centered responsive-table">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Costo</th>
            <th>Impuesto</th>
            <th>Total Línea</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($items as $i): ?>
        <tr>
            <td><?= $i['product_name'] ?></td>
            <td><?= $i['quantity'] ?></td>
            <td>L. <?= number_format($i['unit_cost'], 2) ?></td>
            <td><?= ($i['tax_rate'] * 100) ?>%</td>
            <td>L. <?= number_format($i['line_total'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>

<a href="?controller=purchase&action=index" 
   class="btn blue darken-3 waves-effect">
   ← Volver al listado
</a>
