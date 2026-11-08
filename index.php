<?php
/**
 * index.php - FRONT CONTROLLER (CỔNG ĐIỀU HƯỚNG DUY NHẤT)
 * Nhận : GET module, action (VD: index.php?module=catalog&action=list)
 * Làm  : Khởi tạo session, kiểm tra quyền admin và CSRF tập trung, rồi nạp file module
 * Trả  : Giao diện HTML hoặc phản hồi JSON (nếu module=api)
 */
ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
define('_STORE_ACCESS', true);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/connect.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/stock.php';

// BƯỚC 1: Lấy module và action từ URL, chỉ giữ chữ, số, gạch dưới (chống Path Traversal)
$module = preg_replace('/[^a-z0-9_]/i', '', $_GET['module'] ?? 'home') ?: 'home';
$action = preg_replace('/[^a-z0-9_]/i', '', $_GET['action'] ?? 'index') ?: 'index';

// BƯỚC 2: Nhóm trang và API cần quyền Admin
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

// BƯỚC 4: Nạp file module tương ứng, không có thì hiện 404
$file = __DIR__ . "/modules/{$module}/{$action}.php";
try {
    if (is_file($file)) {
        require $file;
    } else {
        http_response_code(404);
        if ($isApi) {
            jsonResponse(['ok' => false, 'message' => 'API không tồn tại.'], 404);
        }
        $pageTitle = 'Không tìm thấy trang';
        require __DIR__ . '/templates/header.php';
        echo '<div class="text-center py-5"><h3>404 - Trang không tồn tại</h3><p class="text-secondary">Đường dẫn bạn truy cập không hợp lệ.</p><a class="btn btn-amber" href="' . e(url('home')) . '">Về trang chủ</a></div>';
        require __DIR__ . '/templates/footer.php';
    }
} catch (Throwable $e) {
    error_log('[ProGear Error] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if ($isApi) {
        jsonResponse(['ok' => false, 'message' => 'Đã xảy ra lỗi hệ thống, vui lòng thử lại.'], 500);
    }
    echo '<div style="padding:40px;text-align:center;color:#f8f9fa;background:#121316;"><h3>Đã xảy ra lỗi hệ thống</h3><p>Vui lòng thử lại sau.</p></div>';
}
