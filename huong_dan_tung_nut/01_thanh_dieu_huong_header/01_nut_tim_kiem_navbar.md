# NÚT TÌM KIẾM TRÊN THANH NAVBAR (KHÁCH HÀNG)

- **Trang xuất hiện:** Mọi trang phía Khách hàng (Trang chủ, Danh mục, Chi tiết, So sánh).
- **File chứa nút (FE):** `templates/header.php` (dòng 62–69).
- **File xử lý (BE):** `index.php` → `modules/catalog/list.php` → `includes/functions.php` (`findProducts`, `buildProductWhere`).
- **Phương thức:** `GET` truyền thống (không dùng AJAX).

---

## 1. Luồng hoạt động

```text
Khách gõ từ khóa (VD: "A7M4") và bấm nút kính lúp
  │
  ▼ Trình duyệt gửi GET:
    index.php?module=catalog&action=list&q=A7M4
  │
  ▼ index.php
    Đọc $module = 'catalog', $action = 'list' -> require modules/catalog/list.php
  │
  ▼ modules/catalog/list.php
    Đọc $filterParams['q'] = get('q') -> gọi findProducts($filterParams, true, ...)
  │
  ▼ includes/functions.php -> buildProductWhere()
    Ghép điều kiện: (p.name LIKE ? OR p.code LIKE ?) với "%A7M4%"
  │
  ▼ MySQL (bảng products, categories, brands, suppliers, product_specs)
    Trả danh sách sản phẩm khớp tên hoặc mã SKU
  │
  ▼ Trình duyệt hiển thị trang Danh mục với kết quả tìm được
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `templates/header.php` (dòng 62–69)

```php
<form class="d-flex mx-lg-3 my-2 my-lg-0 flex-grow-1" method="get" action="<?= e(_HOST_URL . '/index.php') ?>">
    <input type="hidden" name="module" value="catalog">
    <input type="hidden" name="action" value="list">
    <div class="input-group input-group-sm">
        <input type="search" name="q" class="form-control" placeholder="Tìm theo tên hoặc mã SKU (VD: A7M4, 24-70GM)..." value="<?= e(get('q')) ?>">
        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
    </div>
</form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `<form ... method="get" action="<?= e(_HOST_URL . '/index.php') ?>">` | Gửi dữ liệu bằng phương thức `GET` (gắn trực tiếp lên URL) về cổng chính `index.php`. |
| `<input type="hidden" name="module" value="catalog">` | Tham số ẩn báo cho `index.php` biết cần nạp thư mục `modules/catalog/`. |
| `<input type="hidden" name="action" value="list">` | Tham số ẩn báo cần chạy file `list.php`. |
| `<input type="search" name="q" ... value="<?= e(get('q')) ?>">` | Ô nhập từ khóa đặt tên `q`; dùng `e(get('q'))` để giữ lại chữ khách vừa gõ sau khi tải lại trang và chống XSS. |
| `<button class="btn btn-primary" type="submit">` | Nút bấm submit form gửi toàn bộ 3 tham số (`module`, `action`, `q`) lên server. |

### B. Code xử lý tìm kiếm tại `includes/functions.php` (dòng 116–121)

```php
$q = trim((string) ($filters['q'] ?? ''));
if ($q !== '') {
    $conditions[] = '(p.name LIKE ? OR p.code LIKE ?)';
    $like         = '%' . addcslashes($q, '%_\\') . '%';
    array_push($params, $like, $like);
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$q = trim((string) ($filters['q'] ?? ''));` | Lấy từ khóa và cắt bỏ khoảng trắng thừa đầu/cuối. |
| `if ($q !== '') {` | Chỉ thêm điều kiện tìm kiếm nếu khách thực sự gõ chữ. |
| `$conditions[] = '(p.name LIKE ? OR p.code LIKE ?)';` | Tìm khớp một phần theo **Tên sản phẩm** hoặc **Mã SKU**, dùng dấu `?` (Prepared Statement chống SQL Injection). |
| `$like = '%' . addcslashes($q, '%_\\') . '%';` | Bọc `%...%` để tìm chứa từ khóa; `addcslashes()` vô hiệu hóa ký tự đại diện `%`, `_` nếu khách cố tình gõ vào. |
| `array_push($params, $like, $like);` | Truyền 2 giá trị cho 2 dấu `?` tương ứng. |

---

## 3. Kết quả trên màn hình
Trình duyệt chuyển sang trang Danh mục (`module=catalog&action=list&q=...`), ô tìm kiếm vẫn giữ nguyên từ khóa đã gõ và bên dưới hiện các sản phẩm `ACTIVE` khớp tên hoặc mã SKU.
