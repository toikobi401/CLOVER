<?php
require_once 'config/config.php';
require_once 'models/ProductModel.php';
require_once 'models/CategoryModel.php';
require_once 'models/BrandModel.php';

class ProductController {
    private $productModel;
    private $conn;

    public function __construct() {
        $this->conn = require 'config/config.php';
        $this->productModel = new ProductModel($this->conn);
    }

    public function index() {
        $type_id = isset($_GET['type_id']) ? intval($_GET['type_id']) : null;
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $perPage = 4; // Số sản phẩm mỗi trang

        if ($type_id !== 1 && $type_id !== 2) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }

        $products = $this->productModel->getProductsByTypeId($type_id, $page, $perPage);
        $totalProducts = $this->productModel->getTotalProductsByTypeId($type_id);
        $totalPages = ceil($totalProducts / $perPage);
        $categories = $this->productModel->getCategories();

        // Xử lý phân trang
        $paginationLinks = [];
        $startPage = max(1, $page - 2);
        $endPage = min($totalPages, $page + 2);

        if ($page > 1) {
            $paginationLinks[] = [
                'url' => "/BTL_Nhom2/index.php?controller=product&action=index&type_id=$type_id&page=1",
                'text' => 'Đầu',
                'class' => 'page-link'
            ];
            $paginationLinks[] = [
                'url' => "/BTL_Nhom2/index.php?controller=product&action=index&type_id=$type_id&page=" . ($page - 1),
                'text' => '<i class="fas fa-chevron-left"></i> Trước',
                'class' => 'page-link'
            ];
        }

        for ($i = $startPage; $i <= $endPage; $i++) {
            $paginationLinks[] = [
                'url' => "/BTL_Nhom2/index.php?controller=product&action=index&type_id=$type_id&page=$i",
                'text' => $i,
                'class' => 'page-link ' . ($i == $page ? 'active' : '')
            ];
        }

        if ($page < $totalPages) {
            $paginationLinks[] = [
                'url' => "/BTL_Nhom2/index.php?controller=product&action=index&type_id=$type_id&page=" . ($page + 1),
                'text' => 'Tiếp <i class="fas fa-chevron-right"></i>',
                'class' => 'page-link'
            ];
            $paginationLinks[] = [
                'url' => "/BTL_Nhom2/index.php?controller=product&action=index&type_id=$type_id&page=$totalPages",
                'text' => 'Cuối',
                'class' => 'page-link'
            ];
        }

        // Set page title
        $pageTitle = ($type_id == 1 ? "Trái cây" : "Rau củ") . " - Happy Fresh";

        // Truyền dữ liệu vào View
        require_once 'views/product/index.php';
    }

    public function search() {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        if (empty($keyword)) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $brand_id = isset($_GET['brand_id']) ? (int)$_GET['brand_id'] : 0;
        $min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
        $max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 0;
        $sort = isset($_GET['sort']) ? $_GET['sort'] : '';

        $products = $this->productModel->searchProducts($keyword, $category_id, $brand_id, $min_price, $max_price, $sort, $limit, $offset);
        $totalProducts = $this->productModel->countSearchResults($keyword, $category_id, $brand_id, $min_price, $max_price);
        $totalPages = ceil($totalProducts / $limit);

        $categoryModel = new CategoryModel($this->conn);
        $categories = $categoryModel->getAllCategories();

        $brands = [];
        if (file_exists('models/BrandModel.php')) {
            $brandModel = new BrandModel($this->conn);
            $brands = $brandModel->getAllBrands();
        }

        $pageTitle = "Kết quả tìm kiếm cho: " . htmlspecialchars($keyword) . " - Happy Fresh";

        require_once 'views/search/result.php';
    }

    public function quickview() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID sản phẩm không hợp lệ']);
            return;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm']);
            return;
        }

        $product['price_formatted'] = number_format($product['price'], 0, ',', '.') . ' VND';
        echo json_encode(['success' => true, 'product' => $product]);
    }

    public function detail() {
        $product_id = isset($_GET['id']) ? intval($_GET['id']) : null;
        if (!$product_id) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }

        $product = $this->productModel->getProductsById($product_id);
        if (!$product) {
            header('Location: /BTL_Nhom2/index.php');
            exit;
        }

        $categories = $this->productModel->getCategories();
        $relatedProducts = $this->productModel->getRelatedProducts($product['category_id'], $product_id);

        $pageTitle = htmlspecialchars($product['name']) . " - Happy Fresh";

        require_once 'views/product/detail.php';
    }
}
?>