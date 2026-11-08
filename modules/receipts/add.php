<?php
/**
 * modules/receipts/add.php - LẬP PHIẾU NHẬP KHO NHIỀU DÒNG
 * Nhận : GET (form) hoặc POST supplier_id, import_date, note, product_id[], quantity[], import_price[]
 * Làm  : Gọi createReceipt() trong stock.php; nếu lỗi nghiệp vụ thì giữ lại các dòng đã nhập
 * Trả  : Giao diện lập phiếu hoặc chuyển sang receipts/detail (PRG)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Khởi tạo giá trị mặc định và xử lý khi gửi form POST
$supplierId = postInt('supplier_id');
$importDate = post('import_date', date('Y-m-d'));
$note       = post('note');
$lines      = [['product_id' => 0, 'quantity' => 1, 'import_price' => 0]];
$errorMsg   = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $pids   = $_POST['product_id'] ?? [];
    $qtys   = $_POST['quantity'] ?? [];
    $prices = $_POST['import_price'] ?? [];
    $lines  = [];
    if (is_array($pids)) {
        foreach ($pids as $idx => $pid) {
            $lines[] = ['product_id' => (int) $pid, 'quantity' => (int) ($qtys[$idx] ?? 0), 'import_price' => (int) ($prices[$idx] ?? 0)];
        }
    }
    try {
        $receiptId = createReceipt($supplierId, $importDate, $lines, $note, (int) (currentUser()['id'] ?? 1));
        setFlash('success', sprintf('Đã lập phiếu nhập kho #PN-%06d và cộng tồn kho thành công.', $receiptId));
        redirectTo('receipts', 'detail', ['id' => $receiptId]);
    } catch (Throwable $e) {
        $errorMsg = $e->getMessage();
    }
}

$suppliers = getAll('SELECT id, name FROM suppliers ORDER BY name ASC');
$products  = getAll('SELECT id, code, name, price, quantity FROM products ORDER BY name ASC');
$pageTitle = 'Lập Phiếu nhập kho mới - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-plus text-amber me-2"></i>Lập Phiếu nhập kho mới</h4>
    <a href="<?= e(url('receipts', 'list')) ?>" class="btn btn-outline-light btn-sm">&larr; Danh sách phiếu nhập</a>
</div>

<?php if ($errorMsg !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-octagon me-2"></i><?= e($errorMsg) ?></div><?php endif; ?>

<form method="post" action="<?= e(url('receipts', 'add')) ?>" id="receipt-form">
    <?= csrfField() ?>
    <div class="card bg-surface border-secondary-subtle mb-4">
        <div class="card-header fw-semibold">1. Thông tin chung của phiếu nhập</div>
        <div class="card-body row g-3">
            <div class="col-md-5">
                <label class="form-label">Nhà cung cấp <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- Chọn nhà cung cấp --</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?= (int) $sup['id'] ?>" <?= $supplierId === (int) $sup['id'] ? 'selected' : '' ?>><?= e($sup['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Ngày nhập kho <span class="text-danger">*</span></label>
                <input type="date" name="import_date" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= e($importDate) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ghi chú phiếu nhập</label>
                <input type="text" name="note" class="form-control" maxlength="255" value="<?= e($note) ?>">
            </div>
        </div>
    </div>

    <div class="card bg-surface border-secondary-subtle mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">2. Chi tiết thiết bị nhập kho (không chọn trùng sản phẩm)</span>
            <button type="button" id="btn-add-receipt-line" class="btn btn-sm btn-outline-warning"><i class="bi bi-plus-circle me-1"></i>Thêm dòng</button>
        </div>
        <div class="table-responsive">
            <table class="table table-dark align-middle mb-0">
                <thead>
                    <tr><th>Thiết bị <span class="text-danger">*</span></th><th style="width:140px;">Số lượng</th><th style="width:190px;">Đơn giá nhập (VNĐ)</th><th style="width:170px;" class="text-end">Tạm tính</th><th style="width:55px;"></th></tr>
                </thead>
                <tbody id="receipt-lines-body">
                    <?php foreach ($lines as $line): ?>
                        <tr class="receipt-line-row">
                            <td>
                                <select name="product_id[]" class="form-select form-select-sm receipt-product-select" required>
                                    <option value="">-- Chọn sản phẩm --</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= (int) $p['id'] ?>" <?= (int) $line['product_id'] === (int) $p['id'] ? 'selected' : '' ?>>[<?= e($p['code']) ?>] <?= e($p['name']) ?> (Tồn: <?= (int) $p['quantity'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="quantity[]" class="form-control form-control-sm receipt-qty" min="1" max="100000" required value="<?= (int) $line['quantity'] ?>"></td>
                            <td><input type="number" name="import_price[]" class="form-control form-control-sm receipt-price" min="0" step="1000" required value="<?= (int) $line['import_price'] ?>"></td>
                            <td class="text-end fw-semibold text-amber receipt-line-subtotal">0 đ</td>
                            <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-receipt-line">&times;</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Tổng cộng phiếu nhập (Tạm tính):</th><th class="text-end fs-5 text-amber" id="receipt-grand-total">0 đ</th><th></th></tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="text-end"><button type="submit" class="btn btn-amber px-4 py-2"><i class="bi bi-check2-circle me-1"></i>Hoàn tất &amp; Nhập kho</button></div>
</form>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
