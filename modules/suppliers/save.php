<?php
/**
 * ============================================================
 * modules/suppliers/save.php - THÊM HOẶC CẬP NHẬT NHÀ CUNG CẤP
 * ============================================================
 * Nhận    : POST id, name, phone, email, address
 * Làm     : Kiểm tra độ dài, định dạng SĐT Việt Nam (10-11 số bắt đầu bằng 0),
 *           định dạng email, kiểm tra trùng tên và ghi vào bảng suppliers
 * Trả     : Không có giao diện, xử lý xong chuyển về suppliers/list (PRG)
 * Bảo mật : Prepared Statements, kiểm tra quyền Admin và CSRF ở index.php
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc dữ liệu từ biểu mẫu
$supplierId = postInt('id');
$name       = post('name');
$phone      = post('phone');
$email      = post('email');
$address    = post('address');
$backParams = $supplierId > 0 ? ['edit' => $supplierId] : [];

// BƯỚC 2: Kiểm tra độ dài tên, SĐT Việt Nam, Email và Địa chỉ
if ($name === '' || textLength($name) > 150) {
    setFlash('error', 'Tên nhà cung cấp bắt buộc nhập và không quá 150 ký tự.');
    redirectTo('suppliers', 'list', $backParams);
}
if (!isPhone($phone)) {
    setFlash('error', 'Số điện thoại không hợp lệ (phải bắt đầu bằng số 0 và gồm 10 hoặc 11 chữ số).');
    redirectTo('suppliers', 'list', $backParams);
}
if ($email !== '' && (!isEmail($email) || textLength($email) > 100)) {
    setFlash('error', 'Địa chỉ email không đúng định dạng hoặc vượt quá 100 ký tự.');
    redirectTo('suppliers', 'list', $backParams);
}
if (textLength($address) > 255) {
    setFlash('error', 'Địa chỉ không được vượt quá 255 ký tự.');
    redirectTo('suppliers', 'list', $backParams);
}

// BƯỚC 3: Kiểm tra trùng tên nhà cung cấp
$duplicate = getOne('SELECT id FROM suppliers WHERE name = ? AND id <> ?', [$name, $supplierId]);
if ($duplicate) {
    setFlash('error', 'Nhà cung cấp "' . $name . '" đã tồn tại trong hệ thống.');
    redirectTo('suppliers', 'list', $backParams);
}

// BƯỚC 4: Ghi vào CSDL (INSERT hoặc UPDATE)
if ($supplierId > 0) {
    execute(
        'UPDATE suppliers SET name = ?, phone = ?, email = ?, address = ? WHERE id = ?',
        [$name, $phone, $email !== '' ? $email : null, $address !== '' ? $address : null, $supplierId]
    );
    setFlash('success', 'Đã cập nhật nhà cung cấp "' . $name . '".');
} else {
    insert(
        'INSERT INTO suppliers (name, phone, email, address) VALUES (?, ?, ?, ?)',
        [$name, $phone, $email !== '' ? $email : null, $address !== '' ? $address : null]
    );
    setFlash('success', 'Đã thêm nhà cung cấp mới "' . $name . '".');
}

redirectTo('suppliers', 'list');
