<?php
require_once 'config/config.php';
require_once 'models/ProductModel.php';
require_once 'models/DiscountModel.php'; // Thêm để lấy mã giảm giá

class HomeController {
    private $productModel;
    private $discountModel; // Thêm để xử lý mã giảm giá

    public function __construct() {
        require 'config/config.php'; // Giữ nguyên nhưng đảm bảo $conn được định nghĩa
        if (!isset($conn) || !($conn instanceof PDO)) {
            error_log('Lỗi: Không thể khởi tạo PDO trong HomeController.');
            die('Không thể kết nối đến cơ sở dữ liệu.');
        }
        $this->productModel = new ProductModel($conn);
        $this->discountModel = new DiscountModel($conn); // Khởi tạo DiscountModel
    }

    private function handleEmptyResult($result, $logMessage) {
        if (empty($result)) {
            error_log($logMessage);
            return [];
        }
        return $result;
    }

    public function index() {
        // Định nghĩa đường dẫn cơ sở cho hình ảnh
        $imageBasePath = '/BTL_Nhom2/assets/img/';

        // Lấy dữ liệu từ Model
        $categories = $this->productModel->getCategories();
        $allProductsFruit = $this->handleEmptyResult(
            $this->productModel->getProductsByTypeId(1),
            "Không có sản phẩm cho trái cây."
        );
        $allProductsVegetable = $this->handleEmptyResult(
            $this->productModel->getProductsByTypeId(2),
            "Không có sản phẩm cho rau củ."
        );
        $topSellingFruit = $this->handleEmptyResult(
            $this->productModel->getProductsTopSellingByType(1),
            "Không có sản phẩm bán chạy cho trái cây."
        );
        $topSellingVegetable = $this->handleEmptyResult(
            $this->productModel->getProductsTopSellingByType(2),
            "Không có sản phẩm bán chạy cho rau củ."
        );
        $featuredFruit = $this->handleEmptyResult(
            $this->productModel->getFeaturedProductsByType(1),
            "Không có trái cây nổi bật."
        );
        $featuredVegetable = $this->handleEmptyResult(
            $this->productModel->getFeaturedProductsByType(2),
            "Không có rau củ nổi bật."
        );

        // Lấy mã giảm giá cho hot deal
        $hotDealVoucher = $this->discountModel->getHotDealVoucher();
        if (empty($hotDealVoucher)) {
            error_log("Không có mã giảm giá cho hot deal.");
        }

        // Set page title
        $pageTitle = "Trang chủ - Happy Fresh";

        // Truyền biến vào View
        require_once 'views/home/index.php';
    }
}