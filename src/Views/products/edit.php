<h2>Editar Producto</h2>

<form method="POST" action="?controller=product&action=update">
    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

    <label>Categoría:</label><br>
    <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?php echo $c['id']; ?>"
                <?php echo ($product['category_id'] == $c['id']) ? 'selected' : ''; ?>>
                <?php echo $c['name']; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Nombre:</label><br>
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br><br>

    <label>SKU:</label><br>
    <input type="text" name="sku" value="<?php echo $product['sku']; ?>"><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required><br><br>

    <label>Impuesto (0.15 = 15%):</label><br>
    <input type="number" step="0.01" name="tax_rate" value="<?php echo $product['tax_rate']; ?>" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="?controller=product&action=index">← Volver al listado</a>
