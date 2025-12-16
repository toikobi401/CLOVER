<link href="<?php echo BASE_PATH; ?>/public/css/productadd.css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <h2>Thêm Khuyến mãi mới</h2>

        <?php if (isset($_SESSION['update_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['update_error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['update_error']); ?>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>/voucher?action=add">
            <div class="mb-3">
                <label for="name" class="form-label">Tên khuyến mãi <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
                <div class="form-text">Tên khuyến mãi phải là duy nhất (ví dụ: WELCOME10, SUMMER2024)</div>
            </div>

            <div class="mb-3">
                <label for="discount_percentage" class="form-label">Phần trăm giảm (%) <span
                        class="text-danger">*</span></label>
                <input type="number" class="form-control" id="discount_percentage" name="discount_percentage" min="1"
                    max="100" required>
                <div class="form-text">Giá trị từ 1% đến 100%</div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Ngày bắt đầu <span
                                class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="expiry_date" class="form-label">Ngày kết thúc <span
                                class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="expiry_date" name="expiry_date" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">
                        Kích hoạt khuyến mãi ngay
                    </label>
                </div>
                <div class="form-text">Chỉ những khuyến mãi được kích hoạt mới có thể sử dụng</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm khuyến mãi
                </button>
                <a href="<?php echo BASE_PATH; ?>/voucher" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo BASE_PATH; ?>/public/js/voucher.js"></script>