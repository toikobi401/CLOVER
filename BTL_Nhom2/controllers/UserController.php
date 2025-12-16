<?php
require_once 'vendor/autoload.php'; // Thay cho các dòng require_once thủ công
require_once 'models/UserModel.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
class UserController {
    private $userModel;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new UserModel($conn);
    }

    public function login() {
        $pageTitle = "Đăng nhập - Happy Fresh";
        include_once 'views/user/login.php';
    }

    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->login($email, $password);
            if ($user) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'full_name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => $user['phone'],
                    'address' => $user['address'],
                    'status' => (int)$user['status']
                ];
                if (isset($_COOKIE['user_cart_' . $user['id']])) {
                    $savedCart = json_decode($_COOKIE['user_cart_' . $user['id']], true);
                    if (is_array($savedCart)) {
                        $_SESSION['cart'] = $savedCart;
                    }
                }
                $_SESSION['success_message'] = "Đăng nhập thành công!";
                header("Location: /BTL_Nhom2/index.php");
                exit();
            } else {
                $error = "Email hoặc mật khẩu không đúng!";
                $pageTitle = "Đăng nhập - Happy Fresh";
                include_once 'views/user/login.php';
            }
        }
    }

    public function register() {
        $pageTitle = "Đăng ký - Happy Fresh";
        include_once 'views/user/register.php';
    }

    public function handleRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($password !== $confirmPassword) {
                $error = "Mật khẩu không khớp!";
                $pageTitle = "Đăng ký - Happy Fresh";
                include_once 'views/user/register.php';
                return;
            }

            $result = $this->userModel->register($name, $email, $phone, $address, $password);
            if ($result) {
                $_SESSION['user'] = [
                    'id' => $result['id'],
                    'full_name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'status' => 1
                ];
                header("Location: /BTL_Nhom2/index.php");
                exit();
            } else {
                $error = "Có lỗi xảy ra khi đăng ký. Vui lòng thử lại.";
                $pageTitle = "Đăng ký - Happy Fresh";
                include_once 'views/user/register.php';
            }
        }
    }

    public function profile() {
        $pageTitle = "Thông tin cá nhân - Happy Fresh";
        include_once 'views/user/profile.php';
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            if (empty($name) || empty($email)) {
                $error = "Họ tên và email không được để trống!";
                $pageTitle = "Thông tin cá nhân - Happy Fresh";
                include_once 'views/user/profile.php';
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email không hợp lệ!";
                $pageTitle = "Thông tin cá nhân - Happy Fresh";
                include_once 'views/user/profile.php';
                return;
            }

            $result = $this->userModel->updateUser($_SESSION['user']['id'], $name, $email, $phone, $address);
            if ($result) {
                $_SESSION['user']['full_name'] = $name;
                $_SESSION['user']['email'] = $email;
                $_SESSION['user']['phone'] = $phone;
                $_SESSION['user']['address'] = $address;
                $success = "Cập nhật thông tin thành công!";
            } else {
                $error = "Có lỗi xảy ra khi cập nhật. Vui lòng thử lại.";
            }
            $pageTitle = "Thông tin cá nhân - Happy Fresh";
            include_once 'views/user/profile.php';
        }
    }

    public function orders() {
        $pageTitle = "Lịch sử đơn hàng - Happy Fresh";
        $orders = $this->userModel->getOrders($_SESSION['user']['id']);
        include_once 'views/user/history.php';
    }

    public function orderDetails() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        if (!$orderId) {
            header("Location: /BTL_Nhom2/index.php?controller=user&action=orders");
            exit();
        }

        $order = $this->userModel->getOrderById($orderId, $_SESSION['user']['id']);
        if (!$order) {
            header("Location: /BTL_Nhom2/index.php?controller=user&action=orders");
            exit();
        }

        $orderDetails = $this->userModel->getOrderDetails($orderId);
        $pageTitle = "Chi tiết đơn hàng - Happy Fresh";
        include_once 'views/user/order_details.php';
    }

    public function cancelOrder() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        if (!$orderId) {
            header("Location: /BTL_Nhom2/index.php?controller=user&action=orders");
            exit();
        }

        $result = $this->userModel->updateOrderStatus($orderId, 'Hủy đơn', $_SESSION['user']['id']);
        if ($result) {
            $_SESSION['success_message'] = "Hủy đơn hàng thành công!";
        } else {
            $_SESSION['error_message'] = "Không thể hủy đơn hàng.";
        }
        header("Location: /BTL_Nhom2/index.php?controller=user&action=orders");
        exit();
    }

    public function completeOrder() {
        $orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
        if (!$orderId) {
            header("Location: /BTL_Nhom2/index.php?controller=user&action=orders");
            exit();
        }

        $result = $this->userModel->updateOrderStatus($orderId, 'Đã giao', $_SESSION['user']['id']);
        if ($result) {
            $_SESSION['success_message'] = "Cập nhật trạng thái đơn hàng thành công!";
        } else {
            $_SESSION['error_message'] = "Không thể cập nhật trạng thái đơn hàng.";
        }
        header("Location: /BTL_Nhom2/index.php?controller=user&action=orders");
        exit();
    }

    public function logout() {
        unset($_SESSION['cart']);
        unset($_SESSION['user']);
        if (isset($_SESSION['user']['id'])) {
            setcookie('user_cart_' . $_SESSION['user']['id'], '', time() - 3600, '/');
        }
        header("Location: /BTL_Nhom2/index.php");
        exit();
    }

    // Hiển thị form quên mật khẩu
    public function forgotPassword() {
        $pageTitle = "Quên Mật Khẩu - Happy Fresh";
        include_once 'views/user/forgot_password.php';
    }

    // Xử lý yêu cầu quên mật khẩu
    public function handleForgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

            // Kiểm tra email tồn tại
            $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() === 0) {
                $error = "Email không tồn tại.";
                $pageTitle = "Quên Mật Khẩu - Happy Fresh";
                include_once 'views/user/forgot_password.php';
                return;
            }

           // Lấy tên người dùng từ email
            $user = $this->userModel->getUserByEmail($email);
            // Trích xuất giá trị 'name' từ mảng, hoặc dùng giá trị mặc định nếu không tìm thấy
            $username = isset($user['name']) ? $user['name'] : 'Khách hàng';

            // Tạo token và thời gian hết hạn
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Cập nhật token và expires vào bảng users
            $stmt = $this->conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
            $stmt->execute([$token, $expires, $email]);

            // Gửi email chứa liên kết đặt lại
            $resetLink = "http://localhost/BTL_Nhom2/index.php?controller=user&action=resetPassword&token=" . $token;
            $this->sendResetEmail($email, $resetLink, $username);
 
            $success = "Một email chứa liên kết đặt lại mật khẩu đã được gửi đến $email.";
            $pageTitle = "Quên Mật Khẩu - Happy Fresh";
            include_once 'views/user/forgot_password.php';
        }
    }

    // Hiển thị form đặt lại mật khẩu
    public function resetPassword() {
        $token = filter_input(INPUT_GET, 'token', FILTER_SANITIZE_STRING);
        if (!$token) {
            $error = "Liên kết không hợp lệ.";
            $pageTitle = "Đặt Lại Mật Khẩu - Happy Fresh";
            include_once 'views/user/reset_password.php';
            return;
        }

        // Kiểm tra token
        $stmt = $this->conn->prepare("SELECT email, reset_expires FROM users WHERE reset_token = ?");
        $stmt->execute([$token]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result || strtotime($result['reset_expires']) < time()) {
            $error = "Liên kết đã hết hạn hoặc không hợp lệ.";
            $pageTitle = "Đặt Lại Mật Khẩu - Happy Fresh";
            include_once 'views/user/reset_password.php';
            return;
        }

        $pageTitle = "Đặt Lại Mật Khẩu - Happy Fresh";
        include_once 'views/user/reset_password.php';
    }

    // Xử lý đặt lại mật khẩu
    public function handleResetPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = filter_input(INPUT_POST, 'token', FILTER_SANITIZE_STRING);
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Kiểm tra token
            $stmt = $this->conn->prepare("SELECT email, reset_expires FROM users WHERE reset_token = ?");
            $stmt->execute([$token]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result || strtotime($result['reset_expires']) < time()) {
                $error = "Liên kết đã hết hạn hoặc không hợp lệ.";
                $pageTitle = "Đặt Lại Mật Khẩu - Happy Fresh";
                include_once 'views/user/reset_password.php';
                return;
            }

            // Kiểm tra mật khẩu
            if ($password !== $confirm_password) {
                $error = "Mật khẩu xác nhận không khớp.";
                $pageTitle = "Đặt Lại Mật Khẩu - Happy Fresh";
                include_once 'views/user/reset_password.php';
                return;
            }

            // Cập nhật mật khẩu và xóa token
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
            $stmt->execute([$hashedPassword, $token]);

            $success = "Mật khẩu đã được đặt lại thành công.";
            $pageTitle = "Đặt Lại Mật Khẩu - Happy Fresh";
            include_once 'views/user/reset_password.php';
        }
    }

    // Gửi email đặt lại mật khẩu
    private function sendResetEmail($email, $resetLink,$username) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mainguyen29012004@gmail.com'; // Thay bằng email của bạn
            $mail->Password = 'lzuc jxem trqt zvaf'; // Thay bằng mật khẩu ứng dụng
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';


            $mail->setFrom('mainguyen29012004@gmail.com', 'Happy Fresh');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Lấy Lại Mật Khẩu - Happy Fresh';
            $mail->Body = "Chào $username,<br><br>Click vào <a href='$resetLink'>đây</a> để đặt lại mật khẩu:<br><br>Liên kết này có hiệu lực trong 1 giờ.<br><br>Trân trọng,<br>Happy Fresh";
           

            $mail->send();
        } catch (Exception $e) {
            error_log("Gửi email thất bại: {$mail->ErrorInfo}");
        }
    }
}
?>