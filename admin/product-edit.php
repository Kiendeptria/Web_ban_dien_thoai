<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$productId = intval($_GET['id'] ?? 0);
if (!$productId) {
    redirect('products.php');
}

$db = getDBConnection();

// Get product
$stmt = $db->prepare("SELECT * FROM product WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $salePrice = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null;
    $categoryId = intval($_POST['category_id'] ?? 0) ?: null;
    $stock = intval($_POST['stock'] ?? 0);
    $description = sanitizeInput($_POST['description'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }

    if (empty($name)) {
        $errors[] = 'Vui lòng nhập tên sản phẩm';
    }

    if ($price <= 0) {
        $errors[] = 'Giá sản phẩm phải lớn hơn 0';
    }

    if ($salePrice && $salePrice >= $price) {
        $errors[] = 'Giá khuyến mãi phải nhỏ hơn giá gốc';
    }

    // Upload new image if provided
    $imagePath = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadFolder = getCategoryUploadFolder($categoryId);
        $newImagePath = uploadImage($_FILES['image'], $uploadFolder);
        if ($newImagePath) {
            if ($imagePath) {
                deleteImage($imagePath);
            }
            $imagePath = $newImagePath;
        } else {
            $errors[] = 'Lỗi upload hình ảnh';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("UPDATE product SET name = ?, price = ?, sale_price = ?, category_id = ?, 
                                  stock = ?, description = ?, image = ? WHERE id = ?");
            $stmt->execute([$name, $price, $salePrice, $categoryId, $stock, $description, $imagePath, $productId]);

            setFlashMessage('success', 'Đã cập nhật sản phẩm');
            redirect('products.php');
        } catch (PDOException $e) {
            $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}

// Get categories
$categories = $db->query("SELECT * FROM category ORDER BY name")->fetchAll();

$pageTitle = 'Sửa sản phẩm';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h2>Sửa sản phẩm</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

            <div class="mb-3">
                <label class="form-label">Tên sản phẩm *</label>
                <input type="text" class="form-control" name="name" required
                    value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá gốc *</label>
                    <input type="number" class="form-control" name="price" required min="0" step="0.01"
                        value="<?php echo htmlspecialchars($_POST['price'] ?? $product['price']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá khuyến mãi</label>
                    <input type="number" class="form-control" name="sale_price" min="0" step="0.01"
                        value="<?php echo htmlspecialchars($_POST['sale_price'] ?? $product['sale_price'] ?? ''); ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Danh mục</label>
                    <select class="form-select" name="category_id">
                        <option value="">Chọn danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tồn kho *</label>
                    <input type="number" class="form-control" name="stock" required min="0"
                        value="<?php echo htmlspecialchars($_POST['stock'] ?? $product['stock']); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Hình ảnh hiện tại</label>
                <?php if ($product['image']): ?>
                    <img src="<?php echo UPLOAD_URL . $product['image']; ?>" class="d-block mb-2"
                        style="max-width: 200px; max-height: 200px;" onerror="this.src='/assets/images/no-image.jpg'">
                <?php endif; ?>
                <input type="file" class="form-control" name="image" accept="image/*"
                    onchange="previewImage(this, 'preview')">
                <img id="preview" src="" class="mt-2" style="max-width: 200px; max-height: 200px; display: none;">
                <small class="text-muted">Để trống nếu không muốn thay đổi</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea class="form-control" name="description"
                    rows="5"><?php echo htmlspecialchars($_POST['description'] ?? $product['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="products.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>