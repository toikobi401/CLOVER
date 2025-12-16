<?php
/**
 * ========================================================================
 * PAYOS PAYMENT CONTROLLER
 * ========================================================================
 * Xử lý thanh toán qua PayOS API
 * 
 * TÍNH NĂNG:
 * - Tạo payment link từ PayOS API
 * - Redirect người dùng đến cổng thanh toán PayOS
 * - Xử lý callback từ PayOS (return URL)
 * - Không cần polling - PayOS tự gửi webhook khi thanh toán thành công
 * 
 * DOCUMENTS:
 * - PayOS API Docs: https://payos.vn/docs/
 * - SDK GitHub: https://github.com/payOS-official/payos-php
 * ========================================================================
 */

require_once __DIR__ . '/../config/payos_config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PayOS\PayOS;
use PayOS\Models\V2\PaymentRequests\CreatePaymentLinkRequest;
use PayOS\Exceptions\APIException;

class PayOSController {
    private $conn;
    private $payOS;

    public function __construct($conn) {
        $this->conn = $conn;
        
        // Khởi tạo PayOS Client
        try {
            $this->payOS = new PayOS(
                PAYOS_CLIENT_ID,
                PAYOS_API_KEY,
                PAYOS_CHECKSUM_KEY
            );
        } catch (Exception $e) {
            error_log('PayOS Initialization Error: ' . $e->getMessage());
            throw new Exception('Không thể khởi tạo PayOS Client');
        }
    }

    /**
     * Tạo payment link từ PayOS
     * 
     * @param int $orderId - Mã đơn hàng trong database
     * @param float $amount - Số tiền thanh toán (VNĐ)
     * @param string $description - Mô tả đơn hàng
     * @param array $buyerInfo - Thông tin người mua (name, email, phone)
     * @return array - Chứa payment link và orderCode
     */
    public function createPaymentLink($orderId, $amount, $description = '', $buyerInfo = []) {
        try {
            // Validate config
            if (!payos_check_config()) {
                throw new Exception('PayOS chưa được cấu hình đúng. Vui lòng kiểm tra payos_config.php');
            }

            // Tạo orderCode duy nhất (PayOS yêu cầu orderCode là số integer)
            $payosOrderCode = payos_generate_order_code();
            
            // Lưu payosOrderCode vào database để đối chiếu sau
            $this->updateOrderPayOSCode($orderId, $payosOrderCode);
            
            // Chuẩn bị payload (sử dụng PayOS v2 Model)
            $paymentData = new CreatePaymentLinkRequest(
                orderCode: $payosOrderCode,
                amount: intval($amount),
                description: !empty($description) ? substr($description, 0, 25) : "DH{$orderId}",  // Max 25 chars
                returnUrl: PAYOS_RETURN_URL . "&order_id={$orderId}",
                cancelUrl: PAYOS_CANCEL_URL . "&order_id={$orderId}"
            );
            
            // Thêm thông tin người mua (nếu có)
            if (!empty($buyerInfo['name'])) {
                $paymentData->buyerName = $buyerInfo['name'];
            }
            if (!empty($buyerInfo['email'])) {
                $paymentData->buyerEmail = $buyerInfo['email'];
            }
            if (!empty($buyerInfo['phone'])) {
                $paymentData->buyerPhone = $buyerInfo['phone'];
            }
            
            // Gọi PayOS API v2
            error_log('PayOS createPaymentLink request - orderCode: ' . $payosOrderCode);
            $response = $this->payOS->paymentRequests->create($paymentData);
            
            error_log('PayOS createPaymentLink response: ' . json_encode($response));
            
            // Lấy checkoutUrl từ response (v2 trả về object)
            if (isset($response->checkoutUrl)) {
                return [
                    'success' => true,
                    'payment_url' => $response->checkoutUrl,
                    'order_code' => $payosOrderCode,
                    'qr_code' => $response->qrCode ?? null
                ];
            } else {
                throw new Exception('PayOS không trả về checkoutUrl');
            }
            
        } catch (APIException $e) {
            error_log('PayOS API Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Lỗi PayOS API: ' . $e->getMessage()
            ];
        } catch (Exception $e) {
            error_log('PayOS Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Lỗi khi tạo link thanh toán: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Lưu PayOS orderCode vào database
     * 
     * @param int $orderId
     * @param int $payosOrderCode
     */
    private function updateOrderPayOSCode($orderId, $payosOrderCode) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE orders 
                SET payos_order_code = ?
                WHERE id = ?
            ");
            $stmt->execute([$payosOrderCode, $orderId]);
        } catch (Exception $e) {
            error_log('Error updating PayOS order code: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Lấy thông tin thanh toán từ PayOS (optional - để verify)
     * 
     * @param int $payosOrderCode
     * @return array
     */
    public function getPaymentInfo($payosOrderCode) {
        try {
            $response = $this->payOS->getPaymentLinkInformation($payosOrderCode);
            
            return [
                'success' => true,
                'data' => $response
            ];
        } catch (PayOSException $e) {
            error_log('PayOS getPaymentInfo Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Xử lý return URL từ PayOS (sau khi người dùng thanh toán xong)
     * 
     * Lưu ý: Đây chỉ là endpoint để redirect người dùng về
     * Trạng thái thanh toán THẬT sẽ được cập nhật qua Webhook
     * 
     * @param int $orderId
     * @param array $queryParams - Query params từ PayOS (?code=00&id=xxx&status=PAID)
     */
    public function handleReturn($orderId, $queryParams) {
        // PayOS trả về các params:
        // - code: "00" (success), "01" (failed)
        // - id: orderCode
        // - status: "PAID", "CANCELLED", "PENDING"
        
        $code = $queryParams['code'] ?? '';
        $status = $queryParams['status'] ?? '';
        $orderCode = $queryParams['id'] ?? '';
        
        error_log("PayOS Return - Order ID: {$orderId}, Code: {$code}, Status: {$status}, OrderCode: {$orderCode}");
        
        // Kiểm tra trạng thái trong database (đã được webhook cập nhật chưa?)
        $order = $this->getOrderById($orderId);
        
        if (!$order) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ];
        }
        
        // Nếu webhook đã cập nhật => redirect đến success page
        if ($order['payment_status'] === 'Đã thanh toán') {
            return [
                'success' => true,
                'status' => 'paid',
                'message' => 'Thanh toán thành công!',
                'redirect' => '/BTL_Nhom2/index.php?controller=checkout&action=payos_success&order_id=' . $orderId
            ];
        }
        
        // Nếu code = 00 nhưng webhook chưa đến => đợi webhook
        if ($code === '00' && $status === 'PAID') {
            return [
                'success' => true,
                'status' => 'processing',
                'message' => 'Đang xử lý thanh toán...',
                'redirect' => '/BTL_Nhom2/index.php?controller=checkout&action=payos_processing&order_id=' . $orderId
            ];
        }
        
        // Nếu cancelled hoặc failed
        if ($code !== '00' || $status === 'CANCELLED') {
            return [
                'success' => false,
                'status' => 'cancelled',
                'message' => 'Thanh toán đã bị hủy',
                'redirect' => '/BTL_Nhom2/index.php?controller=checkout&action=payos_cancel&order_id=' . $orderId
            ];
        }
        
        // Default: đợi webhook
        return [
            'success' => true,
            'status' => 'pending',
            'message' => 'Đang chờ xác nhận thanh toán',
            'redirect' => '/BTL_Nhom2/index.php?controller=checkout&action=payos_processing&order_id=' . $orderId
        ];
    }

    /**
     * Lấy thông tin đơn hàng từ database
     * 
     * @param int $orderId
     * @return array|null
     */
    private function getOrderById($orderId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT * FROM orders WHERE id = ?
            ");
            $stmt->execute([$orderId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error getting order: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Hủy payment link (nếu cần)
     * 
     * @param int $payosOrderCode
     * @return array
     */
    public function cancelPaymentLink($payosOrderCode) {
        try {
            $response = $this->payOS->cancelPaymentLink($payosOrderCode);
            
            return [
                'success' => true,
                'message' => 'Đã hủy link thanh toán'
            ];
        } catch (PayOSException $e) {
            error_log('PayOS cancelPaymentLink Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
