<?php
/**
 * ============================================================
 * modules/brands/save.php - THÊM HOẶC CẬP NHẬT THƯƠNG HIỆU
 * ============================================================
 * Nhận    : POST id, name, logo
 * Làm     : Kiểm tra độ dài, kiểm tra trùng tên và lưu vào bảng brands
 * Trả     : Không có giao diện, xử lý xong chuyển về brands/list (PRG)
 * Bảo mật : Prepared Statements, kiểm tra quyền Admin và CSRF tại index.php
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc dữ liệu từ biểu mẫu
$brandId    = postInt('id');
$name       = post('name');
$logo       = post('logo');
$backParams = $brandId > 0 ? ['edit' => $brandId] : [];

// BƯỚC 2: Kiểm tra độ dài hợp lệ
if ($name === '' || textLength($name) > 100) {
    setFlash('error', 'Tên thương hiệu bắt buộc nhập và không quá 100 ký tự.');
    redirectTo('brands', 'list', $backParams);
}
if (textLength($logo) > 255) {
    setFlash('error', 'Tên file logo không được vượt quá 255 ký tự.');
    redirectTo('brands', 'list', $backParams);
}

// BƯỚC 3: Kiểm tra trùng tên thương hiệu
$duplicate = getOne('SELECT id FROM brands WHERE name = ? AND id <> ?', [$name, $brandId]);
if ($duplicate) {
    setFlash('error', 'Thương hiệu "' . $name . '" đã tồn tại trong hệ thống.');
    redirectTo('brands', 'list', $backParams);
}

// BƯỚC 4: Ghi vào cơ sở dữ liệu (INSERT hoặc UPDATE)
if ($brandId > 0) {
    execute(
        'UPDATE brands SET name = ?, logo = ? WHERE id = ?',
        [$name, $logo !== '' ? $logo : null, $brandId]
    );
    setFlash('success', 'Đã cập nhật thương hiệu "' . $name . '".');
} else {
    insert(
        'INSERT INTO brands (name, logo) VALUES (?, ?)',
        [$name, $logo !== '' ? $logo : null]
    );
    setFlash('success', 'Đã thêm thương hiệu mới "' . $name . '".');
}

redirectTo('brands', 'list');
