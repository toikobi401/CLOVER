<?php
require_once 'config/database.php';

class ProductModels {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll($page = 1, $perPage = 6, $search = '', $category_id = '') {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT p.*, c.name AS category_name, b.name AS brand_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN brands b ON p.brand_id = b.id 
                  WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $isNumeric = is_numeric($search) && $search > 0;
            if ($isNumeric) {
                $query .= " AND p.id = :search_id";
                $params[':search_id'] = (int)$search;
            } else {
                $query .= " AND p.name LIKE :search";
                $params[':search'] = "%$search%";
            }
        }

        if ($category_id) {
            $query .= " AND p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        $query .= " ORDER BY p.id DESC LIMIT :offset, :perPage";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getById($id) {
        $query = "SELECT p.*, c.name AS category_name, b.name AS brand_name, b.id AS brand_id 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN brands b ON p.brand_id = b.id 
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getTotalProducts($search = '', $category_id = '') {
        $query = "SELECT COUNT(*) FROM products p WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $isNumeric = is_numeric($search) && $search > 0;
            if ($isNumeric) {
                $query .= " AND p.id = :search_id";
                $params[':search_id'] = (int)$search;
            } else {
                $query .= " AND p.name LIKE :search";
                $params[':search'] = "%$search%";
            }
        }

        if ($category_id) {
            $query .= " AND p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn() ?: 0;
    }

    public function getAllCategories() {
        $query = "SELECT * FROM categories";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getAllBrands() {
        $query = "SELECT id, name FROM brands";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function checkBrandExists($brand_id) {
        if (empty($brand_id)) return false;
        $query = "SELECT COUNT(*) FROM brands WHERE id = :brand_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':brand_id', $brand_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function checkCategoryExists($category_id) {
        if (empty($category_id)) return false;
        $query = "SELECT COUNT(*) FROM categories WHERE id = :category_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function getProductImages($product_id) {
        $query = "SELECT image FROM images WHERE product_id = :product_id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function add($data) {
        $query = "INSERT INTO products (brand_id, category_id, name, price, quantity, description, is_featured) 
                  VALUES (:brand_id, :category_id, :name, :price, :quantity, :description, :is_featured)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':brand_id' => $data['brand_id'] ?? null,
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':quantity' => $data['quantity'],
            ':description' => $data['description'] ?? '',
            ':is_featured' => $data['is_featured'] ?? 0
        ]);
        
        if ($result && isset($data['image'])) {
            $productId = $this->db->lastInsertId();
            $queryImage = "INSERT INTO images (product_id, image) VALUES (:product_id, :image)";
            $stmtImage = $this->db->prepare($queryImage);
            $stmtImage->execute([':product_id' => $productId, ':image' => $data['image']]);
        }
        return $result;
    }

    public function update($id, $data) {
        $query = "UPDATE products SET brand_id = :brand_id, category_id = :category_id, name = :name, 
                         price = :price, quantity = :quantity, description = :description, 
                         is_featured = :is_featured WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':brand_id' => $data['brand_id'] ?? null,
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':quantity' => $data['quantity'],
            ':description' => $data['description'] ?? '',
            ':is_featured' => $data['is_featured'] ?? 0,
            ':id' => $id
        ]);

        if ($result && isset($data['image'])) {
            $queryImage = "UPDATE images SET image = :image WHERE product_id = :product_id";
            $stmtImage = $this->db->prepare($queryImage);
            $stmtImage->execute([':image' => $data['image'], ':product_id' => $id]);
        }
        return $result;
    }

    public function delete($id) {
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}
?>