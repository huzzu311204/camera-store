# NÚT "XÓA" THƯƠNG HIỆU & NÚT "XÁC NHẬN XÓA" TRONG MODAL

- **Trang xuất hiện:** Bảng danh sách ở `modules/brands/list.php` (dòng 57 và Modal dòng 68–77).
- **File JS hỗ trợ mở Modal:** `js/admin.js` (dòng 12–19).
- **File xử lý (BE):** `index.php` → `modules/brands/delete.php`.
- **Phương thức:** `POST` thuần (PRG).

---

## 1. Luồng hoạt động

```text
Admin bấm "Xóa" -> Modal #deleteModal hiện lên (js/admin.js điền data-id, data-name)
  │
Admin bấm "Xác nhận xóa" -> gửi POST tới index.php?module=brands&action=delete
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/brands/delete.php
  │
  ▼ modules/brands/delete.php
    1. Tìm thương hiệu theo id (không thấy -> báo lỗi)
    2. Đếm số sản phẩm có brand_id = ? -> nếu > 0 thì CHẶN XÓA
    3. Nếu = 0 -> DELETE FROM brands WHERE id = ? -> setFlash('success') -> redirectTo('brands', 'list')
```

---

## 2. Giải thích từng dòng code (`modules/brands/delete.php`, dòng 17–36)

```php
$brandId = postInt('id');
$brand   = getOne('SELECT id, name FROM brands WHERE id = ?', [$brandId]);
if (!$brand) {
    setFlash('error', 'Không tìm thấy thương hiệu.');
    redirectTo('brands', 'list');
}

$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE brand_id = ?', [$brandId]);
if ($productCount > 0) {
    setFlash('error', "Còn {$productCount} sản phẩm thuộc thương hiệu này nên không thể xóa.");
    redirectTo('brands', 'list');
}

execute('DELETE FROM brands WHERE id = ?', [$brandId]);
setFlash('success', 'Đã xóa thương hiệu "' . $brand['name'] . '".');
redirectTo('brands', 'list');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `SELECT COUNT(*) FROM products WHERE brand_id = ?` | Kiểm tra xem còn sản phẩm nào thuộc hãng này không để bảo toàn dữ liệu sản phẩm. |
| `execute('DELETE FROM brands WHERE id = ?', [$brandId]);` | Chỉ xóa khi hãng không còn sản phẩm nào liên kết. |

---

## 3. Kết quả trên màn hình
Báo lỗi đỏ nếu còn sản phẩm thuộc hãng đó; nếu không còn sản phẩm nào thì xóa khỏi bảng và hiện thông báo xanh.
