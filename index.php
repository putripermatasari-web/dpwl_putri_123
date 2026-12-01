<?php
require_once 'config/autoload.php';
require_once 'config/routes.php';
require_once 'config/config.php';
require_once 'helper/url_helper.php';

$url = $_GET['url'] ?? (
    ($route['default_controller'] ?? 'Penyewa_C007') . '/' .
    ($route['default_method'] ?? 'index')
);

$segment = explode('/', $url);

$method = $segment[1] ?? 'index';
$parameter = $segment[2] ?? null;

$controllerName = ucfirst($segment[0]);
$controllerFile = 'controller/' . $controllerName . '.php';

// Cek apakah file controller-nya ada, lalu require
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerName)) {
        $objController = new $controllerName();

        if (method_exists($objController, $method)) {
            if ($parameter !== null) {
                $objController->$method($parameter);
            } else {
                $objController->$method();
            }
        } else {
            echo "Method '$method' tidak ditemukan di controller $controllerName.";
        }
    } else {
        echo "Class '$controllerName' tidak ditemukan di dalam file.";
    }
} else {
    echo "File controller '$controllerFile' tidak ditemukan.";
}
?>