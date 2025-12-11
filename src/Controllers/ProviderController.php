<?php
require_once __DIR__ . "/../DAO/ProviderDAO.php";

class ProviderController {

    public function index() {
        $dao = new ProviderDAO();
        $providers = $dao->getAll();

        $title = "Proveedores";

        ob_start();
        require __DIR__ . "/../Views/providers/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function create() {
        $title = "Nuevo Proveedor";

        ob_start();
        require __DIR__ . "/../Views/providers/create.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function store() {
        $name  = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];

        $dao = new ProviderDAO();
        $dao->insert($name, $phone, $email);

        header("Location: ?controller=provider&action=index");
        exit;
    }

    public function edit() {
        $id = $_GET['id'];

        $dao = new ProviderDAO();
        $provider = $dao->getById($id);

        $title = "Editar Proveedor";

        ob_start();
        require __DIR__ . "/../Views/providers/edit.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function update() {
        $id    = $_POST['id'];
        $name  = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];

        $dao = new ProviderDAO();
        $dao->update($id, $name, $phone, $email);

        header("Location: ?controller=provider&action=index");
        exit;
    }

    public function delete() {
        $id = $_GET['id'];

        $dao = new ProviderDAO();
        $dao->deleteById($id);

        header("Location: ?controller=provider&action=index");
        exit;
    }
}
