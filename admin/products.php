<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();

// Delete product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && $id) {
        // Check if product has orders
        $stmt = $db->prepare("SELECT COUNT(*) FROM order_detail WHERE product_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() == 0) {
            // Get image path
            $stmt = $db->prepare("SELECT image FROM product WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            if ($product && $product['image']) {
                deleteImage($product['image']);
            }

            $stmt = $db->prepare("DELETE FROM product WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Đã xóa sản phẩm');
        } else {
            setFlashMessage('error', 'Không thể xóa sản phẩm đã có đơn hàng');
        }
    }
    redirect('products.php');
}

// Get products
$page = max(1, intval($_GET['page'] ?? 1));
$search = sanitizeInput($_GET['search'] ?? '');
$categoryId = intval($_GET['category'] ?? 0);

$where = [];
$params = [];

if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if ($categoryId) {
    $where[] = "p.category_id = ?";
    $params[] = $categoryId;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$itemsPerPage = 20;
$offset = ($page - 1) * $itemsPerPage;

$countStmt = $db->prepare("SELECT COUNT(*) FROM product p $whereClause");
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

$stmt = $db->prepare("SELECT p.*, c.name as category_name FROM product p 
                      LEFT JOIN category c ON p.category_id = c.id 
                      $whereClause 
                      ORDER BY p.created_at DESC 
                      LIMIT ? OFFSET ?");
$params[] = $itemsPerPage;
$params[] = $offset;
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories
$categories = $db->query("SELECT * FROM category ORDER BY name")->fetchAll();

$pageTitle = 'Quản lý sản phẩm';
include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Quản lý sản phẩm</h2>
    <a href="product-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..."
                    value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
            <div class="col-md-2">
                <a href="products.php" class="btn btn-secondary w-100">Xóa bộ lọc</a>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Không có sản phẩm nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <img src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : '../assets/images/no-image.jpg'; ?>"
                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
                                        onerror="this.src='../assets/images/no-image.jpg'">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php if ($product['sale_price']): ?>
                                        <span class="text-danger"><?php echo formatPrice($product['sale_price']); ?></span><br>
                                        <small
                                            class="text-muted text-decoration-line-through"><?php echo formatPrice($product['price']); ?></small>
                                    <?php else: ?>
                                        <?php echo formatPrice($product['price']); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                        <?php echo $product['stock']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="product-edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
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