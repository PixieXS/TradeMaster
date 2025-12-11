<?php
require_once __DIR__ . "/../../DAO/ProductDAO.php";

$productDAO = new ProductDAO();
$products = $productDAO->getAll();

if (!isset($_SESSION['id'])) {
    die("ERROR: No hay usuario logueado. id no existe en la sesión.");
}
?>

<h4>Crear Pedido</h4>

<div class="card">
    <div class="card-content">

        <div class="row">

            <div class="input-field col s6">
                <select id="productSelect">
                    <option value="" disabled selected>Seleccione un producto</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= $p['id'] ?>"
                                data-price="<?= $p['price'] ?>"
                                data-name="<?= $p['name'] ?>">
                            <?= $p['name'] ?> — L. <?= number_format($p['price'], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Producto</label>
            </div>

            <div class="input-field col s3">
                <input type="number" min="1" id="quantityInput" value="1">
                <label>Cantidad</label>
            </div>

            <div class="col s3" style="margin-top: 25px;">
                <a class="btn green" id="addItemBtn">
                    <i class="material-icons left">add</i> Agregar
                </a>
            </div>
        </div>

        <hr>

        <table class="striped">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="cartTable"></tbody>
        </table>

        <br>

        <div class="right-align">
            <h6>Total Ítems: <span id="itemsTotal">0</span></h6>
            <h6>Impuesto (15%): L. <span id="taxTotal">0.00</span></h6>
            <h5>Total Final: L. <span id="totalFinal">0.00</span></h5>
        </div>

        <br><hr><br>

        <form method="POST" action="?controller=order&action=store" id="orderForm" class="row">

            <input type="hidden" name="user_id" value="<?= $_SESSION['id'] ?>">

            <input type="hidden" name="items_total" id="items_total">
            <input type="hidden" name="tax_total" id="tax_total">
            <input type="hidden" name="total" id="total">

            <input type="hidden" name="items_json" id="items_json">

            <div class="input-field col s4">
                <select name="status" required>
                    <option value="pendiente" selected>Pendiente</option>
                    <option value="enviado">Enviado</option>
                    <option value="procesado">Procesado</option>
                    <option value="pagado">Pagado</option>
                    <option value="completado">Completado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
                <label>Estado del Pedido</label>
            </div>

            <div class="col s12" style="margin-top: 20px;">
                <button class="btn blue" type="submit">
                    <i class="material-icons left">save</i>
                    Guardar Pedido
                </button>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    M.FormSelect.init(document.querySelectorAll('select'));

    let cart = [];

    document.getElementById("addItemBtn").addEventListener("click", function() {

        let select = document.getElementById("productSelect");
        let id = select.value;

        if (!id) return alert("Seleccione un producto válido");

        let name = select.options[select.selectedIndex].dataset.name;
        let price = parseFloat(select.options[select.selectedIndex].dataset.price);
        let qty = parseInt(document.getElementById("quantityInput").value);

        if (qty < 1) return alert("Cantidad inválida");

        let subtotal = price * qty;

        cart.push({
            product_id: id,
            name: name,
            quantity: qty,
            price: price,
            subtotal: subtotal
        });

        renderCart();
        updateTotals();
    });

    function renderCart() {
        let table = document.getElementById("cartTable");
        table.innerHTML = "";

        cart.forEach((item, index) => {
            table.innerHTML += `
                <tr>
                    <td>${item.name}</td>
                    <td>${item.quantity}</td>
                    <td>L. ${item.price.toFixed(2)}</td>
                    <td>L. ${item.subtotal.toFixed(2)}</td>
                    <td>
                        <a class="btn red" onclick="removeItem(${index})">
                            <i class="material-icons">delete</i>
                        </a>
                    </td>
                </tr>
            `;
        });

        document.getElementById("items_json").value = JSON.stringify(cart);
    }

    window.removeItem = function(index) {
        cart.splice(index, 1);
        renderCart();
        updateTotals();
    }

    function updateTotals() {
        let itemsTotal = cart.reduce((sum, item) => sum + item.subtotal, 0);

        let tax = itemsTotal * 0.15;
        let total = itemsTotal + tax;

        document.getElementById("itemsTotal").innerText = itemsTotal.toFixed(2);
        document.getElementById("taxTotal").innerText = tax.toFixed(2);
        document.getElementById("totalFinal").innerText = total.toFixed(2);

        document.getElementById("items_total").value = itemsTotal.toFixed(2);
        document.getElementById("tax_total").value = tax.toFixed(2);
        document.getElementById("total").value = total.toFixed(2);
    }

});
</script>
