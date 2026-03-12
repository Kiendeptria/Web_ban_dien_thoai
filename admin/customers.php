<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();

// Update customer status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $userId = intval($_POST['user_id'] ?? 0);
    $active = intval($_POST['active'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && $userId) {
        // Note: You might want to add an 'active' column to Users table
        // For now, this is a placeholder
        setFlashMessage('success', 'Đã cập nhật trạng thái');
    }
    redirect('customers.php');
}

// Get customers
$page = max(1, intval($_GET['page'] ?? 1));
$search = sanitizeInput($_GET['search'] ?? '');

$where = [];
$params = [];

if ($search) {
    $where[] = "(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// The role condition is now handled separately for the count query,
// but still needed for the main query with alias 'u'.
$whereForMainQuery = $where;
$whereForMainQuery[] = "u.role = 'customer'";
$whereClauseForMainQuery = 'WHERE ' . implode(' AND ', $whereForMainQuery);

// For the count query, we don't use the 'u' alias and explicitly add the role condition
$whereForCountQuery = [];
if ($search) {
    $whereForCountQuery[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
}
$whereClauseForCountQuery = !empty($whereForCountQuery) ? ' AND ' . implode(' AND ', $whereForCountQuery) : '';


$itemsPerPage = 20;
$offset = ($page - 1) * $itemsPerPage;

$countStmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = 'customer' $whereClauseForCountQuery");
$countStmt->execute($params); // $params already contains search terms if any
$totalItems = $countStmt->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

$stmt = $db->prepare("SELECT u.*, COUNT(o.id) as order_count, SUM(CASE WHEN o.status = 'completed' THEN o.total_amount ELSE 0 END) as total_spent
                      FROM users u 
                      LEFT JOIN orders o ON u.id = o.user_id 
                      $whereClauseForMainQuery 
                      GROUP BY u.id 
                      ORDER BY u.created_at DESC 
                      LIMIT ? OFFSET ?");
$params[] = $itemsPerPage;
$params[] = $offset;
$stmt->execute($params);
$customers = $stmt->fetchAll();

$pageTitle = 'Quản lý khách hàng';
include __DIR__ . '/includes/header.php';
?>

<h2>Quản lý khách hàng</h2>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên, email, SĐT..."
                    value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>

<!-- Customers Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Số đơn hàng</th>
                        <th>Tổng chi tiêu</th>
                        <th>Ngày đăng ký</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Không có khách hàng nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?php echo $customer['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($customer['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></td>
                                <td><span class="badge bg-primary"><?php echo $customer['order_count']; ?></span></td>
                                <td><?php echo formatPrice($customer['total_spent'] ?? 0); ?></td>
                                <td><?php echo formatDate($customer['created_at']); ?></td>
                                <td>
                                    <a href="customer-detail.php?id=<?php echo $customer['id']; ?>"
                                        class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Xem
                                    </a>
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