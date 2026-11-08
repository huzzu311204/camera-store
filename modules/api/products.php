<?php
/**
 * ============================================================
 * modules/api/products.php - API LỌC DANH MỤC SẢN PHẨM (AJAX)
 * ============================================================
 * Nhận    : GET q, category_id, brand_ids[], price_min, price_max, stock, sort, page
 * Làm     : Gọi findProducts(..., true, ...) và nạp templates/product_grid.php
 *           vào bộ đệm ob_start() để lấy chuỗi HTML
 * Trả     : JSON {ok, html, total, page, pages}
 * Bảo mật : Chỉ trả sản phẩm ACTIVE, dùng chung template đã escape e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc các tham số lọc giống hệt trang catalog/list.php
$rawBrands = $_GET['brand_ids'] ?? [];
if (!is_array($rawBrands)) {
    $rawBrands = [$rawBrands];
}
$selectedBrands = array_values(array_filter(array_map('intval', $rawBrands), fn($id) => $id > 0));

$filterParams = [
    'q'           => get('q'),
    'category_id' => getInt('category_id'),
    'brand_ids'   => $selectedBrands,
    'price_min'   => get('price_min'),
    'price_max'   => get('price_max'),
    'stock'       => get('stock'),
    'sort'        => get('sort', 'newest'),
];
$page = getInt('page', 1);

// BƯỚC 2: Truy vấn danh sách sản phẩm khớp bộ lọc
$result = findProducts($filterParams, true, $page, PER_PAGE_SHOP);

// BƯỚC 3: Đưa kết quả qua template product_grid.php để dựng HTML
ob_start();
require ROOT_DIR . '/templates/product_grid.php';
$gridHtml = ob_get_clean();

// BƯỚC 4: Trả JSON về cho trình duyệt
jsonResponse([
    'ok'    => true,
    'html'  => $gridHtml,
    'total' => (int) $result['total'],
    'page'  => (int) $result['page'],
    'pages' => (int) $result['pages'],
]);
