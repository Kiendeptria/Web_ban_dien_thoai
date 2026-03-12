<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$db = getDBConnection();
$userId = $_SESSION['user_id'];

// Lấy danh sách wishlist
$stmt = $db->prepare("
    SELECT w.id as wishlist_id, w.created_at as added_at, 
           p.id, p.name, p.price, p.sale_price, p.image, p.stock, p.description,
           c.name as category_name
    FROM wishlist w
    JOIN product p ON w.product_id = p.id
    LEFT JOIN category c ON p.category_id = c.id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
");
$stmt->execute([$userId]);
$wishlistItems = $stmt->fetchAll();

$pageTitle = 'Danh sách yêu thích';
include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-heart-fill text-danger me-2"></i>Danh sách yêu thích</h2>
    <span class="badge bg-primary fs-6"><?php echo count($wishlistItems); ?> sản phẩm</span>
</div>

<?php if (empty($wishlistItems)): ?>
    <div class="text-center py-5">
        <i class="bi bi-heart" style="font-size: 5rem; color: #ddd;"></i>
        <h4 class="mt-3 text-muted">Danh sách yêu thích trống</h4>
        <p class="text-muted">Hãy thêm sản phẩm yêu thích để xem sau nhé!</p>
        <a href="products.php" class="btn btn-primary mt-3">
            <i class="bi bi-grid me-2"></i>Xem sản phẩm
        </a>
    </div>
<?php else: ?>
    <div class="row g-4" id="wishlist-grid">
        <?php foreach ($wishlistItems as $item): ?>
        <?php
        $price = $item['sale_price'] ?: $item['price'];
        $discount = $item['sale_price'] ? round((($item['price'] - $item['sale_price']) / $item['price']) * 100) : 0;
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 wishlist-item" data-product-id="<?php echo $item['id']; ?>">
            <div class="card product-card h-100">
                <?php if ($discount > 0): ?>
                    <span class="product-sale-badge">-<?php echo $discount; ?>%</span>
                <?php endif; ?>
                
                <!-- Nút xóa khỏi wishlist -->
                <button class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 wishlist-remove-btn" 
                        onclick="removeFromWishlist(<?php echo $item['id']; ?>)"
                        title="Xóa khỏi yêu thích"
                        style="z-index: 10; border-radius: 50%; width: 36px; height: 36px;">
                    <i class="bi bi-x-lg"></i>
                </button>
                
                <a href="product-detail.php?id=<?php echo $item['id']; ?>">
                    <?php if ($item['image']): ?>
                        <img src="<?php echo UPLOAD_URL . $item['image']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='assets/images/no-image.jpg'">
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center" 
                             style="height: 200px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                            <i class="bi bi-phone" style="font-size: 4rem; color: #c3cfe2;"></i>
                        </div>
                    <?php endif; ?>
                </a>
                
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary mb-2" style="width: fit-content;">
                        <?php echo htmlspecialchars($item['category_name']); ?>
                    </span>
                    
                    <h6 class="card-title flex-grow-1">
                        <a href="product-detail.php?id=<?php echo $item['id']; ?>" 
                           class="text-decoration-none text-dark">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </a>
                    </h6>
                    
                    <div class="product-price mb-2">
                        <?php if ($item['sale_price']): ?>
                            <span class="text-danger fw-bold"><?php echo formatPrice($item['sale_price']); ?></span>
                            <span class="text-muted text-decoration-line-through ms-2" style="font-size: 0.85rem;">
                                <?php echo formatPrice($item['price']); ?>
                            </span>
                        <?php else: ?>
                            <span class="text-danger fw-bold"><?php echo formatPrice($item['price']); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-auto">
                        <?php if ($item['stock'] > 0): ?>
                            <button class="btn btn-primary w-100" onclick="addToCart(<?php echo $item['id']; ?>)">
                                <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="bi bi-x-circle me-1"></i>Hết hàng
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <small class="text-muted mt-2">
                        <i class="bi bi-clock me-1"></i>
                        Đã thêm: <?php echo date('d/m/Y', strtotime($item['added_at'])); ?>
                    </small>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-4">
        <button class="btn btn-outline-danger" onclick="clearWishlist()">
            <i class="bi bi-trash me-2"></i>Xóa tất cả
        </button>
    </div>
<?php endif; ?>

<script>
function removeFromWishlist(productId) {
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('product_id', productId);
    formData.append('csrf_token', getCSRFToken());
    
    fetch('api/wishlist.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Xóa item khỏi grid với animation
            const item = document.querySelector(`.wishlist-item[data-product-id="${productId}"]`);
            if (item) {
                item.style.transition = 'all 0.3s ease';
                item.style.opacity = '0';
                item.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    item.remove();
                    // Cập nhật badge số lượng
                    updateWishlistBadge(data.count);
                    // Nếu không còn sản phẩm, reload trang
                    if (data.count === 0) {
                        location.reload();
                    }
                }, 300);
            }
            showNotification(data.message, 'success');
        } else {
            showNotification(data.message || 'Có lỗi xảy ra', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Có lỗi xảy ra', 'error');
    });
}

function clearWishlist() {
    if (!confirm('Bạn có chắc muốn xóa tất cả sản phẩm khỏi danh sách yêu thích?')) {
        return;
    }
    
    const items = document.querySelectorAll('.wishlist-item');
    items.forEach(item => {
        const productId = item.dataset.productId;
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('product_id', productId);
        formData.append('csrf_token', getCSRFToken());
        
        fetch('api/wishlist.php', {
            method: 'POST',
            body: formData
        });
    });
    
    // Reload sau khi xóa
    setTimeout(() => {
        location.reload();
    }, 500);
}

function updateWishlistBadge(count) {
    const badges = document.querySelectorAll('.wishlist-count');
    badges.forEach(badge => {
        if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }
    });
    
    // Cập nhật badge trong header nếu có
    const headerBadge = document.querySelector('.badge.bg-primary.fs-6');
    if (headerBadge) {
        headerBadge.textContent = count + ' sản phẩm';
    }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
