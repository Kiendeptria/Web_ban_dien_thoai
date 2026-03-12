<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();

// Include statistics functions
require_once __DIR__ . '/includes/get-stats.php';

// Get date range filter
$dateFrom = $_GET['date_from'] ?? date('Y-m-01'); // First day of current month
$dateTo = $_GET['date_to'] ?? date('Y-m-d'); // Today

// Get statistics
$stats = getDashboardStats($db);

// Get additional statistics for the date range
$dateStats = [];

// Orders in date range
$stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE DATE(order_date) BETWEEN ? AND ?");
$stmt->execute([$dateFrom, $dateTo]);
$dateStats['orders'] = $stmt->fetchColumn();

// Revenue in date range (using View v_daily_revenue)
$stmt = $db->prepare("SELECT SUM(revenue) FROM v_daily_revenue WHERE report_date BETWEEN ? AND ?");
$stmt->execute([$dateFrom, $dateTo]);
$dateStats['revenue'] = $stmt->fetchColumn() ?: 0;

// Orders by status
$stmt = $db->query("SELECT status, COUNT(*) as count FROM Orders GROUP BY status");
$ordersByStatus = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Revenue by month (last 6 months) - This is complex to view-ify without a specific monthly view matching the date logic exactly, 
// but v_daily_revenue can be aggregated. Let's keep existing logic or aggregate v_daily_revenue.
// Given strictness, let's use the raw query here as it uses DATE_FORMAT specific to the chart needs, or aggregate v_daily_revenue.
// Attempting aggregate from View for consistency:
$stmt = $db->query("SELECT DATE_FORMAT(report_date, '%Y-%m') as month, SUM(revenue) as revenue 
                     FROM v_daily_revenue 
                     WHERE report_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                     GROUP BY month 
                     ORDER BY month ASC");
$revenueByMonth = $stmt->fetchAll();

// Revenue by day in date range (Using View)
$stmt = $db->prepare("SELECT report_date as date, revenue 
                      FROM v_daily_revenue 
                      WHERE report_date BETWEEN ? AND ?
                      ORDER BY report_date ASC");
$stmt->execute([$dateFrom, $dateTo]);
$revenueByDay = $stmt->fetchAll();

// Top selling products (Using View v_top_selling_products)
$stmt = $db->query("SELECT name, total_sold, total_revenue as revenue
                    FROM v_top_selling_products
                    LIMIT 10");
$topProducts = $stmt->fetchAll();

// Top customers (Using View v_top_customers)
$stmt = $db->query("SELECT name, email, order_count, total_spent
                    FROM v_top_customers
                    LIMIT 10");
$topCustomers = $stmt->fetchAll();

$pageTitle = 'Thống kê';
include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="bi bi-graph-up me-2 text-primary"></i>Thống kê
    </h2>
    <div class="d-flex gap-2">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Về Dashboard
        </a>
    </div>
</div>

<!-- Date Range Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Từ ngày</label>
                <input type="date" name="date_from" class="form-control"
                    value="<?php echo htmlspecialchars($dateFrom); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Đến ngày</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($dateTo); ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel me-1"></i>Lọc
                </button>
                <a href="statistics.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i>Xóa bộ lọc
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Main Statistics Cards -->
<?php
$show_extra_stats = true;
include __DIR__ . '/includes/dashboard-stats.php';
?>

<!-- Date Range Statistics -->
<div class="row mb-4 g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-calendar-range me-2 text-primary"></i>Thống kê theo khoảng thời gian
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-2">Đơn hàng</h6>
                            <h3 class="mb-0 text-primary fw-bold"><?php echo number_format($dateStats['orders']); ?>
                            </h3>
                            <small class="text-muted">Từ <?php echo date('d/m/Y', strtotime($dateFrom)); ?> đến
                                <?php echo date('d/m/Y', strtotime($dateTo)); ?></small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-2">Doanh thu</h6>
                            <h3 class="mb-0 text-success fw-bold"><?php echo formatPrice($dateStats['revenue']); ?></h3>
                            <small class="text-muted">Đã hoàn thành</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Đơn hàng theo trạng thái
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <?php
                    $statusLabels = [
                        'pending' => '⏳ Chờ xử lý',
                        'confirmed' => '✓ Đã xác nhận',
                        'shipping' => '🚚 Đang giao',
                        'completed' => '✅ Hoàn thành',
                        'cancelled' => '❌ Đã hủy'
                    ];
                    $statusColors = [
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'shipping' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger'
                    ];
                    foreach ($statusLabels as $status => $label):
                        $count = $ordersByStatus[$status] ?? 0;
                        $percentage = $stats['total_orders'] > 0 ? round(($count / $stats['total_orders']) * 100, 1) : 0;
                        ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            <div>
                                <span
                                    class="badge bg-<?php echo $statusColors[$status]; ?> me-2"><?php echo $label; ?></span>
                                <strong><?php echo number_format($count); ?></strong> đơn
                            </div>
                            <div class="text-end">
                                <div class="progress" style="width: 100px; height: 8px;">
                                    <div class="progress-bar bg-<?php echo $statusColors[$status]; ?>" role="progressbar"
                                        style="width: <?php echo $percentage; ?>%"
                                        aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <small class="text-muted"><?php echo $percentage; ?>%</small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue by Month Table (Optional - can be hidden if charts are preferred) -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-table me-2 text-primary"></i>Chi tiết doanh thu theo tháng
                </h5>
                <button class="btn btn-sm btn-outline-secondary" onclick="toggleTable('revenueTable')">
                    <i class="bi bi-chevron-down" id="revenueTableIcon"></i>
                </button>
            </div>
            <div class="card-body" id="revenueTable" style="display: none;">
                <?php if (empty($revenueByMonth)): ?>
                    <p class="text-muted text-center py-4">Chưa có dữ liệu</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Tháng</th>
                                    <th>Doanh thu</th>
                                    <th>Biểu đồ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $maxRevenue = max(array_column($revenueByMonth, 'revenue'));
                                foreach ($revenueByMonth as $monthData):
                                    $percentage = $maxRevenue > 0 ? round(($monthData['revenue'] / $maxRevenue) * 100) : 0;
                                    $monthName = date('m/Y', strtotime($monthData['month'] . '-01'));
                                    ?>
                                    <tr>
                                        <td><strong><?php echo $monthName; ?></strong></td>
                                        <td><strong
                                                class="text-success"><?php echo formatPrice($monthData['revenue']); ?></strong>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: <?php echo $percentage; ?>%"
                                                    aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0"
                                                    aria-valuemax="100">
                                                    <?php echo $percentage; ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Top Products and Customers -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-trophy me-2 text-warning"></i>Sản phẩm bán chạy nhất
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($topProducts)): ?>
                    <p class="text-muted text-center py-4">Chưa có dữ liệu</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Đã bán</th>
                                    <th class="text-end">Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topProducts as $index => $product): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-<?php echo $index < 3 ? 'warning' : 'secondary'; ?>">
                                                <?php echo $index + 1; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td class="text-end">
                                            <strong><?php echo number_format($product['total_sold']); ?></strong>
                                        </td>
                                        <td class="text-end text-success">
                                            <strong><?php echo formatPrice($product['revenue']); ?></strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-people me-2 text-primary"></i>Khách hàng VIP
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($topCustomers)): ?>
                    <p class="text-muted text-center py-4">Chưa có dữ liệu</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Khách hàng</th>
                                    <th class="text-end">Số đơn</th>
                                    <th class="text-end">Tổng chi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topCustomers as $index => $customer): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-<?php echo $index < 3 ? 'primary' : 'secondary'; ?>">
                                                <?php echo $index + 1; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($customer['name']); ?></strong><br>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($customer['email']); ?></small>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <strong><?php echo number_format($customer['order_count']); ?></strong>
                                        </td>
                                        <td class="text-end text-success">
                                            <strong><?php echo formatPrice($customer['total_spent']); ?></strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Revenue by Month Chart -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>Doanh thu theo tháng (6 tháng gần nhất)
                </h5>
            </div>
            <div class="card-body">
                <canvas id="revenueByMonthChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Orders by Status Chart -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Đơn hàng theo trạng thái
                </h5>
            </div>
            <div class="card-body">
                <canvas id="ordersByStatusChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Revenue by Day Chart -->
<?php if (!empty($revenueByDay)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-graph-up me-2 text-primary"></i>Doanh thu theo ngày
                        (<?php echo date('d/m/Y', strtotime($dateFrom)); ?> -
                        <?php echo date('d/m/Y', strtotime($dateTo)); ?>)
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueByDayChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Top Products Chart -->
<?php if (!empty($topProducts)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-trophy me-2 text-warning"></i>Top 10 sản phẩm bán chạy
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="topProductsChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Revenue by Month Chart
    <?php
    $monthLabels = [];
    $monthRevenues = [];
    foreach ($revenueByMonth as $monthData) {
        $monthLabels[] = date('m/Y', strtotime($monthData['month'] . '-01'));
        $monthRevenues[] = floatval($monthData['revenue']);
    }
    ?>
    const revenueByMonthCtx = document.getElementById('revenueByMonthChart');
    if (revenueByMonthCtx) {
        new Chart(revenueByMonthCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($monthLabels); ?>,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: <?php echo json_encode($monthRevenues); ?>,
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgb(102, 126, 234)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
                            }
                        }
                    }
                }
            }
        });
    }

    // Orders by Status Chart
    <?php
    $statusLabels = [
        'pending' => 'Chờ xử lý',
        'confirmed' => 'Đã xác nhận',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy'
    ];
    $statusColors = [
        'pending' => 'rgb(255, 193, 7)',
        'confirmed' => 'rgb(23, 162, 184)',
        'shipping' => 'rgb(0, 123, 255)',
        'completed' => 'rgb(40, 167, 69)',
        'cancelled' => 'rgb(220, 53, 69)'
    ];
    $statusData = [];
    $statusLabelsArray = [];
    $statusColorsArray = [];
    foreach ($statusLabels as $status => $label) {
        $count = $ordersByStatus[$status] ?? 0;
        if ($count > 0) {
            $statusLabelsArray[] = $label;
            $statusData[] = $count;
            $statusColorsArray[] = $statusColors[$status];
        }
    }
    ?>
    const ordersByStatusCtx = document.getElementById('ordersByStatusChart');
    if (ordersByStatusCtx) {
        new Chart(ordersByStatusCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($statusLabelsArray); ?>,
                datasets: [{
                    data: <?php echo json_encode($statusData); ?>,
                    backgroundColor: <?php echo json_encode($statusColorsArray); ?>,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' đơn (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Revenue by Day Chart
    <?php if (!empty($revenueByDay)): ?>
        <?php
        $dayLabels = [];
        $dayRevenues = [];
        foreach ($revenueByDay as $dayData) {
            $dayLabels[] = date('d/m', strtotime($dayData['date']));
            $dayRevenues[] = floatval($dayData['revenue']);
        }
        ?>
        const revenueByDayCtx = document.getElementById('revenueByDayChart');
        if (revenueByDayCtx) {
            new Chart(revenueByDayCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($dayLabels); ?>,
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: <?php echo json_encode($dayRevenues); ?>,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgb(40, 167, 69)',
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' đ';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
                                }
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>

    // Top Products Chart
    <?php if (!empty($topProducts)): ?>
        <?php
        $productNames = [];
        $productSales = [];
        $productRevenues = [];
        foreach ($topProducts as $product) {
            $productNames[] = mb_substr($product['name'], 0, 20) . (mb_strlen($product['name']) > 20 ? '...' : '');
            $productSales[] = intval($product['total_sold']);
            $productRevenues[] = floatval($product['revenue']);
        }
        ?>
        const topProductsCtx = document.getElementById('topProductsChart');
        if (topProductsCtx) {
            new Chart(topProductsCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($productNames); ?>,
                    datasets: [{
                        label: 'Số lượng đã bán',
                        data: <?php echo json_encode($productSales); ?>,
                        backgroundColor: 'rgba(255, 193, 7, 0.7)',
                        borderColor: 'rgb(255, 193, 7)',
                        borderWidth: 2,
                        borderRadius: 8,
                        yAxisID: 'y'
                    }, {
                        label: 'Doanh thu (VNĐ)',
                        data: <?php echo json_encode($productRevenues); ?>,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgb(40, 167, 69)',
                        borderWidth: 2,
                        borderRadius: 8,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    if (context.datasetIndex === 0) {
                                        return 'Đã bán: ' + context.parsed.y + ' sản phẩm';
                                    } else {
                                        return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' đ';
                                    }
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Số lượng'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Doanh thu (VNĐ)'
                            },
                            ticks: {
                                callback: function (value) {
                                    return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
                                }
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>

    // Toggle table function
    function toggleTable(tableId) {
        const table = document.getElementById(tableId);
        const icon = document.getElementById(tableId + 'Icon');
        if (table.style.display === 'none') {
            table.style.display = 'block';
            icon.classList.remove('bi-chevron-down');
            icon.classList.add('bi-chevron-up');
        } else {
            table.style.display = 'none';
            icon.classList.remove('bi-chevron-up');
            icon.classList.add('bi-chevron-down');
        }
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>