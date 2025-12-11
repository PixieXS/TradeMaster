<?php
require_once __DIR__ . "/../Config/Database.php";

class SystemLogDAO {

    public function getAll() {
        $db = Database::connect();
        $sql = "SELECT l.*, u.name AS user_name
                FROM system_logs l
                LEFT JOIN users u ON l.user_id = u.id
                ORDER BY l.id DESC";
        $stm = $db->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}
