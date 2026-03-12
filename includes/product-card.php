<?php
/**
 * Reusable Product Card Component
 * Include this file and call renderProductCard($product, $db) to display a product card
 * 
 * @param array $product Product data from database
 * @param PDO $db Database connection (for rating query, optional)
 * @param array $options Optional settings ['show_rating' => true, 'show_add_to_cart' => true]
 */

function renderProductCard($product, $db = null, $options = [])
{
    // Default options
    $showRating = $options['show_rating'] ?? true;
    $showAddToCart = $options['show_add_to_cart'] ?? true;
    $showDiscount = $options['show_discount'] ?? true;
    
    // Calculate price and discount
    $price = getProductPrice($product);
    $hasDiscount = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
    $discount = $hasDiscount ? calculateDiscount($product['price'], $product['sale_price']) : 0;
    
    // Get rating if needed
    $avgRating = 0;
    $ratingCount = 0;
    if ($showRating && $db && isset($product['id'])) {
        // Use cached rating if available, otherwise query
        if (isset($product['avg_rating'])) {
            $avgRating = round($product['avg_rating']);
            $ratingCount = $product['rating_count'] ?? 0;
        } else {
            $ratingStmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM review WHERE product_id = ? AND status = 'visible'");
            $ratingStmt->execute([$product['id']]);
            $rating = $ratingStmt->fetch();
            $avgRating = $rating['avg_rating'] ? round($rating['avg_rating']) : 0;
            $ratingCount = $rating['count'];
        }
    }
    
    // Image handling
    $imageUrl = !empty($product['image']) ? UPLOAD_URL . $product['image'] : 'assets/images/no-image.jpg';
    $productUrl = 'product-detail.php?id=' . $product['id'];
    ?>
    <div class="card product-card">
        <?php if ($showDiscount && $hasDiscount && $discount > 0): ?>
            <span class="product-sale-badge">-<?php echo $discount; ?>%</span>
        <?php endif; ?>
        
        <a href="<?php echo $productUrl; ?>" class="position-relative d-block">
            <img src="<?php echo $imageUrl; ?>" 
                 class="card-img-top" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                 loading="lazy"
                 onerror="this.onerror=null; this.src='assets/images/no-image.jpg';">
        </a>
        
        <div class="card-body">
            <h5 class="card-title">
                <a href="<?php echo $productUrl; ?>" class="text-decoration-none text-dark">
                    <?php echo htmlspecialchars($product['name']); ?>
                </a>
            </h5>
            
            <div class="product-price">
                <?php if ($hasDiscount): ?>
                    <?php echo formatPrice($product['sale_price']); ?>
                    <span class="product-price-old"><?php echo formatPrice($product['price']); ?></span>
                <?php else: ?>
                    <?php echo formatPrice($product['price']); ?>
                <?php endif; ?>
            </div>
            
            <?php if ($showRating): ?>
            <div class="mt-2">
                <div class="rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="bi bi-star<?php echo $i <= $avgRating ? '-fill' : ''; ?>"></i>
                    <?php endfor; ?>
                    <small class="text-muted">(<?php echo $ratingCount; ?>)</small>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($showAddToCart): ?>
            <div class="mt-3">
                <?php if ($product['stock'] > 0): ?>
                    <button class="btn btn-primary w-100" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                    </button>
                <?php else: ?>
                    <button class="btn btn-secondary w-100" disabled>Hết hàng</button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/**
 * Render multiple product cards in a grid
 * 
 * @param array $products Array of products
 * @param PDO $db Database connection
 * @param string $colClass Bootstrap column class (default: col-lg-3 col-md-4 col-sm-6)
 * @param array $options Options passed to renderProductCard
 */
function renderProductGrid($products, $db = null, $colClass = 'col-lg-3 col-md-4 col-sm-6', $options = [])
{
    if (empty($products)) {
        echo '<div class="col-12"><div class="alert alert-info">Không có sản phẩm nào.</div></div>';
        return;
    }
    
    foreach ($products as $product) {
        echo '<div class="' . $colClass . '">';
        renderProductCard($product, $db, $options);
        echo '</div>';
    }
}
?>
