<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$orderId = intval($_GET['id'] ?? 0);
if (!$orderId) {
    redirect('/orders.php');
}

$db = getDBConnection();
$userId = $_SESSION['user_id'];

// Get order
$stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    setFlashMessage('error', 'Không tìm thấy đơn hàng');
    redirect('/orders.php');
}

// Get order details
$stmt = $db->prepare("SELECT od.*, p.name, p.image FROM order_detail od 
                      JOIN product p ON od.product_id = p.id 
                      WHERE od.order_id = ?");
$stmt->execute([$orderId]);
$orderDetails = $stmt->fetchAll();

$statusClasses = [
    'pending' => 'warning',
    'confirmed' => 'info',
    'shipping' => 'primary',
    'completed' => 'success',
    'cancelled' => 'danger'
];

$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$paymentLabels = [
    'cod' => 'Thanh toán khi nhận hàng',
    'banking' => 'Chuyển khoản ngân hàng',
    'momo' => 'Ví MoMo'
];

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
                <p><strong>Ngày đặt:</strong>
                    <?php echo formatDate($order['order_date']); ?>
                </p>
                <p><strong>Trạng thái:</strong>
                    <span class="badge bg-<?php
                    echo $statusClasses[$order['status']] ?? 'secondary';
                    ?>">
                        <?php
                        echo $statusLabels[$order['status']] ?? $order['status'];
                        ?>
                    </span>
                </p>
                <p><strong>Phương thức thanh toán:</strong>
                    <?php
                    echo $paymentLabels[$order['payment_method']] ?? $order['payment_method'];
                    ?>
                </p>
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
                                            <img src="<?php echo $detail['image'] ? UPLOAD_URL . $detail['image'] : 'assets/images/no-image.jpg'; ?>"
                                                style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
                                                onerror="this.src='assets/images/no-image.jpg'">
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

                <?php if ($order['status'] === 'pending'): ?>
                    <form method="POST" action="api/order.php" class="cancel-order-form"
                        onsubmit="event.preventDefault(); if(confirm('Bạn có chắc muốn hủy đơn hàng này?')) { submitCancelOrder(this); }">
                        <input type="hidden" name="action" value="cancel">
                        <input type="hidden" name="order_id" value="<?php echo $orderId; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <button type="submit" class="btn btn-danger w-100">Hủy đơn hàng</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function submitCancelOrder(form) {
        const formData = new FormData(form);
        fetch('api/order.php', {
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