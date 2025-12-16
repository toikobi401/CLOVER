<?php
$imageBasePath = '/BTL_Nhom2/assets/img/';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $type_id == 1 ? 'Hoa quả' : ($type_id == 2 ? 'Rau củ' : 'Sản phẩm'); ?> - CLOVER</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/product.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/notifications.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
    <div class="section">
        <div class="container">
            <div class="section-title">
                <h3 class="title"><?php echo $type_id == 1 ? 'Hoa quả' : ($type_id == 2 ? 'Rau củ' : 'Tất cả sản phẩm'); ?></h3>
            </div>
            <?php if ($type_id !== 1 && $type_id !== 2): ?>
            <p>Danh mục không hợp lệ. Vui lòng chọn Hoa quả hoặc Rau củ.</p>
            <?php else: ?>
            <div class="row">
                <?php if (empty($products)): ?>
                <p>Không có sản phẩm nào trong danh mục này.</p>
                <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col-md-3 col-xs-6">
                    <div class="product">
                        <div class="product-img">
                            <img src="<?php echo $imageBasePath . htmlspecialchars($product['image'] ?? 'default.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($product['name'] ?? 'Không có tên'); ?>">
                        </div>
                        <div class="product-body">
                            <h3 class="product-name">
                                <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($product['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($product['category_id'] ?? ''); ?>">
                                    <?php echo htmlspecialchars($product['name'] ?? 'Không có tên'); ?>
                                </a>
                            </h3>
                            <h4 class="product-price"><?php echo number_format($product['price'] ?? 0); ?> VND</h4>
                            <div class="product-btns">
                                <button class="add-to-wishlist" data-id="<?php echo htmlspecialchars($product['id'] ?? ''); ?>"><i class="far fa-heart"></i></button>
                                <button class="quick-view" data-id="<?php echo htmlspecialchars($product['id'] ?? ''); ?>"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <div class="add-to-cart">
                            <button class="add-to-cart-btn" data-id="<?php echo htmlspecialchars($product['id'] ?? ''); ?>"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php foreach ($paginationLinks as $link): ?>
                <a href="<?php echo htmlspecialchars($link['url']); ?>" class="page-link <?php echo htmlspecialchars($link['class']); ?>">
                    <?php echo $link['text']; ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php include  'views/layouts/newsletter.php'; ?>
      <?php include  'views/layouts/footer.php'; ?>
</body>
</html>