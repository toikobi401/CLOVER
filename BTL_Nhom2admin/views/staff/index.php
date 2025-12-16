<!-- Thêm vào đầu file views/staff/index.php -->
<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/public/css/staff.css">

<!-- Thông báo -->
<?php if (isset($_SESSION['success_message'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
        <h2 class="staff-title">Quản lý nhân viên</h2>
        <a href="<?php echo BASE_PATH; ?>/staff?action=create" class="btn btn-success btn-add-staff">
            <i class="bi bi-plus-circle"></i> Thêm nhân viên
        </a>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover staff-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TÊN</th>
                        <th>EMAIL</th>
                        <th>VAI TRÒ</th>
                        <th>NGÀY TẠO</th>
                        <th>CẬP NHẬT LẦN CUỐI</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($staffList)): ?>
                    <?php foreach ($staffList as $staff): ?>
                    <tr>
                        <td><?php echo $staff['id']; ?></td>
                        <td><?php echo htmlspecialchars($staff['name']); ?></td>
                        <td><?php echo htmlspecialchars($staff['email']); ?></td>
                        <td>
                            <?php if ($staff['role'] == 'Quản lý'): ?>
                            <span class="badge badge-manager bg-primary">Quản lý</span>
                            <?php else: ?>
                            <span class="badge badge-staff bg-info">Nhân viên</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($staff['created_at'])); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($staff['updated_at'])); ?></td>
                        <td>
                            <a href="<?php echo BASE_PATH; ?>/staff?action=edit&id=<?php echo $staff['id']; ?>"
                                class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Sửa
                            </a>
                            <?php if ($staff['id'] != $_SESSION['admin_id']): ?>
                            <a href="javascript:void(0);"
                                onclick="confirmDelete('<?php echo BASE_PATH; ?>/staff?action=delete&id=<?php echo $staff['id']; ?>', 'Bạn có chắc chắn muốn xóa nhân viên này?')"
                                class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Xóa
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Không có nhân viên nào</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(url, message) {
    if (confirm(message)) {
        window.location.href = url;
    }
}
</script>