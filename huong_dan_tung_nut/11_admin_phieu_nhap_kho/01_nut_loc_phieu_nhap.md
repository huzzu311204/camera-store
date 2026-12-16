# NÚT "LỌC" & "XÓA" BỘ LỌC PHIẾU NHẬP KHO (ADMIN — PHIẾU NHẬP)

- **Trang xuất hiện:** Trang Danh sách Phiếu nhập kho (`modules/receipts/list.php`).
- **File chứa nút (FE):** `modules/receipts/list.php` (dòng 45–62).
- **File xử lý (BE):** `index.php` → `modules/receipts/list.php` (dòng 11–31).
- **Phương thức:** `GET` truyền thống.

---

## 1. Luồng hoạt động

```text
Admin chọn Nhà cung cấp, Từ ngày, Đến ngày -> bấm "Lọc" (hoặc bấm "Xóa" để bỏ bộ lọc)
  │
  ▼ Trình duyệt gửi GET:
    index.php?module=receipts&action=list&supplier_id=1&date_from=2026-01-01&date_to=2026-12-31
  │
  ▼ index.php -> requireAdmin() -> require modules/receipts/list.php
  │
  ▼ modules/receipts/list.php (dòng 11–31)
    1. Kiểm tra supplier_id > 0 và định dạng ngày YYYY-MM-DD bằng regex
    2. Ghép mảng $conditions và $params (Prepared Statement)
    3. SELECT COUNT(*) -> paginate() -> SELECT JOIN suppliers, users + đếm số dòng sản phẩm
    4. Hiển thị bảng phiếu nhập (mã PN-000001...) + phân trang giữ nguyên bộ lọc
```

---

## 2. Giải thích từng dòng code (`modules/receipts/list.php`, dòng 11–30)

```php
$supplierId = getInt('supplier_id');
$dateFrom   = get('date_from');
$dateTo     = get('date_to');
$conditions = ['1 = 1'];
$params     = [];

if ($supplierId > 0) { $conditions[] = 'r.supplier_id = ?'; $params[] = $supplierId; }
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) { $conditions[] = 'r.import_date >= ?'; $params[] = $dateFrom; }
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) { $conditions[] = 'r.import_date <= ?'; $params[] = $dateTo; }
$whereSql = implode(' AND ', $conditions);

$total  = (int) getValue("SELECT COUNT(*) FROM import_receipts r WHERE $whereSql", $params);
$paging = paginate($total, getInt('page', 1), PER_PAGE_ADMIN);
$sql    = "SELECT r.*, s.name AS supplier_name, u.full_name AS creator_name,
                  (SELECT COUNT(*) FROM import_receipt_details d WHERE d.receipt_id = r.id) AS item_count
           FROM import_receipts r JOIN suppliers s ON s.id = r.supplier_id JOIN users u ON u.id = r.user_id
           WHERE $whereSql ORDER BY r.import_date DESC, r.id DESC
           LIMIT " . (int) $paging['perPage'] . ' OFFSET ' . (int) $paging['offset'];
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$conditions = ['1 = 1'];` | Kỹ thuật nối chuỗi điều kiện `AND` gọn gàng (dù không có điều kiện nào thì `WHERE 1 = 1` vẫn hợp lệ SQL). |
| `preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)` | Xác thực đúng định dạng ngày chuẩn SQL `YYYY-MM-DD` trước khi đưa vào câu lệnh. |
| `(SELECT COUNT(*) FROM import_receipt_details d WHERE d.receipt_id = r.id) AS item_count` | Đếm số dòng mặt hàng nằm trong mỗi phiếu nhập. |
| `sprintf('PN-%06d', (int) $r['id'])` (dòng 72) | Định dạng ID phiếu thành mã chứng từ 6 chữ số có số 0 ở đầu (VD: `PN-000001`). |

---

## 3. Kết quả trên màn hình
Bảng chỉ hiển thị các phiếu nhập của nhà cung cấp và khoảng ngày đã chọn; bấm nút **Xóa** sẽ quay về `index.php?module=receipts&action=list` hiện lại tất cả phiếu.
