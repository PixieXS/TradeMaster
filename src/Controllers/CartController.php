<?php
require_once __DIR__ . "/../DAO/ProductDAO.php";

class CartController {

    private function startSessionSafe() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function add() {
        $this->startSessionSafe();

        $productDAO = new ProductDAO();
        $id  = $_GET['id'] ?? null;
        $qty = $_GET['qty'] ?? 1;

        if (!$id) die("ID no válido");

        $product = $productDAO->getById($id);
        if (!$product) die("Producto no encontrado");

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                "id"    => $product['id'],
                "name"  => $product['name'],
                "price" => $product['price'],
                "qty"   => $qty
            ];
        }

        header("Location: ?controller=cart&action=index");
        exit;
    }


    public function index() {
        $this->startSessionSafe();

        $cart = $_SESSION['cart'] ?? [];
        $title = "Carrito de Compras";

        ob_start();
        require __DIR__ . "/../Views/cart/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }


   public function processCheckout() {
    $this->startSessionSafe();

    if (empty($_SESSION['cart'])) {
        die("El carrito está vacío.");
    }

    $cart = $_SESSION['cart'];
    $title = "Datos del Cliente";

    ob_start();
    require __DIR__ . "/../Views/customers/create.php"; 
    $content = ob_get_clean();

    require __DIR__ . "/../Views/layout.php";
}

    public function checkout() {
        $this->startSessionSafe();

        if (empty($_SESSION['cart'])) die("Carrito vacío");
        if (empty($_SESSION['customer_info'])) die("Falta información del cliente");

        $cart     = $_SESSION['cart'];
        $customer = $_SESSION['customer_info'];

        $title = "Método de Pago";

        ob_start();
        require __DIR__ . "/../Views/cart/payment.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function finish() {
        $this->startSessionSafe();

        require_once __DIR__ . "/../DAO/PurchaseDAO.php";
        require_once __DIR__ . "/../DAO/PurchaseItemDAO.php";

        if (empty($_SESSION['cart'])) die("Carrito vacío");
        if (empty($_SESSION['customer_info'])) die("Cliente no detectado");

        $cart     = $_SESSION['cart'];
        $customer = $_SESSION['customer_info'];

        $items_total = 0;
        foreach ($cart as $item) {
            $items_total += ($item['price'] * $item['qty']);
        }

        $tax_total = $items_total * 0.15;
        $total     = $items_total + $tax_total;

        $purchaseDAO = new PurchaseDAO();
        $purchase_id = $purchaseDAO->insert(1, $total, $tax_total);

        $itemDAO = new PurchaseItemDAO();
        foreach ($cart as $item) {
            $itemDAO->insert(
                $purchase_id,
                $item["id"],
                $item["qty"],
                $item["price"],
                0.15,
                $item["price"] * $item["qty"]
            );
        }

        $_SESSION["last_order"] = [
            "cliente" => $customer,
            "cart"    => $cart,
            "total"   => $total,
            "tax"     => $tax_total
        ];

        unset($_SESSION['cart']);

        header("Location: ?controller=cart&action=success");
        exit;
    }

    public function success() {
        $this->startSessionSafe();

        $order = $_SESSION['last_order'] ?? null;
        if (!$order) die("No hay orden finalizada.");

        $title = "Compra Exitosa";

        ob_start();
        require __DIR__ . "/../Views/cart/success.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }

    public function remove() {
        $this->startSessionSafe();

        $id = $_GET['id'] ?? null;

        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        header("Location: ?controller=cart&action=index");
        exit;
    }

    public function clear() {
        $this->startSessionSafe();
        unset($_SESSION['cart']);
        header("Location: ?controller=cart&action=index");
        exit;
    }
}