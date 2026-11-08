<?php
/**
 * modules/products/export.php - XUẤT DANH SÁCH SẢN PHẨM RA CSV
 * Nhận : GET q, category_id, brand_id, stock, status, sort
 * Làm  : Lấy sản phẩm khớp bộ lọc (không phân trang), ghi BOM UTF-8 và lọc công thức độc hại
 * Trả  : File tải về progear-products-*.csv
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// Làm sạch giá trị văn bản để ngăn Excel tự chạy công thức độc hại (CSV Formula Injection)
function sanitizeCsvCell($value): string {
    $text = (string) ($value ?? '');
    return ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) ? "'" . $text : $text;
}

// BƯỚC 1: Đọc bộ lọc giống hệt trang danh sách sản phẩm Admin và lấy dữ liệu ($perPage = 0)
$filters  = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_id' => getInt('brand_id'), 'stock' => get('stock'), 'status' => get('status'), 'sort' => get('sort', 'newest')];
$result   = findProducts($filters, false, 1, 0);
$products = $result['items'];

// BƯỚC 2: Gửi header tải file CSV và ghi ký tự BOM UTF-8 cho Microsoft Excel
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="progear-products-' . date('Ymd-His') . '.csv"');
$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF");

// BƯỚC 3: Ghi dòng tiêu đề cột và từng dòng sản phẩm
fputcsv($output, ['ID', 'Mã SKU', 'Tên thiết bị', 'Danh mục', 'Thương hiệu', 'Nhà cung cấp', 'Giá bán (VNĐ)', 'Tồn kho', 'Ngưỡng báo', 'Tình trạng kho', 'Trạng thái']);
foreach ($products as $p) {
    $info = stockInfo((int) $p['quantity'], (int) $p['min_stock'], (string) $p['status']);
    fputcsv($output, [(int) $p['id'], sanitizeCsvCell($p['code']), sanitizeCsvCell($p['name']), sanitizeCsvCell($p['category_name']), sanitizeCsvCell($p['brand_name'] ?? ''), sanitizeCsvCell($p['supplier_name']), (int) $p['price'], (int) $p['quantity'], (int) $p['min_stock'], sanitizeCsvCell($info['label']), sanitizeCsvCell($p['status'])]);
}
fclose($output);
exit;
