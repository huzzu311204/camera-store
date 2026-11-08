<?php
/**
 * ============================================================
 * modules/catalog/list.php - DANH MỤC THIẾT BỊ & BỘ LỌC KHÁCH HÀNG
 * ============================================================
 * Nhận    : GET q, category_id, brand_ids[], price_min, price_max, stock, sort, page
 * Làm     : Đọc các điều kiện lọc từ URL, gọi findProducts(..., true, ...),
 *           hiển thị cột bộ lọc bên trái và lưới kết quả bên phải (SSR + AJAX)
 * Trả     : Giao diện HTML trang danh mục sản phẩm
 * Bảo mật : Chỉ lấy sản phẩm ACTIVE, escape mọi dữ liệu ra HTML bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc bộ lọc từ thanh địa chỉ URL (hỗ trợ chọn nhiều thương hiệu brand_ids[])
$rawBrands = $_GET['brand_ids'] ?? [];
if (!is_array($rawBrands)) {
    $rawBrands = [$rawBrands];
}
$selectedBrands = array_values(array_filter(array_map('intval', $rawBrands), fn($id) => $id > 0));

$filterParams = [
    'q'           => get('q'),
    'category_id' => getInt('category_id'),
    'brand_ids'   => $selectedBrands,
    'price_min'   => get('price_min'),
    'price_max'   => get('price_max'),
    'stock'       => get('stock'),
    'sort'        => get('sort', 'newest'),
];
$page = getInt('page', 1);

// BƯỚC 2: Tìm sản phẩm khớp bộ lọc (lần tải đầu tiên đã có sẵn HTML kết quả, không phụ thuộc JS)
$result     = findProducts($filterParams, true, $page, PER_PAGE_SHOP);
$categories = getCategoryTree();
$brands     = getAll('SELECT id, name FROM brands ORDER BY name ASC');

$pageTitle = 'Danh mục Thiết bị Nhiếp ảnh & Studio - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-grid-fill text-amber me-2"></i>Danh mục Thiết bị Nhiếp ảnh</h4>
        <p class="text-secondary small mb-0">Tra cứu thông số và tình trạng tồn kho thực tế tại cửa hàng</p>
    </div>
</div>

<div class="row g-4">
    <!-- CỘT TRÁI: BỘ LỌC ĐA TIÊU CHÍ (HỖ TRỢ CẢ FORM GET LẪN AJAX) -->
    <div class="col-lg-3">
        <form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" id="catalog-filter-form"
              class="card bg-surface border-secondary-subtle p-3">
            <input type="hidden" name="module" value="catalog">
            <input type="hidden" name="action" value="list">
            <input type="hidden" name="page" id="catalog-page-input" value="1">

            <div class="mb-3">
                <label class="form-label small fw-semibold">Từ khóa (Tên / Mã SKU)</label>
                <input type="search" name="q" id="catalog-search-input" class="form-control form-control-sm"
                       value="<?= e($filterParams['q']) ?>" placeholder="VD: A7M4, 24-70, Godox...">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Danh mục thiết bị</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $filterParams['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['display_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold d-block">Thương hiệu (chọn nhiều)</label>
                <div class="border border-secondary-subtle rounded p-2 bg-dark" style="max-height: 170px; overflow-y: auto;">
                    <?php foreach ($brands as $brand): ?>
                        <?php $bId = (int) $brand['id']; ?>
                        <div class="form-check small">
                            <input class="form-check-input" type="checkbox" name="brand_ids[]"
                                   value="<?= $bId ?>" id="brand-chk-<?= $bId ?>"
                                   <?= in_array($bId, $selectedBrands, true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="brand-chk-<?= $bId ?>"><?= e($brand['name']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Khoảng giá (VNĐ)</label>
                <div class="row g-1">
                    <div class="col-6">
                        <input type="number" name="price_min" class="form-control form-control-sm" min="0" step="500000"
                               value="<?= e($filterParams['price_min']) ?>" placeholder="Từ">
                    </div>
                    <div class="col-6">
                        <input type="number" name="price_max" class="form-control form-control-sm" min="0" step="500000"
                               value="<?= e($filterParams['price_max']) ?>" placeholder="Đến">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Tình trạng tồn kho</label>
                <select name="stock" class="form-select form-select-sm">
                    <option value="">Tất cả tình trạng</option>
                    <option value="in_stock" <?= $filterParams['stock'] === 'in_stock' ? 'selected' : '' ?>>Còn hàng</option>
                    <option value="low_stock" <?= $filterParams['stock'] === 'low_stock' ? 'selected' : '' ?>>Sắp hết hàng</option>
                    <option value="out_of_stock" <?= $filterParams['stock'] === 'out_of_stock' ? 'selected' : '' ?>>Hết hàng</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Sắp xếp theo</label>
                <select name="sort" class="form-select form-select-sm">
                    <option value="newest" <?= $filterParams['sort'] === 'newest' ? 'selected' : '' ?>>Mới cập nhật</option>
                    <option value="price_asc" <?= $filterParams['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                    <option value="price_desc" <?= $filterParams['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                    <option value="name_asc" <?= $filterParams['sort'] === 'name_asc' ? 'selected' : '' ?>>Tên A &rarr; Z</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-amber btn-sm">Áp dụng bộ lọc</button>
                <a href="<?= e(url('catalog', 'list')) ?>" class="btn btn-outline-secondary btn-sm">Đặt lại mặc định</a>
            </div>
        </form>
    </div>

    <!-- CỘT PHẢI: KHUNG LƯỚI SẢN PHẨM (ĐƯỢC CẬP NHẬT BẰNG AJAX KHI LỌC) -->
    <div class="col-lg-9">
        <div id="catalog-grid-box">
            <?php require ROOT_DIR . '/templates/product_grid.php'; ?>
        </div>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
