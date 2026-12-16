# MỤC LỤC HƯỚNG DẪN TỪNG NÚT CHỨC NĂNG — PROGEAR STUDIO (`camera-store`)

> Thư mục này phân tích **toàn bộ các nút bấm / form / thao tác** trên tất cả 12 nhóm trang của website **`camera-store`** (phiên bản **PHP thuần + Bootstrap 5.3 + không dùng AJAX**).
> **Mỗi nút chức năng = 1 file riêng**, gồm: vị trí nút, sơ đồ luồng chạy, giải thích từng dòng code thực tế (FE → `index.php` → BE → MySQL) và kết quả trên màn hình.

---

## 01. Thanh điều hướng dùng chung (`templates/header.php`)
1. [01_nut_tim_kiem_navbar.md](01_thanh_dieu_huong_header/01_nut_tim_kiem_navbar.md) — Nút Tìm kiếm trên thanh Navbar (`GET`)
2. [02_nut_dang_xuat_admin.md](01_thanh_dieu_huong_header/02_nut_dang_xuat_admin.md) — Nút Đăng xuất Admin (`POST`)

## 02. Trang chủ (`modules/home/index.php`)
3. [01_nut_kham_pha_danh_muc_va_chon_danh_muc.md](02_trang_chu/01_nut_kham_pha_danh_muc_va_chon_danh_muc.md) — Nút "Khám phá Danh mục", thẻ Danh mục & "Xem toàn bộ kho" (`GET`)
4. [02_nut_so_sanh_tren_the_san_pham.md](02_trang_chu/02_nut_so_sanh_tren_the_san_pham.md) — Nút "So sánh / Đã chọn" trên thẻ sản phẩm (`POST`)
5. [03_nut_chi_tiet_san_pham.md](02_trang_chu/03_nut_chi_tiet_san_pham.md) — Nút "Chi tiết" / bấm vào sản phẩm (`GET`)
6. [04_nut_xoa_lich_su_xem.md](02_trang_chu/04_nut_xoa_lich_su_xem.md) — Nút "Xóa lịch sử xem" (`POST`)

## 03. Trang Danh mục sản phẩm khách hàng (`modules/catalog/list.php`)
7. [01_nut_ap_dung_bo_loc.md](03_trang_danh_muc_khach/01_nut_ap_dung_bo_loc.md) — Nút "Áp dụng bộ lọc" (`GET`)
8. [02_nut_dat_lai_mac_dinh.md](03_trang_danh_muc_khach/02_nut_dat_lai_mac_dinh.md) — Nút "Đặt lại mặc định" / "Xóa toàn bộ bộ lọc" (`GET`)
9. [03_nut_phan_trang_danh_muc.md](03_trang_danh_muc_khach/03_nut_phan_trang_danh_muc.md) — Các nút Phân trang (`GET`)

## 04. Trang Chi tiết sản phẩm (`modules/catalog/detail.php`)
10. [01_nut_them_vao_so_sanh.md](04_trang_chi_tiet_san_pham/01_nut_them_vao_so_sanh.md) — Nút "Thêm vào so sánh / Đã chọn so sánh" (`POST`)
11. [02_nut_mo_bang_so_sanh.md](04_trang_chi_tiet_san_pham/02_nut_mo_bang_so_sanh.md) — Nút "Mở bảng so sánh" (`GET`)

## 05. Trang So sánh thiết bị (`modules/compare/index.php`)
12. [01_nut_bo_khoi_so_sanh.md](05_trang_so_sanh/01_nut_bo_khoi_so_sanh.md) — Nút "Bỏ khỏi so sánh" (`POST`)
13. [02_nut_xoa_toan_bo_so_sanh.md](05_trang_so_sanh/02_nut_xoa_toan_bo_so_sanh.md) — Nút "Xóa toàn bộ" (`POST`)

## 06. Trang Đăng nhập Quản trị (`modules/auth/login.php`)
14. [01_nut_dang_nhap_he_thong.md](06_trang_dang_nhap/01_nut_dang_nhap_he_thong.md) — Nút "Đăng nhập hệ thống" (`POST`)

## 07. Admin — Quản lý Sản phẩm (`modules/products/`)
15. [01_nut_loc_san_pham_admin.md](07_admin_quan_ly_san_pham/01_nut_loc_san_pham_admin.md) — Nút "Lọc" & "Lọc nhanh: Sắp hết / Hết hàng" (`GET`)
16. [02_nut_xuat_csv.md](07_admin_quan_ly_san_pham/02_nut_xuat_csv.md) — Nút "Xuất CSV theo bộ lọc" (`GET`)
17. [03_nut_luu_sua_nhanh.md](07_admin_quan_ly_san_pham/03_nut_luu_sua_nhanh.md) — Nút "Lưu sửa nhanh" trên từng dòng (`POST`)
18. [04_nut_xuat_dieu_chinh_kho.md](07_admin_quan_ly_san_pham/04_nut_xuat_dieu_chinh_kho.md) — Nút "Xuất / Điều chỉnh kho" + nút "Ghi nhận" trong Modal (`JS Modal` + `POST`)
19. [05_nut_xoa_san_pham.md](07_admin_quan_ly_san_pham/05_nut_xoa_san_pham.md) — Nút "Xóa" + nút "Xác nhận" trong Modal (`JS Modal` + `POST`)
20. [06_nut_them_va_bot_dong_thong_so.md](07_admin_quan_ly_san_pham/06_nut_them_va_bot_dong_thong_so.md) — Nút "Thêm dòng" & "×" thông số kỹ thuật (`JS DOM`)
21. [07_nut_tao_va_luu_san_pham.md](07_admin_quan_ly_san_pham/07_nut_tao_va_luu_san_pham.md) — Nút "Tạo sản phẩm mới / Lưu cập nhật thiết bị" (`POST`)

## 08. Admin — Quản lý Danh mục (`modules/categories/`)
22. [01_nut_them_va_cap_nhat_danh_muc.md](08_admin_danh_muc/01_nut_them_va_cap_nhat_danh_muc.md) — Nút "Sửa" & "Thêm / Cập nhật danh mục" (`GET` + `POST`)
23. [02_nut_xoa_danh_muc.md](08_admin_danh_muc/02_nut_xoa_danh_muc.md) — Nút "Xóa" danh mục + Modal (`JS Modal` + `POST`)

## 09. Admin — Quản lý Thương hiệu (`modules/brands/`)
24. [01_nut_them_va_cap_nhat_thuong_hieu.md](09_admin_thuong_hieu/01_nut_them_va_cap_nhat_thuong_hieu.md) — Nút "Sửa" & "Thêm / Cập nhật thương hiệu" (`GET` + `POST`)
25. [02_nut_xoa_thuong_hieu.md](09_admin_thuong_hieu/02_nut_xoa_thuong_hieu.md) — Nút "Xóa" thương hiệu + Modal (`JS Modal` + `POST`)

## 10. Admin — Quản lý Nhà cung cấp (`modules/suppliers/`)
26. [01_nut_them_va_cap_nhat_nha_cung_cap.md](10_admin_nha_cung_cap/01_nut_them_va_cap_nhat_nha_cung_cap.md) — Nút "Sửa" & "Thêm / Cập nhật nhà cung cấp" (`GET` + `POST`)
27. [02_nut_xoa_nha_cung_cap.md](10_admin_nha_cung_cap/02_nut_xoa_nha_cung_cap.md) — Nút "Xóa" nhà cung cấp + Modal (`JS Modal` + `POST`)

## 11. Admin — Phiếu nhập kho (`modules/receipts/`)
28. [01_nut_loc_phieu_nhap.md](11_admin_phieu_nhap_kho/01_nut_loc_phieu_nhap.md) — Nút "Lọc" & "Xóa" bộ lọc phiếu nhập (`GET`)
29. [02_nut_them_va_bot_dong_phieu_nhap.md](11_admin_phieu_nhap_kho/02_nut_them_va_bot_dong_phieu_nhap.md) — Nút "Thêm dòng" & "×" dòng phiếu nhập + tự tính tiền (`JS DOM`)
30. [03_nut_hoan_tat_nhap_kho.md](11_admin_phieu_nhap_kho/03_nut_hoan_tat_nhap_kho.md) — Nút "Hoàn tất & Nhập kho" (`POST`)
31. [04_nut_xem_chi_tiet_va_in_phieu_nhap.md](11_admin_phieu_nhap_kho/04_nut_xem_chi_tiet_va_in_phieu_nhap.md) — Nút "Chi tiết", "In phiếu nhập" & "In phiếu ngay" (`GET` + `window.print()`)

## 12. Admin — Lịch sử kho (`modules/stock/logs.php`)
32. [01_nut_loc_lich_su_kho.md](12_admin_lich_su_kho/01_nut_loc_lich_su_kho.md) — Nút "Lọc", "Xóa" bộ lọc & link `#PN-...` (`GET`)
