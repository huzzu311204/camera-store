<?php
/**
 * ============================================================
 * modules/receipts/print.php - TRANG IN PHIẾU NHẬP KHO SẠCH
 * ============================================================
 * Nhận    : GET id (ID phiếu nhập cần in)
 * Làm     : Hiển thị bản in nền trắng chữ đen rõ nét (không thanh menu),
 *           có nút bấm gọi window.print() và khu vực chữ ký xác nhận
 * Trả     : Trang HTML độc lập chuyên cho in ấn
 * Bảo mật : Kiểm tra quyền Admin ở index.php, escape mọi dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Lấy thông tin phiếu nhập và các dòng chi tiết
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
    die('Không tìm thấy phiếu nhập kho cần in.');
}

$details = getAll(
    'SELECT d.*, p.code AS product_code, p.name AS product_name
     FROM import_receipt_details d
     JOIN products p ON p.id = d.product_id
     WHERE d.receipt_id = ?
     ORDER BY d.id ASC',
    [$receiptId]
);
$receiptCode = sprintf('PN-%06d', (int) $receipt['id']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>In Phiếu Nhập Kho #<?= e($receiptCode) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; color: #000; font-family: Arial, sans-serif; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">
<div class="container" style="max-width: 850px;">
    <div class="no-print d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <a href="<?= e(url('receipts', 'detail', ['id' => $receiptId])) ?>" class="btn btn-outline-secondary btn-sm">&larr; Quay lại</a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">In phiếu ngay (Ctrl + P)</button>
    </div>

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="fw-bold mb-1">PROGEAR STUDIO</h4>
            <div class="small">Hệ thống Thiết bị Máy ảnh &amp; Phòng chụp Chuyên nghiệp</div>
        </div>
        <div class="text-end">
            <h4 class="fw-bold mb-1">PHIẾU NHẬP KHO</h4>
            <div>Mã phiếu: <strong>#<?= e($receiptCode) ?></strong></div>
            <div class="small">Ngày nhập: <?= e(date('d/m/Y', strtotime($receipt['import_date']))) ?></div>
        </div>
    </div>

    <div class="mb-3 small">
        <div><strong>Nhà cung cấp:</strong> <?= e($receipt['supplier_name']) ?> (ĐT: <?= e($receipt['supplier_phone']) ?>)</div>
        <div><strong>Địa chỉ:</strong> <?= e($receipt['supplier_address'] ?? '—') ?></div>
        <div><strong>Người lập phiếu:</strong> <?= e($receipt['creator_name']) ?></div>
        <?php if (!empty($receipt['note'])): ?>
            <div><strong>Ghi chú:</strong> <?= e($receipt['note']) ?></div>
        <?php endif; ?>
    </div>

    <table class="table table-bordered border-dark align-middle small">
        <thead class="table-light border-dark">
            <tr>
                <th>STT</th>
                <th>Mã SKU</th>
                <th>Tên thiết bị</th>
                <th class="text-center">Số lượng</th>
                <th class="text-end">Đơn giá nhập</th>
                <th class="text-end">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $idx => $item): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td class="font-monospace"><?= e($item['product_code']) ?></td>
                    <td><?= e($item['product_name']) ?></td>
                    <td class="text-center"><?= (int) $item['quantity'] ?></td>
                    <td class="text-end"><?= e(formatMoney($item['import_price'])) ?></td>
                    <td class="text-end fw-bold"><?= e(formatMoney($item['subtotal'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end">Tổng cộng tiền hàng:</th>
                <th class="text-end fs-6"><?= e(formatMoney($receipt['total_amount'])) ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="row text-center mt-5 pt-2 small">
        <div class="col-4"><strong>Người lập phiếu</strong><br><span class="text-muted">(Ký, ghi rõ họ tên)</span></div>
        <div class="col-4"><strong>Người giao hàng</strong><br><span class="text-muted">(Ký, ghi rõ họ tên)</span></div>
        <div class="col-4"><strong>Thủ kho</strong><br><span class="text-muted">(Ký, ghi rõ họ tên)</span></div>
    </div>
</div>
</body>
</html>
