<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDBConnection();

// Get featured products (random)
$stmt = $db->query("SELECT * FROM product WHERE stock > 0 ORDER BY RAND() LIMIT 8");
$featuredProducts = $stmt->fetchAll();

// Get categories
$stmt = $db->query("SELECT * FROM category ORDER BY name");
$categories = $stmt->fetchAll();

// Get new products
$stmt = $db->query("SELECT * FROM product WHERE stock > 0 ORDER BY created_at DESC LIMIT 8");
$newProducts = $stmt->fetchAll();

$pageTitle = 'Trang chủ';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section text-white py-5 mb-5"
    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;">
    <div class="container text-center position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-6 text-lg-start mb-4 mb-lg-0">
                <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.3);">
                    Chào mừng đến với<br>
                    <span style="color: #ffd700;"><?php echo SITE_NAME; ?></span>
                </h1>
                <p class="lead fs-4 mb-4" style="opacity: 0.95;">
                    Điện thoại và phụ kiện chính hãng<br>
                    <strong>Giá tốt nhất thị trường</strong>
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="products.php" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-arrow-right-circle me-2"></i>Xem sản phẩm ngay
                    </a>
                    <a href="categories.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-grid me-2"></i>Danh mục
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-illustration">
                    <i class="bi bi-phone" style="font-size: 15rem; opacity: 0.2; color: white;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories -->
<?php if (!empty($categories)): ?>
    <div class="mb-5">
        <h2 class="mb-4">Danh mục sản phẩm</h2>
        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
                <div class="col-md-3 col-sm-6">
                    <a href="products.php?category=<?php echo $category['id']; ?>" class="category-card">
                        <?php
                        // Map category names to appropriate icons
                        $iconMap = [
                            'Điện thoại' => 'bi-phone-fill',
                            'Sạc dự phòng' => 'bi-battery-charging',
                            'Tai nghe' => 'bi-headphones',
                            'Ốp lưng' => 'bi-shield-fill',
                        ];
                        $icon = $iconMap[$category['name']] ?? 'bi-box-seam';
                        ?>
                        <i class="bi <?php echo $icon; ?>"></i>
                        <h5><?php echo htmlspecialchars($category['name']); ?></h5>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Featured Products -->
<?php if (!empty($featuredProducts)): ?>
    <div class="mb-5">
        <h2 class="mb-4">Sản phẩm nổi bật</h2>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card product-card">
                        <?php if ($product['sale_price']): ?>
                            <?php
                            $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                            ?>
                            <span class="product-sale-badge">-<?php echo $discount; ?>%</span>
                        <?php endif; ?>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="position-relative d-block">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo UPLOAD_URL . $product['image']; ?>" class="card-img-top"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjVmN2ZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iNDgiIGZpbGw9IiNjM2NmZTIiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7wn5G1PC90ZXh0Pjwvc3ZnPg==';">
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center"
                                    style="height: 280px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                                    <i class="bi bi-phone" style="font-size: 5rem; color: #c3cfe2;"></i>
                                </div>
                            <?php endif; ?>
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
                                // Get average rating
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
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-outline-primary">Xem tất cả sản phẩm</a>
        </div>
    </div>
<?php endif; ?>

<!-- New Products -->
<?php if (!empty($newProducts)): ?>
    <div class="mb-5">
        <h2 class="mb-4">Sản phẩm mới</h2>
        <div class="row g-4">
            <?php foreach ($newProducts as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card product-card">
                        <?php if ($product['sale_price']): ?>
                            <?php
                            $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                            ?>
                            <span class="product-sale-badge">-<?php echo $discount; ?>%</span>
                        <?php endif; ?>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="position-relative d-block">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo UPLOAD_URL . $product['image']; ?>" class="card-img-top"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy"
                                    onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjVmN2ZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iNDgiIGZpbGw9IiNjM2NmZTIiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7wn5G1PC90ZXh0Pjwvc3ZnPg==';">
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center"
                                    style="height: 280px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                                    <i class="bi bi-phone" style="font-size: 5rem; color: #c3cfe2;"></i>
                                </div>
                            <?php endif; ?>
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
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>