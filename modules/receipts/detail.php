<?php
/**
 * ============================================================
 * modules/receipts/detail.php - XEM CHI TIẾT PHIẾU NHẬP KHO
 * ============================================================
 * Nhận    : GET id (ID phiếu nhập)
 * Làm     : Lấy thông tin đầu phiếu (nhà cung cấp, người lập, ngày, tổng tiền)
 *           và danh sách các dòng sản phẩm chi tiết kèm nút mở trang In
 * Trả     : Giao diện HTML chi tiết phiếu nhập
 * Bảo mật : Kiểm tra quyền Admin ở index.php, escape mọi dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc ID phiếu nhập và truy vấn thông tin đầu phiếu
$receiptId = getInt('id');
$receipt   = getOne(
    'SELECT r.*, s.name AS supplier_name, s.phone AS supplier_phone, s.address AS supplier_address, u.full_name AS creator_name
     FROM import_receipts r
     JOIN suppliers s ON s.id = r.supplier_id
     JOIN users u ON u.id = r.user_id
     WHERE r.id = ?',
    [$receiptId]
);

if (!$receipt) {
    setFlash('error', 'Không tìm thấy phiếu nhập kho.');
    redirectTo('receipts', 'list');
}

// BƯỚC 2: Lấy danh sách các dòng sản phẩm thuộc phiếu nhập này
$details = getAll(
    'SELECT d.*, p.code AS product_code, p.name AS product_name
     FROM import_receipt_details d
     JOIN products p ON p.id = d.product_id
     WHERE d.receipt_id = ?
     ORDER BY d.id ASC',
    [$receiptId]
);

$receiptCode = sprintf('PN-%06d', (int) $receipt['id']);
$pageTitle   = "Chi tiết Phiếu nhập #{$receiptCode} - ProGear Studio";
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-receipt-cutoff text-amber me-2"></i>Chi tiết Phiếu nhập <span class="text-amber font-monospace">#<?= e($receiptCode) ?></span>
        </h4>
        <p class="text-secondary small mb-0">Ngày tạo bản ghi: <?= e($receipt['created_at']) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(url('receipts', 'print', ['id' => $receiptId])) ?>" target="_blank" class="btn btn-amber btn-sm">
            <i class="bi bi-printer me-1"></i>In phiếu nhập
        </a>
        <a href="<?= e(url('receipts', 'list')) ?>" class="btn btn-outline-light btn-sm">&larr; Quay lại danh sách</a>
    </div>
</div>

<!-- THÔNG TIN ĐẦU PHIẾU -->
<div class="card bg-surface border-secondary-subtle mb-4">
    <div class="card-body row g-3">
        <div class="col-md-4">
            <div class="small text-secondary">Nhà cung cấp</div>
            <div class="fw-semibold"><?= e($receipt['supplier_name']) ?></div>
            <div class="small text-secondary"><?= e($receipt['supplier_phone']) ?> &bull; <?= e($receipt['supplier_address'] ?? '') ?></div>
        </div>
        <div class="col-md-3">
            <div class="small text-secondary">Ngày nhập kho</div>
            <div class="fw-semibold"><?= e(date('d/m/Y', strtotime($receipt['import_date']))) ?></div>
        </div>
        <div class="col-md-3">
            <div class="small text-secondary">Người lập phiếu</div>
            <div class="fw-semibold"><?= e($receipt['creator_name']) ?></div>
        </div>
        <div class="col-md-2 text-md-end">
            <div class="small text-secondary">Tổng giá trị</div>
            <div class="fs-5 fw-bold text-amber"><?= e(formatMoney($receipt['total_amount'])) ?></div>
        </div>
        <?php if (!empty($receipt['note'])): ?>
            <div class="col-12 border-top border-secondary-subtle pt-2 small">
                <strong class="text-secondary">Ghi chú:</strong> <?= e($receipt['note']) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- BẢNG DÒNG SẢN PHẨM CHI TIẾT -->
<div class="card bg-surface border-secondary-subtle">
    <div class="table-responsive">
        <table class="table table-dark align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mã SKU</th>
                    <th>Tên thiết bị</th>
                    <th class="text-center">Số lượng nhập</th>
                    <th class="text-end">Đơn giá nhập</th>
                    <th class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $idx => $item): ?>
                    <tr>
                        <td class="text-secondary"><?= $idx + 1 ?></td>
                        <td class="font-monospace text-amber"><?= e($item['product_code']) ?></td>
                        <td class="fw-medium"><?= e($item['product_name']) ?></td>
                        <td class="text-center fw-bold">+<?= (int) $item['quantity'] ?></td>
                        <td class="text-end"><?= e(formatMoney($item['import_price'])) ?></td>
                        <td class="text-end fw-semibold text-amber"><?= e(formatMoney($item['subtotal'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Tổng tiền thanh toán:</th>
                    <th class="text-end fs-5 text-amber"><?= e(formatMoney($receipt['total_amount'])) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
