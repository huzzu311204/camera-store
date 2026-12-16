# NÚT "XÓA" NHÀ CUNG CẤP & NÚT "XÁC NHẬN XÓA" TRONG MODAL

- **Trang xuất hiện:** Bảng danh sách ở `modules/suppliers/list.php` (dòng 89 và Modal dòng 100–113).
- **File JS hỗ trợ mở Modal:** `js/admin.js` (dòng 12–19).
- **File xử lý (BE):** `index.php` → `modules/suppliers/delete.php`.
- **Phương thức:** `POST` thuần (PRG).

---

## 1. Luồng hoạt động

```text
Admin bấm "Xóa" -> Modal #deleteModal mở ra (js/admin.js điền data-id, data-name)
  │
Admin bấm "Xác nhận xóa" -> gửi POST tới index.php?module=suppliers&action=delete
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/suppliers/delete.php
  │
  ▼ modules/suppliers/delete.php
    1. Kiểm tra nhà cung cấp tồn tại
    2. Đếm $productCount trong products và $receiptCount trong import_receipts
    3. Nếu ($productCount > 0 || $receiptCount > 0) -> CHẶN XÓA và báo rõ số lượng
    4. Nếu cả 2 đều = 0 -> DELETE FROM suppliers WHERE id = ? -> setFlash('success')
```

---

## 2. Giải thích từng dòng code (`modules/suppliers/delete.php`, dòng 26–38)

```php
$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE supplier_id = ?', [$supplierId]);
$receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipts WHERE supplier_id = ?', [$supplierId]);

if ($productCount > 0 || $receiptCount > 0) {
    setFlash('error', "Nhà cung cấp \"{$supplier['name']}\" đang gắn với {$productCount} sản phẩm và {$receiptCount} phiếu nhập nên không thể xóa.");
    redirectTo('suppliers', 'list');
}

execute('DELETE FROM suppliers WHERE id = ?', [$supplierId]);
setFlash('success', 'Đã xóa nhà cung cấp "' . $supplier['name'] . '".');
redirectTo('suppliers', 'list');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `SELECT COUNT(*) FROM products ...` & `import_receipts ...` | Kiểm tra cả 2 bảng đang có khóa ngoại trỏ về `suppliers.id` (`ON DELETE RESTRICT`). |
| `if ($productCount > 0 \|\| $receiptCount > 0)` | Ngăn xóa nhà cung cấp đã có sản phẩm hoặc chứng từ nhập kho để tránh mất lịch sử nguồn gốc hàng hóa. |

---

## 3. Kết quả trên màn hình
Báo lỗi đỏ nêu rõ số SP và số phiếu nhập đang ràng buộc; nếu nhà cung cấp chưa phát sinh dữ liệu nào thì xóa sạch khỏi bảng.
