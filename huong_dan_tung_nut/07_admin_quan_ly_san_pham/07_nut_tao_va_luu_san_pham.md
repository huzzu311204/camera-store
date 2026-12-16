# NÚT "TẠO SẢN PHẨM MỚI / LƯU CẬP NHẬT THIẾT BỊ" (FORM SẢN PHẨM)

- **Trang xuất hiện:** Trang Thêm / Sửa sản phẩm (`modules/products/form.php`).
- **File chứa nút (FE):** `modules/products/form.php` (dòng 35 và dòng 119).
- **File xử lý (BE):** `index.php` → `modules/products/save.php` → `includes/functions.php` (`saveProductImage`, `deleteProductImage`) + `includes/stock.php` (`changeStock`).
- **Phương thức:** `POST` với `enctype="multipart/form-data"` (PRG + Transaction).

---

## 1. Luồng hoạt động

```text
Admin điền thông tin sản phẩm, thông số kỹ thuật, chọn ảnh (nếu có) -> bấm "Tạo sản phẩm mới / Lưu cập nhật"
  │
  ▼ Trình duyệt gửi POST multipart/form-data tới index.php?module=products&action=save
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/products/save.php
  │
  ▼ modules/products/save.php
    1. Validate độ dài SKU/Tên, giá/ngưỡng/tồn đầu kỳ >= 0, kiểm tra danh mục/NCC/hãng tồn tại
    2. Kiểm tra trùng mã SKU trong DB (SELECT id FROM products WHERE code = ? AND id <> ?)
    3. Nếu có upload file ảnh mới -> gọi saveProductImage($_FILES['image']) (check <= 2MB, MIME thật)
    4. Mở Transaction ($pdo->beginTransaction()):
       - Nếu Sửa ($productId > 0): UPDATE products + DELETE thông số cũ ở product_specs
       - Nếu Thêm mới: INSERT INTO products (quantity = 0); nếu initial_quantity > 0 -> gọi changeStock() ghi "Tồn đầu kỳ"
       - Lặp mảng spec_name[] / spec_value[] -> INSERT vào product_specs
       - commit() -> nếu có ảnh mới thì xóa ảnh cũ
       - Nếu lỗi -> rollBack() + xóa ảnh mới upload (không để file rác)
    5. setFlash('success') -> redirectTo('products', 'list')
```

---

## 2. Giải thích từng dòng code (`modules/products/save.php`, dòng 11–96)

```php
$productId = postInt('id');
$code      = strtoupper(post('code'));
...
if (getOne('SELECT id FROM products WHERE code = ? AND id <> ?', [$code, $productId])) {
    setFlash('error', 'Mã SKU "' . $code . '" đã tồn tại ở một sản phẩm khác.');
    redirectTo('products', 'form', $backParams);
}

$oldProduct   = $productId > 0 ? getOne('SELECT * FROM products WHERE id = ?', [$productId]) : null;
$newImagePath = null;
if (!empty($_FILES['image']['name'])) {
    try { $newImagePath = saveProductImage($_FILES['image']); }
    catch (Throwable $e) { setFlash('error', $e->getMessage()); redirectTo('products', 'form', $backParams); }
}
$finalImage = $newImagePath ?? ($oldProduct['image'] ?? null);

global $pdo;
$pdo->beginTransaction();
try {
    $brandVal = $brandId > 0 ? $brandId : null;
    if ($productId > 0) {
        execute('UPDATE products SET category_id=?, supplier_id=?, brand_id=?, code=?, name=?, price=?, min_stock=?, description=?, image=?, status=? WHERE id=?', [...]);
        execute('DELETE FROM product_specs WHERE product_id = ?', [$productId]);
    } else {
        $productId = insert('INSERT INTO products (..., quantity, ...) VALUES (..., 0, ...)', [...]);
        if ($initialQty > 0) {
            changeStock($productId, $initialQty, 'ADJUSTMENT', 'Tồn đầu kỳ', (int) (currentUser()['id'] ?? 1));
        }
    }
    foreach ($specNames as $idx => $sName) {
        ... insert('INSERT INTO product_specs (product_id, spec_name, spec_value) VALUES (?, ?, ?)', [$productId, $sName, $sVal]);
    }
    $pdo->commit();
    if ($newImagePath && !empty($oldProduct['image'])) { deleteProductImage($oldProduct['image']); }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    if ($newImagePath) { deleteProductImage($newImagePath); }
    setFlash('error', 'Không thể lưu sản phẩm: ' . $e->getMessage());
    redirectTo('products', 'form', $backParams);
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$code = strtoupper(post('code'));` | Chuẩn hóa mã SKU thành chữ IN HOA trước khi kiểm tra và lưu. |
| `WHERE code = ? AND id <> ?` | Khi sửa, bỏ qua chính sản phẩm đang sửa để không tự báo trùng với chính mình. |
| `INSERT INTO products (..., quantity, ...) VALUES (..., 0, ...)` | Luôn tạo sản phẩm với tồn kho ban đầu = `0`, sau đó nếu Admin nhập tồn đầu kỳ > 0 thì gọi `changeStock()` để ghi đúng log `"Tồn đầu kỳ"` vào `stock_logs`. |
| `if ($newImagePath) { deleteProductImage($newImagePath); }` trong `catch` | Nếu lưu DB thất bại, xóa luôn file ảnh vừa upload lên ổ cứng để tránh sinh file rác. |

---

## 3. Tác động Database & Kết quả
- **Database:** `INSERT`/`UPDATE` bảng `products`, cập nhật bảng `product_specs`, và `INSERT` bảng `stock_logs` (nếu thêm mới có tồn đầu kỳ > 0).
- **Màn hình:** Nếu hợp lệ → chuyển về danh sách sản phẩm kèm thông báo xanh; nếu trùng SKU / ảnh lỗi → quay lại form báo lỗi đỏ.
