<?php
require_once 'models/OrderModels.php';

class OrderController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new OrderModels();
    }

    public function index($page = 1) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : $page;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $product_search = isset($_GET['product_search']) ? trim($_GET['product_search']) : '';
        $status = isset($_GET['status']) ? trim($_GET['status']) : ''; // Lấy trạng thái từ form

        $orders = $this->orderModel->getAllOrdersWithUserInfo($page, 6, null, $search, $product_search, $status); // Truyền status vào model
        $totalOrders = $this->orderModel->getTotalOrdersCount($search, $product_search, $status); // Truyền status vào model
        $totalPages = $totalOrders > 0 ? ceil($totalOrders / 10) : 1;

        $data = [
            'orders' => $orders,
            'page' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'product_search' => $product_search,
            'status' => $status // Truyền status vào view để giữ giá trị đã chọn
        ];

        global $content;
        $content = 'views/order/index.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function confirm($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $order = $this->orderModel->getOrderById($id);
        if (empty($order)) {
            $_SESSION['update_error'] = 'Đơn hàng không tồn tại.';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        if ($order['status'] !== 'Chờ xác nhận') {
            $_SESSION['update_error'] = 'Đơn hàng không ở trạng thái "Chờ xác nhận".';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        if ($this->orderModel->updateStatus($id, 'Đang giao')) {
            $_SESSION['update_success'] = 'Đơn hàng đã được xác nhận và chuyển sang trạng thái "Đang giao".';
            header('Location: ' . BASE_PATH . '/order');
        } else {
            $_SESSION['update_error'] = 'Không thể xác nhận đơn hàng. Vui lòng thử lại.';
            header('Location: ' . BASE_PATH . '/order');
        }
        exit;
    }

    public function deliver($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $order = $this->orderModel->getOrderById($id);
        if (empty($order)) {
            $_SESSION['update_error'] = 'Đơn hàng không tồn tại.';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        if ($order['status'] !== 'Đang giao') {
            $_SESSION['update_error'] = 'Đơn hàng không ở trạng thái "Đang giao".';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        if ($this->orderModel->updateStatus($id, 'Đã giao')) {
            $_SESSION['update_success'] = 'Đơn hàng đã được giao thành công.';
            header('Location: ' . BASE_PATH . '/order');
        } else {
            $_SESSION['update_error'] = 'Không thể giao đơn hàng. Vui lòng thử lại.';
            header('Location: ' . BASE_PATH . '/order');
        }
        exit;
    }

    public function detail($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $order = $this->orderModel->getOrderById($id);
        $orderDetails = $this->orderModel->getOrderDetails($id);
        if (empty($order)) {
            $_SESSION['update_error'] = 'Đơn hàng không tồn tại.';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        $data = [
            'order' => $order,
            'orderDetails' => $orderDetails
        ];
        global $content;
        $content = 'views/order/detail.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    /**
     * Xác nhận đơn hàng PayOS từ Admin (nếu cần)
     * Webhook PayOS đã tự động cập nhật payment_status='Đã thanh toán'
     * Admin chỉ cần xác nhận chuyển sang 'Đang giao'
     */
    public function confirmPaymentPayOS($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $order = $this->orderModel->getOrderById($id);
        
        if (empty($order)) {
            $_SESSION['update_error'] = 'Đơn hàng không tồn tại.';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        // Kiểm tra payment_status='Đã thanh toán' (webhook đã cập nhật)
        if ($order['payment_status'] !== 'Đã thanh toán') {
            $_SESSION['update_error'] = 'Đơn hàng chưa được thanh toán qua PayOS.';
            header('Location: ' . BASE_PATH . '/order');
            exit;
        }

        // Cập nhật trạng thái sang 'Đang giao'
        if ($this->orderModel->updateStatus($id, 'Đang giao')) {
            $_SESSION['update_success'] = 'Đã xác nhận thanh toán PayOS. Đơn hàng chuyển sang "Đang giao".';
            header('Location: ' . BASE_PATH . '/order');
        } else {
            $_SESSION['update_error'] = 'Không thể xác nhận. Vui lòng thử lại.';
            header('Location: ' . BASE_PATH . '/order');
        }
        exit;
    }
}
?>