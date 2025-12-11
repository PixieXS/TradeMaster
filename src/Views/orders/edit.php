<h4>Editar Pedido #<?= $order['id'] ?></h4>

<div class="card">
    <div class="card-content">

        <p><b>Cliente:</b> <?= $order['user_name'] ?? 'Usuario #' . $order['user_id'] ?></p>
        <p><b>Total:</b> L. <?= number_format($order['total'], 2) ?></p>
        <p><b>Fecha:</b> <?= $order['created_at'] ?></p>

        <br><hr>

        <form method="POST" action="?controller=order&action=update">

            <input type="hidden" name="id" value="<?= $order['id'] ?>">

            <div class="input-field">
                <select name="status">
                    <option value="pendiente" <?= $order['status']=='pendiente'?"selected":"" ?>>Pendiente</option>
                    <option value="pagado" <?= $order['status']=='pagado'?"selected":"" ?>>Pagado</option>
                    <option value="enviado" <?= $order['status']=='enviado'?"selected":"" ?>>Enviado</option>
                    <option value="cancelado" <?= $order['status']=='cancelado'?"selected":"" ?>>Cancelado</option>
                </select>
                <label>Estado del Pedido</label>
            </div>

            <button class="btn blue" type="submit">
                <i class="material-icons left">save</i> Guardar Cambios
            </button>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    M.FormSelect.init(document.querySelectorAll('select'));
});
</script>
