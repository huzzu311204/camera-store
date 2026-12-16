# NÚT "XÓA TOÀN BỘ" (TRANG SO SÁNH)

- **Trang xuất hiện:** Góc trên bên phải của Trang So sánh (`modules/compare/index.php`) — chỉ hiện khi đang có ít nhất 1 sản phẩm trong danh sách.
- **File chứa nút (FE):** `modules/compare/index.php` (dòng 41–47).
- **File xử lý (BE):** `index.php` → `modules/compare/update.php`.
- **Phương thức:** `POST` thuần (PRG).

---

## 1. Luồng hoạt động

```text
Khách bấm "Xóa toàn bộ"
  │
  ▼ Trình duyệt gửi POST tới index.php?module=compare&action=update
    Dữ liệu: csrf_token, compare_action=clear
  │
  ▼ index.php -> csrfCheck() -> modules/compare/update.php (dòng 18–22)
    Gán $_SESSION['compare'] = [] -> lưu Flash -> redirectTo('compare', 'index')
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `modules/compare/index.php` (dòng 41–47)

```php
<?php if (!empty($products)): ?>
    <form method="post" action="<?= e(url('compare', 'update')) ?>" class="d-inline">
        <?= csrfField() ?>
        <input type="hidden" name="compare_action" value="clear">
        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Xóa toàn bộ</button>
    </form>
<?php endif; ?>
```

### B. Code xử lý tại `modules/compare/update.php` (dòng 18–22)

```php
if ($act === 'clear') {
    $_SESSION['compare'] = [];
    setFlash('success', 'Đã xóa toàn bộ danh sách so sánh.');
    redirectTo('compare', 'index');
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$_SESSION['compare'] = [];` | Làm rỗng hoàn toàn mảng danh sách so sánh trong Session. |
| `redirectTo('compare', 'index');` | Chuyển hướng quay lại trang So sánh. |

---

## 3. Kết quả trên màn hình
Bảng so sánh biến mất, số đếm trên Navbar về `(0/3)` và hiện thông báo xanh `"Đã xóa toàn bộ danh sách so sánh."`.
