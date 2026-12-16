# NÚT "SỬA" & NÚT "THÊM / CẬP NHẬT NHÀ CUNG CẤP" (ADMIN — NHÀ CUNG CẤP)

- **Trang xuất hiện:** Trang Quản lý Nhà cung cấp (`modules/suppliers/list.php`).
- **File chứa nút (FE):** `modules/suppliers/list.php` (dòng 39–59 và dòng 88).
- **File xử lý (BE):** `index.php` → `modules/suppliers/save.php`.
- **Phương thức:** Nút "Sửa" dùng `GET` (`?edit=<ID>`); nút "Thêm / Cập nhật nhà cung cấp" dùng `POST` (PRG).

---

## 1. Luồng hoạt động

```text
[Chế độ Sửa] Bấm "Sửa" -> GET index.php?module=suppliers&action=list&edit=<ID> -> điền sẵn dữ liệu vào form trái

[Lưu dữ liệu] Bấm "Thêm nhà cung cấp / Cập nhật nhà cung cấp"
  │
  ▼ POST tới index.php?module=suppliers&action=save (kèm csrf_token, id, name, phone, email, address)
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/suppliers/save.php
  │
  ▼ modules/suppliers/save.php
    1. Kiểm tra độ dài tên (1–150), địa chỉ (<= 255)
    2. Kiểm tra SĐT Việt Nam qua isPhone($phone) (bắt đầu bằng 0, 10–11 chữ số)
    3. Nếu có nhập email -> kiểm tra qua isEmail($email) và <= 100 ký tự
    4. Kiểm tra trùng tên nhà cung cấp (WHERE name = ? AND id <> ?)
    5. INSERT hoặc UPDATE bảng suppliers -> setFlash('success') -> redirectTo('suppliers', 'list')
```

---

## 2. Giải thích từng dòng code (`modules/suppliers/save.php`, dòng 18–45)

```php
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
if (getOne('SELECT id FROM suppliers WHERE name = ? AND id <> ?', [$name, $supplierId])) {
    setFlash('error', 'Nhà cung cấp "' . $name . '" đã tồn tại trong hệ thống.');
    redirectTo('suppliers', 'list', $backParams);
}
if ($supplierId > 0) {
    execute('UPDATE suppliers SET name = ?, phone = ?, email = ?, address = ? WHERE id = ?', [$name, $phone, $email ?: null, $address ?: null, $supplierId]);
} else {
    insert('INSERT INTO suppliers (name, phone, email, address) VALUES (?, ?, ?, ?)', [$name, $phone, $email ?: null, $address ?: null]);
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `isPhone($phone)` | Hàm trong `includes/functions.php` dùng regex `/^0\d{9,10}$/` kiểm tra chuẩn số điện thoại Việt Nam. |
| `isEmail($email)` | Dùng `filter_var($email, FILTER_VALIDATE_EMAIL)` kiểm tra định dạng email hợp lệ. |
| `$email ?: null` | Nếu để trống email hoặc địa chỉ thì lưu `NULL` vào MySQL. |

---

## 3. Tác động Database & Kết quả
- **Database:** `INSERT` hoặc `UPDATE` bảng `suppliers`.
- **Màn hình:** Bảng nhà cung cấp cập nhật ngay kèm số sản phẩm (`SP`) và số phiếu nhập (`PN`) liên quan.
