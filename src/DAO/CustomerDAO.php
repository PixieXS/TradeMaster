<?php
require_once __DIR__ . "/../Config/Database.php";

class CustomerDAO {

    public function getAll() {
        $db = Database::connect();
        $sql = "SELECT * FROM customers ORDER BY id DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($name, $email, $phone, $address) {
        $db = Database::connect();

        $sql = "INSERT INTO customers (name, email, phone, address)
                VALUES (:name, :email, :phone, :address)";

        $stm = $db->prepare($sql);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":email", $email);
        $stm->bindParam(":phone", $phone);
        $stm->bindParam(":address", $address);

        if ($stm->execute()) {
            return $db->lastInsertId();
        }

        return false; 
    }

    public function getById($id) {
        $db = Database::connect();
        $sql = "SELECT * FROM customers WHERE id = :id";

        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);
        $stm->execute();

        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $email, $phone, $address) {
        $db = Database::connect();

        $sql = "UPDATE customers
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    address = :address
                WHERE id = :id";

        $stm = $db->prepare($sql);

        $stm->bindParam(":id", $id);
        $stm->bindParam(":name", $name);
        $stm->bindParam(":email", $email);
        $stm->bindParam(":phone", $phone);
        $stm->bindParam(":address", $address);

        return $stm->execute();
    }

    public function deleteById($id) {
        $db = Database::connect();

        $sql = "DELETE FROM customers WHERE id = :id";

        $stm = $db->prepare($sql);
        $stm->bindParam(":id", $id);

        return $stm->execute();
    }
}