<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$productId = intval($_GET['id'] ?? 0);

if (!$productId) {
    redirect('/products.php');
}

$db = getDBConnection();

// Get product
$stmt = $db->prepare("SELECT p.*, c.name as category_name FROM product p 
                      LEFT JOIN category c ON p.category_id = c.id 
                      WHERE p.id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// Update views
$db->prepare("UPDATE product SET views = views + 1 WHERE id = ?")->execute([$productId]);

// Get reviews
$stmt = $db->prepare("SELECT r.*, u.name as user_name FROM review r 
                      JOIN users u ON r.user_id = u.id 
                      WHERE r.product_id = ? AND r.status = 'visible' 
                      ORDER BY r.created_at DESC LIMIT 10");
$stmt->execute([$productId]);
$reviews = $stmt->fetchAll();

// Get average rating
$stmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM review 
                      WHERE product_id = ? AND status = 'visible'");
$stmt->execute([$productId]);
$ratingInfo = $stmt->fetch();

// Get related products
$stmt = $db->prepare("SELECT * FROM product 
                      WHERE category_id = ? AND id != ? AND stock > 0 
                      LIMIT 4");
$stmt->execute([$product['category_id'], $productId]);
$relatedProducts = $stmt->fetchAll();

$pageTitle = $product['name'];
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <!-- Product Image -->
        <div class="product-main-image zoom-enabled" onclick="openLightbox()" id="mainImageContainer">
            <?php if ($product['image']): ?>
                <img src="<?php echo UPLOAD_URL . $product['image']; ?>" id="mainProductImage" class="img-fluid rounded"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                    onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjVmN2ZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iNjQiIGZpbGw9IiNjM2NmZTIiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7wn5G1PC90ZXh0Pjwvc3ZnPg==';">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center rounded"
                    style="height: 400px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                    <i class="bi bi-phone" style="font-size: 8rem; color: #c3cfe2;"></i>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>

        <div class="mb-3">
            <span class="badge bg-secondary"><?php echo htmlspecialchars($product['category_name']); ?></span>
        </div>

        <div class="mb-3">
            <div class="rating mb-2">
                <?php
                $avgRating = $ratingInfo['avg_rating'] ? round($ratingInfo['avg_rating']) : 0;
                for ($i = 1; $i <= 5; $i++):
                    ?>
                    <i class="bi bi-star<?php echo $i <= $avgRating ? '-fill' : ''; ?>"></i>
                <?php endfor; ?>
                <span class="ms-2">(<?php echo $ratingInfo['count']; ?> đánh giá)</span>
            </div>
        </div>

        <div class="product-price mb-3">
            <?php if ($product['sale_price']): ?>
                <h2 class="text-danger"><?php echo formatPrice($product['sale_price']); ?></h2>
                <h5 class="text-muted text-decoration-line-through"><?php echo formatPrice($product['price']); ?></h5>
                <?php
                $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                ?>
                <span class="badge bg-danger">Giảm <?php echo $discount; ?>%</span>
            <?php else: ?>
                <h2 class="text-danger"><?php echo formatPrice($product['price']); ?></h2>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <p><strong>Tình trạng:</strong>
                <?php if ($product['stock'] > 0): ?>
                    <span class="text-success">Còn hàng (<?php echo $product['stock']; ?> sản phẩm)</span>
                <?php else: ?>
                    <span class="text-danger">Hết hàng</span>
                <?php endif; ?>
            </p>
        </div>

        <?php if ($product['description']): ?>
            <div class="mb-3">
                <h5>Mô tả sản phẩm</h5>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label"><strong>Số lượng:</strong></label>
            <div class="input-group mb-3" style="width: 150px;">
                <button class="btn btn-outline-secondary px-3" type="button" onclick="changeQuantity(-1)">-</button>
                <input type="number" class="form-control text-center shadow-none" id="quantity" value="1" min="1"
                    max="<?php echo $product['stock']; ?>" readonly>
                <button class="btn btn-outline-secondary px-3" type="button" onclick="changeQuantity(1)">+</button>
            </div>
        </div>

        <div class="d-grid gap-2">
            <?php if ($product['stock'] > 0): ?>
                <?php if (isLoggedIn()): ?>
                    <button class="btn btn-primary btn-lg"
                        onclick="addToCart(<?php echo $product['id']; ?>, parseInt(document.getElementById('quantity').value))">
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Đăng nhập để mua hàng
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg" disabled>Hết hàng</button>
            <?php endif; ?>

            <?php if (isLoggedIn()): ?>
                <button class="btn btn-outline-danger btn-lg" id="wishlistBtn"
                    onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                    <i class="bi bi-heart" id="wishlistIcon"></i>
                    <span id="wishlistText">Thêm vào yêu thích</span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Reviews Section -->
<div class="mt-5">
    <h3>Đánh giá sản phẩm</h3>

    <?php if (isLoggedIn()): ?>
        <?php
        // Check if user has purchased this product
        $purchasedStmt = $db->prepare("SELECT COUNT(*) FROM order_detail od 
                                       JOIN orders o ON od.order_id = o.id 
                                       WHERE o.user_id = ? AND od.product_id = ? AND o.status = 'completed'");
        $purchasedStmt->execute([$_SESSION['user_id'], $productId]);
        $hasPurchased = $purchasedStmt->fetchColumn() > 0;

        // Check if user already reviewed
        $reviewedStmt = $db->prepare("SELECT COUNT(*) FROM review WHERE user_id = ? AND product_id = ?");
        $reviewedStmt->execute([$_SESSION['user_id'], $productId]);
        $hasReviewed = $reviewedStmt->fetchColumn() > 0;
        ?>

        <?php if ($hasPurchased && !$hasReviewed): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Viết đánh giá</h5>
                    <form id="reviewForm" method="POST" action="api/review.php">
                        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label class="form-label">Đánh giá:</label>
                            <div class="star-rating">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" name="rating" id="star<?php echo $i; ?>" value="<?php echo $i; ?>" required>
                                    <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> sao">
                                        <i class="bi bi-star-fill"></i>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bình luận:</label>
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <span class="submit-text">Gửi đánh giá</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>
            </div>

            <style>
                .star-rating {
                    display: flex;
                    flex-direction: row-reverse;
                    justify-content: flex-end;
                    gap: 5px;
                }

                .star-rating input[type="radio"] {
                    display: none;
                }

                .star-rating label {
                    cursor: pointer;
                    font-size: 2rem;
                    color: #ddd;
                    transition: color 0.2s;
                }

                .star-rating label:hover,
                .star-rating label:hover~label {
                    color: #ffc107;
                }

                .star-rating input[type="radio"]:checked~label {
                    color: #ffc107;
                }
            </style>

            <script>
                document.getElementById('reviewForm').addEventListener('submit', function (e) {
                    e.preventDefault();

                    const button = this.querySelector('button[type="submit"]');
                    const submitText = button.querySelector('.submit-text');
                    const spinner = button.querySelector('.spinner-border');

                    // Disable button và hiển thị loading
                    button.disabled = true;
                    submitText.classList.add('d-none');
                    spinner.classList.remove('d-none');

                    const formData = new FormData(this);

                    fetch('api/review.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert(data.message);
                                location.reload();
                            } else {
                                alert(data.message || 'Có lỗi xảy ra');
                                button.disabled = false;
                                submitText.classList.remove('d-none');
                                spinner.classList.add('d-none');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Có lỗi xảy ra khi gửi đánh giá');
                            button.disabled = false;
                            submitText.classList.remove('d-none');
                            spinner.classList.add('d-none');
                        });
                });
            </script>
        <?php elseif ($hasReviewed): ?>
            <div class="alert alert-info">Bạn đã đánh giá sản phẩm này.</div>
        <?php else: ?>
            <div class="alert alert-warning">Bạn cần mua sản phẩm này để có thể đánh giá.</div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-info">Vui lòng <a href="login.php">đăng nhập</a> để đánh giá sản phẩm.</div>
    <?php endif; ?>

    <!-- Reviews List -->
    <?php if (empty($reviews)): ?>
        <p class="text-muted">Chưa có đánh giá nào.</p>
    <?php else: ?>
        <?php foreach ($reviews as $review): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <strong><?php echo htmlspecialchars($review['user_name']); ?></strong>
                        <div class="rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>"
                                    style="color: <?php echo $i <= $review['rating'] ? '#ffc107' : '#ddd'; ?>;"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                    <small class="text-muted"><?php echo formatDate($review['created_at']); ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
    <div class="mt-5">
        <h3>Sản phẩm liên quan</h3>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $related): ?>
                <div class="col-md-3">
                    <div class="card product-card">
                        <a href="product-detail.php?id=<?php echo $related['id']; ?>">
                            <img src="<?php echo $related['image'] ? UPLOAD_URL . $related['image'] : 'assets/images/no-image.jpg'; ?>"
                                class="card-img-top" alt="<?php echo htmlspecialchars($related['name']); ?>"
                                onerror="this.src='assets/images/no-image.jpg'">
                        </a>
                        <div class="card-body">
                            <h6 class="card-title">
                                <a href="product-detail.php?id=<?php echo $related['id']; ?>"
                                    class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($related['name']); ?>
                                </a>
                            </h6>
                            <div class="product-price">
                                <?php if ($related['sale_price']): ?>
                                    <?php echo formatPrice($related['sale_price']); ?>
                                <?php else: ?>
                                    <?php echo formatPrice($related['price']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<script>
    function changeQuantity(change) {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        const max = parseInt(input.max);
        const newValue = Math.max(1, Math.min(max, current + change));
        input.value = newValue;
    }

    // Simple Lightbox for single image
    function openLightbox() {
        const mainImage = document.getElementById('mainProductImage');
        if (!mainImage) return;

        let lightbox = document.getElementById('imageLightbox');
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.id = 'imageLightbox';
            lightbox.className = 'image-lightbox';
            lightbox.innerHTML = `
            <button class="close-btn" onclick="closeLightbox()">&times;</button>
            <img src="" alt="Product Image" id="lightboxImage">
        `;
            lightbox.onclick = function (e) {
                if (e.target === this) closeLightbox();
            };
            document.body.appendChild(lightbox);
        }

        document.getElementById('lightboxImage').src = mainImage.src;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const lightbox = document.getElementById('imageLightbox');
        if (lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    // Close lightbox with ESC key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });

    // Wishlist functions - Explicitly attach to window for global scope
    window.toggleWishlist = function (productId) {
        console.log('=== Toggle Wishlist START ===');
        console.log('Product ID:', productId);
        const btn = document.getElementById('wishlistBtn');
        const icon = document.getElementById('wishlistIcon');
        const text = document.getElementById('wishlistText');

        btn.disabled = true;

        const formData = new FormData();
        formData.append('action', 'toggle');
        formData.append('product_id', productId);
        formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

        console.log('Sending request to API...');

        fetch('api/wishlist.php', {
            method: 'POST',
            body: formData
        })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('API response:', data);
                if (data.success) {
                    console.log('Success! in_wishlist =', data.in_wishlist);
                    updateWishlistUI(data.in_wishlist);
                    // Show success in console instead of blocking alert
                    console.log('✓', data.message);
                } else {
                    console.error('API returned success=false:', data.message);
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                alert('Có lỗi xảy ra');
            })
            .finally(() => {
                btn.disabled = false;
                console.log('=== Toggle Wishlist END ===');
            });
    }

    function updateWishlistUI(inWishlist) {
        console.log('Updating UI, inWishlist:', inWishlist);
        const btn = document.getElementById('wishlistBtn');
        const icon = document.getElementById('wishlistIcon');
        const text = document.getElementById('wishlistText');

        if (!btn || !icon || !text) {
            console.error('Missing wishlist elements');
            return;
        }

        // Force immediate update
        if (inWishlist) {
            // Remove old classes first
            btn.className = '';
            icon.className = '';
            // Add new classes
            btn.className = 'btn btn-danger btn-lg';
            icon.className = 'bi bi-heart-fill';
            text.textContent = 'Đã thêm vào yêu thích';
            console.log('UI updated to: ADDED (red button, filled heart)');
        } else {
            // Remove old classes first
            btn.className = '';
            icon.className = '';
            // Add new classes
            btn.className = 'btn btn-outline-danger btn-lg';
            icon.className = 'bi bi-heart';
            text.textContent = 'Thêm vào yêu thích';
            console.log('UI updated to: NOT ADDED (outline button, empty heart)');
        }
    }

    // Check if product is in wishlist on page load
    function checkWishlistStatus(productId) {
        fetch('api/wishlist.php?action=check&product_id=' + productId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateWishlistUI(data.in_wishlist);
                }
            })
            .catch(error => console.error('Error checking wishlist:', error));
    }

    // Check status when page loads (only for logged-in users)
    <?php if (isLoggedIn()): ?>
        document.addEventListener('DOMContentLoaded', function () {
            console.log('Page loaded, checking wishlist status...');
            checkWishlistStatus(<?php echo $productId; ?>);
        });
    <?php endif; ?>

</script>

<?php include __DIR__ . '/includes/footer.php'; ?>