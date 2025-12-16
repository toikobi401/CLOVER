
  <link href="<?php echo BASE_PATH; ?>/public/css/brand.css" rel="stylesheet">
<div class="container">
    <h1 class="mb-4">Quản lý Thương hiệu</h1>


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

 
    <div class="mb-3">
        <form method="GET" action="<?php echo htmlspecialchars(BASE_PATH); ?>/brand" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Tìm kiếm tên thương hiệu..."
                   value="<?php echo htmlspecialchars($search ?? ''); ?>">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tìm</button>
        </form>
    </div>


    <div class="mb-3">
        <a href="<?php echo htmlspecialchars(BASE_PATH); ?>/brand?action=add" class="btn btn-success">Thêm Thương hiệu</a>
    </div>


    <div class="card">
        <div class="card-header">Danh sách Thương hiệu</div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($brands)): ?>
                        <tr>
                            <td colspan="3" class="text-center">Không có thương hiệu nào!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($brands as $brand): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($brand['id']); ?></td>
                                <td><?php echo htmlspecialchars($brand['name']); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars(BASE_PATH . '/brand?action=edit&id=' . $brand['id']); ?>" 
                                       class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Sửa</a>
                                    <a href="<?php echo htmlspecialchars(BASE_PATH . '/brand?action=delete&id=' . $brand['id']); ?>" 
                                       class="btn btn-sm btn-danger btn-delete" 
                                       data-name="<?php echo htmlspecialchars($brand['name']); ?>">
                                        <i class="bi bi-trash"></i> Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>