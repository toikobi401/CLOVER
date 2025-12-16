<?php
class DiscountController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Áp dụng mã giảm giá
    public function applyDiscount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['notification'] = [
                'type' => 'error',
                'message' => 'Phương thức không hợp lệ.'
            ];
            header('Location: /BTL_Nhom2/index.php?controller=cart');
            exit;
        }

        $discountCode = filter_input(INPUT_POST, 'discount-code', FILTER_SANITIZE_STRING);
        error_log("Áp dụng mã giảm giá: $discountCode");

        if (empty($discountCode)) {
            $_SESSION['notification'] = [
                'type' => 'error',
                'message' => 'Vui lòng nhập mã giảm giá.'
            ];
            header('Location: /BTL_Nhom2/index.php?controller=cart');
            exit;
        }

        try {
            $stmt = $this->conn->prepare("
                SELECT name, discount_percentage, start_date, expiry_date, is_active 
                FROM vouchers 
                WHERE name = ? 
                AND start_date <= CURDATE() 
                AND expiry_date >= CURDATE() 
                AND is_active = 1
            ");
            $stmt->execute([$discountCode]);
            $voucher = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($voucher) {
                $_SESSION['discount'] = [
                    'name' => $voucher['name'],
                    'discount_percentage' => $voucher['discount_percentage'],
                    'start_date' => $voucher['start_date'],
                    'expiry_date' => $voucher['expiry_date'],
                    'is_active' => $voucher['is_active']
                ];
                $_SESSION['notification'] = [
                    'type' => 'success',
                    'message' => "Mã giảm giá \"$discountCode\" đã được áp dụng thành công!"
                ];
                error_log("Mã giảm giá được áp dụng: " . print_r($_SESSION['discount'], true));
            } else {
                unset($_SESSION['discount']);
                $_SESSION['notification'] = [
                    'type' => 'error',
                    'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn.'
                ];
                error_log("Mã giảm giá không hợp lệ hoặc đã hết hạn: $discountCode");
            }
        } catch (Exception $e) {
            error_log("Lỗi khi áp dụng mã giảm giá: " . $e->getMessage());
            $_SESSION['notification'] = [
                'type' => 'error',
                'message' => 'Có lỗi xảy ra khi áp dụng mã giảm giá.'
            ];
        }

        header('Location: /BTL_Nhom2/index.php?controller=cart');
        exit;
    }
}
?>