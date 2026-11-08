<?php
/**
 * ============================================================
 * modules/api/quick_edit.php - API SỬA NHANH GIÁ / NGƯỠNG / TRẠNG THÁI
 * ============================================================
 * Nhận    : POST id, price, min_stock, status
 * Làm     : Cập nhật nhanh giá bán, ngưỡng báo tồn và trạng thái kinh doanh.
 *           TUYỆT ĐỐI TỪ CHỐI (HTTP 422) nếu request gửi kèm trường quantity!
 * Trả     : JSON {ok, message}
 * Bảo mật : Kiểm tra Admin + CSRF ở index.php, chặn sửa tồn kho trái phép
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc dữ liệu từ POST hoặc JSON body
$rawBody = file_get_contents('php://input');
$jsonIn  = $rawBody ? json_decode($rawBody, true) : [];
$input   = !empty($_POST) ? $_POST : (is_array($jsonIn) ? $jsonIn : []);

// BƯỚC 2: Chặn tuyệt đối nếu cố tình gửi trường quantity (tồn kho chỉ đổi qua changeStock)
if (array_key_exists('quantity', $input)) {
    jsonResponse([
        'ok'      => false,
        'message' => 'Không được phép sửa trực tiếp số lượng tồn kho qua chức năng sửa nhanh.',
    ], 422);
}

// BƯỚC 3: Đọc và kiểm tra tính hợp lệ của id, price, min_stock, status
$productId = isset($input['id']) && is_numeric($input['id']) ? (int) $input['id'] : 0;
$price     = isset($input['price']) && is_numeric($input['price']) ? (int) $input['price'] : -1;
$minStock  = isset($input['min_stock']) && is_numeric($input['min_stock']) ? (int) $input['min_stock'] : -1;
$status    = trim((string) ($input['status'] ?? ''));

if ($productId <= 0 || $price < 0 || $minStock < 0 || !in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
    jsonResponse([
        'ok'      => false,
        'message' => 'Dữ liệu sửa nhanh không hợp lệ (giá và ngưỡng tồn phải >= 0).',
    ], 422);
}

$product = getOne('SELECT id, name FROM products WHERE id = ?', [$productId]);
if (!$product) {
    jsonResponse(['ok' => false, 'message' => 'Không tìm thấy sản phẩm cần cập nhật.'], 404);
}

// BƯỚC 4: Cập nhật vào CSDL và trả kết quả JSON
execute(
    'UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?',
    [$price, $minStock, $status, $productId]
);

jsonResponse([
    'ok'      => true,
    'message' => 'Đã cập nhật nhanh sản phẩm "' . $product['name'] . '".',
]);
