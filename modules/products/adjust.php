<?php
/**
 * ============================================================
 * modules/products/adjust.php - XUẤT KHO & ĐIỀU CHỈNH KIỂM KÊ
 * ============================================================
 * Nhận    : POST product_id, adjust_type, quantity, reason
 * Làm     : Kiểm tra số lượng (1..100000) và lý do, quy đổi dấu (+/-)
 *           theo loại giao dịch rồi gọi hàm changeStock() trong stock.php
 * Trả     : Chuyển hướng về products/list (PRG)
 * Bảo mật : Bắt buộc qua changeStock() có khóa dòng FOR UPDATE chống âm kho
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc dữ liệu từ form Modal Xuất / Điều chỉnh kho
$productId  = postInt('product_id');
$adjustType = post('adjust_type');
$quantity   = postInt('quantity');
$reason     = post('reason');

// BƯỚC 2: Kiểm tra miền giá trị hợp lệ của số lượng và lý do
if ($productId <= 0 || $quantity < 1 || $quantity > 100000) {
    setFlash('error', 'Số lượng xuất hoặc điều chỉnh phải nằm trong khoảng từ 1 đến 100.000.');
    redirectTo('products', 'list');
}
if ($reason === '' || textLength($reason) > 255) {
    setFlash('error', 'Vui lòng nhập lý do biến động tồn kho (tối đa 255 ký tự).');
    redirectTo('products', 'list');
}

// BƯỚC 3: Quy đổi loại giao dịch sang $type và độ lệch có dấu $delta
if ($adjustType === 'EXPORT') {
    $type  = 'EXPORT';
    $delta = -$quantity;
} elseif ($adjustType === 'ADJUSTMENT_ADD') {
    $type  = 'ADJUSTMENT';
    $delta = $quantity;
} elseif ($adjustType === 'ADJUSTMENT_SUB') {
    $type  = 'ADJUSTMENT';
    $delta = -$quantity;
} else {
    setFlash('error', 'Loại giao dịch điều chỉnh kho không hợp lệ.');
    redirectTo('products', 'list');
}

// BƯỚC 4: Gọi changeStock() để thực thi trong Transaction và ghi stock_logs
try {
    $adminId  = (int) (currentUser()['id'] ?? 1);
    $newStock = changeStock($productId, $delta, $type, $reason, $adminId);
    setFlash('success', "Đã cập nhật tồn kho thành công. Số lượng tồn mới: {$newStock}.");
} catch (Throwable $exception) {
    setFlash('error', 'Không thể cập nhật tồn kho: ' . $exception->getMessage());
}

redirectTo('products', 'list');
