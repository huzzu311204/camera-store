# NÚT ĐĂNG XUẤT ADMIN

- **Trang xuất hiện:** Thanh Navbar của mọi trang trong khu vực Quản trị (Admin).
- **File chứa nút (FE):** `templates/header.php` (dòng 56–59).
- **File xử lý (BE):** `index.php` → `modules/auth/logout.php`.
- **Phương thức:** `POST` kèm CSRF Token (từ chối `GET` để chống bẫy đăng xuất).

---

## 1. Luồng hoạt động

```text
Admin bấm nút "Đăng xuất" trên Navbar
  │
  ▼ Trình duyệt gửi POST tới index.php?module=auth&action=logout (kèm csrf_token)
  │
  ▼ index.php (dòng 30–32)
    Thấy REQUEST_METHOD === 'POST' -> tự động gọi csrfCheck()
  │
  ▼ modules/auth/logout.php
    1. Chặn nếu không phải POST
    2. Xóa sạch $_SESSION = []
    3. Hủy cookie PHPSESSID trên trình duyệt (setcookie lùi thời gian về quá khứ)
    4. Gọi session_destroy()
    5. Mở session_start() mới sạch để lưu Flash "Đã đăng xuất"
    6. redirectTo('home') -> Chuyển về Trang chủ
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `templates/header.php` (dòng 56–59)

```php
<form method="post" action="<?= e(url('auth', 'logout')) ?>" class="d-inline">
    <?= csrfField() ?>
    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Đăng xuất</button>
</form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `<form method="post" action="<?= e(url('auth', 'logout')) ?>" ...>` | Dùng form `POST` thay vì thẻ `<a>` (GET) để ngăn kẻ xấu chèn link đăng xuất ẩn. |
| `<?= csrfField() ?>` | In thẻ ẩn `<input type="hidden" name="csrf_token" value="...">` để `index.php` xác thực. |
| `<button type="submit" ...>Đăng xuất</button>` | Khi bấm sẽ gửi request POST lên `modules/auth/logout.php`. |

### B. Code xử lý tại `modules/auth/logout.php` (dòng 17–41)

```php
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    setFlash('warning', 'Thao tác đăng xuất phải thực hiện qua nút Đăng xuất.');
    redirectTo('home');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

session_start();
setFlash('success', 'Đã đăng xuất khỏi phiên quản trị.');
redirectTo('home');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')` | Nếu ai gõ thẳng URL `index.php?module=auth&action=logout` (GET) thì cảnh báo và đuổi về trang chủ. |
| `$_SESSION = [];` | Xóa sạch mọi biến phiên (gồm `$_SESSION['user']`, `csrf_token`, v.v.) trong bộ nhớ PHP. |
| `if (ini_get('session.use_cookies'))` | Kiểm tra PHP có đang dùng cookie để giữ mã phiên không. |
| `setcookie(session_name(), '', time() - 42000, ...)` | Ghi đè cookie `PHPSESSID` với thời gian hết hạn trong quá khứ để trình duyệt xóa ngay cookie cũ. |
| `session_destroy();` | Xóa file session lưu trên ổ cứng máy chủ Apache/PHP. |
| `session_start();` | Khởi tạo một phiên trống mới chỉ để giữ thông báo Flash. |
| `setFlash('success', ...); redirectTo('home');` | Lưu thông báo xanh và chuyển hướng trình duyệt về Trang chủ (`index.php?module=home&action=index`). |

---

## 3. Kết quả trên màn hình
Admin bị đăng xuất hoàn toàn, trình duyệt quay về Trang chủ và hiện thông báo màu xanh `"Đã đăng xuất khỏi phiên quản trị."`. Nếu vào lại link Admin sẽ bị `requireAdmin()` đá về trang đăng nhập.
