<?php
/**
 * ============================================================
 * templates/product_grid.php - LƯỚI SẢN PHẨM & PHÂN TRANG
 * ============================================================
 * Nhận    : Mảng $result (từ findProducts) và mảng $filterParams (tham số URL)
 * Làm     : Hiển thị tổng số kết quả, lưới thẻ sản phẩm và thanh phân trang.
 *           Dùng chung cho cả trang catalog/list.php và API api/products.php
 * Trả     : Khối HTML danh sách sản phẩm
 * Bảo mật : Chặn mở trực tiếp, escape toàn bộ dữ liệu xuất
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

$items        = $result['items'] ?? [];
$total        = (int) ($result['total'] ?? 0);
$page         = (int) ($result['page'] ?? 1);
$pages        = (int) ($result['pages'] ?? 1);
$compareIds   = getCompareIds();
$filterParams = $filterParams ?? [];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="text-secondary small">
        Tìm thấy <strong class="text-light"><?= $total ?></strong> thiết bị phù hợp
        <?php if ($pages > 1): ?>
            (Trang <?= $page ?>/<?= $pages ?>)
        <?php endif; ?>
    </div>
</div>

<?php if (empty($items)): ?>
    <div class="card bg-surface border-secondary-subtle p-5 text-center">
        <i class="bi bi-search display-5 text-secondary mb-3"></i>
        <h5>Không tìm thấy thiết bị nào phù hợp</h5>
        <p class="text-secondary mb-3">Hãy thử xóa bớt điều kiện lọc hoặc tìm bằng từ khóa khác.</p>
        <div>
            <a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-outline-light btn-sm">Xóa toàn bộ bộ lọc</a>
        </div>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($items as $product): ?>
            <div class="col">
                <?php require ROOT_DIR . '/templates/product_card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?= renderPagination($page, $pages, array_merge($filterParams, ['module' => 'catalog', 'action' => 'list'])) ?>
<?php endif; ?>
