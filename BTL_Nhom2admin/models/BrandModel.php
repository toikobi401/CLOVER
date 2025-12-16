<?php

class BrandModel {
    private $conn;
    private $table = 'brands';

    public function __construct($conn) {
        $this->conn = $conn;
    }


    public function getAllBrands($search = '') {
        $query = "SELECT * FROM " . $this->table;
        if (!empty($search)) {
            $query .= " WHERE name LIKE :search";
        }
        $query .= " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        if (!empty($search)) {
            $searchTerm = "%$search%";
            $stmt->bindParam(':search', $searchTerm);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getBrandById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add new brand
    public function addBrand($name) {
        $query = "INSERT INTO " . $this->table . " (name, created_at, updated_at) 
                  VALUES (:name, NOW(), NOW())";
        $stmt = $this->conn->prepare($query);
        
        $name = htmlspecialchars(strip_tags($name));
        $stmt->bindParam(':name', $name);
        
        return $stmt->execute();
    }

    public function updateBrand($id, $name) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, updated_at = NOW() 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $name = htmlspecialchars(strip_tags($name));
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }


    public function deleteBrand($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }


    public function nameExists($name, $excludeId = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE name = :name";
        if ($excludeId) {
            $query .= " AND id != :excludeId";
        }
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        if ($excludeId) {
            $stmt->bindParam(':excludeId', $excludeId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
}
?>