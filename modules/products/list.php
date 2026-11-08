<?php
/**
 * ============================================================
 * modules/products/list.php - DANH SÁCH & QUẢN LÝ SẢN PHẨM (ADMIN)
 * ============================================================
 * Nhận    : GET q, category_id, brand_id, stock, status, sort, page
 * Làm     : Lọc danh sách sản phẩm, hiển thị bảng kèm ô sửa nhanh AJAX,
 *           tô màu dòng cảnh báo tồn kho, modal Xuất/Điều chỉnh và modal Xóa
 * Trả     : Giao diện HTML quản trị sản phẩm
 * Bảo mật : Kiểm tra quyền Admin ở index.php, escape mọi dữ liệu bằng e()
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc các tham số lọc từ thanh địa chỉ URL
$filters = [
    'q'           => get('q'),
    'category_id' => getInt('category_id'),
    'brand_id'    => getInt('brand_id'),
    'stock'       => get('stock'),
    'status'      => get('status'),
    'sort'        => get('sort', 'newest'),
];
$page       = getInt('page', 1);
$result     = findProducts($filters, false, $page, PER_PAGE_ADMIN);
$products   = $result['items'];
$categories = getCategoryTree();
$brands     = getAll('SELECT id, name FROM brands ORDER BY name ASC');

$pageTitle = 'Quản lý Sản phẩm & Tồn kho - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<!-- TIÊU ĐỀ & 3 NÚT HÀNH ĐỘNG ĐẦU TRANG -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-box-seam text-amber me-2"></i>Quản lý Sản phẩm &amp; Tồn kho</h4>
        <p class="text-secondary small mb-0">Tổng cộng <?= (int) $result['total'] ?> sản phẩm theo bộ lọc hiện tại</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(url('products', 'list', ['stock' => 'alert'])) ?>" class="btn btn-outline-warning btn-sm">
            <i class="bi bi-exclamation-triangle me-1"></i>Lọc nhanh: Sắp hết / Hết hàng
        </a>
        <a href="<?= e(url('products', 'export', $filters)) ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-filetype-csv me-1"></i>Xuất CSV theo bộ lọc
        </a>
        <a href="<?= e(url('products', 'form')) ?>" class="btn btn-amber btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm mới
        </a>
    </div>
</div>

<!-- THANH BỘ LỌC TÌM KIẾM SẢN PHẨM -->
<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card bg-surface border-secondary-subtle p-3 mb-4">
    <input type="hidden" name="module" value="products">
    <input type="hidden" name="action" value="list">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Tìm theo mã SKU hoặc tên</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="VD: CAM-SN-A7M4, Sony...">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Danh mục</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $filters['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['display_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Thương hiệu</label>
            <select name="brand_id" class="form-select form-select-sm">
                <option value="">Tất cả hãng</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= (int) $brand['id'] ?>" <?= $filters['brand_id'] === (int) $brand['id'] ? 'selected' : '' ?>>
                        <?= e($brand['name']) ?>
                    </option>
                <?php endforeach; ?>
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
            <button type="submit" class="btn btn-amber btn-sm px-3">Lọc</button>
        </div>
    </div>
</form>

<!-- BẢNG DANH SÁCH SẢN PHẨM KÈM SỬA NHANH AJAX -->
<div class="card bg-surface border-secondary-subtle">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Thiết bị</th>
                    <th style="width: 155px;">Giá bán (VNĐ)</th>
                    <th class="text-center">Tồn kho</th>
                    <th style="width: 110px;">Ngưỡng báo</th>
                    <th style="width: 145px;">Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-secondary">Không tìm thấy sản phẩm nào phù hợp.</td></tr>
                <?php endif; ?>
                <?php foreach ($products as $p): ?>
                    <?php
                    $info     = stockInfo((int) $p['quantity'], (int) $p['min_stock'], (string) $p['status']);
                    $rowClass = $info['code'] === 'OUT' ? 'row-out' : ($info['code'] === 'LOW' ? 'row-low' : '');
                    ?>
                    <tr class="<?= $rowClass ?>" data-product-id="<?= (int) $p['id'] ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= e(imageUrl($p['image'])) ?>" alt="" style="width:44px;height:44px;object-fit:contain;" class="bg-dark rounded p-1">
                                <div>
                                    <div class="fw-semibold text-light"><?= e($p['name']) ?></div>
                                    <div class="small text-secondary">
                                        <span class="font-monospace text-amber"><?= e($p['code']) ?></span>
                                        &bull; <?= e($p['category_name']) ?> &bull; <?= e($p['brand_name'] ?? '—') ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm quick-price" min="0" step="1000"
                                   value="<?= (int) $p['price'] ?>" data-original="<?= (int) $p['price'] ?>">
                        </td>
                        <td class="text-center">
                            <div class="fw-bold fs-6"><?= (int) $p['quantity'] ?></div>
                            <?= stockBadge($p) ?>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm quick-min-stock" min="0"
                                   value="<?= (int) $p['min_stock'] ?>" data-original="<?= (int) $p['min_stock'] ?>">
                        </td>
                        <td>
                            <select class="form-select form-select-sm quick-status" data-original="<?= e($p['status']) ?>">
                                <option value="ACTIVE" <?= $p['status'] === 'ACTIVE' ? 'selected' : '' ?>>Đang bán</option>
                                <option value="INACTIVE" <?= $p['status'] === 'INACTIVE' ? 'selected' : '' ?>>Ngừng bán</option>
                            </select>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-success btn-quick-save"
                                    data-id="<?= (int) $p['id'] ?>" title="Lưu sửa nhanh (AJAX)">
                                <i class="bi bi-check2"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-warning btn-open-adjust"
                                    data-bs-toggle="modal" data-bs-target="#adjustModal"
                                    data-id="<?= (int) $p['id'] ?>" data-name="<?= e($p['name']) ?>"
                                    data-qty="<?= (int) $p['quantity'] ?>" title="Xuất kho / Điều chỉnh">
                                <i class="bi bi-arrow-left-right"></i>
                            </button>
                            <a href="<?= e(url('products', 'form', ['id' => (int) $p['id']])) ?>"
                               class="btn btn-sm btn-outline-light" title="Sửa chi tiết"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-open-delete"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= (int) $p['id'] ?>" data-name="<?= e($p['name']) ?>" title="Xóa">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($result['page'], $result['pages'], array_merge($filters, ['module' => 'products', 'action' => 'list'])) ?>

<!-- MODAL XUẤT KHO & ĐIỀU CHỈNH TỒN KHO -->
<div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('products', 'adjust')) ?>" class="modal-content bg-surface">
            <?= csrfField() ?>
            <input type="hidden" name="product_id" id="adjust-product-id" value="0">
            <div class="modal-header">
                <h5 class="modal-title">Xuất kho / Điều chỉnh kiểm kê</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-secondary mb-3">
                    Sản phẩm: <strong id="adjust-product-name" class="text-amber"></strong>
                    (Tồn hiện tại: <strong id="adjust-product-qty" class="text-light">0</strong>)
                </p>
                <div class="mb-3">
                    <label class="form-label">Loại giao dịch <span class="text-danger">*</span></label>
                    <select name="adjust_type" class="form-select" required>
                        <option value="EXPORT">Xuất kho bán / sử dụng (Trừ tồn)</option>
                        <option value="ADJUSTMENT_ADD">Điều chỉnh kiểm kê: Tăng tồn (+)</option>
                        <option value="ADJUSTMENT_SUB">Điều chỉnh kiểm kê: Giảm tồn (-)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số lượng (1 - 100.000) <span class="text-danger">*</span></label>
                    <input type="number" name="quantity" class="form-control" min="1" max="100000" value="1" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Lý do xuất / điều chỉnh <span class="text-danger">*</span></label>
                    <input type="text" name="reason" class="form-control" maxlength="255" required placeholder="VD: Xuất bán đơn #HD-1050 hoặc Kiểm kê định kỳ">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-amber">Ghi nhận biến động</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL XÁC NHẬN XÓA SẢN PHẨM -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="<?= e(url('products', 'delete')) ?>" class="modal-content bg-surface">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="delete-target-id" value="0">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa sản phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Bạn muốn xóa sản phẩm <strong id="delete-target-name" class="text-amber"></strong>?<br>
                <small class="text-secondary">Lưu ý: nếu sản phẩm đã có lịch sử kho hoặc phiếu nhập, hệ thống sẽ tự chuyển sang trạng thái "Ngừng kinh doanh" để bảo toàn sổ kho.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-danger">Xác nhận</button>
            </div>
        </form>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
