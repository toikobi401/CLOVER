<?php
class AboutController {

    public function index() {
        // Thiết lập tiêu đề trang
        $pageTitle = "Giới thiệu - CLOVER";
        
        // Load view
        include_once 'views/layouts/header.php';
        include_once 'views/about.php';
        include_once 'views/layouts/footer.php';
    }
}
