# NÚT "THÊM VÀO SO SÁNH / ĐÃ CHỌN SO SÁNH" (TRANG CHI TIẾT SẢN PHẨM)

- **Trang xuất hiện:** Trang Chi tiết sản phẩm (`modules/catalog/detail.php`).
- **File chứa nút (FE):** `modules/catalog/detail.php` (dòng 33–34, 99–106).
- **File xử lý (BE):** `index.php` → `modules/compare/update.php`.
- **Phương thức:** `POST` thuần (PRG — dùng chung endpoint `compare/update.php` với nút trên thẻ sản phẩm).

---

## 1. Luồng hoạt động

```text
Khách bấm "Thêm vào so sánh" (hoặc "Đã chọn so sánh") trên trang Chi tiết
  │
  ▼ Trình duyệt gửi POST tới index.php?module=compare&action=update
    Dữ liệu: csrf_token, compare_action=toggle, product_id=<ID sản phẩm đang xem>
  │
  ▼ index.php -> csrfCheck() -> modules/compare/update.php
    Thêm hoặc gỡ $productId trong $_SESSION['compare'] (tối đa 3 SP)
  │
  ▼ redirect($_SERVER['HTTP_REFERER']) -> quay lại đúng trang chi tiết sản phẩm đó kèm Flash message
```

---

## 2. Giải thích từng dòng code (`modules/catalog/detail.php`, dòng 33–34 & 99–106)

```php
$compareIds = getCompareIds();
$inCompare  = in_array($productId, $compareIds, true);
...
<form method="post" action="<?= e(url('compare', 'update')) ?>" class="d-inline">
    <?= csrfField() ?>
    <input type="hidden" name="compare_action" value="toggle">
    <input type="hidden" name="product_id" value="<?= $productId ?>">
    <button type="submit" class="btn <?= $inCompare ? 'btn-primary' : 'btn-outline-primary' ?>">
        <i class="bi bi-layout-three-columns me-1"></i><?= $inCompare ? 'Đã chọn so sánh' : 'Thêm vào so sánh' ?>
    </button>
</form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$inCompare = in_array($productId, $compareIds, true);` | Kiểm tra sản phẩm đang xem đã nằm trong danh sách so sánh chưa. |
| `<form method="post" action="<?= e(url('compare', 'update')) ?>">` | Gửi POST tới `modules/compare/update.php` kèm `csrfField()`. |
| `compare_action=toggle` & `product_id=<?= $productId ?>` | Bật/tắt sản phẩm hiện tại trong `$_SESSION['compare']`. |

---

## 3. Kết quả trên màn hình
Trang chi tiết tải lại, nút đổi giữa viền xanh (`Thêm vào so sánh`) và nền xanh đậm (`Đã chọn so sánh`), hiện Flash message và cập nhật số lượng trên Navbar.
