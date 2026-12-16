# NÚT "XUẤT / ĐIỀU CHỈNH KHO" & NÚT "GHI NHẬN" TRONG MODAL

- **Trang xuất hiện:** Cột "Thao tác" của từng dòng trong `modules/products/list.php` (icon 2 mũi tên ngược chiều) + Modal `#adjustModal`.
- **File chứa nút (FE):** `modules/products/list.php` (dòng 115 và dòng 127–141).
- **File JS hỗ trợ mở Modal:** `js/admin.js` (dòng 21–30 — chỉ điền sẵn tên & số tồn vào Modal, **không gọi AJAX**).
- **File xử lý (BE):** `index.php` → `modules/products/adjust.php` → `includes/stock.php` (`changeStock()`).
- **Phương thức:** `POST` thuần (PRG) + **Database Transaction & `SELECT ... FOR UPDATE`**.

---

## 1. Luồng hoạt động

```text
[Bước 1] Admin bấm nút mũi tên (.btn-open-adjust) ở dòng sản phẩm muốn xuất/điều chỉnh kho
  │
  ▼ Bootstrap tự mở Modal #adjustModal + js/admin.js (dòng 21–30) điền data-id, data-name, data-qty vào Modal
  │
[Bước 2] Admin chọn Loại giao dịch (EXPORT / ADJUSTMENT_ADD / ADJUSTMENT_SUB), nhập Số lượng + Lý do -> bấm "Ghi nhận"
  │
  ▼ Trình duyệt gửi POST tới index.php?module=products&action=adjust (kèm csrf_token)
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/products/adjust.php
  │
  ▼ modules/products/adjust.php
    1. Kiểm tra quantity (1..100000) và reason (bắt buộc, <= 255 ký tự)
    2. Quy đổi loại giao dịch sang dấu (+/-) cho $delta
    3. Gọi changeStock($productId, $delta, $type, $reason, $userId) trong includes/stock.php:
       - beginTransaction()
       - SELECT id, quantity FROM products WHERE id = ? FOR UPDATE (khóa dòng chống 2 người trừ cùng lúc)
       - Kiểm tra $after = $before + $delta >= 0 (chặn âm kho)
       - UPDATE products SET quantity = ? WHERE id = ?
       - INSERT INTO stock_logs (...) (lưu đủ tồn trước, tồn sau, lý do, người làm)
       - commit() (nếu lỗi -> rollBack())
    4. setFlash('success' hoặc 'error') -> redirectTo('products', 'list')
```

---

## 2. Giải thích từng dòng code

### A. Nút mở Modal & JS điền dữ liệu (`modules/products/list.php` dòng 115 & `js/admin.js` dòng 21–30)

```html
<button type="button" class="btn btn-sm btn-outline-primary btn-open-adjust" data-bs-toggle="modal" data-bs-target="#adjustModal" data-id="<?= (int) $p['id'] ?>" data-name="<?= e($p['name']) ?>" data-qty="<?= (int) $p['quantity'] ?>" title="Xuất / Điều chỉnh kho"><i class="bi bi-arrow-left-right"></i></button>
```

```javascript
var btnAdj = event.target.closest('.btn-open-adjust');
if (btnAdj) {
    var adjId = document.getElementById('adjust-product-id');
    var adjName = document.getElementById('adjust-product-name');
    var adjQty = document.getElementById('adjust-product-qty');
    if (adjId) adjId.value = btnAdj.getAttribute('data-id') || '0';
    if (adjName) adjName.textContent = btnAdj.getAttribute('data-name') || '';
    if (adjQty) adjQty.textContent = btnAdj.getAttribute('data-qty') || '0';
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `data-bs-toggle="modal" data-bs-target="#adjustModal"` | Thuộc tính của Bootstrap 5 tự bật hộp thoại `#adjustModal`. |
| `adjId.value = btnAdj.getAttribute('data-id')` | Đưa ID sản phẩm vào ô `<input type="hidden" name="product_id" id="adjust-product-id">` trong form Modal. |
| `adjName.textContent = ...` | Dùng `textContent` (không dùng `innerHTML`) để hiện tên sản phẩm an toàn, chống XSS. |

### B. Xử lý tại `modules/products/adjust.php` (dòng 11–41)

```php
$productId  = postInt('product_id');
$adjustType = post('adjust_type');
$quantity   = postInt('quantity');
$reason     = post('reason');

if ($productId <= 0 || $quantity < 1 || $quantity > 100000 || $reason === '' || textLength($reason) > 255) {
    setFlash('error', 'Số lượng phải từ 1 đến 100.000 và lý do bắt buộc nhập (<= 255 ký tự).');
    redirectTo('products', 'list');
}

$typeMap = [
    'EXPORT'         => ['EXPORT', -$quantity],
    'ADJUSTMENT_ADD' => ['ADJUSTMENT', $quantity],
    'ADJUSTMENT_SUB' => ['ADJUSTMENT', -$quantity],
];
if (!isset($typeMap[$adjustType])) { setFlash('error', 'Loại giao dịch điều chỉnh kho không hợp lệ.'); redirectTo('products', 'list'); }
[$type, $delta] = $typeMap[$adjustType];

try {
    $newStock = changeStock($productId, $delta, $type, $reason, (int) (currentUser()['id'] ?? 1));
    setFlash('success', "Đã cập nhật tồn kho thành công. Số lượng tồn mới: {$newStock}.");
} catch (Throwable $e) {
    setFlash('error', 'Không thể cập nhật tồn kho: ' . $e->getMessage());
}
redirectTo('products', 'list');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$typeMap = [...]` | Whitelist quy đổi 3 lựa chọn trên form sang đúng kiểu lưu DB (`EXPORT` hoặc `ADJUSTMENT`) và số thay đổi có dấu (`+$quantity` hoặc `-$quantity`). |
| `changeStock($productId, $delta, ...)` | Gọi hàm lõi trong `includes/stock.php` để khóa dòng `FOR UPDATE`, kiểm tra không âm kho, cập nhật `products.quantity` và ghi đồng thời vào `stock_logs`. |
| `catch (Throwable $e)` | Nếu xuất vượt quá số tồn hiện có (VD tồn 2 nhưng đòi xuất 5), `changeStock()` ném lỗi → bắt ở đây và hiện Flash đỏ. |

---

## 3. Tác động Database & Kết quả
- **Database:** `UPDATE products` (cột `quantity`) + `INSERT INTO stock_logs` trong cùng 1 Transaction.
- **Màn hình:** Quay về bảng sản phẩm, hiện thông báo số tồn mới (hoặc báo lỗi nếu không đủ hàng), đồng thời có thêm 1 dòng lịch sử mới bên trang **Lịch sử kho**.
