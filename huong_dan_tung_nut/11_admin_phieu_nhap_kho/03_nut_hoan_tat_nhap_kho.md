# NÚT "HOÀN TẤT & NHẬP KHO" (LẬP PHIẾU NHẬP KHO)

- **Trang xuất hiện:** Cuối form Lập phiếu nhập kho (`modules/receipts/add.php`).
- **File chứa nút (FE):** `modules/receipts/add.php` (dòng 49 và dòng 109).
- **File xử lý (BE):** `index.php` → `modules/receipts/add.php` (dòng 17–34) → `includes/stock.php` (`validateReceiptInput`, `createReceipt`, `changeStock`).
- **Phương thức:** `POST` thuần (PRG + **Database Transaction 3 bảng**).

---

## 1. Luồng hoạt động

```text
Admin chọn Nhà cung cấp, Ngày nhập, các dòng Thiết bị/SL/Đơn giá -> bấm "Hoàn tất & Nhập kho"
  │
  ▼ Trình duyệt gửi POST tới index.php?module=receipts&action=add
    (csrf_token, supplier_id, import_date, note, product_id[], quantity[], import_price[])
  │
  ▼ index.php -> requireAdmin() + csrfCheck() -> require modules/receipts/add.php
  │
  ▼ modules/receipts/add.php (dòng 17–34)
    Gom 3 mảng song song thành $lines -> gọi createReceipt(...)
  │
  ▼ includes/stock.php -> createReceipt()
    1. validateReceiptInput(): kiểm tra NCC tồn tại, ngày không ở tương lai, >= 1 dòng, không trùng SP
    2. usort($lines) sắp xếp theo product_id tăng dần (chống Deadlock khi khóa FOR UPDATE)
    3. $pdo->beginTransaction():
       - INSERT INTO import_receipts (..., total_amount = 0) -> lấy $receiptId
       - Với từng dòng hàng:
         + Server tự tính $subtotal = $qty * $price và cộng dồn $totalAmount
         + INSERT INTO import_receipt_details (...)
         + Gọi changeStock($pid, +$qty, 'IMPORT', "Nhập kho theo phiếu #PN-...", $userId, $receiptId)
           (khóa dòng FOR UPDATE -> UPDATE products.quantity -> INSERT stock_logs)
       - UPDATE import_receipts SET total_amount = $totalAmount WHERE id = $receiptId
       - $pdo->commit() (nếu bất kỳ bước nào lỗi -> $pdo->rollBack() hủy sạch toàn bộ phiếu)
  │
  ▼ Thành công: setFlash('success') -> redirectTo('receipts', 'detail', ['id' => $receiptId])
    Lỗi: KHÔNG redirect, giữ nguyên các dòng đã nhập + hiện hộp báo lỗi đỏ ngay đầu trang
```

---

## 2. Giải thích từng dòng code (`includes/stock.php`, dòng 78–110)

```php
function createReceipt(int $supplierId, string $importDate, array $lines, string $note, int $userId): int
{
    global $pdo;
    validateReceiptInput($supplierId, $importDate, $lines);
    usort($lines, fn($a, $b) => ((int) $a['product_id']) <=> ((int) $b['product_id']));

    $pdo->beginTransaction();
    try {
        $receiptId   = insert('INSERT INTO import_receipts (supplier_id, user_id, import_date, total_amount, note) VALUES (?, ?, ?, 0, ?)', [$supplierId, $userId, $importDate, $note ?: null]);
        $receiptCode = sprintf('PN-%06d', $receiptId);
        $totalAmount = 0;

        foreach ($lines as $line) {
            $pid      = (int) $line['product_id'];
            $qty      = (int) $line['quantity'];
            $price    = (int) $line['import_price'];
            $subtotal = $qty * $price;
            $totalAmount += $subtotal;
            insert('INSERT INTO import_receipt_details (receipt_id, product_id, quantity, import_price, subtotal) VALUES (?, ?, ?, ?, ?)', [$receiptId, $pid, $qty, $price, $subtotal]);
            changeStock($pid, $qty, 'IMPORT', "Nhập kho theo phiếu #{$receiptCode}", $userId, $receiptId);
        }

        execute('UPDATE import_receipts SET total_amount = ? WHERE id = ?', [$totalAmount, $receiptId]);
        $pdo->commit();
        return $receiptId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        throw $e;
    }
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `usort($lines, ...)` | Sắp xếp thứ tự khóa dòng `FOR UPDATE` theo `product_id` tăng dần — đảm bảo 2 Admin nhập kho cùng lúc không bao giờ bị khóa chéo (Deadlock). |
| `$subtotal = $qty * $price;` | **Server tự tính lại thành tiền & tổng tiền**, không bao giờ tin số tiền tính bằng JS gửi từ trình duyệt. |
| `changeStock($pid, $qty, 'IMPORT', ..., $receiptId)` | Cộng dồn tồn kho và ghi log `IMPORT` gắn đúng `receipt_id`, dùng chung Transaction đang mở. |
| `$pdo->rollBack();` | Nếu 1 sản phẩm bị lỗi ở dòng cuối, hủy sạch cả đầu phiếu, các dòng trước và các dòng tồn kho đã cộng — bảo toàn dữ liệu tuyệt đối. |

---

## 3. Tác động Database & Kết quả
- **Database:** Ghi đồng thời 4 bảng `import_receipts`, `import_receipt_details`, `products` (tăng `quantity`) và `stock_logs` (loại `IMPORT`).
- **Màn hình:** Tự chuyển sang trang Chi tiết phiếu nhập `#PN-XXXXXX` vừa tạo kèm thông báo thành công.
