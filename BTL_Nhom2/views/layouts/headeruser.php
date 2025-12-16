<?php
// Bắt đầu output buffering để tránh lỗi "headers already sent"
if (!headers_sent()) {
    ob_start();
}

$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'CLOVER'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/style.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/notifications.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/cart.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/darkmode.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <?php if (isset($pageTitle) && $pageTitle == "Giới thiệu - CLOVER"): ?>
        <link rel="stylesheet" href="/BTL_Nhom2/assets/css/about.css">
    <?php endif; ?>
    <?php if (isset($_GET['controller']) && $_GET['controller'] == 'product' && isset($_GET['action']) && $_GET['action'] == 'search'): ?>
        <link rel="stylesheet" href="/BTL_Nhom2/assets/css/search.css">
    <?php endif; ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="/BTL_Nhom2/assets/js/darkmode.js"></script>
    <script src="/BTL_Nhom2/assets/js/main.js"></script>
    <script src="/BTL_Nhom2/assets/js/cart.js"></script>
    <script src="/BTL_Nhom2/assets/js/product.js"></script>
    <script src="/BTL_Nhom2/assets/js/headeruser.js"></script>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/headeruser.css">
</head>
<body>
<header class="header">
    <div class="header-top">
        <div class="header-logo">
            <a href="/BTL_Nhom2/index.php">
                <img src="/BTL_Nhom2/assets/img/logo.jpg?v=<?php echo time(); ?>" alt="CLOVER Logo">
            </a>
        </div>
        <form action="/BTL_Nhom2/index.php" method="GET" class="header-search">
            <input type="hidden" name="controller" value="product">
            <input type="hidden" name="action" value="search">
            <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." class="search-input" required>
            <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
        </form>
        <div class="header-actions">
            <button id="theme-toggle" class="theme-toggle-btn" title="Chuyển chế độ sáng/tối">
                <i class="fas fa-moon"></i>
            </button>
            <a href="/BTL_Nhom2/index.php?controller=cart&action=index" class="header-icon cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count"><?php echo htmlspecialchars($cart_count); ?></span>
            </a>
            <div class="account-info">
                <span class="greeting">Chào, <?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? 'Khách'); ?>!</span>
                <div class="account-dropdown">
                    <button class="account-btn">Tài khoản <i class="fas fa-chevron-down"></i></button>
                    <div class="dropdown-content">
                        <a href="/BTL_Nhom2/index.php?controller=user&action=profile">Thông tin cá nhân</a>
                        <a href="/BTL_Nhom2/index.php?controller=user&action=orders">Quản lý đơn hàng</a>
                        <a href="/BTL_Nhom2/index.php?controller=user&action=logout">Đăng xuất</a>
                    </div>
                </div>
            </div>
            <div class="hamburger">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </div>
    <nav class="header-nav">
        <ul class="nav-list">
            <li><a href="/BTL_Nhom2/index.php" class="nav-link">Trang chủ</a></li>
            <?php
            $conn = require 'config/config.php';
            $stmt = $conn->query("SELECT id, name FROM categories");
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($categories as $category): ?>
                <li><a href="/BTL_Nhom2/index.php?controller=product&action=index&type_id=<?php echo htmlspecialchars($category['id']); ?>" class="nav-link"><?php echo htmlspecialchars($category['name']); ?></a></li>
            <?php endforeach; ?>
            <li><a href="/BTL_Nhom2/index.php?controller=about&action=index" class="nav-link">Giới thiệu</a></li>
            <li><a href="/BTL_Nhom2/index.php?controller=contact&action=send" class="nav-link">Liên hệ</a></li>
        </ul>
    </nav>
</header>