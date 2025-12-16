<?php
require_once 'models/CheckoutModel.php';
require_once 'models/CartModel.php';
require_once 'models/ProductModel.php';
require_once 'config/payos_config.php';  // Load PayOS config
require_once 'controllers/PayOSController.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CheckoutController {
    private $cartModel;
    private $checkoutModel;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->cartModel = new CartModel($conn);
        $this->checkoutModel = new CheckoutModel($conn);
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        file_put_contents('debug.log', "CheckoutController::index called at " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

        // Xử lý giỏ hàng
        $cartItems = [];
        $total = 0;

        if (isset($_GET['product_id']) && isset($_GET['quantity'])) {
            $productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
            $quantity = filter_input(INPUT_GET, 'quantity', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            file_put_contents('debug.log', "Buy now: product_id=$productId, quantity=$quantity\n", FILE_APPEND);

            if ($productId && $quantity) {
                $productModel = new ProductModel($this->conn);
                $product = $productModel->getProductById($productId);

                if ($product && isset($product['quantity']) && $product['quantity'] >= $quantity) {
                    $stmt = $this->conn->prepare("SELECT image FROM images WHERE product_id = ? LIMIT 1");
                    $stmt->execute([$productId]);
                    $image = $stmt->fetch(PDO::FETCH_ASSOC);
                    $productImage = $image['image'] ?? 'default.jpg';

                    $cartItems[] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => floatval($product['price']),
                        'quantity' => intval($quantity),
                        'stock' => $product['quantity'],
                        'image' => $productImage
                    ];
                    $total = floatval($product['price']) * $quantity;
                } else {
                    file_put_contents('debug.log', "Invalid product or insufficient stock for product_id=$productId\n", FILE_APPEND);
                }
            }
        } else {
            $cartItems = $this->cartModel->getCartItems();
            if (!empty($cartItems) && is_array($cartItems)) {
                foreach ($cartItems as $item) {
                    if (isset($item['id'], $item['name'], $item['price'], $item['quantity'], $item['stock'])) {
                        $total += floatval($item['price']) * intval($item['quantity']);
                    }
                }
            }
        }

        file_put_contents('debug.log', "Cart Items: " . print_r($cartItems, true) . "\n", FILE_APPEND);
        file_put_contents('debug.log', "Total before discount: $total\n", FILE_APPEND);

        // Xử lý giảm giá
        $discountedTotal = $total;
        $discountApplied = false;
        $discountMessage = '';
        if (isset($_SESSION['discount']) && !empty($_SESSION['discount'])) {
            $currentDate = date('Y-m-d');
            file_put_contents('debug.log', "Discount session: " . print_r($_SESSION['discount'], true) . "\n", FILE_APPEND);
            if (
                isset($_SESSION['discount']['expiry_date']) &&
                strtotime($currentDate) <= strtotime($_SESSION['discount']['expiry_date']) &&
                isset($_SESSION['discount']['start_date']) &&
                strtotime($currentDate) >= strtotime($_SESSION['discount']['start_date']) &&
                $_SESSION['discount']['is_active'] == 1
            ) {
                $discountApplied = true;
                $discountedTotal = $total * (1 - floatval($_SESSION['discount']['discount_percentage']) / 100);
                $discountMessage = "Mã giảm giá \"{$_SESSION['discount']['name']}\" đã được áp dụng (giảm {$_SESSION['discount']['discount_percentage']}%).";
            } else {
                unset($_SESSION['discount']);
                file_put_contents('debug.log', "Discount invalid (expired, not started, or inactive), unset session\n", FILE_APPEND);
            }
        }

        file_put_contents('debug.log', "Discounted Total: $discountedTotal, Discount Applied: " . ($discountApplied ? 'true' : 'false') . "\n", FILE_APPEND);

        // Lấy thông tin người dùng
        $userInfo = [
            'full_name' => '',
            'email' => '',
            'phone' => '',
            'address' => '',
            'note' => ''
        ];
        if (isset($_SESSION['user'])) {
            $userInfo = [
                'full_name' => $this->getUserFullName(),
                'email' => $_SESSION['user']['email'] ?? '',
                'phone' => $_SESSION['user']['phone'] ?? '',
                'address' => $_SESSION['user']['address'] ?? '',
                'note' => ''
            ];
        }

        $imageBasePath = '/BTL_Nhom2/assets/img/';
        $pageTitle = "Thanh toán - Fresh Garden";
        require 'views/checkout/index.php';
    }

    // Hàm lấy tên đầy đủ của người dùng
    private function getUserFullName() {
        if (!isset($_SESSION['user'])) {
            return '';
        }

        $possibleKeys = ['name', 'full_name', 'username', 'display_name', 'first_name', 'last_name'];
        foreach ($possibleKeys as $key) {
            if (isset($_SESSION['user'][$key]) && !empty($_SESSION['user'][$key])) {
                return filter_var($_SESSION['user'][$key], FILTER_SANITIZE_STRING);
            }
        }

        if (isset($_SESSION['user']['first_name'], $_SESSION['user']['last_name'])) {
            return filter_var(trim($_SESSION['user']['first_name'] . ' ' . $_SESSION['user']['last_name']), FILTER_SANITIZE_STRING);
        }

        return '';
    }

    public function process() {
        // Xóa tất cả output buffers nếu có
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        // Bắt đầu output buffering mới
        ob_start();
        
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Phương thức không được hỗ trợ']);
            exit;
        }

        $serverTime = date('Y-m-d H:i:s');
        file_put_contents('debug.log', "CheckoutController::process called at $serverTime\n", FILE_APPEND);

        $input = file_get_contents('php://input');
        file_put_contents('debug.log', "Raw input: $input\n", FILE_APPEND);
        $data = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Dữ liệu JSON không hợp lệ: ' . json_last_error_msg()]);
            exit;
        }

        file_put_contents('debug.log', "Parsed input: " . json_encode($data) . "\n", FILE_APPEND);

        $userId = isset($_SESSION['user']['id']) ? intval($_SESSION['user']['id']) : null;

        $name = filter_var($data['full-name'] ?? (isset($_SESSION['user']) ? $this->getUserFullName() : ''), FILTER_SANITIZE_STRING);
        $email = filter_var($data['email'] ?? (isset($_SESSION['user']) ? $_SESSION['user']['email'] : ''), FILTER_SANITIZE_EMAIL);
        $phone = filter_var($data['phone'] ?? (isset($_SESSION['user']) ? $_SESSION['user']['phone'] : ''), FILTER_SANITIZE_STRING);
        $address = filter_var($data['address'] ?? (isset($_SESSION['user']) ? $_SESSION['user']['address'] : ''), FILTER_SANITIZE_STRING);
        $note = filter_var($data['note'] ?? '', FILTER_SANITIZE_STRING);
        $paymentCode = filter_var($data['payment-method'] ?? '', FILTER_SANITIZE_STRING);

        file_put_contents('debug.log', "Received data - name: $name, email: $email, phone: $phone, address: $address, paymentCode: $paymentCode\n", FILE_APPEND);

        if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($paymentCode)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin bắt buộc']);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email không hợp lệ']);
            exit;
        }
        if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Số điện thoại không hợp lệ']);
            exit;
        }

        $cartItems = [];
        if (isset($data['product_id']) && isset($data['quantity'])) {
            $productId = filter_var($data['product_id'], FILTER_VALIDATE_INT);
            $quantity = filter_var($data['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($productId && $quantity) {
                $productModel = new ProductModel($this->conn);
                $product = $productModel->getProductById($productId);
                if ($product && isset($product['quantity']) && $product['quantity'] >= $quantity) {
                    $stmt = $this->conn->prepare("SELECT image FROM images WHERE product_id = ? LIMIT 1");
                    $stmt->execute([$productId]);
                    $image = $stmt->fetch(PDO::FETCH_ASSOC);
                    $productImage = $image['image'] ?? 'default.jpg';

                    $cartItems[] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => floatval($product['price']),
                        'quantity' => intval($quantity),
                        'stock' => $product['quantity'],
                        'image' => $productImage
                    ];
                } else {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ hoặc không đủ số lượng']);
                    exit;
                }
            }
        } else {
            $cartItems = $this->cartModel->getCartItems();
        }

        file_put_contents('debug.log', "Cart Items in process: " . print_r($cartItems, true) . "\n", FILE_APPEND);
        if (empty($cartItems) || !is_array($cartItems)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Giỏ hàng trống hoặc không hợp lệ']);
            exit;
        }

        $total = 0;
        foreach ($cartItems as $item) {
            if (isset($item['price'], $item['quantity']) && is_numeric($item['price']) && is_numeric($item['quantity'])) {
                $total += floatval($item['price']) * intval($item['quantity']);
            }
        }

        $discountedTotal = $total;
        $discountApplied = false;
        if (isset($_SESSION['discount']) && !empty($_SESSION['discount'])) {
            $currentDate = date('Y-m-d');
            if (
                isset($_SESSION['discount']['expiry_date']) &&
                strtotime($currentDate) <= strtotime($_SESSION['discount']['expiry_date']) &&
                isset($_SESSION['discount']['start_date']) &&
                strtotime($currentDate) >= strtotime($_SESSION['discount']['start_date']) &&
                $_SESSION['discount']['is_active'] == 1
            ) {
                $discountApplied = true;
                $discountedTotal = $total * (1 - floatval($_SESSION['discount']['discount_percentage']) / 100);
            } else {
                unset($_SESSION['discount']);
                file_put_contents('debug.log', "Discount invalid, unset session\n", FILE_APPEND);
            }
        }
        file_put_contents('debug.log', "Total: $total, Discounted Total: $discountedTotal in process\n", FILE_APPEND);

        $validPayments = ['PayOS', 'Tiền mặt'];
        if (!in_array($paymentCode, $validPayments)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Phương thức thanh toán không hợp lệ: ' . htmlspecialchars($paymentCode)]);
            exit;
        }

        try {
            $orderId = $this->checkoutModel->saveOrder($userId, $name, $email, $phone, $address, $note, $paymentCode, $discountedTotal, $cartItems);
            file_put_contents('debug.log', "Order ID: $orderId\n", FILE_APPEND);

            $userData = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'note' => $note
            ];

            $emailContent = $this->generateEmailContent($orderId, $userData, $cartItems, $total, $discountedTotal, $paymentCode);
            $emailSent = $this->sendOrderConfirmationEmail($email, $name, $emailContent, $orderId);
            if (!$emailSent) {
                file_put_contents('debug.log', "Failed to send confirmation email for Order ID: $orderId\n", FILE_APPEND);
            } else {
                file_put_contents('debug.log', "Email sent successfully for Order ID: $orderId\n", FILE_APPEND);
            }

            if ($paymentCode === 'PayOS') {
                // === THANH TOÁN PAYOS ===
                // Tạo payment link từ PayOS API
                $payosController = new PayOSController($this->conn);
                
                $buyerInfo = [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address
                ];
                
                $paymentLink = $payosController->createPaymentLink(
                    $orderId, 
                    $discountedTotal, 
                    "DH{$orderId}",  // PayOS limit: max 25 chars
                    $buyerInfo
                );
                
                if (!$paymentLink['success']) {
                    http_response_code(500);
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Lỗi khi tạo link thanh toán: ' . $paymentLink['message']
                    ]);
                    return;
                }
                
                file_put_contents('debug.log', "Generated PayOS link for Order ID: $orderId\n", FILE_APPEND);
                
                // Trả về payment URL để redirect
                echo json_encode([
                    'success' => true,
                    'payment_method' => 'PayOS',
                    'redirect' => $paymentLink['payment_url']
                ]);
            } else {
                // COD payment
                foreach ($cartItems as $item) {
                    if (isset($item['id'], $item['quantity']) && is_numeric($item['id']) && is_numeric($item['quantity'])) {
                        $this->cartModel->updateStockQuantity($item['id'], $item['quantity']);
                    }
                }
                unset($_SESSION['cart']);
                unset($_SESSION['discount']);
                file_put_contents('debug.log', "Cart cleared after successful COD payment for Order ID: $orderId\n", FILE_APPEND);

                $_SESSION['cod_data'] = [
                    'success' => true,
                    'message' => 'Đặt hàng thành công! Đơn hàng sẽ được giao đến bạn.',
                    'order_id' => $orderId,
                    'amount' => $discountedTotal
                ];
                echo json_encode([
                    'success' => true,
                    'redirect' => "/BTL_Nhom2/index.php?controller=checkout&action=cod_return"
                ]);
            }
        } catch (Exception $e) {
            error_log("Error processing order: " . $e->getMessage());
            file_put_contents('debug.log', "Error processing order: " . $e->getMessage() . "\n", FILE_APPEND);
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Lỗi khi xử lý đơn hàng: ' . htmlspecialchars($e->getMessage())]);
        }
        exit;
    }

    /**
     * Xử lý return URL từ PayOS (sau khi người dùng thanh toán)
     */
    public function payos_return() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        $queryParams = $_GET;
        
        if (!$orderId) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }
        
        $payosController = new PayOSController($this->conn);
        $result = $payosController->handleReturn($orderId, $queryParams);
        
        if (isset($result['redirect'])) {
            header('Location: ' . $result['redirect']);
            exit;
        }
        
        // Fallback
        header('Location: /BTL_Nhom2/index.php');
        exit;
    }
    
    /**
     * Trang chờ xử lý thanh toán (khi webhook chưa đến)
     */
    public function payos_processing() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        
        if (!$orderId) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }
        
        // Kiểm tra trạng thái trong database
        $order = $this->checkoutModel->getOrderById($orderId);
        
        if (!$order) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }
        
        // Nếu webhook đã cập nhật => redirect success
        if ($order['payment_status'] === 'Đã thanh toán') {
            header('Location: /BTL_Nhom2/index.php?controller=checkout&action=payos_success&order_id=' . $orderId);
            exit;
        }
        
        // Hiển thị trang chờ
        $data = [
            'order_id' => $orderId,
            'message' => 'Đang xử lý thanh toán...'
        ];
        
        require_once 'views/checkout/payos_processing.php';
    }
    
    /**
     * Trang thanh toán thành công (sau khi webhook cập nhật)
     */
    public function payos_success() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        
        if (!$orderId) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }
        
        // Lấy thông tin đơn hàng
        $order = $this->checkoutModel->getOrderById($orderId);
        
        if (!$order) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }
        
        // Cập nhật stock và xóa cart
        $orderItems = $this->checkoutModel->getOrderItems($orderId);
        foreach ($orderItems as $item) {
            if (isset($item['product_id'], $item['quantity'])) {
                $this->cartModel->updateStockQuantity($item['product_id'], $item['quantity']);
            }
        }
        
        // Xóa cart và session
        unset($_SESSION['cart']);
        unset($_SESSION['discount']);
        
        // Gửi email xác nhận
        $userData = [
            'name' => $order['name'] ?? 'Khách hàng',
            'email' => $order['email'] ?? '',
            'phone' => $order['phone'] ?? '',
            'address' => $order['address'] ?? '',
            'note' => $order['note'] ?? ''
        ];
        
        $total = 0;
        foreach ($orderItems as $item) {
            if (isset($item['price'], $item['quantity']) && is_numeric($item['price']) && is_numeric($item['quantity'])) {
                $total += floatval($item['price']) * intval($item['quantity']);
            }
        }
        
        if (!empty($userData['email']) && filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            $emailContent = $this->generateEmailContent($orderId, $userData, $orderItems, $total, $order['total_price'], 'PayOS');
            $this->sendOrderConfirmationEmail($userData['email'], $userData['name'], $emailContent, $orderId);
        }
        
        file_put_contents('debug.log', "PayOS payment success for Order ID: $orderId\n", FILE_APPEND);
        
        // Hiển thị trang success
        $data = [
            'success' => true,
            'message' => 'Thanh toán thành công!',
            'order_id' => $orderId,
            'amount' => $order['total_price']
        ];
        
        require_once 'views/checkout/payos_success.php';
    }
    
    /**
     * Trang hủy thanh toán
     */
    public function payos_cancel() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        
        $data = [
            'success' => false,
            'message' => 'Bạn đã hủy thanh toán',
            'order_id' => $orderId ?? 'N/A'
        ];
        
        require_once 'views/checkout/payos_cancel.php';
    }
    
    /**
     * AJAX endpoint để kiểm tra trạng thái thanh toán (dùng cho processing page)
     * - Kiểm tra database trước
     * - Nếu chưa thanh toán, check từ PayOS API (fallback cho localhost khi webhook không hoạt động)
     */
    public function check_payment_status() {
        // Clear all output buffers to prevent HTML leakage
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
            
            if (!$orderId) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Thiếu mã đơn hàng']);
                exit;
            }
            
            $order = $this->checkoutModel->getOrderById($orderId);
            
            if (!$order) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng']);
                exit;
            }
            
            // Nếu đã thanh toán trong database, trả về ngay
            if ($order['payment_status'] === 'Đã thanh toán') {
                echo json_encode([
                    'success' => true,
                    'payment_status' => 'Đã thanh toán',
                    'status' => $order['status'] ?? 'Chờ xác nhận'
                ]);
                exit;
            }
            
            // Nếu là PayOS và chưa thanh toán, check từ PayOS API
            if ($order['payment'] === 'PayOS' && !empty($order['payos_order_code'])) {
                $payosController = new PayOSController($this->conn);
                $paymentInfo = $payosController->getPaymentInfo($order['payos_order_code']);
                
                if ($paymentInfo['success'] && isset($paymentInfo['data'])) {
                    $payosStatus = $paymentInfo['data']['status'] ?? '';
                    
                    // Nếu PayOS xác nhận đã thanh toán, cập nhật database
                    if ($payosStatus === 'PAID') {
                        $this->checkoutModel->updatePaymentStatus($orderId, 'Đã thanh toán');
                        $this->checkoutModel->updateOrderStatus($orderId, 'Đã xác nhận');
                        
                        // Lưu transaction ID nếu có
                        if (!empty($paymentInfo['data']['transactions'][0]['transactionDateTime'])) {
                            $this->checkoutModel->updatePayOSTransaction(
                                $orderId,
                                $paymentInfo['data']['transactions'][0]['reference'] ?? null
                            );
                        }
                        
                        error_log("Order #{$orderId}: PayOS status updated from API (PAID)");
                        
                        echo json_encode([
                            'success' => true,
                            'payment_status' => 'Đã thanh toán',
                            'status' => 'Đã xác nhận',
                            'updated_from_api' => true
                        ]);
                        exit;
                    }
                    
                    // Nếu bị hủy
                    if ($payosStatus === 'CANCELLED') {
                        $this->checkoutModel->updatePaymentStatus($orderId, 'Thất bại');
                        
                        echo json_encode([
                            'success' => true,
                            'payment_status' => 'Thất bại',
                            'status' => $order['status'],
                            'updated_from_api' => true
                        ]);
                        exit;
                    }
                }
            }
            
            // Trả về trạng thái hiện tại từ database
            echo json_encode([
                'success' => true,
                'payment_status' => $order['payment_status'] ?? 'Chờ thanh toán',
                'status' => $order['status'] ?? 'Chờ xác nhận'
            ]);
            exit;
            
        } catch (Exception $e) {
            error_log('check_payment_status error: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false, 
                'message' => 'Lỗi kiểm tra trạng thái: ' . $e->getMessage()
            ]);
            exit;
        }
    }



    public function cod_return() {
        $data = $_SESSION['cod_data'] ?? [
            'success' => false,
            'message' => 'Không tìm thấy thông tin đơn hàng.',
            'order_id' => 'N/A',
            'amount' => 0
        ];

        $orderId = filter_var($data['order_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
        if ($orderId !== null && $data['success']) {
            try {
                $order = $this->checkoutModel->getOrderById($orderId);
                if (!$order || !is_array($order)) {
                    file_put_contents('debug.log', "Error: Order ID $orderId not found in cod_return\n", FILE_APPEND);
                    $data['message'] = 'Lỗi: Không tìm thấy đơn hàng';
                } else {
                    $this->checkoutModel->updateOrderStatus($orderId, 'Chờ xác nhận');
                    file_put_contents('debug.log', "Order status updated to 'Chờ xác nhận' for Order ID: $orderId\n", FILE_APPEND);

                    $userData = [
                        'name' => $order['name'] ?? 'Khách hàng',
                        'email' => $order['email'] ?? '',
                        'phone' => $order['phone'] ?? '',
                        'address' => $order['address'] ?? '',
                        'note' => $order['note'] ?? ''
                    ];
                    $orderItems = $this->checkoutModel->getOrderItems($orderId);
                    $total = 0;
                    foreach ($orderItems as $item) {
                        if (
                            isset($item['price'], $item['quantity']) &&
                            is_numeric($item['price']) &&
                            is_numeric($item['quantity']) &&
                            $item['price'] >= 0 &&
                            $item['quantity'] > 0
                        ) {
                            $total += floatval($item['price']) * intval($item['quantity']);
                        }
                    }
                    if (!empty($userData['email']) && filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
                        $emailContent = $this->generateEmailContent($orderId, $userData, $orderItems, $total, $data['amount'], 'Tiền mặt');
                        $emailSent = $this->sendOrderConfirmationEmail($userData['email'], $userData['name'], $emailContent, $orderId);
                        if (!$emailSent) {
                            file_put_contents('debug.log', "Failed to send confirmation email for COD Order ID: $orderId\n", FILE_APPEND);
                        } else {
                            file_put_contents('debug.log', "Email sent successfully for COD Order ID: $orderId\n", FILE_APPEND);
                        }
                    }
                }
            } catch (Exception $e) {
                file_put_contents('debug.log', "Error in cod_return: " . $e->getMessage() . "\n", FILE_APPEND);
                $data['success'] = false;
                $data['message'] = 'Lỗi khi xử lý đơn hàng: ' . htmlspecialchars($e->getMessage());
            }
        } else {
            file_put_contents('debug.log', "Invalid or failed order in cod_return: " . json_encode($data) . "\n", FILE_APPEND);
        }

        unset($_SESSION['cod_data']);
        require_once 'views/checkout/cod_return.php';
    }

    public function success() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_SANITIZE_STRING);
        if ($orderId) {
            require_once 'views/success.php';
        } else {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Thiếu mã đơn hàng']);
        }
    }

    private function generateEmailContent($orderId, $userData, $cartItems, $total, $discountedTotal, $paymentMethod) {
        $content = "<h2>Xác nhận đơn hàng #{$orderId}</h2>";
        $content .= "<p>Kính gửi " . htmlspecialchars($userData['name']) . ",</p>";
        $content .= "<p>Cảm ơn bạn đã đặt hàng tại Happy Fresh. Dưới đây là chi tiết đơn hàng của bạn:</p>";
        $content .= "<h3>Thông tin khách hàng</h3>";
        $content .= "<p>Họ tên: " . htmlspecialchars($userData['name']) . "</p>";
        $content .= "<p>Email: " . htmlspecialchars($userData['email']) . "</p>";
        $content .= "<p>Số điện thoại: " . htmlspecialchars($userData['phone']) . "</p>";
        $content .= "<p>Địa chỉ: " . htmlspecialchars($userData['address']) . "</p>";
        if (!empty($userData['note'])) {
            $content .= "<p>Ghi chú: " . htmlspecialchars($userData['note']) . "</p>";
        }
        $content .= "<h3>Chi tiết đơn hàng</h3>";
        $content .= "<ul>";
        foreach ($cartItems as $item) {
            $price = isset($item['price']) && is_numeric($item['price']) ? number_format(floatval($item['price'])) : 'N/A';
            $quantity = isset($item['quantity']) && is_numeric($item['quantity']) ? intval($item['quantity']) : 'N/A';
            $name = isset($item['name']) ? htmlspecialchars($item['name']) : 'Sản phẩm không xác định';
            $content .= "<li>{$name} x {$quantity} - {$price}đ</li>";
        }
        $content .= "</ul>";
        $content .= "<p>Tổng tiền: " . number_format($total) . "đ</p>";
        if ($total != $discountedTotal) {
            $content .= "<p>Ưu đãi: " . number_format($total - $discountedTotal) . "đ</p>";
        }
        $content .= "<p>Thành tiền: " . number_format($discountedTotal) . "đ</p>";
        $content .= "<p>Phương thức thanh toán: " . htmlspecialchars($paymentMethod) . "</p>";
        $content .= "<p>Trân trọng,<br>Happy Fresh </p>";

        return $content;
    }

    private function sendOrderConfirmationEmail($recipientEmail, $recipientName, $content, $orderId) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'Huyencham10042k4@gmail.com';
            $mail->Password = 'pcsz nxeo wuen qnto';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->CharSet = 'UTF-8';
            $mail->setFrom('Huyencham10042k4@gmail.com', 'Happy Fresh ');
            $mail->addAddress($recipientEmail, $recipientName);
            $mail->addReplyTo('Huyencham10042k4@gmail.com', 'Happy Fresh ');

            $mail->isHTML(true);
            $mail->Subject = "Xác nhận đơn hàng #{$orderId} - Happy Fresh ";
            $mail->Body = $content;
            $mail->AltBody = strip_tags($content);

            $mail->send();
            file_put_contents('debug.log', "Email sent to {$recipientEmail} for Order ID: {$orderId}\n", FILE_APPEND);
            return true;
        } catch (Exception $e) {
            file_put_contents('debug.log', "Failed to send email to {$recipientEmail} for Order ID: {$orderId}: {$mail->ErrorInfo}\n", FILE_APPEND);
            return false;
        }
    }
}
?>