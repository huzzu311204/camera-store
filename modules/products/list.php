<?php
/**
 * modules/products/list.php - DANH SÁCH & QUẢN LÝ SẢN PHẨM (ADMIN)
 * Nhận : GET q, category_id, brand_id, stock, status, sort, page
 * Làm  : Lọc sản phẩm, hiển thị bảng kèm sửa nhanh POST, modal Xuất/Điều chỉnh và Xóa
 * Trả  : Giao diện HTML quản trị sản phẩm
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Đọc tham số lọc từ URL và truy vấn danh sách sản phẩm
$filters    = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_id' => getInt('brand_id'), 'stock' => get('stock'), 'status' => get('status'), 'sort' => get('sort', 'newest')];
$result     = findProducts($filters, false, getInt('page', 1), PER_PAGE_ADMIN);
$products   = $result['items'];
$categories = getCategoryTree();
$brands     = getAll('SELECT id, name FROM brands ORDER BY name ASC');
$pageTitle  = 'Quản lý Sản phẩm & Tồn kho - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Quản lý Sản phẩm &amp; Tồn kho</h4>
        <p class="text-secondary small mb-0">Tổng cộng <?= (int) $result['total'] ?> sản phẩm theo bộ lọc hiện tại</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(url('products', 'list', ['stock' => 'alert'])) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-exclamation-triangle me-1"></i>Lọc nhanh: Sắp hết / Hết hàng</a>
        <a href="<?= e(url('products', 'export', $filters)) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-filetype-csv me-1"></i>Xuất CSV theo bộ lọc</a>
        <a href="<?= e(url('products', 'form')) ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm mới</a>
    </div>
</div>

<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card bg-white shadow-sm p-3 mb-4">
    <input type="hidden" name="module" value="products"><input type="hidden" name="action" value="list">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Tìm theo mã SKU hoặc tên</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="VD: CAM-SN-A7M4, Sony...">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Danh mục</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $cat): ?><option value="<?= (int) $cat['id'] ?>" <?= $filters['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['display_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Thương hiệu</label>
            <select name="brand_id" class="form-select form-select-sm">
                <option value="">Tất cả hãng</option>
                <?php foreach ($brands as $b): ?><option value="<?= (int) $b['id'] ?>" <?= $filters['brand_id'] === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tình trạng tồn</label>
            <select name="stock" class="form-select form-select-sm">
                <option value="">Tất cả mức tồn</option>
                <option value="in_stock" <?= $filters['stock'] === 'in_stock' ? 'selected' : '' ?>>Còn hàng</option>
                <option value="low_stock" <?= $filters['stock'] === 'low_stock' ? 'selected' : '' ?>>Sắp hết hàng</option>
                <option value="out_of_stock" <?= $filters['stock'] === 'out_of_stock' ? 'selected' : '' ?>>Hết hàng</option>
                <option value="alert" <?= $filters['stock'] === 'alert' ? 'selected' : '' ?>>Cần nhập (Sắp hết + Hết)</option>
            </select>
        </div>
        <div class="col-md-1">
            <label class="form-label small">Trạng thái</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Tất cả</option>
                <option value="ACTIVE" <?= $filters['status'] === 'ACTIVE' ? 'selected' : '' ?>>Đang bán</option>
                <option value="INACTIVE" <?= $filters['status'] === 'INACTIVE' ? 'selected' : '' ?>>Ngừng bán</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <select name="sort" class="form-select form-select-sm">
                <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Tên A-Z</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-3">Lọc</button>
        </div>
    </div>
</form>

<div class="card bg-white shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Thiết bị</th><th style="width:155px;">Giá bán (VNĐ)</th><th class="text-center">Tồn kho</th><th style="width:110px;">Ngưỡng báo</th><th style="width:145px;">Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
                <?php if (empty($products)): ?><tr><td colspan="6" class="text-center py-4 text-secondary">Không tìm thấy sản phẩm nào phù hợp.</td></tr><?php endif; ?>
                <?php foreach ($products as $p): ?>
                    <?php $info = stockInfo((int) $p['quantity'], (int) $p['min_stock'], (string) $p['status']); $rowClass = $info['code'] === 'OUT' ? 'table-danger' : ($info['code'] === 'LOW' ? 'table-warning' : ''); ?>
                    <tr class="<?= $rowClass ?>" data-product-id="<?= (int) $p['id'] ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= e(imageUrl($p['image'])) ?>" alt="" style="width:42px;height:42px;object-fit:contain;" class="bg-light border rounded p-1">
                                <div><div class="fw-semibold text-dark"><?= e($p['name']) ?></div><div class="small text-secondary"><span class="font-monospace text-primary"><?= e($p['code']) ?></span> &bull; <?= e($p['category_name']) ?> &bull; <?= e($p['brand_name'] ?? '—') ?></div></div>
                            </div>
                        </td>
                        <?php $formId = 'quick-edit-' . (int) $p['id']; ?>
                        <td><input type="number" name="price" form="<?= $formId ?>" class="form-control form-control-sm" min="0" step="1000" value="<?= (int) $p['price'] ?>" required></td>
                        <td class="text-center"><div class="fw-bold"><?= (int) $p['quantity'] ?></div><?= stockBadge($p) ?></td>
                        <td><input type="number" name="min_stock" form="<?= $formId ?>" class="form-control form-control-sm" min="0" value="<?= (int) $p['min_stock'] ?>" required></td>
                        <td>
                            <select name="status" form="<?= $formId ?>" class="form-select form-select-sm">
                                <option value="ACTIVE" <?= $p['status'] === 'ACTIVE' ? 'selected' : '' ?>>Đang bán</option>
                                <option value="INACTIVE" <?= $p['status'] === 'INACTIVE' ? 'selected' : '' ?>>Ngừng bán</option>
                            </select>
                        </td>
                        <td class="text-end text-nowrap">
                            <form id="<?= $formId ?>" method="post" action="<?= e(url('products', 'quick_edit')) ?>" class="d-inline">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Lưu sửa nhanh"><i class="bi bi-check2"></i></button>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary btn-open-adjust" data-bs-toggle="modal" data-bs-target="#adjustModal" data-id="<?= (int) $p['id'] ?>" data-name="<?= e($p['name']) ?>" data-qty="<?= (int) $p['quantity'] ?>" title="Xuất / Điều chỉnh kho"><i class="bi bi-arrow-left-right"></i></button>
                            <a href="<?= e(url('products', 'form', ['id' => (int) $p['id']])) ?>" class="btn btn-sm btn-outline-secondary" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-open-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= (int) $p['id'] ?>" data-name="<?= e($p['name']) ?>" title="Xóa"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($result['page'], $result['pages'], array_merge($filters, ['module' => 'products', 'action' => 'list'])) ?>

<div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('products', 'adjust')) ?>" class="modal-content bg-white">
            <?= csrfField() ?><input type="hidden" name="product_id" id="adjust-product-id" value="0">
            <div class="modal-header"><h5 class="modal-title">Xuất kho / Điều chỉnh kiểm kê</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-secondary mb-3">Sản phẩm: <strong id="adjust-product-name" class="text-primary"></strong> (Tồn hiện tại: <strong id="adjust-product-qty" class="text-dark">0</strong>)</p>
                <div class="mb-3"><label class="form-label">Loại giao dịch</label><select name="adjust_type" class="form-select" required><option value="EXPORT">Xuất kho bán / sử dụng (Trừ tồn)</option><option value="ADJUSTMENT_ADD">Điều chỉnh kiểm kê: Tăng tồn (+)</option><option value="ADJUSTMENT_SUB">Điều chỉnh kiểm kê: Giảm tồn (-)</option></select></div>
                <div class="mb-3"><label class="form-label">Số lượng (1 - 100.000)</label><input type="number" name="quantity" class="form-control" min="1" max="100000" value="1" required></div>
                <div class="mb-2"><label class="form-label">Lý do biến động <span class="text-danger">*</span></label><input type="text" name="reason" class="form-control" maxlength="255" required placeholder="VD: Xuất bán đơn #HD-1050"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button><button type="submit" class="btn btn-primary">Ghi nhận</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('products', 'delete')) ?>" class="modal-content bg-white">
            <?= csrfField() ?><input type="hidden" name="id" id="delete-target-id" value="0">
            <div class="modal-header"><h5 class="modal-title">Xác nhận xóa sản phẩm</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">Bạn muốn xóa sản phẩm <strong id="delete-target-name" class="text-primary"></strong>?<br><small class="text-secondary">Nếu đã có lịch sử kho, sản phẩm sẽ chuyển sang "Ngừng kinh doanh" (xóa mềm).</small></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button><button type="submit" class="btn btn-danger">Xác nhận</button></div>
        </form>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
