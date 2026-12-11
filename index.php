
<?php
require_once 'config/autoload.php';
require_once 'config/routes.php';
require_once 'config/config.php';
require_once 'helper/url_helper.php';

$url = $_GET['url'] ?? (
    $route['default_controller'] . '/' . $route['default_method']
);

$url = trim(rawurldecode($url), '/');
$segment = explode('/', $url);

$controllerName = $segment[0] ?? $route['default_controller'];
$method = $segment[1] ?? $route['default_method'];
$parameter = $segment[2] ?? null;

if (!class_exists($controllerName)) {
    http_response_code(404);
    exit('Controller tidak ditemukan: ' . htmlspecialchars($controllerName));
}

$objController = new $controllerName();

if (!method_exists($objController, $method)) {
    http_response_code(404);
    exit('Method tidak ditemukan: ' . htmlspecialchars($method));
}

if ($parameter !== null) {
    $objController->$method($parameter);
} else {
    $objController->$method();
}
