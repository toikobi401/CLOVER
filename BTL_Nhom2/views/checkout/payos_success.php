<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán thành công - CLOVER</title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/payos_return.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="return-container">
        <div class="return-content">
            <div class="icon-wrapper success">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1>Thanh toán thành công!</h1>
            
            <div class="message success-message">
                <p><?php echo htmlspecialchars($data['message']); ?></p>
            </div>
            
            <div class="order-details">
                <h3><i class="fas fa-receipt"></i> Chi tiết đơn hàng</h3>
                <div class="detail-row">
                    <span class="label">Mã đơn hàng:</span>
                    <span class="value">#<?php echo htmlspecialchars($data['order_id']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Số tiền:</span>
                    <span class="value amount"><?php echo number_format($data['amount'], 0, ',', '.'); ?> VNĐ</span>
                </div>
                <div class="detail-row">
                    <span class="label">Phương thức:</span>
                    <span class="value">PayOS | VietQR</span>
                </div>
                <div class="detail-row">
                    <span class="label">Trạng thái:</span>
                    <span class="value" style="color: #38ef7d; font-weight: bold;">Đã thanh toán</span>
                </div>
            </div>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p>Đơn hàng của bạn đang được xử lý. Chúng tôi sẽ gửi email xác nhận và cập nhật tình trạng giao hàng sớm nhất.</p>
            </div>
            
            <div class="actions">
                <a href="/BTL_Nhom2/index.php?controller=user&action=orders" class="btn btn-primary">
                    <i class="fas fa-history"></i> Xem lịch sử đơn hàng
                </a>
                <a href="/BTL_Nhom2/index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
            </div>
        </div>
    </div>
    
    <!-- Confetti Animation -->
    <script>
        // Simple confetti effect
        function createConfetti() {
            const confettiCount = 50;
            const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f9ca24', '#6c5ce7'];
            
            for (let i = 0; i < confettiCount; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 3 + 's';
                confetti.style.animationDuration = Math.random() * 3 + 2 + 's';
                document.body.appendChild(confetti);
                
                setTimeout(() => confetti.remove(), 5000);
            }
        }
        
        window.onload = createConfetti;
    </script>
</body>
</html>
