<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/public/css/staffadd.css">

<!-- Thông báo lỗi -->
<?php if (isset($_SESSION['error_message'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Thông tin nhân viên mới</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo BASE_PATH; ?>/staff?action=store" method="POST" class="staff-form">
            <div class="mb-3">
                <label for="name" class="form-label">Tên nhân viên <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Nhập tên nhân viên"
                    value="<?php echo isset($_SESSION['form_data']['name']) ? htmlspecialchars($_SESSION['form_data']['name']) : ''; ?>"
                    required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email"
                    value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>"
                    required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu"
                    required>
                <div class="form-text">Mật khẩu phải có ít nhất 6 ký tự</div>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Vai trò</label>
                <select class="form-select" id="role" name="role">
                    <option value="Nhân viên"
                        <?php echo (isset($_SESSION['form_data']['role']) && $_SESSION['form_data']['role'] == 'Nhân viên') ? 'selected' : ''; ?>>
                        Nhân viên</option>
                    <option value="Quản lý"
                        <?php echo (isset($_SESSION['form_data']['role']) && $_SESSION['form_data']['role'] == 'Quản lý') ? 'selected' : ''; ?>>
                        Quản lý</option>
                </select>
            </div>

            <div class="staff-form-buttons">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Thêm nhân viên
                </button>
                <a href="<?php echo BASE_PATH; ?>/staff" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>

<?php
// Xóa dữ liệu form sau khi hiển thị
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}
?>