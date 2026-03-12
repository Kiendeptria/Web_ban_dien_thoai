<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();

// Update review status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $reviewId = intval($_POST['review_id'] ?? 0);
    $status = sanitizeInput($_POST['status'] ?? 'visible');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && $reviewId && in_array($status, ['visible', 'hidden'])) {
        $stmt = $db->prepare("UPDATE Review SET status = ? WHERE review_id = ?");
        $stmt->execute([$status, $reviewId]);
        setFlashMessage('success', 'Đã cập nhật trạng thái');
    }
    redirect('reviews.php');
}

// Delete review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $reviewId = intval($_POST['review_id'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && $reviewId) {
        $stmt = $db->prepare("DELETE FROM review WHERE review_id = ?");
        $stmt->execute([$reviewId]);
        setFlashMessage('success', 'Đã xóa đánh giá');
    }
    redirect('reviews.php');
}

// Get reviews
$page = max(1, intval($_GET['page'] ?? 1));
$status = $_GET['status'] ?? '';

$where = [];
$params = [];

if ($status) {
    $where[] = "r.status = ?";
    $params[] = $status;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$itemsPerPage = 20;
$offset = ($page - 1) * $itemsPerPage;

$countStmt = $db->prepare("SELECT COUNT(*) FROM review r $whereClause");
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

$stmt = $db->prepare("SELECT r.*, u.name as user_name, p.name as product_name 
                      FROM Review r 
                      JOIN users u ON r.user_id = u.id 
                      JOIN product p ON r.product_id = p.id 
                      $whereClause 
                      ORDER BY r.created_at DESC 
                      LIMIT ? OFFSET ?");
$params[] = $itemsPerPage;
$params[] = $offset;
$stmt->execute($params);
$reviews = $stmt->fetchAll();

$pageTitle = 'Quản lý đánh giá';
include __DIR__ . '/includes/header.php';
?>

<h2>Quản lý đánh giá</h2>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="visible" <?php echo $status == 'visible' ? 'selected' : ''; ?>>Hiển thị</option>
                    <option value="hidden" <?php echo $status == 'hidden' ? 'selected' : ''; ?>>Ẩn</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Lọc</button>
            </div>
            <div class="col-md-2">
                <a href="reviews.php" class="btn btn-secondary w-100">Xóa bộ lọc</a>
            </div>
        </form>
    </div>
</div>

<!-- Reviews Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sản phẩm</th>
                        <th>Khách hàng</th>
                        <th>Đánh giá</th>
                        <th>Bình luận</th>
                        <th>Ngày</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reviews)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Không có đánh giá nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td><?php echo $review['review_id']; ?></td>
                                <td>
                                    <a href="../product-detail.php?id=<?php echo $review['product_id']; ?>" target="_blank">
                                        <?php echo htmlspecialchars($review['product_name']); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($review['user_name']); ?></td>
                                <td>
                                    <div class="rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars(mb_substr($review['comment'], 0, 100)); ?><?php echo mb_strlen($review['comment']) > 100 ? '...' : ''; ?>
                                </td>
                                <td><?php echo formatDate($review['created_at']); ?></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="review_id" value="<?php echo $review['review_id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <select name="status" class="form-select form-select-sm d-inline-block"
                                            style="width: auto;" onchange="this.form.submit()">
                                            <option value="visible" <?php echo $review['status'] == 'visible' ? 'selected' : ''; ?>>Hiển thị</option>
                                            <option value="hidden" <?php echo $review['status'] == 'hidden' ? 'selected' : ''; ?>>
                                                Ẩn</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                        <input type="hidden" name="review_id" value="<?php echo $review['review_id']; ?>">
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

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link"
                                href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>