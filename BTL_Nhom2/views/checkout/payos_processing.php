<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đang xử lý thanh toán - CLOVER</title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/payos_return.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .checking-message {
            color: #667eea;
            font-size: 1.1rem;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="return-container">
        <div class="return-content">
            <div class="icon-wrapper" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="fas fa-spinner spinner"></i>
            </div>
            
            <h1>Đang xử lý thanh toán...</h1>
            
            <div class="message">
                <p><?php echo htmlspecialchars($data['message']); ?></p>
            </div>
            
            <div class="order-details">
                <h3><i class="fas fa-receipt"></i> Đơn hàng</h3>
                <div class="detail-row">
                    <span class="label">Mã đơn hàng:</span>
                    <span class="value">#<?php echo htmlspecialchars($data['order_id']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Trạng thái:</span>
                    <span class="value" style="color: #667eea; font-weight: bold;">Đang chờ xác nhận...</span>
                </div>
            </div>
            
            <div class="info-box">
                <i class="fas fa-clock"></i>
                <p>Vui lòng đợi trong giây lát. Hệ thống đang xác nhận thanh toán của bạn.</p>
                <p class="checking-message" id="status-message">Kiểm tra sau: <strong id="countdown">5</strong>s</p>
            </div>
            
            <div class="actions">
                <button class="btn btn-primary" onclick="checkPaymentStatus()">
                    <i class="fas fa-sync-alt"></i> Kiểm tra ngay
                </button>
                <a href="/BTL_Nhom2/index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
            </div>
        </div>
    </div>
    
    <script>
        const orderId = <?php echo $data['order_id']; ?>;
        let countdown = 5;
        let countdownInterval;
        let checkInterval;
        
        // Auto-check payment status
        function checkPaymentStatus() {
            clearInterval(countdownInterval);
            clearInterval(checkInterval);
            
            const statusMsgEl = document.getElementById('status-message');
            if (statusMsgEl) {
                statusMsgEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kiểm tra...';
            }
            
            // Fetch order status from server
            fetch(`/BTL_Nhom2/index.php?controller=checkout&action=check_payment_status&order_id=${orderId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.payment_status === 'Đã thanh toán') {
                        // Payment confirmed! Redirect to success
                        window.location.href = `/BTL_Nhom2/index.php?controller=checkout&action=payos_success&order_id=${orderId}`;
                    } else {
                        // Not yet confirmed, restart countdown
                        if (statusMsgEl) {
                            statusMsgEl.innerHTML = 'Kiểm tra sau: <strong id="countdown">5</strong>s';
                        }
                        countdown = 5;
                        startCountdown();
                    }
                })
                .catch(error => {
                    console.error('Error checking payment:', error);
                    if (statusMsgEl) {
                        statusMsgEl.innerHTML = 'Kiểm tra sau: <strong id="countdown">5</strong>s';
                    }
                    countdown = 5;
                    startCountdown();
                });
        }
        
        function startCountdown() {
            countdownInterval = setInterval(() => {
                countdown--;
                const countdownEl = document.getElementById('countdown');
                if (countdownEl) {
                    countdownEl.textContent = countdown;
                }
                
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    checkPaymentStatus();
                }
            }, 1000);
        }
        
        // Start checking on page load
        window.onload = () => {
            startCountdown();
            checkInterval = setInterval(checkPaymentStatus, 5000);
        };
    </script>
</body>
</html>
