<?php
/**
 * modules/suppliers/save.php - THÊM HOẶC CẬP NHẬT NHÀ CUNG CẤP
 * Nhận : POST id, name, phone, email, address
 * Làm  : Kiểm tra độ dài, SĐT Việt Nam, email, trùng tên và ghi vào bảng suppliers
 * Trả  : Không có giao diện, xử lý xong chuyển về suppliers/list (PRG)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Đọc dữ liệu từ biểu mẫu và kiểm tra định dạng
$supplierId = postInt('id');
$name       = post('name');
$phone      = post('phone');
$email      = post('email');
$address    = post('address');
$backParams = $supplierId > 0 ? ['edit' => $supplierId] : [];

if ($name === '' || textLength($name) > 150 || textLength($address) > 255) {
    setFlash('error', 'Tên nhà cung cấp (1-150 ký tự) bắt buộc nhập và địa chỉ tối đa 255 ký tự.');
    redirectTo('suppliers', 'list', $backParams);
}
if (!isPhone($phone)) {
    setFlash('error', 'Số điện thoại không hợp lệ (bắt đầu bằng số 0 và gồm 10-11 chữ số).');
    redirectTo('suppliers', 'list', $backParams);
}
if ($email !== '' && (!isEmail($email) || textLength($email) > 100)) {
    setFlash('error', 'Địa chỉ email không đúng định dạng hoặc vượt quá 100 ký tự.');
    redirectTo('suppliers', 'list', $backParams);
}

// BƯỚC 2: Kiểm tra trùng tên nhà cung cấp
if (getOne('SELECT id FROM suppliers WHERE name = ? AND id <> ?', [$name, $supplierId])) {
    setFlash('error', 'Nhà cung cấp "' . $name . '" đã tồn tại trong hệ thống.');
    redirectTo('suppliers', 'list', $backParams);
}

// BƯỚC 3: Ghi vào CSDL (INSERT hoặc UPDATE)
if ($supplierId > 0) {
    execute('UPDATE suppliers SET name = ?, phone = ?, email = ?, address = ? WHERE id = ?', [$name, $phone, $email ?: null, $address ?: null, $supplierId]);
    setFlash('success', 'Đã cập nhật nhà cung cấp "' . $name . '".');
} else {
    insert('INSERT INTO suppliers (name, phone, email, address) VALUES (?, ?, ?, ?)', [$name, $phone, $email ?: null, $address ?: null]);
    setFlash('success', 'Đã thêm nhà cung cấp mới "' . $name . '".');
}
redirectTo('suppliers', 'list');
