# NÚT "LỌC" & "LỌC NHANH: SẮP HẾT / HẾT HÀNG" (ADMIN — QUẢN LÝ SẢN PHẨM)

- **Trang xuất hiện:** Trang Quản lý Sản phẩm (`modules/products/list.php`).
- **File chứa nút (FE):** `modules/products/list.php` (dòng 26, 32–81).
- **File xử lý (BE):** `index.php` → `modules/products/list.php` → `includes/functions.php` (`findProducts`).
- **Phương thức:** `GET` truyền thống (không dùng AJAX).

---

## 1. Luồng hoạt động

```text
Admin chọn bộ lọc (Từ khóa, Danh mục, Hãng, Tình trạng tồn, Trạng thái, Sắp xếp) và bấm "Lọc"
(hoặc bấm nút "Lọc nhanh: Sắp hết / Hết hàng")
  │
  ▼ Trình duyệt gửi GET:
    index.php?module=products&action=list&q=...&category_id=...&stock=alert&status=...&sort=...
  │
  ▼ index.php -> gọi requireAdmin() -> require modules/products/list.php
  │
  ▼ modules/products/list.php (dòng 11–12)
    Đọc 6 bộ lọc vào mảng $filters -> gọi findProducts($filters, false, getInt('page', 1), PER_PAGE_ADMIN)
    ($isShop = false -> hiển thị cả sản phẩm ACTIVE lẫn INACTIVE, mỗi trang 10 dòng)
  │
  ▼ MySQL trả danh sách khớp -> vẽ bảng HTML (dòng hết hàng tô đỏ table-danger, sắp hết tô vàng table-warning)
```

---

## 2. Giải thích từng dòng code

### A. Nút Lọc nhanh & Form lọc (`modules/products/list.php`, dòng 26 & 32–81)

```php
<a href="<?= e(url('products', 'list', ['stock' => 'alert'])) ?>" class="btn btn-outline-primary btn-sm">Lọc nhanh: Sắp hết / Hết hàng</a>
...
<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card bg-white shadow-sm p-3 mb-4">
    <input type="hidden" name="module" value="products"><input type="hidden" name="action" value="list">
    ...
    <button type="submit" class="btn btn-primary btn-sm px-3">Lọc</button>
</form>
```

### B. Xử lý lọc (`modules/products/list.php`, dòng 11–12 & 90–91)

```php
$filters  = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_id' => getInt('brand_id'), 'stock' => get('stock'), 'status' => get('status'), 'sort' => get('sort', 'newest')];
$result   = findProducts($filters, false, getInt('page', 1), PER_PAGE_ADMIN);
...
$info     = stockInfo((int) $p['quantity'], (int) $p['min_stock'], (string) $p['status']);
$rowClass = $info['code'] === 'OUT' ? 'table-danger' : ($info['code'] === 'LOW' ? 'table-warning' : '');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `url('products', 'list', ['stock' => 'alert'])` | Sinh link lọc sẵn `stock=alert` — trong `applyPriceAndStockWhere()` tương ứng câu SQL: `p.status = 'ACTIVE' AND (p.quantity = 0 OR (p.min_stock > 0 AND p.quantity <= p.min_stock))`. |
| `findProducts($filters, false, ..., PER_PAGE_ADMIN)` | Tham số `false` cho phép Admin xem cả sản phẩm `INACTIVE` (đã ngừng kinh doanh). |
| `$rowClass = ...` | Tự tô nền đỏ cho sản phẩm hết hàng (`OUT`), nền vàng cho sản phẩm sắp hết (`LOW`). |

---

## 3. Kết quả trên màn hình
Bảng sản phẩm chỉ hiển thị các dòng khớp điều kiện lọc, giữ nguyên giá trị trên thanh lọc và cập nhật dòng "Tổng cộng X sản phẩm theo bộ lọc hiện tại".
