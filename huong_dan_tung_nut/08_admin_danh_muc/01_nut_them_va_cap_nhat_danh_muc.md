# NÚT "SỬA" & NÚT "THÊM / CẬP NHẬT DANH MỤC" (ADMIN — DANH MỤC)

- **Trang xuất hiện:** Trang Quản lý Danh mục (`modules/categories/list.php`).
- **File chứa nút (FE):** `modules/categories/list.php` (dòng 36–59 và dòng 79).
- **File xử lý (BE):** `index.php` → `modules/categories/save.php`.
- **Phương thức:** Nút "Sửa" dùng `GET` (`?edit=<ID>`); nút "Thêm / Cập nhật danh mục" dùng `POST` (PRG).

---

## 1. Luồng hoạt động

```text
[Chế độ Sửa] Admin bấm nút "Sửa" ở bảng cột phải
  └─> GET index.php?module=categories&action=list&edit=<ID>
  └─> modules/categories/list.php nạp $editingCat điền sẵn vào form cột trái

[Lưu dữ liệu] Admin điền Tên, Danh mục cha, Mô tả -> bấm "Thêm danh mục / Cập nhật danh mục"
  │
  ▼ POST tới index.php?module=categories&action=save (kèm csrf_token)
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/categories/save.php
  │
  ▼ modules/categories/save.php
    1. Kiểm tra tên (1–120 ký tự), mô tả (<= 255 ký tự) và không trùng tên
    2. Kiểm tra luật cây 2 cấp:
       - Không tự nhận chính nó làm cha
       - Danh mục cha phải là cấp 1 (parent_id IS NULL)
       - Nếu đang sửa danh mục đã có con -> cấm hạ xuống làm cấp 2
    3. INSERT (nếu id = 0) hoặc UPDATE (nếu id > 0) vào bảng categories
    4. setFlash('success') -> redirectTo('categories', 'list')
```

---

## 2. Giải thích từng dòng code (`modules/categories/save.php`, dòng 18–54)

```php
if ($name === '' || textLength($name) > 120 || textLength($description) > 255) {
    setFlash('error', 'Tên danh mục (1-120 ký tự) bắt buộc nhập và mô tả không quá 255 ký tự.');
    redirectTo('categories', 'list', $backParams);
}
if (getOne('SELECT id FROM categories WHERE name = ? AND id <> ?', [$name, $categoryId])) {
    setFlash('error', 'Tên danh mục "' . $name . '" đã tồn tại.');
    redirectTo('categories', 'list', $backParams);
}
if ($parentVal !== null) {
    if ($parentVal === $categoryId) { setFlash('error', 'Danh mục không thể nhận chính nó làm danh mục cha.'); redirectTo('categories', 'list', $backParams); }
    $parentRow = getOne('SELECT id, parent_id FROM categories WHERE id = ?', [$parentVal]);
    if (!$parentRow || $parentRow['parent_id'] !== null) { setFlash('error', 'Danh mục cha phải là danh mục gốc (hệ thống chỉ hỗ trợ tối đa 2 cấp).'); redirectTo('categories', 'list', $backParams); }
    if ($categoryId > 0 && (int) getValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$categoryId]) > 0) {
        setFlash('error', 'Danh mục này đang có danh mục con nên không thể chuyển thành danh mục cấp 2.');
        redirectTo('categories', 'list', $backParams);
    }
}
if ($categoryId > 0) {
    execute('UPDATE categories SET name = ?, parent_id = ?, description = ? WHERE id = ?', [$name, $parentVal, $description ?: null, $categoryId]);
} else {
    insert('INSERT INTO categories (name, parent_id, description) VALUES (?, ?, ?)', [$name, $parentVal, $description ?: null]);
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$parentVal = $parentId > 0 ? $parentId : null;` | Nếu chọn `-- Là danh mục gốc (Cấp 1) --` (`value="0"`) thì lưu `NULL` vào cột `parent_id`. |
| `if ($parentVal === $categoryId)` | Chặn vòng lặp vô hạn (danh mục A làm cha của chính A). |
| `if (!$parentRow \|\| $parentRow['parent_id'] !== null)` | Đảm bảo cha phải là danh mục gốc → không bao giờ sinh ra cây cấp 3. |
| `SELECT COUNT(*) FROM categories WHERE parent_id = ?` | Ngăn không cho 1 danh mục cha đang có con bị biến thành danh mục con của nơi khác. |

---

## 3. Tác động Database & Kết quả
- **Database:** `INSERT` hoặc `UPDATE` bảng `categories`.
- **Màn hình:** Bảng cây danh mục cột phải cập nhật ngay thứ tự cha–con (`— Tên danh mục con`) kèm thông báo xanh.
