<?php
require_once 'config/database.php';

class AdminModels {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        if (!$this->db) {
            die("Kết nối database thất bại.");
        }
    }

    public function login($email, $password) {
        $query = "SELECT * FROM admins WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;       
    }
}
?>