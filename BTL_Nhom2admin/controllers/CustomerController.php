<?php
require_once 'models/CustomerModel.php';

class CustomerController {
    private $customerModel;

    public function __construct($conn) {
        $this->customerModel = new CustomerModel($conn);
    }

    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10; 
      

        $users = $this->customerModel->getCustomers($search, $page, $perPage);

       
        $totalCustomers = $this->customerModel->getTotalCustomers($search);
        $totalPages = ceil($totalCustomers / $perPage);

        $content = 'views/customer/index.php';
        include 'views/layouts/main.php';
    }
}
?>