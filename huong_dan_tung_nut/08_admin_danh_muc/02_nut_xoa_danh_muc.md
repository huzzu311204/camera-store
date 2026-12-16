# NÚT "XÓA" DANH MỤC & NÚT "XÁC NHẬN XÓA" TRONG MODAL

- **Trang xuất hiện:** Bảng danh sách ở `modules/categories/list.php` (dòng 80 và Modal dòng 91–104).
- **File JS hỗ trợ mở Modal:** `js/admin.js` (dòng 12–19).
- **File xử lý (BE):** `index.php` → `modules/categories/delete.php`.
- **Phương thức:** `POST` thuần (PRG).

---

## 1. Luồng hoạt động

```text
Admin bấm "Xóa" -> Modal #deleteModal mở ra (js/admin.js điền data-id, data-name)
  │
Admin bấm "Xác nhận xóa" -> gửi POST tới index.php?module=categories&action=delete
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/categories/delete.php
  │
  ▼ modules/categories/delete.php
    1. Kiểm tra danh mục tồn tại
    2. Đếm số danh mục con (parent_id = ?) -> nếu > 0 thì CHẶN XÓA
    3. Đếm số sản phẩm thuộc danh mục này (category_id = ?) -> nếu > 0 thì CHẶN XÓA
    4. Nếu cả 2 đều = 0 -> DELETE FROM categories WHERE id = ? -> setFlash('success')
```

---

## 2. Giải thích từng dòng code (`modules/categories/delete.php`, dòng 26–43)

```php
$childCount = (int) getValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$categoryId]);
if ($childCount > 0) {
    setFlash('error', "Danh mục \"{$category['name']}\" đang có {$childCount} danh mục con nên không thể xóa.");
    redirectTo('categories', 'list');
}

$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE category_id = ?', [$categoryId]);
if ($productCount > 0) {
    setFlash('error', "Còn {$productCount} sản phẩm thuộc danh mục \"{$category['name']}\" nên không thể xóa.");
    redirectTo('categories', 'list');
}

execute('DELETE FROM categories WHERE id = ?', [$categoryId]);
setFlash('success', 'Đã xóa danh mục "' . $category['name'] . '".');
redirectTo('categories', 'list');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$childCount > 0` | Chặn xóa danh mục cha khi vẫn còn danh mục con trực thuộc. |
| `$productCount > 0` | Chặn xóa danh mục khi vẫn còn sản phẩm đang gắn với nó (tránh lỗi khóa ngoại `ON DELETE RESTRICT` trong MySQL). |
| `execute('DELETE FROM categories WHERE id = ?', [$categoryId]);` | Chỉ xóa khi danh mục đã hoàn toàn rỗng. |

---

## 3. Kết quả trên màn hình
Nếu danh mục còn con hoặc còn sản phẩm → hiện thông báo đỏ nêu rõ số lượng đang ràng buộc; nếu rỗng → xóa khỏi bảng và báo thành công.
