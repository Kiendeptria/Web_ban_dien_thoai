<?php
/**
 * API Wishlist - Quản lý danh sách yêu thích
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Kiểm tra đăng nhập
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập', 'require_login' => true]);
    exit;
}

$db = getDBConnection();
$userId = $_SESSION['user_id'];
$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'add':
        // Thêm vào wishlist
        $productId = intval($_POST['product_id'] ?? 0);
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (!verifyCSRFToken($csrf_token)) {
            echo json_encode(['success' => false, 'message' => 'Token không hợp lệ']);
            exit;
        }
        
        if (!$productId) {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ']);
            exit;
        }
        
        try {
            // Kiểm tra sản phẩm có tồn tại
            $stmt = $db->prepare("SELECT id FROM product WHERE id = ?");
            $stmt->execute([$productId]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
                exit;
            }
            
            // Thêm vào wishlist (IGNORE nếu đã có)
            $stmt = $db->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $stmt->execute([$userId, $productId]);
            
            // Đếm số sản phẩm trong wishlist
            $countStmt = $db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
            $countStmt->execute([$userId]);
            $count = $countStmt->fetchColumn();
            
            echo json_encode([
                'success' => true, 
                'message' => 'Đã thêm vào danh sách yêu thích',
                'count' => $count,
                'in_wishlist' => true
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
        break;
        
    case 'remove':
        // Xóa khỏi wishlist
        $productId = intval($_POST['product_id'] ?? 0);
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (!verifyCSRFToken($csrf_token)) {
            echo json_encode(['success' => false, 'message' => 'Token không hợp lệ']);
            exit;
        }
        
        try {
            $stmt = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            
            // Đếm số sản phẩm còn lại
            $countStmt = $db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
            $countStmt->execute([$userId]);
            $count = $countStmt->fetchColumn();
            
            echo json_encode([
                'success' => true, 
                'message' => 'Đã xóa khỏi danh sách yêu thích',
                'count' => $count,
                'in_wishlist' => false
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
        break;
        
    case 'toggle':
        // Toggle wishlist (thêm nếu chưa có, xóa nếu đã có)
        $productId = intval($_POST['product_id'] ?? 0);
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (!verifyCSRFToken($csrf_token)) {
            echo json_encode(['success' => false, 'message' => 'Token không hợp lệ']);
            exit;
        }
        
        try {
            // Kiểm tra đã có trong wishlist chưa
            $stmt = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            $exists = $stmt->fetch();
            
            if ($exists) {
                // Xóa
                $stmt = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$userId, $productId]);
                $message = 'Đã xóa khỏi danh sách yêu thích';
                $inWishlist = false;
            } else {
                // Thêm
                $stmt = $db->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
                $stmt->execute([$userId, $productId]);
                $message = 'Đã thêm vào danh sách yêu thích';
                $inWishlist = true;
            }
            
            // Đếm số sản phẩm
            $countStmt = $db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
            $countStmt->execute([$userId]);
            $count = $countStmt->fetchColumn();
            
            echo json_encode([
                'success' => true, 
                'message' => $message,
                'count' => $count,
                'in_wishlist' => $inWishlist
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
        break;
        
    case 'check':
        // Kiểm tra sản phẩm có trong wishlist không
        $productId = intval($_GET['product_id'] ?? 0);
        
        $stmt = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $exists = $stmt->fetch() ? true : false;
        
        echo json_encode(['success' => true, 'in_wishlist' => $exists]);
        break;
        
    case 'count':
        // Đếm số sản phẩm trong wishlist
        $stmt = $db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
        $stmt->execute([$userId]);
        $count = $stmt->fetchColumn();
        
        echo json_encode(['success' => true, 'count' => $count]);
        break;
        
    case 'list':
    default:
        // Lấy danh sách wishlist
        $stmt = $db->prepare("
            SELECT w.id as wishlist_id, w.created_at as added_at, 
                   p.id, p.name, p.price, p.sale_price, p.image, p.stock,
                   c.name as category_name
            FROM wishlist w
            JOIN product p ON w.product_id = p.id
            LEFT JOIN category c ON p.category_id = c.id
            WHERE w.user_id = ?
            ORDER BY w.created_at DESC
        ");
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll();
        
        // Format data
        $wishlistItems = [];
        foreach ($items as $item) {
            $price = $item['sale_price'] ?: $item['price'];
            $wishlistItems[] = [
                'wishlist_id' => $item['wishlist_id'],
                'product_id' => $item['id'],
                'name' => $item['name'],
                'price' => floatval($price),
                'price_formatted' => formatPrice($price),
                'original_price' => floatval($item['price']),
                'original_price_formatted' => formatPrice($item['price']),
                'has_sale' => $item['sale_price'] ? true : false,
                'image' => $item['image'] ? UPLOAD_URL . $item['image'] : null,
                'stock' => intval($item['stock']),
                'in_stock' => $item['stock'] > 0,
                'category' => $item['category_name'],
                'added_at' => $item['added_at'],
                'url' => 'product-detail.php?id=' . $item['id']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'count' => count($wishlistItems),
            'items' => $wishlistItems
        ]);
        break;
}
