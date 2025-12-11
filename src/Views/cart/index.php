<h3 class="center-align">Carrito de Compras 🛒</h3>

<?php if (empty($cart)): ?>

    <div class="card-panel yellow lighten-4 center-align">
        <h5><b>Tu carrito está vacío</b></h5>
        <a href="?controller=product&action=index" class="btn blue">
            <i class="material-icons left">store</i> Ver Productos
        </a>
    </div>

<?php else: ?>

    <table class="striped centered">
        <thead class="blue white-text">
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $total = 0;
            foreach ($cart as $item): 
                $subtotal = $item['price'] * $item['qty'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td><?= $item['qty'] ?></td>
                <td>L. <?= number_format($item['price'], 2) ?></td>
                <td><b>L. <?= number_format($subtotal, 2) ?></b></td>

                <td>
                    <a href="?controller=cart&action=remove&id=<?= $item['id'] ?>" 
                       class="btn-small red tooltipped" 
                       data-position="top" 
                       data-tooltip="Eliminar producto">
                        <i class="material-icons">delete</i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>

    <div class="right-align">
        <h4>Total: <b>L. <?= number_format($total, 2) ?></b></h4>
    </div>

    <br><br>

    <div class="row">

        <div class="col s6">
            <a href="?controller=cart&action=clear" 
               class="btn red lighten-1">
                <i class="material-icons left">delete_sweep</i>
                Vaciar Carrito
            </a>
        </div>

        <div class="col s6">
        <a href="?controller=cart&action=processCheckout" class="btn green">
            Finalizar Compra
        </a>
        </div>

    </div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    M.Tooltip.init(document.querySelectorAll('.tooltipped'));
});
</script>