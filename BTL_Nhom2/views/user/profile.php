<?php
// Path: BTL_Nhom2/views/user/profile.php (assumed)
if (isset($_SESSION['user'])) {
    include 'views/layouts/headeruser.php';
} else {
    include 'views/layouts/header.php';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Thông tin cá nhân - CLOVER'); ?></title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/profile.css">
    <script src="/BTL_Nhom2/assets/js/headeruser.js"></script>
    <script>
        function toggleEditForm() {
            const form = document.querySelector('.edit-form');
            const infoSection = document.querySelector('.info-section');
            if (form.classList.contains('active')) {
                form.classList.remove('active');
                infoSection.style.display = 'block';
            } else {
                form.classList.add('active');
                infoSection.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <?php include 'views/layouts/headeruser.php'; ?>
    <div class="section">
        <div class="container">
            <h2 class="section-title">Thông tin cá nhân</h2>
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <!-- Phần hiển thị thông tin -->
            <div class="info-section">
                <div class="info-item"><label>Họ tên:</label><span><?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? 'Chưa cập nhật'); ?></span></div>
                <div class="info-item"><label>Email:</label><span><?php echo htmlspecialchars($_SESSION['user']['email'] ?? 'Chưa cập nhật'); ?></span></div>
                <div class="info-item"><label>Số điện thoại:</label><span><?php echo htmlspecialchars($_SESSION['user']['phone'] ?? 'Chưa cập nhật'); ?></span></div>
                <div class="info-item"><label>Địa chỉ:</label><span><?php echo htmlspecialchars($_SESSION['user']['address'] ?? 'Chưa cập nhật'); ?></span></div>
                <div class="info-item"><label>Trạng thái:</label><span><?php echo isset($_SESSION['user']['status']) && $_SESSION['user']['status'] ? 'Hoạt động' : 'Bị khóa'; ?></span></div>
                <button class="edit-btn" onclick="toggleEditForm()">Chỉnh sửa</button>
            </div>

            <!-- Form chỉnh sửa (ẩn ban đầu) -->
            <form action="/BTL_Nhom2/index.php?controller=user&action=updateProfile" method="POST" class="profile-form edit-form">
                <div class="form-group">
                    <label for="name">Họ tên *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user']['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_SESSION['user']['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="address">Địa chỉ</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($_SESSION['user']['address'] ?? ''); ?>">
                </div>
                <div class="button-group">
                    <button type="submit" class="submit-btn">Cập nhật</button>
                    <button type="button" class="edit-btn" onclick="toggleEditForm()">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>