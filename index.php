<?php
session_start();

// Base path constant
define('BASE_URL', '/Assignment_1/');
define('APP_ROOT', __DIR__);

// Simple router
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$url = filter_var($url, FILTER_SANITIZE_URL);
$parts = explode('/', $url);

// Determine controller and action
$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'StudentController';
$action = isset($parts[1]) ? $parts[1] : 'index';
$param = isset($parts[2]) ? $parts[2] : null;

// Load the base controller
require_once APP_ROOT . '/app/controllers/Controller.php';

// Load the requested controller
$controllerFile = APP_ROOT . '/app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $action)) {
        if ($param !== null) {
            $controller->$action($param);
        } else {
            $controller->$action();
        }
    } else {
        http_response_code(404);
        echo "<h1>404 - Action not found</h1>";
    }
} else {
    http_response_code(404);
    echo "<h1>404 - Page not found</h1>";
}
