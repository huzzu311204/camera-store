# NÚT "LƯU SỬA NHANH" (ICON TÍCH XANH TRÊN BẢNG SẢN PHẨM)

- **Trang xuất hiện:** Cột "Thao tác" của từng dòng trong trang Quản lý Sản phẩm (`modules/products/list.php`).
- **File chứa nút (FE):** `modules/products/list.php` (dòng 98–114).
- **File xử lý (BE):** `index.php` → `modules/products/quick_edit.php`.
- **Phương thức:** `POST` thuần (PRG — dùng thuộc tính HTML5 `form="..."`, **không dùng AJAX**).

---

## 1. Luồng hoạt động

```text
Admin sửa trực tiếp Giá bán / Ngưỡng báo / Trạng thái trên 1 dòng bảng -> bấm nút tích xanh
  │
  ▼ Nhờ thuộc tính HTML5 form="quick-edit-{id}", trình duyệt gom 3 ô input + csrf_token + id
    gửi POST tới index.php?module=products&action=quick_edit
  │
  ▼ index.php -> gọi requireAdmin() + csrfCheck()
  │
  ▼ modules/products/quick_edit.php
    1. Chặn tuyệt đối nếu có trường 'quantity' trong $_POST
    2. Validate id > 0, price >= 0, min_stock >= 0, status thuộc ACTIVE/INACTIVE
    3. Kiểm tra sản phẩm tồn tại trong DB
    4. UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?
    5. setFlash('success', ...) -> redirect($_SERVER['HTTP_REFERER'])
  │
  ▼ Bảng sản phẩm tải lại đúng trang & bộ lọc cũ với giá trị mới, badge tồn kho & màu dòng mới
```

---

## 2. Giải thích từng dòng code

### A. Code gắn form trên từng dòng (`modules/products/list.php`, dòng 98–114)

```php
<?php $formId = 'quick-edit-' . (int) $p['id']; ?>
<td><input type="number" name="price" form="<?= $formId ?>" class="form-control form-control-sm" min="0" step="1000" value="<?= (int) $p['price'] ?>" required></td>
<td class="text-center"><div class="fw-bold"><?= (int) $p['quantity'] ?></div><?= stockBadge($p) ?></td>
<td><input type="number" name="min_stock" form="<?= $formId ?>" class="form-control form-control-sm" min="0" value="<?= (int) $p['min_stock'] ?>" required></td>
<td>
    <select name="status" form="<?= $formId ?>" class="form-select form-select-sm">
        <option value="ACTIVE" <?= $p['status'] === 'ACTIVE' ? 'selected' : '' ?>>Đang bán</option>
        <option value="INACTIVE" <?= $p['status'] === 'INACTIVE' ? 'selected' : '' ?>>Ngừng bán</option>
    </select>
</td>
<td class="text-end text-nowrap">
    <form id="<?= $formId ?>" method="post" action="<?= e(url('products', 'quick_edit')) ?>" class="d-inline">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <button type="submit" class="btn btn-sm btn-outline-success" title="Lưu sửa nhanh"><i class="bi bi-check2"></i></button>
    </form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$formId = 'quick-edit-' . (int) $p['id'];` | Tạo ID form duy nhất cho từng dòng sản phẩm (VD: `quick-edit-5`). |
| `form="<?= $formId ?>"` trên `price`, `min_stock`, `status` | Thuộc tính chuẩn HTML5 cho phép liên kết các ô input nằm ở nhiều `<td>` khác nhau vào chung 1 `<form>` đặt ở cột cuối — hợp chuẩn HTML và không cần JS/AJAX. |

### B. Code xử lý tại `modules/products/quick_edit.php` (dòng 16–41)

```php
if (array_key_exists('quantity', $_POST)) {
    setFlash('error', 'Không được phép sửa trực tiếp số lượng tồn kho qua chức năng sửa nhanh.');
    redirect($backUrl);
}
$productId = postInt('id');
$price     = postInt('price', -1);
$minStock  = postInt('min_stock', -1);
$status    = post('status');

if ($productId <= 0 || $price < 0 || $minStock < 0 || !in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
    setFlash('error', 'Dữ liệu sửa nhanh không hợp lệ (giá bán và ngưỡng tồn phải >= 0).');
    redirect($backUrl);
}
$product = getOne('SELECT id, name FROM products WHERE id = ?', [$productId]);
if (!$product) { setFlash('error', 'Không tìm thấy sản phẩm cần cập nhật.'); redirect($backUrl); }

execute('UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?', [$price, $minStock, $status, $productId]);
setFlash('success', 'Đã cập nhật nhanh sản phẩm "' . $product['name'] . '".');
redirect($backUrl);
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `if (array_key_exists('quantity', $_POST))` | Chặn tuyệt đối nếu ai đó dùng F12 DevTools tự chèn thêm input `quantity` để gian lận tồn kho. |
| `execute('UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?', ...)` | Chỉ cập nhật đúng 3 cột được phép bằng Prepared Statement. |
| `redirect($backUrl);` | Quay lại đúng URL trước đó (`HTTP_REFERER`), giữ nguyên trang và bộ lọc Admin đang xem. |

---

## 3. Tác động Database & Kết quả
- **Database:** `UPDATE` 3 cột `price`, `min_stock`, `status` của bảng `products`.
- **Màn hình:** Hiện thông báo xanh `"Đã cập nhật nhanh sản phẩm..."`, badge trạng thái và màu nền dòng tự động cập nhật theo ngưỡng mới.
