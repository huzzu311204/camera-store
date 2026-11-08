<?php
/**
 * config.php - CẤU HÌNH TRUNG TÂM CỦA PROGEAR STUDIO
 * Nhận : Biến môi trường (nếu có) và thông tin từ $_SERVER
 * Làm  : Định nghĩa hằng số DB, địa chỉ _HOST_URL, múi giờ và giới hạn phân trang/upload
 * Trả  : Các hằng số dùng chung trên toàn bộ website
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Thông tin kết nối MySQL (mặc định XAMPP: user root, mật khẩu rỗng)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'camera_store_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

// BƯỚC 2: Tự động nhận diện đường dẫn gốc của website (_HOST_URL và _BASE_PATH)
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('_BASE_PATH', $basePath);
define('_HOST_URL', $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $basePath);
define('ROOT_DIR', __DIR__);

// BƯỚC 3: Thiết lập múi giờ Việt Nam và các hằng số giới hạn nghiệp vụ
date_default_timezone_set('Asia/Ho_Chi_Minh');
define('PER_PAGE_SHOP', 9);          // Số sản phẩm mỗi trang ngoài cửa hàng
define('PER_PAGE_ADMIN', 10);        // Số dòng mỗi trang trong quản trị
define('MAX_COMPARE', 3);            // Tối đa 3 sản phẩm trong bảng so sánh
define('MAX_RECENT', 8);             // Tối đa 8 sản phẩm đã xem gần đây
define('UPLOAD_MAX_BYTES', 2097152); // Giới hạn ảnh tải lên: 2 MB
