<link href="<?php echo BASE_PATH; ?>/public/css/category.css" rel="stylesheet">
<div class="container">
    <h2>Quản lý Danh mục</h2>
    <a href="<?php echo BASE_PATH; ?>/category?action=add" class="btn btn-primary mb-3">Thêm danh mục</a>
    <form method="GET" action="<?php echo BASE_PATH; ?>/category" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..." value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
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
                <th>Tên</th>
                <th>Hình ảnh</th>
                <th>Ngày tạo</th>
                <th>Ngày cập nhật</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($category['id']); ?></td>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                        <td>
                            <?php
                            if ($category['image'] === 'NULL') {
                                echo 'Không có hình';
                            } else {
                                echo '<img src="' . htmlspecialchars(BASE_PATH . '/public/img/' . $category['image']) . '" alt="' . htmlspecialchars($category['name']) . '" style="width: 50px; border-radius: 4px;">';
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($category['created_at']); ?></td>
                        <td><?php echo htmlspecialchars($category['updated_at']); ?></td>
                        <td>
                            <a href="<?php echo BASE_PATH; ?>/category?action=edit&id=<?php echo htmlspecialchars($category['id']); ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <a href="<?php echo BASE_PATH; ?>/category?action=delete&id=<?php echo htmlspecialchars($category['id']); ?>" class="btn btn-danger btn-sm btn-delete" data-id="<?php echo htmlspecialchars($category['id']); ?>" data-type="category">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">Không có danh mục nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <nav aria-label="Page navigation">
        <ul class="pagination">
            <?php if (isset($page) && $page > 1): ?>
                <li class="page-item"><a class="page-link" href="<?php echo BASE_PATH; ?>/category?page=<?php echo $page - 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?>">Trước</a></li>
            <?php endif; ?>
            <?php if (isset($totalPages)): ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo isset($page) && $page == $i ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo BASE_PATH; ?>/category?page=<?php echo $i; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <?php if (isset($page) && $page < $totalPages): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo BASE_PATH; ?>/category?page=<?php echo $page + 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?>">Tiếp</a></li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>
    </nav>
</div>
<script src="<?php echo BASE_PATH; ?>/public/js/xlxoa.js"></script>