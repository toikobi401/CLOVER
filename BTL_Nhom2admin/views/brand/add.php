  <link href="<?php echo BASE_PATH; ?>/public/css/brand.css" rel="stylesheet">
<div class="container">
    <h1 class="mb-4">Thêm Thương hiệu</h1>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Add Form -->
    <div class="card mb-4">
        <div class="card-header">
            Thêm Thương hiệu
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo htmlspecialchars(BASE_PATH . '/brand?action=add'); ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">Tên Thương hiệu</label>
                    <input type="text" class="form-control" id="name" name="name" required maxlength="255"
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn btn-success">Thêm</button>
                <a href="<?php echo htmlspecialchars(BASE_PATH); ?>/brand" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>