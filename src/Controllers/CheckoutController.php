<?php

require_once __DIR__ . "/../Utilities/Cart/CartFns.php";
require_once __DIR__ . "/../Utilities/Paypal/PayPalOrder.php";
require_once __DIR__ . "/../DAO/PurchaseDAO.php";
require_once __DIR__ . "/../DAO/PurchaseItemDAO.php";

class CheckoutController
{
    private function startSessionSafe()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        $this->startSessionSafe();

        $cart     = $_SESSION['cart'] ?? [];
        $customer = $_SESSION['customer_info'] ?? [];

        $title = "Checkout";

        ob_start();
        require __DIR__ . '/../Views/cart/checkout.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }

    public function finish()
    {
        $this->startSessionSafe();

        if (empty($_SESSION['cart'])) {
            die("Carrito vacío");
        }

        if (empty($_SESSION['customer_info'])) {
            die("Cliente no detectado");
        }

        $cart     = $_SESSION['cart'];
        $customer = $_SESSION['customer_info'];

        $items_total = 0;
        foreach ($cart as $item) {
            $items_total += ($item["price"] * $item["qty"]);
        }

        $tax_total = $items_total * 0.15;
        $total     = $items_total + $tax_total;

        $provider_id = isset($_POST["provider_id"]) ? intval($_POST["provider_id"]) : 0;

        $purchaseDAO = new PurchaseDAO();
        $purchase_id = $purchaseDAO->insert($provider_id, $total, $tax_total);

        $itemDAO = new PurchaseItemDAO();
        foreach ($cart as $item) {
            $itemDAO->insert(
                $purchase_id,
                $item["id"],
                $item["qty"],
                $item["price"],
                0.15,
                ($item["price"] * $item["qty"])
            );
        }

        $_SESSION["last_order"] = [
            "cliente" => $customer,
            "cart"    => $cart,
            "total"   => $total,
            "tax"     => $tax_total
        ];

        unset($_SESSION["cart"]);

        header("Location: ?controller=checkout&action=success");
        exit;
    }

    public function success()
    {
        $this->startSessionSafe();

        $order = $_SESSION["last_order"] ?? null;

        if (!$order) {
            die("No hay orden finalizada.");
        }

        $title = "Compra Exitosa";

        ob_start();
        require __DIR__ . '/../Views/cart/success.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }
}