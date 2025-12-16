<?php
class StaffModel
{
    private $db;

    public function __construct()
    {
        // Kết nối database
        require_once 'config/database.php';
        $database = new Database();
        $this->db = $database->connect();
    }

    // Lấy tất cả nhân viên
    public function getAllStaff()
    {
        $query = "SELECT * FROM admins ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin nhân viên theo ID
    public function getStaffById($id)
    {
        $query = "SELECT * FROM admins WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Kiểm tra email đã tồn tại chưa
    public function checkEmailExists($email)
    {
        $query = "SELECT COUNT(*) FROM admins WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    // Kiểm tra email đã tồn tại chưa (trừ nhân viên hiện tại)
    public function checkEmailExistsExcept($email, $id)
    {
        $query = "SELECT COUNT(*) FROM admins WHERE email = ? AND id != ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->bindParam(2, $id);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    // Thêm nhân viên mới
    public function addStaff($name, $email, $password, $role)
    {
        $query = "INSERT INTO admins (name, email, password, role, created_at, updated_at) 
                  VALUES (?, ?, ?, ?, NOW(), NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $password);
        $stmt->bindParam(4, $role);

        return $stmt->execute();
    }

    // Cập nhật thông tin nhân viên (có mật khẩu)
    public function updateStaffWithPassword($id, $name, $email, $password, $role)
    {
        $query = "UPDATE admins 
                  SET name = ?, email = ?, password = ?, role = ?, updated_at = NOW() 
                  WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $password);
        $stmt->bindParam(4, $role);
        $stmt->bindParam(5, $id);

        return $stmt->execute();
    }

    // Cập nhật thông tin nhân viên (không có mật khẩu)
    public function updateStaffWithoutPassword($id, $name, $email, $role)
    {
        $query = "UPDATE admins 
                  SET name = ?, email = ?, role = ?, updated_at = NOW() 
                  WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $role);
        $stmt->bindParam(4, $id);

        return $stmt->execute();
    }

    // Xóa nhân viên
    public function deleteStaff($id)
    {
        $query = "DELETE FROM admins WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id);

        return $stmt->execute();
    }
}
