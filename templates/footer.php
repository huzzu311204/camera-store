<?php
/**
 * templates/footer.php - PHẦN CHÂN TRANG & NẠP JAVASCRIPT
 * Nhận : Biến $module từ file gọi
 * Làm  : Đóng thẻ <main>, hiển thị chân trang và nạp các file JS cần thiết
 * Trả  : Phần kết thúc của tài liệu HTML
 */
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }
$currentMod = $module ?? 'home';
?>
</main>

<footer class="bg-surface border-top py-4 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-secondary">
        <div><strong class="text-light"><i class="bi bi-camera-fill text-amber me-1"></i>ProGear Studio</strong> — Hệ thống Quản lý Sản phẩm &amp; Tồn kho Thiết bị Nhiếp ảnh</div>
        <div>Đồ án môn học Lập trình Web PHP &amp; MySQL | Phiên bản hàm thuần dễ hiểu</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(_HOST_URL) ?>/js/app.js"></script>
<?php if ($currentMod === 'catalog'): ?><script src="<?= e(_HOST_URL) ?>/js/catalog.js"></script><?php endif; ?>
<?php if (in_array($currentMod, ['products', 'categories', 'brands', 'suppliers', 'receipts'], true)): ?><script src="<?= e(_HOST_URL) ?>/js/admin.js"></script><?php endif; ?>
</body>
</html>
