document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const name = this.getAttribute('data-name');
            const href = this.getAttribute('href');
            if (confirm(`Bạn có chắc chắn muốn xóa "${name}"? Hành động này sẽ xóa tất cả sản phẩm liên quan!`)) {
                window.location.href = href;
            }
        });
    });
});