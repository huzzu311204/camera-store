<?php
/**
 * ============================================================
 * modules/auth/logout.php - ĐĂNG XUẤT QUẢN TRỊ VIÊN
 * ============================================================
 * Nhận    : POST kèm csrf_token (từ chối nếu gọi bằng GET)
 * Làm     : Xóa dữ liệu phiên, hủy cookie phiên và kết thúc session
 * Trả     : Chuyển hướng về trang chủ kèm thông báo Flash
 * Bảo mật : Chỉ chấp nhận phương thức POST để chống bẫy ảnh/link đăng xuất
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Chặn truy cập bằng phương thức GET (chỉ cho phép POST từ form đăng xuất)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    setFlash('warning', 'Thao tác đăng xuất phải thực hiện qua nút Đăng xuất.');
    redirectTo('home');
}

// BƯỚC 2: Xóa toàn bộ dữ liệu trong $_SESSION và hủy cookie phiên trên trình duyệt
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

// BƯỚC 3: Mở phiên mới sạch để lưu thông báo Flash rồi chuyển về trang chủ
session_start();
setFlash('success', 'Đã đăng xuất khỏi phiên quản trị.');
redirectTo('home');
