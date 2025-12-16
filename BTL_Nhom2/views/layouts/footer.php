<!-- FONT AWESOME CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<!-- FOOTER CSS -->
<link rel="stylesheet" href="assets/css/footer.css">
<!-- Slick Slider CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
<!-- FOOTER -->
<footer id="footer" class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h3 class="footer-title">Về chúng tôi</h3>
                <p>Thực phẩm sạch - Đảm bảo chất lượng, an toàn cho sức khỏe gia đình bạn.</p>
            </div>
            <div class="col-md-3">
                <h3 class="footer-title">Danh mục</h3>
                <ul class="footer-links">
             <li><a href="/BTL_Nhom2/index.php?controller=product&action=index&type_id=1" class="nav-link">Trái cây</a></li>
            <li><a href="/BTL_Nhom2/index.php?controller=product&action=index&type_id=2" class="nav-link">Rau củ</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3 class="footer-title">Thông tin</h3>
                <ul class="footer-links">
                    <li><a href="views/about.php">Về chúng tôi</a></li>
                    <li><a href="views/contact.php">Liên hệ</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3 class="footer-title">Liên hệ</h3>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-phone"></i> 0999 999 999</a></li>
                    <li><a href="mailto:thucphamsach@email.com"><i class="fas fa-envelope"></i> thucphamsach@email.com</a></li>
                </ul>
                <div class="footer-social">
                    <a href="https://facebook.com" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="https://twitter.com" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="https://youtube.com" target="_blank" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- /FOOTER -->

<!-- BOTTOM FOOTER -->
<div id="bottom-footer" class="bottom-footer-section">
    <div class="container">
        <ul class="footer-payments">
            <li><a href="#"><i class="fab fa-cc-visa"></i></a></li>
            <li><a href="#"><i class="fab fa-cc-mastercard"></i></a></li>
            <li><a href="#"><i class="fab fa-cc-paypal"></i></a></li>
            <li><a href="#"><i class="fas fa-credit-card"></i></a></li>
        </ul>
        <span class="copyright">© 2025 Thực phẩm sạch. All rights reserved.</span>
    </div>
</div>
<!-- /BOTTOM FOOTER -->

<!-- Thêm jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Thêm Slick Slider -->
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<?php
// Đóng output buffering nếu đang mở
if (ob_get_level() > 0) {
    ob_end_flush();
}
?>
