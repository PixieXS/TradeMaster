<?php
require_once __DIR__ . "/../DAO/SystemLogDAO.php";

class SystemLogController {

    public function index() {

        $dao = new SystemLogDAO();
        $logs = $dao->getAll();

        $title = "Registros del Sistema";

        ob_start();
        require "../src/Views/logs/index.php";
        $content = ob_get_clean();

        require "../src/Views/layout.php";
    }
}
