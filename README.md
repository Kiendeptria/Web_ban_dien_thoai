# 📱 Phone Store - Hệ Thống Bán Điện Thoại Online

Website thương mại điện tử chuyên bán điện thoại, được xây dựng bằng PHP thuần kết hợp MySQL.

---

## 📋 Yêu Cầu Hệ Thống

| Phần mềm | Phiên bản tối thiểu |
|----------|---------------------|
| **WAMP Server** | 3.2+ (hoặc XAMPP) |
| **PHP** | 7.4+ |
| **MySQL** | 5.7+ |
| **Composer** | 2.0+ |

---

## 🚀 Hướng Dẫn Cài Đặt

### Bước 1: Cài đặt WAMP Server

1. Tải WAMP Server tại: https://www.wampserver.com/
2. Cài đặt và chạy WAMP Server
3. Đảm bảo icon WAMP ở taskbar chuyển sang **màu xanh lá**

### Bước 2: Đặt source code vào thư mục web

1. Copy toàn bộ thư mục `phone_store` vào:
   ```
   C:\wamp64\www\
   ```
2. Cấu trúc thư mục sau khi copy:
   ```
   C:\wamp64\www\phone_store\
   ├── admin/           # Trang quản trị
   ├── api/             # API endpoints
   ├── assets/          # CSS, JS, Images
   ├── config/          # Cấu hình database, mail
   ├── includes/        # Các file PHP dùng chung
   ├── uploads/         # Hình ảnh sản phẩm
   ├── vendor/          # Thư viện Composer
   ├── index.php        # Trang chủ
   └── ...
   ```

### Bước 3: Tạo Database

1. Mở trình duyệt, truy cập: http://localhost/phpmyadmin/
2. Click **"New"** (hoặc "Mới") ở sidebar bên trái
3. Tạo database với thông tin:
   - **Tên database:** `phone_store`
   - **Collation:** `utf8mb4_unicode_ci`
4. Click **"Create"** (hoặc "Tạo")

### Bước 4: Import Database

1. Chọn database `phone_store` vừa tạo
2. Click tab **"Import"**
3. Click **"Choose File"** và chọn file SQL của project
4. Click **"Go"** (hoặc "Thực hiện") để import


### Bước 5: Cấu hình Database (Tùy chọn)

Nếu thông tin database của bạn khác mặc định, chỉnh sửa file `config/database.php`:

```php
define('DB_HOST', 'localhost');     // Địa chỉ server MySQL
define('DB_NAME', 'phone_store');   // Tên database
define('DB_USER', 'root');          // Username MySQL
define('DB_PASS', '');              // Password MySQL (mặc định trống)
```

### Bước 6: Cài đặt Dependencies (Nếu thiếu thư mục vendor)

Mở Command Prompt, chạy lệnh sau:

```bash
cd C:\wamp64\www\phone_store
php composer.phar install
```

### Bước 7: Chạy Website

1. Đảm bảo WAMP Server đang chạy (icon màu xanh lá)
2. Mở trình duyệt và truy cập:
   - **Trang chủ:** http://localhost/phone_store/
   - **Trang quản trị:** http://localhost/phone_store/admin/

---

## 👤 Tài Khoản Demo

| Loại | Email | Mật khẩu |
|------|-------|----------|
| **Admin** | admin@example.com | admin123 |
| **Khách hàng** | user@example.com | user123 |

> 📝 Nếu không đăng nhập được, hãy tạo tài khoản mới qua trang đăng ký.

---

## 📁 Cấu Trúc Thư Mục Chính

```
phone_store/
├── admin/              # Quản lý sản phẩm, đơn hàng, khách hàng
├── api/                # REST API endpoints
├── assets/             # Tài nguyên tĩnh (CSS, JS, hình ảnh)
├── config/             # File cấu hình
│   ├── config.php      # Cấu hình chung
│   ├── database.php    # Kết nối database
│   └── mail-config.php # Cấu hình gửi email
├── includes/           # Components PHP dùng chung
├── uploads/            # Hình ảnh upload
├── vendor/             # Thư viện Composer (PHPMailer)
├── index.php           # Trang chủ
├── products.php        # Danh sách sản phẩm
├── cart.php            # Giỏ hàng
├── checkout.php        # Thanh toán
├── login.php           # Đăng nhập
├── register.php        # Đăng ký
└── ...
```

---

## ⚠️ Xử Lý Lỗi Thường Gặp

### 1. Lỗi kết nối Database
- Kiểm tra WAMP Server đang chạy
- Kiểm tra thông tin trong `config/database.php`
- Đảm bảo database `phone_store` đã được tạo và import data

### 2. Lỗi 404 - Page Not Found
- Đảm bảo đặt đúng thư mục `C:\wamp64\www\phone_store\`
- Kiểm tra file `.htaccess` có tồn tại

### 3. Lỗi hiển thị tiếng Việt
- Đảm bảo database sử dụng charset `utf8mb4`
- Kiểm tra meta charset trong HTML là `UTF-8`

---

## 🔧 Công Nghệ Sử Dụng

- **Backend:** PHP 7.4+
- **Database:** MySQL với PDO
- **Email:** PHPMailer
- **Frontend:** HTML, CSS, JavaScript
- **Server:** Apache (WAMP/XAMPP)

---

