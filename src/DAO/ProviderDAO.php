<?php
require_once __DIR__ . "/../Config/Database.php";

class ProviderDAO {

    public function getAll() {
        $db = Database::connect();
        $sql = "SELECT * FROM providers ORDER BY id DESC";
        $stm = $db->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($name, $phone, $email) {
        $db = Database::connect();

        $sql = "INSERT INTO providers (name, phone, email)
                VALUES (:name, :phone, :email)";

        $stm = $db->prepare($sql);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":phone", $phone);
        $stm->bindParam(":email", $email);

        return $stm->execute();
    }

    public function getById($id) {
        $db = Database::connect();

        $sql = "SELECT * FROM providers WHERE id = :id";

        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);
        $stm->execute();

        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $phone, $email) {
        $db = Database::connect();

        $sql = "UPDATE providers
                SET name = :name,
                    phone = :phone,
                    email = :email
                WHERE id = :id";

        $stm = $db->prepare($sql);

        $stm->bindParam(":id", $id);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":phone", $phone);
        $stm->bindParam(":email", $email);

        return $stm->execute();
    }

    public function deleteById($id) {
        $db = Database::connect();

        $sql = "DELETE FROM providers WHERE id = :id";
        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);

        return $stm->execute();
    }
}
