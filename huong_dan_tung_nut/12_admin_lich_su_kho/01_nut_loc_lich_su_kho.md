# NÚT "LỌC", "XÓA" BỘ LỌC & LINK MÃ PHIẾU `#PN-...` (ADMIN — LỊCH SỬ KHO)

- **Trang xuất hiện:** Trang Lịch sử Biến động Tồn kho (`modules/stock/logs.php`).
- **File chứa nút (FE):** `modules/stock/logs.php` (dòng 43–71 và dòng 96–98).
- **File xử lý (BE):** `index.php` → `modules/stock/logs.php` (dòng 11–32).
- **Phương thức:** `GET` truyền thống.

---

## 1. Luồng hoạt động

```text
Admin chọn Thiết bị, Loại giao dịch (IMPORT / EXPORT / ADJUSTMENT), Từ ngày, Đến ngày -> bấm "Lọc"
  │
  ▼ Trình duyệt gửi GET:
    index.php?module=stock&action=logs&product_id=2&type=IMPORT&date_from=...&date_to=...
  │
  ▼ index.php -> requireAdmin() -> require modules/stock/logs.php
  │
  ▼ modules/stock/logs.php (dòng 11–32)
    1. Kiểm tra product_id > 0, type nằm trong whitelist ['IMPORT','EXPORT','ADJUSTMENT'], ngày đúng YYYY-MM-DD
    2. Đếm tổng COUNT(*) -> paginate() -> SELECT stock_logs JOIN products, users ORDER BY created_at DESC
    3. Hiển thị bảng lịch sử (+ xanh lá, - đỏ, tồn trước -> tồn sau, lý do, người làm)
    4. Nếu dòng log có receipt_id -> in link #PN-000001 bấm nhảy thẳng sang receipts/detail
```

---

## 2. Giải thích từng dòng code (`modules/stock/logs.php`, dòng 11–31 & 82–98)

```php
$productId  = getInt('product_id');
$type       = get('type');
$dateFrom   = get('date_from');
$dateTo     = get('date_to');
$conditions = ['1 = 1'];
$params     = [];

if ($productId > 0) { $conditions[] = 'l.product_id = ?'; $params[] = $productId; }
if (in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)) { $conditions[] = 'l.type = ?'; $params[] = $type; }
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) { $conditions[] = 'DATE(l.created_at) >= ?'; $params[] = $dateFrom; }
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) { $conditions[] = 'DATE(l.created_at) <= ?'; $params[] = $dateTo; }
$whereSql = implode(' AND ', $conditions);
...
$change = (int) $log['change_qty'];
$sign   = $change > 0 ? '+' . $change : (string) $change;
$color  = $change > 0 ? 'text-success' : 'text-danger';
$badge  = $log['type'] === 'IMPORT' ? 'bg-success' : ($log['type'] === 'EXPORT' ? 'bg-danger' : 'bg-info text-dark');
...
<?php if (!empty($log['receipt_id'])): ?>
    <a href="<?= e(url('receipts', 'detail', ['id' => (int) $log['receipt_id']])) ?>" ...>#<?= e(sprintf('PN-%06d', (int) $log['receipt_id'])) ?></a>
<?php endif; ?>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)` | Chỉ chấp nhận đúng 3 loại biến động hợp lệ của hệ thống. |
| `DATE(l.created_at) >= ?` | Cắt lấy phần ngày (bỏ giờ phút giây) của cột `DATETIME created_at` để so sánh chính xác với ô chọn ngày `<input type="date">`. |
| `$sign` & `$color` | Nếu số lượng tăng (`> 0`) thì thêm dấu `+` và tô chữ xanh lá; nếu giảm (`< 0`) thì giữ dấu `-` và tô chữ đỏ. |
| `url('receipts', 'detail', ['id' => (int) $log['receipt_id']])` | Tạo liên kết truy ngược từ dòng lịch sử nhập kho về đúng tờ phiếu nhập gốc `#PN-...`. |

---

## 3. Kết quả trên màn hình
Bảng hiển thị chính xác các biến động kho khớp bộ lọc kèm tổng số bản ghi và thanh phân trang giữ nguyên bộ lọc; bấm vào `#PN-...` sẽ mở thẳng chi tiết phiếu nhập tương ứng.
