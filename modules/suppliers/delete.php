<?php
/**
 * ============================================================
 * modules/suppliers/delete.php - XÓA NHÀ CUNG CẤP
 * ============================================================
 * Nhận    : POST id
 * Làm     : Chặn xóa nếu còn sản phẩm hoặc phiếu nhập kho thuộc nhà cung cấp này
 * Trả     : Không có giao diện, xử lý xong chuyển về suppliers/list (PRG)
 * Bảo mật : Prepared Statements, kiểm tra ràng buộc khóa ngoại trước khi xóa
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc ID nhà cung cấp cần xóa
$supplierId = postInt('id');

// BƯỚC 2: Tìm nhà cung cấp trong CSDL
$supplier = getOne('SELECT id, name FROM suppliers WHERE id = ?', [$supplierId]);
if (!$supplier) {
    setFlash('error', 'Không tìm thấy nhà cung cấp cần xóa.');
    redirectTo('suppliers', 'list');
}

// BƯỚC 3: Đếm sản phẩm và phiếu nhập liên quan tới nhà cung cấp này
$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE supplier_id = ?', [$supplierId]);
$receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipts WHERE supplier_id = ?', [$supplierId]);

if ($productCount > 0 || $receiptCount > 0) {
    setFlash('error', "Nhà cung cấp \"{$supplier['name']}\" đang gắn với {$productCount} sản phẩm và {$receiptCount} phiếu nhập nên không thể xóa.");
    redirectTo('suppliers', 'list');
}

// BƯỚC 4: Xóa nhà cung cấp và thông báo
execute('DELETE FROM suppliers WHERE id = ?', [$supplierId]);
setFlash('success', 'Đã xóa nhà cung cấp "' . $supplier['name'] . '".');
redirectTo('suppliers', 'list');
