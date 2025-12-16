<?php
require_once 'config/database.php';

class CategoryModels {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll($page = 1, $perPage = 6, $search = '') {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT * FROM categories WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $query .= " AND name LIKE :search";
            $params[':search'] = "%$search%";
        }

        $query .= " ORDER BY id DESC LIMIT :offset, :perPage";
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
        $query = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getTotalCategories($search = '') {
        $query = "SELECT COUNT(*) FROM categories WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $query .= " AND name LIKE :search";
            $params[':search'] = "%$search%";
        }

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn() ?: 0;
    }

    public function add($data) {
        $query = "INSERT INTO categories (name, image, created_at, updated_at) VALUES (:name, :image, :created_at, :updated_at)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':name' => $data['name'],
            ':image' => $data['image'] ?? 'NULL',
            ':created_at' => date('Y-m-d H:i:s'),
            ':updated_at' => date('Y-m-d H:i:s')
        ]);
        return $result;
    }

    public function update($id, $data) {
        $query = "UPDATE categories SET name = :name, image = :image, updated_at = :updated_at WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':name' => $data['name'],
            ':image' => $data['image'] ?? 'NULL',
            ':updated_at' => date('Y-m-d H:i:s'),
            ':id' => $id
        ]);
        return $result;
    }

    public function delete($id) {
        $query = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}