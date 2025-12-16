<?php
// views/layouts/main.php
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLOVER - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_PATH; ?>/public/css/style.css" rel="stylesheet">
    <link href="<?php echo BASE_PATH; ?>/public/css/darkmode.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
    <div class="d-flex">
        <nav class="navbar navbar-expand-lg vh-100" style="width: 250px;">
            <div class="container-fluid flex-column align-items-start">
                <a class="navbar-brand" href="<?php echo BASE_PATH; ?>/dashboard">
                    <img src="<?php echo BASE_PATH; ?>/public/img/logoadmin.png?v=<?php echo time(); ?>" alt="CLOVER Admin Logo" height="220">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarNav"
                    aria-controls="sidebarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="sidebarNav">
                    <ul class="navbar-nav flex-column">
                        <strong>Quản lý:</strong>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'dashboard') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/dashboard">
                                <i class="bi bi-house-door"></i> Trang Chủ
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'product') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/product">
                                <i class="bi bi-box"></i> Sản Phẩm
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'order') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/order">
                                <i class="bi bi-cart"></i> Đơn Hàng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'category') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/category">
                                <i class="bi bi-tags"></i> Danh Mục
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'voucher') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/voucher">
                                <i class="bi bi-ticket-perforated"></i> Mã Giảm Giá
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'staff') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/staff">
                                <i class="bi bi-person"></i> Nhân Viên
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'customer') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/customer">
                                <i class="bi bi-people"></i> Khách Hàng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo strpos($content ?? '', 'brand') !== false ? 'active' : ''; ?>"
                                href="<?php echo BASE_PATH; ?>/brand">
                                <i class="bi bi-bookmark-star"></i> Thương hiệu
                            </a>
                        </li>
                        <strong>Tài khoản:</strong>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_PATH; ?>/logout">
                                <i class="bi bi-box-arrow-right"></i> Đăng Xuất
                            </a>
                        </li>
                    </ul>
                    <!-- Dark Mode Toggle -->
                    <div class="text-center mt-3">
                        <button id="admin-theme-toggle" class="theme-toggle-btn" title="Chuyển sang chế độ tối">
                            <i class="bi bi-moon-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <div class="flex-grow-1 p-3">
            <?php
            if (isset($content) && file_exists($content)) {
                include $content;
            } else {
                ?>
                <div class="container text-center mt-5">
                    <h1 class="display-1">404</h1>
                    <h2>Không Tìm Thấy Trang</h2>
                    <p>Xin lỗi, trang bạn yêu cầu không tồn tại hoặc đã bị di chuyển.</p>
                    <a href="<?php echo htmlspecialchars(BASE_PATH); ?>/dashboard" class="btn btn-primary">Quay Về Trang Chủ</a>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if (isset($content) && strpos($content, 'dashboard') !== false): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="<?php echo BASE_PATH; ?>/public/js/chart.js"></script>
    <?php endif; ?>
    <script src="<?php echo BASE_PATH; ?>/public/js/xoa.js"></script>
    <script src="<?php echo BASE_PATH; ?>/public/js/darkmode.js"></script>
</body>

</html>