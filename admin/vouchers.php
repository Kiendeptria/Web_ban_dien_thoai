<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();
$errors = [];
$success = false;

// Add voucher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $code = strtoupper(sanitizeInput($_POST['code'] ?? ''));
    $discountType = sanitizeInput($_POST['discount_type'] ?? 'fixed');
    $discountValue = floatval($_POST['discount_value'] ?? 0);
    $minOrderValue = floatval($_POST['min_order_value'] ?? 0);
    $startDate = $_POST['start_date'] ?? null;
    $endDate = $_POST['end_date'] ?? null;
    $usageLimit = intval($_POST['usage_limit'] ?? 100);
    $active = isset($_POST['active']) ? 1 : 0;
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }

    if (empty($code)) {
        $errors[] = 'Vui lòng nhập mã voucher';
    }

    if ($discountValue <= 0) {
        $errors[] = 'Giá trị giảm giá phải lớn hơn 0';
    }

    if ($startDate && $endDate && $startDate > $endDate) {
        $errors[] = 'Ngày kết thúc phải sau ngày bắt đầu';
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("INSERT INTO vouchers (code, discount_type, discount_value, min_order_value, start_date, end_date, usage_limit, active) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$code, $discountType, $discountValue, $minOrderValue, $startDate ?: null, $endDate ?: null, $usageLimit, $active]);
            $success = true;
            setFlashMessage('success', 'Đã thêm voucher');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = 'Mã voucher đã tồn tại';
            } else {
                $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
            }
        }
    }
}

// Delete voucher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && $id) {
        $stmt = $db->prepare("DELETE FROM vouchers WHERE id = ?");
        $stmt->execute([$id]);
        setFlashMessage('success', 'Đã xóa voucher');
    }
    redirect('vouchers.php');
}

// Get vouchers
$vouchers = $db->query("SELECT * FROM vouchers ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Quản lý voucher';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Thêm voucher mới</h5>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">Đã thêm voucher thành công!</div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="mb-3">
                        <label class="form-label">Mã voucher *</label>
                        <input type="text" class="form-control" name="code" required style="text-transform: uppercase;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Loại giảm giá *</label>
                        <select class="form-select" name="discount_type" required>
                            <option value="fixed">Giảm số tiền cố định</option>
                            <option value="percent">Giảm theo phần trăm</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá trị giảm giá *</label>
                        <input type="number" class="form-control" name="discount_value" required min="0" step="0.01">
                        <small class="text-muted">Nhập số tiền hoặc phần trăm (1-100)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Đơn hàng tối thiểu</label>
                        <input type="number" class="form-control" name="min_order_value" min="0" step="0.01" value="0">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ngày bắt đầu</label>
                            <input type="date" class="form-control" name="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ngày kết thúc</label>
                            <input type="date" class="form-control" name="end_date">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giới hạn sử dụng</label>
                        <input type="number" class="form-control" name="usage_limit" min="1" value="100">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="active" id="active" checked>
                        <label class="form-check-label" for="active">Kích hoạt</label>
                    </div>

                    <button type="submit" name="add" class="btn btn-primary w-100">Thêm voucher</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <h2>Danh sách voucher</h2>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Loại</th>
                        <th>Giá trị</th>
                        <th>Đơn tối thiểu</th>
                        <th>Thời hạn</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vouchers)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Chưa có voucher nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vouchers as $voucher): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($voucher['code']); ?></strong></td>
                                <td><?php echo $voucher['discount_type'] == 'percent' ? 'Phần trăm' : 'Số tiền'; ?></td>
                                <td>
                                    <?php if ($voucher['discount_type'] == 'percent'): ?>
                                        <?php echo $voucher['discount_value']; ?>%
                                    <?php else: ?>
                                        <?php echo formatPrice($voucher['discount_value']); ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo formatPrice($voucher['min_order_value']); ?></td>
                                <td>
                                    <?php if ($voucher['start_date'] && $voucher['end_date']): ?>
                                        <?php echo date('d/m/Y', strtotime($voucher['start_date'])); ?> -
                                        <?php echo date('d/m/Y', strtotime($voucher['end_date'])); ?>
                                    <?php else: ?>
                                        Không giới hạn
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $voucher['active'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $voucher['active'] ? 'Kích hoạt' : 'Tắt'; ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                        <input type="hidden" name="id" value="<?php echo $voucher['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <button type="submit" name="delete" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>