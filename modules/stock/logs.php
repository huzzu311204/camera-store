<?php
/**
 * ============================================================
 * modules/stock/logs.php - LỊCH SỬ BIẾN ĐỘNG TỒN KHO
 * ============================================================
 * Nhận    : GET product_id, type, date_from, date_to, page
 * Làm     : Lọc nhật ký biến động tồn kho theo sản phẩm, loại giao dịch
 *           (IMPORT/EXPORT/ADJUSTMENT) và khoảng ngày, có phân trang
 * Trả     : Giao diện HTML bảng lịch sử kho
 * Bảo mật : Kiểm tra quyền Admin ở index.php, Prepared Statements
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc các tham số lọc từ URL
$productId = getInt('product_id');
$type      = get('type');
$dateFrom  = get('date_from');
$dateTo    = get('date_to');
$page      = getInt('page', 1);

// BƯỚC 2: Ghép mảng điều kiện WHERE an toàn
$conditions = ['1 = 1'];
$params     = [];

if ($productId > 0) {
    $conditions[] = 'l.product_id = ?';
    $params[]     = $productId;
}
if (in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)) {
    $conditions[] = 'l.type = ?';
    $params[]     = $type;
}
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $conditions[] = 'DATE(l.created_at) >= ?';
    $params[]     = $dateFrom;
}
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $conditions[] = 'DATE(l.created_at) <= ?';
    $params[]     = $dateTo;
}
$whereSql = implode(' AND ', $conditions);

// BƯỚC 3: Đếm tổng số dòng log và lấy dữ liệu theo trang
$total  = (int) getValue("SELECT COUNT(*) FROM stock_logs l WHERE $whereSql", $params);
$paging = paginate($total, $page, PER_PAGE_ADMIN);
$sql    = "SELECT l.*, p.code AS product_code, p.name AS product_name, u.full_name AS user_name
           FROM stock_logs l
           JOIN products p ON p.id = l.product_id
           JOIN users u ON u.id = l.user_id
           WHERE $whereSql
           ORDER BY l.created_at DESC, l.id DESC
           LIMIT " . (int) $paging['perPage'] . ' OFFSET ' . (int) $paging['offset'];
$logs     = getAll($sql, $params);
$products = getAll('SELECT id, code, name FROM products ORDER BY name ASC');

$pageTitle = 'Lịch sử Biến động Tồn kho - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-clock-history text-amber me-2"></i>Lịch sử Biến động Tồn kho</h4>
        <p class="text-secondary small mb-0">Mọi thay đổi số lượng tồn đều được lưu vết tự động (Tổng cộng <?= $total ?> bản ghi)</p>
    </div>
</div>

<!-- THANH LỌC LỊCH SỬ KHO -->
<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card bg-surface border-secondary-subtle p-3 mb-4">
    <input type="hidden" name="module" value="stock">
    <input type="hidden" name="action" value="logs">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Thiết bị</label>
            <select name="product_id" class="form-select form-select-sm">
                <option value="">-- Tất cả thiết bị --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= $productId === (int) $p['id'] ? 'selected' : '' ?>>
                        [<?= e($p['code']) ?>] <?= e($p['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Loại giao dịch</label>
            <select name="type" class="form-select form-select-sm">
                <option value="">-- Tất cả loại --</option>
                <option value="IMPORT" <?= $type === 'IMPORT' ? 'selected' : '' ?>>Nhập kho (IMPORT)</option>
                <option value="EXPORT" <?= $type === 'EXPORT' ? 'selected' : '' ?>>Xuất kho (EXPORT)</option>
                <option value="ADJUSTMENT" <?= $type === 'ADJUSTMENT' ? 'selected' : '' ?>>Điều chỉnh (ADJUSTMENT)</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Từ ngày</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($dateFrom) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Đến ngày</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($dateTo) ?>">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-amber btn-sm flex-grow-1">Lọc</button>
            <a href="<?= e(url('stock', 'logs')) ?>" class="btn btn-outline-secondary btn-sm">Xóa</a>
        </div>
    </div>
</form>

<!-- BẢNG NHẬT KÝ BIẾN ĐỘNG TỒN KHO -->
<div class="card bg-surface border-secondary-subtle">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Thời điểm</th>
                    <th>Thiết bị</th>
                    <th class="text-center">Loại</th>
                    <th class="text-center">Thay đổi</th>
                    <th class="text-center">Tồn trước &rarr; sau</th>
                    <th>Lý do &amp; Người thực hiện</th>
                    <th class="text-end">Phiếu nhập</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-secondary">Không tìm thấy dòng lịch sử kho nào phù hợp.</td></tr>
                <?php endif; ?>
                <?php foreach ($logs as $log): ?>
                    <?php
                    $change = (int) $log['change_qty'];
                    $sign   = $change > 0 ? '+' . $change : (string) $change;
                    $color  = $change > 0 ? 'text-success' : 'text-danger';
                    $badge  = $log['type'] === 'IMPORT' ? 'bg-success' : ($log['type'] === 'EXPORT' ? 'bg-danger' : 'bg-info text-dark');
                    ?>
                    <tr>
                        <td class="small text-secondary text-nowrap"><?= e(date('d/m/Y H:i', strtotime($log['created_at']))) ?></td>
                        <td>
                            <div class="fw-medium"><?= e($log['product_name']) ?></div>
                            <div class="small font-monospace text-amber"><?= e($log['product_code']) ?></div>
                        </td>
                        <td class="text-center"><span class="badge <?= $badge ?>"><?= e($log['type']) ?></span></td>
                        <td class="text-center fw-bold fs-6 <?= $color ?>"><?= e($sign) ?></td>
                        <td class="text-center text-secondary">
                            <?= (int) $log['quantity_before'] ?> &rarr; <strong class="text-light"><?= (int) $log['quantity_after'] ?></strong>
                        </td>
                        <td>
                            <div><?= e($log['reason']) ?></div>
                            <div class="small text-secondary">Bởi: <?= e($log['user_name']) ?></div>
                        </td>
                        <td class="text-end">
                            <?php if (!empty($log['receipt_id'])): ?>
                                <a href="<?= e(url('receipts', 'detail', ['id' => (int) $log['receipt_id']])) ?>"
                                   class="badge bg-dark border border-warning text-amber text-decoration-none font-monospace">
                                    #<?= e(sprintf('PN-%06d', (int) $log['receipt_id'])) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-secondary small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($paging['page'], $paging['pages'], ['module' => 'stock', 'action' => 'logs', 'product_id' => $productId, 'type' => $type, 'date_from' => $dateFrom, 'date_to' => $dateTo]) ?>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
