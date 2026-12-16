# NÚT "CHI TIẾT", NÚT "IN PHIẾU NHẬP" & NÚT "IN PHIẾU NGAY (CTRL + P)"

- **Trang xuất hiện:**
  - Bảng `modules/receipts/list.php` (dòng 79–80): nút "Chi tiết" & icon máy in.
  - Trang `modules/receipts/detail.php` (dòng 35): nút "In phiếu nhập".
  - Trang `modules/receipts/print.php` (dòng 34): nút "In phiếu ngay (Ctrl + P)".
- **File xử lý (BE):** `modules/receipts/detail.php` & `modules/receipts/print.php`.
- **Phương thức:** `GET` + lệnh trình duyệt `window.print()`.

---

## 1. Luồng hoạt động

```text
[Xem chi tiết] Admin bấm "Chi tiết" -> GET index.php?module=receipts&action=detail&id=<ID>
  └─> SELECT đầu phiếu (JOIN suppliers, users) + SELECT danh sách dòng chi tiết (JOIN products)
  └─> Hiển thị giao diện chi tiết phiếu nhập có thanh menu Admin

[Mở bản in] Admin bấm "In phiếu nhập" (target="_blank") -> GET index.php?module=receipts&action=print&id=<ID>
  └─> modules/receipts/print.php KHÔNG nạp header.php / footer.php
  └─> Vẽ tờ phiếu A4 nền trắng chữ đen gồm 3 ô chữ ký + thanh nút .no-print

[In ra giấy / PDF] Admin bấm "In phiếu ngay (Ctrl + P)"
  └─> Gọi onclick="window.print()" mở hộp thoại in của trình duyệt
  └─> CSS @media print { .no-print { display: none !important; } } tự ẩn nút "Quay lại" & "In phiếu ngay" trên tờ giấy in
```

---

## 2. Giải thích từng dòng code (`modules/receipts/print.php`, dòng 11–35)

```php
$receiptId = getInt('id');
$receipt   = getOne(
    'SELECT r.*, s.name AS supplier_name, s.phone AS supplier_phone, s.address AS supplier_address, u.full_name AS creator_name
     FROM import_receipts r JOIN suppliers s ON s.id = r.supplier_id JOIN users u ON u.id = r.user_id WHERE r.id = ?',
    [$receiptId]
);
if (!$receipt) { die('Không tìm thấy phiếu nhập kho cần in.'); }

$details     = getAll('SELECT d.*, p.code AS product_code, p.name AS product_name FROM import_receipt_details d JOIN products p ON p.id = d.product_id WHERE d.receipt_id = ? ORDER BY d.id ASC', [$receiptId]);
$receiptCode = sprintf('PN-%06d', (int) $receipt['id']);
...
<style>body{background:#fff;color:#000;font-family:Arial,sans-serif;} @media print{.no-print{display:none!important;}}</style>
...
<div class="no-print d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
    <a href="<?= e(url('receipts', 'detail', ['id' => $receiptId])) ?>" class="btn btn-outline-secondary btn-sm">&larr; Quay lại</a>
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">In phiếu ngay (Ctrl + P)</button>
</div>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `target="_blank"` trên nút mở in | Mở bản in sang một tab mới để Admin không bị mất trang đang làm việc. |
| `@media print { .no-print { display: none !important; } }` | Quy tắc CSS chỉ kích hoạt khi in ra giấy hoặc xuất PDF — tự ẩn thanh công cụ phía trên để bản in sạch sẽ như chứng từ thật. |
| `onclick="window.print()"` | Lệnh JavaScript có sẵn của trình duyệt mở ngay hộp thoại Print / Save as PDF. |

---

## 3. Kết quả trên màn hình
Mở bản chứng từ Phiếu nhập kho A4 sạch đẹp, sẵn sàng in ra máy in hoặc lưu thành file PDF.
