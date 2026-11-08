<?php
/**
 * modules/api/products.php - API LỌC DANH MỤC SẢN PHẨM (AJAX)
 * Nhận : GET q, category_id, brand_ids[], price_min, price_max, stock, sort, page
 * Làm  : Gọi findProducts(..., true, ...) và nạp templates/product_grid.php vào ob_start()
 * Trả  : JSON {ok, html, total, page, pages}
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Đọc các tham số lọc giống hệt trang catalog/list.php
$rawBrands      = $_GET['brand_ids'] ?? [];
$selectedBrands = array_values(array_filter(array_map('intval', is_array($rawBrands) ? $rawBrands : [$rawBrands]), fn($id) => $id > 0));
$filterParams   = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_ids' => $selectedBrands, 'price_min' => get('price_min'), 'price_max' => get('price_max'), 'stock' => get('stock'), 'sort' => get('sort', 'newest')];

// BƯỚC 2: Truy vấn danh sách sản phẩm và đưa qua template product_grid.php
$result = findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP);
ob_start();
require ROOT_DIR . '/templates/product_grid.php';
$gridHtml = ob_get_clean();

// BƯỚC 3: Trả JSON về cho trình duyệt
jsonResponse(['ok' => true, 'html' => $gridHtml, 'total' => (int) $result['total'], 'page' => (int) $result['page'], 'pages' => (int) $result['pages']]);
