<?php
require_once __DIR__ . "/../Config/Database.php";

class PurchaseDAO {

    public function getAll() {
    $db = Database::connect();
    $sql = "
        SELECT 
            p.id,
            p.provider_id,
            COALESCE(pr.name, p.provider_id) AS provider_name,
            p.total,
            p.tax_total,
            p.created_at
        FROM purchases p
        LEFT JOIN providers pr ON pr.id = p.provider_id
        ORDER BY p.id DESC
    ";
    $stm = $db->query($sql);
    return $stm->fetchAll(PDO::FETCH_ASSOC);
}

    public function getById($id) {
        $db = Database::connect();
        $sql = "
            SELECT 
                id,
                provider_id,
                total,
                tax_total,
                created_at
            FROM purchases
            WHERE id = :id
        ";
        $stm = $db->prepare($sql);
        $stm->execute([":id" => $id]);
        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($provider_id, $total, $tax_total) {
        $db = Database::connect();

        $provider_id = $provider_id ?? 0;

        $sql = "
            INSERT INTO purchases (provider_id, total, tax_total)
            VALUES (:provider_id, :total, :tax_total)
        ";
        $stm = $db->prepare($sql);
        $stm->execute([
            ":provider_id" => $provider_id,
            ":total"       => $total,
            ":tax_total"   => $tax_total
        ]);

        return $db->lastInsertId();
    }

    public function delete($id) {
        $db = Database::connect();

        $sql = "DELETE FROM purchase_items WHERE purchase_id = :id";
        $stm = $db->prepare($sql);
        $stm->execute([":id" => $id]);

        $sql2 = "DELETE FROM purchases WHERE id = :id";
        $stm2 = $db->prepare($sql2);
        return $stm2->execute([":id" => $id]);
    }
}