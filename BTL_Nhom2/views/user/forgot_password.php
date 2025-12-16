<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên Mật Khẩu - CLOVER</title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/style.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/login.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/footer.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/notifications.css">
</head>
<body>
    <div class="login-container">
        <h2>Quên Mật Khẩu</h2>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <form action="/BTL_Nhom2/index.php?controller=user&action=handleForgotPassword" method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email"  placeholder ="Nhập Email đã đăng ký tài khoản" required>
            </div>
            <button type="submit" class="login-btn">Gửi Yêu Cầu</button>
        </form>
        <p>Quay lại <a href="/BTL_Nhom2/index.php?controller=user&action=login">Đăng nhập</a></p>
    </div>
    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>