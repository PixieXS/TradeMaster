<?php
require_once __DIR__ . "/../Config/Database.php";

class OrderItemDAO {

    public function insert($order_id, $product_id, $quantity, $unit_price, $line_total) {

        $db = Database::connect();

        $sql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price, line_total)
                VALUES (:order_id, :product_id, :quantity, :unit_price, :line_total)";

        $stm = $db->prepare($sql);

        return $stm->execute([
            ":order_id"    => $order_id,
            ":product_id"  => $product_id,
            ":quantity"    => $quantity,
            ":unit_price"  => $unit_price,
            ":line_total"  => $line_total
        ]);
    }

    public function getByOrderId($order_id) {
        $db = Database::connect();

        $sql = "SELECT oi.*, p.name 
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :order_id";

        $stm = $db->prepare($sql);
        $stm->execute([":order_id" => $order_id]);

        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteByOrder($order_id) {
        $db = Database::connect();

        $sql = "DELETE FROM order_items WHERE order_id = :order_id";

        $stm = $db->prepare($sql);

        return $stm->execute([":order_id" => $order_id]);
    }
}
