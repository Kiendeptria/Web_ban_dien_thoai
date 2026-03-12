<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    $remember = isset($_POST['remember']);

    // Validate CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }

    if (empty($email) || empty($password)) {
        $errors[] = 'Vui lòng nhập đầy đủ thông tin';
    }

    if (empty($errors)) {
        $db = getDBConnection();
        $stmt = $db->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && verifyPassword($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['last_activity'] = time();

            // Remember me - save token to database
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expiresAt = date('Y-m-d H:i:s', time() + (86400 * 30)); // 30 days

                // Delete old tokens for this user
                $stmt = $db->prepare("DELETE FROM remember_tokens WHERE user_id = ?");
                $stmt->execute([$user['id']]);

                // Insert new token
                $stmt = $db->prepare("INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], $token, $expiresAt]);

                // Set cookie with httponly flag
                setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true);

                logInfo('Remember token created', ['user_id' => $user['id']]);
            }

            // Merge cart from session to database if exists
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                mergeSessionCartToDatabase($user['id'], $db);
                unset($_SESSION['cart']);
                logInfo('Session cart merged to database', ['user_id' => $user['id']]);
            }

            logInfo('User logged in', ['user_id' => $user['id'], 'email' => $user['email']]);

            // Redirect based on role
            if ($user['role'] === 'admin') {
                redirect('admin/index.php');
            } else {
                $redirect = $_GET['redirect'] ?? 'index.php';
                redirect($redirect);
            }
        } else {
            $errors[] = 'Email hoặc mật khẩu không đúng';
            logWarning('Failed login attempt', ['email' => $email]);
        }
    }
}

$pageTitle = 'Đăng nhập';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center">Đăng nhập</h3>
            </div>
            <div class="card-body">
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
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                </form>

                <div class="text-center mt-3">
                    <a href="forgot-password.php">Quên mật khẩu?</a>
                </div>

                <div class="text-center mt-2">
                    <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>