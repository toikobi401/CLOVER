<?php 

if (isset($_SESSION['user'])) {
    include 'views/layouts/headeruser.php';
} else {
    include 'views/layouts/header.php';
}

?>
   <link rel="stylesheet" href="/BTL_Nhom2/assets/css/about.css">
<main class="about-container">
    <section class="about-hero">
        <div class="container">
            <h1>Giới thiệu về CLOVER</h1>
            <p class="subtitle">Nơi cung cấp rau củ quả tươi ngon, an toàn và chất lượng</p>
        </div>
    </section>

    <section class="about-content">
        <div class="container">
            <div class="about-section">
                <div class="about-image">
                    <img src="assets/img/about-store.jpg" alt="Cửa hàng CLOVER">
                </div>
                <div class="about-text">
                    <h2>Câu chuyện của chúng tôi</h2>
                    <p>CLOVER được thành lập vào năm 2018 với sứ mệnh mang đến những sản phẩm rau củ quả tươi ngon nhất đến tận tay người tiêu dùng Việt Nam. Chúng tôi tin rằng thực phẩm sạch là nền tảng của một cuộc sống khỏe mạnh.</p>
                    <p>Từ một cửa hàng nhỏ tại Hà Nội, đến nay CLOVER đã phát triển thành chuỗi cung cấp rau củ quả lớn với hơn 20 chi nhánh trên toàn quốc, phục vụ hàng ngàn khách hàng mỗi ngày.</p>
                </div>
            </div>

            <div class="about-section reverse">
                <div class="about-image">
                    <img src="assets/img/about-farm.jpg" alt="Trang trại HappyFresh">
                </div>
                <div class="about-text">
                    <h2>Nguồn gốc sản phẩm</h2>
                    <p>Tất cả sản phẩm của HappyFresh đều được trồng tại các trang trại đạt chuẩn VietGAP và hữu cơ. Chúng tôi làm việc trực tiếp với nông dân để đảm bảo quy trình sản xuất an toàn, không sử dụng hóa chất độc hại.</p>
                    <p>Mỗi sản phẩm đều được kiểm soát chất lượng nghiêm ngặt trước khi đến tay khách hàng, đảm bảo độ tươi ngon và giá trị dinh dưỡng cao nhất.</p>
                </div>
            </div>

            <div class="about-values">
                <h2>Giá trị cốt lõi</h2>
                <div class="values-grid">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Tươi ngon</h3>
                        <p>Cam kết cung cấp sản phẩm tươi mới mỗi ngày, thu hoạch và vận chuyển trong ngày.</p>
                    </div>
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>An toàn</h3>
                        <p>Tất cả sản phẩm đều có nguồn gốc rõ ràng, được kiểm định an toàn thực phẩm.</p>
                    </div>
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <h3>Nhanh chóng</h3>
                        <p>Giao hàng nhanh chóng trong vòng 2 giờ để đảm bảo độ tươi ngon của sản phẩm.</p>
                    </div>
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Tận tâm</h3>
                        <p>Đội ngũ nhân viên tận tâm, sẵn sàng hỗ trợ và tư vấn cho khách hàng.</p>
                    </div>
                </div>
            </div>

            <div class="about-team">
                <h2>Đội ngũ của chúng tôi</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <img src="assets/img/team-1.jpg" alt="Tạ Thị Hòa">
                        <h3>Tạ Thị Hòa</h3>
                        <p>Nhóm trưởng</p>
                    </div>
                    <div class="team-member">
                        <img src="assets/img/team-2.jpg" alt="Nguyễn Thùy Anh">
                        <h3>Nguyễn Thùy Anh</h3>
                        <p>Thành viên</p>
                    </div>
                    <div class="team-member">
                        <img src="assets/img/team-3.jpg" alt="Nguyễn Thị Mai">
                        <h3>Nguyễn Thị Mai</h3>
                        <p>Thành viên</p>
                    </div>
                    <div class="team-member">
                        <img src="assets/img/team-3.jpg" alt="Trần Thị Huyền Châm">
                        <h3>Trần Thị Huyền Châm</h3>
                        <p>Thành viên</p>
                    </div>
                    <div class="team-member">
                        <img src="assets/img/team-3.jpg" alt="Ngô Thị Thu Hà">
                        <h3>Ngô Thị Thu Hà</h3>
                        <p>Thành viên</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Trải nghiệm sự khác biệt cùng HappyFresh</h2>
            <p>Đặt hàng ngay hôm nay để nhận được những sản phẩm tươi ngon nhất</p>
            <!-- <a href="index.php?controller=product&action=index" class="btn btn-primary">Mua sắm ngay</a> -->
            <a href="index.php?" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    </section>
</main>