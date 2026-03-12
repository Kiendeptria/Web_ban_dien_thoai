<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/Mailer.php';

requireLogin();

$db = getDBConnection();
$userId = $_SESSION['user_id'];

// Get user info
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Get cart items
$stmt = $db->prepare("SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.sale_price, p.stock 
                      FROM cart c 
                      JOIN product p ON c.product_id = p.id 
                      WHERE c.user_id = ?");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    setFlashMessage('warning', 'Giỏ hàng của bạn đang trống.');
    redirect('cart.php');
}

// Calculate totals
$subtotal = 0;
$errors = [];

foreach ($cartItems as $item) {
    if ($item['stock'] < $item['quantity']) {
        $errors[] = "Sản phẩm '{$item['name']}' chỉ còn {$item['stock']} sản phẩm";
    }
    $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
    $subtotal += $price * $item['quantity'];
}

$shippingFee = $subtotal > 500000 ? 0 : 30000;
$discountAmount = 0;
$voucher = null;

// Process voucher
if (isset($_POST['voucher_code'])) {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    } else {
        $voucherCode = sanitizeInput($_POST['voucher_code']);
        $stmt = $db->prepare("SELECT * FROM vouchers WHERE code = ? AND active = 1 
                              AND (start_date IS NULL OR start_date <= CURDATE())
                              AND (end_date IS NULL OR end_date >= CURDATE())");
        $stmt->execute([$voucherCode]);
        $voucher = $stmt->fetch();

        if ($voucher) {
            if ($subtotal >= $voucher['min_order_value']) {
                $_SESSION['applied_voucher'] = $voucherCode; // Store in session
                setFlashMessage('success', 'Đã áp dụng mã giảm giá: ' . $voucher['code']);
            } else {
                $errors[] = 'Đơn hàng chưa đạt giá trị tối thiểu để áp dụng mã giảm giá';
                unset($_SESSION['applied_voucher']);
            }
        } else {
            $errors[] = 'Mã giảm giá không hợp lệ hoặc đã hết hạn';
            unset($_SESSION['applied_voucher']);
        }
        // Redirect to avoid form resubmission issues and refresh page with voucher applied
        redirect('checkout.php');
    }
}

// Retrieve voucher from session
if (isset($_SESSION['applied_voucher'])) {
    $voucherCode = $_SESSION['applied_voucher'];
    $stmt = $db->prepare("SELECT * FROM vouchers WHERE code = ? AND active = 1 
                          AND (start_date IS NULL OR start_date <= CURDATE())
                          AND (end_date IS NULL OR end_date >= CURDATE())");
    $stmt->execute([$voucherCode]);
    $voucher = $stmt->fetch();

    if ($voucher && $subtotal >= $voucher['min_order_value']) {
        if ($voucher['discount_type'] === 'percent') {
            $discountAmount = ($subtotal * $voucher['discount_value']) / 100;
        } else {
            $discountAmount = min($voucher['discount_value'], $subtotal);
        }
    } else {
        // Voucher no longer valid (e.g. cart updated and value dropped)
        unset($_SESSION['applied_voucher']);
        $voucher = null;
    }
}

$total = $subtotal + $shippingFee - $discountAmount;

// Process order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $fullname = sanitizeInput($_POST['fullname'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $paymentMethod = sanitizeInput($_POST['payment_method'] ?? 'cod');
    $csrf_token = $_POST['csrf_token'] ?? '';
    // Get expected total from form to validate price integrity
    $expectedTotal = isset($_POST['expected_total']) ? floatval($_POST['expected_total']) : $total;

    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }

    // Integrity Check: Compare expected total (what user saw) with actual total (from DB)
    // We allow a very small float epsilon difference just in case, though int is preferred for currency
    if (abs($expectedTotal - $total) > 0.01) {
        $errors[] = 'Giá sản phẩm hoặc khuyến mãi đã thay đổi. Vui lòng kiểm tra lại đơn hàng trước khi thanh toán.';
    }

    if (empty($fullname) || empty($phone) || empty($address)) {
        $errors[] = 'Vui lòng điền đầy đủ thông tin giao hàng';
    }

    if (!empty($phone) && !validatePhone($phone)) {
        $errors[] = 'Số điện thoại không hợp lệ (10-11 số, bắt đầu bằng 0)';
    }

    if (empty($errors)) {
        try {
            $db->beginTransaction();

            // Check stock again
            foreach ($cartItems as $item) {
                $stmt = $db->prepare("SELECT stock FROM product WHERE id = ? FOR UPDATE");
                $stmt->execute([$item['product_id']]);
                $product = $stmt->fetch();

                if ($product['stock'] < $item['quantity']) {
                    throw new Exception("Sản phẩm '{$item['name']}' không đủ số lượng");
                }
            }

            // Create order
            $stmt = $db->prepare("INSERT INTO orders (user_id, fullname, phone, address, discount_amount, total_amount, payment_method) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $fullname, $phone, $address, $discountAmount, $total, $paymentMethod]);
            $orderId = $db->lastInsertId();

            // Create order details and update stock
            foreach ($cartItems as $item) {
                $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];

                $stmt = $db->prepare("INSERT INTO order_detail (order_id, product_id, quantity, unit_price) 
                                      VALUES (?, ?, ?, ?)");
                $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $price]);

                // Update stock
                $stmt = $db->prepare("UPDATE product SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }

            // Clear cart
            $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$userId]);

            $db->commit();

            // Send order confirmation email
            try {
                $mailer = new Mailer();
                $paymentLabels = [
                    'cod' => 'Thanh toán khi nhận hàng (COD)',
                    'banking' => 'Chuyển khoản ngân hàng',
                    'momo' => 'Ví MoMo'
                ];

                // Prepare order items for email
                $emailItems = [];
                foreach ($cartItems as $item) {
                    $itemPrice = $item['sale_price'] ? $item['sale_price'] : $item['price'];
                    $emailItems[] = [
                        'name' => $item['name'],
                        'quantity' => $item['quantity'],
                        'price' => formatPrice($itemPrice * $item['quantity'])
                    ];
                }

                $orderDetails = [
                    'order_date' => date('d/m/Y H:i'),
                    'items' => $emailItems,
                    'subtotal' => formatPrice($subtotal),
                    'discount' => formatPrice($discountAmount),
                    'total' => formatPrice($total),
                    'shipping_address' => $fullname . '<br>' . $phone . '<br>' . $address,
                    'payment_method' => $paymentLabels[$paymentMethod] ?? $paymentMethod
                ];

                $mailer->sendOrderConfirmation($orderId, $user['email'], $user['name'], $orderDetails);
            } catch (Exception $e) {
                // Log error but don't fail the order
                error_log('Failed to send order confirmation email: ' . $e->getMessage());
            }

            setFlashMessage('success', 'Đặt hàng thành công! Mã đơn hàng: #' . $orderId);
            unset($_SESSION['applied_voucher']); // Clear voucher
            redirect('order-detail.php?id=' . $orderId);
        } catch (Exception $e) {
            $db->rollBack();
            $errors[] = $e->getMessage();
        }
    }
}

$pageTitle = 'Thanh toán';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h2>Thông tin giao hàng</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="expected_total" value="<?php echo $total; ?>">

            <div class="mb-3">
                <label class="form-label">Họ và tên người nhận *</label>
                <input type="text" class="form-control" name="fullname" required
                    value="<?php echo htmlspecialchars($user['name']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Số điện thoại *</label>
                <input type="tel" class="form-control" name="phone" required
                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Địa chỉ giao hàng *</label>
                <textarea class="form-control" name="address" rows="3"
                    required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Phương thức thanh toán *</label>
                <select class="form-select" name="payment_method" required>
                    <option value="cod" selected>Thanh toán khi nhận hàng (COD)</option>
                    <option value="banking">Chuyển khoản ngân hàng</option>
                    <option value="momo">Ví MoMo</option>
                </select>
            </div>

            <h3 class="mt-4">Đơn hàng</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <?php
                            $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
                            $itemTotal = $price * $item['quantity'];
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo formatPrice($price); ?></td>
                                <td><?php echo formatPrice($itemTotal); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100 mt-3">
                Đặt hàng
            </button>
        </form>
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
                    <span><?php echo $shippingFee > 0 ? formatPrice($shippingFee) : 'Miễn phí'; ?></span>
                </div>
                <?php if ($discountAmount > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Giảm giá:</span>
                        <span>-<?php echo formatPrice($discountAmount); ?></span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Tổng cộng:</strong>
                    <strong class="text-danger fs-5"><?php echo formatPrice($total); ?></strong>
                </div>
            </div>
        </div>

        <!-- Voucher -->
        <div class="card mt-3">
            <div class="card-header">
                <h5>Mã giảm giá</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="voucher_code" placeholder="Nhập mã"
                            value="<?php echo htmlspecialchars($_POST['voucher_code'] ?? ''); ?>">
                        <button type="submit" class="btn btn-outline-primary">Áp dụng</button>
                    </div>
                </form>
                <?php if ($voucher): ?>
                    <div class="alert alert-success mt-2">
                        <small>Đã áp dụng mã: <?php echo htmlspecialchars($voucher['code']); ?></small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>