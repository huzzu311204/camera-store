<?php
/**
 * ============================================================
 * modules/categories/list.php - QUẢN LÝ DANH MỤC (CÂY 2 CẤP)
 * ============================================================
 * Nhận    : GET edit (ID danh mục cần sửa, nếu có)
 * Làm     : Lấy cây danh mục 2 cấp kèm số lượng sản phẩm, hiển thị
 *           form Thêm/Sửa dùng chung bên trái và bảng danh sách bên phải
 * Trả     : Giao diện HTML quản lý danh mục + Modal xác nhận xóa
 * Bảo mật : Đã kiểm tra quyền Admin ở index.php, escape dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Lấy cây danh mục 2 cấp và danh sách các danh mục gốc (làm lựa chọn Cha)
$categories  = getCategoryTree();
$rootCats    = getAll('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY name ASC');

// BƯỚC 2: Nếu trên URL có ?edit=ID thì lấy thông tin danh mục đó để điền sẵn vào form
$editId      = getInt('edit');
$editingCat  = $editId > 0 ? getOne('SELECT * FROM categories WHERE id = ?', [$editId]) : null;
$isEdit      = ($editingCat !== null);

$pageTitle = 'Quản lý Danh mục Thiết bị - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-diagram-2 text-amber me-2"></i>Quản lý Danh mục Thiết bị</h4>
        <p class="text-secondary small mb-0">Hỗ trợ phân cấp 2 tầng (Danh mục gốc &rarr; Danh mục con)</p>
    </div>
    <?php if ($isEdit): ?>
        <a href="<?= e(url('categories', 'list')) ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Chuyển sang Thêm mới
        </a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <!-- CỘT TRÁI: FORM THÊM / SỬA DÙNG CHUNG -->
    <div class="col-lg-4">
        <div class="card bg-surface border-secondary-subtle">
            <div class="card-header fw-semibold">
                <?= $isEdit ? 'Sửa danh mục #' . (int) $editingCat['id'] : 'Thêm danh mục mới' ?>
            </div>
            <div class="card-body">
                <form method="post" action="<?= e(url('categories', 'save')) ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $isEdit ? (int) $editingCat['id'] : 0 ?>">

                    <div class="mb-3">
                        <label for="cat-name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" id="cat-name" name="name" class="form-control" maxlength="120" required
                               value="<?= e($editingCat['name'] ?? '') ?>" placeholder="VD: Ống kính Mirrorless">
                    </div>

                    <div class="mb-3">
                        <label for="cat-parent" class="form-label">Danh mục cha (tối đa 2 cấp)</label>
                        <select id="cat-parent" name="parent_id" class="form-select">
                            <option value="0">-- Là danh mục gốc (Cấp 1) --</option>
                            <?php foreach ($rootCats as $root): ?>
                                <?php if (!$isEdit || (int) $root['id'] !== (int) $editingCat['id']): ?>
                                    <option value="<?= (int) $root['id'] ?>"
                                        <?= (int) ($editingCat['parent_id'] ?? 0) === (int) $root['id'] ? 'selected' : '' ?>>
                                        <?= e($root['name']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="cat-desc" class="form-label">Mô tả ngắn</label>
                        <textarea id="cat-desc" name="description" class="form-control" rows="3" maxlength="255"
                                  placeholder="Mô tả nhóm thiết bị..."><?= e($editingCat['description'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-amber w-100">
                        <i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Cập nhật danh mục' : 'Thêm danh mục' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- CỘT PHẢI: BẢNG DANH SÁCH DANH MỤC -->
    <div class="col-lg-8">
        <div class="card bg-surface border-secondary-subtle">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th>Mô tả</th>
                            <th class="text-center">Số SP</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="text-secondary">#<?= (int) $cat['id'] ?></td>
                                <td class="<?= $cat['level'] === 0 ? 'fw-semibold text-amber' : 'ps-4' ?>">
                                    <?= e($cat['display_name']) ?>
                                </td>
                                <td class="small text-secondary"><?= e($cat['description'] ?? '—') ?></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= (int) $cat['product_count'] ?></span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('categories', 'list', ['edit' => (int) $cat['id']])) ?>"
                                       class="btn btn-sm btn-outline-light">Sửa</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-open-delete"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-id="<?= (int) $cat['id'] ?>"
                                            data-name="<?= e($cat['name']) ?>">Xóa</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL XÁC NHẬN XÓA DANH MỤC -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('categories', 'delete')) ?>" class="modal-content bg-surface">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="delete-target-id" value="0">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa danh mục</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Bạn có chắc chắn muốn xóa danh mục <strong id="delete-target-name" class="text-amber"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-danger">Xác nhận xóa</button>
            </div>
        </form>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
