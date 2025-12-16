<?php
// Bảo vệ chống include nhiều lần
if (!class_exists('OrderModels')) {

require_once __DIR__ . '/../config/database.php';

class OrderModels {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getTotalOrders() {
        $query = "SELECT COUNT(*) FROM orders";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return (int)$stmt->fetchColumn() ?: 0;
    }

    public function getTotalOrdersByMonth($month, $year) {
        $query = "SELECT COUNT(*) FROM orders WHERE MONTH(created_at) = :month AND YEAR(created_at) = :year";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        $stmt->bindValue(':year', $year, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn() ?: 0;
    }

    public function getTotalRevenue() {
        // PayOS webhook tự động cập nhật payment_status='Đã thanh toán'
        // Chỉ tính doanh thu các đơn đã được Admin xác nhận (Đang giao, Đã giao)
        $query = "SELECT SUM(total_price) FROM orders 
                  WHERE payment_status = 'Đã thanh toán' 
                  AND status NOT IN ('Chờ xác nhận', 'Đã hủy')";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return (float)$stmt->fetchColumn() ?: 0;
    }

    public function getTotalRevenueByMonth($month, $year) {
        // PayOS webhook tự động cập nhật payment_status='Đã thanh toán'
        $query = "SELECT SUM(total_price) FROM orders 
                  WHERE MONTH(created_at) = :month AND YEAR(created_at) = :year
                  AND payment_status = 'Đã thanh toán'
                  AND status NOT IN ('Chờ xác nhận', 'Đã hủy')";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        $stmt->bindValue(':year', $year, PDO::PARAM_INT);
        $stmt->execute();
        return (float)$stmt->fetchColumn() ?: 0;
    }

    public function getDailySales($month, $year) {
        // PayOS webhook tự động cập nhật payment_status='Đã thanh toán'
        $query = "SELECT DATE(created_at) AS order_date, 
                         SUM(total_price) AS daily_revenue
                  FROM orders 
                  WHERE MONTH(created_at) = :month AND YEAR(created_at) = :year
                  AND payment_status = 'Đã thanh toán'
                  AND status NOT IN ('Chờ xác nhận', 'Đã hủy')
                  GROUP BY DATE(created_at) 
                  ORDER BY order_date ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        $stmt->bindValue(':year', $year, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getAllOrdersWithUserInfo($page = 1, $perPage = 6, $id = null, $search = '', $product_search = '', $status = '') {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT o.id, o.name AS customer_name, o.email, o.phone, o.address, 
                         COUNT(op.id) AS order_count, o.payment, o.status, o.created_at, o.total_price
                  FROM orders o 
                  LEFT JOIN order_products op ON o.id = op.order_id";
        $conditions = [];
        if ($id) {
            $conditions[] = "o.id = :id";
        }
        if ($search) {
            $conditions[] = "(o.id = :search_id OR o.name LIKE :search)";
        }
        if ($product_search) {
            $conditions[] = "(op.product_id = :product_search_id OR op.name LIKE :product_search)";
        }
        if ($status) {
            $conditions[] = "o.status = :status";
        }
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        $query .= " GROUP BY o.id, o.name, o.email, o.phone, o.address, o.payment, o.status, o.created_at, o.total_price
                    ORDER BY o.created_at DESC 
                    LIMIT :offset, :perPage";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
        if ($id) {
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        }
        if ($search) {
            if (is_numeric($search)) {
                $stmt->bindValue(':search_id', (int)$search, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':search_id', 0, PDO::PARAM_INT);
            }
            $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
        }
        if ($product_search) {
            if (is_numeric($product_search)) {
                $stmt->bindValue(':product_search_id', (int)$product_search, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':product_search_id', 0, PDO::PARAM_INT);
            }
            $stmt->bindValue(':product_search', '%' . $product_search . '%', PDO::PARAM_STR);
        }
        if ($status) {
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getOrderById($id) {
        $query = "SELECT o.*, COUNT(op.id) AS order_count 
                  FROM orders o 
                  LEFT JOIN order_products op ON o.id = op.order_id 
                  WHERE o.id = :id 
                  GROUP BY o.id, o.name, o.email, o.phone, o.address, o.note, o.total_price, o.payment, o.status, o.created_at, o.updated_at 
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getOrderDetails($orderId) {
        $query = "SELECT op.product_id, op.name, op.quantity, op.price 
                  FROM order_products op 
                  WHERE op.order_id = :order_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getTotalOrdersCount($search = '', $product_search = '', $status = '') {
        $query = "SELECT COUNT(DISTINCT o.id) FROM orders o 
                  LEFT JOIN order_products op ON o.id = op.order_id";
        $conditions = [];
        if ($search) {
            $conditions[] = "(o.id = :search_id OR o.name LIKE :search)";
        }
        if ($product_search) {
            $conditions[] = "(op.product_id = :product_search_id OR op.name LIKE :product_search)";
        }
        if ($status) {
            $conditions[] = "o.status = :status";
        }
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        $stmt = $this->db->prepare($query);
        if ($search) {
            if (is_numeric($search)) {
                $stmt->bindValue(':search_id', (int)$search, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':search_id', 0, PDO::PARAM_INT);
            }
            $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
        }
        if ($product_search) {
            if (is_numeric($product_search)) {
                $stmt->bindValue(':product_search_id', (int)$product_search, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':product_search_id', 0, PDO::PARAM_INT);
            }
            $stmt->bindValue(':product_search', '%' . $product_search . '%', PDO::PARAM_STR);
        }
        if ($status) {
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn() ?: 0;
    }

    public function updateStatus($id, $status) {
        try {
            $query = "UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([':status' => $status, ':id' => $id]);
            if ($result === false) {
                error_log("Lỗi khi thực thi truy vấn updateStatus: " . print_r($stmt->errorInfo(), true));
                return false;
            }
            $rowCount = $stmt->rowCount();
            if ($rowCount === 0) {
                error_log("Không có đơn hàng nào được cập nhật với ID: $id");
            }
            return $rowCount > 0;
        } catch (Exception $e) {
            error_log("Lỗi khi cập nhật trạng thái: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        $query = "DELETE FROM orders WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function add($orderData, $products) {
        try {
            $this->db->beginTransaction();

            $query = "INSERT INTO orders (user_id, name, email, phone, address, payment, status, total_price, note, created_at) 
                      VALUES (:user_id, :name, :email, :phone, :address, :payment, :status, :total_price, :note, NOW())";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':user_id' => $orderData['user_id'],
                ':name' => $orderData['name'],
                ':email' => $orderData['email'],
                ':phone' => $orderData['phone'],
                ':address' => $orderData['address'],
                ':payment' => $orderData['payment'],
                ':status' => $orderData['status'],
                ':total_price' => $orderData['total_price'],
                ':note' => $orderData['note']
            ]);
            $orderId = $this->db->lastInsertId();

            if (!empty($products)) {
                $query = "INSERT INTO order_products (order_id, product_id, quantity, name, price) VALUES (:order_id, :product_id, :quantity, :name, :price)";
                $stmt = $this->db->prepare($query);
                foreach ($products as $product) {
                    $productInfo = $this->getProductById($product['product_id']);
                    $stmt->execute([
                        ':order_id' => $orderId,
                        ':product_id' => $product['product_id'],
                        ':quantity' => $product['quantity'],
                        ':name' => $productInfo['name'],
                        ':price' => $productInfo['price']
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getProductById($productId) {
        $query = "SELECT * FROM products WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }
}

} // Đóng bảo vệ chống include nhiều lần
?>