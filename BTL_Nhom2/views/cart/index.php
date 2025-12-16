<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <h2 class="section-title">Giỏ hàng của bạn</h2>
            <div class="cart-container">
                <div class="cart-items">
                    <?php if (empty($cartItems) || !is_array($cartItems)): ?>
                        <p class="cart-empty">Giỏ hàng của bạn đang trống.</p>
                        <a href="/BTL_Nhom2/index.php?controller=product&action=index" class="primary-btn">Tiếp tục mua sắm</a>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tên sản phẩm</th>
                                    <th>Hình ảnh</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Tổng tiền</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): 
                                    if (!isset($item['id'], $item['name'], $item['price'], $item['quantity'], $item['stock'])) {
                                        error_log('Mục giỏ hàng không hợp lệ: ' . print_r($item, true));
                                        continue;
                                    }
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $image = isset($item['image']) && !empty($item['image']) ? htmlspecialchars($item['image']) : 'default.jpg';
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><img src="<?php echo $imageBasePath . $image; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px;"></td>
                                        <td><?php echo number_format($item['price']); ?> VND</td>
                                        <td>
                                            <input type="number" class="quantity-input" data-id="<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" data-original-value="<?php echo $item['quantity']; ?>" title="Tồn kho: <?php echo $item['stock']; ?>">
                                        </td>
                                        <td><?php echo number_format($itemTotal); ?> VND</td>
                                        <td><button class="remove-from-cart" data-id="<?php echo $item['id']; ?>"><i class="fas fa-trash"></i></button></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <a href="/BTL_Nhom2/index.php?controller=product&action=index" class="primary-btn">Tiếp tục mua sắm</a>
                    <?php endif; ?>
                </div>
                <div class="cart-summary">
                    <h3>Thống kê thanh toán</h3>
                    <div class="total"><strong>Tổng tiền:</strong> <?php echo number_format($total); ?> VND</div>
                    <?php if ($discountApplied): ?>
                        <div class="discount-message"><?php echo htmlspecialchars($discountMessage); ?></div>
                        <div class="discounted-total"><strong>Tổng tiền sau khi giảm:</strong> <?php echo number_format($discountedTotal); ?> VND</div>
                    <?php endif; ?>
                    <form method="post" action="/BTL_Nhom2/index.php?controller=discount&action=applyDiscount">
                        <div class="discount-section">
                            <input type="text" id="discount-code" name="discount-code" placeholder="Nhập mã giảm giá" value="<?php echo htmlspecialchars($discountCode); ?>">
                            <button type="submit" name="apply-discount">Áp dụng</button>
                            <?php if (isset($notification)): ?>
                                <div class="discount-notification <?php echo htmlspecialchars($notificationType); ?>">
                                    <?php echo htmlspecialchars($notificationMessage); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>
                    <div class="free-pickup">Free Pickup is available as soon as today. More about shipping and pickup</div>
                    <?php if (!empty($cartItems) && is_array($cartItems)): ?>
                        <form method="post" action="/BTL_Nhom2/index.php?controller=checkout&action=index">
                            <button type="submit" class="checkout-btn">Thanh toán</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="/BTL_Nhom2/assets/js/cart.js"></script>
    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>