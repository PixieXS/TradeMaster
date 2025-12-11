<?php
require_once "../src/DAO/UserDAO.php";

class UserController {

    public function index() {

        $dao = new UserDAO();
        $users = $dao->getAll();

        $title = "Usuarios del sistema";

        ob_start();
        require "../src/Views/users/index.php";
        $content = ob_get_clean();

        require "../src/Views/layout.php";
    }

    public function login() {

        $title = "Iniciar sesión";

        ob_start();
        require "../src/Views/users/login.php";
        $content = ob_get_clean();

        require "../src/Views/layout.php";
    }

    public function authenticate() {

        session_start();

        $email = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";

        if (empty($email) || empty($password)) {
            die("<h3 style='color:red;'>Debe llenar todos los campos</h3>
                 <a href='?controller=user&action=login'>Volver</a>");
        }

        $dao = new UserDAO();
        $user = $dao->getByEmail($email);

        if (!$user || $user["password_hash"] !== $password) {
            die("<h3 style='color:red;'>Credenciales incorrectas</h3>
                 <a href='?controller=user&action=login'>Volver</a>");
        }

        if ($user["status"] === "inactivo") {
            die("<h3 style='color:red;'>Usuario deshabilitado por el administrador</h3>
                 <a href='?controller=user&action=login'>Volver</a>");
        }

        $_SESSION["user"] = [
            "id"    => $user["id"],
            "name"  => $user["name"],
            "email" => $user["email"],
            "role"  => $user["role"]
        ];

        header("Location: ?controller=home&action=index");
        exit;
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: ?controller=user&action=login");
        exit;
    }



    public function manage() {

        $dao = new UserDAO();
        $users = $dao->getAll();

        $title = "Gestión de Usuarios";

        ob_start();
        require "../src/Views/users/manage.php";
        $content = ob_get_clean();

        require "../src/Views/layout.php";
    }

    public function toggleStatus() {

        $id     = $_GET["id"]     ?? null;
        $status = $_GET["status"] ?? null;

        if ($id === null || $status === null) {
            die("Datos incompletos");
        }

        $newStatus = ($status === "1") ? "activo" : "inactivo";

        $dao = new UserDAO();
        $dao->updateStatus($id, $newStatus);

        header("Location: ?controller=user&action=index");
        exit;
    }
}
