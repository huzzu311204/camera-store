<?php
/**
 * ============================================================
 * modules/home/index.php - TRANG CHỦ CỬA HÀNG PROGEAR STUDIO
 * ============================================================
 * Nhận    : GET (không cần tham số)
 * Làm     : Lấy danh sách danh mục kèm số lượng sản phẩm, 6 thiết bị
 *           ACTIVE mới nhất và danh sách "Đã xem gần đây" từ Session
 * Trả     : Giao diện trang chủ gồm Hero banner, Danh mục, Sản phẩm mới, Đã xem
 * Bảo mật : Chỉ hiển thị sản phẩm ACTIVE, escape toàn bộ dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Lấy danh sách danh mục gốc kèm tổng số sản phẩm đang kinh doanh
$categories = getAll(
    "SELECT c.id, c.name, c.description,
            (SELECT COUNT(*) FROM products p
             WHERE p.status = 'ACTIVE'
               AND (p.category_id = c.id OR p.category_id IN (SELECT sub.id FROM categories sub WHERE sub.parent_id = c.id))
            ) AS active_count
     FROM categories c
     WHERE c.parent_id IS NULL
     ORDER BY c.id ASC"
);

// BƯỚC 2: Lấy 6 sản phẩm ACTIVE mới cập nhật nhất và gắn 3 thông số đầu tiên
$latestResult   = findProducts(['sort' => 'newest'], true, 1, 6);
$latestProducts = $latestResult['items'];
$compareIds     = getCompareIds();

// BƯỚC 3: Lấy danh sách thiết bị khách đã xem gần đây trong phiên làm việc
$recentProducts = getRecentProducts();

$pageTitle = 'ProGear Studio - Thiết bị Máy ảnh, Ống kính & Ánh sáng Chuyên nghiệp';
require ROOT_DIR . '/templates/header.php';
?>

<!-- KHỐI 1: HERO BANNER GIỚI THIỆU -->
<section class="p-4 p-md-5 mb-4 rounded-3 bg-surface border border-secondary-subtle">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark mb-2">CHÍNH HÃNG &bull; TỒN KHO THỰC TẾ</span>
            <h1 class="display-6 fw-bold mb-3">Hệ thống Thiết bị Nhiếp ảnh &amp; Studio <span class="text-amber">ProGear</span></h1>
            <p class="text-secondary mb-4">
                Tra cứu thông số kỹ thuật chuẩn xác, kiểm tra tình trạng tồn kho theo thời gian thực
                và đặt bộ thiết bị phù hợp cho mọi dự án quay chụp chuyên nghiệp.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-amber px-4">
                    <i class="bi bi-grid-fill me-1"></i>Khám phá Danh mục
                </a>
                <a href="<?= e(url('compare', 'index')) ?>" class="btn btn-outline-light px-3">
                    <i class="bi bi-layout-three-columns me-1"></i>So sánh Thiết bị
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-center">
            <img src="<?= e(imageUrl('sony-a7m4.svg')) ?>" alt="ProGear Camera" class="img-fluid" style="max-height: 200px;">
        </div>
    </div>
</section>

<!-- KHỐI 2: DANH MỤC THIẾT BỊ CHÍNH -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-collection text-amber me-2"></i>Danh mục Thiết bị</h4>
        <a href="<?= e(url('catalog', 'list')) ?>" class="small text-amber text-decoration-none">Xem tất cả &rarr;</a>
    </div>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col">
                <a href="<?= e(url('catalog', 'list', ['category_id' => (int) $cat['id']])) ?>"
                   class="card h-100 bg-surface border-secondary-subtle text-decoration-none p-3 product-card">
                    <div class="fw-semibold text-light mb-1"><?= e($cat['name']) ?></div>
                    <div class="small text-secondary mb-2 text-truncate"><?= e($cat['description'] ?? '') ?></div>
                    <div class="mt-auto small text-amber fw-semibold"><?= (int) $cat['active_count'] ?> thiết bị</div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- KHỐI 3: 6 SẢN PHẨM MỚI NHẤT -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-stars text-amber me-2"></i>Thiết bị Mới Cập Nhật</h4>
        <a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-sm btn-outline-light">Xem toàn bộ kho</a>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($latestProducts as $product): ?>
            <div class="col">
                <?php require ROOT_DIR . '/templates/product_card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- KHỐI 4: ĐÃ XEM GẦN ĐÂY (SESSION) -->
<?php if (!empty($recentProducts)): ?>
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-clock-history text-amber me-2"></i>Đã xem gần đây</h5>
        <form method="post" action="<?= e(url('catalog', 'clear_recent')) ?>">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-sm btn-outline-secondary">Xóa lịch sử xem</button>
        </form>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <?php foreach ($recentProducts as $recent): ?>
            <div class="col">
                <a href="<?= e(url('catalog', 'detail', ['id' => (int) $recent['id']])) ?>"
                   class="card h-100 bg-surface border-secondary-subtle text-decoration-none p-2 product-card">
                    <div class="text-center p-2">
                        <img src="<?= e(imageUrl($recent['image'])) ?>" alt="<?= e($recent['name']) ?>" style="height: 80px; object-fit: contain;">
                    </div>
                    <div class="small text-light text-truncate fw-medium"><?= e($recent['name']) ?></div>
                    <div class="small text-amber fw-bold"><?= e(formatMoney($recent['price'])) ?></div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
