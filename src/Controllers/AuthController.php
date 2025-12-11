<?php
require_once __DIR__ . "/../DAO/UserDAO.php";

class AuthController {

    public function login() {

        $title = "Iniciar sesión";

        ob_start();
        require __DIR__ . "/../Views/auth/login.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function doLogin() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";

        if (empty($email) || empty($password)) {
            die("Debe llenar todos los campos. <br><a href='?controller=auth&action=login'>Volver</a>");
        }

        $dao = new UserDAO();
        $user = $dao->getByEmail($email);

        if (!$user) {
            die("Usuario no encontrado.<br><a href='?controller=auth&action=login'>Volver</a>");
        }

        if ($user["status"] === "inactivo") {
            die("Su usuario está INACTIVO. Contacte al administrador.<br><a href='?controller=auth&action=login'>Volver</a>");
        }

        if ($password !== $user["password_hash"]) {
            die("Contraseña incorrecta.<br><a href='?controller=auth&action=login'>Volver</a>");
        }

        if (empty($user["role"])) {
            die("Error: el usuario no tiene rol asignado.");
        }

        $_SESSION["id"]     = $user["id"];
        $_SESSION["nombre"] = $user["name"];
        $_SESSION["role"]   = $user["role"];

        header("Location: ?controller=home&action=index");
        exit;
    }

    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header("Location: ?controller=auth&action=login");
        exit;
    }
}
