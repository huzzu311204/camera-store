<?php
/**
 * modules/compare/update.php - XỬ LÝ THÊM / BỎ / XÓA SO SÁNH SẢN PHẨM (POST THUẦN)
 * Nhận : POST compare_action (toggle | remove | clear), product_id
 * Làm  : Cập nhật $_SESSION['compare'] tối đa 3 sản phẩm ACTIVE, lưu Flash message
 * Trả  : Chuyển hướng về trang trước đó (PRG - không dùng AJAX)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirectTo('compare', 'index');
}

$act     = post('compare_action', 'toggle');
$prodId  = postInt('product_id');
$backUrl = $_SERVER['HTTP_REFERER'] ?? url('compare', 'index');

// BƯỚC 1: Xóa toàn bộ danh sách so sánh
if ($act === 'clear') {
    $_SESSION['compare'] = [];
    setFlash('success', 'Đã xóa toàn bộ danh sách so sánh.');
    redirectTo('compare', 'index');
}

// BƯỚC 2: Bỏ 1 sản phẩm khỏi danh sách so sánh
$current = array_values(array_unique(array_map('intval', $_SESSION['compare'] ?? [])));
if ($act === 'remove') {
    $_SESSION['compare'] = array_values(array_filter($current, fn($id) => $id !== $prodId));
    setFlash('success', 'Đã bỏ thiết bị khỏi danh sách so sánh.');
    redirect($backUrl);
}

// BƯỚC 3: Bật / tắt (toggle) 1 sản phẩm trong danh sách so sánh
$validIds = getCompareIds();
if ($prodId <= 0) {
    setFlash('error', 'Mã sản phẩm không hợp lệ.');
    redirect($backUrl);
}

if (in_array($prodId, $validIds, true)) {
    $_SESSION['compare'] = array_values(array_filter($validIds, fn($id) => $id !== $prodId));
    setFlash('success', 'Đã gỡ thiết bị khỏi bảng so sánh.');
    redirect($backUrl);
}

if (count($validIds) >= MAX_COMPARE) {
    setFlash('error', 'Chỉ được so sánh tối đa ' . MAX_COMPARE . ' thiết bị cùng lúc.');
    redirect($backUrl);
}

$activeProduct = getOne("SELECT id, name FROM products WHERE id = ? AND status = 'ACTIVE'", [$prodId]);
if (!$activeProduct) {
    setFlash('error', 'Thiết bị không tồn tại hoặc đã ngừng kinh doanh.');
    redirect($backUrl);
}

$validIds[]          = $prodId;
$_SESSION['compare'] = $validIds;
setFlash('success', 'Đã thêm "' . $activeProduct['name'] . '" vào so sánh (' . count($validIds) . '/' . MAX_COMPARE . ').');
redirect($backUrl);
