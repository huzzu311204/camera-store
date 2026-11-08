<?php
/**
 * ============================================================
 * includes/stock.php - NGHIỆP VỤ TỒN KHO & PHIẾU NHẬP (TRANSACTION)
 * ============================================================
 * Nhận    : Yêu cầu thay đổi tồn kho hoặc lập phiếu nhập từ các module
 * Làm     : Mọi thay đổi cột products.quantity BẮT BUỘC đi qua file này,
 *           khóa dòng bằng SELECT ... FOR UPDATE và ghi stock_logs
 * Trả     : Số lượng tồn mới hoặc ID phiếu nhập vừa tạo
 * Bảo mật : Chống Race Condition làm âm kho, đảm bảo toàn vẹn dữ liệu
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

/**
 * Thay đổi tồn kho của 1 sản phẩm và ghi lịch sử vào bảng stock_logs.
 * $type nhận: 'IMPORT' | 'EXPORT' | 'ADJUSTMENT'.
 */
function changeStock(int $productId, int $delta, string $type, string $reason, int $userId, ?int $receiptId = null): int
{
    global $pdo;
    $reason = trim($reason);
    if ($delta === 0) {
        throw new Exception('Số lượng thay đổi phải khác 0.');
    }
    if ($reason === '' || textLength($reason) > 255) {
        throw new Exception('Lý do biến động kho bắt buộc nhập và tối đa 255 ký tự.');
    }
    if (!in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)) {
        throw new Exception('Loại giao dịch kho không hợp lệ.');
    }

    // Kiểm tra xem bên ngoài đã mở transaction chưa (VD: khi tạo sản phẩm mới)
    $ownTx = !$pdo->inTransaction();
    if ($ownTx) {
        $pdo->beginTransaction();
    }

    try {
        // BƯỚC 1: Khóa dòng sản phẩm bằng FOR UPDATE để chống 2 người xuất kho cùng lúc
        $row = getOne('SELECT id, quantity FROM products WHERE id = ? FOR UPDATE', [$productId]);
        if (!$row) {
            throw new Exception('Không tìm thấy sản phẩm cần cập nhật tồn kho.');
        }

        // BƯỚC 2: Tính tồn kho sau biến động và chặn tuyệt đối việc tồn kho bị âm
        $before = (int) $row['quantity'];
        $after  = $before + $delta;
        if ($after < 0) {
            throw new Exception("Tồn kho không đủ (hiện còn {$before}, cần trừ " . abs($delta) . ').');
        }

        // BƯỚC 3: Cập nhật số tồn mới và ghi nhật ký vào bảng stock_logs
        execute('UPDATE products SET quantity = ? WHERE id = ?', [$after, $productId]);
        insert(
            'INSERT INTO stock_logs (product_id, user_id, type, change_qty, quantity_before, quantity_after, reason, receipt_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$productId, $userId, $type, $delta, $before, $after, $reason, $receiptId]
        );

        if ($ownTx) {
            $pdo->commit();
        }
        return $after;
    } catch (Throwable $exception) {
        if ($ownTx && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

/**
 * Kiểm tra tính hợp lệ của dữ liệu phiếu nhập trước khi mở Transaction.
 */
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
    $seenProducts = [];
    foreach ($lines as $line) {
        $pid   = (int) ($line['product_id'] ?? 0);
        $qty   = (int) ($line['quantity'] ?? 0);
        $price = (int) ($line['import_price'] ?? -1);
        if ($pid <= 0 || $qty <= 0 || $qty > 100000 || $price < 0) {
            throw new Exception('Mỗi dòng phải chọn sản phẩm, số lượng > 0 và đơn giá nhập >= 0.');
        }
        if (isset($seenProducts[$pid])) {
            throw new Exception('Không được chọn trùng một sản phẩm trên nhiều dòng của cùng phiếu nhập.');
        }
        $seenProducts[$pid] = true;
    }
}

/**
 * Tạo phiếu nhập kho nhiều dòng trong 1 Transaction (tự cộng tồn và ghi stock_logs).
 */
function createReceipt(int $supplierId, string $importDate, array $lines, string $note, int $userId): int
{
    global $pdo;
    validateReceiptInput($supplierId, $importDate, $lines);

    // Sắp xếp các dòng theo product_id tăng dần để khóa dòng theo thứ tự cố định (tránh Deadlock)
    usort($lines, fn($a, $b) => ((int) $a['product_id']) <=> ((int) $b['product_id']));

    $pdo->beginTransaction();
    try {
        // BƯỚC 1: Tạo dòng đầu phiếu nhập (import_receipts) với tổng tiền tạm = 0
        $receiptId = insert(
            'INSERT INTO import_receipts (supplier_id, user_id, import_date, total_amount, note) VALUES (?, ?, ?, 0, ?)',
            [$supplierId, $userId, $importDate, $note !== '' ? $note : null]
        );
        $receiptCode = sprintf('PN-%06d', $receiptId);
        $totalAmount = 0;

        // BƯỚC 2: Duyệt từng dòng, server tự tính thành tiền, cộng tồn kho và ghi log IMPORT
        foreach ($lines as $line) {
            $productId = (int) $line['product_id'];
            $quantity  = (int) $line['quantity'];
            $price     = (int) $line['import_price'];
            $subtotal  = $quantity * $price;
            $totalAmount += $subtotal;

            insert(
                'INSERT INTO import_receipt_details (receipt_id, product_id, quantity, import_price, subtotal)
                 VALUES (?, ?, ?, ?, ?)',
                [$receiptId, $productId, $quantity, $price, $subtotal]
            );
            changeStock($productId, $quantity, 'IMPORT', "Nhập kho theo phiếu #{$receiptCode}", $userId, $receiptId);
        }

        // BƯỚC 3: Cập nhật tổng tiền chính thức do server tính vào phiếu nhập
        execute('UPDATE import_receipts SET total_amount = ? WHERE id = ?', [$totalAmount, $receiptId]);
        $pdo->commit();
        return $receiptId;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

/**
 * Đếm số sản phẩm ACTIVE đang hết hàng hoặc sắp hết hàng (hiển thị badge cảnh báo trên menu Admin).
 */
function countLowOrOut(): int
{
    return (int) getValue(
        "SELECT COUNT(*) FROM products
         WHERE status = 'ACTIVE' AND (quantity = 0 OR (min_stock > 0 AND quantity <= min_stock))"
    );
}
