$(document).ready(function() {
    // Xử lý sự kiện gửi biểu mẫu
    $('#checkout-form').on('submit', function(e) {
        e.preventDefault();

        // Khởi tạo biến kiểm tra hợp lệ
        let isValid = true;
        // Ẩn tất cả thông báo lỗi
        $('.error-message').hide();

        // Kiểm tra trường Họ tên
        const fullName = $('#full-name');
        if (!fullName.val().trim()) {
            $('#full-name-error').show();
            isValid = false;
        }

        // Kiểm tra trường Email
        const email = $('#email');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.val().trim() || !emailPattern.test(email.val())) {
            $('#email-error').show();
            isValid = false;
        }

        // Kiểm tra trường Số điện thoại
        const phone = $('#phone');
        const phonePattern = /^[0-9]{10,11}$/;
        if (!phone.val().trim() || !phonePattern.test(phone.val())) {
            $('#phone-error').show();
            isValid = false;
        }

        // Kiểm tra trường Địa chỉ
        const address = $('#address');
        if (!address.val().trim()) {
            $('#address-error').show();
            isValid = false;
        }

        // Kiểm tra phương thức thanh toán
        const paymentMethod = $('input[name="payment-method"]:checked').val();
        if (!paymentMethod) {
            alert('Vui lòng chọn phương thức thanh toán.');
            isValid = false;
        }

        // Nếu tất cả trường hợp lệ, tiến hành gửi dữ liệu
        if (isValid) {
            const formData = {
                'full-name': fullName.val().trim(),
                'email': email.val().trim(),
                'phone': phone.val().trim(),
                'address': address.val().trim(),
                'note': $('#note').val().trim() || '',
                'payment-method': paymentMethod
            };

            // Thêm product_id và quantity từ tham số URL nếu có
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('product_id') && urlParams.has('quantity')) {
                formData['product_id'] = urlParams.get('product_id');
                formData['quantity'] = urlParams.get('quantity');
            }

            console.log("Dữ liệu gửi đi:", JSON.stringify(formData));

            // Gửi yêu cầu AJAX đến server
            $.ajax({
                url: '/BTL_Nhom2/index.php?controller=checkout&action=process',
                method: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    console.log("Dữ liệu trả về:", response);
                    if (response.success) {
                        if (response.vnpay_url) {
                            console.log("Chuyển hướng đến VNPay:", response.vnpay_url);
                            window.location.href = response.vnpay_url;
                        } else {
                            console.log("Chuyển hướng đến cod_return:", response.redirect || '/BTL_Nhom2/index.php?controller=checkout&action=cod_return');
                            window.location.href = response.redirect || '/BTL_Nhom2/index.php?controller=checkout&action=cod_return';
                        }
                    } else {
                        const message = response && response.message ? response.message : 'Có lỗi xảy ra khi xử lý đơn hàng.';
                        alert(message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Lỗi AJAX:', error);
                    alert('Đã xảy ra lỗi khi xử lý thanh toán: ' + (error || 'Không xác định'));
                }
            });
        }
    });

    // Hàm cập nhật văn bản nút thanh toán
    function updatePaymentButton() {
        const paymentMethod = $('input[name="payment-method"]:checked').val();
        const paymentButton = $('#payment-button');
        if (paymentMethod === 'VNPay') {
            paymentButton.text('Thanh toán qua VNPay');
        } else {
            paymentButton.text('Thanh toán');
        }
    }

    // Khởi tạo văn bản nút thanh toán khi tải trang
    updatePaymentButton();

    // Cập nhật văn bản nút khi thay đổi phương thức thanh toán
    $('input[name="payment-method"]').on('change', updatePaymentButton);
});