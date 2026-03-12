<?php
/**
 * Mailer Class - Email helper for Phone Store
 * Sử dụng PHPMailer để gửi email
 */

require_once __DIR__ . '/../vendor/PHPMailer/Exception.php';
require_once __DIR__ . '/../vendor/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/SMTP.php';
require_once __DIR__ . '/../config/mail-config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    protected $mail;
    protected $driver;

    public function __construct()
    {
        $this->driver = defined('MAIL_DRIVER') ? MAIL_DRIVER : 'log';
        $this->mail = new PHPMailer(true);

        // Cấu hình chung
        $this->mail->CharSet = 'UTF-8';
        $this->mail->isHTML(true);

        if ($this->driver === 'smtp') {
            $this->configureSMTP();
        }

        // Thông tin người gửi
        $this->mail->setFrom(
            defined('MAIL_FROM_ADDRESS') ? MAIL_FROM_ADDRESS : 'noreply@phonestore.com',
            defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Phone Store'
        );
    }

    /**
     * Cấu hình SMTP
     */
    protected function configureSMTP()
    {
        $this->mail->isSMTP();
        $this->mail->Host = defined('SMTP_HOST') ? SMTP_HOST : 'localhost';
        $this->mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
        $this->mail->SMTPSecure = defined('SMTP_SECURE') ? SMTP_SECURE : 'tls';
        $this->mail->SMTPAuth = defined('SMTP_AUTH') ? SMTP_AUTH : false;
        $this->mail->Username = defined('SMTP_USERNAME') ? SMTP_USERNAME : '';
        $this->mail->Password = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : '';
        $this->mail->SMTPDebug = defined('MAIL_DEBUG') ? MAIL_DEBUG : 0;
        $this->mail->Timeout = defined('MAIL_TIMEOUT') ? MAIL_TIMEOUT : 30;
    }

    /**
     * Gửi email
     */
    public function send($to, $subject, $body, $altBody = '')
    {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            $this->mail->AltBody = $altBody ?: strip_tags($body);

            if ($this->driver === 'log') {
                return $this->logEmail($to, $subject, $body);
            }

            return $this->mail->send();
        } catch (Exception $e) {
            error_log('Mailer Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Ghi email vào log (cho development)
     */
    protected function logEmail($to, $subject, $body)
    {
        $logDir = defined('MAIL_LOG_DIR') ? MAIL_LOG_DIR : __DIR__ . '/../logs/mail/';
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $filename = $logDir . date('Y-m-d_H-i-s') . '_' . md5($to . $subject) . '.html';
        
        $content = "<!--\nTo: $to\nSubject: $subject\nDate: " . date('Y-m-d H:i:s') . "\n-->\n\n" . $body;
        
        file_put_contents($filename, $content);
        
        error_log("Email logged to: $filename");
        return true;
    }

    /**
     * Gửi email xác thực đăng ký
     */
    public function sendVerificationEmail($email, $name, $token)
    {
        $verifyLink = SITE_URL . '/verify-email.php?token=' . $token;
        
        $subject = 'Xác thực tài khoản - ' . (defined('SITE_NAME') ? SITE_NAME : 'Phone Store');
        
        $body = $this->getEmailTemplate('verification', [
            'name' => $name,
            'verify_link' => $verifyLink,
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'Phone Store'
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Gửi email đặt lại mật khẩu
     */
    public function sendPasswordResetEmail($email, $name, $token)
    {
        $resetLink = SITE_URL . '/reset-password.php?token=' . $token;
        
        $subject = 'Đặt lại mật khẩu - ' . (defined('SITE_NAME') ? SITE_NAME : 'Phone Store');
        
        $body = $this->getEmailTemplate('password_reset', [
            'name' => $name,
            'reset_link' => $resetLink,
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'Phone Store',
            'expiry_time' => '30 phút'
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Gửi email xác nhận đơn hàng
     */
    public function sendOrderConfirmation($orderId, $email, $name, $orderDetails)
    {
        $subject = 'Xác nhận đơn hàng #' . $orderId . ' - ' . (defined('SITE_NAME') ? SITE_NAME : 'Phone Store');
        
        $body = $this->getEmailTemplate('order_confirmation', [
            'name' => $name,
            'order_id' => $orderId,
            'order_date' => $orderDetails['order_date'],
            'items' => $orderDetails['items'],
            'subtotal' => $orderDetails['subtotal'],
            'discount' => $orderDetails['discount'] ?? 0,
            'total' => $orderDetails['total'],
            'shipping_address' => $orderDetails['shipping_address'],
            'payment_method' => $orderDetails['payment_method'],
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'Phone Store',
            'site_url' => SITE_URL
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Gửi email cập nhật trạng thái đơn hàng
     */
    public function sendOrderStatusUpdate($orderId, $email, $name, $status)
    {
        $statusLabels = [
            'confirmed' => 'Đã xác nhận',
            'shipping' => 'Đang giao hàng',
            'completed' => 'Đã hoàn thành',
            'cancelled' => 'Đã hủy'
        ];

        $statusLabel = $statusLabels[$status] ?? $status;
        
        $subject = 'Cập nhật đơn hàng #' . $orderId . ' - ' . $statusLabel;
        
        $body = $this->getEmailTemplate('order_status', [
            'name' => $name,
            'order_id' => $orderId,
            'status' => $statusLabel,
            'order_link' => SITE_URL . '/order-detail.php?id=' . $orderId,
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'Phone Store'
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Lấy template email
     */
    protected function getEmailTemplate($template, $data)
    {
        $templates = [
            'verification' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; margin: 0; padding: 20px; }
                        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                        .content { padding: 30px; }
                        .button { display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                        .footer { padding: 20px; text-align: center; color: #888; font-size: 12px; border-top: 1px solid #eee; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>{{site_name}}</h1>
                        </div>
                        <div class="content">
                            <h2>Xin chào {{name}}!</h2>
                            <p>Cảm ơn bạn đã đăng ký tài khoản tại {{site_name}}.</p>
                            <p>Vui lòng click vào nút bên dưới để xác thực email của bạn:</p>
                            <p style="text-align: center;">
                                <a href="{{verify_link}}" class="button">Xác thực Email</a>
                            </p>
                            <p>Hoặc copy link sau vào trình duyệt:</p>
                            <p style="word-break: break-all; color: #667eea;">{{verify_link}}</p>
                        </div>
                        <div class="footer">
                            <p>&copy; ' . date('Y') . ' {{site_name}}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            
            'password_reset' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; margin: 0; padding: 20px; }
                        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                        .content { padding: 30px; }
                        .button { display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                        .warning { background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 5px; margin: 20px 0; }
                        .footer { padding: 20px; text-align: center; color: #888; font-size: 12px; border-top: 1px solid #eee; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>{{site_name}}</h1>
                        </div>
                        <div class="content">
                            <h2>Đặt lại mật khẩu</h2>
                            <p>Xin chào {{name}},</p>
                            <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>
                            <p>Click vào nút bên dưới để đặt lại mật khẩu:</p>
                            <p style="text-align: center;">
                                <a href="{{reset_link}}" class="button">Đặt lại mật khẩu</a>
                            </p>
                            <div class="warning">
                                <strong>⚠️ Lưu ý:</strong> Link này sẽ hết hạn sau {{expiry_time}}.
                            </div>
                            <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>
                        </div>
                        <div class="footer">
                            <p>&copy; ' . date('Y') . ' {{site_name}}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            
            'order_confirmation' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; margin: 0; padding: 20px; }
                        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                        .content { padding: 30px; }
                        .order-info { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
                        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                        .items-table th, .items-table td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; }
                        .items-table th { background: #f8f9fa; }
                        .total-row { font-weight: bold; font-size: 18px; color: #667eea; }
                        .button { display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                        .success { color: #28a745; }
                        .footer { padding: 20px; text-align: center; color: #888; font-size: 12px; border-top: 1px solid #eee; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>{{site_name}}</h1>
                            <p class="success" style="color: #90EE90;">✓ Đặt hàng thành công!</p>
                        </div>
                        <div class="content">
                            <h2>Xin chào {{name}},</h2>
                            <p>Cảm ơn bạn đã đặt hàng tại {{site_name}}. Đơn hàng của bạn đã được tiếp nhận.</p>
                            
                            <div class="order-info">
                                <p><strong>Mã đơn hàng:</strong> #{{order_id}}</p>
                                <p><strong>Ngày đặt:</strong> {{order_date}}</p>
                                <p><strong>Phương thức thanh toán:</strong> {{payment_method}}</p>
                                <p><strong>Địa chỉ giao hàng:</strong><br>{{shipping_address}}</p>
                            </div>
                            
                            <h3>Chi tiết đơn hàng</h3>
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th>SL</th>
                                        <th>Giá</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{items}}
                                </tbody>
                            </table>
                            
                            <p style="text-align: right;">
                                <strong>Tạm tính:</strong> {{subtotal}}<br>
                                <strong>Giảm giá:</strong> -{{discount}}<br>
                                <span class="total-row"><strong>Tổng cộng:</strong> {{total}}</span>
                            </p>
                            
                            <p style="text-align: center;">
                                <a href="{{site_url}}/order-detail.php?id={{order_id}}" class="button">Xem chi tiết đơn hàng</a>
                            </p>
                        </div>
                        <div class="footer">
                            <p>&copy; ' . date('Y') . ' {{site_name}}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            
            'order_status' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; margin: 0; padding: 20px; }
                        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                        .content { padding: 30px; }
                        .status-badge { display: inline-block; background: #28a745; color: white; padding: 10px 20px; border-radius: 20px; font-size: 18px; margin: 20px 0; }
                        .button { display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                        .footer { padding: 20px; text-align: center; color: #888; font-size: 12px; border-top: 1px solid #eee; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>{{site_name}}</h1>
                        </div>
                        <div class="content">
                            <h2>Cập nhật đơn hàng #{{order_id}}</h2>
                            <p>Xin chào {{name}},</p>
                            <p>Đơn hàng của bạn đã được cập nhật trạng thái:</p>
                            <p style="text-align: center;">
                                <span class="status-badge">{{status}}</span>
                            </p>
                            <p style="text-align: center;">
                                <a href="{{order_link}}" class="button">Xem chi tiết đơn hàng</a>
                            </p>
                        </div>
                        <div class="footer">
                            <p>&copy; ' . date('Y') . ' {{site_name}}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
            '
        ];

        $html = $templates[$template] ?? '';
        
        // Replace placeholders
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                // Handle items array for order confirmation
                if ($key === 'items') {
                    $itemsHtml = '';
                    foreach ($value as $item) {
                        $itemsHtml .= '<tr>';
                        $itemsHtml .= '<td>' . htmlspecialchars($item['name']) . '</td>';
                        $itemsHtml .= '<td>' . $item['quantity'] . '</td>';
                        $itemsHtml .= '<td>' . $item['price'] . '</td>';
                        $itemsHtml .= '</tr>';
                    }
                    $value = $itemsHtml;
                }
            }
            $html = str_replace('{{' . $key . '}}', $value, $html);
        }

        return $html;
    }

    /**
     * Lấy lỗi cuối cùng
     */
    public function getError()
    {
        return $this->mail->ErrorInfo;
    }
}
