# NÚT "MỞ BẢNG SO SÁNH" (TRANG CHI TIẾT & THANH NAVBAR)

- **Trang xuất hiện:** Trang Chi tiết (`modules/catalog/detail.php`, dòng 107), Trang chủ (`modules/home/index.php`, dòng 36) và thanh Navbar (`templates/header.php`, dòng 74).
- **File xử lý (BE):** `index.php` → `modules/compare/index.php`.
- **Phương thức:** `GET` (`index.php?module=compare&action=index`).

---

## 1. Luồng hoạt động

```text
Khách bấm "Mở bảng so sánh"
  │
  ▼ Trình duyệt gửi GET: index.php?module=compare&action=index
  │
  ▼ modules/compare/index.php
    1. Gọi getCompareIds() lấy mảng tối đa 3 ID đang chọn trong $_SESSION['compare']
    2. SELECT các sản phẩm ACTIVE có id IN (?, ?, ?) -> sắp lại đúng thứ tự đã chọn
    3. SELECT tất cả thông số từ product_specs -> gộp thành mảng tên thông số chung $allSpecs
    4. Vẽ bảng HTML đối chiếu từng tiêu chí theo từng cột sản phẩm
```

---

## 2. Giải thích từng dòng code (`modules/compare/index.php`, dòng 11–29)

```php
$compareIds = getCompareIds();
$products   = [];
$allSpecs   = [];
$specMap    = [];

if (!empty($compareIds)) {
    $marks = implode(',', array_fill(0, count($compareIds), '?'));
    $rows  = getAll("SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id WHERE p.status = 'ACTIVE' AND p.id IN ($marks)", $compareIds);
    $byId  = array_column($rows, null, 'id');
    foreach ($compareIds as $id) {
        if (isset($byId[$id])) { $products[] = $byId[$id]; }
    }
    $specRows = getAll("SELECT product_id, spec_name, spec_value FROM product_specs WHERE product_id IN ($marks) ORDER BY id ASC", $compareIds);
    foreach ($specRows as $sr) {
        $sName = trim($sr['spec_name']);
        $specMap[(int) $sr['product_id']][$sName] = $sr['spec_value'];
        if (!in_array($sName, $allSpecs, true)) { $allSpecs[] = $sName; }
    }
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$marks = implode(',', array_fill(0, count($compareIds), '?'));` | Tạo chuỗi dấu hỏi tương ứng số lượng sản phẩm (VD: `?,?,?`) để chạy Prepared Statement với `IN (...)`. |
| `$byId = array_column($rows, null, 'id');` | Đánh chỉ mục mảng kết quả theo `id` để giữ nguyên đúng thứ tự người dùng đã bấm chọn. |
| `$specMap[$pid][$sName] = $sr['spec_value'];` | Tạo bảng tra cứu 2 chiều `[ID sản phẩm][Tên thông số] = Giá trị` để in vào từng ô `<td>` rất nhanh. |
| `if (!in_array($sName, $allSpecs, true)) { $allSpecs[] = $sName; }` | Gom mọi tên thông số xuất hiện ở ít nhất 1 sản phẩm thành danh sách hàng chung của bảng so sánh. |

---

## 3. Kết quả trên màn hình
Hiển thị bảng so sánh trực quan tối đa 3 thiết bị đặt cạnh nhau theo từng cột; nếu đang có ít hơn 2 thiết bị sẽ hiện thêm hộp cảnh báo mời vào Danh mục chọn thêm.
