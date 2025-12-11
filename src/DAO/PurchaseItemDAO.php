<?php
require_once __DIR__ . "/../Config/Database.php";

class PurchaseItemDAO {

    public function insert($purchase_id, $product_id, $quantity, $unit_cost, $tax_rate, $line_total) {
        $db = Database::connect();

        $sql = "INSERT INTO purchase_items 
                (purchase_id, product_id, quantity, unit_cost, tax_rate, line_total)
                VALUES (:purchase_id, :product_id, :quantity, :unit_cost, :tax_rate, :line_total)";

        $stm = $db->prepare($sql);

        return $stm->execute([
            ":purchase_id" => $purchase_id,
            ":product_id"  => $product_id,
            ":quantity"    => $quantity,
            ":unit_cost"   => $unit_cost,
            ":tax_rate"    => $tax_rate,
            ":line_total"  => $line_total
        ]);
    }

    public function getItemsByPurchaseId($purchase_id) {
        $db = Database::connect();

        $sql = "SELECT pi.*, p.name AS product_name
                FROM purchase_items pi
                LEFT JOIN products p ON pi.product_id = p.id
                WHERE pi.purchase_id = :purchase_id";

        $stm = $db->prepare($sql);
        $stm->execute([":purchase_id" => $purchase_id]);

        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPurchasedQuantity($product_id) {
        $db = Database::connect();

        $sql = "SELECT SUM(quantity) AS total
                FROM purchase_items
                WHERE product_id = :product_id";

        $stm = $db->prepare($sql);
        $stm->execute([":product_id" => $product_id]);

        $row = $stm->fetch(PDO::FETCH_ASSOC);

        return $row["total"] ?? 0;
    }
}
