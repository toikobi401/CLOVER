document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart')?.getContext('2d');
    if (ctx) {
        const revenueData = JSON.parse(document.getElementById('revenueData')?.textContent || '{"days": ["Không có dữ liệu"], "revenues": [0]}');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: revenueData.days,
                datasets: [{
                    label: 'Doanh Thu (VNĐ)',
                    data: revenueData.revenues,
                    backgroundColor: 'rgba(75, 192, 192, 0.6)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + ' VNĐ';
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Ngày'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });
    }
});