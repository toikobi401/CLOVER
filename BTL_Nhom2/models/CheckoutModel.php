<?php
class CheckoutModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function saveOrder($userId, $name, $email, $phone, $address, $note, $paymentCode, $discountedTotal, $cartItems) {
        try {
            $this->conn->beginTransaction();

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Email không hợp lệ.");
            }

            if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
                throw new Exception("Số điện thoại không hợp lệ.");
            }

            $validPayments = ['PayOS', 'Tiền mặt'];
            if (!in_array($paymentCode, $validPayments)) {
                throw new Exception("Phương thức thanh toán không hợp lệ: $paymentCode");
            }

            if (empty($cartItems) || !is_array($cartItems)) {
                throw new Exception("Danh sách sản phẩm trống hoặc không hợp lệ.");
            }

            $stmt = $this->conn->prepare("
                INSERT INTO orders (user_id, name, email, phone, address, note, total_price, payment, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Chờ xác nhận', NOW())
            ");
            $stmt->execute([$userId, $name, $email, $phone, $address, $note, $discountedTotal, $paymentCode]);
            $orderId = $this->conn->lastInsertId();

            $stmt = $this->conn->prepare("
                INSERT INTO order_products (order_id, product_id, name, quantity, price, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            foreach ($cartItems as $item) {
                if (!isset($item['id'], $item['name'], $item['quantity'], $item['price'])) {
                    throw new Exception("Dữ liệu sản phẩm không hợp lệ: " . json_encode($item));
                }
                $productId = filter_var($item['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
                $name = filter_var($item['name'], FILTER_SANITIZE_STRING, ['flags' => FILTER_FLAG_STRIP_HIGH]) ?: '';
                $quantity = filter_var($item['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
                $price = filter_var($item['price'], FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]) ?: 0.0;

                if ($productId === null || empty($name) || $quantity < 1 || $price < 0) {
                    throw new Exception("Giá trị không hợp lệ trong sản phẩm: product_id=$productId, name=$name, quantity=$quantity, price=$price");
                }

                $stmt->execute([$orderId, $productId, $name, $quantity, $price]);
            }

            $this->conn->commit();
            file_put_contents('debug.log', "Order saved successfully: ID $orderId, user_id: " . ($userId ?? 'NULL') . "\n", FILE_APPEND);
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error saving order: " . $e->getMessage());
            file_put_contents('debug.log', "Error saving order: " . $e->getMessage() . "\n", FILE_APPEND);
            throw $e;
        }
    }

    public function updateOrderStatus($orderId, $status) {
        try {
            $validStatuses = ['Hủy đơn', 'Chờ xác nhận', 'Đang giao', 'Đã giao'];
            if (!in_array($status, $validStatuses)) {
                throw new Exception("Trạng thái '$status' không hợp lệ. Chỉ chấp nhận: " . implode(', ', $validStatuses));
            }

            $orderId = filter_var($orderId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
            if ($orderId === null) {
                throw new Exception("ID đơn hàng không hợp lệ: $orderId");
            }

            $stmt = $this->conn->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $orderId]);

            if ($stmt->rowCount() === 0) {
                $checkStmt = $this->conn->prepare("SELECT COUNT(*) FROM orders WHERE id = ?");
                $checkStmt->execute([$orderId]);
                if ($checkStmt->fetchColumn() > 0) {
                    file_put_contents('debug.log', "Order ID $orderId exists but status not updated (possibly same status)\n", FILE_APPEND);
                } else {
                    throw new Exception("Không tìm thấy đơn hàng với ID: $orderId");
                }
            } else {
                file_put_contents('debug.log', "Order status updated: ID $orderId, status: $status\n", FILE_APPEND);
            }
        } catch (Exception $e) {
            error_log("Error updating order status: " . $e->getMessage());
            file_put_contents('debug.log', "Error updating order status: " . $e->getMessage() . "\n", FILE_APPEND);
            throw $e;
        }
    }

    public function getOrderById($orderId) {
        try {
            $orderId = filter_var($orderId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
            if ($orderId === null) {
                throw new Exception("ID đơn hàng không hợp lệ: $orderId");
            }

            $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ?");
            $stmt->execute([$orderId]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                throw new Exception("Không tìm thấy đơn hàng với ID: $orderId");
            }

            return $order;
        } catch (Exception $e) {
            error_log("Error fetching order: " . $e->getMessage());
            file_put_contents('debug.log', "Error fetching order: " . $e->getMessage() . "\n", FILE_APPEND);
            return false;
        }
    }

    public function getOrderItems($orderId) {
        try {
            $orderId = filter_var($orderId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
            if ($orderId === null) {
                throw new Exception("ID đơn hàng không hợp lệ: $orderId");
            }

            $stmt = $this->conn->prepare("
                SELECT product_id, name, quantity, price
                FROM order_products
                WHERE order_id = ?
            ");
            $stmt->execute([$orderId]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($items)) {
                file_put_contents('debug.log', "No items found for Order ID: $orderId\n", FILE_APPEND);
            }

            return $items;
        } catch (Exception $e) {
            error_log("Error fetching order items: " . $e->getMessage());
            file_put_contents('debug.log', "Error fetching order items: " . $e->getMessage() . "\n", FILE_APPEND);
            return [];
        }
    }

    /**
     * Cập nhật trạng thái thanh toán
     */
    public function updatePaymentStatus($orderId, $paymentStatus) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE orders 
                SET payment_status = ?, 
                    payment_verified_at = NOW()
                WHERE id = ?
            ");
            return $stmt->execute([$paymentStatus, $orderId]);
        } catch (Exception $e) {
            error_log("Error updating payment status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cập nhật PayOS transaction ID
     */
    public function updatePayOSTransaction($orderId, $transactionId) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE orders 
                SET payos_transaction_id = ?
                WHERE id = ?
            ");
            return $stmt->execute([$transactionId, $orderId]);
        } catch (Exception $e) {
            error_log("Error updating PayOS transaction: " . $e->getMessage());
            return false;
        }
    }
}
?>