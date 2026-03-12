<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$categoryId = intval($_GET['id'] ?? 0);
if (!$categoryId) {
    redirect('categories.php');
}

$db = getDBConnection();

// Get category
$stmt = $db->prepare("SELECT * FROM category WHERE id = ?");
$stmt->execute([$categoryId]);
$category = $stmt->fetch();

if (!$category) {
    redirect('categories.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }

    if (empty($name)) {
        $errors[] = 'Vui lòng nhập tên danh mục';
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("UPDATE category SET name = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $description, $categoryId]);

            setFlashMessage('success', 'Đã cập nhật danh mục');
            redirect('categories.php');
        } catch (PDOException $e) {
            $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Sửa danh mục';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <h2>Sửa danh mục</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

            <div class="mb-3">
                <label class="form-label">Tên danh mục *</label>
                <input type="text" class="form-control" name="name" required
                    value="<?php echo htmlspecialchars($_POST['name'] ?? $category['name']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea class="form-control" name="description"
                    rows="3"><?php echo htmlspecialchars($_POST['description'] ?? $category['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="categories.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>