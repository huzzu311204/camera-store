<?php
/**
 * modules/products/quick_edit.php - SỬA NHANH GIÁ / NGƯỠNG / TRẠNG THÁI (POST THUẦN)
 * Nhận : POST id, price, min_stock, status
 * Làm  : Kiểm tra dữ liệu, từ chối nếu gửi quantity, cập nhật CSDL và lưu Flash message
 * Trả  : Chuyển hướng về trang danh sách sản phẩm (PRG - không dùng AJAX)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirectTo('products', 'list');
}

$backUrl = $_SERVER['HTTP_REFERER'] ?? url('products', 'list');

// BƯỚC 1: Chặn tuyệt đối nếu cố tình gửi trường quantity (tồn kho chỉ đổi qua changeStock)
if (array_key_exists('quantity', $_POST)) {
    setFlash('error', 'Không được phép sửa trực tiếp số lượng tồn kho qua chức năng sửa nhanh.');
    redirect($backUrl);
}

// BƯỚC 2: Đọc và kiểm tra tính hợp lệ của id, price, min_stock, status
$productId = postInt('id');
$price     = postInt('price', -1);
$minStock  = postInt('min_stock', -1);
$status    = post('status');

if ($productId <= 0 || $price < 0 || $minStock < 0 || !in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
    setFlash('error', 'Dữ liệu sửa nhanh không hợp lệ (giá bán và ngưỡng tồn phải >= 0).');
    redirect($backUrl);
}

$product = getOne('SELECT id, name FROM products WHERE id = ?', [$productId]);
if (!$product) {
    setFlash('error', 'Không tìm thấy sản phẩm cần cập nhật.');
    redirect($backUrl);
}

// BƯỚC 3: Cập nhật vào CSDL và quay lại danh sách kèm thông báo Flash
execute('UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?', [$price, $minStock, $status, $productId]);
setFlash('success', 'Đã cập nhật nhanh sản phẩm "' . $product['name'] . '".');
redirect($backUrl);
