<?php
class DiscountModel {
    private $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    // Lấy thông tin mã giảm giá theo mã
    public function getDiscountByCode($code) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM vouchers WHERE name = ? LIMIT 1");
            $stmt->execute([$code]);
            $discount = $stmt->fetch(PDO::FETCH_ASSOC);
            return $discount;
        } catch (PDOException $e) {
            error_log("Lỗi khi truy vấn mã giảm giá: " . $e->getMessage());
            return null;
        }
    }

    // Lấy danh sách mã giảm giá đang hoạt động (cho chatbot)
    public function getActiveVouchers() {
        try {
            $stmt = $this->conn->prepare("
                SELECT name, discount_percentage, expiry_date 
                FROM vouchers 
                WHERE is_active = 1 
                AND start_date <= CURDATE() 
                AND expiry_date >= CURDATE()
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi khi truy vấn danh sách mã giảm giá: " . $e->getMessage());
            return [];
        }
    }

    // Lấy một mã giảm giá đang hoạt động cho hot deal
    public function getHotDealVoucher() {
        try {
            $stmt = $this->conn->prepare("
                SELECT name, discount_percentage, expiry_date 
                FROM vouchers 
                WHERE is_active = 1 
                AND start_date <= CURDATE() 
                AND expiry_date >= CURDATE() 
                LIMIT 1
            ");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi khi truy vấn mã giảm giá hot deal: " . $e->getMessage());
            return null;
        }
    }
}
?>