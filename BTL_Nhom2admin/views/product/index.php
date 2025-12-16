<link href="<?php echo BASE_PATH; ?>/public/css/product.css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <h2>Quản lý Sản phẩm</h2>
        <a href="<?php echo BASE_PATH; ?>/product?action=add" class="btn btn-primary mb-3">Thêm sản phẩm</a>
        <form method="GET" action="<?php echo BASE_PATH; ?>/product" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..." value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-control">
                        <option value="">Tất cả danh mục</option>
                        <?php
                        $categories = (new ProductModels())->getAllCategories();
                        foreach ($categories as $category) {
                            echo '<option value="' . htmlspecialchars($category['id']) . '" ' . (isset($category_id) && $category_id == $category['id'] ? 'selected' : '') . '>' . htmlspecialchars($category['name']) . '</option>';
                        }
                        ?>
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
                    <th>Hình ảnh</th>
                    <th>Tên</th>
                    <th>Thương hiệu</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Nổi bật</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td>
                                <?php
                                $images = (new ProductModels())->getProductImages($product['id']);
                                if (!empty($images)) {
                                    echo '<img src="' . htmlspecialchars(BASE_PATH . '/public/img/' . $images[0]['image']) . '" alt="' . htmlspecialchars($product['name']) . '" style="width: 50px; border-radius: 4px;">';
                                } else {
                                    echo 'Không có hình';
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>
                                <?php 
                                echo htmlspecialchars($product['brand_id'] ?? 'N/A') . ' - ' . htmlspecialchars($product['brand_name'] ?? 'N/A'); 
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                            <td><?php echo number_format($product['price'], 0, ',', '.') . ' VNĐ'; ?></td>
                            <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                            <td><?php echo $product['is_featured'] ? '1' : '0'; ?></td>
                            <td>
                                <a href="<?php echo BASE_PATH; ?>/product?action=edit&id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="<?php echo BASE_PATH; ?>/product?action=delete&id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-danger btn-sm btn-delete" data-id="<?php echo htmlspecialchars($product['id']); ?>" data-type="product">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center">Không có sản phẩm nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if (isset($page) && $page > 1): ?>
                    <li class="page-item"><a class="page-link" href="<?php echo BASE_PATH; ?>/product?page=<?php echo $page - 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($category_id) && $category_id ? '&category_id=' . $category_id : ''; ?>">Trước</a></li>
                <?php endif; ?>
                <?php if (isset($totalPages)): ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo isset($page) && $page == $i ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo BASE_PATH; ?>/product?page=<?php echo $i; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($category_id) && $category_id ? '&category_id=' . $category_id : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if (isset($page) && $page < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="<?php echo BASE_PATH; ?>/product?page=<?php echo $page + 1; ?><?php echo isset($search) && $search ? '&search=' . urlencode($search) : ''; ?><?php echo isset($category_id) && $category_id ? '&category_id=' . $category_id : ''; ?>">Tiếp</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>
<script src="<?php echo BASE_PATH; ?>/public/js/xlxoa.js"></script>