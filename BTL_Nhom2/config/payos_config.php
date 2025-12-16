<?php
/**
 * ========================================================================
 * PAYOS CONFIGURATION
 * ========================================================================
 * File: config/payos_config.php
 * Mục đích: Cấu hình PayOS API Client
 * 
 * HƯỚNG DẪN SETUP:
 * 1. Đăng ký tài khoản tại: https://payos.vn/
 * 2. Hoàn tất KYC (Xác minh thông tin)
 * 3. Lấy 3 khóa API từ Dashboard PayOS
 * 4. Cấu hình Webhook URL trỏ đến: https://yourdomain.com/BTL_Nhom2/payos-webhook.php
 * 5. Cập nhật các biến môi trường bên dưới
 * ========================================================================
 */

// === PAYOS API CREDENTIALS ===
// ⚠️ QUAN TRỌNG: Thay thế bằng thông tin thật từ PayOS Dashboard

if (!defined('PAYOS_CLIENT_ID')) {
    /**
     * PayOS Client ID
     * Lấy từ: https://payos.vn/settings/api
     */
    define('PAYOS_CLIENT_ID', getenv('PAYOS_CLIENT_ID') ?: 'bf856d2e-3db1-4c54-a965-aed91bf4bcde');
}

if (!defined('PAYOS_API_KEY')) {
    /**
     * PayOS API Key
     * Lấy từ: https://payos.vn/settings/api
     */
    define('PAYOS_API_KEY', getenv('PAYOS_API_KEY') ?: '747dbc2a-59ab-4253-906f-02b5e5594199');
}

if (!defined('PAYOS_CHECKSUM_KEY')) {
    /**
     * PayOS Checksum Key (dùng để xác thực webhook)
     * Lấy từ: https://payos.vn/settings/api
     */
    define('PAYOS_CHECKSUM_KEY', getenv('PAYOS_CHECKSUM_KEY') ?: '3c79753c37039f8604315f26dd1f5cbad0fd7cbe58328d7d1e1370e712fc8d59');
}

// === PAYOS CONFIGURATION ===

if (!defined('PAYOS_RETURN_URL')) {
    /**
     * URL trả về sau khi thanh toán thành công
     * PayOS sẽ redirect người dùng về URL này
     */
    define('PAYOS_RETURN_URL', 'http://localhost/BTL_Nhom2/index.php?controller=checkout&action=payos_return');
}

if (!defined('PAYOS_CANCEL_URL')) {
    /**
     * URL trả về khi người dùng hủy thanh toán
     */
    define('PAYOS_CANCEL_URL', 'http://localhost/BTL_Nhom2/index.php?controller=checkout&action=payos_cancel');
}

if (!defined('PAYOS_WEBHOOK_URL')) {
    /**
     * Webhook URL (cần cấu hình trên PayOS Dashboard)
     * PayOS sẽ gửi POST request đến URL này khi có thay đổi trạng thái thanh toán
     * 
     * ⚠️ Lưu ý: 
     * - URL phải public (không được localhost khi production)
     * - Cần HTTPS khi production
     * - Cấu hình trên PayOS Dashboard: Settings > Webhooks
     */
    define('PAYOS_WEBHOOK_URL', 'http://localhost/BTL_Nhom2/payos-webhook.php');
}

if (!defined('PAYOS_ENVIRONMENT')) {
    /**
     * Môi trường: 'sandbox' (test) hoặc 'production' (thật)
     */
    define('PAYOS_ENVIRONMENT', getenv('PAYOS_ENVIRONMENT') ?: 'sandbox');
}

// === VALIDATION ===
// Kiểm tra xem các biến đã được cấu hình chưa
function payos_check_config() {
    $errors = [];
    
    if (PAYOS_CLIENT_ID === 'YOUR_CLIENT_ID_HERE' || empty(PAYOS_CLIENT_ID)) {
        $errors[] = 'PAYOS_CLIENT_ID chưa được cấu hình';
    }
    
    if (PAYOS_API_KEY === 'YOUR_API_KEY_HERE' || empty(PAYOS_API_KEY)) {
        $errors[] = 'PAYOS_API_KEY chưa được cấu hình';
    }
    
    if (PAYOS_CHECKSUM_KEY === 'YOUR_CHECKSUM_KEY_HERE' || empty(PAYOS_CHECKSUM_KEY)) {
        $errors[] = 'PAYOS_CHECKSUM_KEY chưa được cấu hình';
    }
    
    if (!empty($errors)) {
        error_log('PayOS Configuration Errors: ' . implode(', ', $errors));
        return false;
    }
    
    return true;
}

// === HELPER FUNCTIONS ===

/**
 * Tạo orderCode duy nhất cho PayOS
 * Format: UNIX timestamp + 4 số random
 * 
 * @return int
 */
function payos_generate_order_code() {
    return intval(time() . rand(1000, 9999));
}

/**
 * Kiểm tra signature của webhook từ PayOS
 * 
 * @param array $data - Dữ liệu từ webhook
 * @param string $signature - Signature từ header
 * @return bool
 */
function payos_verify_webhook_signature($data, $signature) {
    // Sắp xếp dữ liệu theo key
    ksort($data);
    
    // Tạo chuỗi để hash
    $dataString = http_build_query($data);
    
    // Tính checksum
    $expectedSignature = hash_hmac('sha256', $dataString, PAYOS_CHECKSUM_KEY);
    
    return hash_equals($expectedSignature, $signature);
}

// Log cấu hình khi load (chỉ trong development)
if (PAYOS_ENVIRONMENT === 'sandbox') {
    error_log('PayOS Config Loaded - Environment: ' . PAYOS_ENVIRONMENT);
    error_log('PayOS Config Status: ' . (payos_check_config() ? 'Valid' : 'Invalid'));
}
