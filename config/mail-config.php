<?php
/**
 * Mail Configuration
 * Cấu hình gửi email cho Phone Store
 * 
 * HƯỚNG DẪN CẤU HÌNH SMTP:
 * 1. Gmail: 
 *    - Host: smtp.gmail.com, Port: 587, SMTPSecure: tls
 *    - Bật "Less secure app access" hoặc dùng App Password
 * 2. Outlook/Hotmail:
 *    - Host: smtp-mail.outlook.com, Port: 587, SMTPSecure: tls
 * 3. Yahoo:
 *    - Host: smtp.mail.yahoo.com, Port: 587, SMTPSecure: tls
 */

// ========== CẤU HÌNH EMAIL ==========

// Chế độ gửi email: 'smtp', 'mail', hoặc 'log'
// - 'smtp': Gửi qua SMTP server (khuyến nghị cho production)
// - 'mail': Sử dụng hàm mail() của PHP
// - 'log': Chỉ ghi log, không gửi email (cho development)
define('MAIL_DRIVER', 'smtp');

// ========== CẤU HÌNH SMTP ==========
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_AUTH', true);
define('SMTP_USERNAME', 'kienkg700@gmail.com');     

define('SMTP_PASSWORD', 'vhyg mcwm mcdx enqs
');

// ========== THÔNG TIN NGƯỜI GỬI ==========
define('MAIL_FROM_ADDRESS', 'noreply@phonestore.com');
define('MAIL_FROM_NAME', 'Phone Store');

// ========== CẤU HÌNH KHÁC ==========
define('MAIL_DEBUG', 0); // 0 = off, 1 = client, 2 = server, 3 = connection
define('MAIL_TIMEOUT', 30);

// Thư mục lưu email log (khi MAIL_DRIVER = 'log')
define('MAIL_LOG_DIR', __DIR__ . '/../logs/mail/');
