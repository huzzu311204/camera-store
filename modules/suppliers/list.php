<?php
/**
 * modules/suppliers/list.php - QUẢN LÝ NHÀ CUNG CẤP THIẾT BỊ
 * Nhận : GET edit (ID nhà cung cấp cần sửa, nếu có)
 * Làm  : Hiển thị form Thêm/Sửa dùng chung và bảng danh sách nhà cung cấp kèm số SP/phiếu
 * Trả  : Giao diện HTML quản lý nhà cung cấp + Modal xác nhận xóa
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Lấy danh sách nhà cung cấp kèm số sản phẩm và số phiếu nhập liên quan
$suppliers = getAll(
    'SELECT s.*, (SELECT COUNT(*) FROM products p WHERE p.supplier_id = s.id) AS product_count,
            (SELECT COUNT(*) FROM import_receipts r WHERE r.supplier_id = s.id) AS receipt_count
     FROM suppliers s ORDER BY s.id DESC'
);
$editId          = getInt('edit');
$editingSupplier = $editId > 0 ? getOne('SELECT * FROM suppliers WHERE id = ?', [$editId]) : null;
$isEdit          = ($editingSupplier !== null);

$pageTitle = 'Quản lý Nhà cung cấp - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-truck text-amber me-2"></i>Quản lý Nhà cung cấp</h4>
        <p class="text-secondary small mb-0">Đối tác phân phối thiết bị và nhập kho chính hãng</p>
    </div>
    <?php if ($isEdit): ?>
        <a href="<?= e(url('suppliers', 'list')) ?>" class="btn btn-outline-light btn-sm"><i class="bi bi-plus-lg me-1"></i>Chuyển sang Thêm mới</a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card bg-surface border-secondary-subtle">
            <div class="card-header fw-semibold"><?= $isEdit ? 'Sửa nhà cung cấp #' . (int) $editingSupplier['id'] : 'Thêm nhà cung cấp mới' ?></div>
            <div class="card-body">
                <form method="post" action="<?= e(url('suppliers', 'save')) ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $isEdit ? (int) $editingSupplier['id'] : 0 ?>">
                    <div class="mb-3">
                        <label class="form-label">Tên nhà cung cấp <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" maxlength="150" required value="<?= e($editingSupplier['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại (VN) <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" maxlength="20" required value="<?= e($editingSupplier['phone'] ?? '') ?>" placeholder="VD: 0988777666">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email liên hệ</label>
                        <input type="email" name="email" class="form-control" maxlength="100" value="<?= e($editingSupplier['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="2" maxlength="255"><?= e($editingSupplier['address'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-amber w-100"><?= $isEdit ? 'Cập nhật nhà cung cấp' : 'Thêm nhà cung cấp' ?></button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card bg-surface border-secondary-subtle">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr><th>ID</th><th>Nhà cung cấp</th><th>Liên hệ</th><th class="text-center">SP / Phiếu</th><th class="text-end">Thao tác</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($suppliers as $sup): ?>
                            <tr>
                                <td class="text-secondary">#<?= (int) $sup['id'] ?></td>
                                <td>
                                    <div class="fw-semibold text-light"><?= e($sup['name']) ?></div>
                                    <div class="small text-secondary"><?= e($sup['address'] ?? '—') ?></div>
                                </td>
                                <td class="small">
                                    <div><i class="bi bi-telephone me-1 text-amber"></i><?= e($sup['phone']) ?></div>
                                    <div class="text-secondary"><?= e($sup['email'] ?? '—') ?></div>
                                </td>
                                <td class="text-center text-nowrap">
                                    <span class="badge bg-secondary"><?= (int) $sup['product_count'] ?> SP</span>
                                    <span class="badge bg-dark border border-secondary"><?= (int) $sup['receipt_count'] ?> PN</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('suppliers', 'list', ['edit' => (int) $sup['id']])) ?>" class="btn btn-sm btn-outline-light">Sửa</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-open-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= (int) $sup['id'] ?>" data-name="<?= e($sup['name']) ?>">Xóa</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('suppliers', 'delete')) ?>" class="modal-content bg-surface">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="delete-target-id" value="0">
            <div class="modal-header"><h5 class="modal-title">Xác nhận xóa nhà cung cấp</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">Bạn có chắc chắn muốn xóa nhà cung cấp <strong id="delete-target-name" class="text-amber"></strong>?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-danger">Xác nhận xóa</button>
            </div>
        </form>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
