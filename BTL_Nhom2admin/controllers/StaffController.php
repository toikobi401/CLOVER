<?php
class StaffController
{
    private $staffModel;

    public function __construct()
    {
        // Kiểm tra đăng nhập đã được xử lý trong index.php

        // Khởi tạo model
        require_once 'models/StaffModel.php';
        $this->staffModel = new StaffModel();
    }

    // Hiển thị danh sách nhân viên
    public function index()
    {
        $staffList = $this->staffModel->getAllStaff();
        // Đặt biến $content là đường dẫn đến file view
        $content = 'views/staff/index.php';

        // Include main layout
        include 'views/layouts/main.php';
    }

    // Hiển thị form thêm nhân viên
    public function create()
    {
        // Đặt biến $content là đường dẫn đến file view
        $content = 'views/staff/create.php';

        // Include main layout
        include 'views/layouts/main.php';
    }


    // Xử lý thêm nhân viên
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy dữ liệu từ form
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'Nhân viên';

            // Validate dữ liệu
            $errors = [];

            if (empty($name)) {
                $errors[] = 'Vui lòng nhập tên nhân viên';
            }

            if (empty($email)) {
                $errors[] = 'Vui lòng nhập email';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email không hợp lệ';
            } elseif ($this->staffModel->checkEmailExists($email)) {
                $errors[] = 'Email đã tồn tại trong hệ thống';
            }

            if (empty($password)) {
                $errors[] = 'Vui lòng nhập mật khẩu';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
            }

            // Nếu không có lỗi, thêm nhân viên mới
            if (empty($errors)) {
                // Mã hóa mật khẩu
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Thêm nhân viên mới
                $result = $this->staffModel->addStaff($name, $email, $hashedPassword, $role);

                if ($result) {
                    $_SESSION['success_message'] = 'Thêm nhân viên thành công';
                    header('Location: ' . BASE_PATH . '/staff');
                    exit;
                } else {
                    $_SESSION['error_message'] = 'Có lỗi xảy ra, vui lòng thử lại';
                }
            } else {
                $_SESSION['error_message'] = implode('<br>', $errors);
            }

            // Nếu có lỗi, quay lại form với dữ liệu đã nhập
            $_SESSION['form_data'] = [
                'name' => $name,
                'email' => $email,
                'role' => $role
            ];

            header('Location: ' . BASE_PATH . '/staff?action=create');
            exit;
        }
    }

    // Hiển thị form chỉnh sửa nhân viên
    public function edit($id)
    {
        $staff = $this->staffModel->getStaffById($id);

        if ($staff) {
            // Đặt biến $content là đường dẫn đến file view
            $content = 'views/staff/edit.php';

            // Include main layout
            include 'views/layouts/main.php';
        } else {
            $_SESSION['error_message'] = 'Không tìm thấy nhân viên';
            header('Location: ' . BASE_PATH . '/staff');
            exit;
        }
    }

    // Xử lý cập nhật thông tin nhân viên
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $staffId = $_POST['id'] ?? '';
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'Nhân viên';

            // Validate dữ liệu
            $errors = [];

            if (empty($name)) {
                $errors[] = 'Vui lòng nhập tên nhân viên';
            }

            if (empty($email)) {
                $errors[] = 'Vui lòng nhập email';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email không hợp lệ';
            } elseif ($this->staffModel->checkEmailExistsExcept($email, $staffId)) {
                $errors[] = 'Email đã tồn tại trong hệ thống';
            }

            // Nếu không có lỗi, cập nhật thông tin nhân viên
            if (empty($errors)) {
                // Nếu có nhập mật khẩu mới thì cập nhật, không thì giữ nguyên
                if (!empty($password)) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $result = $this->staffModel->updateStaffWithPassword($staffId, $name, $email, $hashedPassword, $role);
                } else {
                    $result = $this->staffModel->updateStaffWithoutPassword($staffId, $name, $email, $role);
                }

                if ($result) {
                    $_SESSION['success_message'] = 'Cập nhật thông tin nhân viên thành công';
                    header('Location: ' . BASE_PATH . '/staff');
                    exit;
                } else {
                    $_SESSION['error_message'] = 'Có lỗi xảy ra, vui lòng thử lại';
                }
            } else {
                $_SESSION['error_message'] = implode('<br>', $errors);
            }

            // Nếu có lỗi, quay lại form với dữ liệu đã nhập
            $_SESSION['form_data'] = [
                'id' => $staffId,
                'name' => $name,
                'email' => $email,
                'role' => $role
            ];

            header('Location: ' . BASE_PATH . '/staff?action=edit&id=' . $staffId);
            exit;
        }
    }

    // Xử lý xóa nhân viên
    public function delete($id)
    {
        // Không cho phép xóa tài khoản đang đăng nhập
        if ($id == $_SESSION['admin_id']) {
            $_SESSION['error_message'] = 'Không thể xóa tài khoản đang đăng nhập';
            header('Location: ' . BASE_PATH . '/staff');
            exit;
        }

        $result = $this->staffModel->deleteStaff($id);

        if ($result) {
            $_SESSION['success_message'] = 'Xóa nhân viên thành công';
        } else {
            $_SESSION['error_message'] = 'Có lỗi xảy ra, vui lòng thử lại';
        }

        header('Location: ' . BASE_PATH . '/staff');
        exit;
    }
}
