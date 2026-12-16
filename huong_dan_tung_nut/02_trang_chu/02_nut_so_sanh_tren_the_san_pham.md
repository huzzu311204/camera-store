# NÚT "SO SÁNH / ĐÃ CHỌN" TRÊN THẺ SẢN PHẨM

- **Trang xuất hiện:** Trang chủ (`home/index.php`), Trang Danh mục (`catalog/list.php`), và phần Gợi ý của Trang Chi tiết (`catalog/detail.php`) — tất cả đều dùng chung file `templates/product_card.php`.
- **File chứa nút (FE):** `templates/product_card.php` (dòng 10–11, 38–45).
- **File xử lý (BE):** `index.php` → `modules/compare/update.php`.
- **Phương thức:** `POST` thuần (PRG — không dùng AJAX).

---

## 1. Luồng hoạt động

```text
Khách bấm nút "So sánh" (hoặc "Đã chọn") trên thẻ 1 sản phẩm
  │
  ▼ Trình duyệt gửi POST tới index.php?module=compare&action=update
    Dữ liệu: csrf_token, compare_action=toggle, product_id=<ID>
  │
  ▼ index.php -> gọi csrfCheck() kiểm tra mã bảo mật
  │
  ▼ modules/compare/update.php
    1. Lấy danh sách ID đang so sánh từ getCompareIds() ($_SESSION['compare'])
    2. Nếu ID đã có trong danh sách -> gỡ ra
    3. Nếu chưa có:
       - Nếu đã đủ 3 sản phẩm (MAX_COMPARE) -> báo lỗi Flash
       - Kiểm tra DB sản phẩm có tồn tại & status = 'ACTIVE' không
       - Thêm ID vào $_SESSION['compare'] -> lưu Flash thành công
    4. redirect($_SERVER['HTTP_REFERER']) quay lại đúng trang vừa bấm
  │
  ▼ Trình duyệt tải lại trang:
    - Nút đổi giữa "So sánh" (viền xám) và "Đã chọn" (nền xanh)
    - Số đếm "So sánh (x/3)" trên Navbar tự cập nhật
    - Hiện hộp thông báo Flash ở đầu trang
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `templates/product_card.php` (dòng 10–11 & 38–45)

```php
$compareIds = $compareIds ?? getCompareIds();
$inCompare  = in_array((int) $product['id'], $compareIds, true);
...
<form method="post" action="<?= e(url('compare', 'update')) ?>" class="d-inline">
    <?= csrfField() ?>
    <input type="hidden" name="compare_action" value="toggle">
    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
    <button type="submit" class="btn btn-sm <?= $inCompare ? 'btn-primary' : 'btn-outline-secondary' ?>">
        <i class="bi bi-layout-three-columns"></i> <?= $inCompare ? 'Đã chọn' : 'So sánh' ?>
    </button>
</form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$inCompare = in_array((int) $product['id'], $compareIds, true);` | Kiểm tra sản phẩm hiện tại đã nằm trong danh sách so sánh chưa (`true` = so sánh nghiêm ngặt cả kiểu `int`). |
| `<form method="post" action="<?= e(url('compare', 'update')) ?>">` | Gửi form POST tới `modules/compare/update.php`. |
| `<input type="hidden" name="compare_action" value="toggle">` | Báo cho server biết đây là thao tác bật/tắt (chưa có thì thêm, có rồi thì bỏ). |
| `<input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">` | Gửi kèm ID sản phẩm cần so sánh. |
| `<?= $inCompare ? 'btn-primary' : 'btn-outline-secondary' ?>` | Nếu đã chọn thì tô màu xanh dương và đổi chữ thành `"Đã chọn"`. |

### B. Code xử lý tại `modules/compare/update.php` (dòng 31–59)

```php
$validIds = getCompareIds();
if ($prodId <= 0) {
    setFlash('error', 'Mã sản phẩm không hợp lệ.');
    redirect($backUrl);
}
if (in_array($prodId, $validIds, true)) {
    $_SESSION['compare'] = array_values(array_filter($validIds, fn($id) => $id !== $prodId));
    setFlash('success', 'Đã gỡ thiết bị khỏi bảng so sánh.');
    redirect($backUrl);
}
if (count($validIds) >= MAX_COMPARE) {
    setFlash('error', 'Chỉ được so sánh tối đa ' . MAX_COMPARE . ' thiết bị cùng lúc.');
    redirect($backUrl);
}
$activeProduct = getOne("SELECT id, name FROM products WHERE id = ? AND status = 'ACTIVE'", [$prodId]);
if (!$activeProduct) {
    setFlash('error', 'Thiết bị không tồn tại hoặc đã ngừng kinh doanh.');
    redirect($backUrl);
}
$validIds[]          = $prodId;
$_SESSION['compare'] = $validIds;
setFlash('success', 'Đã thêm "' . $activeProduct['name'] . '" vào so sánh (' . count($validIds) . '/' . MAX_COMPARE . ').');
redirect($backUrl);
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$validIds = getCompareIds();` | Lấy danh sách ID đang so sánh đã lọc sạch các sản phẩm không còn `ACTIVE`. |
| `if (in_array($prodId, $validIds, true))` | Nếu đã có trong danh sách thì dùng `array_filter()` loại bỏ nó ra rồi `array_values()` đánh lại chỉ số mảng. |
| `if (count($validIds) >= MAX_COMPARE)` | Chặn nếu đã chọn đủ 3 sản phẩm (`MAX_COMPARE = 3` trong `config.php`). |
| `getOne("SELECT id, name FROM products WHERE id = ? AND status = 'ACTIVE'", [$prodId])` | Xác minh trong MySQL sản phẩm có thật và đang kinh doanh. |
| `$validIds[] = $prodId; $_SESSION['compare'] = $validIds;` | Lưu ID mới vào Session và chuyển hướng về `$backUrl` (`HTTP_REFERER`). |

---

## 3. Tác động Database & Kết quả
- **Database:** Chỉ đọc (`SELECT`) bảng `products` để kiểm tra sản phẩm hợp lệ; danh sách so sánh lưu trong `$_SESSION['compare']`.
- **Màn hình:** Trang tải lại đúng vị trí cũ, hiện Flash message, nút đổi trạng thái và số đếm trên Navbar tăng/giảm tương ứng.
