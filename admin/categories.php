<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$db = getDBConnection();
$errors = [];
$success = false;

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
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
            $stmt = $db->prepare("INSERT INTO category (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);
            $success = true;
            setFlashMessage('success', 'Đã thêm danh mục');
        } catch (PDOException $e) {
            $errors[] = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}

// Delete category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (verifyCSRFToken($csrf_token) && $id) {
        // Check if category has products
        $stmt = $db->prepare("SELECT COUNT(*) FROM product WHERE category_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() == 0) {
            // Get the folder path before deleting category
            $folderPath = getCategoryUploadFolder($id);
            $fullFolderPath = UPLOAD_DIR . $folderPath;
            
            // Delete category from database
            $stmt = $db->prepare("DELETE FROM category WHERE id = ?");
            $stmt->execute([$id]);
            
            // Delete the category's image folder if it exists and is not the default 'products' folder
            if ($folderPath !== 'products' && is_dir($fullFolderPath)) {
                // Delete all files in the folder
                $files = glob($fullFolderPath . '/*');
                foreach ($files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
                // Delete the folder
                rmdir($fullFolderPath);
            }
            
            setFlashMessage('success', 'Đã xóa danh mục và thư mục ảnh');
        } else {
            setFlashMessage('error', 'Không thể xóa danh mục có sản phẩm');
        }
    }
    redirect('categories.php');
}

// Get categories
$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count 
                          FROM Category c 
                          LEFT JOIN product p ON c.id = p.category_id 
                          GROUP BY c.id 
                          ORDER BY c.name")->fetchAll();

$pageTitle = 'Quản lý danh mục';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Thêm danh mục mới</h5>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">Đã thêm danh mục thành công!</div>
                <?php endif; ?>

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
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>

                    <button type="submit" name="add" class="btn btn-primary w-100">Thêm danh mục</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <h2>Danh sách danh mục</h2>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả</th>
                        <th>Số sản phẩm</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Chưa có danh mục nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo $category['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($category['description'] ?? ''); ?></td>
                                <td><span class="badge bg-primary"><?php echo $category['product_count']; ?></span></td>
                                <td>
                                    <a href="category-edit.php?id=<?php echo $category['id']; ?>"
                                        class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                        <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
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
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>