<?php

class Database {

    public static function connect() {

        $host = "127.0.0.1";
        $db   = "trademaster_db";
        $user = "root";
        $pass = "";
        $charset = "utf8mb4";

        try {

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

            $pdo = new PDO($dsn, $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;

        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }
}
