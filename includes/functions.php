<?php
/**
 * includes/functions.php - BỘ HÀM DÙNG CHUNG TOÀN HỆ THỐNG
 * Nhận : Tham số từ các module và template
 * Làm  : Điều hướng, escape XSS, Flash, CSRF, đăng nhập, phân trang, lọc SP, upload ảnh
 * Trả  : Giá trị đã xử lý hoặc chuỗi HTML an toàn
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// 1. NHÓM HÀM ĐIỀU HƯỚNG & HIỂN THỊ
function url(string $module, string $action = 'index', array $params = []): string {
    $query = array_merge(['module' => $module, 'action' => $action], $params);
    $clean = array_filter($query, fn($v) => $v !== '' && $v !== null && $v !== []);
    return _HOST_URL . '/index.php?' . http_build_query($clean);
}
function redirect(string $url): never { header('Location: ' . $url); exit; }
function redirectTo(string $module, string $action = 'index', array $params = []): never { redirect(url($module, $action, $params)); }
function e($text): string { return htmlspecialchars((string) ($text ?? ''), ENT_QUOTES, 'UTF-8'); }
function formatMoney($amount): string { return number_format((float) $amount, 0, ',', '.') . ' đ'; }

function imageUrl($path): string {
    $path = trim((string) ($path ?? ''));
    if ($path === '') { return _HOST_URL . '/images/products/default-gear.svg'; }
    if (str_starts_with($path, 'uploads/') || str_starts_with($path, 'images/')) { return _HOST_URL . '/' . $path; }
    return _HOST_URL . '/images/products/' . $path;
}

// 2. NHÓM HÀM FLASH MESSAGE & JSON
function setFlash(string $type, string $message): void { $_SESSION['flashes'][] = ['type' => $type, 'message' => $message]; }
function getFlashes(): array {
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}
function jsonResponse(array $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// 3. NHÓM HÀM BẢO MẬT CSRF & ĐĂNG NHẬP ADMIN
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf_token'];
}
function csrfField(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">'; }
function csrfCheck(bool $asJson = false): void {
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($token) || $token === '' || !hash_equals(csrfToken(), $token)) {
        if ($asJson) { jsonResponse(['ok' => false, 'message' => 'Phiên làm việc hết hạn (CSRF). Vui lòng tải lại trang.'], 403); }
        setFlash('error', 'Phiên biểu mẫu không hợp lệ hoặc đã hết hạn.');
        redirect($_SERVER['HTTP_REFERER'] ?? url('home'));
    }
}
function isLogin(): bool { return !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'ADMIN'); }
function currentUser(): ?array { return isLogin() ? $_SESSION['user'] : null; }
function requireAdmin(bool $asJson = false): void {
    if (!isLogin()) {
        if ($asJson) { jsonResponse(['ok' => false, 'message' => 'Bạn cần đăng nhập quản trị để thực hiện thao tác này.'], 401); }
        setFlash('error', 'Vui lòng đăng nhập tài khoản quản trị để tiếp tục.');
        redirectTo('auth', 'login');
    }
}

// 4. NHÓM HÀM ĐỌC INPUT & KIỂM TRA DỮ LIỆU
function post(string $key, string $default = ''): string { return isset($_POST[$key]) && is_scalar($_POST[$key]) ? trim((string) $_POST[$key]) : $default; }
function get(string $key, string $default = ''): string { return isset($_GET[$key]) && is_scalar($_GET[$key]) ? trim((string) $_GET[$key]) : $default; }
function postInt(string $key, int $default = 0): int { return isset($_POST[$key]) && is_numeric($_POST[$key]) ? (int) $_POST[$key] : $default; }
function getInt(string $key, int $default = 0): int { return isset($_GET[$key]) && is_numeric($_GET[$key]) ? (int) $_GET[$key] : $default; }
function isPhone(string $phone): bool { return (bool) preg_match('/^0\d{9,10}$/', $phone); }
function isEmail(string $email): bool { return (bool) filter_var($email, FILTER_VALIDATE_EMAIL); }
function textLength(string $text): int { return mb_strlen($text, 'UTF-8'); }

// 5. NHÓM HÀM NHÃN TỒN KHO & PHÂN TRANG
function stockInfo(int $quantity, int $minStock, string $status = 'ACTIVE'): array {
    if ($status === 'INACTIVE') { return ['code' => 'DISCONTINUED', 'label' => 'Ngừng kinh doanh', 'class' => 'badge text-bg-secondary', 'icon' => 'bi-slash-circle']; }
    if ($quantity <= 0) { return ['code' => 'OUT', 'label' => 'Hết hàng', 'class' => 'badge text-bg-danger', 'icon' => 'bi-x-octagon-fill']; }
    if ($minStock > 0 && $quantity <= $minStock) { return ['code' => 'LOW', 'label' => 'Sắp hết', 'class' => 'badge text-bg-warning', 'icon' => 'bi-exclamation-triangle-fill']; }
    return ['code' => 'IN', 'label' => 'Còn hàng', 'class' => 'badge text-bg-success', 'icon' => 'bi-check-circle-fill'];
}
function stockBadge(array $product): string {
    $info = stockInfo((int) $product['quantity'], (int) $product['min_stock'], (string) ($product['status'] ?? 'ACTIVE'));
    return '<span class="badge-stock ' . $info['class'] . '"><i class="bi ' . $info['icon'] . ' me-1"></i>' . e($info['label']) . '</span>';
}
function paginate(int $total, int $page, int $perPage): array {
    $perPage = max(1, $perPage);
    $pages   = max(1, (int) ceil($total / $perPage));
    $page    = max(1, min($page, $pages));
    return ['total' => $total, 'page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'perPage' => $perPage];
}
function renderPagination(int $page, int $pages, array $params): string {
    if ($pages <= 1) { return ''; }
    $mod = $params['module'] ?? 'catalog';
    $act = $params['action'] ?? 'list';
    unset($params['module'], $params['action']);
    $html = '<nav aria-label="Phân trang"><ul class="pagination justify-content-center mt-4 mb-0">';
    for ($i = 1; $i <= $pages; $i++) {
        $active = ($i === $page) ? ' active' : '';
        $link   = url($mod, $act, array_merge($params, ['page' => $i]));
        $html  .= '<li class="page-item' . $active . '"><a class="page-link" data-page="' . $i . '" href="' . e($link) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}

// 6. NHÓM HÀM LỌC SẢN PHẨM, ĐÃ XEM GẦN ĐÂY & SO SÁNH
function buildProductWhere(array $filters, bool $isShop): array {
    $conditions = ['1 = 1'];
    $params     = [];
    if ($isShop) {
        $conditions[] = "p.status = 'ACTIVE'";
    } elseif (!empty($filters['status']) && in_array($filters['status'], ['ACTIVE', 'INACTIVE'], true)) {
        $conditions[] = 'p.status = ?';
        $params[]     = $filters['status'];
    }
    $q = trim((string) ($filters['q'] ?? ''));
    if ($q !== '') {
        $conditions[] = '(p.name LIKE ? OR p.code LIKE ?)';
        $like         = '%' . addcslashes($q, '%_\\') . '%';
        array_push($params, $like, $like);
    }
    $catId = (int) ($filters['category_id'] ?? 0);
    if ($catId > 0) {
        $conditions[] = '(p.category_id = ? OR p.category_id IN (SELECT id FROM categories WHERE parent_id = ?))';
        array_push($params, $catId, $catId);
    }
    $rawBrands = $filters['brand_ids'] ?? ($filters['brand_id'] ?? []);
    $brandIds  = array_values(array_filter(array_map('intval', is_array($rawBrands) ? $rawBrands : [$rawBrands]), fn($id) => $id > 0));
    if (!empty($brandIds)) {
        $marks        = implode(',', array_fill(0, count($brandIds), '?'));
        $conditions[] = "p.brand_id IN ($marks)";
        $params       = array_merge($params, $brandIds);
    }
    applyPriceAndStockWhere($filters, $conditions, $params);
    return [implode(' AND ', $conditions), $params];
}

function applyPriceAndStockWhere(array $filters, array &$conditions, array &$params): void {
    $minRaw = trim((string) ($filters['price_min'] ?? ''));
    $maxRaw = trim((string) ($filters['price_max'] ?? ''));
    $hasMin = (bool) preg_match('/^\d+$/', $minRaw);
    $hasMax = (bool) preg_match('/^\d+$/', $maxRaw);
    if ($hasMin && $hasMax && (int) $minRaw > (int) $maxRaw) { [$minRaw, $maxRaw] = [$maxRaw, $minRaw]; }
    if ($hasMin) { $conditions[] = 'p.price >= ?'; $params[] = (int) $minRaw; }
    if ($hasMax) { $conditions[] = 'p.price <= ?'; $params[] = (int) $maxRaw; }
    $stockMap = [
        'in_stock'     => "p.status = 'ACTIVE' AND p.quantity > 0 AND p.quantity > p.min_stock",
        'low_stock'    => "p.status = 'ACTIVE' AND p.quantity > 0 AND p.min_stock > 0 AND p.quantity <= p.min_stock",
        'out_of_stock' => "p.status = 'ACTIVE' AND p.quantity = 0",
        'alert'        => "p.status = 'ACTIVE' AND (p.quantity = 0 OR (p.min_stock > 0 AND p.quantity <= p.min_stock))",
    ];
    $stock = (string) ($filters['stock'] ?? '');
    if (isset($stockMap[$stock])) { $conditions[] = $stockMap[$stock]; }
}

function findProducts(array $filters, bool $isShop = true, int $page = 1, int $perPage = 9): array {
    [$whereSql, $params] = buildProductWhere($filters, $isShop);
    $sortOptions = ['newest' => 'p.updated_at DESC, p.id DESC', 'price_asc' => 'p.price ASC, p.id DESC', 'price_desc' => 'p.price DESC, p.id DESC', 'name_asc' => 'p.name ASC, p.id DESC'];
    $orderBy = $sortOptions[$filters['sort'] ?? 'newest'] ?? $sortOptions['newest'];
    $total   = (int) getValue("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
    $sql     = "SELECT p.*, c.name AS category_name, b.name AS brand_name, s.name AS supplier_name FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id JOIN suppliers s ON s.id = p.supplier_id WHERE $whereSql ORDER BY $orderBy";
    if ($perPage <= 0) { return ['items' => getAll($sql, $params), 'total' => $total, 'page' => 1, 'pages' => 1, 'perPage' => $total]; }
    $paging = paginate($total, $page, $perPage);
    $items  = getAll($sql . ' LIMIT ' . (int) $paging['perPage'] . ' OFFSET ' . (int) $paging['offset'], $params);
    if ($isShop) { attachSpecs($items); }
    return array_merge($paging, ['items' => $items]);
}

function attachSpecs(array &$products): void {
    if (empty($products)) { return; }
    $ids   = array_map(fn($r) => (int) $r['id'], $products);
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $rows  = getAll("SELECT product_id, spec_name, spec_value FROM product_specs WHERE product_id IN ($marks) ORDER BY id ASC", $ids);
    $grouped = [];
    foreach ($rows as $row) {
        $pid = (int) $row['product_id'];
        if (count($grouped[$pid] ?? []) < 3) { $grouped[$pid][] = $row; }
    }
    foreach ($products as &$product) { $product['specs'] = $grouped[(int) $product['id']] ?? []; }
}

function getCategoryTree(): array {
    $all  = getAll('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count FROM categories c ORDER BY c.parent_id IS NOT NULL, c.name ASC');
    $tree = [];
    foreach ($all as $cat) {
        if ($cat['parent_id'] === null) {
            $cat['display_name'] = $cat['name'];
            $cat['level']        = 0;
            $tree[]              = $cat;
            foreach ($all as $child) {
                if ((int) $child['parent_id'] === (int) $cat['id']) {
                    $child['display_name'] = '— ' . $child['name'];
                    $child['level']        = 1;
                    $tree[]                = $child;
                }
            }
        }
    }
    return $tree;
}

function pushRecent(int $productId): void {
    $recent = array_values(array_filter($_SESSION['recent'] ?? [], fn($id) => (int) $id !== $productId));
    array_unshift($recent, $productId);
    $_SESSION['recent'] = array_slice($recent, 0, MAX_RECENT);
}

function getRecentProducts(): array {
    $ids = array_values(array_filter(array_map('intval', $_SESSION['recent'] ?? []), fn($id) => $id > 0));
    if (empty($ids)) { return []; }
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $rows  = getAll("SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id WHERE p.status = 'ACTIVE' AND p.id IN ($marks)", $ids);
    $byId  = array_column($rows, null, 'id');
    $out   = [];
    foreach ($ids as $id) { if (isset($byId[$id])) { $out[] = $byId[$id]; } }
    return $out;
}

function getCompareIds(): array {
    $ids = array_values(array_unique(array_filter(array_map('intval', $_SESSION['compare'] ?? []), fn($id) => $id > 0)));
    if (empty($ids)) { return []; }
    $marks  = implode(',', array_fill(0, count($ids), '?'));
    $rows   = getAll("SELECT id FROM products WHERE status = 'ACTIVE' AND id IN ($marks)", $ids);
    $active = array_map(fn($r) => (int) $r['id'], $rows);
    $_SESSION['compare'] = array_slice(array_values(array_intersect($ids, $active)), 0, MAX_COMPARE);
    return $_SESSION['compare'];
}

// 7. NHÓM HÀM UPLOAD & XÓA ẢNH SẢN PHẨM AN TOÀN
function saveProductImage(array $file): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) { throw new Exception('Tải file ảnh thất bại.'); }
    if (($file['size'] ?? 0) <= 0 || $file['size'] > UPLOAD_MAX_BYTES) { throw new Exception('Kích thước ảnh không được vượt quá 2 MB.'); }
    $tmp     = $file['tmp_name'] ?? '';
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $tmp);
    finfo_close($finfo);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) { throw new Exception('Chỉ chấp nhận file ảnh thật JPG, PNG hoặc WEBP (từ chối SVG).'); }
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($tmp, ROOT_DIR . '/uploads/products/' . $name)) { throw new Exception('Không thể lưu file ảnh lên máy chủ.'); }
    return 'uploads/products/' . $name;
}

function deleteProductImage(?string $path): void {
    $path = trim((string) $path);
    if ($path !== '' && str_starts_with($path, 'uploads/products/') && is_file(ROOT_DIR . '/' . $path)) { @unlink(ROOT_DIR . '/' . $path); }
}
