<?php
/**
 * ============================================================
 * modules/products/save.php - LƯU THÊM MỚI HOẶC CẬP NHẬT SẢN PHẨM
 * ============================================================
 * Nhận    : POST thông tin sản phẩm, mảng spec_name[], spec_value[] và $_FILES['image']
 * Làm     : Kiểm tra hợp lệ, lưu ảnh mới (nếu có), mở Transaction cập nhật
 *           bảng products + product_specs + ghi Tồn đầu kỳ (nếu thêm mới có tồn > 0)
 * Trả     : Chuyển hướng về products/list (PRG)
 * Bảo mật : Transaction toàn vẹn, dọn ảnh rác nếu lỗi DB, chỉ xóa ảnh cũ sau khi commit
 */

if (!defined('_STORE_ACCESS')) {
    die('Truy cập không hợp lệ');
}

// BƯỚC 1: Đọc dữ liệu cơ bản từ form POST
$productId   = postInt('id');
$code        = strtoupper(post('code'));
$name        = post('name');
$categoryId  = postInt('category_id');
$brandId     = postInt('brand_id');
$supplierId  = postInt('supplier_id');
$price       = postInt('price', -1);
$minStock    = postInt('min_stock', -1);
$initialQty  = postInt('initial_quantity', 0);
$status      = in_array(post('status'), ['ACTIVE', 'INACTIVE'], true) ? post('status') : 'ACTIVE';
$description = post('description');
$backParams  = $productId > 0 ? ['id' => $productId] : [];

// BƯỚC 2: Kiểm tra độ dài, giá trị âm, khóa ngoại và trùng mã SKU
if ($code === '' || textLength($code) > 50 || $name === '' || textLength($name) > 200) {
    setFlash('error', 'Mã SKU (<= 50 ký tự) và Tên sản phẩm (<= 200 ký tự) là bắt buộc.');
    redirectTo('products', 'form', $backParams);
}
if ($price < 0 || $minStock < 0 || $initialQty < 0 || $initialQty > 100000) {
    setFlash('error', 'Giá bán, ngưỡng tồn và số lượng tồn đầu kỳ không được âm.');
    redirectTo('products', 'form', $backParams);
}
if (!getOne('SELECT id FROM categories WHERE id = ?', [$categoryId]) || !getOne('SELECT id FROM suppliers WHERE id = ?', [$supplierId])) {
    setFlash('error', 'Danh mục hoặc Nhà cung cấp được chọn không tồn tại.');
    redirectTo('products', 'form', $backParams);
}
if ($brandId > 0 && !getOne('SELECT id FROM brands WHERE id = ?', [$brandId])) {
    setFlash('error', 'Thương hiệu được chọn không hợp lệ.');
    redirectTo('products', 'form', $backParams);
}
if (getOne('SELECT id FROM products WHERE code = ? AND id <> ?', [$code, $productId])) {
    setFlash('error', 'Mã SKU "' . $code . '" đã tồn tại ở một sản phẩm khác.');
    redirectTo('products', 'form', $backParams);
}

// BƯỚC 3: Đọc sản phẩm cũ (nếu sửa) và xử lý upload ảnh mới (nếu người dùng chọn file)
$oldProduct   = $productId > 0 ? getOne('SELECT * FROM products WHERE id = ?', [$productId]) : null;
$newImagePath = null;
if (!empty($_FILES['image']['name'])) {
    try {
        $newImagePath = saveProductImage($_FILES['image']);
    } catch (Throwable $e) {
        setFlash('error', $e->getMessage());
        redirectTo('products', 'form', $backParams);
    }
}
$finalImage = $newImagePath ?? ($oldProduct['image'] ?? null);

// BƯỚC 4: Ghi vào CSDL trong 1 Transaction (products + product_specs + tồn đầu kỳ)
global $pdo;
$pdo->beginTransaction();
try {
    $brandVal = $brandId > 0 ? $brandId : null;
    if ($productId > 0) {
        execute(
            'UPDATE products SET category_id=?, supplier_id=?, brand_id=?, code=?, name=?, price=?, min_stock=?, description=?, image=?, status=? WHERE id=?',
            [$categoryId, $supplierId, $brandVal, $code, $name, $price, $minStock, $description ?: null, $finalImage, $status, $productId]
        );
        execute('DELETE FROM product_specs WHERE product_id = ?', [$productId]);
    } else {
        $productId = insert(
            'INSERT INTO products (category_id, supplier_id, brand_id, code, name, price, quantity, min_stock, description, image, status)
             VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?)',
            [$categoryId, $supplierId, $brandVal, $code, $name, $price, $minStock, $description ?: null, $finalImage, $status]
        );
        if ($initialQty > 0) {
            $adminId = (int) (currentUser()['id'] ?? 1);
            changeStock($productId, $initialQty, 'ADJUSTMENT', 'Tồn đầu kỳ', $adminId);
        }
    }

    // Lưu lại danh sách thông số kỹ thuật
    $specNames  = $_POST['spec_name'] ?? [];
    $specValues = $_POST['spec_value'] ?? [];
    if (is_array($specNames) && is_array($specValues)) {
        foreach ($specNames as $idx => $sName) {
            $sName = trim((string) $sName);
            $sVal  = trim((string) ($specValues[$idx] ?? ''));
            if ($sName !== '' && $sVal !== '') {
                insert(
                    'INSERT INTO product_specs (product_id, spec_name, spec_value) VALUES (?, ?, ?)',
                    [$productId, mb_substr($sName, 0, 100), mb_substr($sVal, 0, 255)]
                );
            }
        }
    }

    $pdo->commit();
    // Chỉ xóa ảnh cũ sau khi CSDL đã commit thành công
    if ($newImagePath !== null && !empty($oldProduct['image'])) {
        deleteProductImage($oldProduct['image']);
    }
    setFlash('success', 'Đã lưu thông tin thiết bị "' . $name . '" thành công.');
    redirectTo('products', 'list');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($newImagePath !== null) {
        deleteProductImage($newImagePath);
    }
    error_log('[Save Product Error] ' . $exception->getMessage());
    setFlash('error', 'Không thể lưu sản phẩm: ' . $exception->getMessage());
    redirectTo('products', 'form', $backParams);
}
