<?php
/**
 * modules/products/adjust.php - XUẤT KHO & ĐIỀU CHỈNH KIỂM KÊ
 * Nhận : POST product_id, adjust_type, quantity, reason
 * Làm  : Kiểm tra số lượng (1..100000) và lý do, quy đổi dấu (+/-) rồi gọi changeStock()
 * Trả  : Chuyển hướng về products/list (PRG)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Đọc dữ liệu từ form Modal Xuất / Điều chỉnh kho
$productId  = postInt('product_id');
$adjustType = post('adjust_type');
$quantity   = postInt('quantity');
$reason     = post('reason');

// BƯỚC 2: Kiểm tra miền giá trị hợp lệ của số lượng và lý do
if ($productId <= 0 || $quantity < 1 || $quantity > 100000 || $reason === '' || textLength($reason) > 255) {
    setFlash('error', 'Số lượng phải từ 1 đến 100.000 và lý do bắt buộc nhập (<= 255 ký tự).');
    redirectTo('products', 'list');
}

// BƯỚC 3: Quy đổi loại giao dịch sang $type và độ lệch có dấu $delta
$typeMap = [
    'EXPORT'         => ['EXPORT', -$quantity],
    'ADJUSTMENT_ADD' => ['ADJUSTMENT', $quantity],
    'ADJUSTMENT_SUB' => ['ADJUSTMENT', -$quantity],
];
if (!isset($typeMap[$adjustType])) {
    setFlash('error', 'Loại giao dịch điều chỉnh kho không hợp lệ.');
    redirectTo('products', 'list');
}
[$type, $delta] = $typeMap[$adjustType];

// BƯỚC 4: Gọi changeStock() để thực thi trong Transaction và ghi stock_logs
try {
    $newStock = changeStock($productId, $delta, $type, $reason, (int) (currentUser()['id'] ?? 1));
    setFlash('success', "Đã cập nhật tồn kho thành công. Số lượng tồn mới: {$newStock}.");
} catch (Throwable $e) {
    setFlash('error', 'Không thể cập nhật tồn kho: ' . $e->getMessage());
}
redirectTo('products', 'list');
