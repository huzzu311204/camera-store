<?php
/**
 * modules/api/compare.php - API THÊM / BỎ / XÓA SO SÁNH SẢN PHẨM
 * Nhận : POST action (toggle | remove | clear), product_id
 * Làm  : Quản lý $_SESSION['compare'] tối đa 3 sản phẩm ACTIVE (vượt 3 -> HTTP 422)
 * Trả  : JSON {ok, count, in_compare, items, message}
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Đọc dữ liệu từ POST hoặc JSON body
$rawBody = file_get_contents('php://input');
$jsonIn  = $rawBody ? json_decode($rawBody, true) : [];
$act     = trim((string) ($_POST['action'] ?? ($jsonIn['action'] ?? 'toggle')));
$prodId  = (int) ($_POST['product_id'] ?? ($jsonIn['product_id'] ?? 0));

// BƯỚC 2: Xử lý lệnh xóa toàn bộ (clear) hoặc bỏ 1 sản phẩm (remove)
if ($act === 'clear') {
    $_SESSION['compare'] = [];
    jsonResponse(['ok' => true, 'count' => 0, 'in_compare' => false, 'items' => [], 'message' => 'Đã xóa toàn bộ danh sách so sánh.']);
}
$current = array_values(array_unique(array_map('intval', $_SESSION['compare'] ?? [])));
if ($act === 'remove') {
    $_SESSION['compare'] = array_values(array_filter($current, fn($id) => $id !== $prodId));
    $validIds = getCompareIds();
    jsonResponse(['ok' => true, 'count' => count($validIds), 'in_compare' => false, 'items' => $validIds, 'message' => 'Đã bỏ thiết bị khỏi danh sách so sánh.']);
}

// BƯỚC 3: Xử lý lệnh bật/tắt (toggle)
$validIds = getCompareIds();
if ($prodId <= 0) {
    jsonResponse(['ok' => false, 'count' => count($validIds), 'in_compare' => false, 'items' => $validIds, 'message' => 'Mã sản phẩm không hợp lệ.'], 422);
}
if (in_array($prodId, $validIds, true)) {
    $_SESSION['compare'] = array_values(array_filter($validIds, fn($id) => $id !== $prodId));
    $validIds = getCompareIds();
    jsonResponse(['ok' => true, 'count' => count($validIds), 'in_compare' => false, 'items' => $validIds, 'message' => 'Đã gỡ thiết bị khỏi bảng so sánh.']);
}
if (count($validIds) >= MAX_COMPARE) {
    jsonResponse(['ok' => false, 'count' => count($validIds), 'in_compare' => false, 'items' => $validIds, 'message' => 'Chỉ được so sánh tối đa ' . MAX_COMPARE . ' thiết bị cùng lúc.'], 422);
}

$activeProduct = getOne("SELECT id, name FROM products WHERE id = ? AND status = 'ACTIVE'", [$prodId]);
if (!$activeProduct) {
    jsonResponse(['ok' => false, 'count' => count($validIds), 'in_compare' => false, 'items' => $validIds, 'message' => 'Thiết bị không tồn tại hoặc đã ngừng kinh doanh.'], 404);
}
$validIds[]          = $prodId;
$_SESSION['compare'] = $validIds;
jsonResponse(['ok' => true, 'count' => count($validIds), 'in_compare' => true, 'items' => $validIds, 'message' => 'Đã thêm "' . $activeProduct['name'] . '" vào so sánh (' . count($validIds) . '/' . MAX_COMPARE . ').']);
