<link href="<?php echo BASE_PATH; ?>/public/css/productedit.css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <h2>Sửa Sản phẩm #<?php echo htmlspecialchars($product['id']); ?></h2>

        <?php if (isset($_SESSION['update_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Cập nhật sản phẩm thành công!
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

        <form method="POST" action="<?php echo BASE_PATH; ?>/product?action=edit&id=<?php echo htmlspecialchars($product['id']); ?>" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="brand_id" class="form-label">Thương hiệu</label>
                <select class="form-control" id="brand_id" name="brand_id" required>
                    <option value="">-- Chọn thương hiệu --</option>
                    <?php if (!empty($brands)): ?>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?php echo htmlspecialchars($brand['id']); ?>" <?php echo $product['brand_id'] == $brand['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($brand['id'] . ' - ' . $brand['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Không có thương hiệu nào</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Danh mục</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['id']); ?>" <?php echo $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Không có danh mục nào</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Giá (VNĐ)</label>
                <input type="number" class="form-control" id="price" name="price" step="1" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Số lượng</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="<?php echo htmlspecialchars($product['quantity']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="is_featured" class="form-label">Nổi bật</label>
                <input type="checkbox" id="is_featured" name="is_featured" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Hình ảnh</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <?php
                $images = (new ProductModels())->getProductImages($product['id']);
                if (!empty($images)) {
                    echo '<img src="' . htmlspecialchars(BASE_PATH . '/public/img/' . $images[0]['image']) . '" alt="' . htmlspecialchars($product['name']) . '" style="width: 100px; margin-top: 10px; border-radius: 4px;">';
                } else {
                    echo '<p>Chưa có hình ảnh</p>';
                }
                ?>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="<?php echo BASE_PATH; ?>/product" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>