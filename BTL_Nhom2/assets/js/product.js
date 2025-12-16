document.addEventListener('DOMContentLoaded', function () {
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
});