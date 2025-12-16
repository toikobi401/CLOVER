
<link href="<?php echo BASE_PATH; ?>/public/css/customer.css" rel="stylesheet">
<div class="container-fluid">
    <h1 class="mb-4">Quản Lý Khách Hàng</h1>
    
    <!-- Search Form -->
    <form method="GET" action="<?php echo BASE_PATH; ?>/customer" class="mb-4">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Tìm kiếm theo tên, email hoặc mã khách hàng" value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-primary" type="submit">Tìm kiếm</button>
        </div>
    </form>

    <!-- Customer Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Mã KH</th>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Địa chỉ</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="text-center">Không tìm thấy khách hàng.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($user['address'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                                    <td><?php echo $user['status'] ? 'Hoạt động' : 'Bị khóa'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Customer pagination">
            <ul class="pagination mt-4">
                <!-- Previous Page -->
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo BASE_PATH; ?>/customer?<?php echo $search ? 'search=' . urlencode($search) . '&' : ''; ?>page=<?php echo $page - 1; ?>">Trước</a>
                </li>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_PATH; ?>/customer?<?php echo $search ? 'search=' . urlencode($search) . '&' : ''; ?>page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <!-- Next Page -->
                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo BASE_PATH; ?>/customer?<?php echo $search ? 'search=' . urlencode($search) . '&' : ''; ?>page=<?php echo $page + 1; ?>">Sau</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>