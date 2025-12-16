<link href="<?php echo BASE_PATH; ?>/public/css/order.css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <h2>Quản lý Đơn hàng</h2>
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
        <form method="GET" action="<?php echo BASE_PATH; ?>/order" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm ..." value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">Tất cả trạng thái</option>
                        <option value="Chờ xác nhận" <?php echo isset($status) && $status == 'Chờ xác nhận' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                        <option value="Đã thanh toán" <?php echo isset($status) && $status == 'Đã thanh toán' ? 'selected' : ''; ?>>Đã thanh toán</option>
                        <option value="Đang giao" <?php echo isset($status) && $status == 'Đang giao' ? 'selected' : ''; ?>>Đang giao</option>
                        <option value="Đã giao" <?php echo isset($status) && $status == 'Đã giao' ? 'selected' : ''; ?>>Đã giao</option>
                        <option value="Đã hủy" <?php echo isset($status) && $status == 'Đã hủy' ? 'selected' : ''; ?>>Đã hủy</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary">Tìm</button>
                </div>
            </div>
        </form>
        <table class="table table-striped">
            <strong>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Số lượng SP</th>
                    <th>Phương thức TT</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>
        </strong>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['id']); ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($order['address'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($order['order_count'] ?? 0); ?></td>
                            <td><?php echo htmlspecialchars($order['payment'] ?? 'N/A'); ?></td>
                            <td data-status="<?php echo htmlspecialchars($order['status'] ?? 'N/A'); ?>">
                                <?php 
                                $statusClass = '';
                                if ($order['status'] === 'Đã thanh toán') {
                                    $statusClass = 'style="color: #38ef7d; font-weight: bold;"';
                                }
                                ?>
                                <span <?php echo $statusClass; ?>><?php echo htmlspecialchars($order['status'] ?? 'N/A'); ?></span>
                            </td>
                            <td><?php echo number_format($order['total_price'] ?? 0, 0, ',', '.') . ' VNĐ'; ?></td>
                            <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                            <td>
                                <?php if ($order['status'] == 'Chờ xác nhận'): ?>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=confirm&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-success btn-sm" onclick="return confirm('Xác nhận đơn hàng này?');">Xác nhận</a>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=detail&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-info btn-sm">Chi tiết</a>
                                <?php elseif ($order['status'] == 'Đã thanh toán'): ?>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=confirmPaymentPayOS&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-success btn-sm" onclick="return confirm('Xác nhận thanh toán PayOS và chuyển sang Đang giao?');" style="background-color: #38ef7d; border-color: #38ef7d;"><i class="bi bi-check-circle"></i> Xác nhận</a>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=detail&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-info btn-sm">Chi tiết</a>
                                <?php elseif ($order['status'] == 'Đang giao'): ?>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=detail&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-info btn-sm">Chi tiết</a>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=deliver&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-warning btn-sm" onclick="return confirm('Xác nhận giao hàng này?');">Giao hàng</a> 
                                <?php else: ?>
                                    <a href="<?php echo BASE_PATH; ?>/order?action=detail&id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-info btn-sm">Chi tiết</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="11" class="text-center">Không có đơn hàng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if (isset($page) && $page > 1): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo BASE_PATH; ?>/order?page=<?php echo $page - 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($status) && $status ? '&status=' . urlencode($status) : ''; ?>">Trước</a></li>
                <?php endif; ?>
                <?php if (isset($totalPages)): ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo isset($page) && $page == $i ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo BASE_PATH; ?>/order?page=<?php echo $i; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($status) && $status ? '&status=' . urlencode($status) : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if (isset($page) && $page < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="<?php echo BASE_PATH; ?>/order?page=<?php echo $page + 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($status) && $status ? '&status=' . urlencode($status) : ''; ?>">Tiếp</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>