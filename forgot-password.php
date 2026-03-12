<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/Mailer.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token';
    }

    if (empty($email) || !validateEmail($email)) {
        $errors[] = 'Vui lòng nhập email hợp lệ';
    }

    if (empty($errors)) {
        $db = getDBConnection();
        $stmt = $db->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour (60 minutes)

            // Store token in database
            // First, check if password_resets table exists, if not use session
            try {
                $stmt = $db->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?) 
                                     ON DUPLICATE KEY UPDATE token = VALUES(token), expires_at = VALUES(expires_at)");
                $stmt->execute([$email, $token, $expiry]);
            } catch (PDOException $e) {
                // If table doesn't exist, use session as fallback
                $_SESSION['reset_token'] = $token;
                $_SESSION['reset_email'] = $email;
                $_SESSION['reset_expiry'] = $expiry;
            }

            // Send email using Mailer
            $mailer = new Mailer();
            $emailSent = $mailer->sendPasswordResetEmail($email, $user['name'], $token);

            if ($emailSent) {
                $success = true;
                $message = 'Vui lòng check email để nhận link đặt lại mật khẩu.';

                // For development: show the link if using log driver
                if (defined('MAIL_DRIVER') && MAIL_DRIVER === 'log') {
                    $resetLink = SITE_URL . '/reset-password.php?token=' . $token;
                    $devLink = $resetLink;
                }
            } else {
                $errors[] = 'Không thể gửi email. Vui lòng thử lại sau.';
            }
        } else {
            // Email not found - show error message
            $errors[] = 'Email không tồn tại trong hệ thống';
        }
    }
}

$pageTitle = 'Quên mật khẩu';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center">Quên mật khẩu</h3>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <p><i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($message); ?></p>
                        <?php if (isset($devLink)): ?>
                            <hr>
                            <p class="mb-0"><small><strong>🔧 Development Mode:</strong><br>
                                    <a href="<?php echo $devLink; ?>"><?php echo $devLink; ?></a></small></p>
                        <?php endif; ?>
                    </div>
                    <a href="login.php" class="btn btn-primary w-100">Quay lại đăng nhập</a>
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

                    <p>Nhập email của bạn để nhận link đặt lại mật khẩu.</p>

                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-envelope me-2"></i>Gửi link đặt lại mật khẩu
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="login.php">Quay lại đăng nhập</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>