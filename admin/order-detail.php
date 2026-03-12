<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$orderId = intval($_GET['id'] ?? 0);
if (!$orderId) {
    redirect('orders.php');
}

$db = getDBConnection();

// Get order
$stmt = $db->prepare("SELECT o.*, u.name as user_name, u.email as user_email 
                      FROM orders o 
                      LEFT JOIN users u ON o.user_id = u.id 
                      WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

// Get order details
$stmt = $db->prepare("SELECT od.*, p.name, p.image FROM order_detail od 
                      JOIN product p ON od.product_id = p.id 
                      WHERE od.order_id = ?");
$stmt->execute([$orderId]);
$orderDetails = $stmt->fetchAll();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status = sanitizeInput($_POST['status'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && in_array($status, ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'])) {
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $orderId]);
        setFlashMessage('success', 'Đã cập nhật trạng thái');
        redirect('order-detail.php?id=' . $orderId);
    }
}

$pageTitle = 'Chi tiết đơn hàng #' . $orderId;
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h2>Chi tiết đơn hàng #
            <?php echo $orderId; ?>
        </h2>

        <div class="card mb-3">
            <div class="card-header">
                <h5>Thông tin đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Khách hàng:</strong>
                            <?php echo htmlspecialchars($order['user_name'] ?? 'N/A'); ?>
                        </p>
                        <p><strong>Email:</strong>
                            <?php echo htmlspecialchars($order['user_email'] ?? 'N/A'); ?>
                        </p>
                        <p><strong>Ngày đặt:</strong>
                            <?php echo formatDate($order['order_date']); ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <form method="POST" class="mb-3">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <label class="form-label"><strong>Trạng thái:</strong></label>
                            <div class="input-group">
                                <select name="status" class="form-select">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                    <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                                    <option value="shipping" <?php echo $order['status'] == 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
                                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                                </select>
                                <button type="submit" class="btn btn-primary" name="update_status" value="1">Cập
                                    nhật</button>
                            </div>
                        </form>
                        <p><strong>Phương thức thanh toán:</strong>
                            <?php
                            $payment_methods = [
                                'cod' => 'Thanh toán khi nhận hàng',
                                'banking' => 'Chuyển khoản ngân hàng',
                                'momo' => 'Ví MoMo',
                            ];
                            echo $payment_methods[$order['payment_method']] ?? $order['payment_method'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h5>Thông tin giao hàng</h5>
            </div>
            <div class="card-body">
                <p><strong>Người nhận:</strong>
                    <?php echo htmlspecialchars($order['fullname']); ?>
                </p>
                <p><strong>Số điện thoại:</strong>
                    <?php echo htmlspecialchars($order['phone']); ?>
                </p>
                <p><strong>Địa chỉ:</strong>
                    <?php echo nl2br(htmlspecialchars($order['address'])); ?>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Sản phẩm</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderDetails as $detail): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex">
                                            <img src="<?php echo $detail['image'] ? UPLOAD_URL . $detail['image'] : '../assets/images/no-image.jpg'; ?>"
                                                style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
                                                onerror="this.src='../assets/images/no-image.jpg'">
                                            <div class="ms-3">
                                                <strong>
                                                    <?php echo htmlspecialchars($detail['name']); ?>
                                                </strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo formatPrice($detail['unit_price']); ?>
                                    </td>
                                    <td>
                                        <?php echo $detail['quantity']; ?>
                                    </td>
                                    <td><strong>
                                            <?php echo formatPrice($detail['unit_price'] * $detail['quantity']); ?>
                                        </strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Tổng thanh toán</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <span>
                        <?php echo formatPrice($order['total_amount'] + $order['discount_amount']); ?>
                    </span>
                </div>
                <?php if ($order['discount_amount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Giảm giá:</span>
                        <span>-
                            <?php echo formatPrice($order['discount_amount']); ?>
                        </span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Tổng cộng:</strong>
                    <strong class="text-danger fs-5">
                        <?php echo formatPrice($order['total_amount']); ?>
                    </strong>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <a href="orders.php" class="btn btn-secondary w-100">Quay lại</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>