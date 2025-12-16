<?php
require_once 'models/VoucherModels.php';

class VoucherController
{
    private $voucherModel;

    public function __construct()
    {
        $this->voucherModel = new VoucherModels();
    }

    public function index($page = 1)
    {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : $page;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $status = isset($_GET['status']) ? trim($_GET['status']) : '';

        $vouchers = $this->voucherModel->getAll($page, 6, $search, $status);
        $totalVouchers = $this->voucherModel->getTotalVouchers($search, $status);
        $totalPages = $totalVouchers > 0 ? ceil($totalVouchers / 6) : 1;

        $data = [
            'vouchers' => $vouchers,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalVouchers' => $totalVouchers,
            'search' => $search,
            'status' => $status
        ];

        global $content;
        $content = 'views/voucher/index.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function add()
    {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'discount_percentage' => (int)($_POST['discount_percentage'] ?? 0),
                'start_date' => $_POST['start_date'] ?? '',
                'expiry_date' => $_POST['expiry_date'] ?? '',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            // Validation
            if (empty($data['name'])) {
                $_SESSION['update_error'] = 'Tên khuyến mãi là bắt buộc.';
                header('Location: ' . BASE_PATH . '/voucher?action=add');
                exit;
            }

            if ($data['discount_percentage'] < 1 || $data['discount_percentage'] > 100) {
                $_SESSION['update_error'] = 'Phần trăm giảm phải từ 1% đến 100%.';
                header('Location: ' . BASE_PATH . '/voucher?action=add');
                exit;
            }

            if (empty($data['start_date']) || empty($data['expiry_date'])) {
                $_SESSION['update_error'] = 'Ngày bắt đầu và ngày kết thúc là bắt buộc.';
                header('Location: ' . BASE_PATH . '/voucher?action=add');
                exit;
            }

            $startDate = new DateTime($data['start_date']);
            $expiryDate = new DateTime($data['expiry_date']);
            if ($startDate >= $expiryDate) {
                $_SESSION['update_error'] = 'Ngày kết thúc phải sau ngày bắt đầu.';
                header('Location: ' . BASE_PATH . '/voucher?action=add');
                exit;
            }

            try {
                if ($this->voucherModel->add($data)) {
                    $_SESSION['update_success'] = 'Thêm khuyến mãi thành công!';
                    header('Location: ' . BASE_PATH . '/voucher');
                    exit;
                } else {
                    $_SESSION['update_error'] = 'Không thể thêm khuyến mãi. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/voucher?action=add');
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['update_error'] = $e->getMessage();
                header('Location: ' . BASE_PATH . '/voucher?action=add');
                exit;
            }
        }

        global $content;
        $content = 'views/voucher/add.php';
        include 'views/layouts/main.php';
    }

    public function edit($id)
    {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;
        $voucher = $this->voucherModel->getById($id);
        if (empty($voucher)) {
            $_SESSION['update_error'] = 'Khuyến mãi không tồn tại.';
            header('Location: ' . BASE_PATH . '/voucher');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'discount_percentage' => (int)($_POST['discount_percentage'] ?? 0),
                'start_date' => $_POST['start_date'] ?? '',
                'expiry_date' => $_POST['expiry_date'] ?? '',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            // Validation
            if (empty($data['name'])) {
                $_SESSION['update_error'] = 'Tên khuyến mãi là bắt buộc.';
                header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                exit;
            }

            if ($data['discount_percentage'] < 1 || $data['discount_percentage'] > 100) {
                $_SESSION['update_error'] = 'Phần trăm giảm phải từ 1% đến 100%.';
                header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                exit;
            }

            if (empty($data['start_date']) || empty($data['expiry_date'])) {
                $_SESSION['update_error'] = 'Ngày bắt đầu và ngày kết thúc là bắt buộc.';
                header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                exit;
            }

            $startDate = new DateTime($data['start_date']);
            $expiryDate = new DateTime($data['expiry_date']);
            if ($startDate >= $expiryDate) {
                $_SESSION['update_error'] = 'Ngày kết thúc phải sau ngày bắt đầu.';
                header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                exit;
            }

            try {
                if ($this->voucherModel->update($id, $data)) {
                    $_SESSION['update_success'] = 'Cập nhật khuyến mãi thành công!';
                    header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                    exit;
                } else {
                    $_SESSION['update_error'] = 'Không thể cập nhật khuyến mãi. Vui lòng thử lại.';
                    header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['update_error'] = $e->getMessage();
                header('Location: ' . BASE_PATH . '/voucher?action=edit&id=' . $id);
                exit;
            }
        }

        $data = ['voucher' => $voucher];
        global $content;
        $content = 'views/voucher/edit.php';
        extract($data);
        include 'views/layouts/main.php';
    }

    public function delete($id)
    {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : $id;

        try {
            if ($this->voucherModel->delete($id)) {
                $_SESSION['update_success'] = 'Xóa khuyến mãi thành công!';
            } else {
                $_SESSION['update_error'] = 'Không thể xóa khuyến mãi. Vui lòng thử lại.';
            }
        } catch (Exception $e) {
            $_SESSION['update_error'] = $e->getMessage();
        }

        header('Location: ' . BASE_PATH . '/voucher');
        exit;
    }

    public function statistics()
    {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $stats = $this->voucherModel->getVoucherStatistics();
        $activeVouchers = $this->voucherModel->getActiveVouchers();
        $expiredVouchers = $this->voucherModel->getExpiredVouchers();
        $upcomingVouchers = $this->voucherModel->getUpcomingVouchers();
        $expiringVouchers = $this->voucherModel->getVouchersExpiringInDays(7);

        $data = [
            'stats' => $stats,
            'activeVouchers' => $activeVouchers,
            'expiredVouchers' => $expiredVouchers,
            'upcomingVouchers' => $upcomingVouchers,
            'expiringVouchers' => $expiringVouchers
        ];

        global $content;
        $content = 'views/voucher/statistics.php';
        extract($data);
        include 'views/layouts/main.php';
    }
}
