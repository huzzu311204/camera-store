<?php
/**
 * ============================================================
 * modules/brands/list.php - QUẢN LÝ THƯƠNG HIỆU (HÃNG SẢN XUẤT)
 * ============================================================
 * Nhận    : GET edit (ID thương hiệu cần sửa, nếu có)
 * Làm     : Lấy danh sách thương hiệu kèm số sản phẩm (COUNT),
 *           hiển thị form Thêm/Sửa dùng chung và bảng danh sách
 * Trả     : Giao diện HTML quản lý thương hiệu + Modal xác nhận xóa
 * Bảo mật : Kiểm tra quyền Admin ở index.php, escape mọi dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Lấy danh sách thương hiệu kèm số lượng sản phẩm của từng hãng
$brands = getAll(
    'SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) AS product_count
     FROM brands b
     ORDER BY b.name ASC'
);

// BƯỚC 2: Kiểm tra nếu đang ở chế độ sửa (?edit=ID)
$editId       = getInt('edit');
$editingBrand = $editId > 0 ? getOne('SELECT * FROM brands WHERE id = ?', [$editId]) : null;
$isEdit       = ($editingBrand !== null);

$pageTitle = 'Quản lý Thương hiệu - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-award text-amber me-2"></i>Quản lý Thương hiệu</h4>
        <p class="text-secondary small mb-0">Các hãng sản xuất máy ảnh, ống kính và phụ kiện phòng chụp</p>
    </div>
    <?php if ($isEdit): ?>
        <a href="<?= e(url('brands', 'list')) ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Chuyển sang Thêm mới
        </a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <!-- CỘT TRÁI: FORM THÊM / SỬA THƯƠNG HIỆU -->
    <div class="col-lg-4">
        <div class="card bg-surface border-secondary-subtle">
            <div class="card-header fw-semibold">
                <?= $isEdit ? 'Sửa thương hiệu #' . (int) $editingBrand['id'] : 'Thêm thương hiệu mới' ?>
            </div>
            <div class="card-body">
                <form method="post" action="<?= e(url('brands', 'save')) ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $isEdit ? (int) $editingBrand['id'] : 0 ?>">

                    <div class="mb-3">
                        <label for="brand-name" class="form-label">Tên thương hiệu <span class="text-danger">*</span></label>
                        <input type="text" id="brand-name" name="name" class="form-control" maxlength="100" required
                               value="<?= e($editingBrand['name'] ?? '') ?>" placeholder="VD: Sony, Canon, Sigma...">
                    </div>

                    <div class="mb-3">
                        <label for="brand-logo" class="form-label">Tên file Logo / Ghi chú</label>
                        <input type="text" id="brand-logo" name="logo" class="form-control" maxlength="255"
                               value="<?= e($editingBrand['logo'] ?? '') ?>" placeholder="VD: sony.png (không bắt buộc)">
                    </div>

                    <button type="submit" class="btn btn-amber w-100">
                        <i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Cập nhật thương hiệu' : 'Thêm thương hiệu' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- CỘT PHẢI: BẢNG DANH SÁCH THƯƠNG HIỆU -->
    <div class="col-lg-8">
        <div class="card bg-surface border-secondary-subtle">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên thương hiệu</th>
                            <th>Logo</th>
                            <th class="text-center">Số sản phẩm</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $brand): ?>
                            <tr>
                                <td class="text-secondary">#<?= (int) $brand['id'] ?></td>
                                <td class="fw-semibold text-light"><?= e($brand['name']) ?></td>
                                <td class="small text-secondary font-monospace"><?= e($brand['logo'] ?? '—') ?></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= (int) $brand['product_count'] ?></span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('brands', 'list', ['edit' => (int) $brand['id']])) ?>"
                                       class="btn btn-sm btn-outline-light">Sửa</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-open-delete"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-id="<?= (int) $brand['id'] ?>"
                                            data-name="<?= e($brand['name']) ?>">Xóa</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL XÁC NHẬN XÓA THƯƠNG HIỆU -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('brands', 'delete')) ?>" class="modal-content bg-surface">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="delete-target-id" value="0">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa thương hiệu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Bạn có chắc chắn muốn xóa thương hiệu <strong id="delete-target-name" class="text-amber"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-danger">Xác nhận xóa</button>
            </div>
        </form>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
