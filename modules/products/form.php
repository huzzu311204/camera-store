<?php
/**
 * ============================================================
 * modules/products/form.php - BIỂU MẪU THÊM / SỬA SẢN PHẨM
 * ============================================================
 * Nhận    : GET id (nếu sửa sản phẩm đã có)
 * Làm     : Hiển thị form thông tin sản phẩm, upload ảnh và bảng thông số động.
 *           Khi sửa: KHÔNG cho sửa trực tiếp cột quantity (chỉ đổi qua kho)
 * Trả     : Giao diện HTML form sản phẩm kèm kiểm tra trùng SKU bằng AJAX
 * Bảo mật : Kiểm tra quyền Admin ở index.php, kèm csrfField() và escape e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Kiểm tra chế độ Thêm mới hay Sửa (?id=...)
$productId = getInt('id');
$product   = $productId > 0 ? getOne('SELECT * FROM products WHERE id = ?', [$productId]) : null;
if ($productId > 0 && !$product) {
    setFlash('error', 'Không tìm thấy sản phẩm cần chỉnh sửa.');
    redirectTo('products', 'list');
}
$isEdit = ($product !== null);

// BƯỚC 2: Lấy danh sách danh mục, thương hiệu, nhà cung cấp và thông số kỹ thuật hiện có
$categories = getCategoryTree();
$brands     = getAll('SELECT id, name FROM brands ORDER BY name ASC');
$suppliers  = getAll('SELECT id, name FROM suppliers ORDER BY name ASC');
$specs      = $isEdit
    ? getAll('SELECT spec_name, spec_value FROM product_specs WHERE product_id = ? ORDER BY id ASC', [$productId])
    : [['spec_name' => 'Ngàm', 'spec_value' => ''], ['spec_name' => 'Cảm biến', 'spec_value' => '']];
if (empty($specs)) {
    $specs = [['spec_name' => '', 'spec_value' => '']];
}

$pageTitle = ($isEdit ? 'Sửa sản phẩm: ' . $product['name'] : 'Thêm sản phẩm mới') . ' - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-camera text-amber me-2"></i><?= $isEdit ? 'Chỉnh sửa thiết bị #' . (int) $product['id'] : 'Thêm thiết bị mới' ?>
        </h4>
        <p class="text-secondary small mb-0">Điền thông tin cơ bản, ảnh đại diện và bảng thông số kỹ thuật</p>
    </div>
    <a href="<?= e(url('products', 'list')) ?>" class="btn btn-outline-light btn-sm">&larr; Quay lại danh sách</a>
</div>

<form method="post" action="<?= e(url('products', 'save')) ?>" enctype="multipart/form-data">
    <?= csrfField() ?>
    <input type="hidden" name="id" id="product-id" value="<?= $isEdit ? (int) $product['id'] : 0 ?>">

    <div class="row g-4">
        <!-- CỘT TRÁI: THÔNG TIN CHÍNH & THÔNG SỐ KỸ THUẬT -->
        <div class="col-lg-8">
            <div class="card bg-surface border-secondary-subtle mb-4">
                <div class="card-header fw-semibold">1. Thông tin định danh &amp; phân loại</div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label for="sku-input" class="form-label">Mã SKU <span class="text-danger">*</span></label>
                        <input type="text" id="sku-input" name="code" class="form-control font-monospace"
                               maxlength="50" required value="<?= e($product['code'] ?? '') ?>" placeholder="VD: CAM-SN-A7M4">
                        <div id="sku-feedback" class="form-text small"></div>
                    </div>
                    <div class="col-md-8">
                        <label for="prod-name" class="form-label">Tên thiết bị <span class="text-danger">*</span></label>
                        <input type="text" id="prod-name" name="name" class="form-control"
                               maxlength="200" required value="<?= e($product['name'] ?? '') ?>" placeholder="VD: Sony Alpha A7 Mark IV (Body)">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= (int) ($product['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= e($cat['display_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Thương hiệu</label>
                        <select name="brand_id" class="form-select">
                            <option value="0">-- Chưa chọn hãng --</option>
                            <?php foreach ($brands as $b): ?>
                                <option value="<?= (int) $b['id'] ?>" <?= (int) ($product['brand_id'] ?? 0) === (int) $b['id'] ? 'selected' : '' ?>>
                                    <?= e($b['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nhà cung cấp <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php foreach ($suppliers as $s): ?>
                                <option value="<?= (int) $s['id'] ?>" <?= (int) ($product['supplier_id'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>>
                                    <?= e($s['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Mô tả chi tiết thiết bị</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Đặc điểm nổi bật, phụ kiện đi kèm..."><?= e($product['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- BẢNG THÔNG SỐ KỸ THUẬT ĐỘNG -->
            <div class="card bg-surface border-secondary-subtle">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Thông số kỹ thuật (Dùng cho So sánh &amp; Gợi ý cùng Ngàm)</span>
                    <button type="button" id="btn-add-spec" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-plus-circle me-1"></i>Thêm dòng thông số
                    </button>
                </div>
                <div class="card-body">
                    <div id="specs-container">
                        <?php foreach ($specs as $spec): ?>
                            <div class="row g-2 mb-2 spec-row align-items-center">
                                <div class="col-5">
                                    <input type="text" name="spec_name[]" class="form-control form-control-sm"
                                           maxlength="100" value="<?= e($spec['spec_name']) ?>" placeholder="Tên thông số (VD: Ngàm, Cảm biến)">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="spec_value[]" class="form-control form-control-sm"
                                           maxlength="255" value="<?= e($spec['spec_value']) ?>" placeholder="Giá trị (VD: Sony E, Full-Frame)">
                                </div>
                                <div class="col-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-spec">&times;</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: GIÁ BÁN, TỒN KHO & UPLOAD ẢNH -->
        <div class="col-lg-4">
            <div class="card bg-surface border-secondary-subtle mb-4">
                <div class="card-header fw-semibold">3. Giá bán &amp; Kiểm soát tồn kho</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Giá bán niêm yết (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" min="0" step="1000" required
                               value="<?= (int) ($product['price'] ?? 0) ?>">
                    </div>

                    <?php if (!$isEdit): ?>
                        <div class="mb-3">
                            <label class="form-label">Số lượng tồn đầu kỳ</label>
                            <input type="number" name="initial_quantity" class="form-control" min="0" max="100000" value="0">
                            <div class="form-text small">Nếu &gt; 0, hệ thống tự động ghi sổ kho "Tồn đầu kỳ".</div>
                        </div>
                    <?php else: ?>
                        <div class="mb-3 p-2 rounded bg-dark border border-secondary-subtle">
                            <div class="small text-secondary">Số lượng tồn kho hiện tại:</div>
                            <div class="fs-5 fw-bold text-amber"><?= (int) $product['quantity'] ?> sản phẩm</div>
                            <div class="small text-secondary mt-1">Tồn kho chỉ thay đổi qua Phiếu nhập hoặc Xuất/Điều chỉnh kho.</div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Ngưỡng cảnh báo sắp hết</label>
                        <input type="number" name="min_stock" class="form-control" min="0" required
                               value="<?= (int) ($product['min_stock'] ?? 2) ?>">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Trạng thái kinh doanh</label>
                        <select name="status" class="form-select">
                            <option value="ACTIVE" <?= ($product['status'] ?? 'ACTIVE') === 'ACTIVE' ? 'selected' : '' ?>>Đang kinh doanh (ACTIVE)</option>
                            <option value="INACTIVE" <?= ($product['status'] ?? '') === 'INACTIVE' ? 'selected' : '' ?>>Ngừng kinh doanh (INACTIVE)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card bg-surface border-secondary-subtle mb-4">
                <div class="card-header fw-semibold">4. Ảnh đại diện thiết bị</div>
                <div class="card-body text-center">
                    <img src="<?= e(imageUrl($product['image'] ?? '')) ?>" alt="Preview"
                         class="img-fluid rounded bg-dark p-2 mb-3" style="max-height: 150px;">
                    <input type="file" name="image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text small text-start mt-1">Chấp nhận JPG, PNG, WEBP tối đa 2 MB (từ chối SVG/script).</div>
                </div>
            </div>

            <button type="submit" class="btn btn-amber w-100 py-2">
                <i class="bi bi-save me-1"></i><?= $isEdit ? 'Lưu cập nhật thiết bị' : 'Tạo sản phẩm mới' ?>
            </button>
        </div>
    </div>
</form>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
