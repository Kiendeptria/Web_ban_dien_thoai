<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$db = getDBConnection();
$userId = $_SESSION['user_id'];

// Get cart items
$stmt = $db->prepare("SELECT c.id, c.quantity, p.id as product_id, p.name, p.image, 
                      p.price, p.sale_price, p.stock 
                      FROM cart c 
                      JOIN product p ON c.product_id = p.id 
                      WHERE c.user_id = ? 
                      ORDER BY c.id DESC");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
    $subtotal += $price * $item['quantity'];
}

$pageTitle = 'Giỏ hàng';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h2>Giỏ hàng của tôi</h2>

        <?php if (empty($cartItems)): ?>
            <div class="alert alert-info">
                <p class="mb-0">Giỏ hàng của bạn đang trống.</p>
            </div>
            <a href="products.php" class="btn btn-primary">Tiếp tục mua sắm</a>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <?php
                            $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
                            $total = $price * $item['quantity'];
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        <img src="<?php echo $item['image'] ? UPLOAD_URL . $item['image'] : 'assets/images/no-image.jpg'; ?>"
                                            alt="<?php echo htmlspecialchars($item['name']); ?>"
                                            style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;"
                                            onerror="this.src='assets/images/no-image.jpg'">
                                        <div class="ms-3">
                                            <h6><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <?php if ($item['stock'] < $item['quantity']): ?>
                                                <small class="text-danger">Chỉ còn <?php echo $item['stock']; ?> sản phẩm</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo formatPrice($price); ?></td>
                                <td>
                                    <div class="input-group" style="width: 120px; flex-wrap: nowrap;">
                                        <button class="btn btn-outline-secondary btn-sm px-2" type="button"
                                            onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                        <input type="number"
                                            class="form-control form-control-sm text-center shadow-none border-start-0 border-end-0"
                                            value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>"
                                            onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)"
                                            style="-moz-appearance: textfield;">
                                        <button class="btn btn-outline-secondary btn-sm px-2" type="button"
                                            onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                    </div>
                                </td>
                                <td><strong><?php echo formatPrice($total); ?></strong></td>
                                <td>
                                    <button class="btn btn-danger btn-sm"
                                        onclick="if(confirm('Bạn có chắc muốn xóa?')) removeFromCart(<?php echo $item['id']; ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Tổng thanh toán</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <span><?php echo formatPrice($subtotal); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Phí vận chuyển:</span>
                    <span><?php echo $subtotal > 500000 ? 'Miễn phí' : formatPrice(30000); ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Tổng cộng:</strong>
                    <strong
                        class="text-danger"><?php echo formatPrice($subtotal + ($subtotal > 500000 ? 0 : 30000)); ?></strong>
                </div>

                <?php if (!empty($cartItems)): ?>
                    <a href="checkout.php" class="btn btn-primary w-100 btn-lg">Thanh toán</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Voucher Section -->
        <div class="card mt-3">
            <div class="card-header">
                <h5>Mã giảm giá</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="checkout.php" id="voucherForm">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="voucher_code" placeholder="Nhập mã giảm giá">
                        <button type="submit" class="btn btn-outline-primary">Áp dụng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateQuantity(cartId, quantity) {
        if (quantity < 1) {
            if (confirm('Bạn có muốn xóa sản phẩm này?')) {
                removeFromCart(cartId);
            }
            return;
        }
        updateCartQuantity(cartId, quantity);
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>