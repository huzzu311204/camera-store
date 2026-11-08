<?php
/**
 * ============================================================
 * includes/functions.php - BỘ HÀM DÙNG CHUNG TOÀN HỆ THỐNG
 * ============================================================
 * Nhận    : Tham số từ các module và template
 * Làm     : Điều hướng, escape XSS, Flash message, CSRF, kiểm tra quyền,
 *           đọc input, phân trang, lọc sản phẩm, so sánh, upload ảnh
 * Trả     : Giá trị đã xử lý hoặc chuỗi HTML an toàn
 * Bảo mật : Chống XSS (e), CSRF (hash_equals), SQLi (Prepared), Upload MIME
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

/* ============================================================
 * 1. NHÓM HÀM ĐIỀU HƯỚNG & HIỂN THỊ AN TOÀN
 * ============================================================ */

// Tạo đường dẫn chuẩn tới một module và action kèm tham số query
function url(string $module, string $action = 'index', array $params = []): string
{
    $query = array_merge(['module' => $module, 'action' => $action], $params);
    $clean = [];
    foreach ($query as $key => $val) {
        if ($val !== '' && $val !== null && $val !== []) {
            $clean[$key] = $val;
        }
    }
    return _HOST_URL . '/index.php?' . http_build_query($clean);
}

// Chuyển hướng trình duyệt sang URL khác rồi dừng chương trình ngay (mô hình PRG)
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// Chuyển hướng nhanh tới một module và action trong hệ thống
function redirectTo(string $module, string $action = 'index', array $params = []): never
{
    redirect(url($module, $action, $params));
}

// Chuyển ký tự đặc biệt thành mã HTML an toàn để chống tấn công XSS
function e($text): string
{
    return htmlspecialchars((string) ($text ?? ''), ENT_QUOTES, 'UTF-8');
}

// Định dạng số tiền sang chuẩn tiền tệ Việt Nam (VD: 36.000.000 đ)
function formatMoney($amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' đ';
}

// Trả về đường dẫn đầy đủ của ảnh sản phẩm (nếu trống thì trả về ảnh mặc định)
function imageUrl($path): string
{
    $path = trim((string) ($path ?? ''));
    if ($path === '') {
        return _HOST_URL . '/images/products/default-gear.svg';
    }
    if (str_starts_with($path, 'uploads/') || str_starts_with($path, 'images/')) {
        return _HOST_URL . '/' . $path;
    }
    return _HOST_URL . '/images/products/' . $path;
}

/* ============================================================
 * 2. NHÓM HÀM FLASH MESSAGE (THÔNG BÁO 1 LẦN) & TRẢ JSON
 * ============================================================ */

// Lưu thông báo tạm vào Session (type: success, error, warning, info)
function setFlash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

// Lấy toàn bộ thông báo Flash ra để hiển thị rồi xóa ngay khỏi Session
function getFlashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

// Trả dữ liệu dạng JSON cho các lời gọi AJAX rồi kết thúc request
function jsonResponse(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ============================================================
 * 3. NHÓM HÀM BẢO MẬT CSRF & ĐĂNG NHẬP QUẢN TRỊ
 * ============================================================ */

// Lấy hoặc khởi tạo mã CSRF token ngẫu nhiên 64 ký tự hex cho phiên hiện tại
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Sinh thẻ input ẩn chứa CSRF token để đặt trong mọi form POST
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

// Kiểm tra CSRF token từ form POST hoặc header X-CSRF-Token của AJAX
function csrfCheck(bool $asJson = false): void
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($token) || $token === '' || !hash_equals(csrfToken(), $token)) {
        if ($asJson) {
            jsonResponse(['ok' => false, 'message' => 'Phiên làm việc hết hạn (CSRF). Vui lòng tải lại trang.'], 403);
        }
        setFlash('error', 'Phiên biểu mẫu không hợp lệ hoặc đã hết hạn. Vui lòng thử lại.');
        $back = $_SERVER['HTTP_REFERER'] ?? url('home');
        redirect($back);
    }
}

// Kiểm tra người dùng hiện tại đã đăng nhập admin hay chưa
function isLogin(): bool
{
    return !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'ADMIN');
}

// Lấy thông tin admin đang đăng nhập trong Session
function currentUser(): ?array
{
    return isLogin() ? $_SESSION['user'] : null;
}

// Bắt buộc phải là Admin mới được đi tiếp (dùng tập trung tại index.php)
function requireAdmin(bool $asJson = false): void
{
    if (!isLogin()) {
        if ($asJson) {
            jsonResponse(['ok' => false, 'message' => 'Bạn cần đăng nhập quản trị để thực hiện thao tác này.'], 401);
        }
        setFlash('error', 'Vui lòng đăng nhập tài khoản quản trị để tiếp tục.');
        redirectTo('auth', 'login');
    }
}

/* ============================================================
 * 4. NHÓM HÀM ĐỌC INPUT & KIỂM TRA DỮ LIỆU HỢP LỆ
 * ============================================================ */

function post(string $key, string $default = ''): string
{
    return isset($_POST[$key]) && is_scalar($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function get(string $key, string $default = ''): string
{
    return isset($_GET[$key]) && is_scalar($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}

function postInt(string $key, int $default = 0): int
{
    return isset($_POST[$key]) && is_numeric($_POST[$key]) ? (int) $_POST[$key] : $default;
}

function getInt(string $key, int $default = 0): int
{
    return isset($_GET[$key]) && is_numeric($_GET[$key]) ? (int) $_GET[$key] : $default;
}

// Kiểm tra số điện thoại Việt Nam (bắt đầu bằng số 0, dài 10 hoặc 11 chữ số)
function isPhone(string $phone): bool
{
    return (bool) preg_match('/^0\d{9,10}$/', $phone);
}

// Kiểm tra định dạng địa chỉ email hợp lệ
function isEmail(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Đếm số ký tự tiếng Việt chuẩn UTF-8
function textLength(string $text): int
{
    return mb_strlen($text, 'UTF-8');
}

/* ============================================================
 * 5. NHÓM HÀM NHÃN TỒN KHO & PHÂN TRANG
 * ============================================================ */

// Xác định trạng thái tồn kho theo đúng thứ tự ưu tiên nghiệp vụ (Mục 9.1)
function stockInfo(int $quantity, int $minStock, string $status = 'ACTIVE'): array
{
    if ($status === 'INACTIVE') {
        return ['code' => 'DISCONTINUED', 'label' => 'Ngừng kinh doanh', 'class' => 'stock-discontinued', 'icon' => 'bi-slash-circle'];
    }
    if ($quantity <= 0) {
        return ['code' => 'OUT', 'label' => 'Hết hàng', 'class' => 'stock-out', 'icon' => 'bi-x-octagon-fill'];
    }
    if ($minStock > 0 && $quantity <= $minStock) {
        return ['code' => 'LOW', 'label' => 'Sắp hết', 'class' => 'stock-low', 'icon' => 'bi-exclamation-triangle-fill'];
    }
    return ['code' => 'IN', 'label' => 'Còn hàng', 'class' => 'stock-in', 'icon' => 'bi-check-circle-fill'];
}

// In thẻ HTML badge tồn kho kèm biểu tượng và màu sắc
function stockBadge(array $product): string
{
    $info = stockInfo((int) $product['quantity'], (int) $product['min_stock'], (string) ($product['status'] ?? 'ACTIVE'));
    return '<span class="badge-stock ' . $info['class'] . '"><i class="bi ' . $info['icon'] . ' me-1"></i>' . e($info['label']) . '</span>';
}

// Tính toán thông số phân trang an toàn (ép trang hiện tại nằm trong [1..pages])
function paginate(int $total, int $page, int $perPage): array
{
    $perPage = max(1, $perPage);
    $pages   = max(1, (int) ceil($total / $perPage));
    $page    = max(1, min($page, $pages));
    $offset  = ($page - 1) * $perPage;
    return ['total' => $total, 'page' => $page, 'pages' => $pages, 'offset' => $offset, 'perPage' => $perPage];
}

// Sinh thanh phân trang Bootstrap giữ nguyên các tham số lọc trên URL
function renderPagination(int $page, int $pages, array $params): string
{
    if ($pages <= 1) {
        return '';
    }
    $module = $params['module'] ?? 'catalog';
    $action = $params['action'] ?? 'list';
    unset($params['module'], $params['action']);

    $html = '<nav aria-label="Phân trang"><ul class="pagination justify-content-center mt-4 mb-0">';
    for ($i = 1; $i <= $pages; $i++) {
        $active   = ($i === $page) ? ' active' : '';
        $pageLink = url($module, $action, array_merge($params, ['page' => $i]));
        $html    .= '<li class="page-item' . $active . '"><a class="page-link" data-page="' . $i . '" href="' . e($pageLink) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}

/* ============================================================
 * 6. NHÓM HÀM TRUY VẤN SẢN PHẨM, ĐÃ XEM GẦN ĐÂY & SO SÁNH
 * ============================================================ */

// Ghép mảng điều kiện WHERE và tham số prepared statement cho bộ lọc sản phẩm (Mục 9.3)
function buildProductWhere(array $filters, bool $isShop): array
{
    $conditions = ['1 = 1'];
    $params     = [];

    if ($isShop) {
        $conditions[] = "p.status = 'ACTIVE'";
    } elseif (!empty($filters['status']) && in_array($filters['status'], ['ACTIVE', 'INACTIVE'], true)) {
        $conditions[] = 'p.status = ?';
        $params[]     = $filters['status'];
    }

    $keyword = trim((string) ($filters['q'] ?? ''));
    if ($keyword !== '') {
        $conditions[] = '(p.name LIKE ? OR p.code LIKE ?)';
        $like         = '%' . addcslashes($keyword, '%_\\') . '%';
        array_push($params, $like, $like);
    }

    $categoryId = (int) ($filters['category_id'] ?? 0);
    if ($categoryId > 0) {
        $conditions[] = '(p.category_id = ? OR p.category_id IN (SELECT id FROM categories WHERE parent_id = ?))';
        array_push($params, $categoryId, $categoryId);
    }

    $rawBrands = $filters['brand_ids'] ?? ($filters['brand_id'] ?? []);
    if (!is_array($rawBrands)) {
        $rawBrands = [$rawBrands];
    }
    $brandIds = array_values(array_filter(array_map('intval', $rawBrands), fn($id) => $id > 0));
    if (!empty($brandIds)) {
        $marks        = implode(',', array_fill(0, count($brandIds), '?'));
        $conditions[] = "p.brand_id IN ($marks)";
        $params       = array_merge($params, $brandIds);
    }

    applyPriceAndStockWhere($filters, $conditions, $params);
    return [implode(' AND ', $conditions), $params];
}

// Bổ sung điều kiện lọc theo khoảng giá và tình trạng tồn kho vào mảng điều kiện
function applyPriceAndStockWhere(array $filters, array &$conditions, array &$params): void
{
    $minRaw = trim((string) ($filters['price_min'] ?? ''));
    $maxRaw = trim((string) ($filters['price_max'] ?? ''));
    $hasMin = (bool) preg_match('/^\d+$/', $minRaw);
    $hasMax = (bool) preg_match('/^\d+$/', $maxRaw);

    if ($hasMin && $hasMax && (int) $minRaw > (int) $maxRaw) {
        [$minRaw, $maxRaw] = [$maxRaw, $minRaw];
    }
    if ($hasMin) {
        $conditions[] = 'p.price >= ?';
        $params[]     = (int) $minRaw;
    }
    if ($hasMax) {
        $conditions[] = 'p.price <= ?';
        $params[]     = (int) $maxRaw;
    }

    $stock = (string) ($filters['stock'] ?? '');
    if ($stock === 'in_stock') {
        $conditions[] = "p.status = 'ACTIVE' AND p.quantity > 0 AND p.quantity > p.min_stock";
    } elseif ($stock === 'low_stock') {
        $conditions[] = "p.status = 'ACTIVE' AND p.quantity > 0 AND p.min_stock > 0 AND p.quantity <= p.min_stock";
    } elseif ($stock === 'out_of_stock') {
        $conditions[] = "p.status = 'ACTIVE' AND p.quantity = 0";
    } elseif ($stock === 'alert') {
        $conditions[] = "p.status = 'ACTIVE' AND (p.quantity = 0 OR (p.min_stock > 0 AND p.quantity <= p.min_stock))";
    }
}

// Hàm duy nhất tìm kiếm, lọc, sắp xếp và phân trang sản phẩm cho cả Khách, Admin, API và CSV
function findProducts(array $filters, bool $isShop = true, int $page = 1, int $perPage = 9): array
{
    [$whereSql, $params] = buildProductWhere($filters, $isShop);
    $sortOptions = [
        'newest'     => 'p.updated_at DESC, p.id DESC',
        'price_asc'  => 'p.price ASC, p.id DESC',
        'price_desc' => 'p.price DESC, p.id DESC',
        'name_asc'   => 'p.name ASC, p.id DESC',
    ];
    $sortKey = (string) ($filters['sort'] ?? 'newest');
    $orderBy = $sortOptions[$sortKey] ?? $sortOptions['newest'];

    $total  = (int) getValue("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
    $sql    = "SELECT p.*, c.name AS category_name, b.name AS brand_name, s.name AS supplier_name
               FROM products p
               JOIN categories c ON c.id = p.category_id
               LEFT JOIN brands b ON b.id = p.brand_id
               JOIN suppliers s ON s.id = p.supplier_id
               WHERE $whereSql
               ORDER BY $orderBy";

    if ($perPage <= 0) {
        return ['items' => getAll($sql, $params), 'total' => $total, 'page' => 1, 'pages' => 1, 'perPage' => $total];
    }
    $paging = paginate($total, $page, $perPage);
    $sql   .= ' LIMIT ' . (int) $paging['perPage'] . ' OFFSET ' . (int) $paging['offset'];
    $items  = getAll($sql, $params);
    if ($isShop) {
        attachSpecs($items);
    }
    return array_merge($paging, ['items' => $items]);
}

// Gắn tối đa 3 thông số kỹ thuật đầu tiên vào từng sản phẩm bằng 1 câu truy vấn IN (...)
function attachSpecs(array &$products): void
{
    if (empty($products)) {
        return;
    }
    $ids   = array_map(fn($row) => (int) $row['id'], $products);
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $rows  = getAll("SELECT product_id, spec_name, spec_value FROM product_specs WHERE product_id IN ($marks) ORDER BY id ASC", $ids);

    $grouped = [];
    foreach ($rows as $row) {
        $pid = (int) $row['product_id'];
        if (count($grouped[$pid] ?? []) < 3) {
            $grouped[$pid][] = $row;
        }
    }
    foreach ($products as &$product) {
        $product['specs'] = $grouped[(int) $product['id']] ?? [];
    }
}

// Lấy danh sách danh mục xếp theo cây 2 cấp (Cha -> Con có dấu "-- ")
function getCategoryTree(): array
{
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

// Lưu sản phẩm vừa xem vào đầu danh sách Session (bỏ trùng, giữ tối đa MAX_RECENT)
function pushRecent(int $productId): void
{
    $recent = $_SESSION['recent'] ?? [];
    $recent = array_values(array_filter($recent, fn($id) => (int) $id !== $productId));
    array_unshift($recent, $productId);
    $_SESSION['recent'] = array_slice($recent, 0, MAX_RECENT);
}

// Lấy danh sách sản phẩm đã xem gần đây (chỉ lấy sản phẩm còn ACTIVE, giữ đúng thứ tự mới xem)
function getRecentProducts(): array
{
    $ids = array_values(array_filter(array_map('intval', $_SESSION['recent'] ?? []), fn($id) => $id > 0));
    if (empty($ids)) {
        return [];
    }
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $rows  = getAll("SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id WHERE p.status = 'ACTIVE' AND p.id IN ($marks)", $ids);
    $byId  = [];
    foreach ($rows as $row) {
        $byId[(int) $row['id']] = $row;
    }
    $ordered = [];
    foreach ($ids as $id) {
        if (isset($byId[$id])) {
            $ordered[] = $byId[$id];
        }
    }
    return $ordered;
}

// Lấy danh sách ID sản phẩm trong bảng so sánh (tự lọc bỏ sản phẩm đã ngừng kinh doanh)
function getCompareIds(): array
{
    $ids = array_values(array_unique(array_filter(array_map('intval', $_SESSION['compare'] ?? []), fn($id) => $id > 0)));
    if (empty($ids)) {
        return [];
    }
    $marks  = implode(',', array_fill(0, count($ids), '?'));
    $rows   = getAll("SELECT id FROM products WHERE status = 'ACTIVE' AND id IN ($marks)", $ids);
    $active = array_map(fn($r) => (int) $r['id'], $rows);
    $valid  = array_values(array_intersect($ids, $active));
    $_SESSION['compare'] = array_slice($valid, 0, MAX_COMPARE);
    return $_SESSION['compare'];
}

/* ============================================================
 * 7. NHÓM HÀM UPLOAD & XÓA ẢNH SẢN PHẨM AN TOÀN (MỤC 11)
 * ============================================================ */

// Kiểm tra và lưu ảnh tải lên (chỉ nhận JPG/PNG/WEBP <= 2MB, từ chối SVG và script giả)
function saveProductImage(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new Exception('Tải file ảnh thất bại (mã lỗi ' . (int) ($file['error'] ?? -1) . ').');
    }
    if (($file['size'] ?? 0) <= 0 || $file['size'] > UPLOAD_MAX_BYTES) {
        throw new Exception('Kích thước ảnh không được vượt quá 2 MB.');
    }
    $tmpPath = $file['tmp_name'] ?? '';
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $tmpPath);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime]) || @getimagesize($tmpPath) === false) {
        throw new Exception('Chỉ chấp nhận file ảnh thật định dạng JPG, PNG hoặc WEBP (không nhận SVG).');
    }
    $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $destPath = ROOT_DIR . '/uploads/products/' . $fileName;
    if (!move_uploaded_file($tmpPath, $destPath)) {
        throw new Exception('Không thể lưu file ảnh lên máy chủ.');
    }
    return 'uploads/products/' . $fileName;
}

// Xóa file ảnh do admin tải lên trong thư mục uploads/products/ (không xóa ảnh mẫu images/)
function deleteProductImage(?string $path): void
{
    $path = trim((string) $path);
    if ($path !== '' && str_starts_with($path, 'uploads/products/')) {
        $fullPath = ROOT_DIR . '/' . $path;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
