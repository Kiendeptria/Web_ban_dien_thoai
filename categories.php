<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDBConnection();

// Get categories
$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count 
                          FROM category c 
                          LEFT JOIN product p ON c.id = p.category_id AND p.stock > 0
                          GROUP BY c.id 
                          ORDER BY c.name")->fetchAll();

$pageTitle = 'Danh mục sản phẩm';
include __DIR__ . '/includes/header.php';
?>

<h2>Danh mục sản phẩm</h2>

<?php if (empty($categories)): ?>
    <div class="alert alert-info">
        <p class="mb-0">Chưa có danh mục nào.</p>
    </div>
<?php else: ?>
    <?php
    // Icon mapping for categories
    $categoryIcons = [
        'điện thoại' => 'bi-phone',
        'ốp lưng' => 'bi-phone-flip',
        'phụ kiện' => 'bi-usb-plug',
        'tai nghe' => 'bi-headphones',
        'máy tính bảng' => 'bi-tablet',
        'đồng hồ' => 'bi-smartwatch',
        'sạc' => 'bi-battery-charging',
        'cáp' => 'bi-usb-symbol',
    ];
    ?>
    <div class="row g-4">
        <?php foreach ($categories as $category): ?>
            <?php
            $categoryName = mb_strtolower($category['name']);
            $icon = 'bi-grid'; // default icon
            foreach ($categoryIcons as $key => $iconClass) {
                if (strpos($categoryName, $key) !== false) {
                    $icon = $iconClass;
                    break;
                }
            }
            ?>
            <div class="col-md-3 col-sm-6">
                <a href="products.php?category=<?php echo $category['id']; ?>" class="category-card">
                    <i class="bi <?php echo $icon; ?>"></i>
                    <h5><?php echo htmlspecialchars($category['name']); ?></h5>
                    <p class="text-muted mb-0"><?php echo $category['product_count']; ?> sản phẩm</p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>