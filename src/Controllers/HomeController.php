<?php

class HomeController {

    public function index() {

        $title = "Bienvenido a TradeMaster";

        ob_start();
        require __DIR__ . "/../Views/home/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../Views/layout.php";
    }
}
