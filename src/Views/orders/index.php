<h2 class="section-title">Listado de Pedidos</h2>

<a href="?controller=order&action=create" class="btn btn-primary">
    + Crear nuevo pedido
</a>

<br><br>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Total Ítems</th>
            <th>Impuesto</th>
            <th>Total</th>
            <th>Status</th>
            <th>Fecha</th>
            <th style="text-align:center;">Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>

                <td><?= $o['user_name'] ?></td>

                <td>L. <?= number_format($o['items_total'], 2) ?></td>
                <td>L. <?= number_format($o['tax_total'], 2) ?></td>
                <td><b>L. <?= number_format($o['total'], 2) ?></b></td>

                <td>
                    <?php if ($o['status'] == "pagado"): ?>
                        <span class="status paid">✔ Pagado</span>
                    <?php elseif ($o['status'] == "pendiente"): ?>
                        <span class="status pending">● Pendiente</span>
                    <?php else: ?>
                        <span class="status canceled">✖ Cancelado</span>
                    <?php endif; ?>
                </td>

                <td><?= $o['created_at'] ?></td>

                <td style="text-align:center;">

                    <a href="?controller=order&action=show&id=<?= $o['id'] ?>" 
                       class="btn btn-view">
                       👁 Ver
                    </a>

                    <a href="?controller=order&action=edit&id=<?= $o['id'] ?>" 
                       class="btn btn-edit">Editar</a>

                    <a href="?controller=order&action=delete&id=<?= $o['id'] ?>" 
                       class="btn btn-delete"
                       onclick="return confirm('¿Seguro que deseas eliminar este pedido?');">
                       Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>


<style>
.section-title {
    font-size: 32px;
    font-weight: 600;
    margin-bottom: 25px;
}

.btn-primary {
    background-color: #007bff;
    padding: 10px 18px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    font-weight: bold;
}
.btn-primary:hover { background-color: #0056b3; }

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.table th {
    background: #f5f5f5;
    padding: 12px;
    font-weight: bold;
    text-align: left;
}

.table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.status {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
}

.status.paid {
    background: #d4edda;
    color: #155724;
}

.status.pending {
    background: #fff3cd;
    color: #856404;
}

.status.canceled {
    background: #f8d7da;
    color: #721c24;
}

.btn {
    padding: 6px 12px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    font-size: 14px;
}

.btn-view {
    background: #6c757d;
}
.btn-view:hover {
    background: #545b62;
}

.btn-edit {
    background: #17a2b8;
}
.btn-edit:hover {
    background: #0f6674;
}

.btn-delete {
    background: #dc3545;
}
.btn-delete:hover {
    background: #a71d2a;
}
</style>
