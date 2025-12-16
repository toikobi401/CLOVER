
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập  - CLOVER</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/style.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/login.css">
     <link rel="stylesheet" href="/BTL_Nhom2/assets/css/footer.css">
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/notifications.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="/BTL_Nhom2/assets/js/main.js"></script>
    <script src="/BTL_Nhom2/assets/js/cart.js"></script>
    <script src="/BTL_Nhom2/assets/js/product.js"></script>
</head>
<body>
<div class="login-container">
    <h2>Đăng nhập</h2>
    <?php if (isset($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
        <p class="success"><?php echo htmlspecialchars($_GET['success']); ?></p>
    <?php endif; ?>
    <form id="login-form" action="/BTL_Nhom2/index.php?controller=user&action=handleLogin" method="POST">
        <div class="form-group" id="email-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <span class="error-message" id="email-error">Vui lòng nhập email hợp lệ</span>
        </div>
        <div class="form-group" id="password-group">
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required>
            <span class="error-message" id="password-error">Mật khẩu phải có ít nhất 6 ký tự</span>
        </div>
        <button type="submit" class="login-btn">Đăng nhập</button>
    </form>
    <p><a href="/BTL_Nhom2/index.php?controller=user&action=forgotPassword">Quên mật khẩu?</a></p>
    <p>Chưa có tài khoản? <a href="/BTL_Nhom2/index.php?controller=user&action=register">Đăng ký ngay</a></p>
    
</div>

<script>
$(document).ready(function() {
    const emailInput = $('#email');
    const passwordInput = $('#password');
    const loginForm = $('#login-form');
    
    // Email validation regex
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    // Mark input as touched on blur
    emailInput.on('blur', function() {
        $(this).addClass('touched');
        validateEmail();
    });
    
    passwordInput.on('blur', function() {
        $(this).addClass('touched');
        validatePassword();
    });
    
    // Real-time validation on input
    emailInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validateEmail();
        }
    });
    
    passwordInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validatePassword();
        }
    });
    
    // Validate email function
    function validateEmail() {
        const email = emailInput.val().trim();
        const emailGroup = $('#email-group');
        
        if (email === '') {
            emailGroup.addClass('error');
            $('#email-error').text('Vui lòng nhập email');
            return false;
        } else if (!emailRegex.test(email)) {
            emailGroup.addClass('error');
            $('#email-error').text('Vui lòng nhập email hợp lệ');
            return false;
        } else {
            emailGroup.removeClass('error');
            return true;
        }
    }
    
    // Validate password function
    function validatePassword() {
        const password = passwordInput.val();
        const passwordGroup = $('#password-group');
        
        if (password === '') {
            passwordGroup.addClass('error');
            $('#password-error').text('Vui lòng nhập mật khẩu');
            return false;
        } else if (password.length < 6) {
            passwordGroup.addClass('error');
            $('#password-error').text('Mật khẩu phải có ít nhất 6 ký tự');
            return false;
        } else {
            passwordGroup.removeClass('error');
            return true;
        }
    }
    
    // Form submission validation
    loginForm.on('submit', function(e) {
        // Mark all as touched
        emailInput.addClass('touched');
        passwordInput.addClass('touched');
        
        // Validate all fields
        const emailValid = validateEmail();
        const passwordValid = validatePassword();
        
        // Prevent submission if any field is invalid
        if (!emailValid || !passwordValid) {
            e.preventDefault();
            
            // Focus on first invalid field
            if (!emailValid) {
                emailInput.focus();
            } else if (!passwordValid) {
                passwordInput.focus();
            }
            
            return false;
        }
        
        return true;
    });
});
</script>

<?php include 'views/layouts/footer.php'; ?>