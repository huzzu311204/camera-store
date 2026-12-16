# NÚT "ĐẶT LẠI MẶC ĐỊNH" / "XÓA TOÀN BỘ BỘ LỌC" (TRANG DANH MỤC)

- **Trang xuất hiện:** Dưới cột bộ lọc của `modules/catalog/list.php` (dòng 83) và trong hộp "Không tìm thấy thiết bị" của `templates/product_grid.php` (dòng 28).
- **File xử lý (BE):** `index.php` → `modules/catalog/list.php`.
- **Phương thức:** `GET` (thẻ `<a>` sạch không kèm tham số lọc).

---

## 1. Luồng hoạt động

```text
Khách bấm "Đặt lại mặc định" hoặc "Xóa toàn bộ bộ lọc"
  │
  ▼ Trình duyệt gửi GET: index.php?module=catalog&action=list (không có q, category_id, brand_ids...)
  │
  ▼ modules/catalog/list.php -> findProducts() lấy lại toàn bộ sản phẩm ACTIVE trang 1
```

---

## 2. Giải thích từng dòng code

```php
<a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-outline-secondary btn-sm">Đặt lại mặc định</a>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `url('catalog', 'list')` | Tạo URL gốc chỉ gồm `module=catalog&action=list`, bỏ sạch mọi tham số lọc cũ trên thanh địa chỉ. |
| `<a href="..." ...>` | Trình duyệt tải lại trang ở trạng thái mặc định ban đầu (sắp xếp mới nhất, trang 1). |

---

## 3. Kết quả trên màn hình
Tất cả các ô nhập liệu và checkbox bộ lọc trở về trống/mặc định, hiển thị toàn bộ thiết bị đang kinh doanh từ trang 1.
