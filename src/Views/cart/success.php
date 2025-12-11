<div class="card green lighten-5">
    <div class="card-content center-align">

        <i class="material-icons large green-text">check_circle</i>

        <h3>¡Compra realizada con éxito!</h3>

        <p>Gracias por tu compra, 
            <b><?= $order['cliente']['name'] ?? 'Cliente' ?></b>.
        </p>

        <br><hr><br>

        <h5>Resumen del Pedido</h5>

        <table class="striped centered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                $total = 0;
                foreach ($order['cart'] as $item):
                    $sub = $item['price'] * $item['qty'];
                    $total += $sub;
                ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>L. <?= number_format($item['price'],2) ?></td>
                    <td>L. <?= number_format($sub,2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h4>Total pagado: <b>L. <?= number_format($total,2) ?></b></h4>

        <br>

        <a href="?controller=product&action=index" class="btn-large green">
            Seguir comprando
        </a>
    </div>
</div>