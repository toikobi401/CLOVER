<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Chi tiết đơn hàng - CLOVER'); ?></title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/history.css">
    <style>
        .order-info {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .order-info p {
            margin: 10px 0;
        }
        .order-info p label {
            font-weight: 600;
            color: #555;
        }
        .order-info p span {
            color: #333;
            margin-left: 10px;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background-color: #0056b3;
        }
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php include 'views/layouts/headeruser.php'; ?>
    <div class="section">
        <div class="container">
            <h2 class="section-title">Chi tiết đơn hàng #<?php echo htmlspecialchars($order['id']); ?></h2>
            <a href="/BTL_Nhom2/index.php?controller=user&action=orders" class="back-btn">Quay lại</a>
            <div class="order-info">
                <p><label>Ngày đặt:</label><span><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($order['created_at']))); ?></span></p>
                <p><label>Tổng tiền:</label><span><?php echo number_format($order['total_price']); ?>đ</span></p>
                <p><label>Phương thức thanh toán:</label><span><?php echo htmlspecialchars($order['payment']); ?></span></p>
                <p><label>Trạng thái:</label><span><?php echo htmlspecialchars($order['status']); ?></span></p>
                <p><label>Họ tên:</label><span><?php echo htmlspecialchars($order['name']); ?></span></p>
                <p><label>Email:</label><span><?php echo htmlspecialchars($order['email']); ?></span></p>
                <p><label>Số điện thoại:</label><span><?php echo htmlspecialchars($order['phone']); ?></span></p>
                <p><label>Địa chỉ:</label><span><?php echo htmlspecialchars($order['address']); ?></span></p>
                <?php if (!empty($order['note'])): ?>
                    <p><label>Ghi chú:</label><span><?php echo htmlspecialchars($order['note']); ?></span></p>
                <?php endif; ?>
            </div>
            <h3>Danh sách sản phẩm</h3>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Ảnh sản phẩm</th>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderDetails as $item): ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['image'])): ?>
                                    <img src="/BTL_Nhom2/assets/img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="product-image">
                                <?php else: ?>
                                    <span>Không có ảnh</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td><?php echo number_format($item['price']); ?>đ</td>
                            <td><?php echo number_format($item['quantity'] * $item['price']); ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>