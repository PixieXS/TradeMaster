<?php
$client = $_SESSION['customer_info'] ?? [];
$cart   = $_SESSION['cart'] ?? [];

if (!is_array($cart)) {
    $cart = [];
}

$total = 0;
foreach ($cart as $item) {
    $total += ($item['price'] * $item['qty']);
}
?>

<h2>Método de Pago</h2>

<div class="card">
    <div class="card-content">

        <h4>Cliente</h4>

        <p><b>Nombre:</b> <?= htmlspecialchars($client['name'] ?? '') ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($client['email'] ?? '') ?></p>
        <p><b>Teléfono:</b> <?= htmlspecialchars($client['phone'] ?? '') ?></p>
        <p><b>Dirección:</b> <?= htmlspecialchars($client['address'] ?? '') ?></p>

        <br><hr><br>

        <h4>Total a pagar</h4>
        <h3><b>L. <?= number_format($total, 2) ?></b></h3>

        <br><hr><br>

        <h4>Método de Pago</h4>

        <div class="row">
            <div class="col s12 m6">
                <a class="waves-effect waves-light btn-large blue modal-trigger"
                   href="#modalTarjeta"
                   style="width:100%; height:55px; font-size:18px;">
                    <i class="material-icons left">credit_card</i>
                    Pagar con Tarjeta
                </a>
            </div>

            <div class="col s12 m6">
                <a class="waves-effect waves-light btn-large yellow darken-3 modal-trigger"
                   href="#modalPayPal"
                   style="width:100%; height:55px; font-size:18px;">
                    <i class="material-icons left">account_balance_wallet</i>
                    Pagar con PayPal
                </a>
            </div>
        </div>

        <br><br>

        <a href="?controller=cart&action=index" class="btn grey">
            ← Volver al carrito
        </a>

    </div>
</div>

<div id="modalTarjeta" class="modal">
    <div class="modal-content">
        <h4>Pago con Tarjeta</h4>

        <div class="input-field">
            <input type="text" id="card_name">
            <label for="card_name">Nombre en la tarjeta</label>
        </div>

        <div class="input-field">
            <input type="text" id="card_number" maxlength="16">
            <label for="card_number">Número de tarjeta</label>
        </div>

        <div class="input-field">
            <input type="text" id="exp_date" maxlength="5" placeholder="MM/AA">
            <label for="exp_date">Fecha de Expiración</label>
        </div>

        <div class="input-field">
            <input type="password" id="cvv" maxlength="3">
            <label for="cvv">CVV</label>
        </div>

        <a href="?controller=checkout&action=finish"
           class="btn green"
           style="width:100%; margin-top:20px;">
            Confirmar Pago
        </a>
    </div>
</div>

<div id="modalPayPal" class="modal">
    <div class="modal-content">
        <h4>Pagar con PayPal</h4>

        <div class="input-field">
            <input type="email" id="paypal_email">
            <label for="paypal_email">Correo PayPal</label>
        </div>

        <div class="input-field">
            <input type="password" id="paypal_pass">
            <label for="paypal_pass">Contraseña</label>
        </div>

        <a href="?controller=checkout&action=finish"
           class="btn yellow darken-3"
           style="width:100%; margin-top:20px;">
            Continuar con PayPal
        </a>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    M.Modal.init(document.querySelectorAll('.modal'));
});
</script>