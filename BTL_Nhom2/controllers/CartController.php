<?php
require_once 'models/CartModel.php';

class CartController {
    private $cartModel;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->cartModel = new CartModel($conn);
        if (ob_get_length() > 0) {
            ob_clean();
        }
    }

    public function index() {
        $cartItems = $this->cartModel->getCartItems();
        error_log('Cart items trong controller: ' . print_r($cartItems, true));
        error_log('Session cart trong controller: ' . print_r($_SESSION['cart'] ?? [], true));

        $total = 0;
        if (!empty($cartItems) && is_array($cartItems)) {
            foreach ($cartItems as $item) {
                if (isset($item['id'], $item['name'], $item['price'], $item['quantity'], $item['stock'])) {
                    $total += $item['price'] * $item['quantity'];
                } else {
                    error_log('Mục giỏ hàng không hợp lệ: ' . print_r($item, true));
                }
            }
        }

        $discountedTotal = $total;
        $discountApplied = false;
        $discountMessage = '';
        $discountCode = $_SESSION['discount']['name'] ?? '';

        if (isset($_SESSION['discount']) && !empty($_SESSION['discount'])) {
            $currentDate = date('Y-m-d');
            if (
                isset($_SESSION['discount']['name'], $_SESSION['discount']['discount_percentage'], 
                      $_SESSION['discount']['start_date'], $_SESSION['discount']['expiry_date'], 
                      $_SESSION['discount']['is_active']) &&
                strtotime($currentDate) >= strtotime($_SESSION['discount']['start_date']) &&
                strtotime($currentDate) <= strtotime($_SESSION['discount']['expiry_date']) &&
                $_SESSION['discount']['is_active'] == 1
            ) {
                $discountApplied = true;
                $discountedTotal = $total * (1 - $_SESSION['discount']['discount_percentage'] / 100);
                $discountMessage = "Mã giảm giá \"{$_SESSION['discount']['name']}\" đã được áp dụng (giảm {$_SESSION['discount']['discount_percentage']}%).";
            } else {
                unset($_SESSION['discount']);
                error_log('Mã giảm giá không hợp lệ hoặc đã hết hạn, xóa session discount');
            }
        }

        $notification = $_SESSION['notification'] ?? null;
        if ($notification) {
            $notificationType = $notification['type'];
            $notificationMessage = $notification['message'];
            unset($_SESSION['notification']);
        }

        $imageBasePath = '/BTL_Nhom2/assets/img/';
        $pageTitle = "Giỏ hàng - Happy Fresh";
        include 'views/cart/index.php';
    }

    private function sendJsonResponse($success, $message, $data = []) {
        header('Content-Type: application/json');
        echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
        exit();
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
            error_log("Invalid add request: " . print_r($_POST, true));
            $this->sendJsonResponse(false, 'Yêu cầu không hợp lệ.');
            return;
        }

        $productId = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);
        $quantity = isset($_POST['quantity']) ? filter_var($_POST['quantity'], FILTER_VALIDATE_INT) : 1;

        if ($productId === false || $quantity < 1) {
            error_log("Invalid input: productId=$productId, quantity=$quantity");
            $this->sendJsonResponse(false, 'ID sản phẩm hoặc số lượng không hợp lệ.');
            return;
        }

        error_log("Attempting to add: productId=$productId, quantity=$quantity");
        $result = $this->cartModel->addToCart($productId, $quantity);
        error_log("addToCart result: " . print_r($result, true));
        error_log("Session cart after add: " . print_r($_SESSION['cart'] ?? [], true));

        if ($result['success'] && isset($_SESSION['user'])) {
            setcookie('user_cart_' . $_SESSION['user']['id'], json_encode($_SESSION['cart'] ?? []), time() + 86400 * 30, '/');
        }

        if ($result['success']) {
            $cartCount = $this->cartModel->getCartCount();
            error_log("Cart count: $cartCount");
            $this->sendJsonResponse(true, $result['message'] ?? 'Thêm sản phẩm thành công.', ['cart_count' => $cartCount]);
        } else {
            $this->sendJsonResponse(false, $result['message'] ?? 'Có lỗi khi thêm sản phẩm.');
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'], $_POST['quantity'])) {
            $this->sendJsonResponse(false, 'Yêu cầu không hợp lệ.');
            return;
        }

        $productId = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'], FILTER_VALIDATE_INT);

        if ($productId === false || $quantity < 1) {
            $this->sendJsonResponse(false, 'ID sản phẩm hoặc số lượng không hợp lệ.');
            return;
        }

        $result = $this->cartModel->updateCart($productId, $quantity);
        if ($result['success'] && isset($_SESSION['user'])) {
            setcookie('user_cart_' . $_SESSION['user']['id'], json_encode($_SESSION['cart'] ?? []), time() + 86400 * 30, '/');
        }
        $cartCount = $this->cartModel->getCartCount();
        $this->sendJsonResponse(
            $result['success'],
            $result['message'] ?? ($result['success'] ? 'Cập nhật giỏ hàng thành công.' : 'Có lỗi khi cập nhật giỏ hàng.'),
            ['cart_count' => $cartCount]
        );
    }

    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
            error_log("Invalid remove request: " . print_r($_POST, true));
            $this->sendJsonResponse(false, 'Yêu cầu không hợp lệ.');
            return;
        }

        $productId = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);

        if ($productId === false) {
            error_log("Invalid productId for remove: $productId");
            $this->sendJsonResponse(false, 'ID sản phẩm không hợp lệ.');
            return;
        }

        error_log("Attempting to remove: productId=$productId");
        $result = $this->cartModel->removeFromCart($productId);
        error_log("removeFromCart result: " . print_r($result, true));
        error_log("Session cart after remove: " . print_r($_SESSION['cart'] ?? [], true));

        if ($result['success'] && isset($_SESSION['user'])) {
            setcookie('user_cart_' . $_SESSION['user']['id'], json_encode($_SESSION['cart'] ?? []), time() + 86400 * 30, '/');
        }

        $cartCount = $this->cartModel->getCartCount();
        error_log("Cart count: $cartCount");

        $this->sendJsonResponse(
            $result['success'],
            $result['message'] ?? ($result['success'] ? 'Xóa sản phẩm thành công.' : 'Có lỗi khi xóa sản phẩm.'),
            ['cart_count' => $cartCount]
        );
    }
}
?>