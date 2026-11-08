<?php
/**
 * includes/stock.php - NGHIỆP VỤ TỒN KHO & PHIẾU NHẬP (TRANSACTION)
 * Nhận : Yêu cầu thay đổi tồn kho hoặc lập phiếu nhập từ các module
 * Làm  : Mọi thay đổi cột products.quantity BẮT BUỘC đi qua file này (FOR UPDATE + stock_logs)
 * Trả  : Số lượng tồn mới hoặc ID phiếu nhập vừa tạo
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// Thay đổi tồn kho của 1 sản phẩm và ghi lịch sử vào bảng stock_logs ($type: IMPORT | EXPORT | ADJUSTMENT)
function changeStock(int $productId, int $delta, string $type, string $reason, int $userId, ?int $receiptId = null): int
{
    global $pdo;
    $reason = trim($reason);
    if ($delta === 0 || $reason === '' || textLength($reason) > 255 || !in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)) {
        throw new Exception('Dữ liệu biến động tồn kho hoặc lý do không hợp lệ.');
    }

    $ownTx = !$pdo->inTransaction();
    if ($ownTx) { $pdo->beginTransaction(); }
    try {
        // BƯỚC 1: Khóa dòng sản phẩm bằng FOR UPDATE để chống 2 người xuất kho cùng lúc
        $row = getOne('SELECT id, quantity FROM products WHERE id = ? FOR UPDATE', [$productId]);
        if (!$row) {
            throw new Exception('Không tìm thấy sản phẩm cần cập nhật tồn kho.');
        }

        // BƯỚC 2: Tính tồn kho sau biến động và chặn tuyệt đối tồn kho âm
        $before = (int) $row['quantity'];
        $after  = $before + $delta;
        if ($after < 0) {
            throw new Exception("Tồn kho không đủ (hiện còn {$before}, cần trừ " . abs($delta) . ').');
        }

        // BƯỚC 3: Cập nhật số tồn mới và ghi nhật ký vào bảng stock_logs
        execute('UPDATE products SET quantity = ? WHERE id = ?', [$after, $productId]);
        insert(
            'INSERT INTO stock_logs (product_id, user_id, type, change_qty, quantity_before, quantity_after, reason, receipt_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$productId, $userId, $type, $delta, $before, $after, $reason, $receiptId]
        );
        if ($ownTx) { $pdo->commit(); }
        return $after;
    } catch (Throwable $e) {
        if ($ownTx && $pdo->inTransaction()) { $pdo->rollBack(); }
        throw $e;
    }
}

// Kiểm tra tính hợp lệ của dữ liệu phiếu nhập trước khi mở Transaction
function validateReceiptInput(int $supplierId, string $importDate, array $lines): void
{
    if (!getOne('SELECT id FROM suppliers WHERE id = ?', [$supplierId])) {
        throw new Exception('Vui lòng chọn nhà cung cấp hợp lệ.');
    }
    $dateObj = DateTime::createFromFormat('Y-m-d', $importDate);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $importDate || $importDate > date('Y-m-d')) {
        throw new Exception('Ngày nhập kho không hợp lệ hoặc nằm ở tương lai.');
    }
    if (empty($lines)) {
        throw new Exception('Phiếu nhập phải có ít nhất 1 dòng sản phẩm.');
    }
    $seen = [];
    foreach ($lines as $line) {
        $pid   = (int) ($line['product_id'] ?? 0);
        $qty   = (int) ($line['quantity'] ?? 0);
        $price = (int) ($line['import_price'] ?? -1);
        if ($pid <= 0 || $qty <= 0 || $qty > 100000 || $price < 0) {
            throw new Exception('Mỗi dòng phải chọn sản phẩm, số lượng > 0 và đơn giá nhập >= 0.');
        }
        if (isset($seen[$pid])) {
            throw new Exception('Không được chọn trùng một sản phẩm trên nhiều dòng của cùng phiếu nhập.');
        }
        $seen[$pid] = true;
    }
}

// Tạo phiếu nhập kho nhiều dòng trong 1 Transaction (server tự tính tiền, cộng tồn và ghi stock_logs)
function createReceipt(int $supplierId, string $importDate, array $lines, string $note, int $userId): int
{
    global $pdo;
    validateReceiptInput($supplierId, $importDate, $lines);
    usort($lines, fn($a, $b) => ((int) $a['product_id']) <=> ((int) $b['product_id']));

    $pdo->beginTransaction();
    try {
        // BƯỚC 1: Tạo dòng đầu phiếu nhập với tổng tiền tạm = 0
        $receiptId   = insert('INSERT INTO import_receipts (supplier_id, user_id, import_date, total_amount, note) VALUES (?, ?, ?, 0, ?)', [$supplierId, $userId, $importDate, $note ?: null]);
        $receiptCode = sprintf('PN-%06d', $receiptId);
        $totalAmount = 0;

        // BƯỚC 2: Duyệt từng dòng, server tự tính subtotal, cộng tồn kho và ghi log IMPORT
        foreach ($lines as $line) {
            $pid      = (int) $line['product_id'];
            $qty      = (int) $line['quantity'];
            $price    = (int) $line['import_price'];
            $subtotal = $qty * $price;
            $totalAmount += $subtotal;
            insert('INSERT INTO import_receipt_details (receipt_id, product_id, quantity, import_price, subtotal) VALUES (?, ?, ?, ?, ?)', [$receiptId, $pid, $qty, $price, $subtotal]);
            changeStock($pid, $qty, 'IMPORT', "Nhập kho theo phiếu #{$receiptCode}", $userId, $receiptId);
        }

        // BƯỚC 3: Cập nhật tổng tiền chính thức do server tính
        execute('UPDATE import_receipts SET total_amount = ? WHERE id = ?', [$totalAmount, $receiptId]);
        $pdo->commit();
        return $receiptId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        throw $e;
    }
}

// Đếm số sản phẩm ACTIVE đang hết hàng hoặc sắp hết hàng cho badge trên menu Admin
function countLowOrOut(): int
{
    return (int) getValue("SELECT COUNT(*) FROM products WHERE status = 'ACTIVE' AND (quantity = 0 OR (min_stock > 0 AND quantity <= min_stock))");
}
