<?php
declare(strict_types=1);

require_once __DIR__ . '/core/identifier.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/controller.php';

$url = trim((string)($_GET['url'] ?? ''), '/');

if ($url === '') {
    require __DIR__ . '/views/home.php';
    exit;
}

$parts = explode('/', filter_var($url, FILTER_SANITIZE_URL));
$controllerName = strtolower($parts[0] ?? '');
$method = $parts[1] ?? 'index';
$params = array_slice($parts, 2);

$classMap = [
    'productcontroller' => 'ProductController',
    'customercontroller' => 'CustomerController',
    'staffcontroller' => 'StaffController',
    'ordercontroller' => 'OrderController',
    'orderdetailcontroller' => 'OrderDetailController'
];

if (!isset($classMap[$controllerName])) {
    http_response_code(404);
    exit('Controller not found.');
}

$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';
if (!is_file($controllerFile)) {
    http_response_code(404);
    exit('Controller file not found.');
}

require_once $controllerFile;
$className = $classMap[$controllerName];

if (!class_exists($className)) {
    http_response_code(500);
    exit('Controller class not found.');
}

$controller = new $className();

if ($method === '' || str_starts_with($method, '_') ||
    !is_callable([$controller, $method])) {
    http_response_code(404);
    exit('Method not found.');
}

call_user_func_array([$controller, $method], $params);
