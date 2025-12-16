<link href="<?php echo BASE_PATH; ?>/public/css/product.css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <h2>Quản lý Khuyến mãi</h2>
        <a href="<?php echo BASE_PATH; ?>/voucher?action=add" class="btn btn-primary mb-3">Thêm khuyến mãi</a>

        <form method="GET" action="<?php echo BASE_PATH; ?>/voucher" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên hoặc ID..."
                        value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-control">
                        <option value="">Tất cả trạng thái</option>
                        <option value="current"
                            <?php echo isset($status) && $status === 'current' ? 'selected' : ''; ?>>Đang diễn ra
                        </option>
                        <option value="expired"
                            <?php echo isset($status) && $status === 'expired' ? 'selected' : ''; ?>>Đã hết hạn</option>
                        <option value="upcoming"
                            <?php echo isset($status) && $status === 'upcoming' ? 'selected' : ''; ?>>Sắp diễn ra
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary">Tìm</button>
                </div>
            </div>
        </form>

        <?php if (isset($_SESSION['update_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['update_success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['update_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['update_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['update_error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['update_error']); ?>
        <?php endif; ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên khuyến mãi</th>
                    <th>Phần trăm giảm</th>
                    <th>Ngày bắt đầu</th>
                    <th>Ngày kết thúc</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($vouchers)): ?>
                    <?php foreach ($vouchers as $voucher): ?>
                        <?php
                        $now = new DateTime();
                        $startDate = new DateTime($voucher['start_date']);
                        $expiryDate = new DateTime($voucher['expiry_date']);

                        // Determine status
                        $statusClass = '';
                        $statusText = '';
                        if (!$voucher['is_active']) {
                            $statusClass = 'badge bg-secondary';
                            $statusText = 'Không hoạt động';
                        } elseif ($now > $expiryDate) {
                            $statusClass = 'badge bg-warning text-dark';
                            $statusText = 'Đã hết hạn';
                        } elseif ($now >= $startDate && $now <= $expiryDate) {
                            $statusClass = 'badge bg-success';
                            $statusText = 'Đang hoạt động';
                        } else {
                            $statusClass = 'badge bg-info';
                            $statusText = 'Sắp diễn ra';
                        }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($voucher['id']); ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($voucher['name']); ?></strong>
                                <?php if ($voucher['is_active'] && $now >= $startDate && $now <= $expiryDate): ?>
                                    <i class="fas fa-check-circle text-success ms-1" title="Đang hoạt động"></i>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span
                                    class="discount-percentage"><?php echo htmlspecialchars($voucher['discount_percentage']); ?>%</span>
                            </td>
                            <td>
                                <small><?php echo date('d/m/Y H:i', strtotime($voucher['start_date'])); ?></small>
                            </td>
                            <td>
                                <small><?php echo date('d/m/Y H:i', strtotime($voucher['expiry_date'])); ?></small>
                            </td>
                            <td>
                                <span class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            </td>
                            <td>
                                <a href="<?php echo BASE_PATH; ?>/voucher?action=edit&id=<?php echo htmlspecialchars($voucher['id']); ?>"
                                    class="btn btn-warning btn-sm" title="Sửa">Sửa</a>

                                <a href="<?php echo BASE_PATH; ?>/voucher?action=delete&id=<?php echo htmlspecialchars($voucher['id']); ?>"
                                    class="btn btn-danger btn-sm btn-delete"
                                    data-id="<?php echo htmlspecialchars($voucher['id']); ?>" data-type="voucher"
                                    title="Xóa">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Không có khuyến mãi nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if (isset($page) && $page > 1): ?>
                    <li class="page-item">
                        <a class="page-link"
                            href="<?php echo BASE_PATH; ?>/voucher?page=<?php echo $page - 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($status) && $status ? '&status=' . urlencode($status) : ''; ?>">Trước</a>
                    </li>
                <?php endif; ?>

                <?php if (isset($totalPages)): ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo isset($page) && $page == $i ? 'active' : ''; ?>">
                            <a class="page-link"
                                href="<?php echo BASE_PATH; ?>/voucher?page=<?php echo $i; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($status) && $status ? '&status=' . urlencode($status) : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if (isset($page) && $page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link"
                                href="<?php echo BASE_PATH; ?>/voucher?page=<?php echo $page + 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($status) && $status ? '&status=' . urlencode($status) : ''; ?>">Tiếp</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>

<script src="<?php echo BASE_PATH; ?>/public/js/xlxoa.js"></script>