<?php
/**
 * ============================================================
 * index.php - FRONT CONTROLLER (CỔNG ĐIỀU HƯỚNG DUY NHẤT)
 * ============================================================
 * Nhận    : GET module, action (VD: index.php?module=catalog&action=list)
 * Làm     : Khởi tạo session, kiểm tra quyền admin và CSRF tập trung,
 *           rồi nạp file tương ứng trong thư mục modules/
 * Trả     : Giao diện HTML hoặc JSON (nếu module=api)
 * Bảo mật : Chống Path Traversal, CSRF, Clickjacking, MIME Sniffing
 */

// Ẩn lỗi chi tiết trên màn hình, chỉ ghi vào error_log của server
ini_set('display_errors', '0');

// Gửi các header bảo mật cơ bản cho mọi phản hồi
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// Cấu hình cookie phiên an toàn trước khi mở session
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Đặt hằng số bảo vệ: các file con kiểm tra hằng này để chặn mở trực tiếp
define('_STORE_ACCESS', true);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/connect.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/stock.php';

// BƯỚC 1: Lấy module và action từ URL, chỉ giữ chữ cái, số và gạch dưới (chống Path Traversal)
$module = preg_replace('/[^a-z0-9_]/i', '', $_GET['module'] ?? 'home');
$action = preg_replace('/[^a-z0-9_]/i', '', $_GET['action'] ?? 'index');
if ($module === '') {
    $module = 'home';
}
if ($action === '') {
    $action = 'index';
}

// BƯỚC 2: Kiểm tra tập trung nhóm trang và API cần quyền Admin
$adminModules    = ['products', 'categories', 'brands', 'suppliers', 'receipts', 'stock'];
$adminApiActions = ['sku_check', 'quick_edit'];
$isApi           = ($module === 'api');

if (in_array($module, $adminModules, true) || ($isApi && in_array($action, $adminApiActions, true))) {
    requireAdmin($isApi);
}

// BƯỚC 3: Mọi yêu cầu POST đều phải có CSRF token hợp lệ
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrfCheck($isApi);
}

// BƯỚC 4: Tìm và nạp file module tương ứng, nếu không tồn tại thì trả về trang 404
$file = __DIR__ . "/modules/{$module}/{$action}.php";

try {
    if (is_file($file)) {
        require $file;
    } else {
        http_response_code(404);
        if ($isApi) {
            jsonResponse(['ok' => false, 'message' => 'API không tồn tại.'], 404);
        }
        $pageTitle = '404 - Không tìm thấy trang';
        require __DIR__ . '/templates/header.php';
        echo '<div class="text-center py-5">
                <i class="bi bi-exclamation-triangle display-4 text-amber mb-3 d-block"></i>
                <h3>404 - Trang không tồn tại</h3>
                <p class="text-secondary">Đường dẫn bạn truy cập không hợp lệ hoặc sản phẩm đã ngừng kinh doanh.</p>
                <a class="btn btn-amber mt-2" href="' . e(url('home')) . '">Về trang chủ</a>
              </div>';
        require __DIR__ . '/templates/footer.php';
    }
} catch (Throwable $exception) {
    error_log('[ProGear Error] ' . $exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine());
    http_response_code(500);
    if ($isApi) {
        jsonResponse(['ok' => false, 'message' => 'Đã xảy ra lỗi hệ thống, vui lòng thử lại.'], 500);
    }
    echo '<div style="padding:40px;text-align:center;font-family:sans-serif;color:#f8f9fa;background:#121316;">
            <h3>Đã xảy ra lỗi hệ thống</h3>
            <p>Vui lòng thử lại sau.</p>
          </div>';
}
