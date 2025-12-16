<?php
/**
 * ========================================================================
 * VIETQR PAYMENT CONTROLLER
 * ========================================================================
 * Xử lý thanh toán qua VietQR - Chuyển khoản ngân hàng bằng QR Code
 * 
 * TÍNH NĂNG:
 * - Tạo mã QR thanh toán theo chuẩn VietQR
 * - Hiển thị thông tin thanh toán (số tài khoản, số tiền, nội dung)
 * - Kiểm tra trạng thái thanh toán (polling)
 * - Không cần API key hay secret (sử dụng QR code tĩnh)
 * 
 * CẤU HÌNH CẦN THIẾT:
 * - VIETQR_BANK_ID: Mã ngân hàng (VD: 970422 cho MBBank)
 * - VIETQR_ACCOUNT_NO: Số tài khoản nhận tiền
 * - VIETQR_ACCOUNT_NAME: Tên chủ tài khoản
 * - VIETQR_TEMPLATE: Mẫu QR (compact/compact2/qr_only)
 * ========================================================================
 */

// === CẤU HÌNH VIETQR ===
// Load configuration từ file config chung (tránh duplicate constant)
require_once __DIR__ . '/../config/vietqr_config.php';

// Template mặc định cho QR code
if (!defined('VIETQR_TEMPLATE')) {
    define('VIETQR_TEMPLATE', 'compact2');  // Template: compact, compact2, qr_only
}

class VietQRController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    /**
     * Tạo mã QR thanh toán VietQR
     * 
     * @param int $orderId - Mã đơn hàng
     * @param float $amount - Số tiền thanh toán
     * @param string $description - Nội dung chuyển khoản (tối đa 70 ký tự)
     * @return array - Chứa QR URL và thông tin thanh toán
     */
    public function generateQRCode($orderId, $amount, $description = '') {
        try {
            // === Tạo nội dung chuyển khoản duy nhất ===
            // Format: DH[OrderID] (ví dụ: DH12345)
            // PHẢI ngắn gọn (< 70 ký tự) để tránh lỗi
            $transferContent = !empty($description) ? $description : "DH{$orderId}";
            
            // Làm sạch nội dung (chỉ giữ chữ cái, số, khoảng trắng)
            $transferContent = preg_replace('/[^A-Za-z0-9\s]/', '', $transferContent);
            $transferContent = substr($transferContent, 0, 70); // Giới hạn 70 ký tự
            
            // === Tạo URL VietQR API ===
            // API công khai của VietQR (không cần đăng ký)
            // Format: https://img.vietqr.io/image/{BANK_ID}-{ACCOUNT_NO}-{TEMPLATE}.png?amount={AMOUNT}&addInfo={DESCRIPTION}
            
            $qrUrl = sprintf(
                'https://img.vietqr.io/image/%s-%s-%s.png?amount=%d&addInfo=%s&accountName=%s',
                VIETQR_BANK_ID,
                VIETQR_ACCOUNT_NO,
                VIETQR_TEMPLATE,
                intval($amount),  // Số tiền (VND, không có phần thập phân)
                urlencode($transferContent),
                urlencode(VIETQR_ACCOUNT_NAME)
            );
            
            // Log để debug
            error_log("VietQR URL: " . $qrUrl);
            
            return [
                'success' => true,
                'qr_url' => $qrUrl,
                'bank_id' => VIETQR_BANK_ID,
                'account_no' => VIETQR_ACCOUNT_NO,
                'account_name' => VIETQR_ACCOUNT_NAME,
                'amount' => intval($amount),
                'transfer_content' => $transferContent,
                'order_id' => $orderId
            ];
            
        } catch (Exception $e) {
            error_log("VietQR Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Lỗi khi tạo mã QR: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Kiểm tra trạng thái thanh toán
     * 
     * Lưu ý: Vì VietQR là phương thức thụ động (không có webhook),
     * cần kiểm tra thủ công hoặc tích hợp API ngân hàng
     * 
     * @param int $orderId - Mã đơn hàng
     * @return array - Trạng thái thanh toán
     */
    public function checkPaymentStatus($orderId) {
        try {
            // === KIỂM TRA TRONG DATABASE ===
            // Lấy thông tin đơn hàng
            $stmt = $this->conn->prepare("
                SELECT payment_status, payment 
                FROM orders 
                WHERE id = ? AND payment = 'VietQR'
            ");
            $stmt->execute([$orderId]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                return [
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng'
                ];
            }
            
            // === PHƯƠNG PHÁP KIỂM TRA ===
            // Option 1: Kiểm tra thủ công trong admin panel
            // Option 2: Tích hợp API ngân hàng (nếu có)
            // Option 3: Webhook từ ngân hàng (cần đăng ký)
            
            // Hiện tại: Kiểm tra payment_status trong database
            // Admin sẽ cập nhật thủ công sau khi kiểm tra sao kê
            
            if ($order['payment_status'] === 'Đã thanh toán') {
                return [
                    'success' => true,
                    'status' => 'paid',
                    'message' => 'Đã xác nhận thanh toán thành công'
                ];
            } else {
                return [
                    'success' => true,
                    'status' => 'pending',
                    'message' => 'Đang chờ xác nhận thanh toán'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Check Payment Status Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Lỗi khi kiểm tra trạng thái: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Xác nhận thanh toán thành công từ hệ thống polling
     * Cập nhật status='Đã thanh toán (chờ xác nhận)' để Admin kiểm tra
     * 
     * @param int $orderId - Mã đơn hàng
     * @param string $transactionId - Mã giao dịch ngân hàng (tùy chọn)
     * @return array - Kết quả
     */
    public function confirmPayment($orderId, $transactionId = null) {
        try {
            // Cập nhật trạng thái: Hệ thống đã phát hiện thanh toán
            // Nhưng cần Admin xác nhận thủ công trước khi chuyển sang 'Đang giao'
            $stmt = $this->conn->prepare("
                UPDATE orders 
                SET payment_status = 'Đã thanh toán',
                    status = 'Đã thanh toán (chờ xác nhận)',
                    payment_verified_at = NOW(),
                    updated_at = NOW()
                WHERE id = ? AND payment = 'VietQR'
            ");
            $stmt->execute([$orderId]);
            
            // Lưu thông tin giao dịch (nếu có bảng payment_transactions)
            if ($transactionId) {
                try {
                    $stmt = $this->conn->prepare("
                        INSERT INTO payment_transactions 
                        (order_id, transaction_id, payment_method, status, created_at)
                        VALUES (?, ?, 'VietQR', 'success', NOW())
                    ");
                    $stmt->execute([$orderId, $transactionId]);
                } catch (Exception $e) {
                    // Bỏ qua nếu bảng payment_transactions chưa tồn tại
                    error_log("Payment transaction log error (ignored): " . $e->getMessage());
                }
            }
            
            return [
                'success' => true,
                'message' => 'Đã phát hiện thanh toán. Chờ Admin xác nhận!'
            ];
            
        } catch (Exception $e) {
            error_log("Confirm Payment Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Lỗi khi xác nhận thanh toán: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Lấy danh sách ngân hàng hỗ trợ VietQR
     * 
     * @return array - Danh sách ngân hàng
     */
    public function getSupportedBanks() {
        // Danh sách ngân hàng phổ biến hỗ trợ VietQR
        return [
            ['id' => '970415', 'name' => 'Vietinbank', 'shortName' => 'VTB'],
            ['id' => '970422', 'name' => 'MB Bank', 'shortName' => 'MB'],
            ['id' => '970407', 'name' => 'Techcombank', 'shortName' => 'TCB'],
            ['id' => '970436', 'name' => 'Vietcombank', 'shortName' => 'VCB'],
            ['id' => '970418', 'name' => 'BIDV', 'shortName' => 'BIDV'],
            ['id' => '970405', 'name' => 'Agribank', 'shortName' => 'AGB'],
            ['id' => '970403', 'name' => 'Sacombank', 'shortName' => 'SCB'],
            ['id' => '970423', 'name' => 'TPBank', 'shortName' => 'TPB'],
            ['id' => '970432', 'name' => 'VPBank', 'shortName' => 'VPB'],
            ['id' => '970408', 'name' => 'HDBank', 'shortName' => 'HDB']
        ];
    }
}
?>
