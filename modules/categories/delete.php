<?php
/**
 * ============================================================
 * modules/categories/delete.php - XÓA DANH MỤC THIẾT BỊ
 * ============================================================
 * Nhận    : POST id
 * Làm     : Chặn xóa nếu còn danh mục con hoặc còn sản phẩm thuộc danh mục này
 * Trả     : Không có giao diện, xử lý xong chuyển về categories/list (PRG)
 * Bảo mật : Prepared Statements, kiểm tra ràng buộc dữ liệu trước khi xóa
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc ID danh mục cần xóa
$categoryId = postInt('id');

// BƯỚC 2: Tìm danh mục trong CSDL
$category = getOne('SELECT id, name FROM categories WHERE id = ?', [$categoryId]);
if (!$category) {
    setFlash('error', 'Không tìm thấy danh mục cần xóa.');
    redirectTo('categories', 'list');
}

// BƯỚC 3: Chặn xóa nếu danh mục này vẫn còn danh mục con
$childCount = (int) getValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$categoryId]);
if ($childCount > 0) {
    setFlash('error', "Danh mục \"{$category['name']}\" đang có {$childCount} danh mục con nên không thể xóa.");
    redirectTo('categories', 'list');
}

// BƯỚC 4: Chặn xóa nếu còn sản phẩm thuộc danh mục này
$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE category_id = ?', [$categoryId]);
if ($productCount > 0) {
    setFlash('error', "Còn {$productCount} sản phẩm thuộc danh mục \"{$category['name']}\" nên không thể xóa.");
    redirectTo('categories', 'list');
}

// BƯỚC 5: Xóa danh mục và thông báo thành công
execute('DELETE FROM categories WHERE id = ?', [$categoryId]);
setFlash('success', 'Đã xóa danh mục "' . $category['name'] . '".');
redirectTo('categories', 'list');
