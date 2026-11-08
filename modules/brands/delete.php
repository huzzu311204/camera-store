<?php
/**
 * ============================================================
 * modules/brands/delete.php - XÓA THƯƠNG HIỆU
 * ============================================================
 * Nhận    : POST id
 * Làm     : Chặn xóa nếu còn sản phẩm thuộc thương hiệu này
 * Trả     : Không có giao diện, xử lý xong thì chuyển trang (PRG)
 * Bảo mật : Prepared Statements, kiểm tra quyền Admin và CSRF ở index.php
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc id thương hiệu cần xóa
$brandId = postInt('id');

// BƯỚC 2: Tìm thương hiệu, không có thì báo lỗi
$brand = getOne('SELECT id, name FROM brands WHERE id = ?', [$brandId]);
if (!$brand) {
    setFlash('error', 'Không tìm thấy thương hiệu.');
    redirectTo('brands', 'list');
}

// BƯỚC 3: Đếm sản phẩm đang dùng thương hiệu này
$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE brand_id = ?', [$brandId]);
if ($productCount > 0) {
    setFlash('error', "Còn {$productCount} sản phẩm thuộc thương hiệu này nên không thể xóa.");
    redirectTo('brands', 'list');
}

// BƯỚC 4: Xóa và thông báo
execute('DELETE FROM brands WHERE id = ?', [$brandId]);
setFlash('success', 'Đã xóa thương hiệu "' . $brand['name'] . '".');
redirectTo('brands', 'list');
