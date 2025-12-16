<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán đã hủy - CLOVER</title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/payos_return.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="return-container">
        <div class="return-content">
            <div class="icon-wrapper" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="fas fa-times-circle"></i>
            </div>
            
            <h1>Thanh toán đã hủy</h1>
            
            <div class="message">
                <p><?php echo htmlspecialchars($data['message']); ?></p>
            </div>
            
            <?php if (isset($data['order_id']) && $data['order_id'] !== 'N/A'): ?>
            <div class="order-details">
                <h3><i class="fas fa-receipt"></i> Đơn hàng</h3>
                <div class="detail-row">
                    <span class="label">Mã đơn hàng:</span>
                    <span class="value">#<?php echo htmlspecialchars($data['order_id']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Trạng thái:</span>
                    <span class="value" style="color: #f5576c; font-weight: bold;">Đã hủy</span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="info-box" style="background: #fff3cd; border-left-color: #ffc107;">
                <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i>
                <p>Bạn có thể thử thanh toán lại hoặc chọn phương thức thanh toán khác.</p>
            </div>
            
            <div class="actions">
                <a href="/BTL_Nhom2/index.php?controller=cart&action=index" class="btn btn-primary">
                    <i class="fas fa-redo"></i> Thử lại
                </a>
                <a href="/BTL_Nhom2/index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
            </div>
        </div>
    </div>
</body>
</html>
