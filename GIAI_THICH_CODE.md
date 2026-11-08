# ProGear Studio — GIẢI THÍCH CHI TIẾT TỪNG DÒNG CODE (PHONG CÁCH SPEEDSHIP)

> **Tài liệu học tập & bảo vệ đồ án PHP & MySQL**
>
> Tài liệu này giải thích **100% mã nguồn** của website **ProGear Studio** (phiên bản viết lại bằng hàm thuần PHP theo phong cách SpeedShip).
> Mỗi khối code đều có phần **`→ Giải thích:`** ngay bên dưới, kèm **`→ VD:`** (ví dụ thực tế) và **`→ LƯU Ý:`** (những câu hỏi thầy cô hay hỏi khi vấn đáp).

---

## MỤC LỤC (THEO ĐÚNG THỨ TỰ FILE ĐƯỢC NẠP KHI CHẠY)

1. [Từ điển Thuật ngữ Cốt lõi (Đọc trước tiên)](#1-từ-điển-thuật-ngữ-cốt-lõi)
2. [Sơ đồ Luồng đi của 1 Request từ Trình duyệt tới MySQL](#2-sơ-đồ-luồng-đi-của-1-request)
3. [`index.php` — Cổng điều hướng duy nhất (Front Controller)](#3-indexphp--cổng-điều-hướng-duy-nhất)
4. [`config.php` — Cấu hình trung tâm & Hằng số hệ thống](#4-configphp--cấu-hình-trung-tâm)
5. [`includes/connect.php` — Kết nối PDO & 5 hàm truy vấn gốc](#5-includesconnectphp--kết-nối-pdo--5-hàm-truy-vấn)
6. [`includes/functions.php` — Bộ hàm dùng chung toàn hệ thống](#6-includesfunctionsphp--bộ-hàm-dùng-chung)
7. [`includes/stock.php` — Nghiệp vụ Tồn kho & Phiếu nhập (Transaction)](#7-includesstockphp--nghiệp-vụ-tồn-kho--phiếu-nhập)
8. [Nhóm Module Xác thực (`modules/auth/login.php`, `logout.php`)](#8-nhóm-module-xác-thực-modulesauth)
9. [Nhóm Module Danh mục, Thương hiệu, Nhà cung cấp (`categories`, `brands`, `suppliers`)](#9-nhóm-module-danh-mục-thương-hiệu-nhà-cung-cấp)
10. [Nhóm Module Quản trị Sản phẩm (`modules/products/*`)](#10-nhóm-module-quản-trị-sản-phẩm-modulesproducts)
11. [Nhóm Module Phiếu nhập & Lịch sử Kho (`modules/receipts/*`, `modules/stock/logs.php`)](#11-nhóm-module-phiếu-nhập--lịch-sử-kho)
12. [Nhóm Module Cửa hàng Khách (`home`, `catalog`, `compare`)](#12-nhóm-module-cửa-hàng-khách)
13. [Nhóm Module API AJAX (`modules/api/*`)](#13-nhóm-module-api-ajax-modulesapi)
14. [Nhóm Giao diện Dùng chung (`templates/*`)](#14-nhóm-giao-diện-dùng-chung-templates)
15. [Nhóm JavaScript Phía Trình duyệt (`js/app.js`, `catalog.js`, `admin.js`)](#15-nhóm-javascript-phía-trình-duyệt-js)

---

## 1. TỪ ĐIỂN THUẬT NGỮ CỐT LÕI

| Thuật ngữ | Giải thích dễ hiểu | Chỗ áp dụng trong dự án |
|---|---|---|
| **Front Controller** | Toàn bộ website chỉ có **1 cửa vào duy nhất** là `index.php`. Mọi trang đều gọi qua `?module=...&action=...`. Giúp kiểm tra đăng nhập và CSRF ở đúng 1 chỗ, không bị quên. | `index.php` (dòng 1–61) |
| **PRG (Post-Redirect-Get)** | Sau khi xử lý xong form `POST` (thêm/sửa/xóa), server **không** in HTML ngay mà gọi `redirectTo(...)` để chuyển trình duyệt sang trang `GET`. Nhờ vậy người dùng bấm `F5` không bị gửi lặp lại form. | Tất cả file `save.php`, `delete.php`, `adjust.php`, `login.php` |
| **Session (`$_SESSION`)** | Bộ nhớ tạm trên máy chủ gắn với từng trình duyệt (qua cookie `PHPSESSID`). Dùng để nhớ: Admin đang đăng nhập, thông báo Flash, CSRF token, sản phẩm Đã xem, sản phẩm So sánh. | `index.php` (dòng 13), `includes/functions.php` |
| **Prepared Statement (`?`)** | Cách gửi câu lệnh SQL tách rời phần khung câu lệnh và phần dữ liệu (`?`). MySQL không bao giờ hiểu nhầm dữ liệu người dùng nhập là lệnh SQL $\to$ **chống 100% SQL Injection**. | `includes/connect.php` (dòng 24–67) |
| **XSS (Cross-Site Scripting)** | Lỗi kẻ xấu chèn thẻ `<script>...</script>` vào tên sản phẩm hoặc ô tìm kiếm để đánh cắp phiên đăng nhập. Cách chống: mọi dữ liệu in ra HTML đều bọc trong hàm `e()`, còn trong JS dùng `textContent`. | Hàm `e()` ở `includes/functions.php` (dòng 18), `js/app.js` (dòng 49) |
| **CSRF (Cross-Site Request Forgery)** | Lỗi trang web lạ lừa trình duyệt của Admin tự gửi lệnh POST xóa/sửa dữ liệu. Cách chống: mỗi phiên có 1 mã bí mật `csrf_token` 64 ký tự đặt trong form (`csrfField()`) và header AJAX (`X-CSRF-Token`). | `index.php` (dòng 35–37), `includes/functions.php` (dòng 42–56) |
| **Transaction (`beginTransaction` / `commit` / `rollBack`)** | Gom nhiều câu lệnh SQL thành **1 gói không thể tách rời**: hoặc tất cả cùng thành công (`commit`), hoặc nếu 1 câu lỗi thì hủy hết quay về trạng thái ban đầu (`rollBack`). | `includes/stock.php` (dòng 19–46, 85–108), `modules/products/save.php` (dòng 56–95) |
| **`SELECT ... FOR UPDATE`** | Khóa dòng dữ liệu đang đọc trong Transaction. Nếu 2 người cùng bấm xuất chiếc máy ảnh cuối cùng ở cùng 1 mili-giây, người thứ 2 phải xếp hàng đợi người thứ 1 trừ kho xong mới được đọc số tồn $\to$ **không bao giờ bị âm kho**. | `includes/stock.php` (dòng 22) |

---

## 2. SƠ ĐỒ LUỒNG ĐI CỦA 1 REQUEST

```text
Trình duyệt truy cập:
http://localhost/camera-store/index.php?module=products&action=save (POST)
        │
        ▼
┌──────────────────────────────────────────────────────────┐
│ 1. index.php (Front Controller)                          │
│    - Mở session_start(), đặt hằng _STORE_ACCESS = true   │
│    - Nạp config.php, connect.php, functions.php, stock.php│
│    - Đọc $module = 'products', $action = 'save'          │
│    - Kiểm tra quyền Admin: requireAdmin()                │
│    - Kiểm tra mã chống giả mạo: csrfCheck()              │
└───────────────────────────┬──────────────────────────────┘
                            │ Hợp lệ
                            ▼
┌──────────────────────────────────────────────────────────┐
│ 2. modules/products/save.php                             │
│    - Đọc dữ liệu form bằng post(), postInt()             │
│    - Kiểm tra độ dài, giá >= 0, mã SKU không trùng       │
│    - Lưu file ảnh qua saveProductImage()                 │
│    - Mở $pdo->beginTransaction()                         │
│    - Gọi insert() / execute() trong includes/connect.php │
│    - Nếu tạo mới có tồn đầu > 0 -> gọi changeStock()     │
│    - $pdo->commit()                                      │
└───────────────────────────┬──────────────────────────────┘
                            │
                            ▼
┌──────────────────────────────────────────────────────────┐
│ 3. Cơ sở dữ liệu MySQL (camera_store_db)                 │
│    - Ghi vào bảng products, product_specs, stock_logs    │
└───────────────────────────┬──────────────────────────────┘
                            │
                            ▼
┌──────────────────────────────────────────────────────────┐
│ 4. Chuyển hướng PRG: setFlash() + redirectTo()           │
│    - Trình duyệt tự chuyển sang GET ?module=products&action=list │
│    - Nạp templates/header.php -> bảng SP -> footer.php   │
└──────────────────────────────────────────────────────────┘
```

---

## 3. `index.php` — CỔNG ĐIỀU HƯỚNG DUY NHẤT (Dòng 1 – 61)

### Khối 1: Khởi tạo phiên, Header bảo mật và nạp thư viện (Dòng 8 – 19)
```php
ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
define('_STORE_ACCESS', true);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/connect.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/stock.php';
```
- **→ Giải thích:**
  - `display_errors = '0'`: Tắt việc in lỗi PHP thô ra màn hình để kẻ xấu không dò được cấu trúc bảng hay đường dẫn thư mục.
  - `httponly => true`: Ngăn mã JavaScript đọc trộm cookie `PHPSESSID` qua `document.cookie`.
  - `define('_STORE_ACCESS', true)`: Đặt "con dấu" xác nhận request đi qua cửa chính `index.php`. Mọi file trong `includes/`, `modules/`, `templates/` đều kiểm tra hằng số này ở dòng đầu tiên.

### Khối 2: Đọc và làm sạch `$module`, `$action` (Dòng 21 – 23)
```php
$module = preg_replace('/[^a-z0-9_]/i', '', $_GET['module'] ?? 'home') ?: 'home';
$action = preg_replace('/[^a-z0-9_]/i', '', $_GET['action'] ?? 'index') ?: 'index';
```
- **→ Giải thích:** Lấy tên thư mục (`module`) và tên file (`action`) từ URL. Hàm `preg_replace('/[^a-z0-9_]/i', '', ...)` xóa sạch mọi ký tự không phải chữ cái, số hoặc dấu gạch dưới.
- **→ VD:** Nếu kẻ xấu gõ `?module=../../Windows/system32`, các dấu `.` và `/` bị xóa sạch thành `Windowssystem32` $\to$ không bao giờ nhảy ra ngoài thư mục `modules/` được (**chống Path Traversal**).

### Khối 3: Kiểm tra quyền Admin & CSRF tập trung (Dòng 25 – 36)
```php
$adminModules    = ['products', 'categories', 'brands', 'suppliers', 'receipts', 'stock'];
$adminApiActions = ['sku_check', 'quick_edit'];
$isApi           = ($module === 'api');

if (in_array($module, $adminModules, true) || ($isApi && in_array($action, $adminApiActions, true))) {
    requireAdmin($isApi);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    csrfCheck($isApi);
}
```
- **→ Giải thích:** Thay vì phải viết lệnh kiểm tra đăng nhập và kiểm tra CSRF ở 20 file khác nhau (rất dễ sót), ta chặn ngay tại `index.php`.
- **→ LƯU Ý:** Tham số `$isApi` giúp hàm `requireAdmin()` và `csrfCheck()` biết khi nào cần chuyển hướng về trang login (trang thường) và khi nào cần trả JSON mã lỗi `401`/`403` (khi gọi bằng AJAX).

### Khối 4: Nạp file Module và bắt lỗi toàn cục (Dòng 38 – 61)
```php
$file = __DIR__ . "/modules/{$module}/{$action}.php";
try {
    if (is_file($file)) {
        require $file;
    } else {
        http_response_code(404);
        // ... in trang 404 ...
    }
} catch (Throwable $e) {
    error_log('[ProGear Error] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    // ... thông báo lỗi chung thân thiện ...
}
```
- **→ Giải thích:** Nếu file `modules/{$module}/{$action}.php` tồn tại thì `require` vào để chạy. Toàn bộ quá trình chạy được bọc trong `try ... catch (Throwable $e)` để nếu có lỗi bất ngờ, lỗi chi tiết được ghi vào file log của server (`error_log`), còn người dùng chỉ thấy thông báo lịch sự.

---

## 4. `config.php` — CẤU HÌNH TRUNG TÂM (Dòng 1 – 30)

- **Dòng 8:** `if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }` — Chặn mở trực tiếp `http://localhost/camera-store/config.php`.
- **Dòng 11–15:** Định nghĩa `DB_HOST`, `DB_PORT`, `DB_NAME` (`camera_store_db`), `DB_USER` (`root`), `DB_PASS` (`''`). Có dùng `getenv(...)` để nếu chạy trên môi trường test khác cổng thì truyền biến môi trường vào là chạy ngay.
- **Dòng 18–22:** Tự động tính `_BASE_PATH` và `_HOST_URL` từ `$_SERVER['SCRIPT_NAME']`. Dù bạn đặt thư mục tên là `camera-store`, `camera-rental` hay đổi cổng Apache sang `8080`, đường dẫn CSS/JS/Link vẫn tự động đúng 100%.
- **Dòng 25–30:** Đặt múi giờ `Asia/Ho_Chi_Minh` và các hằng số nghiệp vụ: `PER_PAGE_SHOP = 9`, `PER_PAGE_ADMIN = 10`, `MAX_COMPARE = 3`, `MAX_RECENT = 8`, `UPLOAD_MAX_BYTES = 2097152` (2 MB).

---

## 5. `includes/connect.php` — KẾT NỐI PDO & 5 HÀM TRUY VẤN (Dòng 1 – 67)

### Khối 1: Khởi tạo đối tượng `$pdo` (Dòng 11 – 21)
```php
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
```
- **→ Giải thích:**
  - `ERRMODE_EXCEPTION`: Khi câu SQL có lỗi, PDO lập tức ném ngoại lệ để khối `try/catch` bắt được và rollback Transaction.
  - `FETCH_ASSOC`: Mỗi dòng dữ liệu trả về là mảng kết hợp `['ten_cot' => 'gia_tri']`.
  - `EMULATE_PREPARES => false`: Bắt buộc MySQL thực hiện Prepared Statement thật ở tầng cơ sở dữ liệu.

### Khối 2: 5 Hàm truy vấn ngắn gọn (Dòng 24 – 67)
| Hàm | Dòng | Công dụng | Giá trị trả về |
|---|---|---|---|
| `getOne($sql, $params)` | 24–31 | Lấy đúng 1 dòng (VD: tìm 1 sản phẩm theo `id`) | `?array` (mảng hoặc `null`) |
| `getAll($sql, $params)` | 34–40 | Lấy danh sách nhiều dòng | `array` (luôn là mảng) |
| `getValue($sql, $params)` | 43–49 | Lấy 1 ô duy nhất (VD: `SELECT COUNT(*) ...`) | Giá trị cột đầu tiên |
| `insert($sql, $params)` | 52–58 | Chạy lệnh `INSERT INTO ...` | `int` (`lastInsertId()`) |
| `execute($sql, $params)` | 61–67 | Chạy lệnh `UPDATE` hoặc `DELETE` | `int` (số dòng bị ảnh hưởng) |

---

## 6. `includes/functions.php` — BỘ HÀM DÙNG CHUNG (Dòng 1 – 247)

1. **Nhóm Điều hướng & Hiển thị (Dòng 10–26):**
   - `url($module, $action, $params)`: Ghép địa chỉ chuẩn `index.php?module=...&action=...` và tự loại bỏ các tham số rỗng.
   - `redirect($url)` & `redirectTo($module, $action, $params)`: Gửi header `Location` rồi `exit` ngay lập tức.
   - `e($text)`: Bọc `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. **Quy tắc sống còn:** mọi biến PHP khi in ra HTML đều phải viết `<?= e($bien) ?>`.
   - `imageUrl($path)`: Tự phân biệt ảnh mẫu có sẵn (`images/products/*.svg`) và ảnh do Admin tải lên (`uploads/products/*`). Nếu sản phẩm chưa có ảnh thì trả về `default-gear.svg`.
2. **Nhóm Bảo mật CSRF & Đăng nhập (Dòng 42–65):**
   - `csrfToken()` / `csrfField()` / `csrfCheck($asJson)`: Sinh mã ngẫu nhiên `bin2hex(random_bytes(32))` và đối chiếu bằng hàm chống dò thời gian `hash_equals()`.
   - `isLogin()` / `currentUser()` / `requireAdmin($asJson)`: Kiểm tra `$_SESSION['user']['role'] === 'ADMIN'`.
3. **Nhóm Nhãn tồn kho `stockInfo()` (Dòng 76–85):**
   - Kiểm tra theo **đúng thứ tự ưu tiên**:
     1. `status === 'INACTIVE'` $\to$ `Ngừng kinh doanh` (`stock-discontinued`).
     2. `quantity <= 0` $\to$ `Hết hàng` (`stock-out`).
     3. `min_stock > 0 && quantity <= min_stock` $\to$ `Sắp hết` (`stock-low`).
     4. Còn lại $\to$ `Còn hàng` (`stock-in`).
4. **Nhóm Tìm kiếm & Lọc Sản phẩm `findProducts()` (Dòng 106–181):**
   - Hàm `buildProductWhere($filters, $isShop)` (dòng 106–136) và `applyPriceAndStockWhere()` (dòng 138–156) ghép điều kiện lọc vào mảng `$conditions` và đẩy giá trị vào mảng `$params`.
   - **→ LƯU Ý khi bảo vệ:** Vì sao `ORDER BY` không dùng dấu `?` được? Vì Prepared Statement chỉ thay thế **giá trị dữ liệu**, không thay thế tên cột hay chiều sắp xếp (`ASC`/`DESC`). Do đó ta dùng mảng danh sách trắng `$sortOptions` (dòng 160): chỉ khi khóa sắp xếp nằm trong 4 lựa chọn cho phép mới lấy chuỗi SQL tương ứng.
5. **Nhóm Upload Ảnh An toàn `saveProductImage()` (Dòng 227–240):**
   - Kiểm tra kích thước `<= 2 MB`.
   - Dùng `finfo_file()` đọc **magic bytes** thật sự bên trong file và `getimagesize()` kiểm tra cấu trúc khung hình. Chỉ chấp nhận `image/jpeg`, `image/png`, `image/webp`. Từ chối hoàn toàn file `.svg` hoặc file `.php` đổi đuôi thành `.jpg`.
   - Đổi tên file thành 32 ký tự hex ngẫu nhiên (`bin2hex(random_bytes(16))`) trước khi lưu vào `uploads/products/`.

---

## 7. `includes/stock.php` — NGHIỆP VỤ TỒN KHO & PHIẾU NHẬP (Dòng 1 – 116)

> **Quy tắc bất biến:** Không một file nào khác trong dự án được phép chạy `UPDATE products SET quantity = ...`. Mọi thay đổi số lượng tồn kho bắt buộc đi qua `changeStock()` hoặc `createReceipt()` trong file này.

### 7.1. Hàm `changeStock()` (Dòng 11 – 47)
```php
$ownTx = !$pdo->inTransaction();
if ($ownTx) { $pdo->beginTransaction(); }
try {
    // BƯỚC 1: Khóa dòng sản phẩm bằng FOR UPDATE
    $row = getOne('SELECT id, quantity FROM products WHERE id = ? FOR UPDATE', [$productId]);
    // BƯỚC 2: Tính tồn kho sau biến động và chặn tuyệt đối tồn kho âm
    $before = (int) $row['quantity'];
    $after  = $before + $delta;
    if ($after < 0) {
        throw new Exception("Tồn kho không đủ...");
    }
    // BƯỚC 3: Cập nhật số tồn mới và ghi nhật ký vào bảng stock_logs
    execute('UPDATE products SET quantity = ? WHERE id = ?', [$after, $productId]);
    insert('INSERT INTO stock_logs (...) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [...]);
    if ($ownTx) { $pdo->commit(); }
    return $after;
} catch (Throwable $e) {
    if ($ownTx && $pdo->inTransaction()) { $pdo->rollBack(); }
    throw $e;
}
```
- **→ Giải thích:** Biến `$ownTx` kiểm tra xem bên ngoài đã mở Transaction chưa. Nếu gọi lẻ từ chức năng Xuất kho (`adjust.php`), `$ownTx = true` nên hàm tự mở và tự `commit()`. Nếu gọi bên trong `createReceipt()` hoặc `products/save.php` (vốn đã mở Transaction lớn bên ngoài), `$ownTx = false` nên hàm dùng chung Transaction bên ngoài!

### 7.2. Hàm `createReceipt()` (Dòng 79 – 109)
- **Dòng 83:** `usort($lines, fn($a, $b) => ((int) $a['product_id']) <=> ((int) $b['product_id']));`
  - **→ LƯU Ý:** Sắp xếp các dòng hàng theo `product_id` tăng dần trước khi khóa dòng để nếu có 2 phiếu nhập chạy đồng thời cũng luôn khóa theo cùng một thứ tự $\to$ tránh hiện tượng **Deadlock** trong MySQL.
- **Dòng 95:** `$subtotal = $qty * $price; $totalAmount += $subtotal;`
  - Server tự nhân số lượng với đơn giá nhập để ra thành tiền và tổng tiền phiếu nhập, tuyệt đối không lấy tổng tiền từ trình duyệt gửi lên.

---

## 8. NHÓM MODULE XÁC THỰC (`modules/auth/`)

- **`modules/auth/login.php` (Dòng 1–63):**
  - Dòng 23–25: Khi tìm `username` không thấy trong bảng `users`, code vẫn chạy `password_verify($password, $dummyHash)` với một chuỗi băm giả. Việc này giúp thời gian phản hồi (~80ms) luôn giống hệt như khi tìm thấy user, chống kẻ xấu đo thời gian để dò tên đăng nhập (**Timing Attack**).
  - Dòng 32: `session_regenerate_id(true)` — Cấp mã phiên mới tinh ngay sau khi đăng nhập thành công để chống tấn công **Session Fixation**.
- **`modules/auth/logout.php` (Dòng 1–41):**
  - Dòng 11–14: Chỉ cho phép đăng xuất khi `REQUEST_METHOD === 'POST'`. Nếu ai đó gắn link `<img src="...?module=auth&action=logout">` để lừa Admin tự đăng xuất (GET), hệ thống sẽ từ chối.

---

## 9. NHÓM MODULE DANH MỤC, THƯƠNG HIỆU, NHÀ CUNG CẤP

Ba bộ module `categories`, `brands`, `suppliers` có cấu trúc đồng nhất gồm 3 file mỗi bộ:
1. **`list.php`** (`categories/list.php` 106 dòng, `brands/list.php` 79 dòng, `suppliers/list.php` 115 dòng):
   - Chia màn hình thành 2 cột: Cột trái là form Thêm/Sửa dùng chung (khi URL có `?edit=ID` thì tự điền dữ liệu cũ vào form), cột phải là bảng danh sách có cột đếm số sản phẩm liên quan bằng subquery `(SELECT COUNT(*) FROM products ...)`.
2. **`save.php`** (`categories/save.php` 54 dòng, `brands/save.php` 54 dòng, `suppliers/save.php` 45 dòng):
   - Kiểm tra rỗng, độ dài chuỗi (`textLength`), kiểm tra trùng tên (`WHERE name = ? AND id <> ?`).
   - Riêng `categories/save.php` (dòng 26–41): Chặn 3 trường hợp sai cấu trúc cây: (a) nhận chính mình làm cha, (b) chọn cha là danh mục cấp 2 (vì chỉ cho phép tối đa 2 cấp), (c) danh mục đang có con nhưng lại muốn biến thành danh mục con.
   - Riêng `suppliers/save.php` (dòng 21–24): Kiểm tra số điện thoại Việt Nam bằng `isPhone()` (`/^0\d{9,10}$/`) và định dạng email bằng `isEmail()`.
3. **`delete.php`** (`categories/delete.php` 43 dòng, `brands/delete.php` 36 dòng, `suppliers/delete.php` 38 dòng):
   - Đếm số bản ghi con liên quan (danh mục con, sản phẩm, phiếu nhập). Nếu `> 0` thì chặn xóa và báo rõ số lượng đang vướng; nếu `=== 0` mới chạy `DELETE`.

---

## 10. NHÓM MODULE QUẢN TRỊ SẢN PHẨM (`modules/products/`)

- **`modules/products/list.php` (Dòng 1–149):**
  - Hiển thị thanh lọc 6 tiêu chí, bảng danh sách sản phẩm kèm các ô input `.quick-price`, `.quick-min-stock`, `.quick-status` để sửa nhanh bằng AJAX.
  - Dòng 85: Tự động gắn class `row-out` (đỏ nhạt) hoặc `row-low` (vàng nhạt) cho dòng sản phẩm hết hàng hoặc sắp hết.
- **`modules/products/form.php` (Dòng 1–125):**
  - Dòng 92–96: Nếu là **Thêm mới** (`!$isEdit`) thì hiện ô `initial_quantity` (Tồn đầu kỳ). Nếu là **Sửa** (`$isEdit`) thì **ẩn hoàn toàn ô nhập số lượng**, chỉ in số tồn hiện tại dạng chỉ đọc để đảm bảo mọi biến động tồn đều phải qua kho.
- **`modules/products/save.php` (Dòng 1–96):**
  - Dòng 56–95: Mở Transaction lưu `products`, xóa và chèn lại `product_specs`, và nếu thêm mới có `$initialQty > 0` thì gọi `changeStock(..., 'ADJUSTMENT', 'Tồn đầu kỳ')`.
  - Dòng 86 & 91: Nếu lưu DB thành công mới xóa file ảnh cũ; ngược lại nếu DB rollback thì xóa ngay file ảnh mới vừa tải lên để không để lại file rác.
- **`modules/products/delete.php` (Dòng 1–46):**
  - Dòng 21–32: Kiểm tra xem sản phẩm đã từng xuất hiện trong `stock_logs` hoặc `import_receipt_details` chưa. Nếu đã có lịch sử thì chuyển `status = 'INACTIVE'` (**xóa mềm**); nếu chưa có lịch sử nào thì `DELETE` (**xóa cứng**) và xóa file ảnh.
- **`modules/products/adjust.php` (Dòng 1–41):**
  - Nhận dữ liệu từ Modal Xuất kho / Điều chỉnh kiểm kê, đổi dấu âm cho `EXPORT` và `ADJUSTMENT_SUB`, rồi gọi `changeStock()`.
- **`modules/products/export.php` (Dòng 1–34):**
  - Gọi `findProducts($filters, false, 1, 0)` (tham số `$perPage = 0` để lấy toàn bộ kết quả khớp bộ lọc), in ký tự BOM `\xEF\xBB\xBF` để Excel đọc đúng tiếng Việt, và dùng `sanitizeCsvCell()` thêm dấu `'` trước các ô bắt đầu bằng `=`, `+`, `-`, `@` (**chống CSV Formula Injection**).

---

## 11. NHÓM MODULE PHIẾU NHẬP & LỊCH SỬ KHO (`receipts/`, `stock/`)

- **`modules/receipts/list.php` (Dòng 1–91):** Lọc phiếu nhập theo nhà cung cấp và khoảng ngày (`import_date`), hiển thị mã phiếu định dạng `PN-000001`.
- **`modules/receipts/add.php` (Dòng 1–112):** Form lập phiếu nhập nhiều dòng. Khi gửi POST sẽ gom 3 mảng `product_id[]`, `quantity[]`, `import_price[]` truyền vào `createReceipt()`. Nếu có lỗi (như chọn trùng 1 sản phẩm trên 2 dòng), form giữ nguyên các dòng vừa nhập để người dùng sửa lại.
- **`modules/receipts/detail.php` (Dòng 1–71) & `print.php` (Dòng 1–62):** Xem chi tiết các dòng hàng trong phiếu nhập và mở trang in sạch (`window.print()`) có khung ký tên của Người lập, Người giao và Thủ kho.
- **`modules/stock/logs.php` (Dòng 1–109):** Tra cứu lịch sử biến động tồn kho theo sản phẩm, loại giao dịch (`IMPORT`, `EXPORT`, `ADJUSTMENT`) và khoảng ngày. Hiển thị rõ số lượng thay đổi (`+2`, `-1`), tồn trước $\to$ tồn sau, lý do và liên kết tới phiếu nhập.

---

## 12. NHÓM MODULE CỬA HÀNG KHÁCH (`home`, `catalog`, `compare`)

- **`modules/home/index.php` (Dòng 1–93):** Hiển thị Hero banner, các danh mục gốc kèm số lượng thiết bị đang bán, 6 sản phẩm mới nhất và danh sách "Đã xem gần đây" đọc từ `$_SESSION['recent']`.
- **`modules/catalog/list.php` (Dòng 1–93):** Trang danh mục có bộ lọc đa tiêu chí (từ khóa, danh mục cha tự bao gồm danh mục con, chọn nhiều thương hiệu bằng checkbox `brand_ids[]`, khoảng giá tự đảo nếu `min > max`, tình trạng tồn kho, sắp xếp).
- **`modules/catalog/detail.php` (Dòng 1–133):**
  - Dòng 11–26: Chỉ lấy sản phẩm có `status = 'ACTIVE'`; nếu không có hoặc `INACTIVE` thì trả mã HTTP `404`.
  - Dòng 34–61: Tìm giá trị thông số `"Ngàm"` (ví dụ: `Sony E`, `Canon RF`) của sản phẩm đang xem, sau đó truy vấn tối đa 4 sản phẩm đang bán ở **danh mục khác** nhưng có **cùng giá trị Ngàm** (ví dụ đang xem thân máy Sony E thì gợi ý các ống kính ngàm Sony E), ưu tiên sản phẩm còn hàng lên trước (`ORDER BY (p.quantity > 0) DESC`).
- **`modules/compare/index.php` (Dòng 1–88):** Đọc tối đa 3 sản phẩm từ `getCompareIds()`, gom tất cả tên thông số kỹ thuật khác nhau vào mảng `$allSpecs` để vẽ bảng đối chiếu từng dòng; sản phẩm nào không có thông số đó sẽ hiện dấu `—`.

---

## 13. NHÓM MODULE API AJAX (`modules/api/`)

1. **`modules/api/products.php` (Dòng 1–22):** Dùng `ob_start()` và `ob_get_clean()` để chụp kết quả HTML của `templates/product_grid.php` rồi trả về JSON `{ok: true, html, total, page, pages}` cho `js/catalog.js`.
2. **`modules/api/compare.php` (Dòng 1–48):** Xử lý `toggle`, `remove`, `clear` danh sách so sánh. Nếu đã đủ 3 sản phẩm mà bấm thêm sản phẩm thứ 4 thì trả mã HTTP **422** kèm thông báo. Lệnh `remove` luôn xóa khỏi `$_SESSION['compare']` trước để kể cả khi sản phẩm vừa bị chuyển sang `INACTIVE` vẫn gỡ ra được.
3. **`modules/api/sku_check.php` (Dòng 1–20):** Kiểm tra mã SKU có bị trùng với sản phẩm khác hay không (`WHERE code = ? AND id <> ?`).
4. **`modules/api/quick_edit.php` (Dòng 1–36):** Cập nhật nhanh `price`, `min_stock`, `status`. Nếu dữ liệu gửi lên có chứa khóa `quantity`, lập tức chặn lại và trả mã HTTP **422**.

---

## 14. NHÓM GIAO DIỆN DÙNG CHUNG (`templates/`)

- **`templates/header.php` (Dòng 1–100):** Chứa thẻ `<meta name="csrf-token">`, thanh Navbar tự động chuyển đổi giữa giao diện Khách hàng và giao diện Quản trị viên (hiển thị badge đỏ số lượng sản phẩm sắp hết/hết hàng từ `countLowOrOut()`), cùng khu vực hiển thị Flash message.
- **`templates/footer.php` (Dòng 1–25):** Chân trang và nạp `js/app.js`, `js/catalog.js` (khi ở trang danh mục), `js/admin.js` (khi ở các trang quản trị).
- **`templates/product_card.php` (Dòng 1–45) & `templates/product_grid.php` (Dòng 1–37):** Tách riêng thẻ sản phẩm và lưới sản phẩm để tái sử dụng ở cả Trang chủ, Trang chi tiết, Trang danh mục (SSR) và API lọc sản phẩm (AJAX).

---

## 15. NHÓM JAVASCRIPT PHÍA TRÌNH DUYỆT (`js/`)

1. **`js/app.js` (Dòng 1–133):**
   - `callApi(url, options)` (dòng 17–38): Hàm bọc `fetch()` tự động đính kèm header `X-CSRF-Token` đọc từ thẻ `<meta name="csrf-token">`. Nếu mất mạng hoặc JSON lỗi thì trả về `{ok: false, message: '...'}` để giao diện không bị treo.
   - `showMessage(text, type)` (dòng 41–58): Tạo thông báo nổi tự ẩn sau 3.2 giây, sử dụng `alertDiv.textContent = text` để chống XSS.
   - Lắng nghe sự kiện click trên các nút `.btn-compare`, `.btn-compare-remove`, `.btn-compare-clear` bằng kỹ thuật **Event Delegation** (nên dù lưới sản phẩm được vẽ lại bằng AJAX thì nút So sánh vẫn hoạt động ngay).
2. **`js/catalog.js` (Dòng 1–109):**
   - Lắng nghe sự kiện gõ từ khóa (debounce 300ms) và thay đổi bộ lọc để gọi `api/products`, thay thế `gridBox.innerHTML = data.html`, đẩy URL mới vào `window.history.pushState()` và lắng nghe `popstate` để nút **Back / Forward** của trình duyệt hoạt động mượt mà.
3. **`js/admin.js` (Dòng 1–145):**
   - Kiểm tra trùng mã SKU khi gõ (`#sku-input`).
   - Gửi yêu cầu sửa nhanh (`.btn-quick-save`) lên `api/quick_edit`; nếu server báo lỗi (ví dụ nhập giá âm) thì tự động khôi phục các ô input về giá trị cũ lưu trong `data-original`.
   - Điền ID và tên vào Modal Xóa / Modal Xuất kho từ thuộc tính `data-*` của nút bấm, và xử lý thêm/bớt dòng động trên form thông số sản phẩm cũng như form phiếu nhập kho.
