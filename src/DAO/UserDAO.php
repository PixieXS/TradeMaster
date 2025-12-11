<?php
require_once __DIR__ . "/../Config/Database.php";

class UserDAO {

    public function getAll() {
        $db = Database::connect();
        $sql = "SELECT id, name, email, password_hash, role, status 
                FROM users 
                ORDER BY id ASC";
        $stm = $db->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByEmail($email) {
        $db = Database::connect();
        $sql = "SELECT id, name, email, password_hash, role, status 
                FROM users 
                WHERE email = :email 
                LIMIT 1";

        $stm = $db->prepare($sql);
        $stm->execute([":email" => $email]);

        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyLogin($email, $password) {
        $user = $this->getByEmail($email);

        if (!$user) {
            return [
                "success" => false,
                "message" => "Usuario no encontrado"
            ];
        }

        if ($user["status"] === "inactivo") {
            return [
                "success" => false,
                "message" => "Su usuario está INACTIVO"
            ];
        }

        if ($password !== $user["password_hash"]) {
            return [
                "success" => false,
                "message" => "Contraseña incorrecta"
            ];
        }

        return [
            "success" => true,
            "user" => $user
        ];
    }

    public function updateStatus($id, $status) {

        if ($status !== "activo" && $status !== "inactivo") {
            return false; 
        }

        $db = Database::connect();
        $sql = "UPDATE users SET status = :status WHERE id = :id";

        $stm = $db->prepare($sql);

        return $stm->execute([
            ":status" => $status,
            ":id"     => $id
        ]);
    }
}

