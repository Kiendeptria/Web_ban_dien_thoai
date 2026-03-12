<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$csrf_token = $_POST['csrf_token'] ?? '';
if (!verifyCSRFToken($csrf_token)) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

$productId = intval($_POST['product_id'] ?? 0);
$rating = intval($_POST['rating'] ?? 0);
$comment = sanitizeInput($_POST['comment'] ?? '');

if (!$productId || $rating < 1 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin']);
    exit;
}

$db = getDBConnection();
$userId = $_SESSION['user_id'];

// Check if user has purchased this product
$stmt = $db->prepare("SELECT COUNT(*) FROM order_detail od 
                      JOIN orders o ON od.order_id = o.id 
                      WHERE o.user_id = ? AND od.product_id = ? AND o.status = 'completed'");
$stmt->execute([$userId, $productId]);
if ($stmt->fetchColumn() == 0) {
    echo json_encode(['success' => false, 'message' => 'Bạn cần mua sản phẩm này để đánh giá']);
    exit;
}

// Check if already reviewed
$stmt = $db->prepare("SELECT COUNT(*) FROM review WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
if ($stmt->fetchColumn() > 0) {
    echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá sản phẩm này']);
    exit;
}

// Insert review
try {
    $stmt = $db->prepare("INSERT INTO review (user_id, product_id, rating, comment, status) 
                          VALUES (?, ?, ?, ?, 'visible')");
    $stmt->execute([$userId, $productId, $rating, $comment]);

    echo json_encode(['success' => true, 'message' => 'Đánh giá đã được gửi']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra']);
}
?>