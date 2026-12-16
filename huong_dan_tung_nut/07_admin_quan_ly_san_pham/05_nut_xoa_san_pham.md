# NÚT "XÓA" SẢN PHẨM & NÚT "XÁC NHẬN" TRONG MODAL (XÓA MỀM / XÓA CỨNG)

- **Trang xuất hiện:** Cột "Thao tác" của từng dòng trong `modules/products/list.php` (icon thùng rác) + Modal `#deleteModal`.
- **File chứa nút (FE):** `modules/products/list.php` (dòng 117 và dòng 143–152).
- **File JS hỗ trợ mở Modal:** `js/admin.js` (dòng 12–19 — điền `id` và `name` vào Modal).
- **File xử lý (BE):** `index.php` → `modules/products/delete.php`.
- **Phương thức:** `POST` thuần (PRG).

---

## 1. Luồng hoạt động

```text
[Bước 1] Admin bấm nút thùng rác (.btn-open-delete) -> Bootstrap mở #deleteModal + js/admin.js điền ID & tên SP
  │
[Bước 2] Admin bấm "Xác nhận" -> gửi POST tới index.php?module=products&action=delete (kèm csrf_token, id)
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/products/delete.php
  │
  ▼ modules/products/delete.php
    1. Kiểm tra sản phẩm tồn tại trong DB
    2. Đếm $logCount trong stock_logs và $receiptCount trong import_receipt_details
    3. Nếu ($logCount > 0 || $receiptCount > 0):
       -> XÓA MỀM: UPDATE products SET status = 'INACTIVE' WHERE id = ? (giữ nguyên chứng từ kho)
    4. Ngược lại (chưa phát sinh lịch sử nào):
       -> XÓA CỨNG: DELETE FROM products WHERE id = ? + deleteProductImage() xóa file ảnh upload
    5. setFlash() báo rõ đã xóa mềm hay xóa vĩnh viễn -> redirectTo('products', 'list')
```

---

## 2. Giải thích từng dòng code (`modules/products/delete.php`, dòng 20–46)

```php
$productId = postInt('id');
$product   = getOne('SELECT id, code, name, image FROM products WHERE id = ?', [$productId]);
if (!$product) {
    setFlash('error', 'Không tìm thấy sản phẩm cần xóa.');
    redirectTo('products', 'list');
}

$logCount     = (int) getValue('SELECT COUNT(*) FROM stock_logs WHERE product_id = ?', [$productId]);
$receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipt_details WHERE product_id = ?', [$productId]);

if ($logCount > 0 || $receiptCount > 0) {
    execute("UPDATE products SET status = 'INACTIVE' WHERE id = ?", [$productId]);
    setFlash('warning', 'Sản phẩm "' . $product['name'] . '" đã có lịch sử kho (' . $logCount . ' dòng log, ' . $receiptCount . ' phiếu nhập) nên đã được chuyển sang trạng thái "Ngừng kinh doanh" (xóa mềm).');
} else {
    execute('DELETE FROM products WHERE id = ?', [$productId]);
    deleteProductImage($product['image'] ?? '');
    setFlash('success', 'Đã xóa vĩnh viễn sản phẩm "' . $product['name'] . '" vì chưa phát sinh lịch sử kho.');
}
redirectTo('products', 'list');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `SELECT COUNT(*) FROM stock_logs ...` & `import_receipt_details` | Kiểm tra xem sản phẩm đã từng xuất hiện trong lịch sử kho hay phiếu nhập nào chưa. |
| `UPDATE products SET status = 'INACTIVE' WHERE id = ?` | **Xóa mềm**: sản phẩm bị ẩn khỏi phía Khách hàng nhưng dữ liệu chứng từ nhập/xuất cũ vẫn nguyên vẹn, không bị lỗi khóa ngoại. |
| `DELETE FROM products WHERE id = ?` | **Xóa cứng**: xóa hẳn sản phẩm (và MySQL tự xóa luôn các dòng thông số ở `product_specs` nhờ `ON DELETE CASCADE`). |
| `deleteProductImage($product['image'] ?? '')` | Chỉ xóa file ảnh nằm trong `uploads/products/` (không bao giờ xóa nhầm ảnh mẫu trong `images/products/`). |

---

## 3. Kết quả trên màn hình
Trang tải lại với thông báo vàng (nếu xóa mềm → trạng thái đổi sang "Ngừng bán") hoặc thông báo xanh (nếu xóa vĩnh viễn → dòng sản phẩm biến mất khỏi bảng).
