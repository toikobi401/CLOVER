<link href="<?php echo BASE_PATH; ?>/public/css/dashboard.css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <h1>Trang Chủ Quản Trị</h1>
        <p>Chào mừng <?php echo isset($admin_name) ? htmlspecialchars($admin_name) : 'Admin'; ?>!</p>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center p-3">
                    <h6 class="card-title">Tổng Sản Phẩm</h6>
                    <h2 class="card-text text-primary"><?php echo isset($totalProducts) ? htmlspecialchars($totalProducts) : 0; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-3">
                    <h6 class="card-title">Tổng Đơn Hàng</h6>
                    <h2 class="card-text text-warning"><?php echo isset($totalOrders) ? htmlspecialchars($totalOrders) : 0; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-3">
                    <h3 class="card-title">Tổng Doanh Thu</h3>
                    <h2 class="card-text text-success"><?php echo isset($totalRevenue) ? number_format($totalRevenue, 0, ',', '.') : '0'; ?> VNĐ</h2>
                </div>
            </div>
        </div>
        <h3>Doanh Thu Theo Ngày</h3>
        <form method="GET" action="<?php echo BASE_PATH; ?>/dashboard" class="filter-section mb-3">
            <div class="row">
                <div class="col-md-2">
                    <label for="month" class="form-label">Tháng</label>
                    <select class="form-control" id="month" name="month">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo isset($month) && $month == $i ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="year" class="form-label">Năm</label>
                    <select class="form-control" id="year" name="year">
                        <?php for ($i = 2020; $i <= 2030; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo isset($year) && $year == $i ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-primary btn-filter">Lọc</button>
                </div>
            </div>
        </form>
        <div class="chart-container">
            <canvas id="revenueChart" height="100"></canvas>
            <script id="revenueData" type="application/json">
                <?php
                    $days = [];
                    $revenues = [];
                    if (!empty($revenueData)) {
                        foreach ($revenueData as $data) {
                            $days[] = date('d', strtotime($data['order_date']));
                            $revenues[] = $data['daily_revenue'] ?: 0;
                        }
                    } else {
                        $days[] = 'Không có dữ liệu';
                        $revenues[] = 0;
                    }
                    echo json_encode(['days' => $days, 'revenues' => $revenues]);
                ?>
            </script>
        </div>
    </div>
</div>