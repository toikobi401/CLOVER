<?php
require_once 'models/ProductModels.php';
require_once 'models/OrderModels.php';

class DashboardController {
    private $productModel;
    private $orderModel;

    public function __construct() {
        $this->productModel = new ProductModels();
        $this->orderModel = new OrderModels();
    }

    public function index($month = null, $year = null) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $month = $month ?: (isset($_GET['month']) ? (int)$_GET['month'] : date('m'));
        $year = $year ?: (isset($_GET['year']) ? (int)$_GET['year'] : date('Y'));

        $totalProducts = $this->productModel->getTotalProducts();
        $totalOrders = $this->orderModel->getTotalOrdersByMonth($month, $year);
        $totalRevenue = $this->orderModel->getTotalRevenueByMonth($month, $year);
        $revenueData = $this->orderModel->getDailySales($month, $year);

        // Truyền dữ liệu vào view
        global $content;
        $content = 'views/dashboard/index.php';
        $data = [
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'revenueData' => $revenueData,
            'month' => $month,
            'year' => $year,
            'admin_name' => $_SESSION['admin_name'] ?? 'Admin'
        ];
        extract($data); // Tạo các biến từ mảng $data
        include 'views/layouts/main.php';
    }
}
?>