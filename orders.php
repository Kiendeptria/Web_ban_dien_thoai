<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$db = getDBConnection();
$userId = $_SESSION['user_id'];

// Get orders
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

$pageTitle = 'Đơn hàng của tôi';
include __DIR__ . '/includes/header.php';
?>

<h2>Đơn hàng của tôi</h2>

<?php if (empty($orders)): ?>
    <div class="alert alert-info">
        <p class="mb-0">Bạn chưa có đơn hàng nào.</p>
    </div>
    <a href="products.php" class="btn btn-primary">Tiếp tục mua sắm</a>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <?php
                    // Get order items count
                    $stmt = $db->prepare("SELECT COUNT(*) as count, SUM(quantity) as total_qty FROM order_detail WHERE order_id = ?");
                    $stmt->execute([$order['id']]);
                    $orderInfo = $stmt->fetch();
                    ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo formatDate($order['order_date']); ?></td>
                        <td><?php echo $orderInfo['count']; ?> sản phẩm (<?php echo $orderInfo['total_qty']; ?> món)</td>
                        <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                        <td>
                            <span class="badge bg-<?php
                            echo getOrderStatusClass($order['status']);
                            ?>">
                                <?php
                                echo getOrderStatusLabel($order['status']);
                                ?>
                            </span>
                        </td>
                        <td>
                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                Xem chi tiết
                            </a>
                            <?php if ($order['status'] === 'pending'): ?>
                                <form method="POST" action="api/order.php" class="d-inline cancel-order-form"
                                    onsubmit="event.preventDefault(); if(confirm('Bạn có chắc muốn hủy đơn hàng này?')) { submitCancelOrder(this); }">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hủy đơn</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<script>
    function submitCancelOrder(form) {
        const formData = new FormData(form);
        fetch('/api/order.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        location.reload();
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra');
            });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>