<?php
class CustomerModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getCustomers($search = '', $page = 1, $perPage = 10) {
        try {
            $search_query = '';
            $search_params = [];

            if (!empty($search)) {
                $search_query = "WHERE name LIKE :search OR email LIKE :search OR id LIKE :search";
                $search_params = [':search' => '%' . $search . '%'];
            }

            $offset = ($page - 1) * $perPage;

            $query = "SELECT * FROM users $search_query ORDER BY created_at DESC LIMIT :perPage OFFSET :offset";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            foreach ($search_params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi truy vấn cơ sở dữ liệu: " . $e->getMessage());
            return [];
        }
    }

    public function getTotalCustomers($search = '') {
        try {
            $search_query = '';
            $search_params = [];

            if (!empty($search)) {
                $search_query = "WHERE name LIKE :search OR email LIKE :search OR id LIKE :search";
                $search_params = [':search' => '%' . $search . '%'];
            }

            $query = "SELECT COUNT(*) FROM users $search_query";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($search_params);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Lỗi đếm khách hàng: " . $e->getMessage());
            return 0;
        }
    }
}
?>