<?php
require_once __DIR__ . "/../DAO/ProductDAO.php";
require_once __DIR__ . "/../DAO/CategoryDAO.php";

class ProductController {

    public function index() {
        $dao = new ProductDAO();
        $products = $dao->getAll();

        $title = "Productos";

        ob_start();
        require __DIR__ . "/../Views/products/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function create() {
        $catDao = new CategoryDAO();
        $categories = $catDao->getAll();

        $title = "Nuevo Producto";

        ob_start();
        require __DIR__ . "/../Views/products/create.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function store() {
        $category_id = $_POST['category_id'];
        $name        = $_POST['name'];
        $sku         = $_POST['sku'];
        $price       = $_POST['price'];
        $tax_rate    = $_POST['tax_rate'];
        $stock       = $_POST['stock'];

        $dao = new ProductDAO();
        $dao->insert($category_id, $name, $sku, $price, $tax_rate, $stock);

        header("Location: ?controller=product&action=index");
        exit;
    }

    public function edit() {
        $id = $_GET['id'];

        $dao = new ProductDAO();
        $product = $dao->getById($id);

        $catDao = new CategoryDAO();
        $categories = $catDao->getAll();

        $title = "Editar Producto";

        ob_start();
        require __DIR__ . "/../Views/products/edit.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function update() {
        $id          = $_POST['id'];
        $category_id = $_POST['category_id'];
        $name        = $_POST['name'];
        $sku         = $_POST['sku'];
        $price       = $_POST['price'];
        $tax_rate    = $_POST['tax_rate'];
        $stock       = $_POST['stock'];

        $dao = new ProductDAO();
        $dao->update($id, $category_id, $name, $sku, $price, $tax_rate, $stock);

        header("Location: ?controller=product&action=index");
        exit;
    }

    public function delete() {
        $id = $_GET['id'];

        $dao = new ProductDAO();
        $dao->deleteById($id);

        header("Location: ?controller=product&action=index");
        exit;
    }
}
