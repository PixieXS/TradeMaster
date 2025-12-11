<?php
require_once __DIR__ . "/../../DAO/ProviderDAO.php";

$providerDAO = new ProviderDAO();
$providers   = $providerDAO->getAll();
?>

<h4 class="center-align">Finalizar Compra</h4>

<div class="card-panel">

    <form method="POST" action="?controller=checkout&action=finish">

        <h5>Seleccione el proveedor</h5>

        <div class="input-field">
            <select name="provider_id" required>
                <option value="" disabled selected>-- Seleccione un proveedor --</option>

                <?php foreach ($providers as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['id'] ?> — <?= $p['name'] ?>
                    </option>
                <?php endforeach; ?>

                <option value="0">Sin proveedor (registrar como 0)</option>
            </select>
            <label>Proveedor</label>
        </div>

        <br>

        <button type="submit" class="btn green" style="width:100%;">
            <i class="material-icons left">check</i>
            Confirmar compra
        </button>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);
});
</script>