<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$success = false;
$validToken = false;

$token = $_GET['token'] ?? '';

// Verify token from database or session
if (!empty($token)) {
    $db = getDBConnection();
    
    // Try to check from database first
    try {
        $stmt = $db->prepare("SELECT email, expires_at FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
        $resetData = $stmt->fetch();
        
        if ($resetData && strtotime($resetData['expires_at']) > time()) {
            $validToken = true;
            // Store email in session for later use
            $_SESSION['reset_email'] = $resetData['email'];
            $_SESSION['reset_token'] = $token;
        }
    } catch (PDOException $e) {
        // Fallback to session if table doesn't exist
        if (isset($_SESSION['reset_token']) && 
            hash_equals($_SESSION['reset_token'], $token) &&
            isset($_SESSION['reset_expiry']) &&
            strtotime($_SESSION['reset_expiry']) > time()) {
            $validToken = true;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Mật khẩu xác nhận không khớp';
    }
    
    if (empty($errors)) {
        $email = $_SESSION['reset_email'];
        $db = getDBConnection();
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
        $hashedPassword = hashPassword($password);
        $stmt->execute([$hashedPassword, $email]);
        
        // Delete token from password_resets table
        try {
            $stmt = $db->prepare("DELETE FROM password_resets WHERE email = ?");
            $stmt->execute([$email]);
        } catch (PDOException $e) {
            // If table doesn't exist, skip deletion
        }
        
        // Clear reset session
        unset($_SESSION['reset_token']);
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_expiry']);
        
        setFlashMessage('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
        redirect('login.php');
    }
}

$pageTitle = 'Đặt lại mật khẩu';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center">Đặt lại mật khẩu</h3>
            </div>
            <div class="card-body">
                <?php if (!$validToken): ?>
                    <div class="alert alert-danger">
                        <p>Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.</p>
                    </div>
                    <a href="forgot-password.php" class="btn btn-primary w-100">Yêu cầu link mới</a>
                <?php elseif ($success): ?>
                    <div class="alert alert-success">
                        <p>Đặt lại mật khẩu thành công!</p>
                    </div>
                    <a href="login.php" class="btn btn-primary w-100">Đăng nhập</a>
                <?php else: ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Xác nhận mật khẩu</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Đặt lại mật khẩu</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

