<?php
class BaseController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Excepción: permitir login y auth
        $url = $_GET['url'] ?? '';

        if (
            !isset($_SESSION['usuario']) &&
            !str_starts_with($url, 'auth')
        ) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
    }

    protected function view($path, $data = [], $layout = 'app'){
        extract($data);
        $viewFile = __DIR__ . "/../Views/{$path}.php";

        if(!file_exists($viewFile)) {
            echo "Vista no encontrada: {$viewFile}";
            exit;
        }

        require_once __DIR__ . "/../Views/layouts/{$layout}.php";
    }

    protected function redirect($url){
        header("Location: " . BASE_URL . $url);
        exit;
    }
}
