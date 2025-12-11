<?php
session_start();

require_once __DIR__ . "/../src/Controllers/HomeController.php";
require_once __DIR__ . "/../src/Controllers/UserController.php";
require_once __DIR__ . "/../src/Controllers/CategoryController.php";
require_once __DIR__ . "/../src/Controllers/ProductController.php";
require_once __DIR__ . "/../src/Controllers/CustomerController.php";
require_once __DIR__ . "/../src/Controllers/ProviderController.php";
require_once __DIR__ . "/../src/Controllers/PurchaseController.php";
require_once __DIR__ . "/../src/Controllers/SystemLogController.php";
require_once __DIR__ . "/../src/Controllers/OrderController.php";
require_once __DIR__ . "/../src/Controllers/AuthController.php";
require_once __DIR__ . "/../src/Controllers/CartController.php";
require_once __DIR__ . "/../src/Controllers/CheckoutController.php";


$controller = $_GET["controller"] ?? "home";
$action     = $_GET["action"] ?? "index";

switch ($controller) {

    case "home":
        $obj = new HomeController();
        break;

    case "user":
        $obj = new UserController();
        break;

    case "category":
        $obj = new CategoryController();
        break;

    case "product":
        $obj = new ProductController();
        break;

    case "customer":
        $obj = new CustomerController();
        break;

    case "provider":
        $obj = new ProviderController();
        break;

    case "purchase":
        $obj = new PurchaseController();
        break;

    case "log":
        $obj = new SystemLogController();
        break;

    case "order":
        $obj = new OrderController();
        break;

    case "auth":
        $obj = new AuthController();
        break;

    case "cart":
        $obj = new CartController();
        break;

    case "checkout":
        $obj = new CheckoutController();
        break;

    default:
        die("ERROR: Controlador '$controller' no existe.");
}

if (!method_exists($obj, $action)) {
    die("ERROR: Acción '$action' no encontrada.");
}

$obj->$action();