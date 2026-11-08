<?php
/**
 * ============================================================
 * modules/products/delete.php - XÓA CỨNG HOẶC XÓA MỀM SẢN PHẨM
 * ============================================================
 * Nhận    : POST id
 * Làm     : Kiểm tra xem sản phẩm đã có lịch sử kho (stock_logs) hoặc
 *           chi tiết phiếu nhập (import_receipt_details) chưa:
 *           - Nếu ĐÃ CÓ: đổi status = 'INACTIVE' (xóa mềm để giữ sổ kho)
 *           - Nếu CHƯA CÓ: DELETE vĩnh viễn + xóa file ảnh upload
 * Trả     : Chuyển hướng về products/list kèm thông báo rõ đã làm cách nào
 * Bảo mật : Prepared Statements, kiểm tra quyền Admin và CSRF ở index.php
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc ID sản phẩm cần xóa
$productId = postInt('id');

// BƯỚC 2: Tìm sản phẩm trong CSDL
$product = getOne('SELECT id, code, name, image FROM products WHERE id = ?', [$productId]);
if (!$product) {
    setFlash('error', 'Không tìm thấy sản phẩm cần xóa.');
    redirectTo('products', 'list');
}

// BƯỚC 3: Đếm số dòng lịch sử tồn kho và chi tiết phiếu nhập liên quan
$logCount     = (int) getValue('SELECT COUNT(*) FROM stock_logs WHERE product_id = ?', [$productId]);
$receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipt_details WHERE product_id = ?', [$productId]);

// BƯỚC 4: Quyết định xóa mềm (ngừng kinh doanh) hay xóa cứng (DELETE)
if ($logCount > 0 || $receiptCount > 0) {
    execute("UPDATE products SET status = 'INACTIVE' WHERE id = ?", [$productId]);
    setFlash(
        'warning',
        'Sản phẩm "' . $product['name'] . '" đã có lịch sử kho (' . $logCount . ' dòng log, ' . $receiptCount . ' phiếu nhập) nên đã được chuyển sang trạng thái "Ngừng kinh doanh" (xóa mềm).'
    );
} else {
    execute('DELETE FROM products WHERE id = ?', [$productId]);
    deleteProductImage($product['image'] ?? '');
    setFlash('success', 'Đã xóa vĩnh viễn sản phẩm "' . $product['name'] . '" vì chưa phát sinh lịch sử kho.');
}

redirectTo('products', 'list');
