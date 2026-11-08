<?php
/**
 * modules/auth/login.php - ĐĂNG NHẬP TÀI KHOẢN QUẢN TRỊ (ADMIN)
 * Nhận : GET (form) hoặc POST username, password, csrf_token
 * Làm  : Kiểm tra user bằng Prepared Statement + password_verify, đổi session ID
 * Trả  : Giao diện đăng nhập hoặc chuyển hướng sang products/list (PRG)
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Nếu đã đăng nhập Admin rồi thì chuyển thẳng vào trang quản lý sản phẩm
if (isLogin()) { redirectTo('products', 'list'); }

// BƯỚC 2: Xử lý khi người dùng gửi form Đăng nhập (POST)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = post('username');
    $password = (string) ($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        setFlash('error', 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.');
        redirectTo('auth', 'login');
    }

    // BƯỚC 3: Tìm user và kiểm tra mật khẩu (luôn gọi password_verify kể cả khi không có user)
    $user        = getOne('SELECT id, username, password, full_name, email, role, status FROM users WHERE username = ?', [$username]);
    $dummyHash   = '$2y$10$RgDTmqJERaqj4yyEoLaAXeQIVu.kx44BDlprAP6AxyV29ORyFPvEO';
    $passwordOk  = password_verify($password, $user ? (string) $user['password'] : $dummyHash);

    if (!$user || !$passwordOk || $user['role'] !== 'ADMIN' || $user['status'] !== 'ACTIVE') {
        setFlash('error', 'Sai tên đăng nhập hoặc mật khẩu.');
        redirectTo('auth', 'login');
    }

    // BƯỚC 4: Đổi mã phiên (chống Session Fixation) và lưu thông tin Admin
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $user['id'], 'username' => $user['username'], 'full_name' => $user['full_name'], 'email' => $user['email'], 'role' => $user['role']];
    setFlash('success', 'Xin chào ' . $user['full_name'] . '! Đăng nhập quản trị thành công.');
    redirectTo('products', 'list');
}

$pageTitle = 'Đăng nhập Quản trị - ProGear Studio';
require ROOT_DIR . '/templates/header.php';
?>

<div class="row justify-content-center py-5">
    <div class="col-12 col-sm-10 col-md-6 col-lg-4">
        <div class="card bg-surface border-secondary-subtle shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock-fill text-amber display-5"></i>
                    <h4 class="fw-bold mt-2 mb-1">Đăng nhập Quản trị</h4>
                    <p class="small text-secondary mb-0">Dành riêng cho quản trị viên ProGear Studio</p>
                </div>
                <form method="post" action="<?= e(url('auth', 'login')) ?>" autocomplete="off">
                    <?= csrfField() ?>
                    <div class="mb-3"><label for="username" class="form-label">Tên đăng nhập</label><input type="text" id="username" name="username" class="form-control" maxlength="50" required autofocus placeholder="Nhập username (VD: admin)"></div>
                    <div class="mb-4"><label for="password" class="form-label">Mật khẩu</label><input type="password" id="password" name="password" class="form-control" required placeholder="Nhập mật khẩu"></div>
                    <button type="submit" class="btn btn-amber w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập hệ thống</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require ROOT_DIR . '/templates/footer.php'; ?>
