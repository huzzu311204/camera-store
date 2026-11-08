<?php
/**
 * ============================================================
 * modules/catalog/clear_recent.php - XÓA LỊCH SỬ ĐÃ XEM GẦN ĐÂY
 * ============================================================
 * Nhận    : POST kèm csrf_token
 * Làm     : Xóa mảng $_SESSION['recent'] rồi quay lại trang trước (PRG)
 * Trả     : Chuyển hướng trình duyệt kèm thông báo Flash
 * Bảo mật : Kiểm tra CSRF tập trung ở index.php
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Xóa danh sách sản phẩm đã xem trong Session
unset($_SESSION['recent']);
setFlash('info', 'Đã xóa danh sách thiết bị đã xem gần đây.');

// BƯỚC 2: Quay về trang chủ
redirectTo('home');
