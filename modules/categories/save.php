<?php
/**
 * modules/categories/save.php - THÊM HOẶC CẬP NHẬT DANH MỤC
 * Nhận : POST id, name, parent_id, description
 * Làm  : Kiểm tra độ dài, trùng tên, chặn vòng lặp cha-con và chặn quá 2 cấp
 * Trả  : Không có giao diện, xử lý xong chuyển về categories/list (PRG)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Đọc dữ liệu từ form gửi lên và kiểm tra độ dài
$categoryId  = postInt('id');
$name        = post('name');
$parentId    = postInt('parent_id');
$description = post('description');
$parentVal   = $parentId > 0 ? $parentId : null;
$backParams  = $categoryId > 0 ? ['edit' => $categoryId] : [];

if ($name === '' || textLength($name) > 120 || textLength($description) > 255) {
    setFlash('error', 'Tên danh mục (1-120 ký tự) bắt buộc nhập và mô tả không quá 255 ký tự.');
    redirectTo('categories', 'list', $backParams);
}

// BƯỚC 2: Kiểm tra trùng tên danh mục
if (getOne('SELECT id FROM categories WHERE name = ? AND id <> ?', [$name, $categoryId])) {
    setFlash('error', 'Tên danh mục "' . $name . '" đã tồn tại.');
    redirectTo('categories', 'list', $backParams);
}

// BƯỚC 3: Kiểm tra quy tắc cây 2 cấp và chống vòng lặp cha - con
if ($parentVal !== null) {
    if ($parentVal === $categoryId) {
        setFlash('error', 'Danh mục không thể nhận chính nó làm danh mục cha.');
        redirectTo('categories', 'list', $backParams);
    }
    $parentRow = getOne('SELECT id, parent_id FROM categories WHERE id = ?', [$parentVal]);
    if (!$parentRow || $parentRow['parent_id'] !== null) {
        setFlash('error', 'Danh mục cha phải là danh mục gốc (hệ thống chỉ hỗ trợ tối đa 2 cấp).');
        redirectTo('categories', 'list', $backParams);
    }
    if ($categoryId > 0 && (int) getValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$categoryId]) > 0) {
        setFlash('error', 'Danh mục này đang có danh mục con nên không thể chuyển thành danh mục cấp 2.');
        redirectTo('categories', 'list', $backParams);
    }
}

// BƯỚC 4: Lưu vào CSDL (INSERT nếu thêm mới, UPDATE nếu sửa)
if ($categoryId > 0) {
    execute('UPDATE categories SET name = ?, parent_id = ?, description = ? WHERE id = ?', [$name, $parentVal, $description ?: null, $categoryId]);
    setFlash('success', 'Đã cập nhật danh mục "' . $name . '".');
} else {
    insert('INSERT INTO categories (name, parent_id, description) VALUES (?, ?, ?)', [$name, $parentVal, $description ?: null]);
    setFlash('success', 'Đã thêm danh mục mới "' . $name . '".');
}
redirectTo('categories', 'list');
