<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

$db = getDBConnection();
$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'count') {
    $stmt = $db->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);
    $count = $stmt->fetchColumn();
    echo json_encode(['success' => true, 'count' => $count]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        echo json_encode(['success' => false, 'message' => 'Invalid security token']);
        exit;
    }

    switch ($action) {
        case 'add':
            $productId = intval($_POST['product_id'] ?? 0);
            $quantity = max(1, intval($_POST['quantity'] ?? 1));

            if (!$productId) {
                echo json_encode(['success' => false, 'message' => 'Invalid product']);
                exit;
            }

            // Check product exists and in stock
            $stmt = $db->prepare("SELECT * FROM product WHERE id = ? AND stock > 0");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();

            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại hoặc hết hàng']);
                exit;
            }

            // Check if already in cart
            $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            $existing = $stmt->fetch();

            if ($existing) {
                $newQuantity = $existing['quantity'] + $quantity;
                if ($newQuantity > $product['stock']) {
                    echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho']);
                    exit;
                }
                $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $stmt->execute([$newQuantity, $existing['id']]);
            } else {
                if ($quantity > $product['stock']) {
                    echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho']);
                    exit;
                }
                $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->execute([$userId, $productId, $quantity]);
            }

            echo json_encode(['success' => true, 'message' => 'Đã thêm vào giỏ hàng']);
            break;

        case 'update':
            $cartId = intval($_POST['cart_id'] ?? 0);
            $quantity = max(1, intval($_POST['quantity'] ?? 1));

            if (!$cartId) {
                echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
                exit;
            }

            // Check cart item belongs to user
            $stmt = $db->prepare("SELECT c.*, p.stock FROM cart c 
                                  JOIN product p ON c.product_id = p.id 
                                  WHERE c.id = ? AND c.user_id = ?");
            $stmt->execute([$cartId, $userId]);
            $cartItem = $stmt->fetch();

            if (!$cartItem) {
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm trong giỏ']);
                exit;
            }

            if ($quantity > $cartItem['stock']) {
                echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho']);
                exit;
            }

            $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$quantity, $cartId, $userId]);

            echo json_encode(['success' => true, 'message' => 'Đã cập nhật']);
            break;

        case 'remove':
            $cartId = intval($_POST['cart_id'] ?? 0);

            if (!$cartId) {
                echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
                exit;
            }

            $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $stmt->execute([$cartId, $userId]);

            echo json_encode(['success' => true, 'message' => 'Đã xóa']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>