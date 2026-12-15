<?php
/**
 * modules/catalog/detail.php - CHI TIẾT SẢN PHẨM & GỢI Ý CÙNG NGÀM
 * Nhận : GET id (ID sản phẩm)
 * Làm  : Lấy sản phẩm ACTIVE (không có hoặc INACTIVE -> 404), lưu Đã xem gần đây,
 *        lấy thông số kỹ thuật và gợi ý tối đa 4 sản phẩm cùng Ngàm khác danh mục
 * Trả  : Giao diện HTML chi tiết sản phẩm
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Tìm sản phẩm đang kinh doanh (ACTIVE) theo ID; không có thì trả về 404
$productId = getInt('id');
$product   = getOne(
    "SELECT p.*, c.name AS category_name, b.name AS brand_name, s.name AS supplier_name
     FROM products p JOIN categories c ON c.id = p.category_id
     LEFT JOIN brands b ON b.id = p.brand_id JOIN suppliers s ON s.id = p.supplier_id
     WHERE p.id = ? AND p.status = 'ACTIVE'",
    [$productId]
);

if (!$product) {
    http_response_code(404);
    $pageTitle = '404 - Không tìm thấy sản phẩm';
    require ROOT_DIR . '/templates/header.php';
    echo '<div class="text-center py-5"><h3>Không tìm thấy thiết bị</h3><p class="text-secondary">Thiết bị không tồn tại hoặc đã ngừng kinh doanh.</p><a href="' . e(url('catalog', 'list')) . '" class="btn btn-primary">Xem danh mục</a></div>';
    require ROOT_DIR . '/templates/footer.php';
    exit;
}

// BƯỚC 2: Ghi nhận vào "Đã xem gần đây" và lấy thông số kỹ thuật
pushRecent($productId);
$specs      = getAll('SELECT spec_name, spec_value FROM product_specs WHERE product_id = ? ORDER BY id ASC', [$productId]);
$compareIds = getCompareIds();
$inCompare  = in_array($productId, $compareIds, true);

// BƯỚC 3: Tìm thông số "Ngàm" của sản phẩm để gợi ý thiết bị đi kèm (Mục 9.4)
$mountValue = '';
foreach ($specs as $spec) {
    if (mb_strtolower(trim($spec['spec_name']), 'UTF-8') === 'ngàm') {
        $mountValue = trim($spec['spec_value']);
        break;
    }
}

$relatedProducts = [];
if ($mountValue !== '') {
    $relatedProducts = getAll(
        "SELECT DISTINCT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id
         JOIN product_specs ps ON ps.product_id = p.id
         WHERE p.status = 'ACTIVE' AND p.id <> ? AND p.category_id <> ? AND ps.spec_name = 'Ngàm' AND ps.spec_value = ?
         ORDER BY (p.quantity > 0) DESC, p.updated_at DESC LIMIT 4",
        [$productId, (int) $product['category_id'], $mountValue]
    );
}
if (empty($relatedProducts)) {
    $relatedProducts = getAll(
        "SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id
         WHERE p.status = 'ACTIVE' AND p.id <> ? AND p.category_id = ?
         ORDER BY (p.quantity > 0) DESC, p.updated_at DESC LIMIT 4",
        [$productId, (int) $product['category_id']]
    );
}
attachSpecs($relatedProducts);

$pageTitle = $product['name'] . ' - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(url('home')) ?>" class="text-secondary text-decoration-none">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="<?= e(url('catalog', 'list', ['category_id' => (int) $product['category_id']])) ?>" class="text-secondary text-decoration-none"><?= e($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active text-dark"><?= e($product['name']) ?></li>
    </ol>
</nav>

<div class="card bg-white shadow-sm p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5 text-center bg-light border rounded p-4">
            <img src="<?= e(imageUrl($product['image'])) ?>" alt="<?= e($product['name']) ?>" class="img-fluid" style="max-height: 280px; object-fit: contain;">
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge text-bg-light border text-dark font-monospace"><?= e($product['code']) ?></span>
                <?= stockBadge($product) ?>
                <?php if ($mountValue !== ''): ?><span class="badge bg-secondary">Ngàm: <?= e($mountValue) ?></span><?php endif; ?>
            </div>
            <h3 class="fw-bold mb-2"><?= e($product['name']) ?></h3>
            <div class="text-secondary small mb-3">
                Thương hiệu: <strong class="text-dark"><?= e($product['brand_name'] ?? 'Chưa rõ') ?></strong>
                &bull; Danh mục: <strong class="text-dark"><?= e($product['category_name']) ?></strong>
                &bull; Phân phối: <strong class="text-dark"><?= e($product['supplier_name']) ?></strong>
            </div>
            <div class="display-6 fw-bold text-primary mb-3"><?= e(formatMoney($product['price'])) ?></div>
            <p class="text-secondary mb-4"><?= nl2br(e($product['description'] ?? 'Chưa có mô tả chi tiết.')) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <form method="post" action="<?= e(url('compare', 'update')) ?>" class="d-inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="compare_action" value="toggle">
                    <input type="hidden" name="product_id" value="<?= $productId ?>">
                    <button type="submit" class="btn <?= $inCompare ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <i class="bi bi-layout-three-columns me-1"></i><?= $inCompare ? 'Đã chọn so sánh' : 'Thêm vào so sánh' ?>
                    </button>
                </form>
                <a href="<?= e(url('compare', 'index')) ?>" class="btn btn-outline-secondary">Mở bảng so sánh</a>
            </div>
        </div>
    </div>
</div>

<div class="card bg-white shadow-sm mb-5">
    <div class="card-header fw-semibold"><i class="bi bi-sliders text-primary me-2"></i>Thông số kỹ thuật chi tiết</div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <tbody>
                <?php if (empty($specs)): ?><tr><td class="text-secondary py-3">Đang cập nhật thông số kỹ thuật.</td></tr><?php endif; ?>
                <?php foreach ($specs as $spec): ?>
                    <tr><th style="width: 30%;" class="text-secondary"><?= e($spec['spec_name']) ?></th><td><?= e($spec['spec_value']) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($relatedProducts)): ?>
<section class="mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-link-45deg text-primary me-1"></i><?= $mountValue !== '' ? 'Thiết bị tương thích cùng Ngàm (' . e($mountValue) . ')' : 'Thiết bị cùng danh mục' ?></h5>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
        <?php foreach ($relatedProducts as $product): ?>
            <div class="col"><?php require ROOT_DIR . '/templates/product_card.php'; ?></div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
