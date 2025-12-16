$(document).ready(function () {
    $(document).on('click', '.add-to-cart-btn, .btn-add-to-cart', function () {
        let productId = $(this).data('id');
        let quantity = 1;

        if ($(this).hasClass('btn-add-to-cart')) {
            quantity = parseInt($('#quantity').val()) || 1;
        } else if ($(this).closest('.quickview-modal').length) {
            quantity = parseInt($(this).closest('.quickview-modal').find('.quantity-input').val()) || 1;
        }

        if (quantity < 1 || isNaN(quantity)) {
            showNotification('Số lượng không hợp lệ.', 'error');
            return;
        }

        console.log('Adding to cart: productId=', productId, 'quantity=', quantity);

        $.ajax({
            url: '/BTL_Nhom2/index.php?controller=cart&action=add',
            type: 'POST',
            data: { product_id: productId, quantity: quantity },
            dataType: 'json',
            timeout: 5000,
            success: function (response) {
                console.log('Add AJAX response:', response);
                if (typeof response === 'object' && response !== null && 'success' in response) {
                    showNotification(
                        response.message || (response.success ? 'Thêm sản phẩm thành công!' : 'Có lỗi khi thêm sản phẩm.'),
                        response.success ? 'success' : 'error'
                    );
                    if (response.success && response.cart_count !== undefined) {
                        $('.cart-count').text(response.cart_count);
                    }
                } else {
                    console.error('Phản hồi không hợp lệ:', response);
                    showNotification('Phản hồi từ server không hợp lệ.', 'error');
                }
            },
            error: function (xhr, status, error) {
                console.error('Add AJAX error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });
                showNotification('Lỗi kết nối khi thêm sản phẩm. Vui lòng thử lại.', 'error');
            }
        });
    });

    $('.quantity-input').on('change', function () {
        let productId = $(this).data('id');
        let quantity = parseInt($(this).val());

        if (isNaN(quantity) || quantity < 1 || quantity > parseInt($(this).attr('max'))) {
            showNotification('Số lượng không hợp lệ hoặc vượt quá tồn kho.', 'error');
            $(this).val($(this).data('original-value') || 1);
            return;
        }

        $.ajax({
            url: '/BTL_Nhom2/index.php?controller=cart&action=update',
            type: 'POST',
            data: { product_id: productId, quantity: quantity },
            dataType: 'json',
            timeout: 5000,
            success: function (response) {
                console.log('Update AJAX response:', response);
                if (typeof response === 'object' && response !== null && 'success' in response) {
                    showNotification(
                        response.message || (response.success ? 'Cập nhật giỏ hàng thành công!' : 'Có lỗi khi cập nhật giỏ hàng.'),
                        response.success ? 'success' : 'error'
                    );
                    if (response.success) {
                        window.location.reload();
                    }
                } else {
                    console.error('Phản hồi không hợp lệ:', response);
                    showNotification('Phản hồi từ server không hợp lệ.', 'error');
                }
            },
            error: function (xhr, status, error) {
                console.error('Update AJAX error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });
                showNotification('Lỗi kết nối khi cập nhật giỏ hàng.', 'error');
            }
        });
    });

    $(document).on('click', '.remove-from-cart', function () {
        let productId = $(this).data('id');

        console.log('Attempting to remove from cart: productId=', productId);

        // Hiển thị thông báo xác nhận
        if (!confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng không?')) {
            console.log('Remove canceled by user for productId=', productId);
            return;
        }

        $.ajax({
            url: '/BTL_Nhom2/index.php?controller=cart&action=remove',
            type: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            timeout: 5000,
            success: function (response) {
                console.log('Remove AJAX response:', response);
                if (typeof response === 'object' && response !== null && 'success' in response) {
                    showNotification(
                        response.message || (response.success ? 'Xóa sản phẩm thành công!' : 'Có lỗi khi xóa sản phẩm.'),
                        response.success ? 'success' : 'error'
                    );
                    if (response.success) {
                        $('.cart-count').text(response.cart_count || 0);
                        window.location.reload();
                    }
                } else {
                    console.error('Phản hồi không hợp lệ:', response);
                    showNotification('Phản hồi từ server không hợp lệ.', 'error');
                }
            },
            error: function (xhr, status, error) {
                console.error('Remove AJAX error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });
                showNotification('Lỗi kết nối khi xóa sản phẩm.', 'error');
            }
        });
    });

    function showNotification(message, type = 'success') {
        console.log('Showing notification:', message, 'Type:', type);
        try {
            // Xóa các thông báo cũ
            $('.notification').remove();

            // Tạo HTML cho thông báo
            const notificationHTML = `
                <div class="notification ${type}">
                    <div class="notification-content">
                        <span>${message}</span>
                    </div>
                </div>
            `;
            // Thêm vào body bằng jQuery
            $('body').append(notificationHTML);

            // Lấy phần tử thông báo vừa thêm
            const notification = $('.notification:last-child');
            if (!notification.length) {
                console.error('Không thể tìm thấy phần tử thông báo sau khi thêm.');
                return;
            }

            // Hiển thị thông báo
            setTimeout(() => {
                notification.addClass('show');
                console.log('Notification shown:', message);
            }, 10);

            // Ẩn và xóa thông báo sau 5 giây
            setTimeout(() => {
                notification.removeClass('show');
                setTimeout(() => {
                    notification.remove();
                    console.log('Notification removed:', message);
                }, 500);
            }, 5000);
        } catch (e) {
            console.error('Lỗi trong showNotification:', e);
        }
    }
});