document.addEventListener('DOMContentLoaded', function () {
    console.log("detail.js loaded successfully");

    // Slider cho related products
    const prevBtn = document.querySelector('.related-products .slider-btn.prev');
    const nextBtn = document.querySelector('.related-products .slider-btn.next');
    const productsRow = document.querySelector('.related-products .products-row');

    if (prevBtn && nextBtn && productsRow) {
        const scrollAmount = productsRow.clientWidth / 5 + 15; // 1 sản phẩm + gap 15px
        prevBtn.addEventListener('click', () => {
            productsRow.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', () => {
            productsRow.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });
    }

    // Tab chuyển đổi chi tiết / đánh giá
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.style.display = 'none');
            button.classList.add('active');
            const tabId = button.getAttribute('data-tab');
            document.getElementById(tabId).style.display = 'block';
        });
    });

    // Xử lý nút "Mua ngay"
    const buyNowButtons = document.querySelectorAll('.btn-buy-now');
    console.log("Found Buy Now buttons:", buyNowButtons.length); // Kiểm tra số nút "Mua ngay"

    buyNowButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            console.log("Buy Now button clicked for product ID:", this.getAttribute('data-id')); // Kiểm tra sự kiện click

            const productId = this.getAttribute('data-id');
            const quantityInput = document.getElementById('quantity');
            const quantity = parseInt(quantityInput.value);

            console.log("Product ID:", productId, "Quantity:", quantity, "Max:", quantityInput.max); // Kiểm tra dữ liệu

            if (isNaN(quantity) || quantity < 1 || quantity > parseInt(quantityInput.max)) {
                showNotification('Số lượng không hợp lệ.', 'error');
                console.log("Invalid quantity detected");
                return;
            }

            // Chuyển hướng trực tiếp đến trang thanh toán với thông tin sản phẩm
            const url = `http://localhost/BTL_Nhom2/index.php?controller=checkout&action=index&product_id=${productId}&quantity=${quantity}`;
            console.log("Redirecting to:", url);
            window.location.href = url;
        });
    });
});

// Hàm thêm/xóa sản phẩm khỏi danh sách yêu thích
function toggleWishlist(productId) {
    fetch('/BTL_Nhom2/index.php?controller=wishlist&action=toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}`
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const wishlistButton = document.querySelector(`.add-to-wishlist[data-id="${productId}"]`);
                if (wishlistButton) {
                    if (data.in_wishlist) {
                        wishlistButton.classList.add('active');
                        showNotification('Sản phẩm đã được thêm vào danh sách yêu thích!', 'success');
                    } else {
                        wishlistButton.classList.remove('active');
                        showNotification('Sản phẩm đã được xóa khỏi danh sách yêu thích!', 'success');
                    }
                }
            } else {
                showNotification(data.message || 'Có lỗi khi cập nhật danh sách yêu thích.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Có lỗi khi cập nhật danh sách yêu thích.', 'error');
        });
}

// Hàm hiển thị xem nhanh sản phẩm
function showQuickview(productId) {
    fetch(`/BTL_Nhom2/index.php?controller=product&action=quickview&id=${productId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                createQuickviewModal(data.product);
            } else {
                showNotification(data.message || 'Có lỗi khi tải thông tin sản phẩm.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Có lỗi khi tải thông tin sản phẩm.', 'error');
        });
}

// Hàm tạo modal xem nhanh sản phẩm
function createQuickviewModal(product) {
    const modalHTML = `
        <div class="quickview-overlay">
            <div class="quickview-modal">
                <div class="quickview-header">
                    <h3>${product.name}</h3>
                    <button class="close-modal">×</button>
                </div>
                <div class="quickview-content">
                    <div class="quickview-image">
                        <img src="/BTL_Nhom2/assets/img/${product.image || 'default.jpg'}" alt="${product.name}">
                    </div>
                    <div class="quickview-info">
                        <div class="product-price">${product.price_formatted || number_format(product.price)} VND</div>
                        <div class="product-description">${product.description || 'Không có mô tả'}</div>
                        <div class="product-actions">
                            <div class="quantity-selector">
                                <button class="quantity-btn minus">-</button>
                                <input type="number" class="quantity-input" value="1" min="1" max="${product.quantity || 99}">
                                <button class="quantity-btn plus">+</button>
                            </div>
                            <button class="add-to-cart-btn" data-id="${product.id}">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                            </button>
                        </div>
                        <div class="product-meta">
                            <p><strong>Loại:</strong> ${product.type_name || 'Không rõ'}</p>
                            <p><strong>Mã sản phẩm:</strong> ${product.id}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    const overlay = document.querySelector('.quickview-overlay');
    const closeButton = document.querySelector('.close-modal');
    closeButton.addEventListener('click', () => overlay.remove());
    overlay.addEventListener('click', e => {
        if (e.target === overlay) overlay.remove();
    });
    const minusButton = document.querySelector('.quantity-btn.minus');
    const plusButton = document.querySelector('.quantity-btn.plus');
    const quantityInput = document.querySelector('.quantity-input');
    minusButton.addEventListener('click', () => {
        let value = parseInt(quantityInput.value);
        if (value > 1) quantityInput.value = value - 1;
    });
    plusButton.addEventListener('click', () => {
        let value = parseInt(quantityInput.value);
        if (value < parseInt(quantityInput.max)) quantityInput.value = value + 1;
    });
}

// Hàm hiển thị thông báo
function showNotification(message, type = 'success') {
    const notificationHTML = `
        <div class="notification ${type}">
            <div class="notification-content">
                <span>${message}</span>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', notificationHTML);
    const notification = document.querySelector('.notification:last-child');
    setTimeout(() => notification.classList.add('show'), 10);
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Hàm định dạng số tiền
function number_format(number) {
    return new Intl.NumberFormat('vi-VN').format(number);
}