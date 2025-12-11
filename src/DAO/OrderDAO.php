<?php
require_once __DIR__ . "/../Config/Database.php";

class OrderDAO {

    public function getAll() {
        $db = Database::connect();

        $sql = "SELECT o.*, u.name AS user_name
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.id DESC";

        $stm = $db->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $db = Database::connect();

        $sql = "SELECT o.*, u.name AS user_name
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = :id
                LIMIT 1";

        $stm = $db->prepare($sql);
        $stm->execute([":id" => $id]);

        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function getItems($order_id) {
        $db = Database::connect();

        $sql = "SELECT oi.*, p.name 
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :order_id";

        $stm = $db->prepare($sql);
        $stm->execute([":order_id" => $order_id]);

        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($data) {

        $db = Database::connect();

        $sql = "INSERT INTO orders (user_id, items_total, tax_total, total, status)
                VALUES (:user_id, :items_total, :tax_total, :total, :status)";

        $stm = $db->prepare($sql);

        $stm->execute([
            ":user_id"     => $data["user_id"],
            ":items_total" => $data["items_total"],
            ":tax_total"   => $data["tax_total"],
            ":total"       => $data["total"],
            ":status"      => $data["status"]
        ]);

        return $db->lastInsertId();
    }

    public function updateStatus($id, $status) {
        $db = Database::connect();

        $sql = "UPDATE orders SET status = :status WHERE id = :id";

        $stm = $db->prepare($sql);

        return $stm->execute([
            ":status" => $status,
            ":id"     => $id
        ]);
    }

    public function delete($id) {
        $db = Database::connect();

        $sql = "DELETE FROM orders WHERE id = :id";

        $stm = $db->prepare($sql);
        return $stm->execute([":id" => $id]);
    }
}
