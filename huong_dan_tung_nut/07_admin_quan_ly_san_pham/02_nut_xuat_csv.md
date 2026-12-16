# NÚT "XUẤT CSV THEO BỘ LỌC" (ADMIN — QUẢN LÝ SẢN PHẨM)

- **Trang xuất hiện:** Góc trên bên phải trang Quản lý Sản phẩm (`modules/products/list.php`).
- **File chứa nút (FE):** `modules/products/list.php` (dòng 27).
- **File xử lý (BE):** `index.php` → `modules/products/export.php`.
- **Phương thức:** `GET` (truyền y nguyên mảng `$filters` hiện tại sang `products/export`).

---

## 1. Luồng hoạt động

```text
Admin bấm "Xuất CSV theo bộ lọc"
  │
  ▼ Trình duyệt gửi GET tới index.php?module=products&action=export&q=...&category_id=...
  │
  ▼ index.php -> requireAdmin() -> require modules/products/export.php
  │
  ▼ modules/products/export.php
    1. Gọi findProducts($filters, false, 1, 0) ($perPage = 0 -> lấy TẤT CẢ dòng khớp, không phân trang)
    2. Gửi HTTP Header tải file .csv (Content-Disposition: attachment)
    3. Ghi 3 byte BOM UTF-8 (\xEF\xBB\xBF) để Excel đọc đúng tiếng Việt có dấu
    4. Dùng fputcsv() ghi dòng tiêu đề + từng sản phẩm (qua sanitizeCsvCell() chống công thức độc hại)
  │
  ▼ Trình duyệt tự động tải file progear-products-YYYYMMDD-HHMMSS.csv về máy
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `modules/products/list.php` (dòng 27)

```php
<a href="<?= e(url('products', 'export', $filters)) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-filetype-csv me-1"></i>Xuất CSV theo bộ lọc</a>
```

### B. Code xuất CSV tại `modules/products/export.php` (dòng 11–34)

```php
function sanitizeCsvCell($value): string {
    $text = (string) ($value ?? '');
    return ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) ? "'" . $text : $text;
}

$filters  = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_id' => getInt('brand_id'), 'stock' => get('stock'), 'status' => get('status'), 'sort' => get('sort', 'newest')];
$result   = findProducts($filters, false, 1, 0);
$products = $result['items'];

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="progear-products-' . date('Ymd-His') . '.csv"');
$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF");

fputcsv($output, ['ID', 'Mã SKU', 'Tên thiết bị', 'Danh mục', 'Thương hiệu', 'Nhà cung cấp', 'Giá bán (VNĐ)', 'Tồn kho', 'Ngưỡng báo', 'Tình trạng kho', 'Trạng thái']);
foreach ($products as $p) {
    $info = stockInfo((int) $p['quantity'], (int) $p['min_stock'], (string) $p['status']);
    fputcsv($output, [(int) $p['id'], sanitizeCsvCell($p['code']), ...]);
}
fclose($output);
exit;
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `sanitizeCsvCell($value)` | Nếu ô bắt đầu bằng `=`, `+`, `-`, `@` thì chèn thêm dấu `'` phía trước để ngăn Excel tự chạy công thức độc hại (**chống CSV Formula Injection**). |
| `findProducts($filters, false, 1, 0)` | Truyền `$perPage = 0` để lấy hết mọi sản phẩm khớp bộ lọc (không bị cắt chỉ lấy 10 dòng của trang 1). |
| `header('Content-Disposition: attachment; filename=...')` | Ép trình duyệt tải về thành file `.csv` thay vì hiển thị chữ trên trang web. |
| `fwrite($output, "\xEF\xBB\xBF");` | Ghi chuỗi BOM UTF-8 vào đầu file để Microsoft Excel không bị lỗi font tiếng Việt. |
| `fputcsv($output, [...])` | Ghi từng mảng thành 1 dòng CSV đúng chuẩn dấu phẩy và dấu ngoặc kép. |

---

## 3. Kết quả trên màn hình
Trình duyệt tải xuống ngay file `progear-products-YYYYMMDD-HHMMSS.csv`, mở bằng Microsoft Excel hiển thị rõ tiếng Việt có dấu.
