<?php
/**
 * ========================================================================
 * PAYOS WEBHOOK HANDLER
 * ========================================================================
 * File: payos-webhook.php (ở root BTL_Nhom2/)
 * 
 * Mục đích: Nhận POST request từ PayOS khi có thay đổi trạng thái thanh toán
 * 
 * QUAN TRỌNG:
 * - File này phải public (PayOS gọi trực tiếp)
 * - Cấu hình URL trên PayOS Dashboard: https://yourdomain.com/BTL_Nhom2/payos-webhook.php
 * - Webhook sẽ TỰ ĐỘNG cập nhật trạng thái đơn hàng khi thanh toán thành công
 * - KHÔNG CẦN POLLING - PayOS chủ động gửi thông báo
 * ========================================================================
 */

// Load configuration và database
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/payos_config.php';

// Set header JSON
header('Content-Type: application/json');

// Log webhook request
error_log('====== PAYOS WEBHOOK RECEIVED ======');
error_log('Request Method: ' . $_SERVER['REQUEST_METHOD']);
error_log('Request Headers: ' . json_encode(getallheaders()));

// Chỉ chấp nhận POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

// Đọc raw body
$rawBody = file_get_contents('php://input');
error_log('Raw Body: ' . $rawBody);

// Parse JSON
$webhookData = json_decode($rawBody, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    error_log('JSON Parse Error: ' . json_last_error_msg());
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

error_log('Parsed Webhook Data: ' . json_encode($webhookData));

// ===================================================================
// BƯỚC 1: XÁC THỰC SIGNATURE (Checksum)
// ===================================================================

$headers = getallheaders();
$signature = $headers['X-PayOS-Signature'] ?? $headers['x-payos-signature'] ?? '';

if (empty($signature)) {
    error_log('ERROR: Missing signature header');
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized - Missing signature']);
    exit;
}

// Verify signature
if (!payos_verify_webhook_signature($webhookData, $signature)) {
    error_log('ERROR: Invalid signature');
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized - Invalid signature']);
    exit;
}

error_log('SUCCESS: Signature verified');

// ===================================================================
// BƯỚC 2: XỬ LÝ WEBHOOK DATA
// ===================================================================

/**
 * PayOS Webhook Data Structure:
 * {
 *   "code": "00",               // "00" = success, khác = failed
 *   "desc": "Thành công",
 *   "data": {
 *     "orderCode": 1234567890,  // orderCode đã tạo
 *     "amount": 100000,
 *     "description": "...",
 *     "accountNumber": "...",
 *     "reference": "FT123456",  // Mã giao dịch từ ngân hàng
 *     "transactionDateTime": "2025-12-09 10:30:00",
 *     "paymentLinkId": "...",
 *     "code": "00",
 *     "desc": "Thành công",
 *     "counterAccountBankId": "",
 *     "counterAccountBankName": "",
 *     "counterAccountName": "",
 *     "counterAccountNumber": "",
 *     "virtualAccountName": "",
 *     "virtualAccountNumber": ""
 *   }
 * }
 */

$code = $webhookData['code'] ?? '';
$data = $webhookData['data'] ?? [];

if (empty($data)) {
    error_log('ERROR: Missing data field');
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request - Missing data']);
    exit;
}

$payosOrderCode = $data['orderCode'] ?? 0;
$amount = $data['amount'] ?? 0;
$reference = $data['reference'] ?? ''; // Mã giao dịch ngân hàng
$transactionDateTime = $data['transactionDateTime'] ?? '';

error_log("Processing - OrderCode: {$payosOrderCode}, Amount: {$amount}, Reference: {$reference}");

// ===================================================================
// BƯỚC 3: TÌM ĐƠN HÀNG TRONG DATABASE
// ===================================================================

try {
    $conn = require __DIR__ . '/config/config.php';
    
    // Tìm order theo payos_order_code
    $stmt = $conn->prepare("
        SELECT id, payment_status, status 
        FROM orders 
        WHERE payos_order_code = ?
    ");
    $stmt->execute([$payosOrderCode]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        error_log("ERROR: Order not found for payos_order_code: {$payosOrderCode}");
        
        // Lưu log vào payment_logs (nếu có bảng)
        try {
            $stmt = $conn->prepare("
                INSERT INTO payment_logs 
                (order_id, payos_order_code, event_type, webhook_data, created_at)
                VALUES (0, ?, 'order_not_found', ?, NOW())
            ");
            $stmt->execute([$payosOrderCode, $rawBody]);
        } catch (Exception $e) {
            error_log('Warning: Cannot save payment log (table may not exist)');
        }
        
        http_response_code(404);
        echo json_encode(['error' => 'Order not found']);
        exit;
    }
    
    $orderId = $order['id'];
    error_log("Found Order ID: {$orderId}");
    
    // ===================================================================
    // BƯỚC 4: CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
    // ===================================================================
    
    if ($code === '00') {
        // === THANH TOÁN THÀNH CÔNG ===
        
        error_log("Payment SUCCESS for Order ID: {$orderId}");
        
        // Cập nhật trạng thái
        $stmt = $conn->prepare("
            UPDATE orders 
            SET payment_status = 'Đã thanh toán',
                status = 'Đã thanh toán',
                payment_verified_at = NOW(),
                payos_transaction_id = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$reference, $orderId]);
        
        error_log("Updated order status to 'Đã thanh toán'");
        
        // Lưu log
        try {
            $stmt = $conn->prepare("
                INSERT INTO payment_logs 
                (order_id, payos_order_code, event_type, webhook_data, created_at)
                VALUES (?, ?, 'success', ?, NOW())
            ");
            $stmt->execute([$orderId, $payosOrderCode, $rawBody]);
        } catch (Exception $e) {
            error_log('Warning: Cannot save payment log');
        }
        
        // TODO: Gửi email xác nhận (nếu cần)
        // TODO: Cập nhật stock (nếu chưa cập nhật)
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Payment confirmed',
            'order_id' => $orderId
        ]);
        
    } else {
        // === THANH TOÁN THẤT BẠI ===
        
        error_log("Payment FAILED for Order ID: {$orderId}, Code: {$code}");
        
        // Cập nhật trạng thái thất bại
        $stmt = $conn->prepare("
            UPDATE orders 
            SET payment_status = 'Thất bại',
                payos_transaction_id = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$reference, $orderId]);
        
        // Lưu log
        try {
            $stmt = $conn->prepare("
                INSERT INTO payment_logs 
                (order_id, payos_order_code, event_type, webhook_data, created_at)
                VALUES (?, ?, 'failed', ?, NOW())
            ");
            $stmt->execute([$orderId, $payosOrderCode, $rawBody]);
        } catch (Exception $e) {
            error_log('Warning: Cannot save payment log');
        }
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Payment failed recorded',
            'order_id' => $orderId
        ]);
    }
    
} catch (Exception $e) {
    error_log('ERROR processing webhook: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error']);
}

error_log('====== PAYOS WEBHOOK END ======');
