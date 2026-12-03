
<?php
declare(strict_types=1);

require_once __DIR__ . '/core/identifier.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/controller.php';

$url = isset($_GET['url']) ? trim((string) $_GET['url'], '/') : '';

$parts = $url === ''
    ? []
    : explode('/', filter_var($url, FILTER_SANITIZE_URL));

// Default page: YogaFlex home
$controllerName = !empty($parts[0])
    ? strtolower($parts[0])
    : 'homecontroller';

$method = !empty($parts[1]) ? $parts[1] : 'index';
$params = array_slice($parts, 2);

// Controller file
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (!is_file($controllerFile)) {
    http_response_code(404);
    exit('Controller not found!');
}

require_once $controllerFile;

// Controller class mapping
$classMap = [
    'homecontroller' => 'HomeController',
    'productcontroller' => 'ProductController',
    'customercontroller' => 'CustomerController',
    'staffcontroller' => 'StaffController',
    'ordercontroller' => 'OrderController',
    'orderdetailcontroller' => 'OrderDetailController'
];

$className = $classMap[$controllerName] ?? '';

if ($className === '' || !class_exists($className)) {
    http_response_code(404);
    exit('Controller class not found!');
}

$controller = new $className();

if (!is_callable([$controller, $method]) || str_starts_with($method, '_')) {
    http_response_code(404);
    exit('Method not found!');
}

call_user_func_array([$controller, $method], $params);
