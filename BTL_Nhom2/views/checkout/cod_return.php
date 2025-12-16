<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả đặt hàng COD - Fresh Garden</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/cod_return.css">
</head>
<body>
    <?php
    if (isset($_SESSION['user'])) {
        include 'views/layouts/headeruser.php';
    } else {
        include 'views/layouts/header.php';
    }
    ?>
    <div class="container">
        <h2 class="text-center">Kết quả đặt hàng</h2>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <p><strong>Mã đơn hàng:</strong> <?php echo htmlspecialchars($data['order_id'] ?? 'N/A'); ?></p>
                <?php if (isset($data['success']) && $data['success']): ?>
                    <div class="alert alert-success result success">
                        <?php echo htmlspecialchars($data['message']); ?>
                    </div>
                    <p><strong>Số tiền:</strong> <?php echo number_format($data['amount'] ?? 0, 0, ',', '.'); ?> VNĐ</p>
                    <p>Phương thức thanh toán: Sau khi nhận hàng </p>
                    <p>Thông tin đơn hàng đã được gửi trong email. Vui lòng kiểm tra email. Trân trọng</p>
                    <a href="/BTL_Nhom2/index.php?controller=cart&action=index" class="btn btn-primary back-btn">Tiếp tục mua sắm</a>
                <?php else: ?>
                    <div class="alert alert-danger result failure">
                        <?php echo htmlspecialchars($data['message']); ?>
                    </div>
                    <a href="/BTL_Nhom2/index.php?controller=cart&action=index" class="btn btn-primary back-btn">Quay lại giỏ hàng</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>