# NÚT "SỬA" & NÚT "THÊM / CẬP NHẬT THƯƠNG HIỆU" (ADMIN — THƯƠNG HIỆU)

- **Trang xuất hiện:** Trang Quản lý Thương hiệu (`modules/brands/list.php`).
- **File chứa nút (FE):** `modules/brands/list.php` (dòng 33–38 và dòng 56).
- **File xử lý (BE):** `index.php` → `modules/brands/save.php`.
- **Phương thức:** Nút "Sửa" dùng `GET` (`?edit=<ID>`); nút "Thêm / Cập nhật thương hiệu" dùng `POST` (PRG).

---

## 1. Luồng hoạt động

```text
[Chế độ Sửa] Bấm "Sửa" -> GET index.php?module=brands&action=list&edit=<ID> -> điền sẵn Tên & Logo vào form trái

[Lưu dữ liệu] Bấm "Thêm thương hiệu / Cập nhật thương hiệu"
  │
  ▼ POST tới index.php?module=brands&action=save (kèm csrf_token, id, name, logo)
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/brands/save.php
  │
  ▼ modules/brands/save.php
    1. Kiểm tra name (1–100 ký tự), logo (<= 255 ký tự)
    2. Kiểm tra trùng tên (SELECT id FROM brands WHERE name = ? AND id <> ?)
    3. INSERT (nếu id = 0) hoặc UPDATE (nếu id > 0) vào bảng brands
    4. setFlash('success') -> redirectTo('brands', 'list')
```

---

## 2. Giải thích từng dòng code (`modules/brands/save.php`, dòng 17–54)

```php
$brandId    = postInt('id');
$name       = post('name');
$logo       = post('logo');
$backParams = $brandId > 0 ? ['edit' => $brandId] : [];

if ($name === '' || textLength($name) > 100) {
    setFlash('error', 'Tên thương hiệu bắt buộc nhập và không quá 100 ký tự.');
    redirectTo('brands', 'list', $backParams);
}
if (textLength($logo) > 255) {
    setFlash('error', 'Tên file logo không được vượt quá 255 ký tự.');
    redirectTo('brands', 'list', $backParams);
}
$duplicate = getOne('SELECT id FROM brands WHERE name = ? AND id <> ?', [$name, $brandId]);
if ($duplicate) {
    setFlash('error', 'Thương hiệu "' . $name . '" đã tồn tại trong hệ thống.');
    redirectTo('brands', 'list', $backParams);
}
if ($brandId > 0) {
    execute('UPDATE brands SET name = ?, logo = ? WHERE id = ?', [$name, $logo !== '' ? $logo : null, $brandId]);
    setFlash('success', 'Đã cập nhật thương hiệu "' . $name . '".');
} else {
    insert('INSERT INTO brands (name, logo) VALUES (?, ?)', [$name, $logo !== '' ? $logo : null]);
    setFlash('success', 'Đã thêm thương hiệu mới "' . $name . '".');
}
redirectTo('brands', 'list');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$backParams = $brandId > 0 ? ['edit' => $brandId] : [];` | Nếu sửa mà gặp lỗi validation, chuyển hướng quay lại đúng form đang sửa (`?edit=ID`). |
| `$logo !== '' ? $logo : null` | Nếu không nhập tên file logo thì lưu `NULL` thay vì chuỗi rỗng `''`. |
| `WHERE name = ? AND id <> ?` | Chống trùng tên thương hiệu nhưng vẫn cho phép lưu khi đang sửa chính thương hiệu đó. |

---

## 3. Tác động Database & Kết quả
- **Database:** `INSERT` hoặc `UPDATE` bảng `brands`.
- **Màn hình:** Bảng danh sách thương hiệu cập nhật ngay theo thứ tự A–Z kèm thông báo Flash xanh.
