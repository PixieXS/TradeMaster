<?php
require_once __DIR__ . "/../DAO/CategoryDAO.php";

class CategoryController {

    public function index() {
        $dao = new CategoryDAO();
        $categories = $dao->getAll();

        $title = "Categorías";

        ob_start();
        require __DIR__ . "/../Views/categories/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function create() {
        $title = "Nueva Categoría";

        ob_start();
        require __DIR__ . "/../Views/categories/create.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function store() {
        $name = $_POST['name'];
        $description = $_POST['description'];

        $dao = new CategoryDAO();
        $dao->insert($name, $description);

        header("Location: ?controller=category&action=index");
        exit;
    }

    public function edit() {
        $id = $_GET['id'];

        $dao = new CategoryDAO();
        $category = $dao->getById($id);

        $title = "Editar Categoría";

        ob_start();
        require __DIR__ . "/../Views/categories/edit.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function update() {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];

        $dao = new CategoryDAO();
        $dao->update($id, $name, $description);

        header("Location: ?controller=category&action=index");
        exit;
    }
    
    public function delete() {
        $id = $_GET['id'];

        $dao = new CategoryDAO();
        $dao->deleteById($id);

        header("Location: ?controller=category&action=index");
        exit;
    }
}
