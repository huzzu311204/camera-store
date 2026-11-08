<?php
/**
 * ============================================================
 * modules/compare/index.php - BẢNG SO SÁNH TỐI ĐA 3 SẢN PHẨM
 * ============================================================
 * Nhận    : GET (đọc danh sách ID từ getCompareIds() trong Session)
 * Làm     : Lấy thông tin các sản phẩm đang chọn, gộp toàn bộ tên thông số
 *           kỹ thuật thành các hàng chung, ô nào thiếu thì hiển thị dấu "—"
 * Trả     : Giao diện HTML bảng so sánh trực quan
 * Bảo mật : Chỉ hiển thị sản phẩm ACTIVE, escape mọi dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Lấy danh sách ID sản phẩm đang chọn so sánh (tối đa 3 sản phẩm ACTIVE)
$compareIds = getCompareIds();
$products   = [];
$allSpecs   = []; // danh sách tất cả tên thông số duy nhất
$specMap    = []; // $specMap[$productId][$specName] = $specValue

if (!empty($compareIds)) {
    $marks = implode(',', array_fill(0, count($compareIds), '?'));
    $rows  = getAll(
        "SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p
         JOIN categories c ON c.id = p.category_id
         LEFT JOIN brands b ON b.id = p.brand_id
         WHERE p.status = 'ACTIVE' AND p.id IN ($marks)",
        $compareIds
    );
    // Giữ đúng thứ tự người dùng đã thêm vào so sánh
    $byId = [];
    foreach ($rows as $r) {
        $byId[(int) $r['id']] = $r;
    }
    foreach ($compareIds as $id) {
        if (isset($byId[$id])) {
            $products[] = $byId[$id];
        }
    }

    // BƯỚC 2: Lấy toàn bộ thông số của các sản phẩm này và gộp tên thông số
    $specRows = getAll("SELECT product_id, spec_name, spec_value FROM product_specs WHERE product_id IN ($marks) ORDER BY id ASC", $compareIds);
    foreach ($specRows as $sr) {
        $pid   = (int) $sr['product_id'];
        $sName = trim($sr['spec_name']);
        $specMap[$pid][$sName] = $sr['spec_value'];
        if (!in_array($sName, $allSpecs, true)) {
            $allSpecs[] = $sName;
        }
    }
}

$pageTitle = 'So sánh Thiết bị - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-layout-three-columns text-amber me-2"></i>So sánh Thông số Thiết bị</h4>
        <p class="text-secondary small mb-0">Đang chọn <?= count($products) ?>/<?= MAX_COMPARE ?> thiết bị để đối chiếu trực tiếp</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!empty($products)): ?>
            <button type="button" class="btn btn-outline-danger btn-sm btn-compare-clear">
                <i class="bi bi-trash me-1"></i>Xóa toàn bộ
            </button>
        <?php endif; ?>
        <a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-amber btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Chọn thêm sản phẩm
        </a>
    </div>
</div>

<?php if (count($products) < 2): ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between">
        <div>
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Chọn thêm sản phẩm:</strong> Bạn cần chọn ít nhất 2 thiết bị (tối đa <?= MAX_COMPARE ?>) để đối chiếu bảng thông số kỹ thuật.
        </div>
        <a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-sm btn-dark">Vào danh mục chọn thêm</a>
    </div>
<?php endif; ?>

<?php if (!empty($products)): ?>
<div class="card bg-surface border-secondary-subtle">
    <div class="table-responsive">
        <table class="table table-dark table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 220px;" class="text-secondary">Tiêu chí đối chiếu</th>
                    <?php foreach ($products as $p): ?>
                        <th class="text-center" style="min-width: 240px;">
                            <div class="p-2">
                                <img src="<?= e(imageUrl($p['image'])) ?>" alt="" style="height: 110px; object-fit: contain;" class="mb-2">
                                <div class="small font-monospace text-secondary"><?= e($p['code']) ?></div>
                                <a href="<?= e(url('catalog', 'detail', ['id' => (int) $p['id']])) ?>"
                                   class="fw-bold text-light text-decoration-none d-block mb-2"><?= e($p['name']) ?></a>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-compare-remove"
                                        data-product-id="<?= (int) $p['id'] ?>">Bỏ khỏi so sánh</button>
                            </div>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th class="text-secondary">Giá niêm yết</th>
                    <?php foreach ($products as $p): ?>
                        <td class="text-center fw-bold fs-5 text-amber"><?= e(formatMoney($p['price'])) ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th class="text-secondary">Tình trạng tồn kho</th>
                    <?php foreach ($products as $p): ?>
                        <td class="text-center"><?= stockBadge($p) ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th class="text-secondary">Thương hiệu / Danh mục</th>
                    <?php foreach ($products as $p): ?>
                        <td class="text-center small"><?= e($p['brand_name'] ?? '—') ?> &bull; <?= e($p['category_name']) ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php foreach ($allSpecs as $specName): ?>
                    <tr>
                        <th class="text-secondary"><?= e($specName) ?></th>
                        <?php foreach ($products as $p): ?>
                            <?php $val = $specMap[(int) $p['id']][$specName] ?? '—'; ?>
                            <td class="text-center"><?= e($val) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
