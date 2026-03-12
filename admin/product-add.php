<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();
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

    // Upload image
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadFolder = getCategoryUploadFolder($categoryId);
        $imagePath = uploadImage($_FILES['image'], $uploadFolder);
        if (!$imagePath) {
            $errors[] = 'Lỗi upload hình ảnh';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("INSERT INTO product (name, price, sale_price, category_id, stock, description, image) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $price, $salePrice, $categoryId, $stock, $description, $imagePath]);

            setFlashMessage('success', 'Đã thêm sản phẩm thành công');
            redirect('products.php');
        } catch (PDOException $e) {
            $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}

// Get categories
$categories = $db->query("SELECT * FROM category ORDER BY name")->fetchAll();

$pageTitle = 'Thêm sản phẩm';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h2>Thêm sản phẩm mới</h2>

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
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá gốc *</label>
                    <input type="number" class="form-control" name="price" required min="0" step="0.01"
                        value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá khuyến mãi</label>
                    <input type="number" class="form-control" name="sale_price" min="0" step="0.01"
                        value="<?php echo htmlspecialchars($_POST['sale_price'] ?? ''); ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Danh mục</label>
                    <select class="form-select" name="category_id">
                        <option value="">Chọn danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tồn kho *</label>
                    <input type="number" class="form-control" name="stock" required min="0"
                        value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Hình ảnh</label>
                <input type="file" class="form-control" name="image" accept="image/*"
                    onchange="previewImage(this, 'preview')">
                <img id="preview" src="../assets/images/no-image.jpg" class="mt-2"
                    style="max-width: 200px; max-height: 200px; display: none;">
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea class="form-control" name="description"
                    rows="5"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
            <a href="products.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>