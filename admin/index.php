<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();

// Include statistics functions
require_once __DIR__ . '/includes/get-stats.php';

// Get statistics
$stats = getDashboardStats($db);

// Get recent orders
$recentOrders = getRecentOrders($db, 10);

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';

// Include dashboard statistics cards
include __DIR__ . '/includes/dashboard-stats.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom"
                style="border-bottom: 2px solid #f0f0f0 !important;">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Đơn hàng gần đây
                </h5>
                <a href="orders.php" class="btn btn-sm btn-primary">
                    <i class="bi bi-arrow-right me-1"></i>Xem tất cả
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted">Chưa có đơn hàng nào</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="fw-bold">Mã đơn</th>
                                    <th class="fw-bold">Khách hàng</th>
                                    <th class="fw-bold">Tổng tiền</th>
                                    <th class="fw-bold">Trạng thái</th>
                                    <th class="fw-bold text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr class="table-row-hover">
                                        <td>
                                            <strong class="text-primary">#
                                                <?php echo $order['id']; ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <i class="bi bi-person-circle me-2 text-muted"></i>
                                            <?php echo htmlspecialchars($order['user_name'] ?? 'N/A'); ?>
                                        </td>
                                        <td>
                                            <strong>
                                                <?php echo formatPrice($order['total_amount']); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClasses = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'shipping' => 'primary',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'pending' => '⏳ Chờ xử lý',
                                                'confirmed' => '✓ Đã xác nhận',
                                                'shipping' => '🚚 Đang giao',
                                                'completed' => '✅ Hoàn thành',
                                                'cancelled' => '❌ Đã hủy'
                                            ];
                                            ?>
                                            <span
                                                class="badge rounded-pill px-3 py-2 bg-<?php echo $statusClasses[$order['status']] ?? 'secondary'; ?>">
                                                <?php echo $statusLabels[$order['status']] ?? $order['status']; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="order-detail.php?id=<?php echo $order['id']; ?>"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i>Xem
                                            </a>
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

    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-gradient-primary text-white"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-graph-up me-2"></i>Thống kê nhanh
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>
                        <strong>Đơn hàng chờ xử lý:</strong>
                        <span class="badge bg-warning text-dark ms-2 fs-6">
                            <?php echo $stats['pending_orders']; ?>
                        </span>
                    </div>
                </div>
                <hr>
                <h6 class="text-muted mb-3 fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Truy
                    cập nhanh</h6>
                <div class="d-grid gap-2">
                    <a href="products.php" class="btn btn-outline-primary">
                        <i class="bi bi-box-seam me-2"></i>Quản lý sản phẩm
                    </a>
                    <a href="orders.php" class="btn btn-outline-primary">
                        <i class="bi bi-cart-check me-2"></i>Quản lý đơn hàng
                    </a>
                    <a href="categories.php" class="btn btn-outline-primary">
                        <i class="bi bi-folder me-2"></i>Quản lý danh mục
                    </a>
                    <a href="customers.php" class="btn btn-outline-primary">
                        <i class="bi bi-people me-2"></i>Quản lý khách hàng
                    </a>
                    <a href="vouchers.php" class="btn btn-outline-primary">
                        <i class="bi bi-ticket-perforated me-2"></i>Quản lý voucher
                    </a>
                    <a href="reviews.php" class="btn btn-outline-primary">
                        <i class="bi bi-star me-2"></i>Quản lý đánh giá
                    </a>
                    <a href="statistics.php" class="btn btn-outline-primary">
                        <i class="bi bi-graph-up me-2"></i>Xem thống kê
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>