<?php
require_once __DIR__ . "/../Config/Database.php";

class CategoryDAO {


    public function getAll() {
        $db = Database::connect();
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $stm = $db->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($name, $description) {
        $db = Database::connect();

        $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
        $stm = $db->prepare($sql);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":description", $description);

        return $stm->execute();
    }

    public function getById($id) {
        $db = Database::connect();
        $sql = "SELECT * FROM categories WHERE id = :id";
        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);
        $stm->execute();
        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $description) {
        $db = Database::connect();

        $sql = "UPDATE categories SET name = :name, description = :description WHERE id = :id";
        $stm = $db->prepare($sql);

        $stm->bindParam(":id", $id);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":description", $description);

        return $stm->execute();
    }

    public function deleteById($id) {
        $db = Database::connect();
        $sql = "DELETE FROM categories WHERE id = :id";
        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);
        return $stm->execute();
    }
}
