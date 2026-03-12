<?php
// Security functions
function sanitizeInput($data)
{
    if ($data === null) {
        return '';
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function generateCSRFToken()
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCSRFToken($token)
{
    if ($token === null || $token === '') {
        return false;
    }
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Authentication functions
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        // Determine the correct path based on current directory
        $scriptPath = $_SERVER['SCRIPT_NAME'];
        $isInAdmin = strpos($scriptPath, '/admin/') !== false;
        $loginPath = $isInAdmin ? '../login.php' : 'login.php';
        header('Location: ' . $loginPath);
        exit;
    }
}

function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        // Determine the correct path based on current directory
        $scriptPath = $_SERVER['SCRIPT_NAME'];
        $isInAdmin = strpos($scriptPath, '/admin/') !== false;
        $indexPath = $isInAdmin ? '../index.php' : 'index.php';
        header('Location: ' . $indexPath);
        exit;
    }
}

// Password functions
function hashPassword($password)
{
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}

// Format functions
function formatPrice($price)
{
    if (!is_numeric($price)) {
        return '0 đ';
    }
    return number_format((float) $price, 0, ',', '.') . '&nbsp;đ';
}

function formatDate($date)
{
    return date('d/m/Y H:i', strtotime($date));
}

/**
 * Get effective product price (sale price if available, otherwise regular price)
 * @param array $product Product array with 'sale_price' and 'price' keys
 * @return float
 */
function getProductPrice($product)
{
    if (!is_array($product)) {
        return 0;
    }
    $salePrice = $product['sale_price'] ?? null;
    $regularPrice = $product['price'] ?? 0;

    return ($salePrice && $salePrice > 0) ? $salePrice : $regularPrice;
}

/**
 * Calculate discount percentage safely (avoids division by zero)
 * @param float $originalPrice
 * @param float $salePrice
 * @return int
 */
function calculateDiscount($originalPrice, $salePrice)
{
    if (!$originalPrice || $originalPrice <= 0 || !$salePrice || $salePrice <= 0) {
        return 0;
    }
    if ($salePrice >= $originalPrice) {
        return 0;
    }
    return (int) round((($originalPrice - $salePrice) / $originalPrice) * 100);
}

/**
 * Get upload folder path based on category ID
 * @param int $categoryId Category ID from database
 * @return string Folder path for uploads
 */
function getCategoryUploadFolder($categoryId)
{
    // Static mapping for existing categories
    $categoryFolders = [
        1 => 'products/DienThoai',       // Điện thoại
        2 => 'products/SacDuPhong',      // Sạc dự phòng
        3 => 'products/TaiNghe',         // Tai nghe
        4 => 'products/OpLung',          // Ốp lưng
    ];

    // Return static mapping if exists
    if (isset($categoryFolders[$categoryId])) {
        return $categoryFolders[$categoryId];
    }

    // For new categories, create folder based on category name
    if ($categoryId) {
        try {
            $db = getDBConnection();
            $stmt = $db->prepare("SELECT name FROM category WHERE id = ?");
            $stmt->execute([$categoryId]);
            $category = $stmt->fetch();

            if ($category && !empty($category['name'])) {
                // Convert Vietnamese name to folder-safe name
                $folderName = convertToSlug($category['name']);
                return 'products/' . $folderName;
            }
        } catch (Exception $e) {
            // Fall back to default on error
        }
    }

    return 'products';
}

/**
 * Convert Vietnamese text to URL-safe slug
 * @param string $text Vietnamese text
 * @return string URL-safe slug
 */
function convertToSlug($text)
{
    // Vietnamese character mapping
    $vietnamese = [
        'à',
        'á',
        'ạ',
        'ả',
        'ã',
        'â',
        'ầ',
        'ấ',
        'ậ',
        'ẩ',
        'ẫ',
        'ă',
        'ằ',
        'ắ',
        'ặ',
        'ẳ',
        'ẵ',
        'è',
        'é',
        'ẹ',
        'ẻ',
        'ẽ',
        'ê',
        'ề',
        'ế',
        'ệ',
        'ể',
        'ễ',
        'ì',
        'í',
        'ị',
        'ỉ',
        'ĩ',
        'ò',
        'ó',
        'ọ',
        'ỏ',
        'õ',
        'ô',
        'ồ',
        'ố',
        'ộ',
        'ổ',
        'ỗ',
        'ơ',
        'ờ',
        'ớ',
        'ợ',
        'ở',
        'ỡ',
        'ù',
        'ú',
        'ụ',
        'ủ',
        'ũ',
        'ư',
        'ừ',
        'ứ',
        'ự',
        'ử',
        'ữ',
        'ỳ',
        'ý',
        'ỵ',
        'ỷ',
        'ỹ',
        'đ',
        'À',
        'Á',
        'Ạ',
        'Ả',
        'Ã',
        'Â',
        'Ầ',
        'Ấ',
        'Ậ',
        'Ẩ',
        'Ẫ',
        'Ă',
        'Ằ',
        'Ắ',
        'Ặ',
        'Ẳ',
        'Ẵ',
        'È',
        'É',
        'Ẹ',
        'Ẻ',
        'Ẽ',
        'Ê',
        'Ề',
        'Ế',
        'Ệ',
        'Ể',
        'Ễ',
        'Ì',
        'Í',
        'Ị',
        'Ỉ',
        'Ĩ',
        'Ò',
        'Ó',
        'Ọ',
        'Ỏ',
        'Õ',
        'Ô',
        'Ồ',
        'Ố',
        'Ộ',
        'Ổ',
        'Ỗ',
        'Ơ',
        'Ờ',
        'Ớ',
        'Ợ',
        'Ở',
        'Ỡ',
        'Ù',
        'Ú',
        'Ụ',
        'Ủ',
        'Ũ',
        'Ư',
        'Ừ',
        'Ứ',
        'Ự',
        'Ử',
        'Ữ',
        'Ỳ',
        'Ý',
        'Ỵ',
        'Ỷ',
        'Ỹ',
        'Đ'
    ];

    $ascii = [
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'a',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'e',
        'i',
        'i',
        'i',
        'i',
        'i',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'o',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'u',
        'y',
        'y',
        'y',
        'y',
        'y',
        'd',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'A',
        'E',
        'E',
        'E',
        'E',
        'E',
        'E',
        'E',
        'E',
        'E',
        'E',
        'E',
        'I',
        'I',
        'I',
        'I',
        'I',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'O',
        'U',
        'U',
        'U',
        'U',
        'U',
        'U',
        'U',
        'U',
        'U',
        'U',
        'U',
        'Y',
        'Y',
        'Y',
        'Y',
        'Y',
        'D'
    ];

    $text = str_replace($vietnamese, $ascii, $text);
    $text = preg_replace('/[^a-zA-Z0-9\s]/', '', $text);
    $text = preg_replace('/\s+/', '', $text); // Remove spaces for folder name

    return ucfirst(strtolower($text));
}

// Upload image with optimization
function uploadImage($file, $folder = 'products', $maxWidth = 800, $maxHeight = 800, $quality = 80)
{
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return false;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return false;
    }

    $uploadPath = UPLOAD_DIR . $folder . '/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $filename = uniqid() . '_' . time() . '.jpg'; // Always save as jpg for optimization
    $filepath = $uploadPath . $filename;

    // Try to optimize with GD
    if (extension_loaded('gd')) {
        $sourceImage = null;
        $imageInfo = getimagesize($file['tmp_name']);

        if ($imageInfo === false) {
            // Not a valid image, just move it
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                return $folder . '/' . $filename;
            }
            return false;
        }

        $sourceWidth = $imageInfo[0];
        $sourceHeight = $imageInfo[1];
        $mimeType = $imageInfo['mime'];

        // Create image resource based on type
        switch ($mimeType) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($file['tmp_name']);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($file['tmp_name']);
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($file['tmp_name']);
                break;
            case 'image/webp':
                $sourceImage = imagecreatefromwebp($file['tmp_name']);
                break;
            default:
                // Unsupported format, just move
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    return $folder . '/' . $filename;
                }
                return false;
        }

        if (!$sourceImage) {
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                return $folder . '/' . $filename;
            }
            return false;
        }

        // Calculate new dimensions
        $newWidth = $sourceWidth;
        $newHeight = $sourceHeight;

        if ($sourceWidth > $maxWidth || $sourceHeight > $maxHeight) {
            $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
            $newWidth = round($sourceWidth * $ratio);
            $newHeight = round($sourceHeight * $ratio);
        }

        // Create resized image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG
        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);
        $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
        imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);

        // Resize
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);

        // Save as JPEG
        $result = imagejpeg($newImage, $filepath, $quality);

        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($newImage);

        if ($result) {
            return $folder . '/' . $filename;
        }
        return false;
    } else {
        // GD not available, just move the file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $folder . '/' . $filename;
        }
        return false;
    }
}

// Delete image
function deleteImage($imagePath)
{
    if (empty($imagePath)) {
        return false;
    }

    $fullPath = UPLOAD_DIR . $imagePath;
    if (file_exists($fullPath)) {
        return @unlink($fullPath); // @ suppresses warnings if permission denied
    }
    return true; // File doesn't exist, consider it deleted
}

// Pagination
function getPagination($currentPage, $totalItems, $itemsPerPage = ITEMS_PER_PAGE)
{
    $totalPages = ceil($totalItems / $itemsPerPage);
    return [
        'current' => $currentPage,
        'total' => $totalPages,
        'items_per_page' => $itemsPerPage,
        'total_items' => $totalItems
    ];
}

// Flash messages
function setFlashMessage($type, $message)
{
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// Redirect
function redirect($url)
{
    header("Location: $url");
    exit;
}

// =====================================================
// NEW FUNCTIONS
// =====================================================

/**
 * Merge session cart to database when user logs in
 */
function mergeSessionCartToDatabase($userId, $db)
{
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return;
    }

    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $productId = intval($productId);
        $quantity = intval($quantity);

        if ($productId <= 0 || $quantity <= 0) {
            continue;
        }

        // Check if product exists and has stock
        $stmt = $db->prepare("SELECT id, stock FROM product WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product) {
            continue;
        }

        // Check if already in cart
        $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update quantity (don't exceed stock)
            $newQuantity = min($existing['quantity'] + $quantity, $product['stock']);
            $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$newQuantity, $existing['id']]);
        } else {
            // Insert new cart item
            $qty = min($quantity, $product['stock']);
            if ($qty > 0) {
                $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->execute([$userId, $productId, $qty]);
            }
        }
    }
}

/**
 * Validate order status transitions (State Machine)
 */
function validateOrderStatusTransition($currentStatus, $newStatus)
{
    // Define valid transitions
    $validTransitions = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping' => ['completed', 'cancelled'],
        'completed' => [], // Cannot change from completed
        'cancelled' => [], // Cannot change from cancelled
    ];

    // Same status is always OK
    if ($currentStatus === $newStatus) {
        return true;
    }

    // Check if transition is valid
    if (isset($validTransitions[$currentStatus])) {
        return in_array($newStatus, $validTransitions[$currentStatus]);
    }

    return false;
}

/**
 * Get human-readable status transition error message
 */
function getStatusTransitionError($currentStatus, $newStatus)
{
    $statusNames = [
        'pending' => 'Chờ xử lý',
        'confirmed' => 'Đã xác nhận',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy'
    ];

    $current = $statusNames[$currentStatus] ?? $currentStatus;
    $new = $statusNames[$newStatus] ?? $newStatus;

    if ($currentStatus === 'completed') {
        return "Không thể thay đổi đơn hàng đã hoàn thành";
    }

    if ($currentStatus === 'cancelled') {
        return "Không thể thay đổi đơn hàng đã hủy";
    }

    return "Không thể chuyển từ trạng thái '$current' sang '$new'";
}

/**
 * Validate phone number (Vietnam format)
 */
function validatePhone($phone)
{
    // Remove spaces and special chars
    $phone = preg_replace('/[^0-9]/', '', $phone);
    // Vietnam phone: 10-11 digits, starts with 0
    return preg_match('/^0[0-9]{9,10}$/', $phone);
}

/**
 * Validate password strength
 */
function validatePassword($password)
{
    // At least 6 characters
    if (strlen($password) < 6) {
        return false;
    }
    return true;
}

/**
 * Get color class for order status
 */
function getOrderStatusClass($status)
{
    $classes = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'shipping' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger'
    ];
    return $classes[$status] ?? 'secondary';
}

/**
 * Get display label for order status
 */
function getOrderStatusLabel($status)
{
    $labels = [
        'pending' => 'Chờ xử lý',
        'confirmed' => 'Đã xác nhận',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy'
    ];
    return $labels[$status] ?? $status;
}
?>