<?php
class BrandModel {
    private $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }
    
    /**
     * Lấy tất cả thương hiệu
     */
    public function getAllBrands() {
        $query = "SELECT * FROM brands ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Lấy thông tin thương hiệu theo ID
     */
    public function getBrandById($id) {
        $query = "SELECT * FROM brands WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>