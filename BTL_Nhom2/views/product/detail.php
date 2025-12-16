<?php

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - CLOVER</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/product.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/detail.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/notifications.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/BTL_Nhom2/assets/js/detail.js"></script>

</head>
<body>
    <div class="section">
        <div class="container">
            <div class="product-detail-container">
                <div class="product-image">
                    <img src="/BTL_Nhom2/assets/img/<?php echo htmlspecialchars($product['image'] ?? 'default.jpg'); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-info">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="brand-category">
                        <span>Thương hiệu: <strong><?php echo htmlspecialchars($product['brand_name'] ?? 'Không rõ'); ?></strong></span><br>
                        <span>Danh mục: <strong><?php echo htmlspecialchars($product['category_name'] ?? 'Không rõ'); ?></strong></span>
                    </div>
                    <div class="price"><?php echo number_format($product['price']); ?> VND</div>
                    <div class="stock">
                        <?php
                        if ($product['quantity'] > 0) {
                            echo "Còn hàng (" . intval($product['quantity']) . " sản phẩm)";
                        } else {
                            echo '<span style="color:#e74c3c;">Hết hàng</span>';
                        }
                        ?>
                    </div>
                    <div class="product-actions">
                        <input type="number" id="quantity" name="quantity" min="1"
                            max="<?php echo intval($product['quantity']); ?>" value="1"
                            <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                        <button class="btn btn-add-to-cart" data-id="<?php echo htmlspecialchars($product['id']); ?>"
                            <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                            <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                        </button>
                        <button class="btn btn-buy-now" data-id="<?php echo htmlspecialchars($product['id']); ?>"
                            <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                            <i class="fas fa-bolt"></i> Mua ngay
                        </button>
                    </div>
                </div>
            </div>
            <div class="product-tabs" style="margin-top: 30px;">
                <button class="tab-btn active" data-tab="details">Chi tiết sản phẩm</button>
                <button class="tab-btn" data-tab="reviews">Đánh giá</button>
            </div>
            <div class="tab-content" id="details" style="margin-top: 15px;">
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            <div class="tab-content" id="reviews" style="display: none; margin-top: 15px;">
                <p>Chưa có đánh giá nào cho sản phẩm này.</p>
            </div>
            <?php if (!empty($relatedProducts)): ?>
            <div class="related-products">
                <h2>Sản phẩm liên quan</h2>
                <button class="slider-btn prev" aria-label="Sản phẩm trước">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-btn next" aria-label="Sản phẩm kế tiếp">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <div class="products-wrapper">
                    <div class="products-row">
                        <?php foreach ($relatedProducts as $rp): ?>
                        <div class="product">
                            <div class="product-img">
                                <img src="/BTL_Nhom2/assets/img/<?php echo htmlspecialchars($rp['image'] ?? 'default.jpg'); ?>"
                                    alt="<?php echo htmlspecialchars($rp['name']); ?>">
                            </div>
                            <div class="product-body" style="text-align:center;">
                                <h3 class="product-name" style="height:auto;">
                                    <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($rp['id']); ?>">
                                        <?php echo htmlspecialchars($rp['name']); ?>
                                    </a>
                                </h3>
                                <h4 class="product-price"><?php echo number_format($rp['price']); ?> VND</h4>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php include 'views/layouts/newsletter.php'; ?>
    <?php include  'views/layouts/footer.php'; ?>
</body>
</html>