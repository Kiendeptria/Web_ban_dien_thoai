<?php
/**
 * API Search - Tìm kiếm sản phẩm với Autocomplete
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$query = trim($_GET['q'] ?? '');
$limit = min(10, intval($_GET['limit'] ?? 5));

if (strlen($query) < 2) {
    echo json_encode(['success' => false, 'message' => 'Query too short', 'results' => []]);
    exit;
}

$db = getDBConnection();

try {
    // Try FULLTEXT search first
    $searchResults = [];

    // Check if FULLTEXT index exists
    $ftIndexExists = false;
    try {
        $checkStmt = $db->query("SHOW INDEX FROM product WHERE Key_name = 'ft_product_search'");
        $ftIndexExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $ftIndexExists = false;
    }

    if ($ftIndexExists) {
        // Use FULLTEXT search with Natural Language mode
        $stmt = $db->prepare("
            SELECT id, name, image, price, sale_price,
                   MATCH(name, description) AGAINST(? IN NATURAL LANGUAGE MODE) as relevance
            FROM product 
            WHERE stock > 0 
            AND MATCH(name, description) AGAINST(? IN NATURAL LANGUAGE MODE)
            ORDER BY relevance DESC
            LIMIT ?
        ");
        $stmt->execute([$query, $query, $limit]);
        $searchResults = $stmt->fetchAll();
    }

    // Fallback to LIKE search if FULLTEXT didn't return results
    if (empty($searchResults)) {
        $searchTerm = '%' . $query . '%';
        $stmt = $db->prepare("
            SELECT id, name, image, price, sale_price
            FROM product 
            WHERE stock > 0 
            AND (name LIKE ? OR description LIKE ?)
            ORDER BY 
                CASE 
                    WHEN name LIKE ? THEN 1
                    WHEN name LIKE ? THEN 2
                    ELSE 3
                END,
                views DESC
            LIMIT ?
        ");
        $startTerm = $query . '%';
        $stmt->execute([$searchTerm, $searchTerm, $startTerm, $searchTerm, $limit]);
        $searchResults = $stmt->fetchAll();
    }

    // Format results
    $results = [];
    foreach ($searchResults as $product) {
        $price = $product['sale_price'] ?: $product['price'];
        $results[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'image' => $product['image'] ? UPLOAD_URL . $product['image'] : null,
            'price' => formatPrice($price),
            'price_raw' => floatval($price),
            'url' => 'product-detail.php?id=' . $product['id']
        ];
    }

    echo json_encode([
        'success' => true,
        'query' => $query,
        'count' => count($results),
        'results' => $results
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Search error',
        'results' => []
    ]);
}
