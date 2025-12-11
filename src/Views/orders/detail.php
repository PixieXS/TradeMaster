<h2 style="font-size: 30px; margin-bottom:20px;">
    Detalle del Pedido #<?= $order['id'] ?>
</h2>

<div style="background:white; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); margin-bottom:25px;">

    <p><strong>Cliente:</strong> <?= $order['user_name'] ?></p>
    <p><strong>Fecha:</strong> <?= $order['created_at'] ?></p>
    <p><strong>Estado:</strong> <span style="text-transform:capitalize;"><?= $order['status'] ?></span></p>
    <p><strong>Total:</strong> L. <?= number_format($order['total'], 2) ?></p>

</div>

<div style="margin-top:25px;">
    <a href="?controller=order&action=index" 
       style="background:#007bff; color:white; padding:10px 20px; border-radius:6px; text-decoration:none;">
        ← Volver al listado
    </a>
</div>

