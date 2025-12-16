<?php
// controllers/BrandController.php
require_once 'models/BrandModel.php';

class BrandController {
    private $brandModel;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
        $this->brandModel = new BrandModel($this->conn);
    }

    public function index() {
        $search = trim($_GET['search'] ?? '');
        $brands = $this->brandModel->getAllBrands($search);
        $content = 'views/brand/index.php';
        include 'views/layouts/main.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if (empty($name)) {
                $_SESSION['error'] = "Vui lòng nhập tên thương hiệu!";
            } elseif (strlen($name) > 255) {
                $_SESSION['error'] = "Tên thương hiệu quá dài (tối đa 255 ký tự)!";
            } elseif ($this->brandModel->nameExists($name)) {
                $_SESSION['error'] = "Tên thương hiệu đã tồn tại!";
            } else {
                try {
                    if ($this->brandModel->addBrand($name)) {
                        $_SESSION['success'] = "Thêm thương hiệu thành công!";
                        header("Location: " . BASE_PATH . "/brand");
                        exit();
                    } else {
                        $_SESSION['error'] = "Lỗi khi thêm thương hiệu vào cơ sở dữ liệu!";
                    }
                } catch (Exception $e) {
                    $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
                }
            }
        }
        $content = 'views/brand/add.php';
        include 'views/layouts/main.php';
    }

    public function edit($id) {
        $brand = $this->brandModel->getBrandById($id);

        if (!$brand) {
            $_SESSION['error'] = "Thương hiệu không tồn tại!";
            header("Location: " . BASE_PATH . "/brand");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if (empty($name)) {
                $_SESSION['error'] = "Vui lòng nhập tên thương hiệu!";
            } elseif (strlen($name) > 255) {
                $_SESSION['error'] = "Tên thương hiệu quá dài (tối đa 255 ký tự)!";
            } elseif ($this->brandModel->nameExists($name, $id)) {
                $_SESSION['error'] = "Tên thương hiệu đã tồn tại!";
            } else {
                try {
                    if ($this->brandModel->updateBrand($id, $name)) {
                        $_SESSION['success'] = "Cập nhật thương hiệu thành công!";
                        header("Location: " . BASE_PATH . "/brand");
                        exit();
                    } else {
                        $_SESSION['error'] = "Lỗi khi cập nhật thương hiệu!";
                    }
                } catch (Exception $e) {
                    $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
                }
            }
        }

        $content = 'views/brand/edit.php';
        include 'views/layouts/main.php';
    }

    public function delete($id) {
        try {
            if ($this->brandModel->deleteBrand($id)) {
                $_SESSION['success'] = "Xóa thương hiệu thành công!";
            } else {
                $_SESSION['error'] = "Lỗi khi xóa thương hiệu!";
            }
        } catch (Exception $e) {
            $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
        }
        header("Location: " . BASE_PATH . "/brand");
        exit();
    }
}
?>