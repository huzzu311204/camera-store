<?php
/**
 * ============================================================
 * modules/api/sku_check.php - API KIỂM TRA TRÙNG MÃ SKU (ADMIN)
 * ============================================================
 * Nhận    : GET code (mã SKU cần kiểm tra), id (ID sản phẩm đang sửa, nếu có)
 * Làm     : Truy vấn bảng products xem mã code đã tồn tại ở sản phẩm khác chưa
 * Trả     : JSON {ok, exists, message}
 * Bảo mật : Yêu cầu quyền Admin tại index.php, dùng Prepared Statement
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc mã SKU và ID sản phẩm hiện tại (để loại trừ chính nó khi đang sửa)
$code      = strtoupper(get('code'));
$productId = getInt('id');

if ($code === '') {
    jsonResponse(['ok' => true, 'exists' => false, 'message' => '']);
}

// BƯỚC 2: Kiểm tra trong bảng products
$existing = getOne('SELECT id, name FROM products WHERE code = ? AND id <> ?', [$code, $productId]);

if ($existing) {
    jsonResponse([
        'ok'      => true,
        'exists'  => true,
        'message' => 'Mã SKU "' . $code . '" đã được dùng cho: ' . $existing['name'],
    ]);
}

jsonResponse([
    'ok'      => true,
    'exists'  => false,
    'message' => 'Mã SKU "' . $code . '" hợp lệ, có thể sử dụng.',
]);
