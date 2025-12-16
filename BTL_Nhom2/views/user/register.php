<?php

$pageTitle = "Đăng ký - Thực phẩm sạch";

?>

<link rel="stylesheet" href="/BTL_Nhom2/assets/css/register.css">
<link rel="stylesheet" href="/BTL_Nhom2/assets/css/footer.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<title>CLOVER - Đăng ký </title>

<div class="register-container">
    <h2>Đăng ký</h2>
    <?php if (isset($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form id="register-form" action="/BTL_Nhom2/index.php?controller=user&action=handleRegister" method="POST">
        <div class="form-group" id="name-group">
            <label for="name">Họ và tên:</label>
            <input type="text" id="name" name="name" required>
            <span class="error-message" id="name-error">Họ tên phải có ít nhất 2 ký tự</span>
        </div>
        <div class="form-group" id="email-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <span class="error-message" id="email-error">Vui lòng nhập email hợp lệ</span>
        </div>
        <div class="form-group" id="phone-group">
            <label for="phone">Số điện thoại:</label>
            <input type="text" id="phone" name="phone" required>
            <span class="error-message" id="phone-error">Số điện thoại phải có 10 chữ số</span>
        </div>
        <div class="form-group" id="address-group">
            <label for="address">Địa chỉ:</label>
            <input type="text" id="address" name="address" required>
            <span class="error-message" id="address-error">Địa chỉ phải có ít nhất 10 ký tự</span>
        </div>
        <div class="form-group" id="password-group">
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required>
            <span class="password-strength" id="password-strength"></span>
            <span class="error-message" id="password-error">Mật khẩu phải có ít nhất 6 ký tự</span>
        </div>
        <div class="form-group" id="confirm-password-group">
            <label for="confirm_password">Xác nhận mật khẩu:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <span class="error-message" id="confirm-password-error">Mật khẩu xác nhận không khớp</span>
        </div>
        <button type="submit" class="register-btn">Đăng ký</button>
    </form>
    <p>Đã có tài khoản? <a href="/BTL_Nhom2/index.php?controller=user&action=login">Đăng nhập ngay</a></p>
</div>

<script>
$(document).ready(function() {
    // Get all form elements
    const nameInput = $('#name');
    const emailInput = $('#email');
    const phoneInput = $('#phone');
    const addressInput = $('#address');
    const passwordInput = $('#password');
    const confirmPasswordInput = $('#confirm_password');
    const registerForm = $('#register-form');
    
    // Validation regex patterns
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^(0[3|5|7|8|9])[0-9]{8}$/; // Vietnamese phone format
    
    // Mark input as touched on blur and validate
    nameInput.on('blur', function() {
        $(this).addClass('touched');
        validateName();
    });
    
    emailInput.on('blur', function() {
        $(this).addClass('touched');
        validateEmail();
    });
    
    phoneInput.on('blur', function() {
        $(this).addClass('touched');
        validatePhone();
    });
    
    addressInput.on('blur', function() {
        $(this).addClass('touched');
        validateAddress();
    });
    
    passwordInput.on('blur', function() {
        $(this).addClass('touched');
        validatePassword();
    });
    
    confirmPasswordInput.on('blur', function() {
        $(this).addClass('touched');
        validateConfirmPassword();
    });
    
    // Real-time validation on input
    nameInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validateName();
        }
    });
    
    emailInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validateEmail();
        }
    });
    
    phoneInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validatePhone();
        }
    });
    
    addressInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validateAddress();
        }
    });
    
    passwordInput.on('input', function() {
        checkPasswordStrength();
        if ($(this).hasClass('touched')) {
            validatePassword();
        }
        // Also re-validate confirm password if it has value
        if (confirmPasswordInput.val() !== '' && confirmPasswordInput.hasClass('touched')) {
            validateConfirmPassword();
        }
    });
    
    confirmPasswordInput.on('input', function() {
        if ($(this).hasClass('touched')) {
            validateConfirmPassword();
        }
    });
    
    // Validate name function
    function validateName() {
        const name = nameInput.val().trim();
        const nameGroup = $('#name-group');
        
        if (name === '') {
            nameGroup.addClass('error');
            $('#name-error').text('Vui lòng nhập họ và tên');
            return false;
        } else if (name.length < 2) {
            nameGroup.addClass('error');
            $('#name-error').text('Họ tên phải có ít nhất 2 ký tự');
            return false;
        } else if (!/^[a-zA-ZÀ-ỹ\s]+$/.test(name)) {
            nameGroup.addClass('error');
            $('#name-error').text('Họ tên chỉ được chứa chữ cái');
            return false;
        } else {
            nameGroup.removeClass('error');
            return true;
        }
    }
    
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
    
    // Validate phone function
    function validatePhone() {
        const phone = phoneInput.val().trim();
        const phoneGroup = $('#phone-group');
        
        if (phone === '') {
            phoneGroup.addClass('error');
            $('#phone-error').text('Vui lòng nhập số điện thoại');
            return false;
        } else if (!phoneRegex.test(phone)) {
            phoneGroup.addClass('error');
            $('#phone-error').text('Số điện thoại không hợp lệ (VD: 0912345678)');
            return false;
        } else {
            phoneGroup.removeClass('error');
            return true;
        }
    }
    
    // Validate address function
    function validateAddress() {
        const address = addressInput.val().trim();
        const addressGroup = $('#address-group');
        
        if (address === '') {
            addressGroup.addClass('error');
            $('#address-error').text('Vui lòng nhập địa chỉ');
            return false;
        } else if (address.length < 10) {
            addressGroup.addClass('error');
            $('#address-error').text('Địa chỉ phải có ít nhất 10 ký tự');
            return false;
        } else {
            addressGroup.removeClass('error');
            return true;
        }
    }
    
    // Check password strength
    function checkPasswordStrength() {
        const password = passwordInput.val();
        const strengthIndicator = $('#password-strength');
        
        if (password.length === 0) {
            strengthIndicator.removeClass('show');
            return;
        }
        
        strengthIndicator.addClass('show');
        
        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 10) strength++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;
        
        strengthIndicator.removeClass('weak medium strong');
        
        if (strength <= 2) {
            strengthIndicator.addClass('weak').text('Mật khẩu yếu');
        } else if (strength <= 3) {
            strengthIndicator.addClass('medium').text('Mật khẩu trung bình');
        } else {
            strengthIndicator.addClass('strong').text('Mật khẩu mạnh');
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
    
    // Validate confirm password function
    function validateConfirmPassword() {
        const password = passwordInput.val();
        const confirmPassword = confirmPasswordInput.val();
        const confirmPasswordGroup = $('#confirm-password-group');
        
        if (confirmPassword === '') {
            confirmPasswordGroup.addClass('error');
            $('#confirm-password-error').text('Vui lòng xác nhận mật khẩu');
            return false;
        } else if (confirmPassword !== password) {
            confirmPasswordGroup.addClass('error');
            $('#confirm-password-error').text('Mật khẩu xác nhận không khớp');
            return false;
        } else {
            confirmPasswordGroup.removeClass('error');
            return true;
        }
    }
    
    // Form submission validation
    registerForm.on('submit', function(e) {
        // Mark all as touched
        nameInput.addClass('touched');
        emailInput.addClass('touched');
        phoneInput.addClass('touched');
        addressInput.addClass('touched');
        passwordInput.addClass('touched');
        confirmPasswordInput.addClass('touched');
        
        // Validate all fields
        const nameValid = validateName();
        const emailValid = validateEmail();
        const phoneValid = validatePhone();
        const addressValid = validateAddress();
        const passwordValid = validatePassword();
        const confirmPasswordValid = validateConfirmPassword();
        
        // Prevent submission if any field is invalid
        if (!nameValid || !emailValid || !phoneValid || !addressValid || !passwordValid || !confirmPasswordValid) {
            e.preventDefault();
            
            // Focus on first invalid field
            if (!nameValid) {
                nameInput.focus();
            } else if (!emailValid) {
                emailInput.focus();
            } else if (!phoneValid) {
                phoneInput.focus();
            } else if (!addressValid) {
                addressInput.focus();
            } else if (!passwordValid) {
                passwordInput.focus();
            } else if (!confirmPasswordValid) {
                confirmPasswordInput.focus();
            }
            
            return false;
        }
        
        return true;
    });
});
</script>

<?php include  'views/layouts/footer.php'; ?>