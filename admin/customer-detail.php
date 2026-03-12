<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();

$customerId = intval($_GET['id'] ?? 0);

if (!$customerId) {
    setFlashMessage('error', 'Không tìm thấy khách hàng');
    redirect('customers.php');
}

// Get customer info
$stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND role = 'customer'");
$stmt->execute([$customerId]);
$customer = $stmt->fetch();

if (!$customer) {
    setFlashMessage('error', 'Không tìm thấy khách hàng');
    redirect('customers.php');
}

// Get customer orders
$stmt = $db->prepare("SELECT o.*, 
                      (SELECT COUNT(*) FROM order_detail WHERE order_id = o.id) as item_count
                      FROM orders o 
                      WHERE o.user_id = ? 
                      ORDER BY o.order_date DESC 
                      LIMIT 20");
$stmt->execute([$customerId]);
$orders = $stmt->fetchAll();

// Get statistics
$stmt = $db->prepare("SELECT 
                      COUNT(*) as total_orders,
                      SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END) as total_spent,
                      SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
                      SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders
                      FROM orders WHERE user_id = ?");
$stmt->execute([$customerId]);
$stats = $stmt->fetch();

$pageTitle = 'Chi tiết khách hàng - ' . htmlspecialchars($customer['name']);
include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person me-2"></i>Chi tiết khách hàng</h2>
    <a href="customers.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

<div class="row">
    <!-- Customer Info Card -->
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Thông tin khách hàng</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="avatar-placeholder bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-secondary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h4 class="mt-2 mb-0"><?php echo htmlspecialchars($customer['name']); ?></h4>
                    <span class="badge bg-success">Khách hàng</span>
                </div>

                <hr>

                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2 text-primary"></i>
                        <strong>Email:</strong><br>
                        <span class="ms-4"><?php echo htmlspecialchars($customer['email']); ?></span>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2 text-primary"></i>
                        <strong>Số điện thoại:</strong><br>
                        <span class="ms-4"><?php echo htmlspecialchars($customer['phone'] ?? 'Chưa cập nhật'); ?></span>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2 text-primary"></i>
                        <strong>Địa chỉ:</strong><br>
                        <span
                            class="ms-4"><?php echo htmlspecialchars($customer['address'] ?? 'Chưa cập nhật'); ?></span>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-calendar me-2 text-primary"></i>
                        <strong>Ngày đăng ký:</strong><br>
                        <span class="ms-4"><?php echo formatDate($customer['created_at']); ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="col-md-8 mb-4">
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-cart-check fs-1"></i>
                        <h3 class="mb-0"><?php echo $stats['total_orders'] ?? 0; ?></h3>
                        <small>Tổng đơn hàng</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-success text-white h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle fs-1"></i>
                        <h3 class="mb-0"><?php echo $stats['completed_orders'] ?? 0; ?></h3>
                        <small>Hoàn thành</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-x-circle fs-1"></i>
                        <h3 class="mb-0"><?php echo $stats['cancelled_orders'] ?? 0; ?></h3>
                        <small>Đã hủy</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card bg-warning text-dark h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar fs-1"></i>
                        <h4 class="mb-0"><?php echo formatPrice($stats['total_spent'] ?? 0); ?></h4>
                        <small>Tổng chi tiêu</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Lịch sử đơn hàng</h5>
            </div>
            <div class="card-body">
                <?php if (empty($orders)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">Khách hàng chưa có đơn hàng nào</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã đơn</th>
                                    <th>Ngày đặt</th>
                                    <th>Số SP</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><strong>#<?php echo $order['id']; ?></strong></td>
                                        <td><?php echo formatDate($order['order_date']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo $order['item_count']; ?></span></td>
                                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                                        <td>
                                            <?php
                                            $statusClass = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'shipping' => 'primary',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusText = [
                                                'pending' => 'Chờ xác nhận',
                                                'confirmed' => 'Đã xác nhận',
                                                'shipping' => 'Đang giao',
                                                'completed' => 'Hoàn thành',
                                                'cancelled' => 'Đã hủy'
                                            ];
                                            $status = $order['status'];
                                            ?>
                                            <span class="badge bg-<?php echo $statusClass[$status] ?? 'secondary'; ?>">
                                                <?php echo $statusText[$status] ?? $status; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="order-detail.php?id=<?php echo $order['id']; ?>"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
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
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>