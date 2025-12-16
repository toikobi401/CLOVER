<?php
class CartModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function addToCart($productId, $quantity) {
        try {
            $stmt = $this->conn->prepare("SELECT id, name, price, quantity AS stock FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                error_log("Product not found: productId=$productId");
                return ['success' => false, 'message' => 'Sản phẩm không tồn tại.'];
            }

            if ($quantity <= 0) {
                error_log("Invalid quantity: productId=$productId, quantity=$quantity");
                return ['success' => false, 'message' => 'Số lượng không hợp lệ.'];
            }

            if ($product['stock'] < $quantity) {
                error_log("Insufficient stock: productId=$productId, requested=$quantity, available={$product['stock']}");
                return ['success' => false, 'message' => 'Sản phẩm không đủ tồn kho.'];
            }

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $existingQuantity = isset($_SESSION['cart'][$productId]['quantity']) ? $_SESSION['cart'][$productId]['quantity'] : 0;
            $newQuantity = $existingQuantity + $quantity;

            if ($newQuantity > $product['stock']) {
                error_log("Total quantity exceeds stock: productId=$productId, requested=$newQuantity, available={$product['stock']}");
                return ['success' => false, 'message' => 'Tổng số lượng vượt quá tồn kho.'];
            }

            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $newQuantity,
                'stock' => $product['stock']
            ];

            error_log("Cart updated: productId=$productId, newQuantity=$newQuantity");
            return ['success' => true, 'message' => 'Thêm sản phẩm thành công.'];
        } catch (PDOException $e) {
            error_log("Database error in addToCart: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi cơ sở dữ liệu: ' . $e->getMessage()];
        }
    }

    public function getCartItems() {
        $cartItems = [];
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $productId => $item) {
                try {
                    $stmt = $this->conn->prepare("SELECT image FROM images WHERE product_id = ? LIMIT 1");
                    $stmt->execute([$productId]);
                    $image = $stmt->fetch(PDO::FETCH_ASSOC);
                    $cartItems[] = array_merge($item, ['image' => $image['image'] ?? 'default.jpg']);
                } catch (PDOException $e) {
                    error_log("Database error in getCartItems for productId=$productId: " . $e->getMessage());
                    $cartItems[] = $item + ['image' => 'default.jpg'];
                }
            }
        }
        error_log("Cart items retrieved: " . count($cartItems));
        return $cartItems;
    }

    public function updateCart($productId, $quantity) {
        try {
            $stmt = $this->conn->prepare("SELECT quantity AS stock FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                error_log("Product not found in updateCart: productId=$productId");
                return ['success' => false, 'message' => 'Sản phẩm không tồn tại.'];
            }

            if ($quantity <= 0) {
                error_log("Invalid quantity in updateCart: productId=$productId, quantity=$quantity");
                return ['success' => false, 'message' => 'Số lượng không hợp lệ.'];
            }

            if ($quantity > $product['stock']) {
                error_log("Quantity exceeds stock in updateCart: productId=$productId, requested=$quantity, available={$product['stock']}");
                return ['success' => false, 'message' => 'Số lượng vượt quá tồn kho.'];
            }

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
                $_SESSION['cart'][$productId]['stock'] = $product['stock'];
                error_log("Cart updated: productId=$productId, newQuantity=$quantity");
                return ['success' => true, 'message' => 'Cập nhật giỏ hàng thành công.'];
            }

            error_log("Product not in cart: productId=$productId");
            return ['success' => false, 'message' => 'Sản phẩm không có trong giỏ hàng.'];
        } catch (PDOException $e) {
            error_log("Database error in updateCart: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi cơ sở dữ liệu: ' . $e->getMessage()];
        }
    }

    public function removeFromCart($productId) {
        try {
            if (isset($_SESSION['cart'][$productId])) {
                unset($_SESSION['cart'][$productId]);
                if (empty($_SESSION['cart'])) {
                    unset($_SESSION['cart']);
                }
                error_log("Product removed: productId=$productId");
                return ['success' => true, 'message' => 'Xóa sản phẩm thành công.'];
            }
            error_log("Product not in cart: productId=$productId");
            return ['success' => true, 'message' => 'Sản phẩm đã được xóa hoặc không có trong giỏ hàng.'];
        } catch (Exception $e) {
            error_log("Error in removeFromCart: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
        }
    }

    public function getCartCount() {
        $count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
        error_log("Cart count calculated: $count");
        return $count;
    }

    public function updateStockQuantity($productId, $quantity) {
        try {
            $productId = filter_var($productId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

            if ($productId === null || $quantity === null) {
                throw new Exception("ID sản phẩm hoặc số lượng không hợp lệ: productId=$productId, quantity=$quantity");
            }

            $stmt = $this->conn->prepare("SELECT quantity AS stock FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new Exception("Sản phẩm không tồn tại: productId=$productId");
            }

            if ($product['stock'] < $quantity) {
                throw new Exception("Không đủ tồn kho: productId=$productId, requested=$quantity, available={$product['stock']}");
            }

            $stmt = $this->conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            $stmt->execute([$quantity, $productId]);

            if ($stmt->rowCount() === 0) {
                file_put_contents('debug.log', "Stock not updated for productId=$productId (possibly same quantity)\n", FILE_APPEND);
            } else {
                file_put_contents('debug.log', "Stock updated: productId=$productId, quantity reduced by $quantity\n", FILE_APPEND);
            }
        } catch (Exception $e) {
            error_log("Error updating stock quantity: " . $e->getMessage());
            file_put_contents('debug.log', "Error updating stock quantity: " . $e->getMessage() . "\n", FILE_APPEND);
            throw $e;
        }
    }
}
?>