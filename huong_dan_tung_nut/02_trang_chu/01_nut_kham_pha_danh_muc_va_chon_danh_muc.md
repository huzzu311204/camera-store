# NÚT "KHÁM PHÁ DANH MỤC", THẺ DANH MỤC & "XEM TOÀN BỘ KHO" (TRANG CHỦ)

- **Trang xuất hiện:** Trang chủ (`modules/home/index.php`).
- **File chứa nút (FE):** `modules/home/index.php` (dòng 35, 46, 51, 64).
- **File xử lý (BE):** `index.php` → `modules/catalog/list.php`.
- **Phương thức:** `GET` (chuyển trang bằng thẻ `<a>`).

---

## 1. Luồng hoạt động

```text
Khách bấm "Khám phá Danh mục" / "Xem toàn bộ kho" / hoặc 1 ô Danh mục cụ thể
  │
  ▼ Trình duyệt gửi GET:
    - Xem tất cả: index.php?module=catalog&action=list
    - Chọn danh mục: index.php?module=catalog&action=list&category_id=1
  │
  ▼ index.php -> nạp modules/catalog/list.php
  │
  ▼ modules/catalog/list.php
    Đọc category_id từ $_GET -> gọi findProducts($filterParams, true, 1, 9)
    (Nếu chọn danh mục cha, tự động lấy luôn sản phẩm thuộc các danh mục con)
  │
  ▼ Trình duyệt mở trang Danh mục hiển thị đúng các sản phẩm thuộc danh mục vừa bấm
```

---

## 2. Giải thích từng dòng code

### A. Code lấy số lượng sản phẩm cho từng thẻ Danh mục (`modules/home/index.php`, dòng 11–16)

```php
$categories = getAll(
    "SELECT c.id, c.name, c.description,
            (SELECT COUNT(*) FROM products p WHERE p.status = 'ACTIVE'
             AND (p.category_id = c.id OR p.category_id IN (SELECT sub.id FROM categories sub WHERE sub.parent_id = c.id))) AS active_count
     FROM categories c WHERE c.parent_id IS NULL ORDER BY c.id ASC"
);
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `FROM categories c WHERE c.parent_id IS NULL` | Chỉ lấy các danh mục gốc (cấp 1) để hiển thị gọn gàng trên Trang chủ. |
| `(SELECT COUNT(*) FROM products p WHERE p.status = 'ACTIVE' AND ...)` | Truy vấn con đếm tổng số sản phẩm đang bán thuộc chính danh mục cha đó **cộng với** các danh mục con trực thuộc (`sub.parent_id = c.id`). |
| `AS active_count` | Đặt tên cột kết quả là `active_count` để in ra `"X thiết bị"`. |

### B. Code các nút bấm (`modules/home/index.php`, dòng 35 & 49–57)

```php
<a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-primary px-4"><i class="bi bi-grid-fill me-1"></i>Khám phá Danh mục</a>
...
<?php foreach ($categories as $cat): ?>
    <div class="col">
        <a href="<?= e(url('catalog', 'list', ['category_id' => (int) $cat['id']])) ?>" class="card h-100 bg-white shadow-sm text-decoration-none p-3 product-card">
            <div class="fw-semibold text-dark mb-1"><?= e($cat['name']) ?></div>
            <div class="small text-secondary mb-2 text-truncate"><?= e($cat['description'] ?? '') ?></div>
            <div class="mt-auto small text-primary fw-semibold"><?= (int) $cat['active_count'] ?> thiết bị</div>
        </a>
    </div>
<?php endforeach; ?>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `url('catalog', 'list')` | Sinh link `http://localhost/camera-store/index.php?module=catalog&action=list`. |
| `url('catalog', 'list', ['category_id' => (int) $cat['id']])` | Sinh link kèm tham số `category_id` để trang Danh mục tự động lọc sẵn đúng danh mục khách vừa bấm. |
| `<?= e($cat['name']) ?>` | In tên danh mục an toàn (chống XSS). |
| `<?= (int) $cat['active_count'] ?> thiết bị` | Ép kiểu số nguyên và hiển thị số lượng thiết bị đang kinh doanh. |

---

## 3. Kết quả trên màn hình
Mở sang trang Danh mục; nếu bấm vào một thẻ danh mục (VD: "Thân máy ảnh"), dropdown **Danh mục thiết bị** ở cột lọc bên trái tự động được chọn sẵn đúng danh mục đó và lưới bên phải chỉ hiện sản phẩm tương ứng.
