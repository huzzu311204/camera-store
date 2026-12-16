# NÚT "ĐĂNG NHẬP HỆ THỐNG" (TRANG ĐĂNG NHẬP QUẢN TRỊ)

- **Trang xuất hiện:** Trang Đăng nhập Admin (`modules/auth/login.php`).
- **File chứa nút (FE):** `modules/auth/login.php` (dòng 52–57).
- **File xử lý (BE):** `index.php` → chính file `modules/auth/login.php` (dòng 14–37).
- **Phương thức:** `POST` kèm CSRF Token (PRG).

---

## 1. Luồng hoạt động

```text
Admin nhập username + password và bấm "Đăng nhập hệ thống"
  │
  ▼ Trình duyệt gửi POST tới index.php?module=auth&action=login (kèm csrf_token)
  │
  ▼ index.php -> gọi csrfCheck() kiểm tra mã bảo mật
  │
  ▼ modules/auth/login.php (dòng 14–37)
    1. Kiểm tra không được để trống username hoặc password
    2. SELECT user theo username từ bảng users (Prepared Statement)
    3. So khớp mật khẩu bằng password_verify() (luôn chạy cả với $dummyHash để chống Timing Attack)
    4. Kiểm tra đúng role === 'ADMIN' và status === 'ACTIVE'
    5. Nếu sai -> setFlash('error') -> redirectTo('auth', 'login')
    6. Nếu đúng -> session_regenerate_id(true) (chống Session Fixation)
       -> lưu $_SESSION['user'] -> redirectTo('products', 'list')
```

---

## 2. Giải thích từng dòng code

### A. Form & Nút bấm tại `modules/auth/login.php` (dòng 52–57)

```php
<form method="post" action="<?= e(url('auth', 'login')) ?>" autocomplete="off">
    <?= csrfField() ?>
    <div class="mb-3"><label for="username" class="form-label">Tên đăng nhập</label><input type="text" id="username" name="username" class="form-control" maxlength="50" required autofocus placeholder="Nhập username (VD: admin)"></div>
    <div class="mb-4"><label for="password" class="form-label">Mật khẩu</label><input type="password" id="password" name="password" class="form-control" required placeholder="Nhập mật khẩu"></div>
    <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập hệ thống</button>
</form>
```

### B. Xử lý đăng nhập tại `modules/auth/login.php` (dòng 14–37)

```php
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = post('username');
    $password = (string) ($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        setFlash('error', 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.');
        redirectTo('auth', 'login');
    }

    $user       = getOne('SELECT id, username, password, full_name, email, role, status FROM users WHERE username = ?', [$username]);
    $dummyHash  = '$2y$10$RgDTmqJERaqj4yyEoLaAXeQIVu.kx44BDlprAP6AxyV29ORyFPvEO';
    $passwordOk = password_verify($password, $user ? (string) $user['password'] : $dummyHash);

    if (!$user || !$passwordOk || $user['role'] !== 'ADMIN' || $user['status'] !== 'ACTIVE') {
        setFlash('error', 'Sai tên đăng nhập hoặc mật khẩu.');
        redirectTo('auth', 'login');
    }

    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $user['id'], 'username' => $user['username'], 'full_name' => $user['full_name'], 'email' => $user['email'], 'role' => $user['role']];
    setFlash('success', 'Xin chào ' . $user['full_name'] . '! Đăng nhập quản trị thành công.');
    redirectTo('products', 'list');
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$password = (string) ($_POST['password'] ?? '');` | Không dùng `post()` (vì `post()` gọi `trim()`, sẽ vô tình xóa dấu cách nếu mật khẩu có khoảng trắng). |
| `getOne('SELECT ... FROM users WHERE username = ?', [$username])` | Tìm tài khoản bằng Prepared Statement (chống `' OR 1=1 --`). |
| `password_verify($password, $user ? ... : $dummyHash)` | So khớp mật khẩu với chuỗi băm Bcrypt trong DB; dùng `$dummyHash` khi không có user để kẻ tấn công không đo được thời gian phản hồi. |
| `session_regenerate_id(true);` | Cấp ID phiên mới hoàn toàn và xóa file phiên cũ (chống Session Fixation). |
| `$_SESSION['user'] = [...]` | Chỉ lưu thông tin cần thiết (tuyệt đối không lưu cột `password` vào Session). |

---

## 3. Tác động Database & Kết quả
- **Database:** `SELECT` bảng `users`.
- **Màn hình:** Nếu đúng (`admin` / `Admin@123`) → chuyển vào trang Quản lý Sản phẩm (`products/list`) kèm lời chào; nếu sai → quay lại form đăng nhập báo lỗi đỏ chung `"Sai tên đăng nhập hoặc mật khẩu."`.
