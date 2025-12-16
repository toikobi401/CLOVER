<div class="content-wrapper">
    <link href="<?php echo BASE_PATH; ?>/public/css/detail.css" rel="stylesheet">
    <div class="container">
        <h2>Chi tiết Đơn hàng #<?php echo htmlspecialchars($order['id']); ?></h2>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Thông tin khách hàng</h5>
                <p><strong>Tên khách hàng:</strong> <?php echo htmlspecialchars($order['name'] ?? 'N/A'); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></p>
                <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['address'] ?? 'N/A'); ?></p>
                <p><strong>Ghi chú:</strong> <?php echo htmlspecialchars($order['note'] ?? 'Không có'); ?></p>
                
                <h5 class="card-title mt-4">Thông tin đơn hàng</h5>
                <p><strong>Phương thức thanh toán:</strong> <?php echo htmlspecialchars($order['payment'] ?? 'N/A'); ?></p>
                <p><strong>Trạng thái:</strong> <?php echo htmlspecialchars($order['status'] ?? 'N/A'); ?></p>
                <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_price'] ?? 0, 0, ',', '.') . ' VNĐ'; ?></p>
                <p><strong>Ngày tạo:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
                <p><strong>Ngày cập nhật:</strong> <?php echo htmlspecialchars($order['updated_at']); ?></p>
                
                <h5 class="card-title mt-4">Danh sách sản phẩm</h5>
                <?php if (!empty($orderDetails)): ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID Sản phẩm</th>
                                <th>Tên sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderDetails as $detail): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($detail['product_id']); ?></td>
                                    <td><?php echo htmlspecialchars($detail['name']); ?></td>
                                    <td><?php echo htmlspecialchars($detail['quantity']); ?></td>
                                    <td><?php echo number_format($detail['price'], 0, ',', '.') . ' VNĐ'; ?></td>
                                    <td><?php echo number_format($detail['quantity'] * $detail['price'], 0, ',', '.') . ' VNĐ'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Không có sản phẩm nào trong đơn hàng này.</p>
                <?php endif; ?>
                
                <a href="<?php echo BASE_PATH; ?>/order" class="btn btn-secondary mt-3">Quay lại</a>
            </div>
        </div>
    </div>
</div>