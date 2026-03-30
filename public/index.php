<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Controllers/BaseController.php';
require_once __DIR__ . '/../app/Models/Model.php';

// Autoload controllers & models (simple)
spl_autoload_register(function($class){
    $paths = [__DIR__ . "/../app/Controllers/{$class}.php", __DIR__ . "/../app/Models/{$class}.php"];
    foreach($paths as $p) if(file_exists($p)) require_once $p;
});

// simple router: ?url=controller/method/param
$url = $_GET['url'] ?? 'dashboard/index';
$parts = explode('/', trim($url, '/'));
$controllerName = ucfirst($parts[0]) . 'Controller';
$method = $parts[1] ?? 'index';
$params = array_slice($parts, 2);

if (!class_exists($controllerName)) {
    header("HTTP/1.0 404 Not Found");
    echo "Controlador no encontrado: $controllerName";
    exit;
}
$controller = new $controllerName();
if (!method_exists($controller, $method)) {
    header("HTTP/1.0 404 Not Found");
    echo "Método no encontrado: $method";
    exit;
}
call_user_func_array([$controller, $method], $params);


