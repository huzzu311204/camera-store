<?php
/**
 * ============================================================
 * modules/receipts/list.php - DANH SÁCH PHIẾU NHẬP KHO
 * ============================================================
 * Nhận    : GET supplier_id, date_from, date_to, page
 * Làm     : Lọc danh sách phiếu nhập theo nhà cung cấp và khoảng ngày,
 *           hiển thị mã phiếu PN-000001, tổng tiền và phân trang
 * Trả     : Giao diện HTML danh sách phiếu nhập kho
 * Bảo mật : Kiểm tra quyền Admin ở index.php, dùng Prepared Statements
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc bộ lọc nhà cung cấp và khoảng ngày nhập
$supplierId = getInt('supplier_id');
$dateFrom   = get('date_from');
$dateTo     = get('date_to');
$page       = getInt('page', 1);

// BƯỚC 2: Ghép mảng điều kiện WHERE an toàn bằng dấu ?
$conditions = ['1 = 1'];
$params     = [];

if ($supplierId > 0) {
    $conditions[] = 'r.supplier_id = ?';
    $params[]     = $supplierId;
}
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $conditions[] = 'r.import_date >= ?';
    $params[]     = $dateFrom;
}
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $conditions[] = 'r.import_date <= ?';
    $params[]     = $dateTo;
}
$whereSql = implode(' AND ', $conditions);

// BƯỚC 3: Đếm tổng số phiếu và lấy danh sách theo trang
$total   = (int) getValue("SELECT COUNT(*) FROM import_receipts r WHERE $whereSql", $params);
$paging  = paginate($total, $page, PER_PAGE_ADMIN);
$sql     = "SELECT r.*, s.name AS supplier_name, u.full_name AS creator_name,
                   (SELECT COUNT(*) FROM import_receipt_details d WHERE d.receipt_id = r.id) AS item_count
            FROM import_receipts r
            JOIN suppliers s ON s.id = r.supplier_id
            JOIN users u ON u.id = r.user_id
            WHERE $whereSql
            ORDER BY r.import_date DESC, r.id DESC
            LIMIT " . (int) $paging['perPage'] . ' OFFSET ' . (int) $paging['offset'];
$receipts  = getAll($sql, $params);
$suppliers = getAll('SELECT id, name FROM suppliers ORDER BY name ASC');

$pageTitle = 'Danh sách Phiếu nhập kho - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-receipt text-amber me-2"></i>Quản lý Phiếu nhập kho</h4>
        <p class="text-secondary small mb-0">Lịch sử nhập thiết bị từ các nhà cung cấp (không cho phép sửa/xóa để bảo toàn sổ kho)</p>
    </div>
    <a href="<?= e(url('receipts', 'add')) ?>" class="btn btn-amber btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Lập phiếu nhập mới
    </a>
</div>

<!-- FORM LỌC PHIẾU NHẬP -->
<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card bg-surface border-secondary-subtle p-3 mb-4">
    <input type="hidden" name="module" value="receipts">
    <input type="hidden" name="action" value="list">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Nhà cung cấp</label>
            <select name="supplier_id" class="form-select form-select-sm">
                <option value="">-- Tất cả nhà cung cấp --</option>
                <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= (int) $sup['id'] ?>" <?= $supplierId === (int) $sup['id'] ? 'selected' : '' ?>>
                        <?= e($sup['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Từ ngày</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($dateFrom) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Đến ngày</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($dateTo) ?>">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-amber btn-sm flex-grow-1">Lọc</button>
            <a href="<?= e(url('receipts', 'list')) ?>" class="btn btn-outline-secondary btn-sm">Xóa</a>
        </div>
    </div>
</form>

<!-- BẢNG DANH SÁCH PHIẾU NHẬP -->
<div class="card bg-surface border-secondary-subtle">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Mã phiếu</th>
                    <th>Ngày nhập</th>
                    <th>Nhà cung cấp</th>
                    <th>Người lập</th>
                    <th class="text-center">Số dòng SP</th>
                    <th class="text-end">Tổng tiền</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($receipts)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-secondary">Chưa có phiếu nhập kho nào khớp điều kiện lọc.</td></tr>
                <?php endif; ?>
                <?php foreach ($receipts as $r): ?>
                    <?php $code = sprintf('PN-%06d', (int) $r['id']); ?>
                    <tr>
                        <td class="font-monospace fw-bold text-amber"><?= e($code) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($r['import_date']))) ?></td>
                        <td>
                            <div class="fw-medium"><?= e($r['supplier_name']) ?></div>
                            <div class="small text-secondary"><?= e($r['note'] ?? '') ?></div>
                        </td>
                        <td class="small text-secondary"><?= e($r['creator_name']) ?></td>
                        <td class="text-center"><span class="badge bg-secondary"><?= (int) $r['item_count'] ?></span></td>
                        <td class="text-end fw-bold text-amber"><?= e(formatMoney($r['total_amount'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(url('receipts', 'detail', ['id' => (int) $r['id']])) ?>" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-eye me-1"></i>Chi tiết
                            </a>
                            <a href="<?= e(url('receipts', 'print', ['id' => (int) $r['id']])) ?>" target="_blank" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($paging['page'], $paging['pages'], ['module' => 'receipts', 'action' => 'list', 'supplier_id' => $supplierId, 'date_from' => $dateFrom, 'date_to' => $dateTo]) ?>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
