<?php
require_once 'models/ProductModels.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModels();
    }

    public function index($page = 1) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : $page;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : '';

        $products = $this->productModel->getAll($page, 6 , $search, $category_id);
        $totalProducts = $this->productModel->getTotalProducts($search, $category_id);
        $totalPages = $totalProducts > 0 ? ceil($totalProducts / 6) : 1;

        $data = [
            'products' => $products,
            'page' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'category_id' => $category_id
        ];

        global $content;
        $content = 'views/product/index.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function add() {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'brand_id' => $_POST['brand_id'] ?? null,
                'category_id' => $_POST['category_id'] ?? null,
                'name' => $_POST['name'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'quantity' => $_POST['quantity'] ?? 0,
                'description' => $_POST['description'] ?? '',
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0
            ];

            if (empty($data['name']) || $data['price'] < 0 || $data['quantity'] < 0) {
                $_SESSION['update_error'] = 'Vui lòng nhập đầy đủ thông tin và đảm bảo giá/số lượng không âm.';
                header('Location: ' . BASE_PATH . '/product?action=add');
                exit;
            }

            if (!$this->productModel->checkBrandExists($data['brand_id'])) {
                $_SESSION['update_error'] = 'Thương hiệu không tồn tại. Vui lòng chọn thương hiệu hợp lệ.';
                header('Location: ' . BASE_PATH . '/product?action=add');
                exit;
            }
            if (!$this->productModel->checkCategoryExists($data['category_id'])) {
                $_SESSION['update_error'] = 'Danh mục không tồn tại. Vui lòng chọn danh mục hợp lệ.';
                header('Location: ' . BASE_PATH . '/product?action=add');
                exit;
            }

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'public/img/';
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $uploadFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                    $data['image'] = $fileName;
                } else {
                    $_SESSION['update_error'] = 'Không thể tải lên hình ảnh. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/product?action=add');
                    exit;
                }
            }

            try {
                if ($this->productModel->add($data)) {
                    $_SESSION['update_success'] = 'Thêm sản phẩm thành công!'; 
                    header('Location: ' . BASE_PATH . '/product');
                    exit;
                } else {
                    $_SESSION['update_error'] = 'Không thể thêm sản phẩm. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/product?action=add');
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['update_error'] = $e->getMessage();
                header('Location: ' . BASE_PATH . '/product?action=add');
                exit;
            }
        }

        $data = [
            'categories' => $this->productModel->getAllCategories(),
            'brands' => $this->productModel->getAllBrands()
        ];
        global $content;
        $content = 'views/product/add.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function edit($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $product = $this->productModel->getById($id);
        if (empty($product)) {
            $_SESSION['update_error'] = 'Sản phẩm không tồn tại.';
            header('Location: ' . BASE_PATH . '/product');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'brand_id' => $_POST['brand_id'] ?? null,
                'category_id' => $_POST['category_id'] ?? null,
                'name' => trim($_POST['name'] ?? ''),
                'price' => $_POST['price'] ?? 0,
                'quantity' => $_POST['quantity'] ?? 0,
                'description' => $_POST['description'] ?? '',
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0
            ];

            if (empty($data['name']) || $data['price'] < 0 || $data['quantity'] < 0) {
                $_SESSION['update_error'] = 'Vui lòng nhập đầy đủ thông tin và đảm bảo giá/số lượng không âm.';
                header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                exit;
            }

            if (!$this->productModel->checkBrandExists($data['brand_id'])) {
                $_SESSION['update_error'] = 'Thương hiệu không tồn tại. Vui lòng chọn thương hiệu hợp lệ.';
                header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                exit;
            }
            if (!$this->productModel->checkCategoryExists($data['category_id'])) {
                $_SESSION['update_error'] = 'Danh mục không tồn tại. Vui lòng chọn danh mục hợp lệ.';
                header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                exit;
            }

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'public/img/';
                $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
                $uploadFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                    $data['image'] = $fileName;
                } else {
                    $_SESSION['update_error'] = 'Không thể tải lên hình ảnh. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                    exit;
                }
            }

            try {
                if ($this->productModel->update($id, $data)) {
                    $_SESSION['update_success'] = 'Cập nhật sản phẩm thành công!';
                    header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                    exit;
                } else {
                    $_SESSION['update_error'] = 'Không thể cập nhật sản phẩm. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['update_error'] = $e->getMessage();
                header('Location: ' . BASE_PATH . '/product?action=edit&id=' . $id);
                exit;
            }
        }

        $data = [
            'product' => $product,
            'categories' => $this->productModel->getAllCategories(),
            'brands' => $this->productModel->getAllBrands()
        ];
        global $content;
        $content = 'views/product/edit.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function delete($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        if ($this->productModel->delete($id)) {
            $_SESSION['update_success'] = 'Xóa sản phẩm thành công!';
            header('Location: ' . BASE_PATH . '/product');
            exit;
        } else {
            $_SESSION['update_error'] = 'Không thể xóa sản phẩm. Vui lòng thử lại.';
            header('Location: ' . BASE_PATH . '/product');
            exit;
        }
    }
}
?>