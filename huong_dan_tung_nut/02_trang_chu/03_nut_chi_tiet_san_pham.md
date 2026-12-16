# NÚT "CHI TIẾT" / BẤM VÀO SẢN PHẨM

- **Trang xuất hiện:** Trang chủ (`home/index.php`), Trang Danh mục (`catalog/list.php`), Trang So sánh (`compare/index.php`), và phần Gợi ý của Trang Chi tiết.
- **File chứa nút (FE):** `templates/product_card.php` (dòng 12, 16, 25, 46).
- **File xử lý (BE):** `index.php` → `modules/catalog/detail.php`.
- **Phương thức:** `GET` (`index.php?module=catalog&action=detail&id=<ID>`).

---

## 1. Luồng hoạt động

```text
Khách bấm nút "Chi tiết" (hoặc bấm vào ảnh / tên sản phẩm)
  │
  ▼ Trình duyệt gửi GET: index.php?module=catalog&action=detail&id=2
  │
  ▼ index.php -> nạp modules/catalog/detail.php
  │
  ▼ modules/catalog/detail.php
    1. SELECT sản phẩm WHERE p.id = ? AND p.status = 'ACTIVE' (không có -> trả 404)
    2. Gọi pushRecent($productId) lưu vào $_SESSION['recent'] (tối đa 8 SP)
    3. SELECT toàn bộ thông số từ bảng product_specs
    4. Quét tìm thông số "Ngàm" -> SELECT tối đa 4 SP khác danh mục nhưng cùng Ngàm
       (nếu không có Ngàm -> lấy 4 SP cùng danh mục)
    5. Hiển thị giao diện chi tiết sản phẩm
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `templates/product_card.php` (dòng 12 & 46)

```php
$detailLink = url('catalog', 'detail', ['id' => (int) $product['id']]);
...
<a href="<?= e($detailLink) ?>" class="btn btn-sm btn-outline-secondary">Chi tiết</a>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$detailLink = url('catalog', 'detail', ['id' => (int) $product['id']]);` | Tạo đường dẫn chi tiết kèm ID sản phẩm. |
| `<a href="<?= e($detailLink) ?>" ...>Chi tiết</a>` | Thẻ liên kết chuyển sang trang chi tiết bằng `GET`. |

### B. Code xử lý chính tại `modules/catalog/detail.php` (dòng 12–65)

```php
$productId = getInt('id');
$product   = getOne(
    "SELECT p.*, c.name AS category_name, b.name AS brand_name, s.name AS supplier_name
     FROM products p JOIN categories c ON c.id = p.category_id
     LEFT JOIN brands b ON b.id = p.brand_id JOIN suppliers s ON s.id = p.supplier_id
     WHERE p.id = ? AND p.status = 'ACTIVE'",
    [$productId]
);
if (!$product) { http_response_code(404); ... exit; }

pushRecent($productId);
$specs = getAll('SELECT spec_name, spec_value FROM product_specs WHERE product_id = ? ORDER BY id ASC', [$productId]);
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$productId = getInt('id');` | Đọc ID sản phẩm từ URL và ép sang số nguyên. |
| `LEFT JOIN brands b` | Dùng `LEFT JOIN` vì thương hiệu (`brand_id`) có thể để trống (`NULL`), tránh làm mất sản phẩm khi JOIN. |
| `WHERE p.id = ? AND p.status = 'ACTIVE'` | Chỉ cho khách xem sản phẩm đang kinh doanh; ai gõ ID sản phẩm đã ngừng bán sẽ nhận lỗi 404. |
| `pushRecent($productId);` | Đưa ID sản phẩm lên đầu mảng `$_SESSION['recent']` để mục "Đã xem gần đây" ở Trang chủ tự cập nhật. |
| `getAll('SELECT spec_name, spec_value ...')` | Lấy toàn bộ thông số kỹ thuật của sản phẩm để in bảng và tìm giá trị `"Ngàm"` gợi ý phụ kiện tương thích. |

---

## 3. Kết quả trên màn hình
Mở trang chi tiết sản phẩm gồm ảnh lớn, mã SKU, badge tồn kho, giá bán, mô tả, bảng thông số kỹ thuật và 4 sản phẩm tương thích cùng Ngàm bên dưới.
