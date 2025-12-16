<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Lịch sử đơn hàng - CLOVER'); ?></title>
    <link rel="stylesheet" href="/BTL_Nhom2/assets/css/history.css">
    <style>
        .action-btn {
            padding: 5px 10px;
            margin: 0 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: #fff;
            text-decoration: none;
        }
        .details-btn {
            background-color: #007bff;
        }
        .details-btn:hover {
            background-color: #0056b3;
        }
        .complete-btn {
            background-color: #28a745;
        }
        .complete-btn:hover {
            background-color: #218838;
        }
        .cancel-btn {
            background-color: #dc3545;
        }
        .cancel-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <?php include 'views/layouts/headeruser.php'; ?>
    <div class="section">
        <div class="container">
            <h2 class="section-title">Lịch sử đơn hàng</h2>
            <?php if (empty($orders)): ?>
                <p class="no-orders">Bạn chưa có đơn hàng nào.</p>
            <?php else: ?>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Mã đơn hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($order['created_at']))); ?></td>
                                <td><?php echo number_format($order['total_price']); ?>đ</td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                                <td>
                                    <a href="/BTL_Nhom2/index.php?controller=user&action=orderDetails&order_id=<?php echo $order['id']; ?>" class="action-btn details-btn">Xem chi tiết</a>
                                    <?php if ($order['status'] == 'Chờ xác nhận' || $order['status'] == 'Đang giao'): ?>
                                        <a href="/BTL_Nhom2/index.php?controller=user&action=completeOrder&order_id=<?php echo $order['id']; ?>" class="action-btn complete-btn">Đã giao</a>
                                        <a href="/BTL_Nhom2/index.php?controller=user&action=cancelOrder&order_id=<?php echo $order['id']; ?>" class="action-btn cancel-btn" onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?');">Hủy đơn</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>