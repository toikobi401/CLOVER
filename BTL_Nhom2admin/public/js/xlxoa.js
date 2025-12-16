document.addEventListener('DOMContentLoaded', function() {
    // Xử lý xác nhận xóa cho các nút có class btn-delete
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            const id = this.getAttribute('data-id');
            const type = this.getAttribute('data-type'); // product, order hoặc category
            let confirmMessage = '';

            // Xác định thông báo dựa trên type
            switch (type) {
                case 'product':
                    confirmMessage = 'Bạn có chắc chắn muốn xóa sản phẩm này không?';
                    break;
                case 'order':
                    confirmMessage = 'Bạn có chắc chắn muốn xóa đơn hàng này không?';
                    break;
                case 'category':
                    confirmMessage = 'Bạn có chắc chắn muốn xóa danh mục này không?';
                    break;
                default:
                    confirmMessage = 'Bạn có chắc chắn muốn xóa mục này không?';
            }

            if (confirm(confirmMessage)) {
                window.location.href = this.href;
            }
        });
    });
});