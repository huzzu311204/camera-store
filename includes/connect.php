<?php
/**
 * includes/connect.php - KẾT NỐI MYSQL BẰNG PDO VÀ 5 HÀM TRUY VẤN
 * Nhận : Hằng số DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS từ config.php
 * Làm  : Khởi tạo biến $pdo và cung cấp 5 hàm: getOne, getAll, getValue, insert, execute
 * Trả  : Mảng dữ liệu hoặc số nguyên cho các module gọi dùng
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

// BƯỚC 1: Mở kết nối PDO tới MySQL với bảng mã utf8mb4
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

// Lấy ĐÚNG 1 dòng dữ liệu; không tìm thấy thì trả về null
function getOne(string $sql, array $params = []): ?array
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

// Lấy NHIỀU dòng dữ liệu (luôn trả về mảng)
function getAll(string $sql, array $params = []): array
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Lấy 1 giá trị đơn (thường dùng cho COUNT, SUM)
function getValue(string $sql, array $params = [])
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

// Thêm 1 dòng mới vào bảng (INSERT) và trả về ID vừa tạo
function insert(string $sql, array $params = []): int
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

// Chạy lệnh UPDATE hoặc DELETE, trả về số dòng bị ảnh hưởng
function execute(string $sql, array $params = []): int
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}
