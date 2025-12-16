<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/checkout.css">
</head>
<body>
    <?php
    if (isset($_SESSION['user'])) {
        include 'views/layouts/headeruser.php';
    } else {
        include 'views/layouts/header.php';
    }
    ?>
    <div class="section">
        <div class="container">
            <h2 class="section-title">Thanh toán</h2>
            <div class="checkout-container">
                <div class="checkout-form">
                    <form id="checkout-form" onsubmit="return false;">
                        <div class="form-group">
                            <label for="full-name">Họ tên *</label>
                            <input type="text" id="full-name" name="full-name" value="<?php echo htmlspecialchars($userInfo['full_name']); ?>" required>
                            <div id="full-name-error" class="error-message">Vui lòng nhập họ tên.</div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userInfo['email']); ?>" required>
                            <div id="email-error" class="error-message">Vui lòng nhập email hợp lệ.</div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Số điện thoại *</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($userInfo['phone']); ?>" required>
                            <div id="phone-error" class="error-message">Vui lòng nhập số điện thoại hợp lệ.</div>
                        </div>
                        <div class="form-group">
                            <label for="address">Địa chỉ nhận hàng *</label>
                            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($userInfo['address']); ?>" required>
                            <div id="address-error" class="error-message">Vui lòng nhập địa chỉ nhận hàng.</div>
                        </div>
                        <div class="form-group">
                            <label for="note">Ghi chú</label>
                            <input type="text" id="note" name="note" value="<?php echo htmlspecialchars($userInfo['note']); ?>">
                        </div>
                    </form>
                </div>
                <div class="checkout-summary">
                    <div class="cart-actions">
                        <a href="/BTL_Nhom2/index.php?controller=cart" class="back-to-cart-btn">Quay về giỏ hàng</a>
                    </div>
                    <h3>Thông tin chi tiết</h3>
                    <div class="cart-items">
                        <?php if (!empty($cartItems) && is_array($cartItems)): ?>
                            <?php foreach ($cartItems as $item): 
                                if (isset($item['id'], $item['name'], $item['price'], $item['quantity'], $item['stock'])) {
                                    $image = isset($item['image']) && !empty($item['image']) ? htmlspecialchars($item['image']) : 'default.jpg';
                            ?>
                            <div class="cart-item">
                                <img src="<?php echo $imageBasePath . $image; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="item-info">
                                    <span>x<?php echo intval($item['quantity']); ?></span>
                                    <span><?php echo htmlspecialchars($item['name']); ?></span>
                                    <span class="item-price"><?php echo number_format(floatval($item['price'])); ?>đ</span>
                                </div>
                            </div>
                            <?php } endforeach; ?>
                        <?php else: ?>
                            <p class="cart-empty">Giỏ hàng trống. Vui lòng quay lại giỏ hàng để thêm sản phẩm.</p>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($cartItems) && is_array($cartItems)): ?>
                        <div class="total"><strong>Tổng tiền:</strong> <?php echo number_format(floatval($total)); ?>đ</div>
                        <?php if ($discountApplied): ?>
                            <div class="discount-message"><?php echo htmlspecialchars($discountMessage); ?></div>
                            <div class="discounted-total"><strong>Ưu đãi:</strong> <?php echo number_format(floatval($total - $discountedTotal)); ?>đ</div>
                        <?php endif; ?>
                        <div class="total"><strong>Thành tiền:</strong> <?php echo number_format(floatval($discountedTotal)); ?>đ</div>
                        <div class="payment-methods">
                            <label><input type="radio" name="payment-method" value="PayOS" checked> <i class="fas fa-credit-card"></i> Thanh toán PayOS | VietQR</label>
                            <label><input type="radio" name="payment-method" value="Tiền mặt"> <i class="fas fa-money-bill-wave"></i> Thanh toán khi nhận hàng</label>
                        </div>
                        <button type="submit" class="checkout-btn" form="checkout-form" id="payment-button">Thanh toán</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="/BTL_Nhom2/assets/js/checkout.js"></script>
    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>