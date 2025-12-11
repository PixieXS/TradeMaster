<?php
require_once __DIR__ . "/../DAO/PurchaseDAO.php";
require_once __DIR__ . "/../DAO/PurchaseItemDAO.php";

class PurchaseController {

    private $dao;

    public function __construct() {
        $this->dao = new PurchaseDAO();
    }

    public function index(): void {
        $purchases = $this->dao->getAll();
        $title = "Listado de Compras";

        ob_start();
        require __DIR__ . '/../Views/purchases/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }

    public function show(): void {
        $id = $_GET['id'] ?? null;
        if (!$id) die("ID requerido");

        $purchase = $this->dao->getById($id);

        $itemDAO = new PurchaseItemDAO();
        $items = $itemDAO->getItemsByPurchaseId($id);

        $title = "Detalle de la Compra #$id";

        ob_start();
        require __DIR__ . '/../Views/purchases/detail.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }

    public function delete(): void {
        $id = $_GET["id"] ?? null;
        if (!$id) die("ID requerido");

        $this->dao->delete($id);

        header("Location: ?controller=purchase&action=index");
        exit;
    }
}
