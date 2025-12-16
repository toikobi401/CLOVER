<link href="<?php echo BASE_PATH; ?>/public/css/categoryadd.css" rel="stylesheet">
<div class="container">
    <h2>Thêm danh mục</h2>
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
    <form method="POST" action="<?php echo BASE_PATH; ?>/category?action=add" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Tên danh mục</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Hình ảnh</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Thêm</button>
        <a href="<?php echo BASE_PATH; ?>/category" class="btn btn-secondary">Quay lại</a>
    </form>
</div>