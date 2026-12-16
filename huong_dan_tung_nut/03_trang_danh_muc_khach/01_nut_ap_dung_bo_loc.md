# NÚT "ÁP DỤNG BỘ LỌC" (TRANG DANH MỤC KHÁCH HÀNG)

- **Trang xuất hiện:** Trang Danh mục sản phẩm (`modules/catalog/list.php`).
- **File chứa nút (FE):** `modules/catalog/list.php` (dòng 30–85).
- **File xử lý (BE):** `index.php` → `modules/catalog/list.php` → `includes/functions.php` (`findProducts`, `buildProductWhere`, `applyPriceAndStockWhere`, `attachSpecs`).
- **Phương thức:** `GET` truyền thống (không dùng AJAX).

---

## 1. Luồng hoạt động

```text
Khách chọn điều kiện lọc (Từ khóa, Danh mục, nhiều Thương hiệu, Giá từ-đến, Tồn kho, Sắp xếp)
và bấm "Áp dụng bộ lọc"
  │
  ▼ Trình duyệt gửi GET:
    index.php?module=catalog&action=list&page=1&q=...&category_id=...&brand_ids[]=1&price_min=...&sort=price_asc
  │
  ▼ index.php -> require modules/catalog/list.php
  │
  ▼ modules/catalog/list.php (dòng 11–16)
    Gom toàn bộ tham số $_GET vào mảng $filterParams -> gọi findProducts($filterParams, true, $page, 9)
  │
  ▼ includes/functions.php
    1. buildProductWhere(): luôn ép p.status = 'ACTIVE', ghép LIKE, cây danh mục cha-con, brand_id IN (...)
    2. applyPriceAndStockWhere(): tự đảo nếu price_min > price_max, ghép điều kiện tồn kho
    3. SELECT COUNT(*) -> paginate() -> SELECT ... ORDER BY ... LIMIT 9 OFFSET ...
    4. attachSpecs(): 1 câu SELECT IN (...) gắn 3 thông số đầu cho mỗi SP
  │
  ▼ templates/product_grid.php hiển thị lưới kết quả & thanh phân trang mới
```

---

## 2. Giải thích từng dòng code

### A. Form & Nút bấm tại `modules/catalog/list.php` (dòng 30–85)

```php
<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" id="catalog-filter-form" class="card bg-white shadow-sm p-3">
    <input type="hidden" name="module" value="catalog"><input type="hidden" name="action" value="list">
    <input type="hidden" name="page" id="catalog-page-input" value="1">
    ...
    <input class="form-check-input" type="checkbox" name="brand_ids[]" value="<?= $bId ?>" ... <?= in_array($bId, $selectedBrands, true) ? 'checked' : '' ?>>
    ...
    <button type="submit" class="btn btn-primary btn-sm">Áp dụng bộ lọc</button>
</form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `<input type="hidden" name="page" ... value="1">` | Mỗi lần bấm lọc mới luôn đưa về **trang 1** (tránh đang đứng ở trang 3 rồi lọc ra chỉ có 1 trang gây rỗng). |
| `name="brand_ids[]"` | Thêm cặp ngoặc vuông `[]` để PHP tự nhận nhiều checkbox thương hiệu thành một mảng `$_GET['brand_ids']`. |
| `<?= in_array($bId, $selectedBrands, true) ? 'checked' : '' ?>` | Giữ nguyên dấu tích checkbox sau khi trang tải lại. |
| `<button type="submit" ...>Áp dụng bộ lọc</button>` | Submit toàn bộ form bằng `GET` lên `index.php`. |

### B. Xử lý PHP tại `modules/catalog/list.php` (dòng 11–16)

```php
$rawBrands      = $_GET['brand_ids'] ?? [];
$selectedBrands = array_values(array_filter(array_map('intval', is_array($rawBrands) ? $rawBrands : [$rawBrands]), fn($id) => $id > 0));
$filterParams   = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_ids' => $selectedBrands, 'price_min' => get('price_min'), 'price_max' => get('price_max'), 'stock' => get('stock'), 'sort' => get('sort', 'newest')];
$result         = findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP);
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `array_map('intval', ...)` + `array_filter(..., fn($id) => $id > 0)` | Ép tất cả ID thương hiệu sang số nguyên dương, loại bỏ giá trị rác hoặc 0. |
| `findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP)` | Tham số thứ 2 là `true` = chế độ cửa hàng (chỉ hiện sản phẩm `ACTIVE`, mỗi trang 9 sản phẩm). |

---

## 3. Tác động Database & Kết quả
- **Database:** `SELECT` trên `products`, `categories`, `brands`, `suppliers`, `product_specs`.
- **Màn hình:** URL cập nhật theo bộ lọc, các ô lọc giữ nguyên giá trị đã chọn, lưới bên phải hiển thị đúng danh sách sản phẩm phù hợp.
