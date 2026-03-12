<?php
/**
 * API Products - Trả về danh sách sản phẩm dạng JSON cho Infinite Scroll
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$db = getDBConnection();

// Get parameters
$page = max(1, intval($_GET['page'] ?? 1));
$categoryId = $_GET['category'] ?? '';
$search = sanitizeInput($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$itemsPerPage = intval($_GET['limit'] ?? ITEMS_PER_PAGE);

// Build query
$where = ["stock > 0"];
$params = [];

if ($categoryId) {
    $where[] = "category_id = ?";
    $params[] = $categoryId;
}

if ($search) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = implode(' AND ', $where);

// Sort
$orderBy = "ORDER BY created_at DESC";
switch ($sort) {
    case 'price_asc':
        $orderBy = "ORDER BY COALESCE(sale_price, price) ASC";
        break;
    case 'price_desc':
        $orderBy = "ORDER BY COALESCE(sale_price, price) DESC";
        break;
    case 'name':
        $orderBy = "ORDER BY name ASC";
        break;
    case 'popular':
        $orderBy = "ORDER BY views DESC";
        break;
}

// Get total count
$countStmt = $db->prepare("SELECT COUNT(*) FROM product WHERE $whereClause");
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();

// Pagination
$totalPages = ceil($totalItems / $itemsPerPage);
$offset = ($page - 1) * $itemsPerPage;

// Get products
$stmt = $db->prepare("
    SELECT p.*, c.name as category_name 
    FROM Product p 
    LEFT JOIN category c ON p.category_id = c.id 
    WHERE $whereClause 
    $orderBy 
    LIMIT ? OFFSET ?
");
$params[] = $itemsPerPage;
$params[] = $offset;
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get ratings for each product
$productData = [];
foreach ($products as $product) {
    // Get average rating
    $ratingStmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM review WHERE product_id = ? AND status = 'visible'");
    $ratingStmt->execute([$product['id']]);
    $rating = $ratingStmt->fetch();

    $price = $product['sale_price'] ?: $product['price'];
    $discount = 0;
    if ($product['sale_price']) {
        $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
    }

    $productData[] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => floatval($product['price']),
        'sale_price' => $product['sale_price'] ? floatval($product['sale_price']) : null,
        'price_formatted' => formatPrice($price),
        'original_price_formatted' => formatPrice($product['price']),
        'discount' => $discount,
        'image' => $product['image'] ? UPLOAD_URL . $product['image'] : null,
        'stock' => intval($product['stock']),
        'category' => $product['category_name'],
        'rating' => $rating['avg_rating'] ? round($rating['avg_rating'], 1) : 0,
        'rating_count' => intval($rating['count']),
        'url' => 'product-detail.php?id=' . $product['id']
    ];
}

echo json_encode([
    'success' => true,
    'page' => $page,
    'total_pages' => $totalPages,
    'total_items' => $totalItems,
    'items_per_page' => $itemsPerPage,
    'has_more' => $page < $totalPages,
    'products' => $productData
]);
