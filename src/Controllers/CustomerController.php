<?php

require_once __DIR__ . "/../DAO/CustomerDAO.php";

class CustomerController {

    private function startSessionSafe() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        $this->startSessionSafe();

        $dao = new CustomerDAO();
        $customers = $dao->getAll();

        $title = "Clientes";

        ob_start();
        require __DIR__ . "/../Views/customers/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }


    public function create() {
        $this->startSessionSafe();

        $title = "Nuevo Cliente";

        ob_start();
        require __DIR__ . "/../Views/customers/create.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }


    public function store() {
        $this->startSessionSafe();

        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $phone   = $_POST['phone'];
        $address = $_POST['address'];

        $dao = new CustomerDAO();
        $dao->insert($name, $email, $phone, $address);

        $_SESSION['customer_info'] = [
            "name"    => $name,
            "email"   => $email,
            "phone"   => $phone,
            "address" => $address
        ];


        header("Location: ?controller=cart&action=checkout");
        exit;
    }

    public function edit() {
        $this->startSessionSafe();

        $id = $_GET['id'] ?? null;
        if (!$id) die("ID inválido.");

        $dao = new CustomerDAO();
        $customer = $dao->getById($id);

        $title = "Editar Cliente";

        ob_start();
        require __DIR__ . "/../Views/customers/edit.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function update() {
        $this->startSessionSafe();

        $id      = $_POST['id'];
        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $phone   = $_POST['phone'];
        $address = $_POST['address'];

        $dao = new CustomerDAO();
        $dao->update($id, $name, $email, $phone, $address);

        header("Location: ?controller=customer&action=index");
        exit;
    }

    public function delete() {
        $this->startSessionSafe();

        $id = $_GET['id'] ?? null;
        if (!$id) die("ID inválido.");

        $dao = new CustomerDAO();
        $dao->deleteById($id);

        header("Location: ?controller=customer&action=index");
        exit;
    }
}