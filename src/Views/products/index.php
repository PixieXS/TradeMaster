<?php

$categorias = [];

foreach ($products as $p) {
    $categorias[$p['category_name']][] = $p;
}

require_once __DIR__ . "/../../DAO/PurchaseItemDAO.php";
$daoCompra = new PurchaseItemDAO();

function resolverImagen($url) {

    if (strpos($url, 'http') === 0) {
        return $url;
    }

    return "/TradeMaster/" . $url;
}
?>

<h4 class="center-align" style="margin-bottom: 40px;">Productos Disponibles</h4>

<?php foreach ($categorias as $categoria => $lista): ?>

    <h5 style="margin-top: 40px; margin-bottom: 20px; font-weight: 700;">
        <?= $categoria ?>
    </h5>

    <div class="row">

        <?php foreach ($lista as $p): ?>

            <?php 
            $comprados = $daoCompra->getPurchasedQuantity($p['id']);

            $img = resolverImagen($p['image_url'] ?? "public/img/no-image.png");
            ?>

            <div class="col s12 m6 l4">

                <div class="card" style="margin-bottom: 35px;">

                    <div class="card-image" 
                    style="height: 250px; overflow: hidden; display:flex; justify-content:center; align-items:center; background:white;">
                    <img src="<?= $img ?>"
                    style="width:100%; height:100%; object-fit:contain;">
                    </div>

                    <div class="card-content">
                        <h6 style="font-weight:600; margin-bottom:10px;">
                            <?= $p['name'] ?>
                        </h6>

                        <p><b>Precio:</b> L. <?= number_format($p['price'], 2) ?></p>
                        <p><b>Disponibles:</b> <?= $p['stock'] ?></p>

                        <?php if ($comprados > 0): ?>
                            <p style="margin-top:10px;">
                                <span class="blue-text" style="font-weight:bold;">
                                    ✔ Comprado: <?= $comprados ?> unidades
                                </span>
                            </p>
                        <?php else: ?>
                            <p style="margin-top:10px; color:#999;">
                                No registra compras todavía
                            </p>
                        <?php endif; ?>

                        <div class="input-field" style="margin-top:15px;">
                            <select id="qty_<?= $p['id'] ?>" class="browser-default"
                                    <?= $p['stock'] <= 0 ? "disabled" : "" ?>>
                                <?php for ($i = 1; $i <= $p['stock']; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="card-action" style="display:flex; justify-content:flex-end;">

                        <?php if ($p['stock'] > 0): ?>
                            <a class="btn-small green"
                               onclick="addToCart(<?= $p['id'] ?>, <?= $p['stock'] ?>)">
                                Comprar
                            </a>
                        <?php else: ?>
                            <span class="red-text" style="font-weight:bold;">AGOTADO</span>
                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php endforeach; ?>


<script>
function addToCart(id, stock) {

    const qty = document.getElementById('qty_' + id).value;

    if (qty > stock) {
        M.toast({html: 'Cantidad excede el stock disponible', classes: 'red'});
        return;
    }

    fetch(`index.php?controller=cart&action=add&id=${id}&qty=${qty}`) 
    .then(() => {
        M.toast({
            html: 'Producto agregado al carrito 🛒',
            classes: 'green'
        });
    })
    .catch(() => {
        M.toast({
            html: 'Error al agregar al carrito',
            classes: 'red'
        });
    });

}
</script>