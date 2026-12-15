# ProGear Studio (`camera-store`) — GIẢI THÍCH CHI TIẾT TỪNG DÒNG CODE

> **Đồ án môn học Lập trình Web PHP & MySQL — Kiến trúc Hàm Thuần (Phong cách SpeedShip)**
>
> File này giải thích **100% mã nguồn hiện tại** của website ProGear Studio (phiên bản **PHP thuần + Bootstrap 5.3 + không dùng AJAX**) theo phong cách "dạy học": mỗi khối code ngắn đều có phần **→ Giải thích** ngay bên dưới.
> Đọc từ trên xuống dưới, vừa đọc vừa mở file gốc trong VS Code đối chiếu là hiểu nhanh nhất.

---

## 1. CÁCH ĐỌC TÀI LIỆU NÀY

- **Đọc đúng thứ tự mục lục.** File nào được giải thích trước là file được nạp trước khi website chạy, nên mạch logic sẽ liền lạc.
- **Ký hiệu:**
  - `→ Giải thích:` phần giảng nghĩa cho khối code ngay phía trên.
  - `→ VD:` ví dụ minh họa cụ thể.
  - `→ LƯU Ý:` điểm dễ sai, dễ bị thầy cô hỏi khi bảo vệ đồ án.
- **Số dòng** ghi trong phần giải thích là **số dòng THẬT** trong file gốc hiện tại (mở file bằng VS Code sẽ thấy khớp từng dòng).
- **Không cần thuộc lòng:** chỉ cần hiểu "đoạn này làm gì", "vì sao phải viết như vậy" và "chạy từ file nào sang file nào".

---

## 2. TỔNG QUAN: WEBSITE CHẠY NHƯ THẾ NÀO?

Toàn bộ website chỉ có **MỘT cửa vào duy nhất** là `index.php` (mô hình **Front Controller** — bộ điều hướng trung tâm), hoàn toàn **không dùng AJAX**:

```text
Trình duyệt gõ: http://localhost/camera-store/index.php?module=products&action=list
                        │
                        ▼
        ┌───────────────────────────────────────────────┐
        │ 1. index.php (cổng điều hướng duy nhất)       │
        │    - session_start()                          │
        │    - nạp config + connect + functions + stock │
        │    - kiểm tra requireAdmin() (nếu trang Admin)│
        │    - kiểm tra csrfCheck() (nếu là POST)       │
        └───────────────────────┬───────────────────────┘
                                │ đọc $module = "products", $action = "list"
                                ▼
        ┌───────────────────────────────────────────────┐
        │ 2. Kiểm tra file tồn tại                      │
        │    modules/products/list.php có không?        │
        └───────────────────────┬───────────────────────┘
                         CÓ     │     KHÔNG -> in trang 404
                                ▼
        ┌───────────────────────────────────────────────┐
        │ 3. Chạy module products/list.php              │
        │    - Nửa trên (PHP/BE): đọc $_GET, hỏi MySQL  │
        │    - Nạp templates/header.php (Navbar+Flash)  │
        │    - Nửa dưới (HTML/FE): vẽ bảng Bootstrap    │
        │    - Nạp templates/footer.php (+ js/admin.js) │
        └───────────────────────┬───────────────────────┘
                                ▼
        ┌───────────────────────────────────────────────┐
        │ 4. CSDL MySQL (camera_store_db)               │
        │    PDO + Prepared Statement (connect.php)     │
        └───────────────────────────────────────────────┘
```

**Điểm mạnh của mô hình này:**
- Muốn thêm trang mới chỉ cần tạo file mới trong `modules/`, **không** phải sửa `index.php`, không phải viết lại menu hay kết nối CSDL.
- Mọi kiểm tra bảo mật quan trọng (đăng nhập Admin, CSRF token cho POST) tập trung **đúng 1 chỗ** trong `index.php` nên không bao giờ bị quên.

**Luồng xử lý form chuẩn của cả project (mô hình PRG — Post → Redirect → Get):**
1. Người dùng bấm nút gửi form (phương thức **POST**, luôn kèm thẻ ẩn `csrf_token`) → dữ liệu bay tới `index.php` rồi vào file xử lý (`save.php`, `delete.php`, `quick_edit.php`, `update.php`, `adjust.php`...).
2. File xử lý **kiểm tra hợp lệ + ghi MySQL** (không in bất kỳ HTML nào).
3. File xử lý gọi `setFlash(...)` lưu thông báo vào Session rồi gọi **`redirect()` / `redirectTo()`** chuyển hướng trình duyệt sang trang danh sách.
4. Trang danh sách tải lại bằng **GET**, `templates/header.php` đọc Flash message in ra đúng 1 lần rồi tự xóa.

→ LƯU Ý: Nhờ bước 3 là chuyển hướng, khi người dùng bấm **F5**, trình duyệt chỉ tải lại trang GET chứ **không gửi lại form lần 2** → không bị tạo trùng phiếu nhập, không bị trừ kho 2 lần!

---

## 3. TỪ ĐIỂN THUẬT NGỮ CẦN THUỘC (hỏi bảo vệ là hỏi mấy cái này)

| Thuật ngữ | Nghĩa đơn giản | Dùng ở đâu trong project |
|---|---|---|
| **Thẻ PHP** | `<?php ... ?>` là vùng code PHP; `<?= $x ?>` là viết tắt của `<?php echo $x; ?>` | Mọi file |
| **Front Controller** | Mọi request đi qua 1 file duy nhất `index.php?module=...&action=...` | `index.php` |
| **Session** | "Ngăn tủ" trên SERVER lưu dữ liệu riêng của từng người (đăng nhập, so sánh, đã xem gần đây) | `index.php`, `login.php`, `compare/update.php` |
| **Flash message** | Thông báo chỉ hiện ĐÚNG 1 lần rồi tự xóa khỏi session | `setFlash()` / `getFlashes()` trong `functions.php` |
| **PDO** | Thư viện chuẩn của PHP để kết nối và truy vấn MySQL | `includes/connect.php` |
| **Prepared Statement** | Câu SQL có dấu `?`, giá trị truyền RIÊNG ra ngoài → chống SQL Injection 100% | Mọi câu SQL qua `getOne`, `getAll`, `insert`, `execute` |
| **SQL Injection** | Kẻ xấu gõ mã SQL vào ô tìm kiếm/đăng nhập để phá hoặc trộm CSDL | Bị chặn bằng Prepared Statement |
| **XSS** | Kẻ xấu nhét `<script>...</script>` vào tên sản phẩm để chạy JS trên máy người khác | Bị chặn bằng hàm `e()` (`htmlspecialchars`) |
| **CSRF Token** | Mã bí mật 64 ký tự trong mỗi `<form method="post">` chống trang web lạ gửi form giả mạo | `csrfField()` + `csrfCheck()` ở `index.php` |
| **PRG** | Post → Redirect → Get: xử lý form xong là chuyển hướng ngay, tránh gửi trùng khi bấm F5 | Mọi file `save.php`, `delete.php`, `update.php`... |
| **Hash mật khẩu (Bcrypt)** | Băm mật khẩu 1 chiều, không đọc ngược lại được | `password_verify()` trong `login.php` |
| **Transaction + `FOR UPDATE`** | Gom nhiều câu SQL thành 1 khối "hoặc thành công hết, hoặc hủy hết" + khóa dòng chống 2 người trừ kho cùng lúc | `includes/stock.php` (`changeStock`, `createReceipt`) |
| **Xóa mềm (Soft Delete)** | Không `DELETE` khỏi DB mà đổi `status = 'INACTIVE'` để giữ nguyên lịch sử chứng từ | `modules/products/delete.php` |

---

## 4. `index.php` — FRONT CONTROLLER (CỔNG ĐIỀU HƯỚNG DUY NHẤT)

**File:** `index.php` (53 dòng)
**Vai trò:** Mọi URL của website đều đi qua file này. Nó khởi động Session, đặt header bảo mật, nạp 4 file lõi, kiểm tra quyền Admin + CSRF rồi nạp đúng file module cần chạy.

### Dòng 8-14: Header bảo mật, Session & hằng số khóa cửa

```php
ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
define('_STORE_ACCESS', true);
```

→ Giải thích:
- `ini_set('display_errors', '0')`: không in lỗi PHP thô ra màn hình người dùng (tránh lộ đường dẫn thư mục, tên bảng CSDL); lỗi sẽ được ghi âm thầm vào file log của Apache.
- `X-Content-Type-Options: nosniff`: cấm trình duyệt tự đoán định dạng file (tránh giả mạo file ảnh thành mã JS).
- `X-Frame-Options: SAMEORIGIN`: chống nhúng website vào `<iframe>` của trang khác (chống Clickjacking).
- `session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax'])`: cookie phiên `PHPSESSID` không thể bị JavaScript đọc trộm (`httponly`) và hạn chế bị gửi kèm từ trang lạ (`samesite`).
- `session_start()`: kích hoạt mảng `$_SESSION` cho toàn bộ website.
- `define('_STORE_ACCESS', true)`: tạo "chìa khóa". Mọi file con trong `includes/`, `modules/`, `templates/` đều có dòng đầu `if (!defined('_STORE_ACCESS')) { die(...); }` → ai gõ thẳng URL tới file con mà không đi qua `index.php` sẽ bị chặn ngay.

→ LƯU Ý: `session_start()` và `header()` **phải nằm trước khi in bất kỳ HTML nào** (kể cả 1 dấu cách trước `<?php`).

### Dòng 16-19: Nạp 4 file nền tảng

```php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/connect.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/stock.php';
```

→ Giải thích:
- `require_once`: nạp file đúng 1 lần duy nhất; nếu thiếu file thì dừng chương trình ngay.
- `__DIR__`: đường dẫn tuyệt đối tới thư mục chứa `index.php` (VD: `C:\xampp\htdocs\camera-store`), giúp không bị lệch đường dẫn trên mọi máy.
- Nạp đúng thứ tự: `config.php` tạo hằng số DB trước → `connect.php` dùng hằng số đó mở `$pdo` → `functions.php` và `stock.php` dùng `$pdo`.

### Dòng 21-33: Đọc URL, kiểm tra quyền Admin và CSRF tập trung

```php
$module = preg_replace('/[^a-z0-9_]/i', '', $_GET['module'] ?? 'home') ?: 'home';
$action = preg_replace('/[^a-z0-9_]/i', '', $_GET['action'] ?? 'index') ?: 'index';

$adminModules = ['products', 'categories', 'brands', 'suppliers', 'receipts', 'stock'];

if (in_array($module, $adminModules, true)) {
    requireAdmin();
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrfCheck();
}
```

→ Giải thích:
- `$_GET['module'] ?? 'home'`: nếu URL không có `module` (VD mở `http://localhost/camera-store/`) thì mặc định vào `home/index`.
- `preg_replace('/[^a-z0-9_]/i', '', ...)`: xóa sạch mọi ký tự không phải chữ, số, gạch dưới. Kẻ xấu gõ `module=../../config` sẽ bị lọc thành `config`, **chống Path Traversal 100%**.
- `$adminModules`: danh sách 6 thư mục quản trị. Hễ truy cập vào 1 trong 6 thư mục này là `requireAdmin()` chạy tự động → chưa đăng nhập Admin thì đá về `auth/login`.
- `if (... === 'POST') { csrfCheck(); }`: **mọi form POST** trên toàn website đều bị kiểm tra `csrf_token` ngay tại cửa vào.

### Dòng 35-53: Nạp file module & bắt lỗi 404 / 500

```php
$file = __DIR__ . "/modules/{$module}/{$action}.php";
try {
    if (is_file($file)) {
        require $file;
    } else {
        http_response_code(404);
        $pageTitle = 'Không tìm thấy trang';
        require __DIR__ . '/templates/header.php';
        echo '<div class="text-center py-5"><h3>404 - Trang không tồn tại</h3>...</div>';
        require __DIR__ . '/templates/footer.php';
    }
} catch (Throwable $e) {
    error_log('[ProGear Error] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo '<div style="padding:40px;text-align:center;color:#f8f9fa;background:#121316;"><h3>Đã xảy ra lỗi hệ thống</h3><p>Vui lòng thử lại sau.</p></div>';
}
```

→ Giải thích:
- `is_file($file)`: kiểm tra file module có tồn tại thật không; có thì `require $file` để chạy, không thì trả mã HTTP `404` kèm trang thông báo thân thiện.
- `try { ... } catch (Throwable $e)`: lưới an toàn bắt mọi lỗi bất ngờ (lỗi SQL, lỗi PHP) để ghi log bằng `error_log()` và báo lỗi gọn gàng cho người dùng thay vì màn hình trắng.

---

## 5. `config.php` — FILE CẤU HÌNH TRUNG TÂM

**File:** `config.php` (30 dòng)
**Vai trò:** Khai báo thông tin kết nối MySQL, tự động tính địa chỉ gốc `_HOST_URL`, đặt múi giờ Việt Nam và các hằng số giới hạn nghiệp vụ.

### Dòng 10-15: Thông tin kết nối MySQL

```php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'camera_store_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
```

→ Giải thích:
- Mặc định dùng cấu hình XAMPP chuẩn: `localhost`, cổng `3306`, CSDL `camera_store_db`, user `root`, mật khẩu rỗng.
- Nếu máy trường đổi cổng MySQL (VD `3307`) hoặc có mật khẩu, chỉ cần sửa đúng 5 dòng này.

### Dòng 17-22: Tự động nhận diện địa chỉ website (`_HOST_URL`)

```php
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('_BASE_PATH', $basePath);
define('_HOST_URL', $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $basePath);
define('ROOT_DIR', __DIR__);
```

→ Giải thích:
- Tự ghép ra `_HOST_URL` (VD: `http://localhost/camera-store` hoặc `http://localhost:8080/camera-store`).
- → LƯU Ý: Nhờ tự tính thế này, khi bạn clone sang máy trường dù đổi cổng Apache hay tên thư mục thì mọi link, ảnh, CSS vẫn tự khớp, không cần sửa tay trong từng file!

### Dòng 24-30: Múi giờ & các hằng số nghiệp vụ

```php
date_default_timezone_set('Asia/Ho_Chi_Minh');
define('PER_PAGE_SHOP', 9);          // Số sản phẩm mỗi trang ngoài cửa hàng
define('PER_PAGE_ADMIN', 10);        // Số dòng mỗi trang trong quản trị
define('MAX_COMPARE', 3);            // Tối đa 3 sản phẩm trong bảng so sánh
define('MAX_RECENT', 8);             // Tối đa 8 sản phẩm đã xem gần đây
define('UPLOAD_MAX_BYTES', 2097152); // Giới hạn ảnh tải lên: 2 MB
```

→ Giải thích: Gom toàn bộ "con số quy định" vào 1 chỗ để dễ chỉnh sửa và dùng thống nhất ở mọi file (`2097152` byte = `2 * 1024 * 1024` = 2 MB).

---

## 6. `includes/connect.php` — KẾT NỐI MySQL BẰNG PDO + 5 HÀM CRUD

**File:** `includes/connect.php` (67 dòng)
**Vai trò:** Tạo kết nối `$pdo` an toàn và cung cấp đúng **5 hàm** để toàn bộ website nói chuyện với MySQL.

### Dòng 10-21: Mở kết nối PDO

```php
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('[DB Connect Error] ' . $e->getMessage());
    die('Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra dịch vụ MySQL.');
}
```

→ Giải thích:
- `charset=utf8mb4`: hỗ trợ đầy đủ tiếng Việt có dấu.
- `ERRMODE_EXCEPTION`: gặp lỗi SQL là ném ngoại lệ ngay (để `try/catch` và Transaction biết mà `rollBack()`).
- `FETCH_ASSOC`: trả về mảng tên cột `['name' => 'Sony A7M4']` cho dễ đọc.
- `ATTR_EMULATE_PREPARES => false`: bắt buộc MySQL chạy **Prepared Statement thật ở phía DB server**, tăng mức an toàn chống SQL Injection.

### Dòng 23-67: 5 hàm truy vấn dùng chung

```php
function getOne(string $sql, array $params = []): ?array {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function getAll(string $sql, array $params = []): array { ... return $stmt->fetchAll(); }
function getValue(string $sql, array $params = [])     { ... return $stmt->fetchColumn(); }
function insert(string $sql, array $params = []): int  { ... return (int) $pdo->lastInsertId(); }
function execute(string $sql, array $params = []): int { ... return $stmt->rowCount(); }
```

→ Giải thích từng hàm:
- `getOne($sql, $params)`: lấy **1 dòng** (VD: tìm user đăng nhập, xem chi tiết 1 sản phẩm). Không có thì trả `null`.
- `getAll($sql, $params)`: lấy **nhiều dòng** dạng mảng (VD: danh sách sản phẩm, danh mục). Không có thì trả `[]`.
- `getValue($sql, $params)`: lấy **1 ô giá trị đơn** (VD: `SELECT COUNT(*) FROM products`).
- `insert($sql, $params)`: chạy lệnh `INSERT` và trả về **ID tự tăng (`lastInsertId`)** vừa tạo (VD: tạo phiếu nhập xong lấy ngay `$receiptId` để thêm các dòng chi tiết).
- `execute($sql, $params)`: chạy `UPDATE` hoặc `DELETE`, trả về số dòng bị ảnh hưởng (`rowCount`).

→ LƯU Ý: Cả 5 hàm đều dùng `prepare($sql)` + `execute($params)` với dấu `?` nên **100% câu truy vấn trong toàn dự án đều chống SQL Injection**.

---

## 7. `includes/functions.php` — BỘ HÀM DÙNG CHUNG TOÀN HỆ THỐNG

**File:** `includes/functions.php` (247 dòng)
**Vai trò:** Thư viện tiện ích gồm 7 nhóm hàm mà mọi module đều gọi lại để tránh viết lặp code.

### Dòng 10-26: Nhóm 1 — Điều hướng, chống XSS, định dạng tiền & ảnh

```php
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
```

→ Giải thích:
- `url('catalog', 'detail', ['id' => 5])` → tự tạo chuỗi `http://localhost/camera-store/index.php?module=catalog&action=detail&id=5` (tự bỏ các tham số rỗng để URL sạch).
- `redirect()` / `redirectTo()`: gửi header `Location:` rồi `exit;` ngay (bắt buộc có `exit` để PHP không chạy tiếp code bên dưới).
- `e($text)`: hàm ngắn gọn bọc `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. **Mọi chữ in ra HTML đều phải bọc qua `e(...)`** để biến `<script>` thành `&lt;script&gt;` → chống XSS 100%.
- `formatMoney(52000000)` → `52.000.000 đ`.
- `imageUrl($path)`: nếu sản phẩm chưa có ảnh thì hiện ảnh mặc định `default-gear.svg`; nếu là ảnh admin mới upload (`uploads/products/...`) thì lấy trong `uploads/`; nếu là ảnh mẫu có sẵn (`sony-a7m4.svg`) thì lấy trong `images/products/`.

### Dòng 28-40: Nhóm 2 — Flash Message

```php
function setFlash(string $type, string $message): void { $_SESSION['flashes'][] = ['type' => $type, 'message' => $message]; }
function getFlashes(): array {
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}
```

→ Giải thích:
- `setFlash('success', 'Đã lưu thành công')` bỏ thông báo vào `$_SESSION['flashes']`.
- Sau khi `redirect()` sang trang mới, `header.php` gọi `getFlashes()` để đọc ra hiển thị **đúng 1 lần** rồi `unset($_SESSION['flashes'])` xóa luôn. Bấm F5 sẽ không hiện lại thông báo cũ nữa.

### Dòng 42-64: Nhóm 3 — Bảo mật CSRF & Kiểm tra đăng nhập Admin

```php
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf_token'];
}
function csrfField(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">'; }
function csrfCheck(bool $asJson = false): void {
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($token) || $token === '' || !hash_equals(csrfToken(), $token)) {
        setFlash('error', 'Phiên biểu mẫu không hợp lệ hoặc đã hết hạn.');
        redirect($_SERVER['HTTP_REFERER'] ?? url('home'));
    }
}
function isLogin(): bool { return !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'ADMIN'); }
function currentUser(): ?array { return isLogin() ? $_SESSION['user'] : null; }
function requireAdmin(bool $asJson = false): void {
    if (!isLogin()) {
        setFlash('error', 'Vui lòng đăng nhập tài khoản quản trị để tiếp tục.');
        redirectTo('auth', 'login');
    }
}
```

→ Giải thích:
- `random_bytes(32)` + `bin2hex()` sinh chuỗi ngẫu nhiên 64 ký tự hex an toàn mật mã, lưu trong Session.
- `csrfField()` in thẻ `<input type="hidden" name="csrf_token" ...>` đặt bên trong mọi `<form method="post">`.
- `hash_equals()` so sánh 2 chuỗi theo thời gian cố định (chống tấn công đo thời gian Timing Attack).
- `isLogin()` kiểm tra vừa có `$_SESSION['user']` vừa đúng `role === 'ADMIN'`.

### Dòng 66-104: Nhóm 4 & 5 — Đọc Input, Validate, Nhãn tồn kho & Phân trang

```php
function post(string $key, string $default = ''): string { return isset($_POST[$key]) && is_scalar($_POST[$key]) ? trim((string) $_POST[$key]) : $default; }
function get(string $key, string $default = ''): string  { return isset($_GET[$key]) && is_scalar($_GET[$key]) ? trim((string) $_GET[$key]) : $default; }
function postInt(string $key, int $default = 0): int     { return isset($_POST[$key]) && is_numeric($_POST[$key]) ? (int) $_POST[$key] : $default; }
function getInt(string $key, int $default = 0): int      { return isset($_GET[$key]) && is_numeric($_GET[$key]) ? (int) $_GET[$key] : $default; }
function isPhone(string $phone): bool { return (bool) preg_match('/^0\d{9,10}$/', $phone); }
function isEmail(string $email): bool { return (bool) filter_var($email, FILTER_VALIDATE_EMAIL); }
function textLength(string $text): int { return mb_strlen($text, 'UTF-8'); }
```

→ Giải thích:
- `post()`, `get()`, `postInt()`, `getInt()` giúp đọc dữ liệu từ form/URL an toàn, tự `trim()` khoảng trắng thừa và kiểm tra `is_scalar` (tránh lỗi nếu kẻ xấu gửi mảng `name[]=abc`).
- `textLength()` dùng `mb_strlen(..., 'UTF-8')` để đếm đúng số ký tự tiếng Việt (không bị `strlen()` đếm sai theo byte).
- `stockInfo()` & `stockBadge()` (dòng 76-85): quy đổi `(quantity, min_stock, status)` thành 4 trạng thái màu Bootstrap:
  - `INACTIVE` → xám (`Ngừng kinh doanh`)
  - `quantity <= 0` → đỏ (`Hết hàng`)
  - `0 < quantity <= min_stock` → vàng (`Sắp hết`)
  - Còn lại → xanh lá (`Còn hàng`)
- `paginate()` & `renderPagination()` (dòng 86-104): tính tổng số trang `ceil($total / $perPage)`, tính `$offset = ($page - 1) * $perPage` và in thanh nút phân trang Bootstrap giữ nguyên các tham số lọc trên URL.

### Dòng 106-180: Nhóm 6 — Bộ máy lọc sản phẩm dùng chung (`findProducts`)

```php
function buildProductWhere(array $filters, bool $isShop): array { ... }
function applyPriceAndStockWhere(array $filters, array &$conditions, array &$params): void { ... }
function findProducts(array $filters, bool $isShop = true, int $page = 1, int $perPage = 9): array { ... }
function attachSpecs(array &$products): void { ... }
```

→ Giải thích:
- Dùng chung cho **cả 3 nơi**: Trang chủ (`home/index.php`), Danh mục khách (`catalog/list.php`) và Quản trị sản phẩm + Xuất CSV (`products/list.php`, `products/export.php`).
- **Điểm hay 1 (Lọc danh mục cha ra cả danh mục con — dòng 124):**
  `(p.category_id = ? OR p.category_id IN (SELECT id FROM categories WHERE parent_id = ?))`
  → VD: Chọn danh mục cha "Thân máy ảnh" sẽ hiện cả "Máy ảnh Mirrorless" và "Máy ảnh DSLR".
- **Điểm hay 2 (Tự đảo giá nếu nhập ngược — dòng 143):** nếu khách nhập `price_min > price_max`, PHP tự hoán đổi 2 số để không bị rỗng kết quả.
- **Điểm hay 3 (Chống lỗi N+1 query — `attachSpecs()` dòng 169-180):** thay vì chạy 9 câu SQL riêng để lấy thông số cho 9 sản phẩm, nó gom 9 ID lại chạy **đúng 1 câu `WHERE product_id IN (?, ?, ...)`** rồi ghép 3 thông số đầu vào từng sản phẩm.

### Dòng 182-227: Cây danh mục 2 cấp, Đã xem gần đây & Danh sách So sánh

- `getCategoryTree()` (dòng 182-200): đọc bảng `categories`, xếp danh mục gốc (`parent_id IS NULL`, `level = 0`) lên trước rồi kẹp ngay danh mục con (`level = 1`, thêm tiền tố `'— '`) phía dưới.
- `pushRecent($productId)` & `getRecentProducts()` (dòng 202-217): lưu tối đa `MAX_RECENT = 8` ID sản phẩm vừa xem vào `$_SESSION['recent']` (đưa sản phẩm mới xem lên đầu bằng `array_unshift`).
- `getCompareIds()` (dòng 219-227): đọc `$_SESSION['compare']`, tự động lọc lại chỉ giữ các sản phẩm còn tồn tại và đang `ACTIVE` trong DB (tránh lỗi nếu Admin vừa ẩn/xóa sản phẩm mà khách đang chọn so sánh).

### Dòng 229-247: Nhóm 7 — Upload & xóa ảnh an toàn

```php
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
```

→ LƯU Ý (câu hỏi bảo mật rất hay bị hỏi):
- **Tại sao không kiểm tra đuôi file `.jpg` ở `$_FILES['name']`?** Vì kẻ xấu dễ dàng đổi tên file `shell.php` thành `shell.jpg` để qua mặt.
- Hàm này kiểm tra **3 lớp bảo vệ**: (1) Dung lượng ≤ 2MB, (2) Đọc chữ ký byte thật của file bằng `finfo_file()` + `getimagesize()`, (3) Tự đặt tên file mới ngẫu nhiên `random_bytes(16)` và lưu vào `uploads/products/` (nơi đã có `.htaccess` cấm chạy PHP).

---

## 8. `includes/stock.php` — NGHIỆP VỤ TỒN KHO & PHIẾU NHẬP (TRANSACTION)

**File:** `includes/stock.php` (116 dòng)
**Vai trò:** Trái tim nghiệp vụ kho của dự án. **Mọi thay đổi cột `products.quantity` trên toàn website đều bắt buộc đi qua file này.**

### Dòng 11-47: Hàm `changeStock()` — Thay đổi tồn kho + Khóa dòng `FOR UPDATE` + Ghi nhật ký

```php
$ownTx = !$pdo->inTransaction();
if ($ownTx) { $pdo->beginTransaction(); }
try {
    // BƯỚC 1: Khóa dòng sản phẩm bằng FOR UPDATE để chống 2 người xuất kho cùng lúc
    $row = getOne('SELECT id, quantity FROM products WHERE id = ? FOR UPDATE', [$productId]);
    if (!$row) { throw new Exception('Không tìm thấy sản phẩm cần cập nhật tồn kho.'); }

    // BƯỚC 2: Tính tồn kho sau biến động và chặn tuyệt đối tồn kho âm
    $before = (int) $row['quantity'];
    $after  = $before + $delta;
    if ($after < 0) { throw new Exception("Tồn kho không đủ (hiện còn {$before}, cần trừ " . abs($delta) . ').'); }

    // BƯỚC 3: Cập nhật số tồn mới và ghi nhật ký vào bảng stock_logs
    execute('UPDATE products SET quantity = ? WHERE id = ?', [$after, $productId]);
    insert('INSERT INTO stock_logs (product_id, user_id, type, change_qty, quantity_before, quantity_after, reason, receipt_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [$productId, $userId, $type, $delta, $before, $after, $reason, $receiptId]);
    if ($ownTx) { $pdo->commit(); }
    return $after;
} catch (Throwable $e) {
    if ($ownTx && $pdo->inTransaction()) { $pdo->rollBack(); }
    throw $e;
}
```

→ Giải thích:
- `$ownTx = !$pdo->inTransaction()`: rất thông minh — nếu `changeStock()` được gọi lẻ (từ nút Xuất kho) thì nó tự mở và `commit()` Transaction riêng; còn nếu được gọi bên trong `createReceipt()` (đã mở Transaction lớn sẵn) thì nó dùng chung Transaction đó!
- `SELECT ... FOR UPDATE`: khóa cứng dòng sản phẩm trong MySQL InnoDB cho đến khi `commit()`. Nếu 2 nhân viên cùng bấm xuất kho 1 sản phẩm đang còn 1 cái, người thứ 2 phải chờ người thứ 1 xong rồi đọc lại số tồn `0` → bị chặn ngay, **không bao giờ bị âm kho**.
- Luôn cập nhật `products.quantity` **đồng thời** với ghi `stock_logs` (nếu 1 trong 2 lỗi thì `rollBack()` hủy cả hai).

### Dòng 50-110: Hàm `validateReceiptInput()` & `createReceipt()` — Lập phiếu nhập nhiều dòng

- `validateReceiptInput()` (dòng 50-75): kiểm tra nhà cung cấp tồn tại, ngày nhập đúng định dạng `Y-m-d` và không ở tương lai, có ít nhất 1 dòng hàng, số lượng `1..100000`, giá nhập `>= 0`, và dùng mảng `$seen[$pid]` **chặn chọn trùng cùng 1 sản phẩm trên 2 dòng**.
- `createReceipt()` (dòng 78-110):
  1. `usort($lines, ...)` sắp xếp các dòng theo `product_id` tăng dần trước khi khóa `FOR UPDATE` (kỹ thuật chuẩn để **chống Deadlock** khi 2 phiếu nhập cùng lúc).
  2. Mở Transaction → `INSERT` đầu phiếu vào `import_receipts` với `total_amount = 0` để lấy `$receiptId`.
  3. Duyệt từng dòng: **server tự tính** `$subtotal = $qty * $price` (không tin số tiền tính sẵn từ trình duyệt!), `INSERT` vào `import_receipt_details`, gọi `changeStock($pid, $qty, 'IMPORT', ...)` để cộng tồn + ghi log.
  4. `UPDATE import_receipts SET total_amount = ?` → `commit()`. Nếu có bất kỳ dòng nào lỗi → `rollBack()` sạch sẽ cả phiếu.

### Dòng 113-116: Hàm `countLowOrOut()`

```php
function countLowOrOut(): int {
    return (int) getValue("SELECT COUNT(*) FROM products WHERE status = 'ACTIVE' AND (quantity = 0 OR (min_stock > 0 AND quantity <= min_stock))");
}
```

→ Giải thích: Đếm số sản phẩm đang kinh doanh bị hết hàng hoặc sắp hết hàng để gắn con số cảnh báo màu đỏ bên cạnh mục **Sản phẩm** trên thanh menu Admin (`templates/header.php`).

---

## 9. NHÓM GIAO DIỆN DÙNG CHUNG (`templates/`)

### 9.1. `templates/header.php` (96 dòng) — Đầu trang & Navbar Khách / Admin
- **Dòng 10-15:** Tính biến `$isAdminArea` (xem `$module` hiện tại có thuộc 6 module quản trị không), đếm số SP đang so sánh (`$compareCount`), đếm cảnh báo tồn kho (`$alertCount`), và lấy danh sách Flash message (`getFlashes()`).
- **Dòng 24-27:** Nạp Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Font Be Vietnam Pro và `templates/assets/css/style.css`.
- **Dòng 40-84:** Chia 2 nhánh menu rõ ràng:
  - Nếu đang ở khu vực Admin và đã đăng nhập: hiện 6 mục quản trị (`Sản phẩm`, `Danh mục`, `Thương hiệu`, `Nhà cung cấp`, `Phiếu nhập`, `Lịch sử kho`), nút về `Cửa hàng` và form `POST` **Đăng xuất** (có `csrfField()`).
  - Ngược lại (Khu vực Khách): hiện thanh tìm kiếm `GET` (`module=catalog&action=list&q=...`), menu `Trang chủ`, `Danh mục`, `So sánh (x/3)` và nút `Quản trị`.
- **Dòng 89-96:** Mở `<main>` và dùng `foreach ($flashes as $flash)` in hộp thông báo Alert Bootstrap (xanh/đỏ/vàng) có nút đóng `×`.

### 9.2. `templates/footer.php` (23 dòng) — Chân trang & nạp JS
- **Dòng 11-18:** Đóng `</main>` và in `<footer>` nền tối.
- **Dòng 20-21:** Nạp `bootstrap.bundle.min.js` (để chạy Modal, Alert, Navbar mobile) và **chỉ nạp `js/admin.js` khi đang ở các trang quản trị** (`products`, `categories`, `brands`, `suppliers`, `receipts`). Trang khách **không nạp file JS tự viết nào**.

### 9.3. `templates/product_card.php` (50 dòng) & `templates/product_grid.php` (37 dòng)
- `product_card.php`: Vẽ 1 thẻ `.card` sản phẩm gồm ảnh, mã SKU, `stockBadge($product)`, tên hãng/danh mục, tên SP, tối đa 3 thông số kỹ thuật, giá bán và 2 nút:
  - **Nút So sánh (dòng 38-45):** là 1 `<form method="post" action="index.php?module=compare&action=update">` kèm `csrfField()`, `compare_action=toggle`, `product_id`. Bấm vào sẽ gửi POST thuần lên server, không dùng AJAX.
  - **Nút Chi tiết:** thẻ `<a>` mở `catalog/detail&id=...`.
- `product_grid.php`: Nhận mảng `$result` từ `findProducts()`, hiện dòng "Tìm thấy X thiết bị", lặp `foreach ($items as $product)` nạp `product_card.php`, rồi in thanh phân trang bằng `renderPagination(...)`.

### 9.4. `templates/assets/css/style.css` (24 dòng)
- Chỉ bổ sung 3 class nhỏ (`.product-thumb-wrap`, `.product-thumb`, `.is-loading`) để giữ khung ảnh sản phẩm cao cố định `190px` và căn giữa gọn gàng bằng `object-fit: contain`. Toàn bộ giao diện còn lại dùng 100% class mặc định của **Bootstrap 5.3**.

---

## 10. NHÓM KHÁCH HÀNG (`modules/home/`, `modules/catalog/`, `modules/compare/`)

### 10.1. `modules/home/index.php` (93 dòng) — Trang chủ
- **Dòng 11-16 (`[BE]`):** Lấy danh sách danh mục gốc (`parent_id IS NULL`), kèm câu truy vấn con `(SELECT COUNT(*) ...)` đếm tổng số sản phẩm `ACTIVE` của cả danh mục cha lẫn danh mục con.
- **Dòng 19-22 (`[BE]`):** Gọi `findProducts(['sort' => 'newest'], true, 1, 6)` lấy 6 thiết bị mới cập nhật nhất, gọi `getCompareIds()` và `getRecentProducts()`.
- **Dòng 28-91 (`[FE]`):** Vẽ 4 khu vực: Hero banner → 5 ô Danh mục → lưới 6 Thiết bị mới (tái sử dụng `templates/product_card.php`) → mục "Đã xem gần đây" (chỉ hiện nếu `!empty($recentProducts)`, có form `POST` bấm xóa lịch sử gửi tới `catalog/clear_recent`).

### 10.2. `modules/catalog/list.php` (93 dòng) — Danh mục & Bộ lọc sản phẩm
- **Dòng 11-18 (`[BE]`):**
  ```php
  $rawBrands      = $_GET['brand_ids'] ?? [];
  $selectedBrands = array_values(array_filter(array_map('intval', is_array($rawBrands) ? $rawBrands : [$rawBrands]), fn($id) => $id > 0));
  $filterParams   = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_ids' => $selectedBrands, 'price_min' => get('price_min'), 'price_max' => get('price_max'), 'stock' => get('stock'), 'sort' => get('sort', 'newest')];
  $result         = findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP);
  ```
  → Giải thích: Đọc toàn bộ điều kiện lọc từ `$_GET`, ép mảng `brand_ids[]` sang số nguyên dương, gọi `findProducts(..., true, ..., 9)` để chỉ lấy sản phẩm `ACTIVE`, 9 sản phẩm/trang.
- **Dòng 28-91 (`[FE]`):** Chia 2 cột: cột trái (`col-lg-3`) là `<form method="get" action=".../index.php">` có 2 thẻ ẩn `module=catalog`, `action=list` cùng các ô lọc (Từ khóa, Danh mục, Checkbox nhiều thương hiệu `brand_ids[]`, Khoảng giá, Tình trạng kho, Sắp xếp) và nút **Áp dụng bộ lọc**; cột phải (`col-lg-9`) nhúng `templates/product_grid.php`.
→ LƯU Ý: Vì dùng `method="get"`, mọi điều kiện lọc đều hiện trên URL nên khách có thể copy link gửi bạn bè hoặc bấm F5 vẫn giữ nguyên kết quả lọc.

### 10.3. `modules/catalog/detail.php` (138 dòng) — Chi tiết sản phẩm & Gợi ý cùng Ngàm
- **Dòng 12-28 (`[BE]`):** Đọc `id` từ URL, truy vấn sản phẩm `WHERE p.id = ? AND p.status = 'ACTIVE'`. Nếu không tìm thấy (hoặc sản phẩm đã ngừng kinh doanh `INACTIVE`) → trả `http_response_code(404)` và dừng.
- **Dòng 31-34 (`[BE]`):** Gọi `pushRecent($productId)` lưu vào lịch sử đã xem, lấy danh sách thông số từ `product_specs`.
- **Dòng 37-65 (`[BE]` — Thuật toán gợi ý thiết bị tương thích cùng Ngàm):**
  ```php
  foreach ($specs as $spec) {
      if (mb_strtolower(trim($spec['spec_name']), 'UTF-8') === 'ngàm') {
          $mountValue = trim($spec['spec_value']);
          break;
      }
  }
  ```
  → Giải thích: Quét xem sản phẩm có thông số tên `"Ngàm"` (VD: `Sony E`, `Canon RF`) không. Nếu có → `SELECT DISTINCT` tối đa 4 sản phẩm `ACTIVE`, **khác danh mục** (`p.category_id <> ?`) nhưng **cùng Ngàm** (`ps.spec_value = ?`), ưu tiên hàng còn tồn (`ORDER BY (p.quantity > 0) DESC`). VD: xem Body Sony A7M4 (ngàm Sony E) sẽ tự gợi ý ống kính ngàm Sony E! Nếu không có ngàm → lấy 4 sản phẩm cùng danh mục thay thế.
- **Dòng 71-136 (`[FE]`):** In Breadcrumb → khung thông tin + giá + nút POST So sánh → bảng thông số kỹ thuật → lưới 4 sản phẩm gợi ý.

### 10.4. `modules/catalog/clear_recent.php` (21 dòng) — Xóa lịch sử xem
- Thuần `[BE]`: gọi `unset($_SESSION['recent'])`, `setFlash('info', ...)` rồi `redirectTo('home')`.

### 10.5. `modules/compare/update.php` (60 dòng) — Xử lý Thêm / Bỏ / Xóa So sánh (POST thuần)
- **Dòng 10-16:** Chỉ nhận `POST` (gõ GET thì đẩy về `compare/index`). Đọc `compare_action` (`toggle` | `remove` | `clear`), `product_id` và địa chỉ trang trước `$backUrl = $_SERVER['HTTP_REFERER'] ?? url('compare', 'index')`.
- **Dòng 18-29:** Nếu `clear` → gán `$_SESSION['compare'] = []`; nếu `remove` → lọc bỏ `$prodId` khỏi mảng session.
- **Dòng 32-59:** Nếu `toggle`:
  - Nếu đã có trong danh sách → gỡ ra.
  - Nếu chưa có nhưng đã đủ `MAX_COMPARE` (3 sản phẩm) → `setFlash('error', ...)` và quay lại.
  - Kiểm tra sản phẩm còn tồn tại & `ACTIVE` trong DB → thêm vào `$_SESSION['compare']`, `setFlash('success', ...)` rồi `redirect($backUrl)`.

### 10.6. `modules/compare/index.php` (99 dòng) — Bảng So sánh tối đa 3 thiết bị
- **Dòng 11-29 (`[BE]`):** Lấy danh sách ID từ `getCompareIds()`, truy vấn các sản phẩm đó (giữ đúng thứ tự người dùng chọn bằng mảng `$byId`), truy vấn `product_specs` gom toàn bộ tên thông số khác nhau vào mảng `$allSpecs` và ánh xạ `$specMap[$productId][$specName] = $specValue`.
- **Dòng 35-97 (`[FE]`):** Nếu `< 2` sản phẩm thì hiện cảnh báo mời chọn thêm. Vẽ bảng so sánh: mỗi sản phẩm là 1 cột (có form POST **Bỏ khỏi so sánh**), mỗi tiêu chí (Giá, Tồn kho, Hãng/Danh mục, từng thông số trong `$allSpecs`) là 1 hàng — sản phẩm nào thiếu thông số đó thì hiện dấu `—`.

---

## 11. NHÓM ĐĂNG NHẬP & ĐĂNG XUẤT (`modules/auth/`)

### 11.1. `modules/auth/login.php` (63 dòng)
- **Dòng 11:** Nếu `isLogin()` đã đúng thì chuyển thẳng vào `products/list`.
- **Dòng 14-37 (Xử lý POST đăng nhập):**
  ```php
  $user       = getOne('SELECT id, username, password, full_name, email, role, status FROM users WHERE username = ?', [$username]);
  $dummyHash  = '$2y$10$RgDTmqJERaqj4yyEoLaAXeQIVu.kx44BDlprAP6AxyV29ORyFPvEO';
  $passwordOk = password_verify($password, $user ? (string) $user['password'] : $dummyHash);

  if (!$user || !$passwordOk || $user['role'] !== 'ADMIN' || $user['status'] !== 'ACTIVE') {
      setFlash('error', 'Sai tên đăng nhập hoặc mật khẩu.');
      redirectTo('auth', 'login');
  }
  session_regenerate_id(true);
  $_SESSION['user'] = [...];
  ```
  → Giải thích & LƯU Ý bảo mật:
  - Luôn gọi `password_verify()` (dùng `$dummyHash` khi không tìm thấy user) để thời gian phản hồi giống nhau → kẻ xấu không đoán được username có tồn tại hay không.
  - Luôn trả chung 1 câu báo lỗi `"Sai tên đăng nhập hoặc mật khẩu."`.
  - `session_regenerate_id(true)`: cấp mã phiên `PHPSESSID` mới tinh ngay sau khi đăng nhập thành công (chống tấn công **Session Fixation**).

### 11.2. `modules/auth/logout.php` (41 dòng)
- **Dòng 17-20:** Chặn `GET`, chỉ cho phép `POST` (chống kẻ xấu nhúng link đăng xuất vào thẻ `<img src="...?module=auth&action=logout">`).
- **Dòng 23-36:** Xóa trắng `$_SESSION = []`, hủy cookie `PHPSESSID` trên trình duyệt bằng `setcookie(..., time() - 42000)`, gọi `session_destroy()`.
- **Dòng 39-41:** Gọi `session_start()` mới sạch chỉ để gắn Flash `"Đã đăng xuất..."` rồi `redirectTo('home')`.

---

## 12. NHÓM QUẢN TRỊ SẢN PHẨM (`modules/products/`)

### 12.1. `modules/products/list.php` (154 dòng) — Bảng quản lý sản phẩm Admin
- **Dòng 11-15 (`[BE]`):** Đọc 6 tiêu chí lọc từ `$_GET`, gọi `findProducts($filters, false, getInt('page', 1), PER_PAGE_ADMIN)` (`$isShop = false` nên hiện cả sản phẩm `INACTIVE`).
- **Dòng 32-81 (`[FE]`):** Thanh bộ lọc `method="get"`, nút **Lọc nhanh: Sắp hết / Hết hàng** (`stock=alert`), nút **Xuất CSV theo bộ lọc**, nút **Thêm sản phẩm mới**.
- **Dòng 89-119 (`[FE]` — Bảng dữ liệu & Sửa nhanh POST thuần):**
  ```php
  <?php $formId = 'quick-edit-' . (int) $p['id']; ?>
  <td><input type="number" name="price" form="<?= $formId ?>" ...></td>
  ...
  <td><input type="number" name="min_stock" form="<?= $formId ?>" ...></td>
  <td><select name="status" form="<?= $formId ?>" ...>...</select></td>
  <td>
      <form id="<?= $formId ?>" method="post" action="<?= e(url('products', 'quick_edit')) ?>" class="d-inline">
          <?= csrfField() ?>
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <button type="submit" ...><i class="bi bi-check2"></i></button>
      </form>
  ```
  → Giải thích: Trong HTML không được đặt thẻ `<form>` bọc trực tiếp `<tr>`, nên ta dùng thuộc tính HTML5 **`form="quick-edit-{id}"`** gắn 3 ô nhập (`price`, `min_stock`, `status`) vào chiếc `<form>` nằm ở cột cuối → bấm nút tích xanh sẽ gửi **POST thuần** sang `products/quick_edit.php` mà **không cần AJAX**.
  - Các dòng có sản phẩm hết hàng tự tô nền đỏ (`table-danger`), sắp hết tô nền vàng (`table-warning`).
- **Dòng 127-152 (`[FE]`):** 2 Bootstrap Modal dùng chung cho cả bảng: `#adjustModal` (gửi POST tới `products/adjust`) và `#deleteModal` (gửi POST tới `products/delete`). Khi bấm nút ở dòng nào, `js/admin.js` sẽ đổ `data-id`, `data-name`, `data-qty` của dòng đó vào 2 Modal này.

### 12.2. `modules/products/quick_edit.php` (42 dòng) — Lưu sửa nhanh (POST thuần)
- **Dòng 16-19:** Chặn tuyệt đối nếu `array_key_exists('quantity', $_POST)` (bảo vệ quy tắc: không bao giờ sửa tồn kho trực tiếp).
- **Dòng 22-35:** Kiểm tra `id > 0`, `price >= 0`, `min_stock >= 0`, `status` thuộc `ACTIVE|INACTIVE` và sản phẩm tồn tại trong DB.
- **Dòng 38-41:** `UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?`, gắn `setFlash('success', ...)` rồi `redirect($_SERVER['HTTP_REFERER'])` để giữ nguyên trang và bộ lọc đang xem.

### 12.3. `modules/products/form.php` (124 dòng) — Form Thêm / Sửa sản phẩm dùng chung
- **Dòng 11-17 (`[BE]`):** Kiểm tra `$_GET['id']`: có `id > 0` → chế độ **Sửa** (`$isEdit = true`, đọc dữ liệu sản phẩm cũ điền sẵn vào form); không có → chế độ **Thêm mới** (`$isEdit = false`).
- **Dòng 35:** `<form method="post" action="...products&action=save" enctype="multipart/form-data">` — → LƯU Ý: bắt buộc có `enctype="multipart/form-data"` thì PHP mới nhận được file ảnh trong `$_FILES['image']`!
- **Dòng 97-101:**
  - Nếu **Thêm mới**: có ô nhập **Số lượng tồn đầu kỳ** (`initial_quantity`).
  - Nếu **Sửa**: **ẩn ô nhập số lượng**, chỉ hiện số tồn kho hiện tại ở dạng chỉ đọc (bắt buộc đổi tồn qua Nhập/Xuất kho).

### 12.4. `modules/products/save.php` (96 dòng) — Xử lý Lưu sản phẩm
- **Dòng 11-44:** Đọc dữ liệu POST, kiểm tra độ dài SKU/Tên, giá/ngưỡng không âm, danh mục/nhà cung cấp/thương hiệu tồn tại, và kiểm tra **trùng mã SKU** (`SELECT id FROM products WHERE code = ? AND id <> ?`).
- **Dòng 47-57:** Nếu Admin chọn file ảnh mới (`!empty($_FILES['image']['name'])`) → gọi `saveProductImage($_FILES['image'])`.
- **Dòng 60-95 (Ghi DB trong 1 Transaction):**
  - Nếu Sửa (`$productId > 0`): `UPDATE products` + `DELETE FROM product_specs WHERE product_id = ?`.
  - Nếu Thêm mới: `INSERT INTO products` (với `quantity = 0`), rồi nếu `$initialQty > 0` thì gọi `changeStock($productId, $initialQty, 'ADJUSTMENT', 'Tồn đầu kỳ', ...)` để ghi nhận tồn kho đúng quy trình.
  - Duyệt mảng `spec_name[]` & `spec_value[]` → `INSERT` từng thông số vào `product_specs`.
  - `commit()` xong mới xóa ảnh cũ (nếu vừa thay ảnh mới). Nếu có lỗi bất kỳ → `rollBack()` và xóa luôn ảnh mới upload để không để rác trên ổ đĩa!

### 12.5. `modules/products/adjust.php` (41 dòng) — Xuất kho / Điều chỉnh kiểm kê
- **Dòng 11-32:** Đọc từ Modal `#adjustModal`, kiểm tra số lượng `1..100000` và lý do bắt buộc nhập, quy đổi loại giao dịch sang dấu `+` / `-`:
  - `EXPORT` → `['EXPORT', -$quantity]`
  - `ADJUSTMENT_ADD` → `['ADJUSTMENT', +$quantity]`
  - `ADJUSTMENT_SUB` → `['ADJUSTMENT', -$quantity]`
- **Dòng 35-41:** Gọi `changeStock($productId, $delta, $type, $reason, $userId)` (bọc trong `try/catch` để nếu xuất quá tồn kho sẽ bắt thông báo lỗi và hiện Flash đỏ).

### 12.6. `modules/products/delete.php` (46 dòng) — Xóa cứng hoặc Xóa mềm
- **Dòng 30-31:** Đếm số dòng liên quan trong `stock_logs` (`$logCount`) và `import_receipt_details` (`$receiptCount`).
- **Dòng 34-44:**
  - Nếu `$logCount > 0 || $receiptCount > 0` → **Xóa mềm**: chỉ chạy `UPDATE products SET status = 'INACTIVE'` để bảo toàn sổ kho và chứng từ lịch sử.
  - Nếu cả 2 đều bằng `0` → **Xóa cứng**: chạy `DELETE FROM products` + `deleteProductImage(...)`.

### 12.7. `modules/products/export.php` (34 dòng) — Xuất Excel CSV
- **Dòng 11-14:** Hàm `sanitizeCsvCell()` thêm dấu nháy đơn `'` phía trước nếu ô dữ liệu bắt đầu bằng `=`, `+`, `-`, `@` → **chống lỗ hổng CSV Formula Injection** khi mở bằng Excel.
- **Dòng 17-18:** Gọi `findProducts($filters, false, 1, 0)` (`$perPage = 0` = lấy toàn bộ không phân trang theo đúng bộ lọc đang chọn).
- **Dòng 22-25:** Gửi header `Content-Type: text/csv` và ghi 3 byte BOM `"\xEF\xBB\xBF"` để Microsoft Excel hiển thị chuẩn tiếng Việt UTF-8 không bị lỗi font.

---

## 13. NHÓM QUẢN TRỊ DANH MỤC, THƯƠNG HIỆU, NHÀ CUNG CẤP

Cả 3 module này đều áp dụng **chung 1 mẫu thiết kế rất gọn (3 file mỗi module)**:
- `list.php` (`[BE + FE]`): Chia 2 cột — cột trái là Form Thêm/Sửa dùng chung (nếu URL có `?edit=ID` thì nạp dữ liệu cũ để Sửa, không có thì Thêm mới), cột phải là Bảng danh sách + nút Sửa + nút Xóa (mở `#deleteModal`).
- `save.php` (`[BE]`): Validate dữ liệu + kiểm tra trùng tên → `INSERT` hoặc `UPDATE` → `setFlash()` → `redirectTo(..., 'list')`.
- `delete.php` (`[BE]`): Kiểm tra ràng buộc dữ liệu con trước khi xóa (tránh lỗi khóa ngoại `FOREIGN KEY RESTRICT`) → `DELETE` → `redirectTo(..., 'list')`.

### 13.1. `modules/categories/` (`list.php` 106 dòng, `save.php` 54 dòng, `delete.php` 43 dòng)
- **Điểm đặc biệt ở `save.php` (dòng 30-44 — Luật cây tối đa 2 cấp):**
  1. Không cho danh mục tự chọn chính mình làm cha (`$parentVal === $categoryId`).
  2. Danh mục cha được chọn bắt buộc phải là danh mục cấp 1 (`$parentRow['parent_id'] === null`) → chặn tạo cấp 3.
  3. Nếu danh mục đang sửa **đã có danh mục con** thì không cho hạ xuống làm cấp 2.
- **Điểm đặc biệt ở `delete.php` (dòng 27-38):** Chặn xóa nếu còn danh mục con (`WHERE parent_id = ?`) **hoặc** còn sản phẩm thuộc danh mục đó (`WHERE category_id = ?`).

### 13.2. `modules/brands/` (`list.php` 79 dòng, `save.php` 54 dòng, `delete.php` 36 dòng)
- `save.php`: Kiểm tra tên 1–100 ký tự, logo ≤ 255 ký tự, chống trùng tên (`WHERE name = ? AND id <> ?`).
- `delete.php`: Đếm số sản phẩm có `brand_id = ?`; nếu `> 0` thì chặn xóa và báo rõ còn bao nhiêu sản phẩm.

### 13.3. `modules/suppliers/` (`list.php` 115 dòng, `save.php` 45 dòng, `delete.php` 38 dòng)
- `save.php`: Ngoài kiểm tra độ dài và trùng tên, kiểm tra thêm **SĐT Việt Nam** bằng `isPhone($phone)` (bắt đầu bằng `0`, 10–11 chữ số) và **Email** bằng `isEmail($email)` (nếu có nhập).
- `delete.php`: Chặn xóa nếu nhà cung cấp đang gắn với bất kỳ sản phẩm (`products.supplier_id`) **hoặc** phiếu nhập kho (`import_receipts.supplier_id`) nào.

---

## 14. NHÓM PHIẾU NHẬP KHO & LỊCH SỬ KHO (`modules/receipts/`, `modules/stock/`)

### 14.1. `modules/receipts/list.php` (91 dòng) — Danh sách Phiếu nhập kho
- **Dòng 11-30 (`[BE]`):** Lọc phiếu nhập theo `supplier_id`, khoảng ngày `date_from` – `date_to` (kiểm tra đúng định dạng `YYYY-MM-DD`), JOIN với `suppliers` và `users`, phân trang 10 dòng/trang.
- **Dòng 72:** Format mã phiếu đẹp bằng `sprintf('PN-%06d', $r['id'])` (VD: ID `1` → `PN-000001`).
- → LƯU Ý nghiệp vụ: Phiếu nhập kho **không có nút Sửa/Xóa** để đảm bảo tính minh bạch sổ sách kế toán (nếu nhập nhầm thì dùng chức năng **Điều chỉnh kiểm kê** ở bảng Sản phẩm để tạo bút toán đối ứng có lưu vết).

### 14.2. `modules/receipts/add.php` (112 dòng) — Lập Phiếu nhập kho nhiều dòng
- **Dòng 17-34 (`[BE]` khi POST):**
  ```php
  $pids   = $_POST['product_id'] ?? [];
  $qtys   = $_POST['quantity'] ?? [];
  $prices = $_POST['import_price'] ?? [];
  foreach ($pids as $idx => $pid) {
      $lines[] = ['product_id' => (int) $pid, 'quantity' => (int) ($qtys[$idx] ?? 0), 'import_price' => (int) ($prices[$idx] ?? 0)];
  }
  try {
      $receiptId = createReceipt($supplierId, $importDate, $lines, $note, (int) (currentUser()['id'] ?? 1));
      setFlash('success', sprintf('Đã lập phiếu nhập kho #PN-%06d và cộng tồn kho thành công.', $receiptId));
      redirectTo('receipts', 'detail', ['id' => $receiptId]);
  } catch (Throwable $e) {
      $errorMsg = $e->getMessage();
  }
  ```
  → Giải thích: Gom 3 mảng song song `product_id[]`, `quantity[]`, `import_price[]` thành mảng `$lines`, gọi `createReceipt()` trong `includes/stock.php`. Nếu thành công → chuyển sang trang chi tiết phiếu vừa lập; nếu có lỗi (VD chọn trùng sản phẩm) → **không redirect** mà giữ nguyên toàn bộ các dòng Admin đã nhập để sửa lại ngay!

### 14.3. `modules/receipts/detail.php` (71 dòng) & `modules/receipts/print.php` (62 dòng)
- `detail.php`: Hiển thị đầy đủ đầu phiếu (nhà cung cấp, ngày nhập, người lập, tổng tiền, ghi chú) và bảng chi tiết các sản phẩm nhập, kèm nút **In phiếu nhập** (`target="_blank"`).
- `print.php`: Là trang HTML độc lập (không nạp `header.php` / `footer.php`), nền trắng chữ đen khổ giấy A4, có 3 ô chữ ký (**Người lập phiếu**, **Người giao hàng**, **Thủ kho**) và CSS `@media print { .no-print { display: none !important; } }` để khi bấm nút **In phiếu ngay (`window.print()`)** thì tự ẩn thanh nút bấm ở trên.

### 14.4. `modules/stock/logs.php` (109 dòng) — Lịch sử Biến động Tồn kho
- **Dòng 11-31 (`[BE]`):** Lọc bảng `stock_logs` theo `product_id`, loại giao dịch (`IMPORT` / `EXPORT` / `ADJUSTMENT`), khoảng ngày `date_from` – `date_to`, sắp xếp mới nhất lên đầu (`ORDER BY l.created_at DESC, l.id DESC`), phân trang 10 dòng/trang.
- **Dòng 81-100 (`[FE]`):** Hiển thị rõ: Thời điểm, Thiết bị + SKU, Nhãn loại (Xanh lá = `IMPORT`, Đỏ = `EXPORT`, Xanh dương = `ADJUSTMENT`), Số thay đổi (`+5` màu xanh / `-2` màu đỏ), Tồn trước → Tồn sau, Lý do + Người thực hiện, và link bấm thẳng về Phiếu nhập `#PN-...` nếu là giao dịch nhập kho.

---

## 15. `js/admin.js` — JAVASCRIPT HỖ TRỢ GIAO DIỆN QUẢN TRỊ (KHÔNG AJAX)

**File:** `js/admin.js` (100 dòng)
**Vai trò:** Chỉ thao tác DOM thuần trên trình duyệt ở các trang Admin, **không gọi `fetch()` / không có AJAX**.

### Dòng 11-31: Bước 1 — Điền dữ liệu vào Modal Xóa & Modal Xuất/Điều chỉnh kho

```javascript
document.addEventListener('click', function (event) {
    var btnDel = event.target.closest('.btn-open-delete');
    if (btnDel) {
        document.getElementById('delete-target-id').value = btnDel.getAttribute('data-id') || '0';
        document.getElementById('delete-target-name').textContent = btnDel.getAttribute('data-name') || '';
    }
    ...
});
```

→ Giải thích: Thay vì tạo 10 cái Modal giống nhau cho 10 dòng trong bảng, cả bảng chỉ cần **1 Modal duy nhất**. Khi bấm nút Xóa ở dòng nào, JS đọc `data-id` và `data-name` của nút đó đổ vào ô ẩn `#delete-target-id` và tên `#delete-target-name` bên trong Modal. Dùng `.textContent` (không dùng `.innerHTML`) để chống XSS.

### Dòng 33-55: Bước 2 — Thêm / Bớt dòng Thông số kỹ thuật trên form Sản phẩm
- Bấm nút `#btn-add-spec`: sao chép dòng đầu tiên bằng `firstRow.cloneNode(true)`, xóa trắng giá trị các ô input rồi gắn vào cuối `#specs-container`.
- Bấm nút `×` (`.btn-remove-spec`): nếu còn `> 1` dòng thì xóa dòng đó; nếu chỉ còn 1 dòng duy nhất thì chỉ xóa trắng chữ (không xóa mất dòng mẫu).

### Dòng 57-99: Bước 3 — Thêm / Bớt dòng Phiếu nhập kho & Tự tính Tạm tính
- Hàm `updateReceiptTotals()`: duyệt mọi dòng `.receipt-line-row`, lấy `số lượng × đơn giá` rồi định dạng tiền Việt (`toLocaleString('vi-VN') + ' đ'`) hiển thị vào ô Tạm tính và Tổng cộng ngay khi người dùng gõ (`event 'input'`).
- → LƯU Ý: Số tiền JS tính ở đây chỉ để **hiển thị cho Admin dễ nhìn**; khi bấm Hoàn tất, **PHP server (`createReceipt`) vẫn tự tính lại toàn bộ** để chống sửa số tiền từ trình duyệt!

---

## 16. BỘ CÂU HỎI VẤN ĐÁP THẦY CÔ HAY HỎI NHẤT

1. **Hỏi: Website của em có dùng Framework hay AJAX không?**
   - **Trả lời:** Dạ không, em viết hoàn toàn bằng **PHP thuần + PDO MySQL + Bootstrap 5.3** theo mô hình Front Controller (`index.php?module=...&action=...`) và PRG (Post → Redirect → Get), không dùng AJAX; file `js/admin.js` chỉ hỗ trợ mở Modal và thêm/bớt dòng động trên giao diện.
2. **Hỏi: Làm sao chống SQL Injection và XSS?**
   - **Trả lời:** 100% câu truy vấn SQL đều đi qua 5 hàm trong `includes/connect.php` dùng **PDO Prepared Statement** (tách câu SQL và tham số `?`, tắt `ATTR_EMULATE_PREPARES`). Mọi dữ liệu in ra HTML đều bọc qua hàm `e()` (`htmlspecialchars` UTF-8) để chống XSS.
3. **Hỏi: CSRF là gì và em xử lý ở đâu?**
   - **Trả lời:** CSRF là tấn công giả mạo form từ trang web khác. Em xử lý tập trung tại 1 chỗ duy nhất: mọi `<form method="post">` đều in mã bí mật qua `csrfField()`, và `index.php` tự động gọi `csrfCheck()` cho mọi request `POST` trước khi cho phép chạy module.
4. **Hỏi: Tại sao sửa sản phẩm không cho sửa trực tiếp số lượng tồn kho?**
   - **Trả lời:** Để đảm bảo tính nhất quán sổ sách. Mọi biến động tồn kho bắt buộc đi qua hàm `changeStock()` trong `includes/stock.php`: dùng **Transaction** + `SELECT ... FOR UPDATE` (khóa dòng chống âm kho khi thao tác đồng thời) và luôn ghi vết đầy đủ vào bảng `stock_logs`.
5. **Hỏi: Khi xóa sản phẩm đã từng nhập kho thì hệ thống xử lý thế nào?**
   - **Trả lời:** Trong `modules/products/delete.php`, hệ thống đếm số bản ghi ở `stock_logs` và `import_receipt_details`. Nếu đã phát sinh lịch sử kho thì chỉ **xóa mềm** (chuyển `status = 'INACTIVE'`) để giữ nguyên chứng từ; chỉ **xóa cứng** (`DELETE`) khi sản phẩm chưa có lịch sử nào.
