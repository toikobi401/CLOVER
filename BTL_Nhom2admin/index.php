<?php

define('BASE_PATH', '/BTL_Nhom2admin');

session_start();

// Yêu cầu file cấu hình cơ sở dữ liệu
require_once 'config/database.php';

// Khởi tạo kết nối cơ sở dữ liệu
$database = new Database();
$conn = $database->connect();

if ($conn === null) {
    die("Không thể kết nối tới cơ sở dữ liệu.");
}

// Yêu cầu các controller
require_once 'controllers/AuthController.php';
require_once 'controllers/ProductController.php';
require_once 'controllers/OrderController.php';
require_once 'controllers/DashboardController.php';
require_once 'controllers/CategoryController.php';
require_once 'controllers/VoucherController.php';
require_once 'controllers/StaffController.php';
require_once 'controllers/CustomerController.php';
require_once 'controllers/BrandController.php';

// Xử lý request URI
$request = $_SERVER['REQUEST_URI'];
$request = str_replace(BASE_PATH, '', $request);
$request = ltrim($request, '/');

// Điều hướng khi chưa đăng nhập
if (!isset($_SESSION['admin_id'])) {
    if ($request !== 'login' && $request !== 'logout') {
        header('Location: ' . BASE_PATH . '/login');
        exit;
    }
} else {
    if ($request === 'login') {
        header('Location: ' . BASE_PATH . '/dashboard');
        exit;
    }
}

// Phân tích request
$requestParts = explode('?', $request);
$route = $requestParts[0];
$queryString = isset($requestParts[1]) ? $requestParts[1] : '';

parse_str($queryString, $queryParams);
$page = isset($queryParams['page']) ? (int)$queryParams['page'] : 1;
$month = isset($queryParams['month']) ? (int)$queryParams['month'] : null;
$year = isset($queryParams['year']) ? (int)$queryParams['year'] : null;
$id = isset($queryParams['id']) ? (int)$queryParams['id'] : null;
$action = $queryParams['action'] ?? '';

if ($route === '' || $route === '/') {
    $route = 'dashboard';
}

switch ($route) {
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index($month, $year);
        break;
    case 'product':
        $controller = new ProductController();
        if ($action === 'add') {
            $controller->add();
        } elseif ($action === 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action === 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index($page);
        }
        break;
    case 'order':
        $controller = new OrderController();
        if ($action === 'detail' && $id) {
            $controller->detail($id);
        } elseif ($action === 'confirm' && $id) {
            $controller->confirm($id);
        } elseif ($action === 'deliver' && $id) {
            $controller->deliver($id);
        } else {
            $controller->index($page);
        }
        break;
    case 'category':
        $controller = new CategoryController();
        if ($action === 'add') {
            $controller->add();
        } elseif ($action === 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action === 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index($page);
        }
        break;
    case 'voucher':
        $controller = new VoucherController();
        if ($action === 'add') {
            $controller->add();
        } elseif ($action === 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action === 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index($page);
        }
        break;
    case 'staff':
        $controller = new StaffController();
        if ($action === 'create') {
            $controller->create();
        } elseif ($action === 'store') {
            $controller->store();
        } elseif ($action === 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action === 'update') {
            $controller->update();
        } elseif ($action === 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'customer':
        $controller = new CustomerController($conn);
        $controller->index();
        break;
    case 'brand':
        $controller = new BrandController();
        if ($action === 'add') {
            $controller->add();
        } elseif ($action === 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action === 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    default:
        http_response_code(404);
        $content = 'views/404.php';
        include 'views/layouts/main.php';
        break;
}
?>