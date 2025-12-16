<link href="<?php echo BASE_PATH; ?>/public/css/categoryedit.css" rel="stylesheet">
<div class="container">
    <h2>Sửa danh mục <?php echo htmlspecialchars($category['name']); ?></h2>

    <?php if (isset($_SESSION['update_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Cập nhật danh mục thành công!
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

    <form method="POST" action="<?php echo BASE_PATH; ?>/category?action=edit&id=<?php echo htmlspecialchars($category['id']); ?>" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Tên danh mục</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Hình ảnh</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <?php
            if ($category['image'] === 'NULL') {
                echo '<p>Chưa có hình ảnh</p>';
            } else {
                echo '<img src="' . htmlspecialchars(BASE_PATH . '/public/img/' . $category['image']) . '" alt="' . htmlspecialchars($category['name']) . '" style="width: 100px; margin-top: 10px; border-radius: 4px;">';
            }
            ?>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="<?php echo BASE_PATH; ?>/category" class="btn btn-secondary">Quay lại</a>
    </form>
</div>