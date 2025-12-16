<?php
$imageBasePath = '/BTL_Nhom2/assets/img/';
?>

<div class="section">
    <div class="container">
        <div class="slideshow-container">
            <div class="mySlides">
                <img src="/BTL_Nhom2/assets/img/slide1.jpg" alt="Banner 1">
            </div>
            <div class="mySlides">
                <img src="/BTL_Nhom2/assets/img/banner1.jpg" alt="Banner 2">
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     VALUE PROPOSITIONS SECTION
     ========================================== -->
<!-- <div class="value-propositions">
    <div class="container">
        <h2 style="text-align: center; font-size: 32px; color: var(--text-primary); margin-bottom: var(--space-md);">
            Tại sao chọn chúng tôi?
        </h2>
        <div class="value-props-grid">
            <div class="value-prop-card">
                <div class="value-prop-icon">
                    🚚
                </div>
                <h3>Giao hàng nhanh 2h</h3>
                <p>Đặt hàng trước 10h, nhận hàng trong 2 giờ. Cam kết tươi sống đến tận tay bạn.</p>
            </div>
            
            <div class="value-prop-card">
                <div class="value-prop-icon">
                    🥬
                </div>
                <h3>100% Organic</h3>
                <p>Trồng theo tiêu chuẩn hữu cơ, không thuốc trừ sâu. Chứng nhận VietGAP, GlobalGAP.</p>
            </div>
            
            <div class="value-prop-card">
                <div class="value-prop-icon">
                    💰
                </div>
                <h3>Giá tốt nhất</h3>
                <p>Nhập từ nông trại trực tiếp. Cam kết hoàn tiền 100% nếu tìm thấy giá rẻ hơn.</p>
            </div>
        </div>
    </div>
</div> -->

<div class="section">
    <div class="container">
        <div class="row">
            <?php foreach ($categories as $category): ?>
            <div class="col-md-6 col-xs-6">
                <div class="shop">
                    <div class="shop-img">
                        <img src="<?php echo $imageBasePath . htmlspecialchars($category['image'] ?? ($category['id'] == 1 ? 'traicay.jpg' : 'raucu.jpg')); ?>"
                            alt="<?php echo htmlspecialchars($category['name']); ?>">
                    </div>
                    <div class="shop-body">
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <a href="/BTL_Nhom2/index.php?controller=product&action=index&type_id=<?php echo htmlspecialchars($category['id']); ?>"
                            class="cta-btn">Shop now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">Sản phẩm tươi mới mỗi ngày</h3>
                    <div class="section-nav">
                        <ul class="section-tab-nav tab-nav">
                            <li class="active"><a data-toggle="tab" href="#tab1">Hoa quả</a></li>
                            <li><a data-toggle="tab" href="#tab2">Rau củ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="products-tabs">
                    <div id="tab1" class="tab-pane active">
                        <div class="products-slick">
                            <?php if (empty($allProductsFruit)): ?>
                            <p>Không có sản phẩm nào.</p>
                            <?php else: ?>
                            <?php foreach ($allProductsFruit as $value): ?>
                            <div class="product">
                                <div class="product-img">
                                    <img src="<?php echo $imageBasePath . htmlspecialchars($value['image'] ?? 'default.jpg'); ?>"
                                        alt="<?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>">
                                </div>
                                <div class="product-body">
                                    <h3 class="product-name">
                                        <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($value['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($value['category_id'] ?? ''); ?>">
                                            <?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>
                                        </a>
                                    </h3>
                                    <h4 class="product-price"><?php echo number_format($value['price'] ?? 0); ?> VND</h4>
                                    <div class="product-btns">
                                        <button class="add-to-wishlist" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="far fa-heart"></i></button>
                                        <button class="quick-view" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <div class="add-to-cart">
                                    <button class="add-to-cart-btn" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="tab2" class="tab-pane">
                        <div class="products-slick">
                            <?php if (empty($allProductsVegetable)): ?>
                            <p>Không có sản phẩm nào.</p>
                            <?php else: ?>
                            <?php foreach ($allProductsVegetable as $value): ?>
                            <div class="product">
                                <div class="product-img">
                                    <img src="<?php echo $imageBasePath . htmlspecialchars($value['image'] ?? 'default.jpg'); ?>"
                                        alt="<?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>">
                                </div>
                                <div class="product-body">
                                    <h3 class="product-name">
                                        <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($value['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($value['category_id'] ?? ''); ?>">
                                            <?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>
                                        </a>
                                    </h3>
                                    <h4 class="product-price"><?php echo number_format($value['price'] ?? 0); ?> VND</h4>
                                    <div class="product-btns">
                                        <button class="add-to-wishlist" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="far fa-heart"></i></button>
                                        <button class="quick-view" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <div class="add-to-cart">
                                    <button class="add-to-cart-btn" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="hot-deal" class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="hot-deal-content">
                        <?php if (isset($hotDealVoucher) && !empty($hotDealVoucher)): ?>
                        <h2 class="hot-deal-title"><i class="fas fa-clock"></i> Khuyến mãi trong tuần</h2>
                        <p class="hot-deal-desc">Mã <?php echo htmlspecialchars($hotDealVoucher['name']); ?>: Giảm <?php echo htmlspecialchars($hotDealVoucher['discount_percentage']); ?>%</p>
                        <div class="hot-deal-countdown" data-expiry="<?php echo htmlspecialchars($hotDealVoucher['expiry_date']); ?>">
                            <div class="countdown-item">
                                <h3 class="countdown-days">00</h3><span>Ngày</span>
                            </div>
                            <div class="countdown-item">
                                <h3 class="countdown-hours">00</h3><span>Giờ</span>
                            </div>
                            <div class="countdown-item">
                                <h3 class="countdown-minutes">00</h3><span>Phút</span>
                            </div>
                            <div class="countdown-item">
                                <h3 class="countdown-seconds">00</h3><span>Giây</span>
                            </div>
                        </div>
                        <a href="/BTL_Nhom2/index.php?controller=product&action=index&type_id=1" class="hot-deal-btn primary-btn cta-btn">Mua ngay</a>
                        <?php else: ?>
                        <h2 class="hot-deal-title"><i class="fas fa-clock"></i> Khuyến mãi trong tuần</h2>
                        <p class="hot-deal-desc">Hiện tại không có chương trình khuyến mãi.</p>
                        <a href="/BTL_Nhom2/index.php?controller=product&action=index&type_id=1" class="hot-deal-btn primary-btn cta-btn">Xem sản phẩm</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h3 class="title"><span class="featured-title">Sản phẩm bán chạy</span></h3>
                        <div class="section-nav">
                            <ul class="section-tab-nav tab-nav">
                                <li class="active"><a data-toggle="tab" href="#pap1">Hoa quả</a></li>
                                <li><a data-toggle="tab" href="#pap2">Rau củ</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="products-tabs">
                        <div id="pap1" class="tab-pane active">
                            <div class="products-slick">
                                <?php if (empty($topSellingFruit)): ?>
                                <p>Không có sản phẩm nào.</p>
                                <?php else: ?>
                                <?php foreach ($topSellingFruit as $value): ?>
                                <div class="product">
                                    <div class="product-img">
                                        <img src="<?php echo $imageBasePath . htmlspecialchars($value['image'] ?? 'default.jpg'); ?>"
                                            alt="<?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>">
                                        <div class="product-label">
                                            <span class="hot-label"><i class="fas fa-fire"></i> BÁN CHẠY</span>
                                        </div>
                                    </div>
                                    <div class="product-body">
                                        <h3 class="product-name">
                                            <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($value['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($value['category_id'] ?? ''); ?>">
                                                <?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>
                                            </a>
                                        </h3>
                                        <h4 class="product-price"><?php echo number_format($value['price'] ?? 0); ?> VND</h4>
                                        <div class="product-btns">
                                            <button class="add-to-wishlist" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="far fa-heart"></i></button>
                                            <button class="quick-view" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="add-to-cart">
                                        <button class="add-to-cart-btn" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div id="pap2" class="tab-pane">
                            <div class="products-slick">
                                <?php if (empty($topSellingVegetable)): ?>
                                <p>Không có sản phẩm nào.</p>
                                <?php else: ?>
                                <?php foreach ($topSellingVegetable as $value): ?>
                                <div class="product">
                                    <div class="product-img">
                                        <img src="<?php echo $imageBasePath . htmlspecialchars($value['image'] ?? 'default.jpg'); ?>"
                                            alt="<?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>">
                                        <div class="product-label">
                                            <span class="hot-label"><i class="fas fa-fire"></i> BÁN CHẠY</span>
                                        </div>
                                    </div>
                                    <div class="product-body">
                                        <h3 class="product-name">
                                            <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($value['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($value['category_id'] ?? ''); ?>">
                                                <?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>
                                            </a>
                                        </h3>
                                        <h4 class="product-price"><?php echo number_format($value['price'] ?? 0); ?> VND</h4>
                                        <div class="product-btns">
                                            <button class="add-to-wishlist" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="far fa-heart"></i></button>
                                            <button class="quick-view" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="add-to-cart">
                                        <button class="add-to-cart-btn" data-id="<?php echo htmlspecialchars($value['id'] ?? ''); ?>"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- ==========================================
     STATISTICS SECTION
     ========================================== -->
<!-- <div class="statistics-section">
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-number">50K+</div>
            <div class="stat-label">Khách hàng tin dùng</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-number">1,000+</div>
            <div class="stat-label">Sản phẩm organic</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-number">500+</div>
            <div class="stat-label">Đơn hàng mỗi ngày</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-number">4.8/5</div>
            <div class="stat-label">Đánh giá trung bình</div>
        </div>
    </div>
</div> -->

<!-- ==========================================
     TESTIMONIALS SECTION
     ========================================== -->
<!-- <div class="social-proof">
    <div class="container">
        <h2 style="text-align: center; font-size: 32px; color: var(--text-primary); margin-bottom: var(--space-md);">
            Khách hàng nói gì về chúng tôi
        </h2>
        
        <div class="testimonials-slider">
            <div class="testimonial-card">
                <div class="testimonial-quote">
                    Rau củ ở đây rất tươi, giao hàng nhanh chóng. Tôi đặt hàng lúc 9h sáng, 11h đã có hàng. Chất lượng vượt mong đợi!
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">NH</div>
                    <div class="testimonial-info">
                        <div class="testimonial-name">Nguyễn Thị Hương</div>
                        <div class="testimonial-rating">⭐⭐⭐⭐⭐ 5.0</div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-quote">
                    Mình rất hài lòng với dịch vụ. Hoa quả organic chất lượng cao, giá cả hợp lý. Sẽ tiếp tục ủng hộ!
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">TM</div>
                    <div class="testimonial-info">
                        <div class="testimonial-name">Trần Minh</div>
                        <div class="testimonial-rating">⭐⭐⭐⭐⭐ 5.0</div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-quote">
                    Từ khi biết shop này, gia đình mình chỉ mua rau củ ở đây. Tươi, sạch, an toàn cho sức khỏe. Highly recommended!
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">LH</div>
                    <div class="testimonial-info">
                        <div class="testimonial-name">Lê Hoàng</div>
                        <div class="testimonial-rating">⭐⭐⭐⭐⭐ 5.0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-xs-6">
                    <div class="section-title">
                        <h4 class="title">TRÁI CÂY NỔI BẬT</h4>
                    </div>
                    <div class="products-widget-slick">
                        <?php if (empty($featuredFruit)): ?>
                        <p>Không có sản phẩm nào.</p>
                        <?php else: ?>
                        <?php foreach ($featuredFruit as $value): ?>
                        <div class="product-widget">
                            <div class="product-img">
                                <img src="<?php echo $imageBasePath . htmlspecialchars($value['image'] ?? 'default.jpg'); ?>"
                                    alt="<?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>">
                            </div>
                            <div class="product-body">
                                <p class="product-category"><i class="fas fa-apple-alt"></i> Hoa quả</p>
                                <h3 class="product-name">
                                    <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($value['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($value['category_id'] ?? ''); ?>">
                                        <?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>
                                    </a>
                                </h3>
                                <h4 class="product-price"><?php echo number_format($value['price'] ?? 0); ?> VND</h4>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 col-xs-6">
                    <div class="section-title">
                        <h4 class="title">RAU CỦ NỔI BẬT</h4>
                    </div>
                    <div class="products-widget-slick">
                        <?php if (empty($featuredVegetable)): ?>
                        <p>Không có sản phẩm nào.</p>
                        <?php else: ?>
                        <?php foreach ($featuredVegetable as $value): ?>
                        <div class="product-widget">
                            <div class="product-img">
                                <img src="<?php echo $imageBasePath . htmlspecialchars($value['image'] ?? 'default.jpg'); ?>"
                                    alt="<?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>">
                            </div>
                            <div class="product-body">
                                <p class="product-category"><i class="fas fa-carrot"></i> Rau củ</p>
                                <h3 class="product-name">
                                    <a href="/BTL_Nhom2/index.php?controller=product&action=detail&id=<?php echo htmlspecialchars($value['id'] ?? ''); ?>&type_id=<?php echo htmlspecialchars($value['category_id'] ?? ''); ?>">
                                        <?php echo htmlspecialchars($value['name'] ?? 'Không có tên'); ?>
                                    </a>
                                </h3>
                                <h4 class="product-price"><?php echo number_format($value['price'] ?? 0); ?> VND</h4>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'views/layouts/newsletter.php'; ?>
    <?php include 'views/layouts/footer.php'; ?>

<!-- Testimonials Slider Initialization -->
<script>
$(document).ready(function(){
    // Initialize testimonials slider
    if (typeof $.fn.slick !== 'undefined' && $('.testimonials-slider').length > 0) {
        $('.testimonials-slider').slick({
            dots: true,
            infinite: true,
            speed: 500,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            arrows: false,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    }
});
</script>