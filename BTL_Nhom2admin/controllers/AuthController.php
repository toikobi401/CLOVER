<?php
require_once 'models/AdminModels.php';

class AuthController {
    private $adminModel;

    public function __construct() {
        $this->adminModel = new AdminModels();
    }

    public function login() {
        global $content;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $admin = $this->adminModel->login($email, $password);
            if ($admin) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name']; // Lưu tên admin
                header('Location: ' . BASE_PATH . '/dashboard');
                exit;
            } else {
                $error = "Email hoặc mật khẩu không đúng.";
            }
        }

        // Gán nội dung cho view
        $content = 'views/auth/login.php';
        if (isset($error)) {
            $data = ['error' => $error];
            extract($data);
        }
        include 'views/layouts/main.php';
    }

    public function logout() {
        // Hủy session
        if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION)) {
            $_SESSION = [];
            session_destroy();
            session_start();
            session_regenerate_id(true);
        }

        // Đảm bảo không có output trước khi redirect
        if (!headers_sent()) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        } else {
            // Fallback bằng JavaScript nếu header đã gửi
            echo '<script>window.location.href="' . BASE_PATH . '/login";</script>';
            echo '<noscript><meta http-equiv="refresh" content="0;url=' . BASE_PATH . '/login"></noscript>';
            exit;
        }
    }
}
?>