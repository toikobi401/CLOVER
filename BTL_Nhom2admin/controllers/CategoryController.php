<?php
require_once 'models/CategoryModels.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new CategoryModels();
    }

    public function index($page = 1) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : $page;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        $categories = $this->categoryModel->getAll($page, 4, $search);
        $totalCategories = $this->categoryModel->getTotalCategories($search);
        $totalPages = $totalCategories > 0 ? ceil($totalCategories / 4) : 1;

        $data = [
            'categories' => $categories,
            'page' => $page,
            'totalPages' => $totalPages,
            'search' => $search
        ];

        global $content;
        $content = 'views/category/index.php';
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
                'name' => trim($_POST['name'] ?? '')
            ];

            if (empty($data['name'])) {
                $_SESSION['update_error'] = 'Vui lòng nhập tên danh mục.';
                header('Location: ' . BASE_PATH . '/category?action=add');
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
                    header('Location: ' . BASE_PATH . '/category?action=add');
                    exit;
                }
            }

            try {
                if ($this->categoryModel->add($data)) {
                    $_SESSION['update_success'] = 'Thêm danh mục thành công!';
                    header('Location: ' . BASE_PATH . '/category');
                    exit;
                } else {
                    $_SESSION['update_error'] = 'Không thể thêm danh mục. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/category?action=add');
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['update_error'] = $e->getMessage();
                header('Location: ' . BASE_PATH . '/category?action=add');
                exit;
            }
        }

        global $content;
        $content = 'views/category/add.php';
        include 'views/layouts/main.php';
    }

    public function edit($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $category = $this->categoryModel->getById($id);
        if (empty($category)) {
            $_SESSION['update_error'] = 'Danh mục không tồn tại.';
            header('Location: ' . BASE_PATH . '/category');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? '')
            ];

            if (empty($data['name'])) {
                $_SESSION['update_error'] = 'Vui lòng nhập tên danh mục.';
                header('Location: ' . BASE_PATH . '/category?action=edit&id=' . $id);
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
                    header('Location: ' . BASE_PATH . '/category?action=edit&id=' . $id);
                    exit;
                }
            }

            try {
                if ($this->categoryModel->update($id, $data)) {
                    $_SESSION['update_success'] = 'Cập nhật danh mục thành công!';
                    header('Location: ' . BASE_PATH . '/category?action=edit&id=' . $id);
                    exit;
                } else {
                    $_SESSION['update_error'] = 'Không thể cập nhật danh mục. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/category?action=edit&id=' . $id);
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['update_error'] = $e->getMessage();
                header('Location: ' . BASE_PATH . '/category?action=edit&id=' . $id);
                exit;
            }
        }

        $data = ['category' => $category];
        global $content;
        $content = 'views/category/edit.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function delete($id) {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        if ($this->categoryModel->delete($id)) {
            $_SESSION['update_success'] = 'Xóa danh mục thành công!';
            header('Location: ' . BASE_PATH . '/category');
            exit;
        } else {
            $_SESSION['update_error'] = 'Không thể xóa danh mục. Vui lòng thử lại.';
            header('Location: ' . BASE_PATH . '/category');
            exit;
        }
    }
}