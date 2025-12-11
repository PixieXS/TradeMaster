<?php
require_once __DIR__ . "/../Config/Database.php";

class ProductDAO {

    public function getAll() {
        $db = Database::connect();

        $sql = "SELECT products.*, categories.name AS category_name
                FROM products
                LEFT JOIN categories ON products.category_id = categories.id
                ORDER BY products.id DESC";

        $stm = $db->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($category_id, $name, $sku, $price, $tax_rate, $stock, $image_url = null) {

        $db = Database::connect();

        $sql = "INSERT INTO products 
                (category_id, name, sku, price, tax_rate, stock, image_url)
                VALUES 
                (:category_id, :name, :sku, :price, :tax_rate, :stock, :image_url)";

        $stm = $db->prepare($sql);
        $stm->bindParam(":category_id", $category_id);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":sku", $sku);
        $stm->bindParam(":price", $price);
        $stm->bindParam(":tax_rate", $tax_rate);
        $stm->bindParam(":stock", $stock);
        $stm->bindParam(":image_url", $image_url);

        return $stm->execute();
    }

    public function getById($id) {
        $db = Database::connect();

        $sql = "SELECT products.*, categories.name AS category_name
                FROM products
                LEFT JOIN categories ON products.category_id = categories.id
                WHERE products.id = :id";

        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);
        $stm->execute();

        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $category_id, $name, $sku, $price, $tax_rate, $stock, $image_url = null) {
        $db = Database::connect();

        $sql = "UPDATE products 
                SET category_id = :category_id, 
                    name = :name, 
                    sku = :sku,
                    price = :price, 
                    tax_rate = :tax_rate, 
                    stock = :stock,
                    image_url = :image_url
                WHERE id = :id";

        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);
        $stm->bindParam(":category_id", $category_id);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":sku", $sku);
        $stm->bindParam(":price", $price);
        $stm->bindParam(":tax_rate", $tax_rate);
        $stm->bindParam(":stock", $stock);
        $stm->bindParam(":image_url", $image_url);

        return $stm->execute();
    }

    public function deleteById($id) {
        $db = Database::connect();

        $sql = "DELETE FROM products WHERE id = :id";
        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);

        return $stm->execute();
    }

    public function updateStock($product_id, $newStock) {
        $db = Database::connect();

        $sql = "UPDATE products SET stock = :stock WHERE id = :id";
        $stm = $db->prepare($sql);
        $stm->bindParam(":stock", $newStock);
        $stm->bindParam(":id", $product_id);

        return $stm->execute();
    }
}

