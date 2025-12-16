<?php
class UserModel {
    private $conn;
    private $table = 'users';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function register($name, $email, $phone, $address, $password) {
        $query = "INSERT INTO " . $this->table . " (name, email, phone, address, password, created_at, updated_at) 
                  VALUES (:name, :email, :phone, :address, :password, NOW(), NOW())";
        $stmt = $this->conn->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));
        $phone = htmlspecialchars(strip_tags($phone));
        $address = htmlspecialchars(strip_tags($address));
        $password = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':password', $password);

        if ($stmt->execute()) {
            return ['id' => $this->conn->lastInsertId()];
        }
        return false;
    }

    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function login($email, $password) {
        $query = "SELECT id, name, email, phone, address, password, status FROM " . $this->table . " WHERE email = :email AND status = 1";
        $stmt = $this->conn->prepare($query);
        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getOrders($userId) {
        $query = "SELECT id, created_at, total_price, status FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderById($orderId, $userId) {
        $query = "SELECT id, name, email, phone, address, note, total_price, payment, status, created_at 
                  FROM orders WHERE id = :order_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderDetails($orderId) {
        $query = "SELECT op.name, op.quantity, op.price, i.image 
                  FROM order_products op 
                  LEFT JOIN images i ON op.product_id = i.product_id 
                  WHERE op.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateOrderStatus($orderId, $status, $userId) {
        $query = "UPDATE orders SET status = :status, updated_at = NOW() 
                  WHERE id = :order_id AND user_id = :user_id 
                  AND (status = 'Chờ xác nhận' OR status = 'Đang giao')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateUser($userId, $name, $email, $phone, $address) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, email = :email, phone = :phone, address = :address, updated_at = NOW() 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));
        $phone = htmlspecialchars(strip_tags($phone));
        $address = htmlspecialchars(strip_tags($address));

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Cập nhật token đặt lại mật khẩu cho email
    public function updateResetToken($email, $token, $expires) {
        $query = "UPDATE " . $this->table . " 
                  SET token = :token, expires = :expires
                  WHERE email = :email";
        $stmt = $this->conn->prepare($query);

        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':expires', $expires);

        return $stmt->execute();
    }

    // Kiểm tra tính hợp lệ của token đặt lại mật khẩu
    public function verifyResetToken($token) {
        $query = "SELECT email, expires FROM " . $this->table . " WHERE token = :token";
        $stmt = $this->conn->prepare($query);
        $token = htmlspecialchars(strip_tags($token));
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result && strtotime($result['expires']) >= time()) {
            return $result;
        }
        return false;
    }

    // Cập nhật mật khẩu mới và xóa token
    public function resetPassword($token, $password) {
        $query = "UPDATE " . $this->table . " 
                  SET password = :password, token = NULL, expires = NULL, updated_at = NOW() 
                  WHERE token = :token";
        $stmt = $this->conn->prepare($query);

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $token = htmlspecialchars(strip_tags($token));
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':token', $token);

        return $stmt->execute();
    }
    public function getUserByEmail($email) {
        $query = "SELECT name FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $email = htmlspecialchars(strip_tags($email));
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
        
    }
}
?>