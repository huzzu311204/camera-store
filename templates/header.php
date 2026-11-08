<?php
/**
 * templates/header.php - PHẦN ĐẦU TRANG DÙNG CHUNG (KHÁCH & ADMIN)
 * Nhận : Biến $pageTitle, $module, $action từ file module gọi nó
 * Làm  : In thẻ <head>, thanh Navbar tự đổi theo Khách/Admin và hiển thị Flash message
 * Trả  : Phần mở đầu của tài liệu HTML5 (data-bs-theme="dark")
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }

$pageTitle    = $pageTitle ?? 'ProGear Studio - Thiết bị Máy ảnh & Studio';
$currentMod   = $module ?? 'home';
$isAdminArea  = in_array($currentMod, ['products', 'categories', 'brands', 'suppliers', 'receipts', 'stock'], true);
$compareCount = count(getCompareIds());
$alertCount   = isLogin() ? countLowOrOut() : 0;
$flashes      = getFlashes();
?>
<!DOCTYPE html>
<html lang="vi" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
    <meta name="host-url" content="<?= e(_HOST_URL) ?>">
    <title><?= e($pageTitle) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(_HOST_URL) ?>/templates/assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-surface border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= e(url('home')) ?>">
            <i class="bi bi-camera-fill text-amber fs-4"></i><span>ProGear <span class="text-amber">Studio</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <?php if ($isAdminArea && isLogin()): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentMod === 'products' ? 'active' : '' ?>" href="<?= e(url('products', 'list')) ?>">
                            <i class="bi bi-box-seam me-1"></i>Sản phẩm
                            <?php if ($alertCount > 0): ?><span class="badge rounded-pill bg-danger ms-1"><?= $alertCount ?></span><?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'categories' ? 'active' : '' ?>" href="<?= e(url('categories', 'list')) ?>"><i class="bi bi-diagram-2 me-1"></i>Danh mục</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'brands' ? 'active' : '' ?>" href="<?= e(url('brands', 'list')) ?>"><i class="bi bi-award me-1"></i>Thương hiệu</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'suppliers' ? 'active' : '' ?>" href="<?= e(url('suppliers', 'list')) ?>"><i class="bi bi-truck me-1"></i>Nhà cung cấp</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'receipts' ? 'active' : '' ?>" href="<?= e(url('receipts', 'list')) ?>"><i class="bi bi-receipt me-1"></i>Phiếu nhập</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'stock' ? 'active' : '' ?>" href="<?= e(url('stock', 'logs')) ?>"><i class="bi bi-clock-history me-1"></i>Lịch sử kho</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-outline-light btn-sm" href="<?= e(url('catalog', 'list')) ?>"><i class="bi bi-shop me-1"></i>Cửa hàng</a>
                    <form method="post" action="<?= e(url('auth', 'logout')) ?>" class="d-inline">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Đăng xuất</button>
                    </form>
                </div>
            <?php else: ?>
                <form class="d-flex mx-lg-3 my-2 my-lg-0 flex-grow-1" method="get" action="<?= e(_HOST_URL . '/index.php') ?>">
                    <input type="hidden" name="module" value="catalog">
                    <input type="hidden" name="action" value="list">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" class="form-control" placeholder="Tìm theo tên hoặc mã SKU (VD: A7M4, 24-70GM)..." value="<?= e(get('q')) ?>">
                        <button class="btn btn-amber" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'home' ? 'active' : '' ?>" href="<?= e(url('home')) ?>">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentMod === 'catalog' ? 'active' : '' ?>" href="<?= e(url('catalog', 'list')) ?>"><i class="bi bi-grid me-1"></i>Danh mục</a></li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentMod === 'compare' ? 'active' : '' ?>" href="<?= e(url('compare', 'index')) ?>">
                            <i class="bi bi-layout-three-columns me-1"></i>So sánh (<span id="nav-compare-count"><?= $compareCount ?></span>/<?= MAX_COMPARE ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn <?= isLogin() ? 'btn-amber' : 'btn-outline-secondary' ?> btn-sm" href="<?= e(url(isLogin() ? 'products' : 'auth', isLogin() ? 'list' : 'login')) ?>">
                            <i class="bi bi-person-lock me-1"></i>Quản trị
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div id="ajax-message-box" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>

<main class="container py-4 flex-grow-1">
    <?php foreach ($flashes as $flash): ?>
        <?php $bs = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-danger' : ($flash['type'] === 'warning' ? 'alert-warning' : 'alert-info')); ?>
        <div class="alert <?= $bs ?> alert-dismissible fade show" role="alert">
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>
