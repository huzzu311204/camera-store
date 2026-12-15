<?php
/**
 * templates/product_card.php - THẺ HIỂN THỊ 1 SẢN PHẨM NGOÀI CỬA HÀNG
 * Nhận : Mảng $product và mảng $compareIds (danh sách ID đang so sánh)
 * Làm  : Hiển thị ảnh, mã SKU, tên, hãng, giá, nhãn tồn kho, 3 thông số và nút So sánh
 * Trả  : Khối HTML .card của 1 sản phẩm
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

$compareIds = $compareIds ?? getCompareIds();
$inCompare  = in_array((int) $product['id'], $compareIds, true);
$detailLink = url('catalog', 'detail', ['id' => (int) $product['id']]);
$specs      = $product['specs'] ?? [];
?>
<div class="card h-100 product-card shadow-sm">
    <a href="<?= e($detailLink) ?>" class="product-thumb-wrap text-decoration-none">
        <img src="<?= e(imageUrl($product['image'] ?? '')) ?>" alt="<?= e($product['name']) ?>" class="card-img-top product-thumb" loading="lazy">
    </a>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
            <span class="badge text-bg-light border text-secondary font-monospace"><?= e($product['code']) ?></span>
            <?= stockBadge($product) ?>
        </div>
        <div class="small text-secondary mb-1"><?= e($product['brand_name'] ?? 'Chưa rõ hãng') ?> &bull; <?= e($product['category_name'] ?? '') ?></div>
        <h6 class="card-title mb-2"><a href="<?= e($detailLink) ?>" class="text-dark text-decoration-none stretched-link-title"><?= e($product['name']) ?></a></h6>

        <?php if (!empty($specs)): ?>
            <ul class="list-unstyled small text-secondary mb-3 border-top pt-2">
                <?php foreach ($specs as $spec): ?>
                    <li class="text-truncate"><strong class="text-dark"><?= e($spec['spec_name']) ?>:</strong> <?= e($spec['spec_value']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
            <span class="fs-6 fw-bold text-primary"><?= e(formatMoney($product['price'])) ?></span>
            <div class="d-flex gap-1">
                <form method="post" action="<?= e(url('compare', 'update')) ?>" class="d-inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="compare_action" value="toggle">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <button type="submit" class="btn btn-sm <?= $inCompare ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        <i class="bi bi-layout-three-columns"></i> <?= $inCompare ? 'Đã chọn' : 'So sánh' ?>
                    </button>
                </form>
                <a href="<?= e($detailLink) ?>" class="btn btn-sm btn-outline-secondary">Chi tiết</a>
            </div>
        </div>
    </div>
</div>
