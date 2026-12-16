# NÚT "BỎ KHỎI SO SÁNH" (TRANG SO SÁNH)

- **Trang xuất hiện:** Dưới tên mỗi cột sản phẩm trong bảng So sánh (`modules/compare/index.php`).
- **File chứa nút (FE):** `modules/compare/index.php` (dòng 71–75).
- **File xử lý (BE):** `index.php` → `modules/compare/update.php`.
- **Phương thức:** `POST` thuần (PRG).

---

## 1. Luồng hoạt động

```text
Khách bấm "Bỏ khỏi so sánh" ở cột sản phẩm muốn gỡ
  │
  ▼ Trình duyệt gửi POST tới index.php?module=compare&action=update
    Dữ liệu: csrf_token, compare_action=remove, product_id=<ID>
  │
  ▼ index.php -> csrfCheck() -> modules/compare/update.php (dòng 24–29)
    Lọc bỏ $prodId ra khỏi $_SESSION['compare'] -> lưu Flash -> redirect về trang So sánh
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `modules/compare/index.php` (dòng 71–75)

```php
<form method="post" action="<?= e(url('compare', 'update')) ?>" class="d-inline">
    <?= csrfField() ?>
    <input type="hidden" name="compare_action" value="remove">
    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
    <button type="submit" class="btn btn-sm btn-outline-danger">Bỏ khỏi so sánh</button>
</form>
```

### B. Code xử lý tại `modules/compare/update.php` (dòng 24–29)

```php
$current = array_values(array_unique(array_map('intval', $_SESSION['compare'] ?? [])));
if ($act === 'remove') {
    $_SESSION['compare'] = array_values(array_filter($current, fn($id) => $id !== $prodId));
    setFlash('success', 'Đã bỏ thiết bị khỏi danh sách so sánh.');
    redirect($backUrl);
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `compare_action=remove` | Báo cho `update.php` biết hành động là gỡ 1 sản phẩm cụ thể. |
| `array_filter($current, fn($id) => $id !== $prodId)` | Giữ lại tất cả ID **khác** `$prodId` và loại bỏ đúng sản phẩm vừa bấm. |
| `setFlash('success', ...); redirect($backUrl);` | Gắn thông báo và tải lại trang So sánh. |

---

## 3. Kết quả trên màn hình
Cột sản phẩm đó biến mất khỏi bảng so sánh, số đếm trên Navbar giảm đi 1 và hiện thông báo xác nhận.
