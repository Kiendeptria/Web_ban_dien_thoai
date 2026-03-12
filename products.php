<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDBConnection();

// Get filters
$categoryId = $_GET['category'] ?? '';
$search = sanitizeInput($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, intval($_GET['page'] ?? 1));

// Build query
$where = ["stock > 0"];
$params = [];

if ($categoryId) {
    $where[] = "category_id = ?";
    $params[] = $categoryId;
}

if ($search) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = implode(' AND ', $where);

// Sort
$orderBy = "ORDER BY created_at DESC";
switch ($sort) {
    case 'price_asc':
        $orderBy = "ORDER BY COALESCE(sale_price, price) ASC";
        break;
    case 'price_desc':
        $orderBy = "ORDER BY COALESCE(sale_price, price) DESC";
        break;
    case 'name':
        $orderBy = "ORDER BY name ASC";
        break;
    case 'popular':
        $orderBy = "ORDER BY views DESC";
        break;
}

// Get total count
$countStmt = $db->prepare("SELECT COUNT(*) FROM product WHERE $whereClause");
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();

// Pagination
$itemsPerPage = ITEMS_PER_PAGE;
$totalPages = ceil($totalItems / $itemsPerPage);
$offset = ($page - 1) * $itemsPerPage;

// Get products
$stmt = $db->prepare("SELECT * FROM product WHERE $whereClause $orderBy LIMIT ? OFFSET ?");
$params[] = $itemsPerPage;
$params[] = $offset;
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categories = $db->query("SELECT * FROM category ORDER BY name")->fetchAll();

$pageTitle = 'Sản phẩm';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Bộ lọc</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="category" class="form-select">
                            <option value="">Tất cả</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sắp xếp</label>
                        <select name="sort" class="form-select">
                            <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                            <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Phổ biến</option>
                            <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Giá tăng dần
                            </option>
                            <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Giá giảm dần
                            </option>
                            <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Tên A-Z</option>
                        </select>
                    </div>

                    <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary w-100">Áp dụng</button>
                    <a href="products.php" class="btn btn-secondary w-100 mt-2">Xóa bộ lọc</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Products -->
    <div class="col-md-9">
        <!-- Search Bar -->
        <div class="mb-4">
            <form method="GET" action="" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Tìm kiếm sản phẩm..."
                    value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </form>
        </div>

        <!-- Results Info -->
        <div class="mb-3">
            <p class="text-muted">
                Tìm thấy <strong><?php echo $totalItems; ?></strong> sản phẩm
                <?php if ($totalPages > 1): ?>
                    - Trang <?php echo $page; ?>/<?php echo $totalPages; ?>
                <?php endif; ?>
            </p>
        </div>

        <?php if (empty($products)): ?>
            <div class="alert alert-info">
                <p class="mb-0">Không tìm thấy sản phẩm nào.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card">
                            <?php if ($product['sale_price']): ?>
                                <?php
                                $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                                ?>
                                <span class="product-sale-badge">-<?php echo $discount; ?>%</span>
                            <?php endif; ?>
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                <img src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : 'assets/images/no-image.jpg'; ?>"
                                    class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy"
                                    onerror="this.src='assets/images/no-image.jpg'">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>"
                                        class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h5>
                                <div class="product-price">
                                    <?php if ($product['sale_price']): ?>
                                        <?php echo formatPrice($product['sale_price']); ?>
                                        <span class="product-price-old"><?php echo formatPrice($product['price']); ?></span>
                                    <?php else: ?>
                                        <?php echo formatPrice($product['price']); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-2">
                                    <?php
                                    $ratingStmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM review WHERE product_id = ? AND status = 'visible'");
                                    $ratingStmt->execute([$product['id']]);
                                    $rating = $ratingStmt->fetch();
                                    $avgRating = $rating['avg_rating'] ? round($rating['avg_rating']) : 0;
                                    ?>
                                    <div class="rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi bi-star<?php echo $i <= $avgRating ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                        <small class="text-muted">(<?php echo $rating['count']; ?>)</small>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <?php if ($product['stock'] > 0): ?>
                                        <button class="btn btn-primary w-100" onclick="addToCart(<?php echo $product['id']; ?>)">
                                            <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-secondary w-100" disabled>Hết hàng</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link"
                                    href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">Trước</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link"
                                    href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link"
                                    href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Sau</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>