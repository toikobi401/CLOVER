<?php
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Tải kết nối cơ sở dữ liệu
try {
    $conn = require 'config/config.php'; // Lấy kết nối PDO
} catch (Exception $e) {
    http_response_code(500);
    error_log("Database connection error: " . $e->getMessage());
    exit;
}

// Tải các controller
$controllersPath = 'controllers/';
$controllers = [
    'home' => 'HomeController',
    'product' => 'ProductController',
    'about' => 'AboutController',
    'contact' => 'ContactController',
    'cart' => 'CartController',
    'user' => 'UserController',
    'discount' => 'DiscountController',
    'checkout' => 'CheckoutController',
];

// Tải tất cả controller
foreach ($controllers as $controller) {
    $controllerFile = $controllersPath . $controller . '.php';
    if (!file_exists($controllerFile)) {
        http_response_code(500);
        error_log("Controller file not found: $controllerFile");
        exit;
    }
    require_once $controllerFile;
}

// Lấy controller và action từ GET
$controllerName = filter_input(INPUT_GET, 'controller', FILTER_SANITIZE_STRING) ?? 'home';
$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) ?? 'index';

// Danh sách các action không cần header/footer (API endpoints)
$apiActions = [
    'checkout' => ['process', 'check_payment_status'],
    'cart' => ['add', 'update', 'remove'],
    'discount' => ['apply', 'remove']
];

// Kiểm tra nếu không phải API request thì include header
$isApiRequest = isset($apiActions[$controllerName]) && in_array($action, $apiActions[$controllerName]);
if (!$isApiRequest) {
    // Include header
    $headerFile = isset($_SESSION['user']) ? 'views/layouts/headeruser.php' : 'views/layouts/header.php';
    if (!file_exists($headerFile)) {
        http_response_code(500);
        error_log("Header file not found: $headerFile");
        exit;
    }
    include $headerFile;
}

// Xử lý controller và action
try {
    // Kiểm tra controller có tồn tại không
    if (!isset($controllers[$controllerName])) {
        http_response_code(404);
        error_log("Controller not found: $controllerName");
        include 'views/errors/404.php';
        exit;
    }

    $controllerClass = $controllers[$controllerName];
    // Khởi tạo controller
    $controller = in_array($controllerClass, ['CartController', 'UserController', 'DiscountController', 'CheckoutController'])
        ? new $controllerClass($conn)
        : new $controllerClass();

    // Kiểm tra action có tồn tại không
    if (!method_exists($controller, $action)) {
        http_response_code(404);
        error_log("Action not found: $action in $controllerClass");
        include 'views/errors/404.php';
        exit;
    }

    // Gọi action
    $controller->$action();
} catch (Exception $e) {
    http_response_code(500);
    error_log("System error: " . $e->getMessage());
    exit;
}

// Đóng kết nối
$conn = null;
?>