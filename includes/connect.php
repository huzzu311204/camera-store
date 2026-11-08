<?php
/**
 * ============================================================
 * includes/connect.php - KẾT NỐI MYSQL BẰNG PDO VÀ 5 HÀM TRUY VẤN
 * ============================================================
 * Nhận    : Hằng số DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS từ config.php
 * Làm     : Khởi tạo biến $pdo và cung cấp 5 hàm: getOne, getAll, getValue, insert, execute
 * Trả     : Mảng dữ liệu hoặc số nguyên cho các module gọi dùng
 * Bảo mật : Dùng Prepared Statements thật (EMULATE_PREPARES = false) chống SQL Injection
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Mở kết nối PDO tới MySQL với bảng mã utf8mb4
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $exception) {
    error_log('[DB Connect Error] ' . $exception->getMessage());
    die('Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra dịch vụ MySQL.');
}

/**
 * Lấy ĐÚNG 1 dòng dữ liệu. Không tìm thấy thì trả về null.
 * VD: $product = getOne('SELECT * FROM products WHERE id = ?', [$productId]);
 */
function getOne(string $sql, array $params = []): ?array
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();
    return $row === false ? null : $row;
}

/**
 * Lấy NHIỀU dòng dữ liệu (luôn trả về mảng các dòng, không có thì trả về mảng rỗng []).
 * VD: $brands = getAll('SELECT * FROM brands ORDER BY name ASC');
 */
function getAll(string $sql, array $params = []): array
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

/**
 * Lấy 1 GIÁ TRỊ ĐƠN (cột đầu tiên của dòng đầu tiên, thường dùng cho COUNT, SUM).
 * VD: $total = (int) getValue('SELECT COUNT(*) FROM products WHERE brand_id = ?', [$brandId]);
 */
function getValue(string $sql, array $params = [])
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->fetchColumn();
}

/**
 * Thêm 1 dòng mới vào bảng (INSERT) và trả về ID vừa sinh ra (AUTO_INCREMENT).
 * VD: $newId = insert('INSERT INTO brands (name) VALUES (?)', [$brandName]);
 */
function insert(string $sql, array $params = []): int
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return (int) $pdo->lastInsertId();
}

/**
 * Chạy câu lệnh UPDATE hoặc DELETE, trả về số dòng thực sự bị thay đổi.
 * VD: $affected = execute('DELETE FROM brands WHERE id = ?', [$brandId]);
 */
function execute(string $sql, array $params = []): int
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->rowCount();
}
