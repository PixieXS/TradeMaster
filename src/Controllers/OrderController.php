<?php
require_once __DIR__ . "/../DAO/OrderItemDAO.php";
require_once __DIR__ . "/../DAO/ProductDAO.php";
require_once __DIR__ . "/../DAO/OrderDAO.php";
require_once __DIR__ . "/../Config/Database.php";

class OrderController {

    private $dao;

    public function __construct() {
        $this->dao = new OrderDAO();
    }

    public function index() {
        $orders = $this->dao->getAll();
        $title = "Listado de Pedidos";

        ob_start();
        require __DIR__ . "/../Views/orders/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function show() {
        $id = $_GET["id"] ?? null;
        if (!$id) die("ID requerido");

        $order = $this->dao->getById($id);
        $items = $this->dao->getItems($id);

        $title = "Detalle del Pedido";

        ob_start();
        require __DIR__ . "/../Views/orders/detail.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }


    public function create() {
        $title = "Crear Pedido";

        ob_start();
        require __DIR__ . "/../Views/orders/create.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function store(): void {
        $itemDAO    = new OrderItemDAO();
        $productDAO = new ProductDAO();

        $user_id     = $_POST["user_id"] ?? null;
        $items_total = $_POST["items_total"] ?? null;
        $tax_total   = $_POST["tax_total"] ?? null;
        $total       = $_POST["total"] ?? null;
        $status      = $_POST["status"] ?? "pendiente";
        $items_json  = $_POST["items_json"] ?? "";

        if (!$user_id || !$items_json) {
            die("Error: Datos incompletos.");
        }

        $items = json_decode($items_json, true);

        if (!is_array($items) || count($items) === 0) {
            die("Error: No hay productos en el pedido.");
        }

        if ($total === null || $total === "") {
            $items_total = array_sum(array_column($items, "subtotal"));
            $tax_total   = $items_total * 0.15;
            $total       = $items_total + $tax_total;
        }

        foreach ($items as $item) {
            $product = $productDAO->getById($item["product_id"]);

            if (!$product) {
                die("Error: Producto no existe.");
            }

            if ($product["stock"] < $item["quantity"]) {
                die("Error: No hay suficiente stock de {$product['name']} (Disponible: {$product['stock']})");
            }
        }

        $order_id = $this->dao->insert([
            "user_id"     => $user_id,
            "items_total" => $items_total,
            "tax_total"   => $tax_total,
            "total"       => $total,
            "status"      => $status
        ]);

        foreach ($items as $item) {
            $itemDAO->insert(
                $order_id,
                $item["product_id"],
                $item["quantity"],
                $item["price"],
                $item["subtotal"]
            );

            $product = $productDAO->getById($item["product_id"]);
            $newStock = $product["stock"] - $item["quantity"];
            $productDAO->updateStock($item["product_id"], $newStock);
        }

        header("Location: ?controller=order&action=index");
        exit;
    }

    public function edit() {
        $id = $_GET["id"] ?? null;

        if (!$id) {
            die("ID requerido");
        }

        $order = $this->dao->getById($id);

        if (!$order) {
            die("Pedido no encontrado.");
        }

        $title = "Editar Pedido";

        ob_start();
        require __DIR__ . "/../Views/orders/edit.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function update() {
        $id = $_POST["id"] ?? null;
        $status = $_POST["status"] ?? "pendiente";

        if (!$id) {
            die("ID requerido");
        }

        $this->dao->updateStatus($id, $status);

        header("Location: ?controller=order&action=index");
        exit;
    }

    public function delete() {
        $id = $_GET["id"] ?? null;

        if (!$id) {
            die("ID requerido");
        }

        $itemDAO = new OrderItemDAO();
        $itemDAO->deleteByOrder($id);

        $this->dao->delete($id);

        header("Location: ?controller=order&action=index");
        exit;
    }
}
