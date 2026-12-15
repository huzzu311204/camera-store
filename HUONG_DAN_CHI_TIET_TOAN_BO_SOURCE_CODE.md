# HƯỚNG DẪN CHI TIẾT TOÀN BỘ SOURCE CODE DỰ ÁN PROGEAR STUDIO (`camera-store`)

> **Tài liệu Phân tích Kiến trúc, Truy vết Thực thi (FE $\to$ BE $\to$ Database $\to$ FE) và Giải thích Từng Dòng Code**
>
> - **Dự án:** Hệ thống Quản lý Sản phẩm & Tồn kho Thiết bị Nhiếp ảnh **ProGear Studio** (`camera-store`)
> - **Kiến trúc:** PHP 8+ thuần theo mô hình **Front Controller + Module hóa hàm thuần** (không OOP/Class, không Namespace, không Framework), MySQL/MariaDB (`PDO` Prepared Statements + Transaction `SELECT ... FOR UPDATE`), HTML5, CSS3, Bootstrap 5.3.3, Vanilla JavaScript (`fetch` API).
> - **Mục đích tài liệu:** Giúp người mới học PHP và sinh viên bảo vệ đồ án hiểu tận gốc **mỗi file sinh ra để làm gì, từng nút bấm chạy từ dòng HTML nào qua file JS nào, vào file PHP nào, gọi hàm nào, truy vấn bảng MySQL nào và từng dòng code thực hiện nhiệm vụ gì**.

---

## MỤC LỤC TỔNG THỂ

- **[PHẦN 1. GIỚI THIỆU TỔNG QUAN VÀ CẤU TRÚC SOURCE CODE](#phần-1-giới-thiệu-tổng-quan-và-cấu-trúc-source-code)**
  - [1.1. Giới thiệu dự án](#11-giới-thiệu-dự-án)
  - [1.2. Sơ đồ cây thư mục và giải thích chi tiết từng file](#12-sơ-đồ-cây-thư-mục-và-giải-thích-chi-tiết-từng-file)
  - [1.3. Phân tích chi tiết Frontend (FE) và Backend (BE)](#13-phân-tích-chi-tiết-frontend-fe-và-backend-be)
- **[PHẦN 2. PHÂN TÍCH LUỒNG HOẠT ĐỘNG TỔNG THỂ](#phần-2-phân-tích-luồng-hoạt-động-tổng-thể)**
  - [2.1. Luồng khởi chạy website](#21-luồng-khởi-chạy-website)
  - [2.2. Phân tích cơ chế điều hướng (`module` & `action`)](#22-phân-tích-cơ-chế-điều-hướng-module--action)
  - [2.3. Luồng giao tiếp FE – BE – Database (Không AJAX và Có AJAX)](#23-luồng-giao-tiếp-fe--be--database-không-ajax-và-có-ajax)
- **[PHẦN 3. PHÂN TÍCH CHI TIẾT TỪNG TRANG VÀ TỪNG NÚT CHỨC NĂNG](#phần-3-phân-tích-chi-tiết-từng-trang-và-từng-nút-chức-năng)**
  - [Trang 0: Thanh điều hướng chung (`templates/header.php`) & Chức năng Đăng xuất (`modules/auth/logout.php`)](#trang-0-thanh-điều-hướng-chung-templatesheaderphp--chức-năng-đăng-xuất)
  - [Trang 1: Trang chủ cửa hàng (`modules/home/index.php` & `modules/catalog/clear_recent.php`)](#trang-1-trang-chủ-cửa-hàng-moduleshomeindexphp)
  - [Trang 2: Trang danh mục sản phẩm Khách hàng (`modules/catalog/list.php`)](#trang-2-trang-danh-mục-sản-phẩm-khách-hàng-modulescataloglistphp)
  - [Trang 3: Trang chi tiết sản phẩm (`modules/catalog/detail.php`)](#trang-3-trang-chi-tiết-sản-phẩm-modulescatalogdetailphp)
  - [Trang 4: Trang so sánh sản phẩm (`modules/compare/index.php`)](#trang-4-trang-so-sánh-sản-phẩm-modulescompareindexphp)
  - [Trang 5: Trang đăng nhập Quản trị (`modules/auth/login.php`)](#trang-5-trang-đăng-nhập-quản-trị-modulesauthloginphp)
  - [Trang 6: Trang quản lý sản phẩm Admin (`modules/products/list.php`, `adjust.php`, `delete.php`, `export.php`)](#trang-6-trang-quản-lý-sản-phẩm-admin-modulesproductslistphp)
  - [Trang 7 & 8: Trang thêm mới & sửa sản phẩm (`modules/products/form.php` & `modules/products/save.php`)](#trang-7--8-trang-thêm-mới--sửa-sản-phẩm-modulesproductsformphp--savephp)
  - [Trang 9: Trang quản lý danh mục 2 cấp (`modules/categories/list.php`, `save.php`, `delete.php`)](#trang-9-trang-quản-lý-danh-mục-2-cấp-modulescategorieslistphp)
  - [Trang 10: Trang quản lý thương hiệu (`modules/brands/list.php`, `save.php`, `delete.php`)](#trang-10-trang-quản-lý-thương-hiệu-modulesbrandslistphp)
  - [Trang 11: Trang quản lý nhà cung cấp (`modules/suppliers/list.php`, `save.php`, `delete.php`)](#trang-11-trang-quản-lý-nhà-cung-cấp-modulessupplierslistphp)
  - [Trang 12: Trang quản lý phiếu nhập kho (`modules/receipts/list.php`)](#trang-12-trang-quản-lý-phiếu-nhập-kho-modulesreceiptslistphp)
  - [Trang 13: Trang thêm phiếu nhập kho nhiều dòng (`modules/receipts/add.php`)](#trang-13-trang-thêm-phiếu-nhập-kho-nhiều-dòng-modulesreceiptsaddphp)
  - [Trang 14: Trang chi tiết phiếu nhập kho (`modules/receipts/detail.php`)](#trang-14-trang-chi-tiết-phiếu-nhập-kho-modulesreceiptsdetailphp)
  - [Trang 15: Trang in phiếu nhập kho A4 (`modules/receipts/print.php`)](#trang-15-trang-in-phiếu-nhập-kho-a4-modulesreceiptsprintphp)
  - [Trang 16: Trang lịch sử biến động tồn kho (`modules/stock/logs.php`)](#trang-16-trang-lịch-sử-biến-động-tồn-kho-modulesstocklogsphp)
  - [Trang 17: Nhóm 4 Endpoint API AJAX (`modules/api/*.php`)](#trang-17-nhóm-4-endpoint-api-ajax-modulesapiphp)
- **[PHẦN 4. GIẢI THÍCH CODE ĐẾN TỪNG DÒNG (TOÀN BỘ 44 FILE MÃ NGUỒN)](#phần-4-giải-thích-code-đến-từng-dòng-toàn-bộ-44-file-mã-nguồn)**
- **[PHẦN 5. PHÂN TÍCH RIÊNG CÁC CHỨC NĂNG AJAX VÀ KHÔNG AJAX](#phần-5-phân-tích-riêng-các-chức-năng-ajax-và-không-ajax)**
- **[PHẦN 6. PHÂN TÍCH CÁC HÀM DÙNG CHUNG VÀ CƠ CHẾ BẢO MẬT](#phần-6-phân-tích-các-hàm-dùng-chung-và-cơ-chế-bảo-mật)**
- **[PHẦN 7. TỔNG HỢP TOÀN BỘ LUỒNG LIÊN KẾT GIỮA CÁC FILE](#phần-7-tổng-hợp-toàn-bộ-luồng-liên-kết-giữa-các-file)**

---

# PHẦN 1. GIỚI THIỆU TỔNG QUAN VÀ CẤU TRÚC SOURCE CODE

## 1.1. Giới thiệu dự án

### 1. Website được xây dựng để làm gì?
**ProGear Studio (`camera-store`)** là hệ thống website thương mại và quản lý kho chuyên biệt cho cửa hàng thiết bị nhiếp ảnh, máy quay phim, ống kính và phụ kiện phòng chụp. Hệ thống giải quyết đồng thời 2 bài toán cốt lõi:
1. **Đối với Khách hàng (Storefront):** Cung cấp cuốn "catalog điện tử" trực quan giúp khách hàng tra cứu thiết bị theo nhiều tiêu chí (từ khóa tên/mã SKU, danh mục cha-con, nhiều thương hiệu cùng lúc, khoảng giá, tình trạng còn/sắp hết/hết hàng), xem bảng thông số kỹ thuật chi tiết, nhận gợi ý phụ kiện/ống kính tương thích theo cùng thông số **"Ngàm"** (ví dụ: máy ảnh ngàm `Sony E` tự động gợi ý ống kính ngàm `Sony E`), lưu danh sách thiết bị đã xem gần đây và đặt tối đa **3 thiết bị** lên bàn cân đối chiếu từng thông số kỹ thuật.
2. **Đối với Quản trị viên (Admin & Thủ kho):** Quản lý danh mục phân cấp 2 tầng, thương hiệu, nhà cung cấp, hồ sơ sản phẩm và **kiểm soát nghiêm ngặt số lượng tồn kho**. Hệ thống đảm bảo **nguyên tắc bất biến tồn kho**: không cho phép sửa tay số lượng tồn kho tùy tiện trên form sản phẩm hay qua API sửa nhanh; mọi sự tăng/giảm tồn kho bắt buộc phải đi qua **Phiếu nhập kho (`IMPORT`)**, **Xuất kho (`EXPORT`)** hoặc **Điều chỉnh kiểm kê (`ADJUSTMENT`)** có lý do rõ ràng, được bọc trong **Database Transaction** kèm khóa dòng `SELECT ... FOR UPDATE` và ghi vết đầy đủ vào bảng `stock_logs`.

### 2. Website có những nhóm chức năng nào?
Hệ thống gồm **2 phân hệ** với **17 trang và điểm cuối (endpoints)**:
- **Phân hệ Khách hàng (Không cần đăng nhập):**
  1. Trang chủ (`?module=home&action=index`): Banner giới thiệu, lưới danh mục gốc kèm số sản phẩm đang bán, 6 sản phẩm mới cập nhật nhất, danh sách sản phẩm đã xem gần đây và nút xóa lịch sử xem.
  2. Trang Danh mục & Bộ lọc (`?module=catalog&action=list`): Tìm kiếm và lọc đa tiêu chí bằng cả Server-Side Rendering (SSR) lần đầu lẫn **AJAX (`fetch`)** không tải lại trang, tích hợp `history.pushState` và sự kiện `popstate` (nút Back/Forward của trình duyệt).
  3. Trang Chi tiết sản phẩm (`?module=catalog&action=detail&id=...`): Xem ảnh, mã SKU, giá, trạng thái tồn kho, mô tả, bảng thông số kỹ thuật và danh sách tối đa 4 sản phẩm liên quan cùng `"Ngàm"` (hoặc cùng danh mục nếu không có thông số Ngàm).
  4. Trang Bảng so sánh (`?module=compare&action=index`): Hợp nhất (union) toàn bộ tên thông số kỹ thuật của tối đa 3 sản phẩm đang chọn trong `$_SESSION['compare']` thành bảng đối chiếu trực tiếp.
- **Phân hệ Quản trị viên (`ADMIN` - Bắt buộc đăng nhập):**
  5. Đăng nhập (`?module=auth&action=login`) và Đăng xuất (`?module=auth&action=logout` - chỉ nhận `POST`).
  6. Quản lý Sản phẩm (`?module=products&action=list`, `form`, `save`, `delete`, `adjust`, `export`):
     - Lọc danh sách sản phẩm theo 6 tiêu chí bằng Form `GET` thuần.
     - Tô màu dòng cảnh báo: đỏ (`table-danger`) khi hết hàng, vàng (`table-warning`) khi chạm ngưỡng sắp hết.
     - Sửa nhanh Giá bán, Ngưỡng báo tồn, Trạng thái ngay trên dòng bảng bằng **AJAX** (`?module=api&action=quick_edit`).
     - Thêm/Sửa sản phẩm kèm các dòng thông số kỹ thuật động (`product_specs`), kiểm tra trùng mã SKU ngay khi đang gõ bằng **AJAX** (`?module=api&action=sku_check`), tải ảnh đại diện an toàn (`JPG/PNG/WEBP <= 2MB`).
     - Xuất kho / Điều chỉnh kiểm kê qua hộp thoại Modal (`?module=products&action=adjust`).
     - Xóa sản phẩm thông minh (`?module=products&action=delete`): tự động chuyển sang `INACTIVE` (xóa mềm) nếu sản phẩm đã từng có lịch sử kho hoặc phiếu nhập; chỉ `DELETE` vĩnh viễn (xóa cứng) nếu sản phẩm mới tạo chưa phát sinh dữ liệu kho.
     - Xuất danh sách sản phẩm đang lọc ra file Excel CSV (`?module=products&action=export`) có BOM UTF-8 và chống CSV Formula Injection.
  7. Quản lý Danh mục 2 cấp (`?module=categories&action=list`, `save`, `delete`): Thêm, sửa, xóa danh mục cha – con, chặn tạo cấp 3, chặn vòng lặp cha – con và chặn xóa khi còn danh mục con hoặc sản phẩm.
  8. Quản lý Thương hiệu (`?module=brands&action=list`, `save`, `delete`): Thêm, sửa, xóa hãng sản xuất, chặn xóa khi đang có sản phẩm thuộc hãng.
  9. Quản lý Nhà cung cấp (`?module=suppliers&action=list`, `save`, `delete`): Thêm, sửa, xóa đối tác cung ứng, kiểm tra SĐT Việt Nam (`0xxxxxxxxx`) và Email, chặn xóa khi đã có sản phẩm hoặc phiếu nhập.
  10. Quản lý Phiếu nhập kho (`?module=receipts&action=list`, `add`, `detail`, `print`): Lọc phiếu nhập theo nhà cung cấp và ngày nhập; lập phiếu nhập nhiều dòng mặt hàng trong 1 Transaction (tự động cộng tồn kho và ghi `stock_logs`); xem chi tiết phiếu và in phiếu chuẩn giấy A4.
  11. Lịch sử biến động tồn kho (`?module=stock&action=logs`): Tra cứu toàn bộ nhật ký `IMPORT`, `EXPORT`, `ADJUSTMENT` theo thiết bị, loại giao dịch và khoảng thời gian.

### 3. Công nghệ sử dụng
- **Backend:** PHP `8.0+` viết theo phong cách **hàm thuần 100% (Procedural PHP)** — hoàn toàn không dùng `class`, `interface`, `trait`, `namespace`, `autoload` hay `Composer`.
- **Cơ sở dữ liệu:** MySQL / MariaDB (`utf8mb4_unicode_ci`), giao tiếp qua thư viện **PDO** với `PDO::ATTR_EMULATE_PREPARES => false` và `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`.
- **Frontend:** HTML5 ngữ nghĩa, CSS3, **Bootstrap 5.3.3** (giao diện sáng mặc định), **Bootstrap Icons 1.11.3**, và **JavaScript thuần (Vanilla JS ES6+)** sử dụng `fetch()`, `FormData`, `URLSearchParams`, `history.pushState`.
- **Máy chủ Web:** Apache `2.4+` (XAMPP) sử dụng `.htaccess` để khóa truy cập trực tiếp vào các thư mục nhạy cảm (`includes/`, `database/`, `uploads/products/`).

### 4. Kiến trúc tổng thể & Cách tổ chức source code
Website áp dụng kiến trúc **Front Controller kết hợp Module hóa theo hành động (Action-per-file)**:
- Mọi HTTP Request từ trình duyệt đều đi qua **một cổng vào duy nhất** là file [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php).
- Tại [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php), hệ thống khởi tạo Session, nạp cấu hình [`config.php`](file:///c:/xampp/htdocs/camera-store/config.php) và 3 file thư viện hàm trong `includes/` (`connect.php`, `functions.php`, `stock.php`), sau đó kiểm tra quyền Admin và mã CSRF tập trung trước khi nạp file chức năng tương ứng tại đường dẫn `modules/{$module}/{$action}.php`.
- Trong thư mục `modules/`, **mỗi file PHP đảm nhận trọn vẹn đúng 1 màn hình hoặc 1 hành động xử lý**. Người học chỉ cần mở đúng 1 file là đọc được từ đầu đến cuối mà không phải nhảy qua nhiều tầng lớp (Controller/Service/Repository) phức tạp.

---

## 1.2. Sơ đồ cây thư mục và giải thích chi tiết từng file

### 1.2.1. Sơ đồ cây thư mục thực tế (`c:\xampp\htdocs\camera-store`)

```text
camera-store/
├── index.php                                   # [BE] Front Controller duy nhất điều hướng toàn bộ request (?module=...&action=...)
├── config.php                                  # [BE] Khai báo hằng số kết nối DB, đường dẫn _HOST_URL, múi giờ, giới hạn phân trang
├── .htaccess                                   # [BE] Cấu hình Apache chặn truy cập trực tiếp vào includes/ và database/
├── ANTIGRAVITY_VIET_LAI_DON_GIAN.md            # [Tài liệu] Bản đặc tả yêu cầu viết lại dự án theo phong cách đơn giản
├── README.md                                   # [Tài liệu] Hướng dẫn cài đặt XAMPP, nạp SQL và vận hành hệ thống
├── GIAI_THICH_CODE.md                          # [Tài liệu] Tài liệu tóm tắt giải thích code ban đầu
├── NHAT_KY.md                                  # [Tài liệu] Nhật ký xây dựng và kiểm thử qua 9 bước
├── HUONG_DAN_CHI_TIET_TOAN_BO_SOURCE_CODE.md   # [Tài liệu] Tài liệu phân tích chuyên sâu toàn bộ source code (file này)
│
├── includes/                                   # [100% BE] Thư viện hàm lõi dùng chung cho toàn hệ thống
│   ├── connect.php                             # [BE] Kết nối PDO MySQL + 5 hàm truy vấn: getOne, getAll, getValue, insert, execute
│   ├── functions.php                           # [BE] 28 hàm dùng chung: URL, redirect, escape XSS, Flash, CSRF, Auth, lọc SP, upload ảnh
│   └── stock.php                               # [BE] 4 hàm nghiệp vụ kho & Transaction: changeStock, validateReceiptInput, createReceipt, countLowOrOut
│
├── templates/                                  # [FE & FE+BE] Các mảnh giao diện HTML dùng chung
│   ├── header.php                              # [FE + BE] Khung đầu trang HTML5, thanh Navbar tự đổi Khách/Admin, khung Flash message
│   ├── footer.php                              # [FE + BE] Khung chân trang HTML và nạp Bootstrap JS + app.js, catalog.js, admin.js
│   ├── product_card.php                        # [FE + BE] Khung HTML của 1 thẻ sản phẩm (ảnh, mã SKU, tên, giá, badge tồn, nút So sánh)
│   ├── product_grid.php                        # [FE + BE] Lưới hiển thị danh sách thẻ sản phẩm + thanh phân trang (dùng cho cả SSR và AJAX)
│   └── assets/
│       └── css/
│           └── style.css                       # [FE] File CSS định dạng khung ảnh sản phẩm (.product-thumb) và hiệu ứng tải (.is-loading)
│
├── modules/                                    # [BE & FE+BE] Toàn bộ các chức năng nghiệp vụ chia theo từng thư mục module
│   ├── home/
│   │   └── index.php                           # [FE + BE] Trang chủ cửa hàng: Hero banner, danh mục gốc, 6 SP mới nhất, SP đã xem gần đây
│   ├── catalog/
│   │   ├── list.php                            # [FE + BE] Trang danh mục & bộ lọc đa tiêu chí dành cho khách hàng
│   │   ├── detail.php                          # [FE + BE] Trang chi tiết sản phẩm, bảng thông số và gợi ý thiết bị cùng "Ngàm"
│   │   └── clear_recent.php                    # [BE] Xử lý POST xóa lịch sử sản phẩm đã xem gần đây trong $_SESSION['recent']
│   ├── compare/
│   │   └── index.php                           # [FE + BE] Trang bảng so sánh thông số kỹ thuật của tối đa 3 thiết bị
│   ├── auth/
│   │   ├── login.php                           # [FE + BE] Trang đăng nhập quản trị viên (GET hiển thị form, POST xác thực mật khẩu)
│   │   └── logout.php                          # [BE] Xử lý POST đăng xuất, xóa sạch session + cookie và chuyển về trang chủ
│   ├── products/
│   │   ├── list.php                            # [FE + BE] Trang quản lý sản phẩm Admin: thanh lọc 6 ô, bảng SP, sửa nhanh, Modal Xuất/Xóa
│   │   ├── form.php                            # [FE + BE] Trang biểu mẫu Thêm mới hoặc Chỉnh sửa sản phẩm (kèm thông số động)
│   │   ├── save.php                            # [BE] Xử lý POST lưu sản phẩm mới hoặc cập nhật sản phẩm (upload ảnh + Transaction)
│   │   ├── delete.php                          # [BE] Xử lý POST xóa sản phẩm (tự động phân biệt xóa mềm INACTIVE và xóa cứng DELETE)
│   │   ├── adjust.php                          # [BE] Xử lý POST xuất kho hoặc điều chỉnh kiểm kê từ Modal (gọi changeStock)
│   │   └── export.php                          # [BE] Xử lý GET xuất danh sách sản phẩm theo bộ lọc ra file Excel CSV
│   ├── categories/
│   │   ├── list.php                            # [FE + BE] Trang quản lý danh mục 2 cấp (Form Thêm/Sửa cột trái + Bảng cây cột phải)
│   │   ├── save.php                            # [BE] Xử lý POST thêm/sửa danh mục (kiểm tra trùng tên, chặn quá 2 cấp cha-con)
│   │   └── delete.php                          # [BE] Xử lý POST xóa danh mục (chặn xóa khi còn danh mục con hoặc sản phẩm)
│   ├── brands/
│   │   ├── list.php                            # [FE + BE] Trang quản lý thương hiệu (Form Thêm/Sửa cột trái + Bảng hãng cột phải)
│   │   ├── save.php                            # [BE] Xử lý POST thêm/sửa thương hiệu (kiểm tra độ dài và trùng tên)
│   │   └── delete.php                          # [BE] Xử lý POST xóa thương hiệu (chặn xóa khi còn sản phẩm thuộc hãng)
│   ├── suppliers/
│   │   ├── list.php                            # [FE + BE] Trang quản lý nhà cung cấp (Form Thêm/Sửa cột trái + Bảng NCC cột phải)
│   │   ├── save.php                            # [BE] Xử lý POST thêm/sửa nhà cung cấp (kiểm tra SĐT Việt Nam, Email, trùng tên)
│   │   └── delete.php                          # [BE] Xử lý POST xóa nhà cung cấp (chặn xóa khi còn sản phẩm hoặc phiếu nhập)
│   ├── receipts/
│   │   ├── list.php                            # [FE + BE] Trang danh sách phiếu nhập kho (lọc theo nhà cung cấp và khoảng ngày)
│   │   ├── add.php                             # [FE + BE] Trang lập phiếu nhập kho nhiều dòng (GET hiện form, POST gọi createReceipt)
│   │   ├── detail.php                          # [FE + BE] Trang xem chi tiết 1 phiếu nhập kho và các dòng mặt hàng
│   │   └── print.php                           # [FE + BE] Trang mẫu in phiếu nhập kho A4 trắng đen độc lập (window.print)
│   ├── stock/
│   │   └── logs.php                            # [FE + BE] Trang tra cứu lịch sử biến động tồn kho (stock_logs)
│   └── api/
│       ├── products.php                        # [BE] API AJAX trả JSON chứa HTML lưới sản phẩm đã lọc cho trang catalog/list.php
│       ├── compare.php                         # [BE] API AJAX thêm/bỏ/xóa sản phẩm trong danh sách so sánh ($_SESSION['compare'])
│       ├── sku_check.php                       # [BE] API AJAX kiểm tra trùng mã SKU tức thì khi Admin gõ trên form sản phẩm
│       └── quick_edit.php                      # [BE] API AJAX lưu nhanh Giá bán, Ngưỡng báo, Trạng thái trên dòng bảng Admin
│
├── js/                                         # [100% FE] Mã nguồn JavaScript thuần chạy trên trình duyệt
│   ├── app.js                                  # [FE] Hàm dùng chung callApi(), showMessage() và xử lý sự kiện các nút So sánh
│   ├── catalog.js                              # [FE] Xử lý lọc sản phẩm bằng AJAX, phân trang AJAX và nút Back/Forward ở trang Khách
│   └── admin.js                                # [FE] Xử lý kiểm tra SKU AJAX, lưu sửa nhanh AJAX, đổ dữ liệu vào Modal, thêm dòng động
│
├── images/
│   └── products/                               # [FE] 29 file ảnh vector (*.svg) minh họa cho 28 sản phẩm mẫu + default-gear.svg
├── uploads/
│   └── products/
│       └── .htaccess                           # [BE] Cấu hình Apache tắt php_flag engine off để chặn chạy file script độc hại trong thư mục ảnh
└── database/
    └── schema.sql                              # [BE] Kịch bản SQL khởi tạo CSDL camera_store_db (9 bảng, 1 admin, 28 SP, 37 dòng stock_logs)
```

---

### 1.2.2. Giải thích chi tiết từng thư mục và từng file (Đủ 6 tiêu chí bắt buộc)

#### A. Nhóm file ở thư mục gốc (`camera-store/`)

| Tên file | Phân loại | 1. Dùng để làm gì? & 2. Nghiệp vụ xử lý | 3. Được gọi từ đâu? | 4. Gọi / Sử dụng những file nào? | 6. Nếu xóa file này thì chức năng nào bị ảnh hưởng? |
|---|---|---|---|---|---|
| [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) | **`[BE]`** | **Cổng điều hướng duy nhất (Front Controller)**. Khởi tạo session, đặt hằng bảo vệ `_STORE_ACCESS`, nạp thư viện, đọc `module`/`action`, kiểm tra quyền Admin + CSRF tập trung và nạp file module tương ứng. | Trình duyệt người dùng gọi trực tiếp qua mọi URL hoặc qua `fetch()` AJAX. | Nạp `config.php`, `includes/connect.php`, `includes/functions.php`, `includes/stock.php`, `templates/header.php`, `templates/footer.php` và mọi file trong `modules/*/*.php`. | **Toàn bộ website ngừng hoạt động hoàn toàn** (mất điểm vào duy nhất của hệ thống). |
| [`config.php`](file:///c:/xampp/htdocs/camera-store/config.php) | **`[BE]`** | Khai báo các hằng số cấu hình toàn cục: thông tin CSDL (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`), đường dẫn `_BASE_PATH`, `_HOST_URL`, `ROOT_DIR`, múi giờ và giới hạn phân trang/upload (`PER_PAGE_SHOP = 9`, `PER_PAGE_ADMIN = 10`, `MAX_COMPARE = 3`, `MAX_RECENT = 8`, `UPLOAD_MAX_BYTES = 2097152`). | Được gọi duy nhất tại dòng 16 của `index.php` bằng `require_once`. | Không gọi file nào khác (chỉ đọc `$_SERVER` và `getenv()`). | **Toàn bộ website báo lỗi Fatal Error** tại `index.php` và `includes/connect.php` vì thiếu hằng số `DB_*`, `_HOST_URL`, `ROOT_DIR`. |
| [`.htaccess`](file:///c:/xampp/htdocs/camera-store/.htaccess) | **`[BE]`** | Cấu hình máy chủ Apache: tắt liệt kê thư mục (`Options -Indexes`), dùng `RewriteRule` chặn truy cập HTTP trực tiếp vào `includes/` và `database/`, đặt `DirectoryIndex index.php`. | Máy chủ Apache tự động đọc trước mỗi HTTP request gửi vào thư mục `camera-store/`. | Không gọi file nào khác. | Người dùng gõ `http://localhost/camera-store/` có thể không tự vào `index.php` hoặc kẻ xấu có thể dò trực tiếp đường dẫn vào thư mục `database/schema.sql`. |

#### B. Thư mục `includes/` — Thư viện hàm lõi Backend (`[100% BE]`)

| Tên file | Phân loại | 1. Dùng để làm gì? & 2. Nghiệp vụ xử lý | 3. Được gọi từ đâu? | 4. Gọi / Sử dụng những file nào? | 6. Nếu xóa file này thì chức năng nào bị ảnh hưởng? |
|---|---|---|---|---|---|
| [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php) | **`[BE]`** | Mở kết nối PDO tới MySQL (`$pdo`) và cung cấp **5 hàm truy vấn gốc**: `getOne()`, `getAll()`, `getValue()`, `insert()`, `execute()`. | Được nạp tại dòng 17 của `index.php`; các hàm bên trong được gọi bởi hầu hết các file trong `includes/` và `modules/`. | Sử dụng các hằng số `DB_*` từ `config.php`. | **Toàn bộ website sập ngay khi khởi chạy** vì không kết nối được MySQL và mất cả 5 hàm đọc/ghi dữ liệu. |
| [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php) | **`[BE]`** | Chứa **28 hàm tiện ích dùng chung**: điều hướng (`url`, `redirect`, `redirectTo`), chống XSS (`e`), định dạng tiền (`formatMoney`), đường dẫn ảnh (`imageUrl`), Flash message (`setFlash`, `getFlashes`), trả JSON (`jsonResponse`), bảo mật CSRF (`csrfToken`, `csrfField`, `csrfCheck`), xác thực Admin (`isLogin`, `currentUser`, `requireAdmin`), đọc dữ liệu (`post`, `get`, `postInt`, `getInt`, `isPhone`, `isEmail`, `textLength`), nhãn tồn kho (`stockInfo`, `stockBadge`), phân trang (`paginate`, `renderPagination`), lọc sản phẩm (`buildProductWhere`, `applyPriceAndStockWhere`, `findProducts`, `attachSpecs`, `getCategoryTree`), lịch sử xem & so sánh (`pushRecent`, `getRecentProducts`, `getCompareIds`), upload/xóa ảnh (`saveProductImage`, `deleteProductImage`). | Được nạp tại dòng 18 của `index.php`; được gọi ở tất cả 35 file trong `modules/` và `templates/`. | Gọi `getOne()`, `getAll()`, `getValue()` trong `includes/connect.php` và dùng hằng số từ `config.php`. | **Mọi trang đều lỗi Fatal Error** vì mất các hàm `e()`, `url()`, `requireAdmin()`, `csrfCheck()`, `findProducts()`. |
| [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php) | **`[BE]`** | Chứa **4 hàm nghiệp vụ tồn kho cốt lõi**: `changeStock()` (khóa dòng `FOR UPDATE`, kiểm tra không âm kho, cập nhật `products.quantity` và ghi `stock_logs`), `validateReceiptInput()`, `createReceipt()` (lập phiếu nhập nhiều dòng trong Transaction), `countLowOrOut()` (đếm số SP hết hàng/sắp hết cho badge menu Admin). | Được nạp tại dòng 19 của `index.php`; được gọi bởi `templates/header.php`, `modules/products/save.php`, `modules/products/adjust.php`, `modules/receipts/add.php`. | Gọi `getOne()`, `getValue()`, `insert()`, `execute()` trong `includes/connect.php` và `textLength()` trong `includes/functions.php`. | Hỏng thanh menu Admin (vì `header.php` gọi `countLowOrOut()`), hỏng chức năng thêm sản phẩm có tồn đầu kỳ, hỏng chức năng Xuất/Điều chỉnh kho và hỏng chức năng Lập phiếu nhập kho. |

#### C. Thư mục `templates/` — Khung giao diện dùng chung (`[FE]` & `[FE + BE]`)

| Tên file | Phân loại | 1. Dùng để làm gì? & 2. Nghiệp vụ xử lý | 3. Được gọi từ đâu? | 4. Gọi / Sử dụng những file nào? | 6. Nếu xóa file này thì chức năng nào bị ảnh hưởng? |
|---|---|---|---|---|---|
| [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php) | **`[FE + BE]`** | Đọc số lượng SP so sánh, số lượng SP cảnh báo tồn kho và danh sách Flash message (`[BE]`); in thẻ `<!DOCTYPE html>`, `<head>` (nạp Bootstrap 5.3.3 CSS, Bootstrap Icons, `style.css`, thẻ `<meta name="csrf-token">`), thanh menu Navbar tự động chuyển đổi giữa Khách và Admin, khung `#ajax-message-box` và mở thẻ `<main>` (`[FE]`). | Được gọi bằng `require` ở đầu mọi file hiển thị trang trong `modules/` (trừ `receipts/print.php` và các file `save/delete/adjust/export/api`). | Gọi `getCompareIds()`, `isLogin()`, `getFlashes()`, `csrfToken()`, `url()`, `csrfField()`, `get()`, `e()` (`functions.php`) và `countLowOrOut()` (`stock.php`); nạp `templates/assets/css/style.css`. | Mất toàn bộ phần `<head>` (mất CSS Bootstrap, mất CSRF meta cho AJAX), mất thanh điều hướng Navbar và không hiển thị được thông báo Flash trên mọi trang. |
| [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php) | **`[FE + BE]`** | Đóng thẻ `</main>`, hiển thị chân trang `<footer>` và nạp Bootstrap JS cùng `js/app.js`, `js/catalog.js` (nếu đang ở module `catalog`), `js/admin.js` (nếu đang ở các module quản trị). | Được gọi bằng `require` ở dòng cuối cùng của mọi trang hiển thị trong `modules/`. | Nạp `js/app.js`, `js/catalog.js`, `js/admin.js`. | Mất chân trang, hỏng toàn bộ Modal Bootstrap và hỏng tất cả các chức năng JavaScript / AJAX trên toàn website. |
| [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php) | **`[FE + BE]`** | Nhận biến `$product`, kiểm tra xem sản phẩm đã nằm trong danh sách so sánh chưa (`[BE]`) và vẽ thẻ `.card` hiển thị ảnh, mã SKU, nhãn tồn kho, thương hiệu, tên, tối đa 3 thông số kỹ thuật, giá tiền, nút **So sánh** (`.btn-compare`) và nút **Chi tiết** (`[FE]`). | Được nạp trong vòng lặp `foreach` tại 3 nơi: `modules/home/index.php` (dòng 68), `modules/catalog/detail.php` (dòng 127), và `templates/product_grid.php` (dòng 33). | Gọi `getCompareIds()`, `url()`, `imageUrl()`, `stockBadge()`, `formatMoney()`, `e()` từ `includes/functions.php`. | Trang chủ, Trang danh mục sản phẩm và phần Thiết bị tương thích ở Trang chi tiết không thể hiển thị được các thẻ sản phẩm. |
| [`templates/product_grid.php`](file:///c:/xampp/htdocs/camera-store/templates/product_grid.php) | **`[FE + BE]`** | Nhận mảng `$result` từ `findProducts()`, hiển thị tổng số thiết bị tìm thấy, lặp qua danh sách sản phẩm để nạp `templates/product_card.php` và in thanh phân trang bằng `renderPagination()`. | Được gọi từ 2 nơi: `modules/catalog/list.php` (dòng 89 - khi tải trang lần đầu SSR) và `modules/api/products.php` (dòng 18 - khi lọc bằng AJAX). | Nạp `templates/product_card.php` và gọi `getCompareIds()`, `renderPagination()`, `url()`, `e()` (`functions.php`). | Trang Danh mục thiết bị (`catalog/list`) và API lọc sản phẩm (`api/products`) mất toàn bộ danh sách sản phẩm và thanh phân trang. |
| [`templates/assets/css/style.css`](file:///c:/xampp/htdocs/camera-store/templates/assets/css/style.css) | **`[FE]`** | Định dạng kích thước cố định cho khung chứa ảnh sản phẩm (`.product-thumb-wrap` cao 190px, `.product-thumb` cao tối đa 170px) và hiệu ứng làm mờ `.is-loading` khi đang lọc AJAX. | Được trình duyệt tải tự động qua thẻ `<link>` ở dòng 28 của `templates/header.php`. | Không gọi file nào khác. | Ảnh sản phẩm trên các thẻ có thể cao thấp không đều nhau và mất hiệu ứng mờ nhẹ khi đang lọc AJAX. |

#### D. Thư mục `modules/` — Các trang hiển thị và xử lý nghiệp vụ (`[FE + BE]` & `[BE]`)

| Tên file | Phân loại | 1. Dùng để làm gì? & 2. Nghiệp vụ xử lý | 3. Được gọi từ đâu? | 4. Gọi / Sử dụng những file nào? | 6. Nếu xóa file này thì chức năng nào bị ảnh hưởng? |
|---|---|---|---|---|---|
| [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) | **`[FE + BE]`** | **Trang chủ cửa hàng**. Truy vấn danh mục gốc kèm số SP đang bán, lấy 6 sản phẩm mới nhất và danh sách SP đã xem gần đây (`[BE]`); hiển thị Hero banner, lưới danh mục, lưới 6 SP mới và khu vực Đã xem gần đây (`[FE]`). | `index.php` nạp khi URL không truyền tham số hoặc `?module=home&action=index`. | Gọi `getAll()`, `findProducts()`, `getCompareIds()`, `getRecentProducts()`; nạp `header.php`, `product_card.php`, `footer.php`. | Mở trang chủ `http://localhost/camera-store/` sẽ bị báo lỗi `404 - Trang không tồn tại`. |
| [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php) | **`[FE + BE]`** | **Trang danh mục & bộ lọc Khách hàng**. Đọc các tham số lọc trên URL và gọi `findProducts()` (`[BE]`); hiển thị cột bộ lọc `#catalog-filter-form` bên trái và khung `#catalog-grid-box` bên phải (`[FE]`). | `index.php` nạp khi truy cập `?module=catalog&action=list`. | Gọi `findProducts()`, `getCategoryTree()`, `getAll()`; nạp `header.php`, `product_grid.php`, `footer.php` (kèm `js/catalog.js`). | Khách hàng không thể vào trang Danh mục thiết bị để tìm kiếm và lọc sản phẩm. |
| [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php) | **`[FE + BE]`** | **Trang chi tiết sản phẩm**. Lấy thông tin 1 sản phẩm `ACTIVE` (nếu không có trả `404`), lưu ID vào lịch sử đã xem (`pushRecent`), lấy thông số kỹ thuật và tìm tối đa 4 sản phẩm ở danh mục khác có cùng thông số `"Ngàm"` (`[BE]`); vẽ giao diện chi tiết và danh sách gợi ý (`[FE]`). | `index.php` nạp khi bấm vào ảnh/tên sản phẩm hoặc nút "Chi tiết" (`?module=catalog&action=detail&id=...`). | Gọi `getOne()`, `getAll()`, `pushRecent()`, `getCompareIds()`, `attachSpecs()`, `stockBadge()`; nạp `header.php`, `product_card.php`, `footer.php`. | Khách hàng bấm vào sản phẩm bất kỳ sẽ bị lỗi `404`, không xem được thông số và gợi ý cùng Ngàm. |
| [`modules/catalog/clear_recent.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/clear_recent.php) | **`[BE]`** | Xử lý xóa mảng `$_SESSION['recent']` khi khách bấm nút "Xóa lịch sử xem" ở Trang chủ rồi chuyển hướng về `home/index`. | `index.php` nạp khi form xóa lịch sử ở `modules/home/index.php` (dòng 77) gửi `POST` tới `?module=catalog&action=clear_recent`. | Gọi `setFlash()`, `redirectTo()` trong `includes/functions.php`. | Nút "Xóa lịch sử xem" ở cuối Trang chủ bị lỗi `404`. |
| [`modules/compare/index.php`](file:///c:/xampp/htdocs/camera-store/modules/compare/index.php) | **`[FE + BE]`** | **Trang bảng so sánh thiết bị**. Đọc danh sách ID từ `getCompareIds()`, lấy thông tin các sản phẩm `ACTIVE` và gộp tất cả tên thông số kỹ thuật vào mảng `$allSpecs` (`[BE]`); vẽ bảng đối chiếu từng hàng thông số (`[FE]`). | `index.php` nạp khi bấm vào menu "So sánh" (`?module=compare&action=index`). | Gọi `getCompareIds()`, `getAll()`, `stockBadge()`, `formatMoney()`; nạp `header.php`, `footer.php`. | Không mở được trang Bảng so sánh sản phẩm. |
| [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php) | **`[FE + BE]`** | **Trang đăng nhập Admin**. Nếu là `POST`: kiểm tra `username`/`password` bằng `password_verify()`, gọi `session_regenerate_id(true)`, lưu `$_SESSION['user']` và chuyển vào `products/list` (`[BE]`). Nếu là `GET`: hiển thị form đăng nhập (`[FE]`). | `index.php` nạp khi bấm nút "Quản trị" hoặc khi `requireAdmin()` chuyển hướng tới `?module=auth&action=login`. | Gọi `isLogin()`, `post()`, `getOne()`, `setFlash()`, `redirectTo()`, `csrfField()`; nạp `header.php`, `footer.php`. | Quản trị viên không thể đăng nhập vào hệ thống quản trị. |
| [`modules/auth/logout.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/logout.php) | **`[BE]`** | **Xử lý đăng xuất Admin**. Kiểm tra bắt buộc phương thức `POST`, xóa mảng `$_SESSION`, hủy cookie phiên, gọi `session_destroy()` và chuyển về trang chủ. | `index.php` nạp khi bấm nút "Đăng xuất" trên `templates/header.php` (dòng 58). | Gọi `setFlash()`, `redirectTo()` trong `includes/functions.php`. | Quản trị viên bấm nút "Đăng xuất" sẽ bị lỗi `404`, không thoát khỏi phiên đăng nhập được. |
| [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | **`[FE + BE]`** | **Trang quản lý sản phẩm Admin**. Đọc 6 tiêu chí lọc và gọi `findProducts(..., false, ...)` (`[BE]`); vẽ thanh công cụ lọc, bảng sản phẩm kèm các ô sửa nhanh (`.quick-price`, `.quick-min-stock`, `.quick-status`), hộp thoại `#adjustModal` và `#deleteModal` (`[FE]`). | `index.php` nạp khi truy cập `?module=products&action=list` (trang mặc định sau khi đăng nhập Admin). | Gọi `findProducts()`, `getCategoryTree()`, `getAll()`, `stockInfo()`, `stockBadge()`, `renderPagination()`; nạp `header.php`, `footer.php` (kèm `js/admin.js`). | Mất toàn bộ màn hình danh sách sản phẩm Admin, không thể lọc, sửa nhanh, mở modal xuất kho hay xóa sản phẩm. |
| [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php) | **`[FE + BE]`** | **Biểu mẫu Thêm / Sửa sản phẩm**. Nếu có `?id=...` thì lấy dữ liệu sản phẩm và các dòng `product_specs` từ DB (`[BE]`); hiển thị form nhập thông tin, ô kiểm tra SKU `#sku-input`, khung thông số động `#specs-container` và ô upload ảnh (`[FE]`). | `index.php` nạp khi bấm nút "Thêm sản phẩm mới" hoặc nút cây bút "Sửa" (`?module=products&action=form`). | Gọi `getOne()`, `getCategoryTree()`, `getAll()`, `csrfField()`, `imageUrl()`; nạp `header.php`, `footer.php`. | Admin không thể mở form để thêm sản phẩm mới hoặc chỉnh sửa thông tin sản phẩm. |
| [`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php) | **`[BE]`** | **Xử lý lưu sản phẩm**. Kiểm tra dữ liệu, gọi `saveProductImage()` nếu có tải ảnh, mở Transaction lưu bảng `products`, xóa và chèn lại `product_specs`, và gọi `changeStock()` ghi `"Tồn đầu kỳ"` nếu thêm mới có số lượng `> 0`. | `index.php` nạp khi form ở `modules/products/form.php` gửi `POST` tới `?module=products&action=save`. | Gọi `saveProductImage()`, `deleteProductImage()`, `getOne()`, `insert()`, `execute()` và `changeStock()` (`stock.php`). | Bấm nút "Lưu" trên form Thêm/Sửa sản phẩm sẽ báo lỗi `404`, không lưu được sản phẩm vào CSDL. |
| [`modules/products/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/products/delete.php) | **`[BE]`** | **Xử lý xóa sản phẩm**. Đếm số dòng trong `stock_logs` và `import_receipt_details`: nếu `> 0` thì cập nhật `status = 'INACTIVE'` (xóa mềm); nếu `= 0` thì `DELETE FROM products` (xóa cứng) và xóa file ảnh. | `index.php` nạp khi bấm "Xác nhận" trong hộp thoại `#deleteModal` ở `modules/products/list.php`. | Gọi `getOne()`, `getValue()`, `execute()`, `deleteProductImage()`, `setFlash()`, `redirectTo()`. | Không thể xóa hoặc ngừng kinh doanh sản phẩm từ hộp thoại xác nhận xóa. |
| [`modules/products/adjust.php`](file:///c:/xampp/htdocs/camera-store/modules/products/adjust.php) | **`[BE]`** | **Xử lý Xuất kho / Điều chỉnh kiểm kê**. Đọc loại giao dịch (`EXPORT`, `ADJUSTMENT_ADD`, `ADJUSTMENT_SUB`), số lượng và lý do từ `#adjustModal`, quy đổi dấu `+/-` rồi gọi `changeStock()`. | `index.php` nạp khi bấm nút "Ghi nhận" trong hộp thoại `#adjustModal` ở `modules/products/list.php`. | Gọi `changeStock()` (`includes/stock.php`), `postInt()`, `post()`, `textLength()`, `setFlash()`, `redirectTo()`. | Không thể thực hiện Xuất kho bán hàng hoặc Điều chỉnh kiểm kê tăng/giảm tồn kho. |
| [`modules/products/export.php`](file:///c:/xampp/htdocs/camera-store/modules/products/export.php) | **`[BE]`** | **Xuất file Excel CSV**. Đọc 6 điều kiện lọc từ URL, gọi `findProducts($filters, false, 1, 0)` lấy toàn bộ sản phẩm khớp lọc, ghi BOM UTF-8 (`\xEF\xBB\xBF`), lọc ký tự đầu ô bằng `sanitizeCsvCell()` và xuất luồng CSV tải về máy. | `index.php` nạp khi bấm nút "Xuất CSV theo bộ lọc" ở `modules/products/list.php` (dòng 27). | Gọi `findProducts()`, `stockInfo()` trong `includes/functions.php`. | Nút "Xuất CSV theo bộ lọc" bị lỗi `404`, không tải được file báo cáo sản phẩm. |
| [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php) | **`[FE + BE]`** | **Trang quản lý danh mục 2 cấp**. Lấy cây danh mục qua `getCategoryTree()` và danh mục gốc (`[BE]`); hiển thị Form Thêm/Sửa bên cột trái, bảng danh mục bên cột phải và `#deleteModal` (`[FE]`). | `index.php` nạp khi vào menu "Danh mục" (`?module=categories&action=list`). | Gọi `getCategoryTree()`, `getAll()`, `getOne()`; nạp `header.php`, `footer.php`. | Không mở được giao diện quản lý danh mục thiết bị. |
| [`modules/categories/save.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/save.php) | **`[BE]`** | **Xử lý lưu danh mục**. Kiểm tra độ dài, trùng tên, chặn nhận chính mình làm cha, chặn chọn cha cấp 2 (giới hạn tối đa 2 cấp) và chặn biến danh mục đang có con thành danh mục con. | `index.php` nạp khi submit form ở `modules/categories/list.php` (`?module=categories&action=save`). | Gọi `getOne()`, `getValue()`, `insert()`, `execute()`, `setFlash()`, `redirectTo()`. | Không thể thêm mới hoặc cập nhật danh mục thiết bị. |
| [`modules/categories/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/delete.php) | **`[BE]`** | **Xử lý xóa danh mục**. Chặn xóa nếu danh mục đang có danh mục con (`parent_id`) hoặc đang có sản phẩm (`products.category_id`); nếu trống mới `DELETE`. | `index.php` nạp khi xác nhận xóa trong `#deleteModal` của `modules/categories/list.php`. | Gọi `getOne()`, `getValue()`, `execute()`, `setFlash()`, `redirectTo()`. | Không thể xóa danh mục thiết bị. |
| [`modules/brands/list.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/list.php) | **`[FE + BE]`** | **Trang quản lý thương hiệu**. Lấy danh sách hãng kèm số lượng sản phẩm (`[BE]`); hiển thị Form Thêm/Sửa bên trái, bảng thương hiệu bên phải và `#deleteModal` (`[FE]`). | `index.php` nạp khi vào menu "Thương hiệu" (`?module=brands&action=list`). | Gọi `getAll()`, `getOne()`; nạp `header.php`, `footer.php`. | Không mở được trang quản lý thương hiệu. |
| [`modules/brands/save.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/save.php) | **`[BE]`** | **Xử lý lưu thương hiệu**. Kiểm tra độ dài tên (`<= 100`), kiểm tra trùng tên và chạy `INSERT` hoặc `UPDATE` vào bảng `brands`. | `index.php` nạp khi submit form ở `modules/brands/list.php`. | Gọi `getOne()`, `insert()`, `execute()`, `setFlash()`, `redirectTo()`. | Không thể thêm mới hoặc sửa thương hiệu. |
| [`modules/brands/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/delete.php) | **`[BE]`** | **Xử lý xóa thương hiệu**. Đếm số sản phẩm thuộc hãng; nếu `> 0` thì chặn xóa, nếu `= 0` thì `DELETE FROM brands`. | `index.php` nạp khi xác nhận xóa trong `#deleteModal` của `modules/brands/list.php`. | Gọi `getOne()`, `getValue()`, `execute()`, `setFlash()`, `redirectTo()`. | Không thể xóa thương hiệu. |
| [`modules/suppliers/list.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/list.php) | **`[FE + BE]`** | **Trang quản lý nhà cung cấp**. Lấy danh sách NCC kèm số lượng sản phẩm và số phiếu nhập (`[BE]`); hiển thị Form Thêm/Sửa bên trái, bảng NCC bên phải và `#deleteModal` (`[FE]`). | `index.php` nạp khi vào menu "Nhà cung cấp" (`?module=suppliers&action=list`). | Gọi `getAll()`, `getOne()`; nạp `header.php`, `footer.php`. | Không mở được trang quản lý nhà cung cấp. |
| [`modules/suppliers/save.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/save.php) | **`[BE]`** | **Xử lý lưu nhà cung cấp**. Kiểm tra độ dài tên, kiểm tra SĐT Việt Nam bằng `isPhone()`, kiểm tra Email bằng `isEmail()`, kiểm tra trùng tên rồi `INSERT`/`UPDATE` vào bảng `suppliers`. | `index.php` nạp khi submit form ở `modules/suppliers/list.php`. | Gọi `isPhone()`, `isEmail()`, `getOne()`, `insert()`, `execute()`, `setFlash()`, `redirectTo()`. | Không thể thêm mới hoặc cập nhật nhà cung cấp. |
| [`modules/suppliers/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/delete.php) | **`[BE]`** | **Xử lý xóa nhà cung cấp**. Đếm số sản phẩm và số phiếu nhập gắn với NCC; nếu `> 0` thì chặn xóa, nếu `= 0` thì `DELETE FROM suppliers`. | `index.php` nạp khi xác nhận xóa trong `#deleteModal` của `modules/suppliers/list.php`. | Gọi `getOne()`, `getValue()`, `execute()`, `setFlash()`, `redirectTo()`. | Không thể xóa nhà cung cấp. |
| [`modules/receipts/list.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/list.php) | **`[FE + BE]`** | **Trang danh sách phiếu nhập kho**. Lọc phiếu nhập theo nhà cung cấp và khoảng ngày nhập (`import_date`), phân trang (`[BE]`); hiển thị thanh lọc và bảng phiếu nhập (`[FE]`). | `index.php` nạp khi vào menu "Phiếu nhập" (`?module=receipts&action=list`). | Gọi `getValue()`, `paginate()`, `getAll()`, `renderPagination()`; nạp `header.php`, `footer.php`. | Không xem và tra cứu được danh sách các phiếu nhập kho. |
| [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php) | **`[FE + BE]`** | **Trang lập phiếu nhập kho mới**. Khi `POST`: gom các mảng `product_id[]`, `quantity[]`, `import_price[]` truyền vào `createReceipt()` (`[BE]`). Khi `GET` (hoặc khi có lỗi): hiển thị form lập phiếu nhập nhiều dòng (`[FE]`). | `index.php` nạp khi bấm "Lập phiếu nhập mới" (`?module=receipts&action=add`). | Gọi `createReceipt()` (`includes/stock.php`), `getAll()`; nạp `header.php`, `footer.php` (kèm `js/admin.js`). | Không thể lập phiếu nhập kho mới để nhập thêm hàng vào kho. |
| [`modules/receipts/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/detail.php) | **`[FE + BE]`** | **Trang chi tiết phiếu nhập kho**. Lấy thông tin đầu phiếu từ `import_receipts` và danh sách mặt hàng từ `import_receipt_details` (`[BE]`); hiển thị bảng kê chi tiết kèm nút mở trang In (`[FE]`). | `index.php` nạp khi bấm nút "Chi tiết" hoặc ngay sau khi lập phiếu nhập thành công (`?module=receipts&action=detail&id=...`). | Gọi `getOne()`, `getAll()`, `formatMoney()`; nạp `header.php`, `footer.php`. | Không xem được chi tiết các mặt hàng bên trong một phiếu nhập kho. |
| [`modules/receipts/print.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/print.php) | **`[FE + BE]`** | **Trang in phiếu nhập kho A4**. Lấy dữ liệu phiếu nhập (`[BE]`) và xuất ra một trang HTML trắng đen độc lập (không nạp `header.php`/`footer.php` chung) có nút `window.print()` và 3 cột chữ ký kế toán (`[FE]`). | `index.php` nạp khi bấm nút "In phiếu nhập" (`?module=receipts&action=print&id=...`). | Gọi `getOne()`, `getAll()`, `formatMoney()`, `url()`, `e()`. | Không in được chứng từ phiếu nhập kho ra giấy A4/PDF. |
| [`modules/stock/logs.php`](file:///c:/xampp/htdocs/camera-store/modules/stock/logs.php) | **`[FE + BE]`** | **Trang lịch sử biến động tồn kho**. Lọc bảng `stock_logs` theo sản phẩm, loại giao dịch (`IMPORT`/`EXPORT`/`ADJUSTMENT`) và khoảng ngày (`[BE]`); hiển thị bảng đối soát tồn trước $\to$ lượng đổi $\to$ tồn sau (`[FE]`). | `index.php` nạp khi vào menu "Lịch sử kho" (`?module=stock&action=logs`). | Gọi `getValue()`, `paginate()`, `getAll()`, `renderPagination()`; nạp `header.php`, `footer.php`. | Không tra cứu và đối soát được lịch sử xuất/nhập/điều chỉnh tồn kho. |

#### E. Thư mục `modules/api/` (`[100% BE]`) & Thư mục `js/` (`[100% FE]`)

| Tên file | Phân loại | 1. Dùng để làm gì? & 2. Nghiệp vụ xử lý | 3. Được gọi từ đâu? | 4. Gọi / Sử dụng những file nào? | 6. Nếu xóa file này thì chức năng nào bị ảnh hưởng? |
|---|---|---|---|---|---|
| [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php) | **`[BE]`** | **API lọc sản phẩm Khách hàng**. Đọc bộ lọc từ `$_GET`, gọi `findProducts()`, chụp HTML của `templates/product_grid.php` bằng `ob_start()` rồi trả về JSON `{ok, html, total, page, pages}`. | Được gọi bởi hàm `loadCatalogProducts()` trong `js/catalog.js` qua URL `?module=api&action=products`. | Gọi `findProducts()`, `jsonResponse()` và nạp `templates/product_grid.php`. | Bộ lọc AJAX và phân trang AJAX trên trang Danh mục Khách hàng ngừng hoạt động. |
| [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php) | **`[BE]`** | **API quản lý danh sách So sánh**. Xử lý 3 lệnh `toggle`, `remove`, `clear` trên mảng `$_SESSION['compare']` (kiểm tra tối đa 3 sản phẩm `ACTIVE`, vượt quá trả HTTP `422`). | Được gọi bởi sự kiện click trong `js/app.js` qua URL `?module=api&action=compare`. | Gọi `getCompareIds()`, `getOne()`, `jsonResponse()`. | Mọi nút "So sánh", "Bỏ khỏi so sánh" và "Xóa toàn bộ" trên toàn website không hoạt động. |
| [`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php) | **`[BE]`** | **API kiểm tra trùng mã SKU**. Kiểm tra xem mã `code` người dùng đang gõ đã tồn tại ở sản phẩm nào khác (`id <> ?`) trong bảng `products` chưa. | Được gọi bởi sự kiện `input` trên ô `#sku-input` trong `js/admin.js` qua URL `?module=api&action=sku_check`. | Gọi `get()`, `getInt()`, `getOne()`, `jsonResponse()`. | Khi Admin gõ mã SKU trên form Thêm/Sửa sản phẩm sẽ không có dòng cảnh báo trùng mã tức thì (tuy nhiên khi bấm Lưu thì `products/save.php` vẫn kiểm tra lại). |
| [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php) | **`[BE]`** | **API lưu sửa nhanh trên bảng Admin**. Cập nhật nhanh `price`, `min_stock`, `status` của 1 dòng sản phẩm (chặn HTTP `422` nếu gửi `quantity`), tính lại `badge_html` và `row_class` trả về JSON. | Được gọi khi bấm nút dấu tích `.btn-quick-save` trong `js/admin.js` qua URL `?module=api&action=quick_edit`. | Gọi `getOne()`, `execute()`, `stockInfo()`, `stockBadge()`, `jsonResponse()`. | Nút dấu tích xanh Lưu sửa nhanh trên bảng Quản lý sản phẩm Admin không hoạt động. |
| [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js) | **`[FE]`** | Định nghĩa hàm đọc thẻ meta `getMetaContent()`, hàm gọi AJAX chuẩn `callApi()` (tự gắn `X-CSRF-Token`), hàm hiện thông báo nổi `showMessage()` và lắng nghe sự kiện click cho 3 nút `.btn-compare`, `.btn-compare-remove`, `.btn-compare-clear`. | Được nạp ở mọi trang tại dòng 21 của `templates/footer.php`. | Gửi request AJAX tới `modules/api/compare.php`; cung cấp `callApi()` và `showMessage()` cho `catalog.js` và `admin.js`. | **Toàn bộ 4 chức năng AJAX trên cả trang Khách lẫn trang Admin đều tê liệt** vì mất hàm `callApi()` và `showMessage()`. |
| [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js) | **`[FE]`** | Lắng nghe sự kiện gõ từ khóa (debounce 300ms), đổi dropdown/checkbox, bấm nút số trang và nút Back/Forward (`popstate`) trên trang `catalog/list.php` để gọi `api/products` cập nhật `#catalog-grid-box`. | Được nạp tại dòng 22 của `templates/footer.php` khi `$currentMod === 'catalog'`. | Gọi `getMetaContent()`, `callApi()`, `showMessage()` (từ `js/app.js`) và gọi lên `modules/api/products.php`. | Trang Danh mục Khách hàng không tự động lọc khi gõ/chọn nữa mà người dùng phải bấm nút "Áp dụng bộ lọc" để tải lại trang truyền thống. |
| [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) | **`[FE]`** | Xử lý 5 việc ở khu vực Admin: (1) Kiểm tra trùng mã SKU khi gõ, (2) Lưu sửa nhanh `.btn-quick-save`, (3) Điền ID/tên/số tồn vào `#deleteModal` và `#adjustModal`, (4) Thêm/bớt dòng thông số `.spec-row`, (5) Thêm/bớt dòng phiếu nhập `.receipt-line-row` và tự tính thành tiền tạm tính. | Được nạp tại dòng 23 của `templates/footer.php` khi ở các module quản trị (`products`, `categories`, `brands`, `suppliers`, `receipts`). | Gọi `getMetaContent()`, `callApi()`, `showMessage()` (từ `js/app.js`) và gọi tới `modules/api/sku_check.php`, `modules/api/quick_edit.php`. | Hỏng kiểm tra SKU tức thì, hỏng nút sửa nhanh, hỏng việc điền ID vào Modal Xóa/Xuất kho (khiến không xóa/xuất kho được trên giao diện) và không bấm thêm dòng thông số/dòng phiếu nhập được. |

---

## 1.3. Phân tích chi tiết Frontend (FE) và Backend (BE)

Một trong những câu hỏi phổ biến nhất khi bảo vệ đồ án PHP thuần là: **"Trong dự án này, đâu là Frontend và đâu là Backend? Tại sao trong một file `.php` lại có cả câu lệnh SQL lẫn thẻ HTML?"**

### 1.3.1. Frontend (FE) nằm ở đâu và làm nhiệm vụ gì?
**Frontend (Phía máy khách / Trình duyệt)** là tất cả những gì trình duyệt tải về để hiển thị hình ảnh, bố cục và bắt các thao tác chuột/bàn phím của người dùng:
1. **Phần khung HTML trong các file `templates/*.php` và nửa dưới của các file hiển thị trong `modules/`:**
   - Sau khi PHP chạy xong trên máy chủ, toàn bộ các thẻ `<nav>`, `<div class="card">`, `<form>`, `<input>`, `<select>`, `<table class="table">` được gửi về trình duyệt dưới dạng văn bản HTML thuần túy.
2. **Thư viện Bootstrap 5.3.3 & Bootstrap Icons 1.11.3 (Nạp ở `templates/header.php` dòng 26–27 và `templates/footer.php` dòng 20):**
   - Cung cấp hệ thống chia lưới 12 cột (`row`, `col-lg-4`, `col-md-8`), bảng biểu (`table-hover`, `table-warning`, `table-danger`), nút bấm (`btn-primary`, `btn-outline-danger`), nhãn trạng thái (`badge text-bg-success`) và hộp thoại nổi (`modal fade`).
3. **File CSS riêng ([`templates/assets/css/style.css`](file:///c:/xampp/htdocs/camera-store/templates/assets/css/style.css)):**
   - Giữ cho khung ảnh sản phẩm (`.product-thumb-wrap`) luôn cao đều 190px và tạo hiệu ứng mờ (`.is-loading`) khi đang tải dữ liệu AJAX.
4. **3 File JavaScript ([`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js), [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js), [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js)):**
   - Chạy 100% bên trong trình duyệt của người dùng. Chúng lắng nghe các sự kiện (`click`, `input`, `change`, `submit`, `popstate`), gửi yêu cầu ngầm (`fetch`) lên Backend, nhận kết quả JSON và sửa trực tiếp cây DOM (`innerHTML`, `textContent`, `classList`, `cloneNode`) mà không cần tải lại trang.
5. **Các file hình ảnh (`images/products/*.svg` và `uploads/products/*`):**
   - Hiển thị hình minh họa trực quan cho từng thiết bị trên thẻ sản phẩm và trang chi tiết.

### 1.3.2. Backend (BE) nằm ở đâu và làm nhiệm vụ gì?
**Backend (Phía máy chủ Apache + PHP + MySQL)** là nơi tiếp nhận yêu cầu từ trình duyệt, kiểm tra quyền hạn, kiểm tra tính hợp lệ của dữ liệu, thực thi các câu lệnh SQL và quyết định trả về cái gì:
1. **Cổng điều hướng [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) và cấu hình [`config.php`](file:///c:/xampp/htdocs/camera-store/config.php):**
   - Khởi tạo Session, thiết lập Header bảo mật HTTP, kiểm tra đăng nhập Admin (`requireAdmin()`) và kiểm tra CSRF Token (`csrfCheck()`) trước khi cho phép chạy bất kỳ chức năng nào.
2. **Toàn bộ thư mục [`includes/`](file:///c:/xampp/htdocs/camera-store/includes/connect.php) (`connect.php`, `functions.php`, `stock.php`):**
   - Chứa 100% logic xử lý dữ liệu, tạo câu truy vấn SQL động có tham số `?`, quản lý Transaction tồn kho (`beginTransaction` / `commit` / `rollBack`) và kiểm tra file ảnh tải lên.
3. **Các file hành động thuần xử lý trong `modules/` (`save.php`, `delete.php`, `adjust.php`, `export.php`, `logout.php`, `clear_recent.php`):**
   - Các file này **không có bất kỳ dòng HTML nào**. Chúng chỉ nhận dữ liệu `POST`/`GET`, tương tác với MySQL rồi gọi `setFlash()` + `redirectTo()` để chuyển hướng trình duyệt.
4. **4 File API trong `modules/api/` (`products.php`, `compare.php`, `sku_check.php`, `quick_edit.php`):**
   - Tiếp nhận yêu cầu từ hàm `callApi()` của JavaScript, xử lý dữ liệu trong Session hoặc MySQL, rồi gọi `jsonResponse()` trả về chuỗi văn bản định dạng JSON (`application/json`).
5. **Hệ quản trị CSDL MySQL (`camera_store_db` - khởi tạo từ [`database/schema.sql`](file:///c:/xampp/htdocs/camera-store/database/schema.sql)):**
   - Lưu trữ bền vững 9 bảng dữ liệu (`users`, `categories`, `brands`, `suppliers`, `products`, `product_specs`, `import_receipts`, `import_receipt_details`, `stock_logs`) và thực thi khóa dòng `FOR UPDATE`.

### 1.3.3. Giải thích cách 1 file `.php` kết hợp cả Backend và Frontend (`[FE + BE]`)
Trong kiến trúc PHP thuần (Server-Side Rendering), các file hiển thị trang (như `list.php`, `detail.php`, `form.php`) được chia thành **2 phần tách biệt rõ ràng ngay trong cùng 1 file**:

```php
<?php
// =========================================================================
// NỬA TRÊN CỦA FILE (TỪ DÒNG 1 ĐẾN DẤU ?>): ĐÂY LÀ BACKEND (BE)
// Chạy trên máy chủ: đọc $_GET, gọi hàm truy vấn MySQL lấy mảng dữ liệu
// =========================================================================
if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }
$brands = getAll('SELECT * FROM brands ORDER BY name ASC');
require ROOT_DIR . '/templates/header.php';
?>

<!-- =======================================================================
     NỬA DƯỚI CỦA FILE (SAU DẤU ?>): ĐÂY LÀ FRONTEND (FE - KHUNG HTML)
     Dùng vòng lặp foreach để điền dữ liệu từ biến $brands vào các thẻ HTML
     ======================================================================= -->
<table class="table">
    <?php foreach ($brands as $brand): ?>
        <tr>
            <td><?= e($brand['name']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
```
- **Lưu ý quan trọng:** Trình duyệt của người dùng **không bao giờ nhìn thấy đoạn code `<?php ... ?>`**. Máy chủ PHP đã chạy xong đoạn code đó, thay thế `<?= e($brand['name']) ?>` thành chữ `"Sony"`, `"Canon"` rồi mới gửi mã HTML thuần về cho trình duyệt hiển thị.

---

# PHẦN 2. PHÂN TÍCH LUỒNG HOẠT ĐỘNG TỔNG THỂ

## 2.1. Luồng khởi chạy website

Khi người dùng gõ một địa chỉ bất kỳ (ví dụ: `http://localhost/camera-store/index.php?module=catalog&action=list`) và nhấn `Enter`, hệ thống thực thi theo **đúng 11 bước tuần tự** trong code thực tế như sau:

```mermaid
flowchart TD
    A["1. Người dùng nhập URL hoặc bấm link trên trình duyệt"] --> B["2. Trình duyệt gửi HTTP Request tới Apache (index.php)"]
    B --> C["3. index.php (dòng 8-10): Tắt display_errors, gửi Security Headers (nosniff, SAMEORIGIN)"]
    C --> D["4. index.php (dòng 12-14): Cấu hình Cookie HttpOnly/SameSite=Lax, mở session_start(), định nghĩa hằng _STORE_ACCESS = true"]
    D --> E["5. index.php (dòng 16): require_once config.php -> Khai báo DB_*, _HOST_URL, ROOT_DIR, PER_PAGE_*"]
    E --> F["6. index.php (dòng 17): require_once includes/connect.php -> Mở kết nối PDO ($pdo) tới MySQL camera_store_db + nạp 5 hàm getOne/getAll/getValue/insert/execute"]
    F --> G["7. index.php (dòng 18-19): require_once includes/functions.php (28 hàm) và includes/stock.php (4 hàm kho)"]
    G --> H["8. index.php (dòng 22-23): Đọc $_GET['module'] và $_GET['action'], lọc sạch ký tự lạ bằng preg_replace"]
    H --> I{"9. index.php (dòng 26-32): Module/Action có thuộc diện cần quyền Admin không?"}
    I -- "Có" --> I1["Gọi requireAdmin($isApi): Kiểm tra $_SESSION['user']['role'] === 'ADMIN'. Nếu chưa đăng nhập -> Redirect về login (hoặc trả JSON 401)"]
    I -- "Không" --> J{"10. index.php (dòng 35-37): Phương thức HTTP có phải là POST không?"}
    I1 --> J
    J -- "Có (POST)" --> J1["Gọi csrfCheck($isApi): Đối chiếu token bằng hash_equals(). Nếu sai -> Redirect kèm lỗi (hoặc trả JSON 403)"]
    J -- "Không (GET)" --> K["11. index.php (dòng 40-53): Kiểm tra is_file('modules/{$module}/{$action}.php')"]
    J1 --> K
    K -- "Tồn tại file" --> L["Nạp require $file -> Truy vấn MySQL -> Trả về HTML (kèm header.php + footer.php) hoặc JSON/Redirect"]
    K -- "Không tồn tại" --> M["Trả mã HTTP 404 (Trang 404 HTML hoặc JSON 404)"]
```

---

## 2.2. Phân tích cơ chế điều hướng (`module` & `action`)

Toàn bộ cơ chế định tuyến (Routing) của dự án nằm gọn trong file [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) từ dòng 21 đến dòng 61:

### 1. Ý nghĩa của `module` và `action`
- **`module`:** Là tên **thư mục con** nằm bên trong thư mục `modules/`, đại diện cho một nhóm đối tượng nghiệp vụ (ví dụ: `home`, `catalog`, `compare`, `auth`, `products`, `categories`, `brands`, `suppliers`, `receipts`, `stock`, `api`).
- **`action`:** Là tên **file `.php`** (không kèm đuôi `.php`) nằm bên trong thư mục `modules/{$module}/`, đại diện cho hành động cụ thể trên nhóm đối tượng đó (ví dụ: `index`, `list`, `detail`, `form`, `save`, `delete`, `adjust`, `export`, `add`, `print`, `logs`).

### 2. Tại sao sử dụng `index.php` làm Front Controller?
Nếu không dùng `index.php` làm cổng duy nhất mà để trình duyệt gọi thẳng vào từng file `modules/products/delete.php`, lập trình viên sẽ phải copy-paste lại 6 dòng khởi tạo (`session_start()`, nạp `config.php`, `connect.php`, `functions.php`, kiểm tra `requireAdmin()`, kiểm tra `csrfCheck()`) ở đầu tất cả 35 file module. Chỉ cần quên viết `requireAdmin()` ở 1 file là kẻ xấu có thể xóa dữ liệu mà không cần đăng nhập.
Nhờ gom tất cả qua `index.php`:
- Mọi file bên trong `includes/`, `modules/`, `templates/` đều có dòng chặn đầu tiên:
  ```php
  if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }
  ```
- Chỉ khi đi qua `index.php` (nơi có lệnh `define('_STORE_ACCESS', true);` ở dòng 14), các file con mới được phép chạy.
- Việc kiểm tra quyền Admin (dòng 30–32) và kiểm tra mã CSRF cho mọi yêu cầu `POST` (dòng 35–37) được thực hiện **tập trung tại đúng 1 chỗ duy nhất** trong `index.php`, không bao giờ bị bỏ sót.

### 3. Cách `$_GET` nhận dữ liệu từ URL và làm sạch chống Path Traversal
Tại dòng 22–23 của [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php#L22-L23):
```php
$module = preg_replace('/[^a-z0-9_]/i', '', $_GET['module'] ?? 'home') ?: 'home';
$action = preg_replace('/[^a-z0-9_]/i', '', $_GET['action'] ?? 'index') ?: 'index';
```
- `$_GET['module'] ?? 'home'`: Đọc tham số `module` trên thanh địa chỉ URL; nếu người dùng chỉ gõ `http://localhost/camera-store/` (không có `?module=...`), toán tử `??` tự lấy giá trị mặc định là `'home'`.
- `preg_replace('/[^a-z0-9_]/i', '', ...)`: Xóa bỏ mọi ký tự **không phải** là chữ cái (`a-z`, `A-Z`), chữ số (`0-9`) hoặc dấu gạch dưới (`_`).
  - **Ví dụ thực tế:** Nếu kẻ tấn công gõ URL `?module=../../Windows&action=win.ini` nhằm lùi thư mục đọc file hệ thống, hàm `preg_replace` sẽ xóa sạch các dấu chấm `.` và dấu gạch chéo `/` biến chuỗi thành `module = 'Windows'`, `action = 'winini'` $\to$ Chặn đứng hoàn toàn lỗ hổng **Directory / Path Traversal**.
- Toán tử `?: 'home'`: Nếu người dùng truyền `?module=///` (sau khi xóa ký tự lạ còn lại chuỗi rỗng `''`), toán tử `?:` sẽ gán lại về `'home'`.

### 4. Cách PHP xác định file cần chạy và sự khác biệt giữa `require_once` và `require`
- Ở dòng 16–19 của `index.php`, hệ thống dùng **`require_once`** cho `config.php`, `connect.php`, `functions.php`, `stock.php` vì đây là các file khai báo hằng số và hàm (`function ...`). Dùng `require_once` đảm bảo PHP chỉ nạp chúng **đúng 1 lần duy nhất**, không bao giờ xảy ra lỗi *Cannot redeclare function*.
- Ở dòng 40–43 của `index.php`:
  ```php
  $file = __DIR__ . "/modules/{$module}/{$action}.php";
  if (is_file($file)) {
      require $file;
  }
  ```
  Và bên trong các vòng lặp hiển thị thẻ sản phẩm (`templates/product_grid.php` dòng 33), hệ thống dùng **`require`** (không có `_once`) cho `templates/product_card.php` bởi vì `product_card.php` cần được nạp lặp đi lặp lại **9 lần** cho 9 sản phẩm trên cùng một trang!

### 5. Cách xử lý khi file không tồn tại (`404`) và bắt lỗi bằng `try / catch` (`500`)
- **Khi `is_file($file)` trả về `false` (Dòng 44–53):**
  - Gọi `http_response_code(404)` đặt mã trạng thái HTTP là `404 Not Found`.
  - Nếu đang gọi API (`$isApi === true`, tức `$module === 'api'`), trả về JSON `{"ok": false, "message": "API không tồn tại."}`.
  - Nếu là trang web bình thường, nạp `templates/header.php`, in thông báo `404 - Trang không tồn tại` kèm nút quay về trang chủ, rồi nạp `templates/footer.php`.
- **Khi có bất kỳ lỗi ngoại lệ nào xảy ra bên trong module (`catch (Throwable $e)` ở dòng 54–61):**
  - Ghi chi tiết thông điệp lỗi, tên file và số dòng bị lỗi vào nhật ký máy chủ bằng `error_log(...)` để lập trình viên kiểm tra.
  - Gửi mã HTTP `500` và chỉ hiển thị cho người dùng thông báo chung lịch sự (`"Đã xảy ra lỗi hệ thống, vui lòng thử lại."`), tuyệt đối không để lộ câu lệnh SQL hay cấu trúc bảng ra màn hình.

### 6. Bảng ví dụ các URL thực tế trong dự án

| URL thực tế trên trình duyệt | Giá trị `$module` | Giá trị `$action` | File thực tế được `index.php` nạp |
|---|---|---|---|
| `http://localhost/camera-store/` | `'home'` | `'index'` | `modules/home/index.php` |
| `http://localhost/camera-store/index.php?module=catalog&action=list&category_id=2` | `'catalog'` | `'list'` | `modules/catalog/list.php` |
| `http://localhost/camera-store/index.php?module=catalog&action=detail&id=1` | `'catalog'` | `'detail'` | `modules/catalog/detail.php` |
| `http://localhost/camera-store/index.php?module=products&action=list&stock=alert` | `'products'` | `'list'` | `modules/products/list.php` |
| `http://localhost/camera-store/index.php?module=products&action=save` | `'products'` | `'save'` | `modules/products/save.php` |
| `http://localhost/camera-store/index.php?module=api&action=quick_edit` | `'api'` | `'quick_edit'` | `modules/api/quick_edit.php` |

---

## 2.3. Luồng giao tiếp FE – BE – Database (Không AJAX và Có AJAX)

### 2.3.1. Phương thức 1: Request thông thường (Không dùng AJAX)

Trong dự án `camera-store`, **Request thông thường** chia làm 2 nhánh nhỏ:

#### Nhánh 1A: Truy vấn & Lọc dữ liệu bằng `GET` (Server-Side Rendering)
*(Áp dụng khi: Mở trang bất kỳ, Lọc sản phẩm trong trang Admin `products/list.php`, Lọc phiếu nhập `receipts/list.php`, Lọc lịch sử kho `stock/logs.php`, Bấm nút Xuất CSV `products/export.php`)*

```text
[Người dùng chọn ô lọc / bấm nút "Lọc"]
        │
        ▼
[HTML <form method="get" action="index.php">]
  Gom các ô input/select ghép thành chuỗi Query String trên thanh địa chỉ URL:
  index.php?module=products&action=list&q=Sony&category_id=2&sort=price_asc
        │
        ▼
[index.php] -> Kiểm tra requireAdmin() -> Nạp [modules/products/list.php]
        │
        ▼
[modules/products/list.php (Dòng 11-12)]
  Đọc $_GET bằng get(), getInt() -> Gọi hàm findProducts($filters, false, ...)
        │
        ▼
[includes/functions.php -> includes/connect.php -> MySQL]
  Ghép mảng điều kiện WHERE an toàn bằng dấu ? -> Chạy getValue() đếm tổng và getAll() lấy dữ liệu
        │
        ▼
[modules/products/list.php (Dòng 17-149)]
  Nạp header.php -> Vòng lặp foreach in các dòng <tr> ra bảng HTML -> Nạp footer.php
        │
        ▼
[Trình duyệt tải trang mới với bảng dữ liệu đã lọc]
```

#### Nhánh 1B: Ghi dữ liệu (Thêm / Sửa / Xóa / Xuất kho / Nhập kho / Đăng nhập) bằng `POST` theo mô hình PRG (`Post - Redirect - Get`)
*(Áp dụng cho: Đăng nhập, Đăng xuất, Xóa lịch sử xem, Lưu/Xóa Danh mục, Thương hiệu, Nhà cung cấp, Lưu/Xóa/Xuất kho Sản phẩm, Lập Phiếu nhập kho)*

```text
[Người dùng điền Form và bấm nút Submit]
        │
        ▼
[HTML <form method="post" action="index.php?module=...&action=...">]
  Gửi ngầm các trường input + trường ẩn <input type="hidden" name="csrf_token" value="...">
  trong phần thân (Body) của HTTP POST Request
        │
        ▼
[index.php (Dòng 30-37)]
  1. Kiểm tra requireAdmin() (nếu là module quản trị)
  2. Kiểm tra csrfCheck() (đối chiếu $_POST['csrf_token'] với $_SESSION['csrf_token'])
  3. Nạp file xử lý (VD: modules/products/save.php hoặc modules/products/adjust.php)
        │
        ▼
[File PHP xử lý (VD: modules/products/adjust.php)]
  1. Đọc dữ liệu bằng post(), postInt()
  2. Kiểm tra hợp lệ (nếu sai -> setFlash('error', ...) + redirectTo(...) quay lại ngay)
  3. Gọi hàm nghiệp vụ (VD: changeStock() trong includes/stock.php)
        │
        ▼
[includes/stock.php -> includes/connect.php -> MySQL]
  Mở $pdo->beginTransaction() -> SELECT ... FOR UPDATE -> UPDATE products -> INSERT stock_logs -> $pdo->commit()
        │
        ▼
[File PHP xử lý (Dòng cuối)]
  Gọi setFlash('success', '...') lưu thông báo vào $_SESSION['flashes']
  Gọi redirectTo('products', 'list') gửi Header "Location: index.php?module=products&action=list" (HTTP 302)
        │
        ▼
[Trình duyệt tự động chuyển sang gửi lệnh GET mở trang danh sách và hiển thị hộp thông báo Flash]
```

---

### 2.3.2. Phương thức 2: Giao tiếp bất đồng bộ bằng AJAX / Fetch API

Toàn bộ dự án có **đúng 4 chức năng thực tế sử dụng AJAX**, tất cả đều đi qua hàm [`callApi(url, options)`](file:///c:/xampp/htdocs/camera-store/js/app.js#L18-L39) trong file `js/app.js` và gọi tới 4 file trong thư mục `modules/api/`:

```text
[Người dùng thao tác trên giao diện (Gõ phím / Đổi bộ lọc / Click nút)]
        │
        ▼
[File JavaScript: js/app.js, js/catalog.js hoặc js/admin.js]
  Hàm addEventListener('click' | 'input' | 'change') bắt sự kiện
  Đóng gói dữ liệu vào FormData (nếu POST) hoặc URLSearchParams (nếu GET)
        │
        ▼
[Hàm callApi(url, options) trong js/app.js (Dòng 18-39)]
  1. Đọc token từ <meta name="csrf-token"> gắn vào header: options.headers['X-CSRF-Token']
  2. Gọi await fetch(url, options) gửi HTTP Request ngầm tới index.php?module=api&action=...
        │
        ▼
[index.php (Dòng 27-43)]
  - Nhận diện $isApi = ($module === 'api')
  - Nếu action là 'sku_check' hoặc 'quick_edit' -> gọi requireAdmin(true) (chưa đăng nhập trả JSON 401)
  - Nếu là POST -> gọi csrfCheck(true) (sai CSRF trả JSON 403)
  - Nạp file modules/api/{products | compare | sku_check | quick_edit}.php
        │
        ▼
[modules/api/*.php -> includes/connect.php -> MySQL / Session]
  Truy vấn hoặc cập nhật dữ liệu trong MySQL / $_SESSION
  Gọi hàm jsonResponse($data, $httpCode) (includes/functions.php dòng 35-40)
  Trả chuỗi JSON về trình duyệt: {"ok": true/false, "message": "...", ...}
        │
        ▼
[File JavaScript nhận kết quả từ await callApi()]
  - Cập nhật trực tiếp phần tử HTML trên màn hình (gridBox.innerHTML, countSpan.textContent, oldBadge.outerHTML...)
  - Gọi hàm showMessage(res.message, 'success' | 'error') hiển thị hộp thông báo nổi góc phải màn hình trong 3.2 giây.
```


---

# PHẦN 3. PHÂN TÍCH CHI TIẾT TỪNG TRANG VÀ TỪNG NÚT CHỨC NĂNG

> [!IMPORTANT]
> Trong phần này, toàn bộ **18 nhóm trang, khung giao diện dùng chung và endpoint API** của dự án `camera-store` đều được mổ xẻ đầy đủ theo cấu trúc 6 mục (**A. Tổng quan trang**, **B. Liệt kê toàn bộ thành phần giao diện**, **C. Phân tích từng nút chức năng theo 16 câu hỏi**, **D. Truy vết luồng thực thi từ FE đến BE**, **E. Phân tích Database**, **F. Kết luận chức năng**).

---

## TRANG 0: THANH ĐIỀU HƯỚNG DÙNG CHUNG (HEADER NAVBAR), CHÂN TRANG (FOOTER) & CHỨC NĂNG ĐĂNG XUẤT

### A. Tổng quan trang
- **Nhiệm vụ:** Khởi tạo cấu trúc khung HTML5 (`<!DOCTYPE html>`, `<head>`, `<meta name="csrf-token">`, nạp Bootstrap 5.3 CSS & Bootstrap Icons), hiển thị thanh điều hướng trên cùng (Navbar), hiển thị hộp thông báo Flash Message từ Session, đóng các thẻ bao trang và nạp các file JavaScript (`bootstrap.bundle.min.js`, `js/app.js`, `js/catalog.js`, `js/admin.js`). Đồng thời bao gồm trang xử lý đăng xuất tài khoản quản trị (`modules/auth/logout.php`).
- **Người dùng được phép truy cập:** Tất cả người dùng (cả Khách hàng vãng lai và Quản trị viên đã đăng nhập). Riêng menu dropdown `Quản trị kho` và nút `Đăng xuất` chỉ hiển thị khi `isAdmin()` trả về `true`.
- **URL truy cập:** Xuất hiện tự động trên mọi URL giao diện HTML (ngoại trừ trang in phiếu nhập `?module=receipts&action=print`). Chức năng đăng xuất gửi tới `?module=auth&action=logout`.
- **File PHP chịu trách nhiệm chính:**
  - [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php) (100 dòng)
  - [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php) (25 dòng)
  - [`modules/auth/logout.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/logout.php) (41 dòng)
- **Các file PHP, JS, CSS liên quan:** [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php), [`templates/assets/css/style.css`](file:///c:/xampp/htdocs/camera-store/templates/assets/css/style.css), [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js), [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js), [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js).
- **Dữ liệu lấy từ bảng MySQL nào:** Không truy vấn trực tiếp bảng MySQL nào mà đọc dữ liệu từ `$_SESSION['user_id']`, `$_SESSION['full_name']`, `$_SESSION['compare_ids']`, `$_SESSION['flash_msg']`, `$_SESSION['csrf_token']`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Thẻ ẩn `<meta name="csrf-token" content="...">` (`templates/header.php` dòng 9):** Lưu trữ CSRF token để JavaScript (`js/app.js`) đọc khi gửi AJAX.
2. **Logo thương hiệu `ProGear Studio` (`templates/header.php` dòng 20-23):** Link `<a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">`.
3. **Nút thu gọn menu trên thiết bị di động (`templates/header.php` dòng 24-26):** `<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">`.
4. **Link điều hướng `Trang chủ` (`templates/header.php` dòng 30-32):** `<a class="nav-link" href="index.php">`.
5. **Link điều hướng `Danh mục thiết bị` (`templates/header.php` dòng 33-37):** `<a class="nav-link" href="?module=catalog&action=list">`.
6. **Link điều hướng `So sánh (N)` (`templates/header.php` dòng 38-45):** `<a class="nav-link" href="?module=compare&action=index">` kèm badge `<span id="compare-count-badge" class="badge rounded-pill bg-primary ms-1">`.
7. **Menu Dropdown `Quản trị kho` (`templates/header.php` dòng 47-63, chỉ hiện khi `isAdmin()`):**
   - Nút mở dropdown `<a class="nav-link dropdown-toggle text-primary fw-semibold" href="#" role="button" data-bs-toggle="dropdown">`
   - Link con `Quản lý sản phẩm` (`?module=products&action=list`)
   - Link con `Danh mục & Thương hiệu` (`?module=categories&action=list`)
   - Link con `Nhà cung cấp` (`?module=suppliers&action=list`)
   - Link con `Phiếu nhập kho` (`?module=receipts&action=list`)
   - Link con `Lịch sử biến động kho` (`?module=stock&action=logs`)
8. **Form tìm kiếm nhanh trên thanh menu (`templates/header.php` dòng 67-71):**
   - `<form action="index.php" method="GET">`
   - 2 ô ẩn `<input type="hidden" name="module" value="catalog">` và `<input type="hidden" name="action" value="list">`
   - Ô nhập từ khóa `<input type="search" name="q" class="form-control form-control-sm" placeholder="Tìm máy ảnh, ống kính, SKU...">`
   - Nút kính lúp `<button class="btn btn-sm btn-outline-secondary" type="submit">`
9. **Form & Nút `Đăng xuất` (`templates/header.php` dòng 75-81, chỉ hiện khi `isAdmin()`):**
   - `<form method="POST" action="?module=auth&action=logout" class="m-0">` kèm `csrfField()` và `<button type="submit" class="btn btn-sm btn-outline-danger">`.
10. **Nút `Quản trị` (`templates/header.php` dòng 83-85, chỉ hiện khi chưa đăng nhập):**
    - `<a href="?module=auth&action=login" class="btn btn-sm btn-outline-primary">`.
11. **Khối hiển thị Flash Message (`templates/header.php` dòng 92-99):**
    - `<div class="alert alert-success/danger/warning alert-dismissible fade show">...<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`.

### C. Phân tích từng nút chức năng

#### Nút 0.1: Form và nút Tìm kiếm nhanh trên thanh Navbar (`<button type="submit"><i class="bi bi-search"></i></button>`)
1. **Nút nằm ở file nào?** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php#L67-L71).
2. **Nằm ở đoạn HTML nào?** Dòng 67–71 bên trong `<div class="collapse navbar-collapse" id="mainNav">`.
3. **Có những thuộc tính gì?** Form có `action="index.php" method="GET"`. Ô input có `type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>"`. Nút submit có `type="submit" class="btn btn-sm btn-outline-secondary"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` mặc định của HTML Form (khi bấm nút kính lúp hoặc nhấn phím `Enter` trong ô tìm kiếm).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form trực tiếp bằng HTML (`method="GET"`), không dùng AJAX.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không gọi hàm JS.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Trình duyệt ghép 3 trường input trong form (`module=catalog`, `action=list`, `q=<từ khóa>`) thành URL `index.php?module=catalog&action=list&q=<từ khóa>` và gửi HTTP GET Request.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) điều hướng vào [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php).
10. **File đó xử lý những điều kiện gì?** Đọc `$_GET['q']` qua hàm `buildProductFilterQuery($_GET)` để lọc sản phẩm theo `p.name LIKE :kw1 OR p.sku LIKE :kw2 OR b.name LIKE :kw3`.
11. **Có gọi hàm trong `includes/` không?** Gọi `buildProductFilterQuery($_GET)` và `paginateQuery()` trong `includes/functions.php`.
12. **Có truy vấn MySQL không?** Có (`SELECT COUNT(*)` và `SELECT p.*, c.name, b.name`).
13. **Truy vấn bảng nào?** Bảng `products`, `categories`, `brands`.
14. **Sau khi xử lý xong, Backend trả về gì?** Trả về toàn bộ trang HTML Danh mục thiết bị đã lọc theo từ khóa `q`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Trình duyệt tải trang `?module=catalog&action=list&q=...` và giữ nguyên từ khóa đã gõ trong ô tìm kiếm nhờ `value="<?= e($_GET['q'] ?? '') ?>"`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Trang Danh mục thiết bị hiển thị các sản phẩm khớp từ khóa tìm kiếm.

#### Nút 0.2: Nút `Đăng xuất` (`<button type="submit" class="btn btn-sm btn-outline-danger">`)
1. **Nút nằm ở file nào?** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php#L76-L80).
2. **Nằm ở đoạn HTML nào?** Dòng 76–80 trong `<form method="POST" action="?module=auth&action=logout" class="m-0">`.
3. **Có những thuộc tính gì?** `type="submit" class="btn btn-sm btn-outline-danger" title="Đăng xuất"`. Đi kèm input ẩn `_csrf_token` sinh bởi `csrfField()`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` form POST.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form trực tiếp bằng giao thức HTTP POST (để chống lỗi bảo mật CSRF qua thẻ `<img>` GET).
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không gọi hàm JS.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST tới `?module=auth&action=logout` kèm body `_csrf_token=...`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) kiểm tra `csrfCheck(false)` ở dòng 39, sau đó nạp [`modules/auth/logout.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/logout.php).
10. **File đó xử lý những điều kiện gì?**
    - Kiểm tra `if ($_SERVER['REQUEST_METHOD'] !== 'POST')` (dòng 5–7): nếu truy cập bằng GET trên thanh địa chỉ sẽ từ chối và chuyển hướng về `index.php`.
    - Lưu tạm danh sách so sánh và lịch sử vừa xem của khách: `$compareIds = $_SESSION['compare_ids'] ?? []` và `$recentlyViewed = $_SESSION['recently_viewed'] ?? []` (dòng 10–11).
    - Xóa toàn bộ biến session (`$_SESSION = []`), xóa cookie `PHPSESSID` trên trình duyệt, hủy session cũ (`session_destroy()`), rồi mở session mới (`session_start()`) kèm `session_regenerate_id(true)` (dòng 13–30).
    - Khôi phục lại `$compareIds` và `$recentlyViewed` vào session mới (dòng 32–33).
11. **Có gọi hàm trong `includes/` không?** Gọi `setFlash('info', 'Đã đăng xuất khỏi phiên quản trị.')` và `redirect('index.php')` trong `includes/functions.php`.
12. **Có truy vấn MySQL không?** Không truy vấn MySQL.
13. **Truy vấn bảng nào?** Không.
14. **Sau khi xử lý xong, Backend trả về gì?** Trả về HTTP 302 Redirect về `index.php`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Trình duyệt tải lại `index.php`, hiển thị thanh thông báo màu xanh dương (`alert-info`) `"Đã đăng xuất khỏi phiên quản trị."`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Trang chủ với trạng thái khách hàng vãng lai (menu `Quản trị kho` biến mất, thay bằng nút `Quản trị`).

### D. Truy vết luồng thực thi từ FE đến BE (Chức năng Đăng xuất)
```text
Quản trị viên click nút "Đăng xuất" trên thanh Navbar
        |
        v
File giao diện: templates/header.php (Dòng 76-80)
        |
        v
HTML Form POST (action="?module=auth&action=logout", kèm _csrf_token)
        |
        v
Backend Router: index.php (Dòng 38-39)
  -> Gọi csrfCheck(false) kiểm tra token hợp lệ
  -> require modules/auth/logout.php
        |
        v
File xử lý: modules/auth/logout.php (Dòng 1-41)
  1. Giữ lại $_SESSION['compare_ids'] & $_SESSION['recently_viewed']
  2. Xóa $_SESSION = [], hủy cookie session, session_destroy()
  3. Khởi tạo session mới + session_regenerate_id(true)
  4. Gọi setFlash('info', 'Đã đăng xuất khỏi phiên quản trị.')
  5. Gọi redirect('index.php')
        |
        v
Trình duyệt tải lại index.php và hiển thị thông báo Flash Message
```

### E. Phân tích Database
- Không tác động bảng MySQL nào.

### F. Kết luận chức năng
- **Loại xử lý:** Không dùng AJAX (Request GET/POST truyền thống).
- **Lý do thiết kế:** Đăng xuất sử dụng form `POST` có `csrfField()` thay vì thẻ `<a href>` thông thường nhằm ngăn chặn tấn công Force Logout CSRF, đồng thời dùng kỹ thuật lưu tạm `compare_ids` và `recently_viewed` giúp trải nghiệm tra cứu sản phẩm không bị mất khi thoát quyền Admin.

---

## TRANG 1: TRANG CHỦ (`?module=home&action=index`) & CHỨC NĂNG XÓA LỊCH SỬ XEM (`?module=catalog&action=clear_recent`)

### A. Tổng quan trang
- **Nhiệm vụ:** Trang mặt tiền của cửa hàng ProGear Studio, hiển thị Banner giới thiệu kèm 4 ô thống kê tổng quan kho hàng (Tổng số dòng máy, Số thương hiệu, Tổng tồn kho sẵn có, Số sản phẩm đang bật), danh sách thẻ các Danh mục thiết bị kèm số lượng sản phẩm, lưới 8 Sản phẩm nổi bật (`featured = 1`), và khu vực "Thiết bị bạn vừa xem" (nếu trong Session có lịch sử xem sản phẩm).
- **Người dùng được phép truy cập:** Tất cả người dùng (Công khai).
- **URL truy cập:** `http://localhost/camera-store/` hoặc `http://localhost/camera-store/index.php?module=home&action=index`.
- **File PHP chịu trách nhiệm chính:**
  - [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) (93 dòng)
  - [`modules/catalog/clear_recent.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/clear_recent.php) (21 dòng - xử lý nút xóa lịch sử vừa xem)
- **Các file PHP, JS, CSS và template liên quan:**
  - [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php)
  - [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php), [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php)
  - [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js), [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js)
- **Dữ liệu lấy từ bảng MySQL nào:** `products`, `categories`, `brands`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Nút CTA `Khám phá Danh mục` (`modules/home/index.php` dòng 27-29):** `<a href="?module=catalog&action=list" class="btn btn-primary px-4 py-2 fw-semibold">`.
2. **Nút CTA `Bảng so sánh thiết bị` (`modules/home/index.php` dòng 30-32):** `<a href="?module=compare&action=index" class="btn btn-outline-secondary px-4 py-2">`.
3. **4 Ô chỉ số thống kê nhanh (`modules/home/index.php` dòng 37-60):** Hiển thị `$stats['total_products']`, `$stats['total_brands']`, `$stats['total_units']`, `$stats['in_stock_models']`.
4. **Danh sách các thẻ Danh mục thiết bị (`modules/home/index.php` dòng 67-86):** Mỗi thẻ là một thẻ `<a href="?module=catalog&action=list&category=<?= (int)$cat['id'] ?>">` hiển thị tên danh mục và badge số mẫu sản phẩm.
5. **Link `Xem tất cả` sản phẩm (`modules/home/index.php` dòng 92):** `<a href="?module=catalog&action=list" class="btn btn-sm btn-outline-primary">`.
6. **Lưới 8 Thẻ sản phẩm nổi bật (`modules/home/index.php` dòng 94-100 nạp `templates/product_card.php`):**
   - Mỗi thẻ sản phẩm (`templates/product_card.php` dòng 1-45) có:
     - Link ảnh và tên sản phẩm dẫn tới `?module=catalog&action=detail&slug=...`
     - Nút `Chi tiết` (`<a href="?module=catalog&action=detail&slug=..." class="btn btn-sm btn-outline-primary flex-grow-1">`)
     - **Nút bật/tắt So sánh AJAX:** `<button type="button" class="btn btn-sm js-compare-toggle ..." data-id="<?= (int)$p['id'] ?>">`
7. **Khu vực "Thiết bị bạn vừa xem" (`modules/home/index.php` dòng 103-119, chỉ hiện khi `$_SESSION['recently_viewed']` khác rỗng):**
   - Form & Nút `Xóa lịch sử` (`dòng 107-110`): `<form method="POST" action="?module=catalog&action=clear_recent">` kèm `csrfField()` và `<button type="submit" class="btn btn-sm btn-link text-secondary text-decoration-none">`.
   - Danh sách tối đa 4 thẻ sản phẩm vừa xem (tái sử dụng `templates/product_card.php`).

### C. Phân tích từng nút chức năng

#### Nút 1.1: Các nút điều hướng tĩnh (`Khám phá Danh mục`, `Bảng so sánh thiết bị`, `Xem tất cả`, Thẻ Danh mục, Nút `Chi tiết` trên thẻ sản phẩm)
1. **Nút nằm ở file nào?** [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) (dòng 27, 30, 70, 92) và [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php) (dòng 12, 26, 35).
2. **Nằm ở đoạn HTML nào?** Là các thẻ liên kết `<a href="...">`.
3. **Có những thuộc tính gì?** Thuộc tính `href` chứa query string `?module=catalog&action=list`, `?module=catalog&action=list&category=ID`, `?module=compare&action=index`, hoặc `?module=catalog&action=detail&slug=SLUG`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện điều hướng liên kết mặc định của trình duyệt.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Điều hướng HTTP GET trực tiếp qua thẻ `<a>`.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP GET Request tới URL ghi trong `href`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) điều hướng sang module đích (`catalog/list.php`, `catalog/detail.php`, `compare/index.php`).
10. **File đó xử lý những điều kiện gì?** Tùy trang đích (lọc theo `category`, tìm theo `slug`, hoặc lấy danh sách `compare_ids`).
11. **Có gọi hàm trong `includes/` không?** Có (`dbFetchAll`, `dbFetchOne`, `buildProductFilterQuery`).
12. **Có truy vấn MySQL không?** Có.
13. **Truy vấn bảng nào?** `products`, `categories`, `brands`.
14. **Sau khi xử lý xong, Backend trả về gì?** Trang HTML mới.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Trình duyệt chuyển sang trang mới.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Giao diện trang Danh mục, Chi tiết sản phẩm hoặc Bảng so sánh.

#### Nút 1.2: Nút `So sánh` trên từng thẻ sản phẩm (`<button type="button" class="btn btn-sm js-compare-toggle">`)
1. **Nút nằm ở file nào?** [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php#L36-L40).
2. **Nằm ở đoạn HTML nào?** Dòng 36–40 ở góc dưới bên phải mỗi thẻ sản phẩm `.product-card`.
3. **Có những thuộc tính gì?** `type="button"`, `class="btn btn-sm js-compare-toggle <?= $inCompare ? 'btn-primary' : 'btn-outline-secondary' ?>"`, `data-id="<?= (int)$p['id'] ?>"`, `title="Thêm vào so sánh"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `click` trên `document` được lắng nghe theo cơ chế Event Delegation trong [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L5-L39): `const btn = e.target.closest('.js-compare-toggle')`.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **JavaScript (AJAX / Fetch API)**.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Event listener trong `js/catalog.js` gọi hàm `await callApi('index.php?module=api&action=compare', { method: 'POST', body: formData })` (định nghĩa tại `js/app.js` dòng 18).
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=compare` với dữ liệu POST `id=<product_id>&op=toggle`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** (Chức năng này dùng AJAX).
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) kiểm tra `csrfCheck(true)` rồi nạp [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php).
10. **File đó xử lý những điều kiện gì?**
    - Kiểm tra sản phẩm `$id` có tồn tại và `status = 1` trong bảng `products` hay không (dòng 24–27).
    - Nếu sản phẩm đã có trong `$_SESSION['compare_ids']` -> loại bỏ khỏi mảng (`$added = false`).
    - Nếu chưa có -> kiểm tra `count($list) >= MAX_COMPARE_ITEMS` (tối đa 4 sản phẩm): nếu đã đủ 4 thì trả lỗi `jsonResponse(['ok' => false, 'message' => 'Danh sách so sánh tối đa 4 sản phẩm.'], 422)` (dòng 35–37); nếu chưa đủ thì thêm `$id` vào `$_SESSION['compare_ids']` (`$added = true`).
11. **Có gọi hàm trong `includes/` không?** Gọi `dbFetchOne()` (`includes/connect.php`) và `jsonResponse()` (`includes/functions.php`).
12. **Có truy vấn MySQL không?** Có, 1 câu `SELECT id, name FROM products WHERE id = ? AND status = 1`.
13. **Truy vấn bảng nào?** Bảng `products`.
14. **Sau khi xử lý xong, Backend trả về gì?** Chuỗi JSON: `{"ok": true, "added": true/false, "count": N, "ids": [...], "message": "Đã thêm \"...\" vào danh sách so sánh."}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?**
    - Trong `js/catalog.js` (dòng 19–37): cập nhật số lượng trên badge `#compare-count-badge` ở thanh Navbar, đổi class của tất cả nút `.js-compare-toggle[data-id="..."]` giữa `btn-primary` (đã chọn, icon `bi-check2-square`) và `btn-outline-secondary` (chưa chọn, icon `bi-arrow-left-right`), đồng thời gọi `showMessage(res.message, 'success')`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Nút so sánh đổi màu ngay lập tức, con số trên mục `So sánh (N)` ở thanh menu tăng/giảm và thông báo nổi góc phải màn hình xuất hiện mà trang không hề bị tải lại.

#### Nút 1.3: Nút `Xóa lịch sử` thiết bị vừa xem (`<button type="submit">Xóa lịch sử</button>`)
1. **Nút nằm ở file nào?** [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php#L107-L110).
2. **Nằm ở đoạn HTML nào?** Dòng 107–110 trong `<form method="POST" action="?module=catalog&action=clear_recent">`.
3. **Có những thuộc tính gì?** `type="submit" class="btn btn-sm btn-link text-secondary text-decoration-none"`. Kèm input ẩn `_csrf_token`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` form POST.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form POST trực tiếp.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST tới `?module=catalog&action=clear_recent`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) kiểm tra CSRF rồi nạp [`modules/catalog/clear_recent.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/clear_recent.php).
10. **File đó xử lý những điều kiện gì?** Thực thi `unset($_SESSION['recently_viewed'])`, gọi `setFlash('info', 'Đã xóa lịch sử sản phẩm vừa xem.')`, kiểm tra `$_SERVER['HTTP_REFERER']` có cùng host hay không để redirect về trang trước hoặc về `index.php`.
11. **Có gọi hàm trong `includes/` không?** Gọi `setFlash()` và `redirect()` trong `includes/functions.php`.
12. **Có truy vấn MySQL không?** Không.
13. **Truy vấn bảng nào?** Không.
14. **Sau khi xử lý xong, Backend trả về gì?** HTTP 302 Redirect về `index.php`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Trình duyệt tải lại trang chủ, khối "Thiết bị bạn vừa xem" biến mất hoàn toàn.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Thông báo `"Đã xóa lịch sử sản phẩm vừa xem."` và trang chủ không còn hiển thị các sản phẩm đã xem trước đó.

### D. Truy vết luồng thực thi từ FE đến BE (Trang chủ & Nút So sánh AJAX)
```text
[1] Luồng mở Trang chủ:
Trình duyệt GET index.php
        |
        v
index.php -> require modules/home/index.php
        |
        v
modules/home/index.php:
  - Query 1 (dbFetchAll): Lấy danh sách categories + COUNT(products.id)
  - Query 2 (dbFetchAll): Lấy 8 sản phẩm featured = 1 AND status = 1
  - Query 3 (dbFetchOne): Thống kê tổng sản phẩm, thương hiệu, tổng tồn kho
  - Query 4 (dbFetchAll): Lấy tối đa 4 sản phẩm trong $_SESSION['recently_viewed']
        |
        v
Render templates/header.php -> HTML Trang chủ + templates/product_card.php -> templates/footer.php

[2] Luồng click nút "So sánh" trên thẻ sản phẩm:
Người dùng click .js-compare-toggle (templates/product_card.php dòng 36)
        |
        v
js/catalog.js (Dòng 5-39) bắt sự kiện click
        |
        v
Gọi callApi('index.php?module=api&action=compare', POST {id, op: 'toggle'}) (js/app.js dòng 18)
        |
        v
index.php -> csrfCheck(true) -> modules/api/compare.php
        |
        v
Kiểm tra sản phẩm tồn tại trong bảng products -> Cập nhật $_SESSION['compare_ids']
        |
        v
jsonResponse({ok: true, added, count, message}) -> js/catalog.js cập nhật DOM & showMessage()
```

### E. Phân tích Database
1. **Truy vấn danh mục kèm số sản phẩm (`modules/home/index.php` dòng 5-10):**
   ```sql
   SELECT c.*, COUNT(p.id) AS product_count
   FROM categories c
   LEFT JOIN products p ON p.category_id = c.id AND p.status = 1
   GROUP BY c.id
   ORDER BY c.sort_order ASC
   ```
2. **Truy vấn 8 sản phẩm nổi bật (`modules/home/index.php` dòng 13-19):**
   ```sql
   SELECT p.*, c.name AS category_name, b.name AS brand_name
   FROM products p
   JOIN categories c ON c.id = p.category_id
   JOIN brands b ON b.id = p.brand_id
   WHERE p.status = 1 AND p.featured = 1
   ORDER BY p.quantity > 0 DESC, p.id DESC
   LIMIT 8
   ```
   *(Mẹo hay trong SQL: `ORDER BY p.quantity > 0 DESC` giúp ưu tiên đẩy các sản phẩm còn hàng lên trước các sản phẩm hết hàng).*
3. **Truy vấn thống kê tổng quan (`modules/home/index.php` dòng 22-27):**
   ```sql
   SELECT
       (SELECT COUNT(*) FROM products WHERE status = 1) AS total_products,
       (SELECT COUNT(*) FROM brands) AS total_brands,
       (SELECT COALESCE(SUM(quantity), 0) FROM products WHERE status = 1) AS total_units,
       (SELECT COUNT(*) FROM products WHERE status = 1 AND quantity > 0) AS in_stock_models
   ```

### F. Kết luận chức năng
- **Loại xử lý:** Kết hợp Render HTML truyền thống (mở trang, xóa lịch sử xem) và AJAX (nút thêm/bỏ so sánh trên từng thẻ sản phẩm).

---

## TRANG 2: TRANG DANH MỤC SẢN PHẨM (`?module=catalog&action=list`)

### A. Tổng quan trang
- **Nhiệm vụ:** Hiển thị danh sách toàn bộ sản phẩm đang kinh doanh (`status = 1`) với bộ lọc đa tiêu chí ở cột trái (Từ khóa, Danh mục, Nhiều thương hiệu, Khoảng giá từ – đến, Chỉ hiện còn hàng, Thứ tự sắp xếp) và lưới sản phẩm có phân trang ở cột phải.
- **Người dùng được phép truy cập:** Tất cả người dùng (Công khai).
- **URL truy cập:** `http://localhost/camera-store/?module=catalog&action=list`.
- **File PHP chịu trách nhiệm chính:** [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php) (93 dòng).
- **Các file PHP, JS, CSS và template liên quan:**
  - [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/product_grid.php`](file:///c:/xampp/htdocs/camera-store/templates/product_grid.php), [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php)
  - [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php) (hàm `buildProductFilterQuery`, `paginateQuery`, `renderPagination`)
  - [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js) (hàm `submitCatalogAjax`), [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js)
  - Endpoint đối ứng AJAX: [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php) (22 dòng).
- **Dữ liệu lấy từ bảng MySQL nào:** `categories`, `brands`, `products`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Form bộ lọc `#catalog-filter-form` (`modules/catalog/list.php` dòng 24-79):**
   - 2 input ẩn: `name="module" value="catalog"`, `name="action" value="list"`.
   - **Link `Xóa lọc` (`dòng 29`):** `<a href="?module=catalog&action=list" class="small text-secondary text-decoration-none">Xóa lọc</a>`.
   - **Ô nhập Từ khóa (`dòng 34`):** `<input type="text" name="q" class="form-control form-control-sm" placeholder="Tên máy, SKU...">`.
   - **Dropdown Danh mục (`dòng 39-45`):** `<select name="category" class="form-select form-select-sm js-auto-filter">`.
   - **Khối Checkbox Thương hiệu (`dòng 49-59`):** Danh sách `<input class="form-check-input js-auto-filter" type="checkbox" name="brand[]" value="<?= (int)$b['id'] ?>">`.
   - **2 Ô nhập Khoảng giá VNĐ (`dòng 63-66`):** `<input type="number" name="min_price">` và `<input type="number" name="max_price">`.
   - **Checkbox `Chỉ hiện sản phẩm còn hàng` (`dòng 70-73`):** `<input class="form-check-input js-auto-filter" type="checkbox" name="in_stock" value="1" id="inStockCheck">`.
   - **Nút submit `Áp dụng bộ lọc` (`dòng 75-77`):** `<button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Áp dụng bộ lọc</button>`.
2. **Thanh tiêu đề kết quả & Dropdown Sắp xếp (`modules/catalog/list.php` dòng 83-94):**
   - Bộ đếm số lượng: `<span id="catalog-total-count" class="fw-bold text-body"><?= (int)$pagination['total'] ?></span>`.
   - Dropdown Sắp xếp: `<select name="sort" form="catalog-filter-form" class="form-select form-select-sm w-auto js-auto-filter">` với 5 tùy chọn (`featured`, `newest`, `price_asc`, `price_desc`, `name_asc`).
3. **Khung chứa lưới sản phẩm `#catalog-grid-container` (`modules/catalog/list.php` dòng 96-98 nạp `templates/product_grid.php`):**
   - Danh sách các thẻ sản phẩm (`templates/product_card.php`), mỗi thẻ có nút `Chi tiết` và nút `So sánh` (`.js-compare-toggle`).
   - Nếu không có sản phẩm khớp bộ lọc (`templates/product_grid.php` dòng 2-8): hiển thị nút `<a href="?module=catalog&action=list" class="btn btn-sm btn-outline-primary">Xóa bộ lọc</a>`.
   - **Thanh phân trang (`templates/product_grid.php` dòng 25-36):** Các nút chuyển trang `«`, `1`, `2`, `...`, `»` nằm trong `<div class="mt-4 js-catalog-pagination">`.

### C. Phân tích từng nút chức năng

#### Nút 2.1: Nút `Áp dụng bộ lọc`, sự kiện đổi Dropdown/Checkbox `.js-auto-filter` và gõ phím trong ô Tìm kiếm `q`
1. **Nút nằm ở file nào?** [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php#L24-L94).
2. **Nằm ở đoạn HTML nào?** Trong `<form id="catalog-filter-form">` (dòng 24–79) và `<select name="sort" form="catalog-filter-form">` (dòng 87–93).
3. **Có những thuộc tính gì?**
   - Form có `id="catalog-filter-form" method="GET" action="index.php"`.
   - Các dropdown/checkbox có class `.js-auto-filter`.
   - Nút bấm có `type="submit" class="btn btn-primary btn-sm w-100"`.
4. **Khi click / thao tác, sự kiện nào được kích hoạt?**
   - Khi bấm nút `Áp dụng bộ lọc`: kích hoạt sự kiện `submit` trên `#catalog-filter-form` (`js/catalog.js` dòng 59–62 chặn reload bằng `e.preventDefault()`).
   - Khi tích checkbox thương hiệu, checkbox "Chỉ hiện còn hàng", đổi dropdown Danh mục hoặc Sắp xếp: kích hoạt sự kiện `change` trên `.js-auto-filter` (`js/catalog.js` dòng 65–67).
   - Khi gõ vào ô `input[name="q"]`: kích hoạt sự kiện `input` có debounce 350ms (`js/catalog.js` dòng 70–75).
5. **Sử dụng JavaScript hay submit form trực tiếp?** **Sử dụng AJAX (`fetch`) làm cơ chế chính**, đồng thời hỗ trợ **Progressive Enhancement** (nếu tắt JS thì form tự submit GET truyền thống vẫn chạy đúng 100%).
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Hàm `async function submitCatalogAjax(page = 1)` trong [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L44-L57).
7. **Nếu sử dụng AJAX, gọi đến URL nào?**
   - Hàm `submitCatalogAjax` gom toàn bộ dữ liệu của `#catalog-filter-form` bằng `new FormData(filterForm)`, đổi `module=api` và `action=products`, rồi gọi `callApi('index.php?module=api&action=products&category=...&q=...&page=1')`.
   - Đồng thời cập nhật thanh địa chỉ trình duyệt bằng `window.history.replaceState({}, '', 'index.php?module=catalog&action=list&...')` để người dùng F5 hay copy link đều giữ nguyên bộ lọc.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Nếu trình duyệt tắt JS, form gửi HTTP GET tới `index.php?module=catalog&action=list&...`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) điều hướng tới [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php).
10. **File đó xử lý những điều kiện gì?**
    - Gọi `buildProductFilterQuery($_GET)` (trong `includes/functions.php` dòng 177–246) để kiểm tra các điều kiện lọc: `status = 1`, `category_id`, `brand_id IN (...)`, `q LIKE ...`, `price >= min_price`, `price <= max_price`, `quantity > 0`, và mệnh đề `ORDER BY`.
    - Gọi `paginateQuery()` để lấy tối đa `ITEMS_PER_PAGE` (9 sản phẩm/trang).
    - Dùng Output Buffering (`ob_start()` -> `require templates/product_grid.php` -> `$html = ob_get_clean()`) để chụp toàn bộ HTML lưới sản phẩm vào biến chuỗi `$html`.
11. **Có gọi hàm trong `includes/` không?** Gọi `buildProductFilterQuery()`, `paginateQuery()`, `renderPagination()`, `jsonResponse()` trong `includes/functions.php`.
12. **Có truy vấn MySQL không?** Có (1 câu `SELECT COUNT(*)` và 1 câu `SELECT p.*, c.name, b.name ... LIMIT 9 OFFSET ...`).
13. **Truy vấn bảng nào?** `products`, `categories`, `brands`.
14. **Sau khi xử lý xong, Backend trả về gì?** Chuỗi JSON: `{"ok": true, "total": N, "page": 1, "total_pages": M, "html": "<div class=\"row g-4\">...</div>"}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?**
    - Trong `js/catalog.js` (dòng 52–55): gán `gridBox.innerHTML = res.html`, cập nhật số đếm `countSpan.textContent = res.total`, và bỏ hiệu ứng mờ `gridBox.style.opacity = '1'`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Lưới sản phẩm và tổng số thiết bị tìm thấy được làm mới mượt mà ngay lập tức mà không cần tải lại trang.

#### Nút 2.2: Các nút Phân trang (`«`, `1`, `2`, `...`, `»`) trong `.js-catalog-pagination`
1. **Nút nằm ở file nào?** Sinh bởi hàm `renderPagination()` trong [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L133-L172), được gọi tại [`templates/product_grid.php`](file:///c:/xampp/htdocs/camera-store/templates/product_grid.php#L34).
2. **Nằm ở đoạn HTML nào?** Bên trong `<div class="mt-4 js-catalog-pagination"><nav><ul class="pagination">`.
3. **Có những thuộc tính gì?** Thẻ `<a class="page-link" href="?module=catalog&action=list&...&page=2">`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `click` được bắt bởi `gridBox.addEventListener('click', ...)` trong [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L78-L86).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **AJAX** (chặn `e.preventDefault()`, bóc tách tham số `page` từ `link.href` bằng `new URL(link.href)` rồi gọi `submitCatalogAjax(page)`).
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** `submitCatalogAjax(page)` trong `js/catalog.js`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=products&...&page=N`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Nếu tắt JS, thẻ `<a>` điều hướng GET bình thường tới `?module=catalog&action=list&...&page=N`.
9. **Backend tiếp nhận ở file nào?** [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php).
10. **File đó xử lý những điều kiện gì?** Tính `$offset = ($page - 1) * 9` và lấy 9 sản phẩm của trang `$page`.
11. **Có gọi hàm trong `includes/` không?** `buildProductFilterQuery()`, `paginateQuery()`, `jsonResponse()`.
12. **Có truy vấn MySQL không?** Có.
13. **Truy vấn bảng nào?** `products`, `categories`, `brands`.
14. **Sau khi xử lý xong, Backend trả về gì?** JSON chứa HTML của trang thứ `N`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Thay thế `gridBox.innerHTML = res.html` và tự động cuộn mượt lên đầu danh sách bằng `gridBox.scrollIntoView({ behavior: 'smooth', block: 'start' })` (`js/catalog.js` dòng 85).
16. **Người dùng cuối cùng nhìn thấy điều gì?** Trang danh sách chuyển sang trang số `N` mượt mà và cuộn lên đầu lưới sản phẩm.

### D. Truy vết luồng thực thi từ FE đến BE (Lọc và Phân trang AJAX)
```text
Người dùng chọn Danh mục / Thương hiệu / Sắp xếp hoặc bấm "Áp dụng bộ lọc"
        |
        v
File giao diện: modules/catalog/list.php (#catalog-filter-form)
        |
        v
JavaScript: js/catalog.js -> hàm submitCatalogAjax(page) (Dòng 44-57)
  1. Thu thập FormData từ #catalog-filter-form
  2. Cập nhật URL trên thanh địa chỉ bằng history.replaceState()
  3. Gọi callApi('index.php?module=api&action=products&...')
        |
        v
Backend Router: index.php -> modules/api/products.php
        |
        v
includes/functions.php:
  - buildProductFilterQuery($_GET) -> tạo SQL động + mảng $params
  - paginateQuery($sql, $countSql, $params, $page, 9) -> truy vấn MySQL
        |
        v
templates/product_grid.php (chạy trong ob_start() ... ob_get_clean())
        |
        v
Trả JSON {ok: true, total, html} -> js/catalog.js gán gridBox.innerHTML = res.html
```

### E. Phân tích Database
- Hàm `buildProductFilterQuery(array $filters)` (`includes/functions.php` dòng 177–246) ghép nối điều kiện động sử dụng **Named Placeholders** (`:cat_id`, `:brand_0`, `:kw1`, `:min_price`, `:max_price`) truyền vào `PDOStatement::execute($params)` giúp chống SQL Injection tuyệt đối ngay cả khi lọc nhiều checkbox thương hiệu cùng lúc.

### F. Kết luận chức năng
- **Loại xử lý:** **Dùng AJAX** (`fetch` kết hợp `history.replaceState` và `ob_start()`), đồng thời tương thích ngược 100% với Non-AJAX.
- *(Lưu ý nhỏ trong code thực tế: Ở dòng 51 của `modules/catalog/list.php`, thẻ `<div class="border shadow-sm rounded p-2 bg-dark">` vẫn còn giữ class `bg-dark` khiến khung cuộn thương hiệu có nền tối trên giao diện sáng).*

---

## TRANG 3: TRANG CHI TIẾT SẢN PHẨM (`?module=catalog&action=detail&slug=...`)

### A. Tổng quan trang
- **Nhiệm vụ:** Hiển thị đầy đủ thông tin của một thiết bị: Hình ảnh lớn, Thương hiệu, Danh mục, Tên máy, Mã SKU, Trạng thái tồn kho (Còn X sản phẩm / Sắp hết hàng / Tạm hết hàng), Giá niêm yết, Mô tả ngắn, Bảng thông số kỹ thuật (`specs_json`), Bài đánh giá chi tiết (`description`), và 4 Sản phẩm cùng danh mục ở cuối trang. Đồng thời tự động lưu ID sản phẩm vào `$_SESSION['recently_viewed']`.
- **Người dùng được phép truy cập:** Tất cả người dùng (Công khai). Nếu sản phẩm có `status = 0` (đang ẩn), chỉ Quản trị viên (`isAdmin()`) mới xem được; khách thường truy cập sẽ bị chuyển hướng về trang danh mục kèm thông báo lỗi.
- **URL truy cập:** `http://localhost/camera-store/?module=catalog&action=detail&slug=sony-alpha-a7-iv-body` (hoặc truyền `&id=1`).
- **File PHP chịu trách nhiệm chính:** [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php) (133 dòng).
- **Các file PHP, JS, CSS và template liên quan:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js).
- **Dữ liệu lấy từ bảng MySQL nào:** `products`, `categories`, `brands`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Thanh điều hướng Breadcrumb (`modules/catalog/detail.php` dòng 37-43):**
   - Link `Trang chủ` (`index.php`)
   - Link `Danh mục` (`?module=catalog&action=list`)
   - Link tên danh mục của sản phẩm (`?module=catalog&action=list&category=ID`)
2. **Nút `Thêm vào so sánh` / `Đã trong DS so sánh` (`dòng 77-81`):**
   - `<button type="button" class="btn js-compare-toggle ..." data-id="<?= (int)$product['id'] ?>">`
3. **Nút `Xem bảng so sánh` (`dòng 82-84`):**
   - `<a href="?module=compare&action=index" class="btn btn-outline-secondary">Xem bảng so sánh</a>`
4. **Nút `Sửa sản phẩm (Admin)` (`dòng 85-89`, chỉ hiện khi `isAdmin()`):**
   - `<a href="?module=products&action=form&id=<?= (int)$product['id'] ?>" class="btn btn-outline-primary">Sửa sản phẩm (Admin)</a>`
5. **Bảng Thông số kỹ thuật (`dòng 99-111`):** Render từ cột JSON `specs_json` đã giải mã bằng `parseSpecsJson()`.
6. **Lưới 4 Sản phẩm cùng danh mục (`dòng 122-131`):** Tái sử dụng `templates/product_card.php`.

### C. Phân tích từng nút chức năng

#### Nút 3.1: Nút `Thêm vào so sánh` / `Đã trong DS so sánh` trên trang chi tiết (`.js-compare-toggle`)
1. **Nút nằm ở file nào?** [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php#L77-L81).
2. **Nằm ở đoạn HTML nào?** Dòng 77–81 dưới khối mô tả ngắn của sản phẩm.
3. **Có những thuộc tính gì?** `type="button" class="btn <?= $inCompare ? 'btn-primary' : 'btn-outline-primary' ?> js-compare-toggle" data-id="<?= (int)$product['id'] ?>"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `click` ủy quyền trên `.js-compare-toggle` trong `js/catalog.js` (dòng 5–39).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **AJAX (`fetch`)**.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** `callApi('index.php?module=api&action=compare', { method: 'POST', body: formData })`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=compare`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** (Dùng AJAX).
9. **Backend tiếp nhận ở file nào?** [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php).
10. **File đó xử lý những điều kiện gì?** Thêm hoặc xóa ID sản phẩm khỏi `$_SESSION['compare_ids']` (tối đa 4 sản phẩm).
11. **Có gọi hàm trong `includes/` không?** `dbFetchOne()`, `jsonResponse()`.
12. **Có truy vấn MySQL không?** Có (`SELECT id, name FROM products WHERE id = ? AND status = 1`).
13. **Truy vấn bảng nào?** `products`.
14. **Sau khi xử lý xong, Backend trả về gì?** JSON `{"ok": true, "added": ..., "count": ..., "message": ...}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** `js/catalog.js` đổi class nút và cập nhật badge `#compare-count-badge`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Nút đổi trạng thái và hiện thông báo góc phải màn hình.

#### Nút 3.2: Nút `Sửa sản phẩm (Admin)`
- Là thẻ `<a href="?module=products&action=form&id=...">` chỉ hiển thị khi `isAdmin() === true`, dẫn thẳng Quản trị viên sang Trang sửa sản phẩm tương ứng.

### D. Truy vết luồng thực thi từ FE đến BE (Mở chi tiết sản phẩm & Ghi nhận lịch sử xem)
```text
Người dùng click vào tên/ảnh sản phẩm (?module=catalog&action=detail&slug=...)
        |
        v
index.php -> require modules/catalog/detail.php
        |
        v
modules/catalog/detail.php:
  1. Tìm sản phẩm theo slug (hoặc id) trong bảng products JOIN categories, brands
  2. Nếu không tồn tại hoặc (status == 0 và không phải Admin):
     -> setFlash('error', 'Không tìm thấy sản phẩm...') -> redirect('?module=catalog&action=list')
  3. Lưu lịch sử vừa xem vào Session (Dòng 24-28):
     - Loại bỏ ID trùng bằng array_diff($_SESSION['recently_viewed'], [$id])
     - Đẩy ID sản phẩm hiện tại lên đầu mảng bằng array_unshift()
     - Giữ tối đa 8 sản phẩm gần nhất bằng array_slice(..., 0, 8)
  4. Giải mã JSON thông số kỹ thuật: $specs = parseSpecsJson($product['specs_json'])
  5. Truy vấn 4 sản phẩm liên quan cùng category_id (WHERE p.id != ? AND p.status = 1 LIMIT 4)
        |
        v
Render HTML chi tiết thiết bị ra trình duyệt
```

### E. Phân tích Database
- Câu lệnh lấy chi tiết thiết bị (`modules/catalog/detail.php` dòng 9–17):
  ```sql
  SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name
  FROM products p
  JOIN categories c ON c.id = p.category_id
  JOIN brands b ON b.id = p.brand_id
  WHERE p.slug = ?
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Mở trang bằng GET truyền thống; nút Thêm vào so sánh xử lý bằng AJAX.

---

## TRANG 4: TRANG SO SÁNH SẢN PHẨM (`?module=compare&action=index`)

### A. Tổng quan trang
- **Nhiệm vụ:** Đặt tối đa 4 thiết bị trong `$_SESSION['compare_ids']` cạnh nhau trên một bảng đối chiếu trực quan theo từng hàng: Hình ảnh & Tên máy, Mã SKU, Thương hiệu, Danh mục, Giá niêm yết, Tồn kho và toàn bộ các khóa thông số kỹ thuật (`specs_json`) được hợp nhất tự động từ các sản phẩm đang so sánh.
- **Người dùng được phép truy cập:** Tất cả người dùng (Công khai).
- **URL truy cập:** `http://localhost/camera-store/?module=compare&action=index`.
- **File PHP chịu trách nhiệm chính:** [`modules/compare/index.php`](file:///c:/xampp/htdocs/camera-store/modules/compare/index.php) (88 dòng).
- **Các file PHP, JS, CSS và template liên quan:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js), [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php).
- **Dữ liệu lấy từ bảng MySQL nào:** `products`, `categories`, `brands`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Nút `Xóa tất cả` (`modules/compare/index.php` dòng 36-38, chỉ hiện khi có sản phẩm):**
   - `<button type="button" id="btn-clear-compare" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Xóa tất cả</button>`
2. **Nút `+ Thêm thiết bị` (`dòng 40-42`):**
   - `<a href="?module=catalog&action=list" class="btn btn-sm btn-outline-primary">+ Thêm thiết bị</a>`
3. **Nút `Khám phá danh mục thiết bị` (`dòng 50`, hiện khi danh sách so sánh trống):**
   - `<a href="?module=catalog&action=list" class="btn btn-primary">Khám phá danh mục thiết bị</a>`
4. **Nút xóa từng sản phẩm `Bỏ khỏi so sánh` trên đầu mỗi cột (`dòng 60-62`):**
   - `<button type="button" class="btn btn-sm btn-link text-danger float-end p-0 js-compare-remove" data-id="<?= (int)$p['id'] ?>" title="Bỏ khỏi so sánh"><i class="bi bi-x-lg"></i></button>`
5. **Link tên sản phẩm trong bảng (`dòng 65-67`):** Dẫn về trang chi tiết sản phẩm `?module=catalog&action=detail&slug=...`.

### C. Phân tích từng nút chức năng

#### Nút 4.1: Nút xóa từng sản phẩm khỏi bảng so sánh (`.js-compare-remove`)
1. **Nút nằm ở file nào?** [`modules/compare/index.php`](file:///c:/xampp/htdocs/camera-store/modules/compare/index.php#L60-L62).
2. **Nằm ở đoạn HTML nào?** Dòng 60–62 ở góc trên bên phải mỗi ô tiêu đề cột `<th>` của bảng so sánh.
3. **Có những thuộc tính gì?** `type="button" class="btn btn-sm btn-link text-danger float-end p-0 js-compare-remove" data-id="<?= (int)$p['id'] ?>"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `click` được bắt bởi `document.addEventListener('click', ...)` trong [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L92-L102).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **AJAX (`fetch`)** gửi lệnh xóa về Backend, sau đó gọi `window.location.reload()` để vẽ lại bảng.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** `callApi('index.php?module=api&action=compare', { method: 'POST', body: formData })`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=compare` với POST data `id=<product_id>&op=remove`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** (Dùng AJAX).
9. **Backend tiếp nhận ở file nào?** [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php#L20-L22).
10. **File đó xử lý những điều kiện gì?** Nhánh `if ($op === 'remove')`: lọc bỏ `$id` khỏi mảng `$_SESSION['compare_ids']` bằng `array_filter()` và trả kết quả JSON.
11. **Có gọi hàm trong `includes/` không?** `jsonResponse()`.
12. **Có truy vấn MySQL không?** Không cần truy vấn MySQL khi `op === 'remove'`.
13. **Truy vấn bảng nào?** Không.
14. **Sau khi xử lý xong, Backend trả về gì?** JSON `{"ok": true, "added": false, "count": N, "ids": [...], "message": "Đã xóa sản phẩm khỏi danh sách so sánh."}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Nhận `res.ok === true`, `js/catalog.js` gọi `window.location.reload()` để tải lại bảng so sánh đã bớt đi cột sản phẩm vừa xóa.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Cột sản phẩm đó biến mất khỏi bảng đối chiếu thông số.

#### Nút 4.2: Nút `Xóa tất cả` (`#btn-clear-compare`)
1. **Nút nằm ở file nào?** [`modules/compare/index.php`](file:///c:/xampp/htdocs/camera-store/modules/compare/index.php#L36-L38).
2. **Nằm ở đoạn HTML nào?** Dòng 36–38 ở góc trên bên phải tiêu đề trang so sánh.
3. **Có những thuộc tính gì?** `type="button" id="btn-clear-compare" class="btn btn-sm btn-outline-danger"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `click` gắn vào `#btn-clear-compare` trong [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L105-L113).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **AJAX (`fetch`)** kèm `window.location.reload()`.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** `callApi('index.php?module=api&action=compare', { method: 'POST', body: formData })` với `op=clear`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=compare`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** (Dùng AJAX).
9. **Backend tiếp nhận ở file nào?** [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php#L14-L18).
10. **File đó xử lý những điều kiện gì?** Nhánh `if ($op === 'clear')`: gán `$_SESSION['compare_ids'] = []` và trả JSON.
11. **Có gọi hàm trong `includes/` không?** `jsonResponse()`.
12. **Có truy vấn MySQL không?** Không.
13. **Truy vấn bảng nào?** Không.
14. **Sau khi xử lý xong, Backend trả về gì?** JSON `{"ok": true, "count": 0, "ids": [], "message": "Đã xóa danh sách so sánh."}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Gọi `window.location.reload()`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Bảng so sánh trống và hiện thông báo `"Bạn chưa chọn thiết bị nào để so sánh"` kèm nút `Khám phá danh mục thiết bị`.

### D. Truy vết luồng thực thi từ FE đến BE (Trang so sánh)
```text
[1] Khi mở trang ?module=compare&action=index:
modules/compare/index.php đọc $_SESSION['compare_ids'] (tối đa 4 ID)
        |
        v
Truy vấn SELECT p.*, c.name, b.name FROM products WHERE p.id IN (...) AND p.status = 1
        |
        v
Giải mã specs_json của từng máy -> Hợp nhất tất cả tên thông số vào mảng $allSpecKeys
        |
        v
Vẽ bảng đối chiếu ngang (Mỗi máy 1 cột, mỗi thông số 1 dòng)

[2] Khi bấm nút "Bỏ khỏi so sánh" (.js-compare-remove) hoặc "Xóa tất cả" (#btn-clear-compare):
js/catalog.js (Dòng 92-113) -> callApi('index.php?module=api&action=compare', POST {op: 'remove' | 'clear'})
        |
        v
modules/api/compare.php cập nhật $_SESSION['compare_ids'] -> trả JSON {ok: true}
        |
        v
js/catalog.js gọi window.location.reload() cập nhật lại bảng
```

### E. Phân tích Database
- Truy vấn lấy danh sách sản phẩm so sánh (`modules/compare/index.php` dòng 10–17):
  ```sql
  SELECT p.*, c.name AS category_name, b.name AS brand_name
  FROM products p
  JOIN categories c ON c.id = p.category_id
  JOIN brands b ON b.id = p.brand_id
  WHERE p.id IN (?, ?, ...) AND p.status = 1
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Kết hợp Server-side Rendering khi mở bảng và AJAX POST khi xóa từng mục hoặc xóa tất cả.

---

## TRANG 5: TRANG ĐĂNG NHẬP QUẢN TRỊ (`?module=auth&action=login`)

### A. Tổng quan trang
- **Nhiệm vụ:** Xác thực tài khoản Quản trị viên để cấp quyền truy cập vào các phân hệ quản lý kho (`products`, `categories`, `brands`, `suppliers`, `receipts`, `stock`, `api/sku_check`, `api/quick_edit`).
- **Người dùng được phép truy cập:** Khách chưa đăng nhập (nếu đã đăng nhập mà vào lại URL này thì dòng 4–6 của `login.php` tự động chuyển hướng sang `?module=products&action=list`).
- **URL truy cập:** `http://localhost/camera-store/?module=auth&action=login`.
- **File PHP chịu trách nhiệm chính:** [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php) (63 dòng).
- **Các file PHP, JS, CSS và template liên quan:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php), [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php).
- **Dữ liệu lấy từ bảng MySQL nào:** Bảng `users`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Khối báo lỗi đăng nhập (`modules/auth/login.php` dòng 40-42, chỉ hiện khi `$error !== ''`):**
   - `<div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?= e($error) ?></div>`
2. **Form đăng nhập (`dòng 44-59`):** `<form method="POST" action="?module=auth&action=login">`
   - Ô ẩn `_csrf_token` sinh bởi `csrfField()` (dòng 45).
   - **Ô nhập Tên đăng nhập (`dòng 48`):** `<input type="text" name="username" class="form-control" value="<?= e($_POST['username'] ?? '') ?>" required autofocus>`.
   - **Ô nhập Mật khẩu (`dòng 52`):** `<input type="password" name="password" class="form-control" required>`.
   - **Nút submit `Đăng nhập` (`dòng 54-56`):** `<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Đăng nhập</button>`.

### C. Phân tích từng nút chức năng

#### Nút 5.1: Nút `Đăng nhập` (`<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">`)
1. **Nút nằm ở file nào?** [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php#L54-L56).
2. **Nằm ở đoạn HTML nào?** Dòng 54–56 bên trong `<form method="POST" action="?module=auth&action=login">`.
3. **Có những thuộc tính gì?** `type="submit" class="btn btn-primary w-100 py-2 fw-semibold"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` form POST.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form POST trực tiếp (Không dùng AJAX).
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST Request tới `?module=auth&action=login` kèm body `_csrf_token`, `username`, `password`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) kiểm tra `csrfCheck(false)` rồi nạp [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php).
10. **File đó xử lý những điều kiện gì?**
    - Kiểm tra `if ($_SERVER['REQUEST_METHOD'] === 'POST')` (dòng 9).
    - Nếu `$username === '' || $password === ''` -> gán `$error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.'` (dòng 13–14).
    - Nếu đã nhập đủ -> truy vấn tìm user trong bảng `users` theo `username`.
    - Kiểm tra `if ($user && password_verify($password, $user['password_hash']))` (dòng 20):
      - Nếu đúng mật khẩu: gọi `session_regenerate_id(true)` để chống tấn công Session Fixation, lưu `$_SESSION['user_id']`, `$_SESSION['username']`, `$_SESSION['full_name']`, `$_SESSION['role']`, gọi `setFlash('success', ...)` và `redirect('?module=products&action=list')`.
      - Nếu sai tài khoản hoặc mật khẩu: gán `$error = 'Tên đăng nhập hoặc mật khẩu không chính xác.'` (dòng 29).
11. **Có gọi hàm trong `includes/` không?** Gọi `isAdmin()`, `csrfField()`, `dbFetchOne()`, `setFlash()`, `redirect()`, `e()`.
12. **Có truy vấn MySQL không?** Có, 1 câu `SELECT` trên bảng `users`.
13. **Truy vấn bảng nào?** Bảng `users`.
14. **Sau khi xử lý xong, Backend trả về gì?**
    - Nếu đăng nhập thành công: HTTP 302 Redirect sang `?module=products&action=list`.
    - Nếu đăng nhập thất bại: Render lại HTML trang đăng nhập kèm thông báo `$error` và giữ lại `username` đã nhập.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Chuyển sang trang Quản lý sản phẩm kèm Flash Message chào mừng hoặc hiển thị khung báo lỗi màu đỏ ngay trên form.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Giao diện Quản lý sản phẩm kho (nếu đúng mật khẩu) hoặc thông báo lỗi (nếu sai).

### D. Truy vết luồng thực thi từ FE đến BE (Đăng nhập)
```text
Người dùng nhập username, password và click nút "Đăng nhập"
        |
        v
modules/auth/login.php (HTML Form POST -> ?module=auth&action=login)
        |
        v
index.php (Dòng 38-39): Kiểm tra csrfCheck(false) -> nạp modules/auth/login.php
        |
        v
modules/auth/login.php (Dòng 9-31):
  - dbFetchOne('SELECT * FROM users WHERE username = ?', [$username])
  - password_verify($password, $user['password_hash'])
        |
        +---> [ĐÚNG] -> session_regenerate_id(true)
        |            -> Lưu $_SESSION['user_id', 'username', 'full_name', 'role']
        |            -> setFlash('success', ...)
        |            -> redirect('?module=products&action=list')
        |
        +---> [SAI]  -> Gán $error = 'Tên đăng nhập hoặc mật khẩu không chính xác.'
                     -> Render lại form đăng nhập kèm thông báo lỗi
```

### E. Phân tích Database
- Truy vấn xác thực (`modules/auth/login.php` dòng 16–19):
  ```sql
  SELECT id, username, password_hash, full_name, role
  FROM users
  WHERE username = ?
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Form POST truyền thống (Không AJAX), áp dụng chuẩn băm mật khẩu `bcrypt` (`password_verify`) và đổi Session ID (`session_regenerate_id(true)`) ngay khi xác thực thành công.

---

## TRANG 6: TRANG QUẢN LÝ SẢN PHẨM (`?module=products&action=list`) & CÁC ACTION ĐI KÈM (`adjust`, `delete`, `export`)

### A. Tổng quan trang
- **Nhiệm vụ:** Trung tâm quản trị danh mục hàng hóa và tồn kho của Admin. Cho phép tìm kiếm/lọc sản phẩm (cả sản phẩm đang bán lẫn đang ẩn), xuất danh sách ra file Excel CSV, sửa nhanh giá & trạng thái hiển thị ngay trên bảng bằng AJAX, điều chỉnh kiểm kê tồn kho qua Modal, chuyển sang trang Thêm/Sửa sản phẩm, hoặc xóa sản phẩm (nếu chưa phát sinh lịch sử kho).
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=products&action=list`.
- **File PHP chịu trách nhiệm chính:**
  - [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) (149 dòng - giao diện danh sách & bộ lọc)
  - [`modules/products/adjust.php`](file:///c:/xampp/htdocs/camera-store/modules/products/adjust.php) (41 dòng - xử lý form Modal điều chỉnh tồn kho)
  - [`modules/products/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/products/delete.php) (46 dòng - xử lý xóa sản phẩm)
  - [`modules/products/export.php`](file:///c:/xampp/htdocs/camera-store/modules/products/export.php) (34 dòng - xuất file CSV tồn kho)
  - [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php) (39 dòng - API lưu nhanh giá và trạng thái trên dòng)
- **Các file PHP, JS, CSS và template liên quan:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php), [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js), [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js).
- **Dữ liệu lấy từ bảng MySQL nào:** `products`, `categories`, `brands`, `stock_logs`, `stock_receipt_items`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Nút `Nhập kho (Phiếu nhập)` (`modules/products/list.php` dòng 41-43):**
   - `<a href="?module=receipts&action=add" class="btn btn-sm btn-outline-success"><i class="bi bi-box-arrow-in-down me-1"></i>Nhập kho (Phiếu nhập)</a>`
2. **Nút `Xuất CSV tồn kho` (`dòng 44-46`):**
   - `<a href="?module=products&action=export" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất CSV tồn kho</a>`
3. **Nút `Thêm sản phẩm mới` (`dòng 47-49`):**
   - `<a href="?module=products&action=form" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm mới</a>`
4. **Form Bộ lọc sản phẩm Admin (`dòng 52-77`):** `<form method="GET" action="index.php">`
   - 2 input ẩn: `module=products`, `action=list`.
   - Ô tìm kiếm `name="q"` (Tìm tên máy, SKU...).
   - Dropdown `name="category"` (Tất cả danh mục).
   - Dropdown `name="stock"` (`all` = Mọi trạng thái tồn, `in` = Còn hàng, `low` = Sắp hết, `out` = Hết hàng).
   - Nút submit `<button type="submit" class="btn btn-sm btn-primary flex-grow-1">Lọc</button>`.
   - Nút reset `<a href="?module=products&action=list" class="btn btn-sm btn-outline-secondary">Đặt lại</a>`.
5. **Bảng danh sách sản phẩm (`dòng 79-125`):** Trên mỗi dòng sản phẩm `$p` có:
   - **Ô nhập Giá niêm yết inline (`dòng 99-100`):** `<input type="number" class="form-control form-control-sm js-quick-price" data-id="<?= (int)$p['id'] ?>" value="<?= (float)$p['price'] ?>" min="1000" step="10000">`.
   - **Badge hiển thị tồn kho (`dòng 102`):** `stockBadge((int)$p['quantity'])`.
   - **Dropdown Trạng thái hiển thị inline (`dòng 104-107`):** `<select class="form-select form-select-sm js-quick-status" data-id="<?= (int)$p['id'] ?>">` (`1` = Đang bán, `0` = Đang ẩn).
   - **Nút Lưu nhanh AJAX trên dòng (`dòng 110-112`):** `<button type="button" class="btn btn-sm btn-outline-success js-quick-save" data-id="<?= (int)$p['id'] ?>" title="Lưu nhanh giá & trạng thái"><i class="bi bi-check2"></i></button>`.
   - **Nút mở Modal Điều chỉnh tồn kho (`dòng 113-119`):** `<button type="button" class="btn btn-sm btn-outline-warning js-open-adjust" data-id="..." data-name="..." data-sku="..." data-qty="..." title="Điều chỉnh kiểm kê tồn kho"><i class="bi bi-sliders"></i></button>`.
   - **Nút Sửa đầy đủ (`dòng 120-122`):** `<a href="?module=products&action=form&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Sửa đầy đủ"><i class="bi bi-pencil"></i></a>`.
   - **Form & Nút Xóa sản phẩm (`dòng 123-128`):** `<form method="POST" action="?module=products&action=delete" class="d-inline" onsubmit="return confirm('Xác nhận xóa sản phẩm này?');">` kèm `csrfField()`, `<input type="hidden" name="id">` và `<button type="submit" class="btn btn-sm btn-outline-danger">`.
6. **Thanh phân trang (`dòng 131`):** `renderPagination($pagination, '?module=products&action=list...')`.
7. **Modal Điều chỉnh kiểm kê tồn kho `#adjustStockModal` (`dòng 134-148`):**
   - Form `<form method="POST" action="?module=products&action=adjust">` kèm `csrfField()` và `<input type="hidden" name="product_id" id="adj-product-id">`.
   - Hiển thị tên máy `#adj-product-name`, SKU `#adj-product-sku`, tồn hiện tại `#adj-current-qty`.
   - Ô nhập Số lượng chênh lệch `<input type="number" name="delta" id="adj-delta" required placeholder="VD: +3 hoặc -2">`.
   - Ô nhập Lý do kiểm kê `<input type="text" name="note" required placeholder="VD: Kiểm kê định kỳ phát hiện lệch kho">`.
   - Nút `Hủy` (`data-bs-dismiss="modal"`) và nút `Xác nhận điều chỉnh` (`type="submit"`).

### C. Phân tích từng nút chức năng

#### Nút 6.1: Nút `Lọc` và nút `Đặt lại` trong trang Quản lý sản phẩm
1. **Nút nằm ở file nào?** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L73-L75).
2. **Nằm ở đoạn HTML nào?** Dòng 73–75 trong `<form method="GET" action="index.php">`.
3. **Có những thuộc tính gì?** Nút `Lọc` có `type="submit" class="btn btn-sm btn-primary flex-grow-1"`. Nút `Đặt lại` là `<a href="?module=products&action=list">`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` form GET truyền thống (Không dùng AJAX).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form trực tiếp bằng HTTP GET.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP GET tới `index.php?module=products&action=list&q=...&category=...&stock=...`.
9. **Backend tiếp nhận ở file nào?** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L5-L34).
10. **File đó xử lý những điều kiện gì?** Ghép mảng `$where` theo `$q` (`p.name LIKE :q1 OR p.sku LIKE :q2`), `$catId` (`p.category_id = :cat`), và `$stockFilter` (`in`: `p.quantity > 0`, `low`: `p.quantity BETWEEN 1 AND 3`, `out`: `p.quantity = 0`).
11. **Có gọi hàm trong `includes/` không?** Gọi `paginateQuery()` và `dbFetchAll()`.
12. **Có truy vấn MySQL không?** Có.
13. **Truy vấn bảng nào?** `products`, `categories`, `brands`.
14. **Sau khi xử lý xong, Backend trả về gì?** Trang HTML danh sách sản phẩm đã lọc.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Tải lại trang với bảng kết quả mới.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Bảng sản phẩm hiển thị đúng các mặt hàng khớp điều kiện lọc.

#### Nút 6.2: Nút `Xuất CSV tồn kho` (`?module=products&action=export`)
1. **Nút nằm ở file nào?** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L44-L46).
2. **Nằm ở đoạn HTML nào?** Dòng 44–46 trên thanh công cụ đầu trang.
3. **Có những thuộc tính gì?** `<a href="?module=products&action=export" class="btn btn-sm btn-outline-secondary">`.
4. **Khi click, sự kiện nào được kích hoạt?** Điều hướng GET tới `?module=products&action=export`.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Gửi HTTP GET trực tiếp.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP GET tới `index.php?module=products&action=export`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) gọi `requireAdmin(false)` rồi nạp [`modules/products/export.php`](file:///c:/xampp/htdocs/camera-store/modules/products/export.php).
10. **File đó xử lý những điều kiện gì?**
    - Truy vấn toàn bộ sản phẩm kèm tên danh mục và thương hiệu.
    - Thiết lập HTTP Header `Content-Type: text/csv; charset=utf-8` và `Content-Disposition: attachment; filename="ton_kho_progear_YYYYMMDD_HHMM.csv"`.
    - Ghi ký tự UTF-8 BOM (`\xEF\xBB\xBF`) ở dòng 20 để phần mềm Microsoft Excel đọc đúng tiếng Việt có dấu.
    - Dùng `fputcsv($out, ...)` ghi dòng tiêu đề cột và từng dòng dữ liệu sản phẩm ra luồng `php://output` rồi `exit`.
11. **Có gọi hàm trong `includes/` không?** Gọi `dbFetchAll()` (`includes/connect.php`).
12. **Có truy vấn MySQL không?** Có.
13. **Truy vấn bảng nào?** `products`, `categories`, `brands`.
14. **Sau khi xử lý xong, Backend trả về gì?** Luồng dữ liệu file `.csv` đính kèm (`attachment`).
15. **Frontend nhận kết quả và hiển thị như thế nào?** Trình duyệt tự động tải file `ton_kho_progear_....csv` về máy mà không chuyển trang.
16. **Người dùng cuối cùng nhìn thấy điều gì?** File Excel CSV tải xuống máy tính chứa đầy đủ bảng tồn kho tiếng Việt.

#### Nút 6.3: Nút `Lưu nhanh giá & trạng thái` trên dòng (`.js-quick-save`)
1. **Nút nằm ở file nào?** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L110-L112).
2. **Nằm ở đoạn HTML nào?** Dòng 110–112 ở cột Thao tác của mỗi dòng sản phẩm.
3. **Có những thuộc tính gì?** `type="button" class="btn btn-sm btn-outline-success js-quick-save" data-id="<?= (int)$p['id'] ?>"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `click` được bắt bởi `document.addEventListener('click', ...)` trong [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L41-L65).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **AJAX (`fetch`)**.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?**
   - Tìm ô `.js-quick-price[data-id="ID"]` và `.js-quick-status[data-id="ID"]` cùng dòng.
   - Đóng gói `FormData` (`id`, `price`, `status`) và gọi `await callApi('index.php?module=api&action=quick_edit', { method: 'POST', body: formData })`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=quick_edit`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** (Dùng AJAX).
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) gọi `requireAdmin(true)` và `csrfCheck(true)`, sau đó nạp [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php).
10. **File đó xử lý những điều kiện gì?**
    - Kiểm tra `$id <= 0 || $price <= 0` -> nếu sai trả lỗi 422 `'Giá bán phải lớn hơn 0.'` (dòng 12–14).
    - Kiểm tra sản phẩm tồn tại trong bảng `products` (dòng 16–19).
    - Thực thi `UPDATE products SET price = ?, status = ? WHERE id = ?` (dòng 21–24).
11. **Có gọi hàm trong `includes/` không?** `dbFetchOne()`, `dbExecute()`, `formatPrice()`, `stockBadge()`, `jsonResponse()`.
12. **Có truy vấn MySQL không?** Có (`SELECT` kiểm tra và `UPDATE products`).
13. **Truy vấn bảng nào?** Bảng `products`.
14. **Sau khi xử lý xong, Backend trả về gì?** JSON `{"ok": true, "message": "Đã cập nhật nhanh sản phẩm \"...\".", "formatted_price": "...", "badge": "<span class=\"badge ...\">...</span>"}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** `js/admin.js` cập nhật lại badge tồn kho trên dòng (nếu có) và gọi `showMessage(res.message, 'success')`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Thông báo xanh góc phải `"Đã cập nhật nhanh sản phẩm..."` ngay lập tức mà không mất vị trí cuộn trang.

#### Nút 6.4: Nút mở Modal kiểm kê (`.js-open-adjust`) và nút `Xác nhận điều chỉnh` trong `#adjustStockModal`
1. **Nút nằm ở file nào?** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L113-L119) (nút mở modal) và dòng 134–148 (form trong modal).
2. **Nằm ở đoạn HTML nào?** Cột thao tác bảng sản phẩm và khối `<div class="modal fade" id="adjustStockModal">`.
3. **Có những thuộc tính gì?**
   - Nút mở modal có `class="btn btn-sm btn-outline-warning js-open-adjust"` kèm `data-id`, `data-name`, `data-sku`, `data-qty`.
   - Form trong modal có `method="POST" action="?module=products&action=adjust"`.
4. **Khi click, sự kiện nào được kích hoạt?**
   - Bước 1 (Click `.js-open-adjust`): [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L71-L82) đọc các thuộc tính `data-*`, điền vào `#adj-product-id`, `#adj-product-name`, `#adj-product-sku`, `#adj-current-qty`, xóa trắng `#adj-delta`, rồi mở hộp thoại bằng `bootstrap.Modal.getOrCreateInstance(modalEl).show()`.
   - Bước 2 (Click `Xác nhận điều chỉnh`): Form trong modal gửi HTTP POST trực tiếp tới `?module=products&action=adjust`.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Dùng JS để đổ dữ liệu vào Modal, nhưng khi lưu thì **submit form POST trực tiếp** (Không dùng AJAX).
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Listener `.js-open-adjust` trong `js/admin.js`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST tới `?module=products&action=adjust` kèm `_csrf_token`, `product_id`, `delta`, `note`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) kiểm tra `requireAdmin(false)` và `csrfCheck(false)` rồi nạp [`modules/products/adjust.php`](file:///c:/xampp/htdocs/camera-store/modules/products/adjust.php).
10. **File đó xử lý những điều kiện gì?**
    - Kiểm tra `$productId <= 0 || $delta === 0 || $note === ''` (dòng 12–15).
    - Mở `getDB()->beginTransaction()` (dòng 18).
    - Gọi hàm `changeProductStock($productId, $delta, 'adjustment', null, $note)` (dòng 20):
      - Trong `includes/stock.php` (dòng 19–55): khóa dòng sản phẩm bằng `SELECT id, name, quantity FROM products WHERE id = ? FOR UPDATE`.
      - Tính `$after = $before + $delta`. Nếu `$after < 0` -> ném ngoại lệ `RuntimeException("Tồn kho sản phẩm không đủ...")` để chặn âm kho!
      - Cập nhật `UPDATE products SET quantity = ? WHERE id = ?`.
      - Ghi nhật ký vào bảng `stock_logs` với `change_type = 'adjustment'`, `before_qty`, `after_qty`, `note`, `created_by`.
    - Gọi `$pdo->commit()` (dòng 21). Nếu có ngoại lệ thì `$pdo->rollBack()` và báo lỗi Flash Message.
11. **Có gọi hàm trong `includes/` không?** `changeProductStock()` (`includes/stock.php`), `setFlash()`, `redirect()`.
12. **Có truy vấn MySQL không?** Có (`SELECT ... FOR UPDATE`, `UPDATE products`, `INSERT INTO stock_logs`).
13. **Truy vấn bảng nào?** `products`, `stock_logs`.
14. **Sau khi xử lý xong, Backend trả về gì?** HTTP 302 Redirect về `?module=products&action=list`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Tải lại danh sách sản phẩm với số lượng tồn kho mới và hiện Flash Message.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Số lượng tồn kho đã cập nhật và thông báo `"Đã điều chỉnh tồn kho (+X): Tồn mới = Y"`.

#### Nút 6.5: Nút `Xóa sản phẩm` (`?module=products&action=delete`)
1. **Nút nằm ở file nào?** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L123-L128).
2. **Nằm ở đoạn HTML nào?** Dòng 123–128 trong `<form method="POST" action="?module=products&action=delete">`.
3. **Có những thuộc tính gì?** Form có `onsubmit="return confirm('Xác nhận xóa sản phẩm này?');"`. Nút có `type="submit" class="btn btn-sm btn-outline-danger"`.
4. **Khi click, sự kiện nào được kích hoạt?** Hộp thoại `confirm()` của trình duyệt; nếu bấm OK thì submit form POST.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form POST trực tiếp.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** `confirm()`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST tới `?module=products&action=delete` kèm `_csrf_token` và `id`.
9. **Backend tiếp nhận ở file nào?** [`modules/products/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/products/delete.php).
10. **File đó xử lý những điều kiện gì?**
    - Kiểm tra sản phẩm có tồn tại trong `products` không (dòng 11–15).
    - Kiểm tra ràng buộc toàn vẹn lịch sử kho: đếm số dòng trong `stock_logs` (`$hasLogs`) và `stock_receipt_items` (`$hasReceipt`) của sản phẩm đó (dòng 18–23).
    - **Nếu `$hasLogs > 0 || $hasReceipt > 0`:** Không cho phép xóa vật lý! Thay vào đó tự động chuyển `UPDATE products SET status = 0 WHERE id = ?` (ẩn sản phẩm) và báo Flash Message `'Sản phẩm đã có lịch sử phiếu nhập/biến động kho nên không thể xóa vĩnh viễn. Hệ thống đã chuyển sang trạng thái "Đang ẩn".'` (dòng 24–28).
    - **Nếu chưa có lịch sử kho:** Xóa file ảnh upload trong `uploads/products/` (nếu có) và thực thi `DELETE FROM products WHERE id = ?` (dòng 31–38).
11. **Có gọi hàm trong `includes/` không?** `dbFetchOne()`, `dbExecute()`, `setFlash()`, `redirect()`.
12. **Có truy vấn MySQL không?** Có (`SELECT`, `UPDATE` hoặc `DELETE`).
13. **Truy vấn bảng nào?** `products`, `stock_logs`, `stock_receipt_items`.
14. **Sau khi xử lý xong, Backend trả về gì?** HTTP 302 Redirect về `?module=products&action=list`.
15. **Frontend nhận kết quả và hiển thị như thế nào?** Tải lại danh sách sản phẩm kèm thông báo kết quả.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Sản phẩm bị xóa hoàn toàn hoặc được chuyển sang trạng thái "Đang ẩn" để bảo toàn sổ cái kiểm toán kho.

### D. Truy vết luồng thực thi từ FE đến BE (Điều chỉnh tồn kho & Sửa nhanh AJAX)
```text
[1] Luồng Sửa nhanh Giá & Trạng thái (AJAX):
Admin sửa ô .js-quick-price / .js-quick-status -> Click nút .js-quick-save
        |
        v
js/admin.js (Dòng 41-65) -> callApi('index.php?module=api&action=quick_edit', POST {id, price, status})
        |
        v
index.php (requireAdmin + csrfCheck) -> modules/api/quick_edit.php
        |
        v
UPDATE products SET price = ?, status = ? WHERE id = ? -> jsonResponse({ok: true, message})
        |
        v
js/admin.js hiển thị thông báo nổi showMessage()

[2] Luồng Kiểm kê điều chỉnh tồn kho (Form POST + Transaction):
Admin click .js-open-adjust -> js/admin.js điền dữ liệu vào #adjustStockModal -> Admin nhập delta & lý do -> Submit
        |
        v
index.php -> modules/products/adjust.php
        |
        v
PDO::beginTransaction() -> gọi changeProductStock($productId, $delta, 'adjustment', null, $note)
  1. SELECT id, name, quantity FROM products WHERE id = ? FOR UPDATE
  2. Kiểm tra $after = $before + $delta >= 0 (nếu < 0 -> throw RuntimeException -> rollBack)
  3. UPDATE products SET quantity = $after WHERE id = ?
  4. INSERT INTO stock_logs (product_id, change_type='adjustment', change_qty, before_qty, after_qty, note, created_by)
        |
        v
PDO::commit() -> setFlash('success', ...) -> redirect('?module=products&action=list')
```

### E. Phân tích Database
- Bảng tác động: `products` (`SELECT`, `UPDATE`, `DELETE`), `stock_logs` (`SELECT COUNT(*)`, `INSERT`), `stock_receipt_items` (`SELECT COUNT(*)`).

### F. Kết luận chức năng
- **Loại xử lý:** Kết hợp thông minh giữa AJAX (`quick_edit.php` giúp sửa nhanh hàng loạt dòng không phải reload) và Form POST truyền thống có Transaction (`adjust.php`, `delete.php`).

---

## TRANG 7 & 8: TRANG THÊM SẢN PHẨM (`?module=products&action=form`) & TRANG SỬA SẢN PHẨM (`?module=products&action=form&id=...`)

### A. Tổng quan trang
- **Nhiệm vụ:** Giao diện biểu mẫu dùng chung cho cả **Thêm sản phẩm mới** (khi không có tham số `id` trên URL, `$isEdit = false`) và **Chỉnh sửa sản phẩm** (khi có `?id=N`, `$isEdit = true`). Cho phép nhập thông tin cơ bản, kiểm tra trùng mã SKU theo thời gian thực bằng AJAX, thêm/xóa các dòng thông số kỹ thuật động (`spec_keys[]` / `spec_values[]`), tải ảnh thiết bị lên server và tự động ghi nhận tồn kho ban đầu vào `stock_logs` nếu thêm mới sản phẩm có số lượng `> 0`.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:**
  - Trang Thêm sản phẩm: `http://localhost/camera-store/?module=products&action=form`
  - Trang Sửa sản phẩm: `http://localhost/camera-store/?module=products&action=form&id=1`
- **File PHP chịu trách nhiệm chính:**
  - [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php) (125 dòng - hiển thị form Thêm/Sửa)
  - [`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php) (96 dòng - xử lý dữ liệu POST lưu sản phẩm)
  - [`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php) (20 dòng - API kiểm tra trùng mã SKU khi gõ)
- **Các file PHP, JS, CSS và template liên quan:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php), [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php), [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js).
- **Dữ liệu lấy từ bảng MySQL nào:** `products`, `categories`, `brands`, `stock_logs`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Nút `Quay lại danh sách` (`modules/products/form.php` dòng 33):** `<a href="?module=products&action=list" class="btn btn-sm btn-outline-secondary">`.
2. **Form chính `<form method="POST" action="?module=products&action=save" enctype="multipart/form-data">` (`dòng 36-123`):**
   - Ô ẩn `_csrf_token` (`csrfField()`) và `<input type="hidden" name="id" id="product-id-input" value="<?= (int)($product['id'] ?? 0) ?>">`.
   - **Ô nhập Tên thiết bị (`dòng 44`):** `<input type="text" name="name" class="form-control" required>`.
   - **Ô nhập Mã SKU (`dòng 48-49`):** `<input type="text" name="sku" id="sku-input" class="form-control" required>` kèm thẻ báo trạng thái `<div id="sku-feedback" class="small mt-1"></div>`.
   - **Dropdown Danh mục (`dòng 53-59`):** `<select name="category_id" class="form-select" required>`.
   - **Dropdown Thương hiệu (`dòng 63-69`):** `<select name="brand_id" class="form-select" required>`.
   - **Ô nhập Mô tả ngắn (`dòng 73`):** `<input type="text" name="short_desc" class="form-control">`.
   - **Ô nhập Bài viết đánh giá & Mô tả chi tiết (`dòng 77`):** `<textarea name="description" rows="4" class="form-control">`.
   - **Khối Thông số kỹ thuật động (`dòng 83-101`):**
     - Nút `+ Thêm dòng thông số`: `<button type="button" id="btn-add-spec" class="btn btn-sm btn-outline-primary">`.
     - Vùng chứa `#specs-container`: mỗi dòng `.spec-row` gồm `<input type="text" name="spec_keys[]">`, `<input type="text" name="spec_values[]">` và nút xóa dòng `<button type="button" class="btn btn-sm btn-outline-danger js-remove-spec"><i class="bi bi-x"></i></button>`.
   - **Ô nhập Giá bán niêm yết (`dòng 108`):** `<input type="number" name="price" class="form-control" min="1000" step="10000" required>`.
   - **Ô nhập Giá vốn tham khảo (`dòng 112`):** `<input type="number" name="cost_price" class="form-control" min="0" step="10000">`.
   - **Ô Tồn kho (`dòng 115-120`):**
     - Khi **Thêm mới (`!$isEdit`)**: hiển thị `<input type="number" name="initial_stock" class="form-control" value="0" min="0">` để nhập tồn kho đầu kỳ.
     - Khi **Chỉnh sửa (`$isEdit`)**: hiển thị ô khóa `<input type="text" class="form-control" value="<?= (int)$product['quantity'] ?> (Đổi qua Phiếu nhập / Kiểm kê)" disabled>` nhằm ép buộc mọi thay đổi tồn kho của sản phẩm đã tạo phải đi qua Phiếu nhập hoặc Kiểm kê có lưu vết `stock_logs`.
   - **Dropdown Trạng thái hiển thị (`dòng 123-126`):** `<select name="status" class="form-select">` (`1` = Đang kinh doanh, `0` = Đang ẩn).
   - **Checkbox `Đánh dấu sản phẩm nổi bật (Trang chủ)` (`dòng 128-130`):** `<input class="form-check-input" type="checkbox" name="featured" value="1" id="featuredCheck">`.
   - **Khung xem trước ảnh & Ô chọn file ảnh (`dòng 135-138`):** `<input type="file" name="image_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">`.
   - **Nút submit `Thêm sản phẩm mới` / `Lưu cập nhật` (`dòng 141-143`):** `<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">`.

### C. Phân tích từng nút chức năng

#### Nút 7.1: Chức năng tự động kiểm tra trùng mã SKU khi gõ (`#sku-input`)
1. **Nằm ở file nào?** [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php#L48-L49).
2. **Nằm ở đoạn HTML nào?** Ô `<input type="text" name="sku" id="sku-input">` và `<div id="sku-feedback">`.
3. **Có những thuộc tính gì?** `id="sku-input" name="sku" required`.
4. **Khi thao tác, sự kiện nào được kích hoạt?** Sự kiện `input` (gõ phím) với debounce 300ms trong [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L8-L35).
5. **Sử dụng JavaScript hay submit form trực tiếp?** Sử dụng **AJAX (`fetch`)**.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Listener `skuInput.addEventListener('input', ...)` gọi `await callApi('index.php?module=api&action=sku_check&sku=...&exclude_id=...')`.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** `index.php?module=api&action=sku_check&sku=<MÃ_SKU>&exclude_id=<ID_SẢN_PHẨM>`.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** (Dùng AJAX; ngoài ra khi submit form thì `save.php` vẫn kiểm tra lại lần nữa ở Backend).
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) gọi `requireAdmin(true)` rồi nạp [`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php).
10. **File đó xử lý những điều kiện gì?** Chuyển `$sku = strtoupper(trim($_GET['sku']))`, truy vấn `SELECT id, name FROM products WHERE sku = ? AND id != ?`, trả về `exists: true/false`.
11. **Có gọi hàm trong `includes/` không?** `dbFetchOne()`, `jsonResponse()`.
12. **Có truy vấn MySQL không?** Có.
13. **Truy vấn bảng nào?** Bảng `products`.
14. **Sau khi xử lý xong, Backend trả về gì?** JSON `{"ok": true, "exists": true/false, "message": "..."}`.
15. **Frontend nhận kết quả và hiển thị như thế nào?**
    - Nếu `res.exists === true`: hiện chữ đỏ trong `#sku-feedback` và thêm class `is-invalid` vào `#sku-input`.
    - Nếu `res.exists === false`: hiện chữ xanh `"Mã SKU hợp lệ, có thể sử dụng."` và thêm class `is-valid`.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Biết ngay lập tức mã SKU mình vừa gõ đã bị trùng với máy nào khác hay chưa trước khi bấm Lưu.

#### Nút 7.2: Nút `+ Thêm dòng thông số` (`#btn-add-spec`) và nút xóa dòng thông số (`.js-remove-spec`)
1. **Nút nằm ở file nào?** [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php#L84-L100).
2. **Nằm ở đoạn HTML nào?** Khu vực Thông số kỹ thuật `#specs-container`.
3. **Khi click, sự kiện nào được kích hoạt?**
   - Click `#btn-add-spec`: [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L86-L98) tạo mới một thẻ `<div class="row g-2 spec-row">` chứa 2 ô `spec_keys[]`, `spec_values[]` và nút `.js-remove-spec`, rồi chèn vào `#specs-container`.
   - Click `.js-remove-spec`: [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L100-L110) xóa dòng `.spec-row` đó (nếu chỉ còn 1 dòng duy nhất thì xóa trắng nội dung 2 ô input thay vì xóa mất dòng).
4. **Sử dụng JavaScript hay submit form trực tiếp?** Thao tác DOM thuần bằng JavaScript trên trình duyệt (không gửi request mạng).

#### Nút 7.3: Nút `Thêm sản phẩm mới` / `Lưu cập nhật` (`<button type="submit">`)
1. **Nút nằm ở file nào?** [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php#L141-L143).
2. **Nằm ở đoạn HTML nào?** Cuối form `action="?module=products&action=save"`.
3. **Có những thuộc tính gì?** `type="submit" class="btn btn-primary w-100 py-2 fw-semibold"`.
4. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` form `multipart/form-data`.
5. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form POST trực tiếp.
6. **Nếu sử dụng JavaScript, hàm nào được gọi?** Không.
7. **Nếu sử dụng AJAX, gọi đến URL nào?** Không dùng AJAX.
8. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST (`multipart/form-data`) tới `?module=products&action=save` kèm toàn bộ các trường thông tin và file ảnh `image_file`.
9. **Backend tiếp nhận ở file nào?** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) gọi `requireAdmin(false)` và `csrfCheck(false)` rồi nạp [`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php).
10. **File đó xử lý những điều kiện gì?**
    - **Kiểm tra dữ liệu đầu vào (dòng 24–44):** Kiểm tra bắt buộc nhập Tên, SKU, Danh mục, Thương hiệu, Giá bán `> 0`; kiểm tra trùng SKU trong bảng `products`.
    - **Tạo Slug duy nhất (dòng 46–52):** Gọi `makeSlug($name)`, nếu trùng slug với sản phẩm khác thì nối hậu tố `-time()`.
    - **Đóng gói JSON thông số kỹ thuật (dòng 54–55):** Gọi `encodeSpecsFromPost($_POST['spec_keys'], $_POST['spec_values'])`.
    - **Xử lý upload ảnh (dòng 57–64):** Gọi `handleProductImageUpload($_FILES['image_file'])` kiểm tra MIME thực tế bằng `finfo_file`, giới hạn 2MB và lưu vào `uploads/products/`.
    - **Lưu Database trong Transaction (dòng 66–89):**
      - Nếu `$id > 0` (Cập nhật): thực thi `UPDATE products SET category_id=?, brand_id=?, sku=?, name=?, slug=?, price=?, cost_price=?, image=?, short_desc=?, description=?, specs_json=?, featured=?, status=? WHERE id=?`.
      - Nếu `$id === 0` (Thêm mới): thực thi `INSERT INTO products (...) VALUES (..., quantity = 0, ...)`, lấy `$newId = dbLastInsertId()`, và nếu `$initialStock > 0` thì gọi `changeProductStock($newId, $initialStock, 'initial', null, 'Tồn kho khởi tạo khi tạo sản phẩm mới')` để vừa cộng tồn kho vừa ghi dòng lịch sử `initial` vào `stock_logs`!
11. **Có gọi hàm trong `includes/` không?** `makeSlug()`, `encodeSpecsFromPost()`, `handleProductImageUpload()`, `changeProductStock()`, `setFlash()`, `redirect()`.
12. **Có truy vấn MySQL không?** Có (`SELECT`, `INSERT` hoặc `UPDATE` bảng `products`, `INSERT` bảng `stock_logs`).
13. **Truy vấn bảng nào?** `products`, `stock_logs`.
14. **Sau khi xử lý xong, Backend trả về gì?** HTTP 302 Redirect về `?module=products&action=list` (hoặc quay lại `form` nếu dữ liệu không hợp lệ).
15. **Frontend nhận kết quả và hiển thị như thế nào?** Chuyển về trang Quản lý sản phẩm và hiện Flash Message thành công.
16. **Người dùng cuối cùng nhìn thấy điều gì?** Sản phẩm mới hoặc thông tin cập nhật xuất hiện trong bảng danh sách sản phẩm.

### D. Truy vết luồng thực thi từ FE đến BE (Thêm / Sửa sản phẩm)
```text
Admin nhập thông tin trên modules/products/form.php
  +-- Khi gõ ô #sku-input -> js/admin.js gọi AJAX ?module=api&action=sku_check -> báo xanh/đỏ
  +-- Khi bấm #btn-add-spec -> js/admin.js thêm dòng input spec_keys[] / spec_values[]
        |
        v
Admin bấm nút "Thêm sản phẩm mới" / "Lưu cập nhật" (Form POST multipart/form-data)
        |
        v
index.php (requireAdmin + csrfCheck) -> modules/products/save.php
        |
        v
1. Validate dữ liệu & kiểm tra trùng SKU
2. Sinh slug duy nhất bằng makeSlug($name)
3. Đóng gói thông số kỹ thuật bằng encodeSpecsFromPost()
4. Kiểm tra và lưu ảnh bằng handleProductImageUpload()
5. Mở PDO::beginTransaction():
   +-- [Nếu Sửa ($id > 0)]: UPDATE products SET ... WHERE id = ?
   +-- [Nếu Thêm mới ($id == 0)]:
         - INSERT INTO products (..., quantity = 0)
         - Nếu $initialStock > 0 -> gọi changeProductStock($newId, $initialStock, 'initial', ...)
6. PDO::commit() -> setFlash('success', ...) -> redirect('?module=products&action=list')
```

### E. Phân tích Database
- Điểm sáng kiến trúc ở `modules/products/save.php` (dòng 77–86): Khi thêm mới sản phẩm có `$initialStock > 0`, code không chèn thẳng `quantity = $initialStock` vào câu `INSERT INTO products`, mà chèn `quantity = 0` trước rồi gọi `changeProductStock($newId, $initialStock, 'initial', ...)` để đảm bảo **mọi đơn vị hàng hóa trong kho đều có bản ghi đối ứng trong bảng `stock_logs`**.

### F. Kết luận chức năng
- **Loại xử lý:** Kiểm tra SKU dùng AJAX (`sku_check.php`), thêm/xóa dòng thông số dùng DOM JS, lưu sản phẩm dùng Form POST `multipart/form-data` truyền thống.
- *(Lưu ý nhỏ trong code thực tế: Ở `modules/products/save.php` dòng 25–44, nếu tạo sản phẩm mới mà gặp lỗi validate như trùng SKU thì khi redirect về `?module=products&action=form`, các ô vừa gõ chưa được lưu tạm vào Session nên người dùng phải nhập lại).*


---

## TRANG 9: TRANG QUẢN LÝ DANH MỤC (`?module=categories&action=list`) & CÁC ACTION (`save`, `delete`)

### A. Tổng quan trang
- **Nhiệm vụ:** Quản lý các nhóm thiết bị máy ảnh (Thân máy Mirrorless, Ống kính, Máy quay Cinema, Phụ kiện...). Giao diện chia 2 cột: cột trái là Form Thêm mới / Cập nhật danh mục (tự động chuyển sang chế độ Sửa khi URL có `&edit=ID`), cột phải là Bảng danh sách danh mục kèm thống kê số lượng sản phẩm và nút Sửa / Xóa.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=categories&action=list` (hoặc `&edit=1`).
- **File PHP chịu trách nhiệm chính:**
  - [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php) (106 dòng)
  - [`modules/categories/save.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/save.php) (54 dòng)
  - [`modules/categories/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/delete.php) (43 dòng)
- **Các file PHP, JS, CSS và template liên quan:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php), [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php), [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php).
- **Dữ liệu lấy từ bảng MySQL nào:** `categories`, `products`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Thanh chuyển đổi tab quản trị (`modules/categories/list.php` dòng 23-26):**
   - Nút `Danh mục` (`?module=categories&action=list`, đang active `btn-primary`).
   - Nút `Thương hiệu` (`?module=brands&action=list`, `btn-outline-secondary`).
2. **Form Thêm / Cập nhật danh mục ở cột trái (`dòng 35-65`):** `<form method="POST" action="?module=categories&action=save">`
   - Ô ẩn `_csrf_token` và `<input type="hidden" name="id" value="<?= (int)($editCat['id'] ?? 0) ?>">`.
   - Ô nhập `Tên danh mục` (`name="name"`, `required`).
   - Ô nhập `Icon Bootstrap` (`name="icon"`, mặc định `bi-camera`).
   - Ô nhập `Thứ tự hiển thị` (`name="sort_order"`, kiểu `number`).
   - Ô nhập `Mô tả danh mục` (`<textarea name="description">`).
   - **Nút submit `Thêm danh mục` / `Lưu cập nhật` (`dòng 59-61`):** `<button type="submit" class="btn btn-primary flex-grow-1">`.
   - **Nút `Hủy` (`dòng 62-64`, chỉ hiện khi đang ở chế độ Sửa `$editCat`):** `<a href="?module=categories&action=list" class="btn btn-outline-secondary">Hủy</a>`.
3. **Bảng danh sách danh mục ở cột phải (`dòng 70-102`):** Trên mỗi dòng có:
   - **Nút Sửa (`dòng 90-92`):** `<a href="?module=categories&action=list&edit=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>`.
   - **Form & Nút Xóa (`dòng 93-97`):** `<form method="POST" action="?module=categories&action=delete" class="d-inline" onsubmit="return confirm('Xóa danh mục này?');">` kèm `csrfField()`, `<input type="hidden" name="id">` và `<button type="submit" class="btn btn-sm btn-outline-danger">`.

### C. Phân tích từng nút chức năng

#### Nút 9.1: Nút Sửa danh mục (`?module=categories&action=list&edit=ID`)
1. **Nút nằm ở file nào?** [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php#L90-L92).
2. **Khi click, sự kiện nào được kích hoạt?** Điều hướng HTTP GET tới `?module=categories&action=list&edit=ID`.
3. **Backend tiếp nhận ở file nào?** [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php#L13-L17) đọc `$editId = (int)($_GET['edit'] ?? 0)`, truy vấn `SELECT * FROM categories WHERE id = ?` gán vào `$editCat`, từ đó đổ dữ liệu danh mục cần sửa vào các ô input của Form bên cột trái và đổi nút Submit thành `"Lưu cập nhật"`.

#### Nút 9.2: Nút `Thêm danh mục` / `Lưu cập nhật` (`?module=categories&action=save`)
1. **Nút nằm ở file nào?** [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php#L59-L61).
2. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form POST trực tiếp.
3. **Backend tiếp nhận ở file nào?** [`modules/categories/save.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/save.php).
4. **File đó xử lý những điều kiện gì?**
   - Kiểm tra `$name === ''` (dòng 14–17).
   - Tạo `$slug = makeSlug($name)` và kiểm tra trùng tên hoặc slug trong bảng `categories` (dòng 19–27).
   - Nếu `$id > 0`: thực thi `UPDATE categories SET name = ?, slug = ?, description = ?, icon = ?, sort_order = ? WHERE id = ?`.
   - Nếu `$id === 0`: thực thi `INSERT INTO categories (name, slug, description, icon, sort_order) VALUES (?, ?, ?, ?, ?)`.
5. **Sau khi xử lý xong, Backend trả về gì?** HTTP 302 Redirect về `?module=categories&action=list` kèm Flash Message.

#### Nút 9.3: Nút `Xóa danh mục` (`?module=categories&action=delete`)
1. **Nút nằm ở file nào?** [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php#L93-L97).
2. **Sử dụng JavaScript hay submit form trực tiếp?** Hộp thoại `confirm('Xóa danh mục này?')` rồi submit form POST.
3. **Backend tiếp nhận ở file nào?** [`modules/categories/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/delete.php).
4. **File đó xử lý những điều kiện gì?**
   - Đếm số sản phẩm thuộc danh mục này: `$count = (int)dbFetchOne('SELECT COUNT(*) AS cnt FROM products WHERE category_id = ?', [$id])['cnt']` (dòng 18–21).
   - **Nếu `$count > 0`:** Chặn xóa và báo lỗi `'Không thể xóa danh mục đang chứa X sản phẩm.'` (dòng 23–26).
   - **Nếu `$count === 0`:** Thực thi `DELETE FROM categories WHERE id = ?` (dòng 28) và báo thành công.

### D. Truy vết luồng thực thi từ FE đến BE (Quản lý Danh mục)
```text
modules/categories/list.php
  +-- Click "Sửa" (GET &edit=ID) -> Đổ dữ liệu danh mục vào Form cột trái
  +-- Submit Form Lưu (POST ?module=categories&action=save)
  |     -> modules/categories/save.php -> makeSlug() -> INSERT / UPDATE bảng categories
  +-- Click "Xóa" (POST ?module=categories&action=delete)
        -> modules/categories/delete.php -> Kiểm tra COUNT(products.id) == 0 -> DELETE FROM categories
```

### E. Phân tích Database
- Truy vấn danh sách danh mục kèm tổng số sản phẩm (`modules/categories/list.php` dòng 5–10):
  ```sql
  SELECT c.*, COUNT(p.id) AS product_count
  FROM categories c
  LEFT JOIN products p ON p.category_id = c.id
  GROUP BY c.id
  ORDER BY c.sort_order ASC, c.id ASC
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Toàn bộ dùng Request GET/POST truyền thống (Không AJAX), có kiểm tra ràng buộc khóa ngoại (`COUNT(products.id)`) trước khi xóa.

---

## TRANG 10: TRANG QUẢN LÝ THƯƠNG HIỆU (`?module=brands&action=list`) & CÁC ACTION (`save`, `delete`)

### A. Tổng quan trang
- **Nhiệm vụ:** Quản lý các hãng sản xuất thiết bị (Sony, Canon, Nikon, Fujifilm, Sigma, DJI...). Bố cục 2 cột tương tự trang Danh mục: cột trái là Form Thêm/Sửa thương hiệu (Tên thương hiệu, Quốc gia), cột phải là Bảng danh sách thương hiệu kèm số sản phẩm.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=brands&action=list` (hoặc `&edit=ID`).
- **File PHP chịu trách nhiệm chính:**
  - [`modules/brands/list.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/list.php) (79 dòng)
  - [`modules/brands/save.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/save.php) (54 dòng)
  - [`modules/brands/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/delete.php) (36 dòng)
- **Dữ liệu lấy từ bảng MySQL nào:** `brands`, `products`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **2 Nút chuyển tab `Danh mục` / `Thương hiệu` (`modules/brands/list.php` dòng 23-26).**
2. **Form Thêm / Sửa thương hiệu (`dòng 35-53`):**
   - Ô ẩn `_csrf_token`, `name="id"`.
   - Ô nhập `Tên thương hiệu` (`name="name"`, `required`).
   - Ô nhập `Quốc gia` (`name="country"`, VD: Nhật Bản, Đức...).
   - Nút submit `Thêm thương hiệu` / `Lưu cập nhật` và nút `Hủy` (khi đang sửa).
3. **Bảng danh sách thương hiệu (`dòng 58-75`):** Gồm nút Sửa (`?module=brands&action=list&edit=ID`) và Form nút Xóa (`?module=brands&action=delete`).

### C. Phân tích từng nút chức năng
- **Nút Sửa thương hiệu (`&edit=ID`):** Tải lại `modules/brands/list.php`, lấy bản ghi từ bảng `brands` theo `$_GET['edit']` đổ vào form bên trái.
- **Nút `Thêm thương hiệu` / `Lưu cập nhật` (`modules/brands/save.php`):** Kiểm tra tên không rỗng, sinh `$slug = makeSlug($name)`, kiểm tra không trùng tên/slug trong bảng `brands`, sau đó chạy `INSERT INTO brands (name, slug, country)` hoặc `UPDATE brands SET name=?, slug=?, country=? WHERE id=?`.
- **Nút `Xóa thương hiệu` (`modules/brands/delete.php`):** Kiểm tra `SELECT COUNT(*) AS cnt FROM products WHERE brand_id = ?`. Nếu đang có sản phẩm thuộc thương hiệu này thì chặn xóa và báo lỗi; nếu bằng `0` thì chạy `DELETE FROM brands WHERE id = ?`.

### D. Truy vết luồng thực thi từ FE đến BE
```text
modules/brands/list.php
  +-- Submit Form (POST ?module=brands&action=save) -> modules/brands/save.php -> INSERT/UPDATE brands
  +-- Submit Xóa (POST ?module=brands&action=delete) -> modules/brands/delete.php -> Kiểm tra products -> DELETE brands
```

### E. Phân tích Database
- Bảng tác động: `brands` (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) và `products` (`SELECT COUNT(*)`).

### F. Kết luận chức năng
- **Loại xử lý:** Request GET/POST truyền thống (Không AJAX).

---

## TRANG 11: TRANG QUẢN LÝ NHÀ CUNG CẤP (`?module=suppliers&action=list`) & CÁC ACTION (`save`, `delete`)

### A. Tổng quan trang
- **Nhiệm vụ:** Quản lý danh sách đối tác cung cấp thiết bị và thống kê tổng số phiếu nhập kho cũng như tổng giá trị hàng đã nhập từ từng nhà cung cấp.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=suppliers&action=list` (hoặc `&edit=ID`).
- **File PHP chịu trách nhiệm chính:**
  - [`modules/suppliers/list.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/list.php) (115 dòng)
  - [`modules/suppliers/save.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/save.php) (45 dòng)
  - [`modules/suppliers/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/delete.php) (38 dòng)
- **Dữ liệu lấy từ bảng MySQL nào:** `suppliers`, `stock_receipts`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Form Thêm / Cập nhật Nhà cung cấp ở cột trái (`modules/suppliers/list.php` dòng 30-72):**
   - Ô ẩn `_csrf_token`, `name="id"`.
   - Ô nhập `Tên nhà cung cấp` (`name="name"`, `required`).
   - Ô nhập `Người liên hệ` (`name="contact_person"`).
   - Ô nhập `Số điện thoại` (`name="phone"`).
   - Ô nhập `Email` (`type="email" name="email"`).
   - Ô nhập `Địa chỉ` (`name="address"`).
   - Dropdown `Trạng thái` (`name="status"`: `1` = Đang hợp tác, `0` = Ngừng hợp tác).
   - Nút submit `Thêm nhà cung cấp` / `Lưu cập nhật` và nút `Hủy`.
2. **Bảng danh sách Nhà cung cấp ở cột phải (`dòng 77-111`):**
   - Hiển thị Tên công ty, Địa chỉ, Người liên hệ, Điện thoại, Email, Số phiếu nhập (`receipt_count`), Tổng giá trị đã nhập (`total_imported`), kèm nút Sửa (`&edit=ID`) và Form nút Xóa (`?module=suppliers&action=delete`).

### C. Phân tích từng nút chức năng
- **Nút `Thêm nhà cung cấp` / `Lưu cập nhật` (`modules/suppliers/save.php`):** Kiểm tra `$name !== ''`, thực thi `INSERT INTO suppliers (name, contact_person, phone, email, address, status)` hoặc `UPDATE suppliers SET ... WHERE id = ?`, sau đó chuyển hướng về `?module=suppliers&action=list`.
- **Nút `Xóa nhà cung cấp` (`modules/suppliers/delete.php`):** Đếm số phiếu nhập của nhà cung cấp trong bảng `stock_receipts` (`SELECT COUNT(*) AS cnt FROM stock_receipts WHERE supplier_id = ?`). Nếu `$cnt > 0` thì chặn xóa để bảo vệ chứng từ nhập kho; nếu `$cnt === 0` thì thực thi `DELETE FROM suppliers WHERE id = ?`.

### D. Truy vết luồng thực thi từ FE đến BE
```text
modules/suppliers/list.php
  +-- Submit Lưu (POST ?module=suppliers&action=save) -> modules/suppliers/save.php -> INSERT/UPDATE suppliers
  +-- Submit Xóa (POST ?module=suppliers&action=delete) -> modules/suppliers/delete.php -> Kiểm tra stock_receipts -> DELETE suppliers
```

### E. Phân tích Database
- Truy vấn thống kê nhà cung cấp (`modules/suppliers/list.php` dòng 5–11):
  ```sql
  SELECT s.*, COUNT(r.id) AS receipt_count, COALESCE(SUM(r.total_amount), 0) AS total_imported
  FROM suppliers s
  LEFT JOIN stock_receipts r ON r.supplier_id = s.id
  GROUP BY s.id
  ORDER BY s.id ASC
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Request GET/POST truyền thống (Không AJAX).

---

## TRANG 12: TRANG QUẢN LÝ PHIẾU NHẬP KHO (`?module=receipts&action=list`)

### A. Tổng quan trang
- **Nhiệm vụ:** Liệt kê toàn bộ các chứng từ phiếu nhập kho (`PNK-...`), cho phép lọc theo mã phiếu/ghi chú và nhà cung cấp, hiển thị thẻ tổng hợp tổng số phiếu & tổng giá trị nhập kho, dẫn sang trang Tạo phiếu nhập mới, Xem chi tiết phiếu nhập hoặc Mở bản in phiếu nhập.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=receipts&action=list`.
- **File PHP chịu trách nhiệm chính:** [`modules/receipts/list.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/list.php) (91 dòng).
- **Dữ liệu lấy từ bảng MySQL nào:** `stock_receipts`, `suppliers`, `users`, `stock_receipt_items`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Nút `+ Tạo phiếu nhập kho mới` (`modules/receipts/list.php` dòng 36-38):**
   - `<a href="?module=receipts&action=add" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tạo phiếu nhập kho mới</a>`
2. **Form Lọc phiếu nhập (`dòng 41-59`):** `<form method="GET" action="index.php">`
   - 2 input ẩn: `module=receipts`, `action=list`.
   - Ô tìm kiếm `name="q"` (Mã phiếu PNK-..., ghi chú).
   - Dropdown `name="supplier"` (Tất cả nhà cung cấp).
   - Nút `Lọc` (`type="submit"`) và nút `Đặt lại` (`<a href="?module=receipts&action=list">`).
3. **Thẻ thống kê nhanh góc phải bộ lọc (`dòng 60-64`):** Hiển thị Tổng số phiếu và Tổng giá trị nhập của danh sách hiện tại.
4. **Bảng danh sách phiếu nhập (`dòng 67-88`):** Trên mỗi dòng có:
   - Link Mã phiếu dẫn tới `?module=receipts&action=detail&id=ID`.
   - **Nút Xem chi tiết (`dòng 82`):** `<a href="?module=receipts&action=detail&id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>`.
   - **Nút In phiếu (`dòng 83`):** `<a href="?module=receipts&action=print&id=<?= (int)$r['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>`.

### C. Phân tích từng nút chức năng
- **Nút `Lọc`:** Submit form GET truyền thống tới `index.php?module=receipts&action=list&q=...&supplier=...`. Backend ghép điều kiện `r.receipt_code LIKE :q1 OR r.note LIKE :q2` và `r.supplier_id = :sup` để truy vấn bảng `stock_receipts`.
- **Nút `Xem chi tiết` (`bi-eye`):** Điều hướng GET sang `?module=receipts&action=detail&id=ID`.
- **Nút `In phiếu` (`bi-printer`):** Mở tab mới (`target="_blank"`) tới `?module=receipts&action=print&id=ID`.

### D. Truy vết luồng thực thi từ FE đến BE
```text
Trình duyệt GET ?module=receipts&action=list(&q=...&supplier=...)
        |
        v
index.php (requireAdmin) -> modules/receipts/list.php
        |
        v
Truy vấn stock_receipts JOIN suppliers, LEFT JOIN users + subquery COUNT(stock_receipt_items)
        |
        v
Render bảng danh sách chứng từ nhập kho
```

### E. Phân tích Database
- Truy vấn danh sách phiếu nhập (`modules/receipts/list.php` dòng 19–27):
  ```sql
  SELECT r.*, s.name AS supplier_name, u.full_name AS creator_name,
         (SELECT COUNT(*) FROM stock_receipt_items ri WHERE ri.receipt_id = r.id) AS item_count
  FROM stock_receipts r
  JOIN suppliers s ON s.id = r.supplier_id
  LEFT JOIN users u ON u.id = r.created_by
  WHERE ...
  ORDER BY r.id DESC
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Request GET truyền thống (Không AJAX).

---

## TRANG 13: TRANG THÊM PHIẾU NHẬP KHO MỚI (`?module=receipts&action=add`)

### A. Tổng quan trang
- **Nhiệm vụ:** Cho phép Quản trị viên lập chứng từ nhập hàng nhiều mặt hàng cùng lúc từ một Nhà cung cấp. Trang kết hợp JavaScript (`js/admin.js`) để tự động điền giá vốn gợi ý khi chọn thiết bị, tự động nhân Số lượng × Đơn giá nhập = Thành tiền từng dòng, cộng Tổng cộng giá trị phiếu nhập theo thời gian thực, thêm/xóa dòng mặt hàng động, và khi bấm Hoàn tất thì sử dụng Transaction trong `includes/stock.php` để tạo phiếu, cộng tồn kho từng máy, cập nhật giá vốn mới nhất và ghi sổ cái `stock_logs`.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=receipts&action=add`.
- **File PHP chịu trách nhiệm chính:** [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php) (112 dòng).
- **Các file PHP, JS, CSS và template liên quan:** [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php) (hàm `createStockReceipt`), [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) (dòng 115–177), [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php).
- **Dữ liệu lấy từ bảng MySQL nào:** `suppliers`, `products`, `stock_receipts`, `stock_receipt_items`, `stock_logs`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Nút `Danh sách phiếu nhập` (`modules/receipts/add.php` dòng 36):** `<a href="?module=receipts&action=list" class="btn btn-sm btn-outline-secondary">`.
2. **Form lập phiếu nhập `<form method="POST" action="?module=receipts&action=add" id="receipt-form">` (`dòng 39-110`):**
   - Ô ẩn `_csrf_token`.
   - **Dropdown Nhà cung cấp (`dòng 45-51`):** `<select name="supplier_id" class="form-select" required>`.
   - **Ô nhập Ghi chú chứng từ (`dòng 55`):** `<input type="text" name="note" class="form-control">`.
   - **Nút `+ Thêm dòng sản phẩm` (`dòng 61-63`):** `<button type="button" id="btn-add-receipt-row" class="btn btn-sm btn-outline-primary">`.
   - **Bảng chi tiết mặt hàng `#receipt-items-table` (`dòng 65-99`):** Trong `<tbody id="receipt-items-body">`, mỗi dòng `.receipt-item-row` có:
     - Dropdown chọn Thiết bị: `<select name="product_id[]" class="form-select form-select-sm js-receipt-product" required>` (mỗi `<option>` có thuộc tính `data-cost="<?= (float)$p['cost_price'] ?>"`).
     - Ô nhập Số lượng nhập: `<input type="number" name="qty[]" class="form-control form-control-sm js-receipt-qty" value="1" min="1" required>`.
     - Ô nhập Đơn giá nhập: `<input type="number" name="unit_cost[]" class="form-control form-control-sm js-receipt-cost" value="0" min="1000" step="10000" required>`.
     - Ô hiển thị Thành tiền dòng: `<td class="text-end fw-semibold text-primary js-row-subtotal">0 ₫</td>`.
     - Nút xóa dòng: `<button type="button" class="btn btn-sm btn-outline-danger js-remove-receipt-row"><i class="bi bi-trash"></i></button>`.
   - **Ô hiển thị Tổng cộng giá trị phiếu nhập (`dòng 96`):** `<td class="text-end fw-bold fs-5 text-success" id="receipt-grand-total">0 ₫</td>`.
   - **Nút `Hủy` (`dòng 102`):** `<a href="?module=receipts&action=list" class="btn btn-outline-secondary">Hủy</a>`.
   - **Nút submit `Hoàn tất & Nhập kho` (`dòng 103-105`):** `<button type="submit" class="btn btn-success px-4 fw-semibold"><i class="bi bi-check2-circle me-1"></i>Hoàn tất & Nhập kho</button>`.

### C. Phân tích từng nút chức năng

#### Nút 13.1: Các thao tác tự động bằng JavaScript trên bảng mặt hàng (Chọn thiết bị, Đổi số lượng/đơn giá, `+ Thêm dòng sản phẩm`, Xóa dòng)
1. **Nằm ở file nào?** Giao diện tại [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php#L61-L99), xử lý sự kiện tại [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L115-L177).
2. **Khi thao tác, sự kiện nào được kích hoạt?**
   - **Khi chọn một thiết bị trong `.js-receipt-product` (`change`):** `js/admin.js` (dòng 142–152) đọc giá vốn gợi ý từ `opt.dataset.cost`, tự động điền vào ô `.js-receipt-cost` cùng dòng và gọi `recalcReceiptTotal()`.
   - **Khi gõ số lượng `.js-receipt-qty` hoặc đơn giá `.js-receipt-cost` (`input`):** `js/admin.js` (dòng 154–158) gọi `recalcReceiptTotal()` (dòng 120–131) tính lại `sub = qty * cost` cho từng dòng và cập nhật tổng cộng `#receipt-grand-total`.
   - **Khi click `#btn-add-receipt-row` (`click`):** `js/admin.js` (dòng 133–140) nhân bản dòng đầu tiên bằng `firstRow.cloneNode(true)`, đặt lại số lượng `= 1`, đơn giá `= 0`, thành tiền `= 0 ₫`, rồi nối vào `#receipt-items-body`.
   - **Khi click `.js-remove-receipt-row` (`click`):** `js/admin.js` (dòng 160–173) xóa dòng đó (nếu là dòng cuối cùng thì reset giá trị về mặc định) và gọi lại `recalcReceiptTotal()`.
3. **Sử dụng JavaScript hay submit form trực tiếp?** Xử lý tính toán tức thời trên DOM bằng JavaScript (Client-side).

#### Nút 13.2: Nút `Hoàn tất & Nhập kho` (`<button type="submit" class="btn btn-success">`)
1. **Nút nằm ở file nào?** [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php#L103-L105).
2. **Nằm ở đoạn HTML nào?** Cuối form `#receipt-form`.
3. **Khi click, sự kiện nào được kích hoạt?** Sự kiện `submit` form POST.
4. **Sử dụng JavaScript hay submit form trực tiếp?** Submit form POST trực tiếp.
5. **Nếu không sử dụng AJAX, trình duyệt gửi request như thế nào?** Gửi HTTP POST tới `?module=receipts&action=add` kèm `supplier_id`, `note`, và 3 mảng `product_id[]`, `qty[]`, `unit_cost[]`.
6. **Backend tiếp nhận ở file nào?** [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php#L8-L30).
7. **File đó xử lý những điều kiện gì?**
   - Gom 3 mảng `$_POST['product_id']`, `$_POST['qty']`, `$_POST['unit_cost']` thành mảng `$items`.
   - Gọi hàm `createStockReceipt($supplierId, $note, $items)` trong [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L61-L115):
     1. Kiểm tra `$supplierId > 0` và có ít nhất 1 dòng hàng hợp lệ (`qty > 0`, `unit_cost > 0`).
     2. Mở **PDO Transaction** (`$pdo->beginTransaction()`).
     3. Sinh mã phiếu duy nhất `$code = generateReceiptCode()` (dạng `PNK-YYYYMMDD-XXX`).
     4. Thêm dòng header phiếu nhập vào bảng `stock_receipts`.
     5. Lặp qua từng mặt hàng trong `$validItems`:
        - Thêm dòng chi tiết vào bảng `stock_receipt_items`.
        - Cập nhật giá vốn tham khảo mới nhất cho sản phẩm: `UPDATE products SET cost_price = ? WHERE id = ?`.
        - Gọi `changeProductStock($it['product_id'], $it['qty'], 'import', $receiptId, "Nhập kho theo phiếu $code")` để khóa dòng `FOR UPDATE`, cộng tồn kho vào bảng `products` và ghi nhật ký biến động `import` vào bảng `stock_logs`!
     6. Gọi `$pdo->commit()` và trả về `$receiptId`. (Nếu bất kỳ bước nào lỗi thì `$pdo->rollBack()` hủy toàn bộ).
8. **Có gọi hàm trong `includes/` không?** `createStockReceipt()`, `generateReceiptCode()`, `changeProductStock()`, `setFlash()`, `redirect()`.
9. **Có truy vấn MySQL không?** Có (`INSERT INTO stock_receipts`, `INSERT INTO stock_receipt_items`, `UPDATE products`, `SELECT ... FOR UPDATE`, `INSERT INTO stock_logs`).
10. **Truy vấn bảng nào?** `stock_receipts`, `stock_receipt_items`, `products`, `stock_logs`.
11. **Sau khi xử lý xong, Backend trả về gì?** HTTP 302 Redirect sang trang chi tiết phiếu vừa lập: `?module=receipts&action=detail&id=$receiptId`.
12. **Người dùng cuối cùng nhìn thấy điều gì?** Trang chi tiết chứng từ phiếu nhập kho vừa tạo kèm thông báo thành công.

### D. Truy vết luồng thực thi từ FE đến BE (Lập phiếu nhập kho)
```text
Admin chọn Nhà cung cấp, chọn từng thiết bị và nhập Số lượng + Đơn giá trên modules/receipts/add.php
  (js/admin.js tự động điền giá vốn gợi ý và tính Thành tiền + Tổng cộng theo thời gian thực)
        |
        v
Admin bấm nút "Hoàn tất & Nhập kho" (POST ?module=receipts&action=add)
        |
        v
modules/receipts/add.php -> gọi createStockReceipt($supplierId, $note, $items) (includes/stock.php)
        |
        v
PDO::beginTransaction()
  1. generateReceiptCode() -> Sinh mã PNK-YYYYMMDD-XXX
  2. INSERT INTO stock_receipts (receipt_code, supplier_id, total_amount, note, created_by)
  3. Với mỗi mặt hàng trong phiếu:
     - INSERT INTO stock_receipt_items (receipt_id, product_id, quantity, unit_cost, subtotal)
     - UPDATE products SET cost_price = ? WHERE id = ?
     - changeProductStock(product_id, +qty, 'import', receipt_id, note):
         + SELECT quantity FROM products WHERE id = ? FOR UPDATE
         + UPDATE products SET quantity = quantity + qty WHERE id = ?
         + INSERT INTO stock_logs (..., change_type = 'import', before_qty, after_qty, ...)
PDO::commit()
        |
        v
redirect('?module=receipts&action=detail&id=' . $receiptId)
```

### E. Phân tích Database
- Một lần bấm nút `Hoàn tất & Nhập kho` thực thi đồng bộ trên **4 bảng** (`stock_receipts`, `stock_receipt_items`, `products`, `stock_logs`) bên trong một khối `beginTransaction() ... commit()` duy nhất, đảm bảo tính nguyên tử (Atomicity) tuyệt đối.

### F. Kết luận chức năng
- **Loại xử lý:** Tính tiền & thêm dòng bằng JS trên trình duyệt; lưu chứng từ bằng Form POST truyền thống có Transaction.

---

## TRANG 14 & 15: TRANG CHI TIẾT PHIẾU NHẬP (`?module=receipts&action=detail&id=...`) & TRANG IN PHIẾU NHẬP (`?module=receipts&action=print&id=...`)

### A. Tổng quan trang
- **Nhiệm vụ:**
  - **Trang Chi tiết phiếu nhập (`detail.php`):** Hiển thị đầy đủ thông tin chứng từ nhập kho (Mã phiếu, Thời gian lập, Người lập, Ghi chú), thông tin Nhà cung cấp (Tên, Người liên hệ, Điện thoại, Email, Địa chỉ) và bảng danh sách các mặt hàng đã nhập kèm tổng tiền.
  - **Trang In phiếu nhập (`print.php`):** Hiển thị mẫu chứng từ in ấn khổ A4 chuyên nghiệp trên nền trắng (không nạp `templates/header.php` và `templates/footer.php` của web), có khu vực ký tên 3 bên (`Người lập phiếu`, `Người giao hàng`, `Thủ kho`) và nút gọi hộp thoại máy in của trình duyệt `window.print()`.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:**
  - Chi tiết: `http://localhost/camera-store/?module=receipts&action=detail&id=1`
  - Bản in: `http://localhost/camera-store/?module=receipts&action=print&id=1`
- **File PHP chịu trách nhiệm chính:**
  - [`modules/receipts/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/detail.php) (71 dòng)
  - [`modules/receipts/print.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/print.php) (62 dòng)
- **Dữ liệu lấy từ bảng MySQL nào:** `stock_receipts`, `suppliers`, `users`, `stock_receipt_items`, `products`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Trên Trang Chi tiết phiếu nhập (`modules/receipts/detail.php`):**
   - **Nút `In phiếu nhập` (`dòng 28-30`):** `<a href="?module=receipts&action=print&id=<?= (int)$receipt['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer me-1"></i>In phiếu nhập</a>`.
   - **Nút `Quay lại` (`dòng 31`):** `<a href="?module=receipts&action=list" class="btn btn-sm btn-outline-secondary">Quay lại</a>`.
2. **Trên Trang In phiếu nhập (`modules/receipts/print.php`):**
   - **Nút `In phiếu ngay` (`dòng 30`):** `<button onclick="window.print()" class="btn btn-primary btn-sm">In phiếu ngay</button>` (nằm trong khối `.no-print`, tự động ẩn đi khi ra giấy in nhờ `@media print { .no-print { display: none !important; } }`).
   - **Nút `Đóng` (`dòng 31`):** `<button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Đóng</button>`.

### C. Phân tích từng nút chức năng
- **Nút `In phiếu nhập` (trên `detail.php`):** Mở tab mới tới `?module=receipts&action=print&id=ID`.
- **Nút `In phiếu ngay` (trên `print.php`):** Kích hoạt sự kiện `onclick="window.print()"` mở hộp thoại máy in / xuất PDF của trình duyệt, đồng thời ẩn thanh nút bấm nhờ CSS `@media print`.
- **Nút `Đóng` (trên `print.php`):** Kích hoạt `onclick="window.close()"` đóng tab in hiện tại.

### D. Truy vết luồng thực thi từ FE đến BE
```text
Admin mở ?module=receipts&action=detail&id=1 (hoặc action=print&id=1)
        |
        v
Truy vấn Header phiếu (stock_receipts JOIN suppliers, users WHERE r.id = ?)
Truy vấn Chi tiết mặt hàng (stock_receipt_items JOIN products WHERE ri.receipt_id = ?)
        |
        v
Render bảng chi tiết chứng từ (Nếu là print.php -> bấm "In phiếu ngay" gọi window.print())
```

### E. Phân tích Database
- 2 câu truy vấn `SELECT` lấy thông tin đầu phiếu (`stock_receipts`) và danh sách dòng hàng (`stock_receipt_items`).

### F. Kết luận chức năng
- **Loại xử lý:** Server-side Rendering kết hợp lệnh in trình duyệt `window.print()`.

---

## TRANG 16: TRANG LỊCH SỬ BIẾN ĐỘNG KHO (`?module=stock&action=logs`)

### A. Tổng quan trang
- **Nhiệm vụ:** Sổ cái kiểm toán kho (Inventory Audit Trail) ghi lại mọi thay đổi số lượng của tất cả thiết bị theo thời gian: Tồn đầu kỳ (`initial`), Nhập kho (`import`), Kiểm kê điều chỉnh (`adjustment`), Xuất kho (`export`). Hiển thị rõ số lượng **Tồn trước**, **Biến động (+/-)**, **Tồn sau**, **Người thực hiện**, **Ghi chú** và link dẫn thẳng tới Phiếu nhập kho liên quan.
- **Người dùng được phép truy cập:** Chỉ Quản trị viên (`requireAdmin()`).
- **URL truy cập:** `http://localhost/camera-store/?module=stock&action=logs`.
- **File PHP chịu trách nhiệm chính:** [`modules/stock/logs.php`](file:///c:/xampp/htdocs/camera-store/modules/stock/logs.php) (109 dòng).
- **Dữ liệu lấy từ bảng MySQL nào:** `stock_logs`, `products`, `users`, `stock_receipts`.

### B. Liệt kê toàn bộ thành phần giao diện
1. **Form Lọc lịch sử biến động kho (`modules/stock/logs.php` dòng 37-62):** `<form method="GET" action="index.php">`
   - 2 input ẩn: `module=stock`, `action=logs`.
   - Dropdown `name="product"` (Tất cả sản phẩm).
   - Dropdown `name="type"` (Mọi loại biến động / `import` Nhập kho / `adjustment` Kiểm kê - Điều chỉnh / `initial` Tồn đầu kỳ).
   - Nút `Lọc lịch sử` (`type="submit"`) và nút `Đặt lại` (`<a href="?module=stock&action=logs">`).
2. **Bảng sổ cái biến động kho (`dòng 65-103`):**
   - Nếu dòng log có `reference_id` và `change_type === 'import'`, hiển thị link mã phiếu nhập `<a href="?module=receipts&action=detail&id=<?= (int)$l['reference_id'] ?>">` để Admin bấm vào tra cứu ngay chứng từ gốc.
3. **Thanh phân trang (`dòng 106`):** `renderPagination($pagination, '?module=stock&action=logs...')` (20 bản ghi/trang).

### C. Phân tích từng nút chức năng
- **Nút `Lọc lịch sử`:** Submit form GET truyền thống tới `index.php?module=stock&action=logs&product=...&type=...`. Backend lọc bảng `stock_logs` theo `l.product_id = :pid` và `l.change_type = :type`, phân trang 20 dòng/trang bằng `paginateQuery()`.

### D. Truy vết luồng thực thi từ FE đến BE
```text
Trình duyệt GET ?module=stock&action=logs(&product=...&type=...)
        |
        v
index.php (requireAdmin) -> modules/stock/logs.php
        |
        v
paginateQuery() trên bảng stock_logs JOIN products LEFT JOIN users, stock_receipts
        |
        v
Render bảng lịch sử kiểm toán kho + phân trang
```

### E. Phân tích Database
- Truy vấn sổ cái biến động kho (`modules/stock/logs.php` dòng 19–28):
  ```sql
  SELECT l.*, p.name AS product_name, p.sku, u.full_name AS user_name, r.receipt_code
  FROM stock_logs l
  JOIN products p ON p.id = l.product_id
  LEFT JOIN users u ON u.id = l.created_by
  LEFT JOIN stock_receipts r ON r.id = l.reference_id AND l.change_type = 'import'
  WHERE ...
  ORDER BY l.id DESC
  ```

### F. Kết luận chức năng
- **Loại xử lý:** Request GET truyền thống (Không AJAX).

---

## TRANG 17: TỔNG HỢP 4 ENDPOINT API / AJAX (`modules/api/*.php`)

Để hoàn thiện bức tranh Phần 3, dưới đây là bảng tổng hợp kỹ thuật của cả 4 file Backend API trong thư mục [`modules/api/`](file:///c:/xampp/htdocs/camera-store/modules/api):

| Endpoint URL | File xử lý Backend | Quyền truy cập & Bảo mật | File JS gọi tới | Dữ liệu nhận vào | Bảng MySQL truy vấn | Dữ liệu JSON trả về |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `?module=api&action=products` | [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php) | Công khai (`GET`) | [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js) (`submitCatalogAjax`) | `$_GET`: `q`, `category`, `brand[]`, `min_price`, `max_price`, `in_stock`, `sort`, `page` | `products`, `categories`, `brands` | `{"ok": true, "total": N, "page": P, "total_pages": TP, "html": "..."}` |
| `?module=api&action=compare` | [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php) | Công khai (`POST` + `csrfCheck(true)`) | [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js) (`.js-compare-toggle`, `.js-compare-remove`, `#btn-clear-compare`) | `$_POST`: `id` (ID sản phẩm), `op` (`toggle`, `remove`, `clear`) | `products` ( + `$_SESSION['compare_ids']`) | `{"ok": true, "added": bool, "count": N, "ids": [...], "message": "..."}` |
| `?module=api&action=sku_check` | [`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php) | Admin (`GET` + `requireAdmin(true)`) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) (`#sku-input` event `input`) | `$_GET`: `sku`, `exclude_id` | `products` | `{"ok": true, "exists": bool, "message": "..."}` |
| `?module=api&action=quick_edit` | [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php) | Admin (`POST` + `requireAdmin(true)` + `csrfCheck(true)`) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) (`.js-quick-save` event `click`) | `$_POST`: `id`, `price`, `status` | `products` (`SELECT` & `UPDATE`) | `{"ok": true, "message": "...", "formatted_price": "...", "badge": "..."}` |


---

# PHẦN 4. GIẢI THÍCH CODE ĐẾN TỪNG DÒNG (TOÀN BỘ 44 FILE MÃ NGUỒN)

> [!IMPORTANT]
> Phần này trình bày **nguyên văn mã nguồn gốc có đánh số dòng** và **bảng giải thích chi tiết từng dòng (`1..N`)** cho toàn bộ **44 file mã nguồn** của dự án `camera-store` theo đúng cấu trúc `| Dòng | Code gốc | Giải thích chi tiết |`.

---

## 4.1. File `index.php` — Cổng điều hướng trung tâm (Front Controller) `[BE]`

- **Đường dẫn file:** [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php) (61 dòng)
- **Mục đích của file:** Điểm vào duy nhất của toàn bộ website; khởi tạo Session an toàn (`httponly`, `samesite=Lax`), đặt hằng bảo vệ `_STORE_ACCESS`, nạp `config.php` và 3 file trong `includes/`, lọc `module`/`action` chống Path Traversal, kiểm tra quyền Admin (`requireAdmin`) và mã CSRF (`csrfCheck`) tập trung trước khi nạp file `modules/{$module}/{$action}.php`.
- **File được gọi từ đâu:** Trình duyệt người dùng gọi trực tiếp qua mọi HTTP Request (`GET` / `POST` / `fetch` AJAX).
- **File gọi tới đâu:** [`config.php`](file:///c:/xampp/htdocs/camera-store/config.php), [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php), [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php), [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php), [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php), [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php) và các file trong `modules/{$module}/{$action}.php`.

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1** | `<?php` | Thẻ mở khối mã nguồn PHP. |
| **2–7** | `/** ... index.php - FRONT CONTROLLER ... */` | Khối chú thích đầu file mô tả vai trò Nhận – Làm – Trả của bộ điều phối trung tâm. |
| **8** | `ini_set('display_errors', '0');` | Tắt hiển thị lỗi PHP thô ra màn hình trình duyệt để không làm lộ đường dẫn máy chủ hoặc cấu trúc bảng. |
| **9** | `header('X-Content-Type-Options: nosniff');` | Gửi HTTP Security Header cấm trình duyệt tự ý đoán sai kiểu MIME của file phản hồi (chống MIME Sniffing). |
| **10** | `header('X-Frame-Options: SAMEORIGIN');` | Cấm các website miền khác nhúng trang này vào thẻ `<iframe>` (chống tấn công Clickjacking). |
| **11** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **12** | `session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);` | Thiết lập thuộc tính bảo mật cho cookie `PHPSESSID`: `httponly` chặn JavaScript đọc cookie (chống XSS đánh cắp phiên) và `samesite=Lax` hạn chế gửi cookie chéo miền. |
| **13** | `session_start();` | Khởi động phiên làm việc (`$_SESSION`) để lưu trạng thái đăng nhập Admin, CSRF token, danh sách so sánh và lịch sử vừa xem. |
| **14** | `define('_STORE_ACCESS', true);` | Định nghĩa hằng số cờ bảo vệ `_STORE_ACCESS = true`. Mọi file con đều kiểm tra hằng số này ở dòng 8 để chặn việc bị gõ URL truy cập trực tiếp. |
| **15** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **16** | `require_once __DIR__ . '/config.php';` | Nạp file cấu hình trung tâm `config.php`. |
| **17** | `require_once __DIR__ . '/includes/connect.php';` | Nạp file kết nối PDO MySQL và 5 hàm truy vấn gốc (`getOne`, `getAll`, `getValue`, `insert`, `execute`). |
| **18** | `require_once __DIR__ . '/includes/functions.php';` | Nạp thư viện 28 hàm tiện ích dùng chung, bảo mật CSRF/XSS, phân trang và lọc sản phẩm. |
| **19** | `require_once __DIR__ . '/includes/stock.php';` | Nạp thư viện 4 hàm nghiệp vụ tồn kho và lập phiếu nhập Transaction (`changeStock`, `createReceipt`...). |
| **20** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **21** | `// BƯỚC 1: Lấy module và action từ URL, chỉ giữ chữ, số, gạch dưới (chống Path Traversal)` | Chú thích Bước 1: làm sạch tham số điều hướng trên URL. |
| **22** | `$module = preg_replace('/[^a-z0-9_]/i', '', $_GET['module'] ?? 'home') ?: 'home';` | Đọc `$_GET['module']`, dùng Regex xóa sạch mọi ký tự không phải chữ/số/gạch dưới (như `../`, `/`, `\0`); nếu rỗng thì mặc định là `'home'`. |
| **23** | `$action = preg_replace('/[^a-z0-9_]/i', '', $_GET['action'] ?? 'index') ?: 'index';` | Đọc `$_GET['action']`, lọc ký tự đặc biệt tương tự; nếu rỗng thì mặc định là `'index'`. |
| **24** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **25** | `// BƯỚC 2: Nhóm trang và API cần quyền Admin` | Chú thích Bước 2: kiểm tra phân quyền quản trị viên tập trung. |
| **26** | `$adminModules    = ['products', 'categories', 'brands', 'suppliers', 'receipts', 'stock'];` | Khai báo danh sách 6 module quản trị bắt buộc phải đăng nhập tài khoản `ADMIN`. |
| **27** | `$adminApiActions = ['sku_check', 'quick_edit'];` | Khai báo 2 action thuộc module `api` chỉ dành riêng cho Quản trị viên. |
| **28** | `$isApi           = ($module === 'api');` | Biến logic `$isApi` bằng `true` nếu request đang gọi vào các endpoint AJAX JSON (`module=api`). |
| **29** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **30** | `if (in_array($module, $adminModules, true) \|\| ($isApi && in_array($action, $adminApiActions, true))) {` | Kiểm tra nếu người dùng truy cập vào 1 trong 6 module Admin hoặc 2 API Admin. |
| **31** | `    requireAdmin($isApi);` | Gọi `requireAdmin($isApi)`: nếu chưa đăng nhập Admin thì trả JSON 401 (khi `$isApi = true`) hoặc chuyển hướng về trang đăng nhập (khi `$isApi = false`). |
| **32** | `}` | Đóng khối lệnh `if`. |
| **33** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **34** | `// BƯỚC 3: Mọi yêu cầu POST đều phải có CSRF token hợp lệ` | Chú thích Bước 3: kiểm tra chống giả mạo yêu cầu CSRF tập trung. |
| **35** | `if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {` | Kiểm tra nếu request được gửi bằng phương thức HTTP `POST`. |
| **36** | `    csrfCheck($isApi);` | Gọi `csrfCheck($isApi)` đối chiếu mã CSRF từ form `$_POST['csrf_token']` hoặc header `X-CSRF-Token` với `$_SESSION['csrf_token']`. |
| **37** | `}` | Đóng khối lệnh `if`. |
| **38** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **39** | `// BƯỚC 4: Nạp file module tương ứng, không có thì hiện 404` | Chú thích Bước 4: nạp file xử lý hoặc trả lỗi 404/500. |
| **40** | `$file = __DIR__ . "/modules/{$module}/{$action}.php";` | Ghép đường dẫn tuyệt đối tới file PHP cần thực thi trong thư mục `modules/`. |
| **41** | `try {` | Mở khối `try` bao bọc toàn bộ quá trình chạy file module để bắt mọi ngoại lệ `Throwable`. |
| **42** | `    if (is_file($file)) {` | Kiểm tra file `$file` có thực sự tồn tại trên ổ đĩa hay không. |
| **43** | `        require $file;` | Nếu tồn tại, nạp và thực thi toàn bộ mã lệnh trong file module đó. |
| **44** | `    } else {` | Nhánh `else` khi người dùng truyền `module` hoặc `action` không tồn tại. |
| **45** | `        http_response_code(404);` | Đặt mã trạng thái HTTP là `404 Not Found`. |
| **46** | `        if ($isApi) {` | Nếu đang gọi vào nhánh `module=api`. |
| **47** | `            jsonResponse(['ok' => false, 'message' => 'API không tồn tại.'], 404);` | Trả về JSON báo lỗi 404 và dừng chương trình. |
| **48** | `        }` | Đóng khối `if ($isApi)`. |
| **49** | `        $pageTitle = 'Không tìm thấy trang';` | Đặt tiêu đề trang cho màn hình báo lỗi 404 HTML. |
| **50** | `        require __DIR__ . '/templates/header.php';` | Nạp phần đầu trang `templates/header.php`. |
| **51** | `        echo '<div class="text-center py-5"><h3>404 - Trang không tồn tại</h3>...</div>';` | In thông báo lỗi 404 thân thiện kèm nút quay về Trang chủ. |
| **52** | `        require __DIR__ . '/templates/footer.php';` | Nạp phần chân trang `templates/footer.php`. |
| **53** | `    }` | Đóng khối `if (is_file($file))`. |
| **54** | `} catch (Throwable $e) {` | Bắt mọi lỗi hệ thống hoặc ngoại lệ CSDL chưa được xử lý bên trong module. |
| **55** | `    error_log('[ProGear Error] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());` | Ghi chi tiết lỗi (thông điệp, tên file, số dòng) vào file nhật ký lỗi của máy chủ (`error_log`). |
| **56** | `    http_response_code(500);` | Đặt mã trạng thái HTTP `500 Internal Server Error`. |
| **57** | `    if ($isApi) {` | Nếu lỗi xảy ra trong khi xử lý API AJAX. |
| **58** | `        jsonResponse(['ok' => false, 'message' => 'Đã xảy ra lỗi hệ thống, vui lòng thử lại.'], 500);` | Trả JSON báo lỗi 500 chung (không lộ thông tin nhạy cảm) cho phía JavaScript. |
| **59** | `    }` | Đóng khối `if ($isApi)`. |
| **60** | `    echo '<div style="padding:40px;text-align:center;color:#f8f9fa;background:#121316;"><h3>Đã xảy ra lỗi hệ thống</h3><p>Vui lòng thử lại sau.</p></div>';` | Hiển thị thông báo lỗi 500 gọn gàng cho người dùng trình duyệt. |
| **61** | `}` | Đóng khối `try...catch`. |

---

## 4.2. File `config.php` — Cấu hình trung tâm & Hằng số toàn cục `[BE]`

- **Đường dẫn file:** [`config.php`](file:///c:/xampp/htdocs/camera-store/config.php) (30 dòng)
- **Mục đích của file:** Khai báo hằng số kết nối MySQL, tự động tính toán địa chỉ gốc `_HOST_URL` & `_BASE_PATH`, thiết lập múi giờ Việt Nam và định nghĩa các hằng số giới hạn phân trang, so sánh, upload ảnh.
- **File được gọi từ đâu:** Được nạp tại dòng 16 của [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php).
- **File gọi tới đâu:** Không gọi file nào khác.

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1** | `<?php` | Thẻ mở khối mã nguồn PHP. |
| **2–7** | `/** ... config.php - CẤU HÌNH TRUNG TÂM ... */` | Khối chú thích đầu file giải thích nhiệm vụ của `config.php`. |
| **8** | `if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }` | Chặn truy cập trực tiếp vào file `config.php` nếu không đi qua `index.php`. |
| **9** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **10** | `// BƯỚC 1: Thông tin kết nối MySQL (mặc định XAMPP: user root, mật khẩu rỗng)` | Chú thích Bước 1: khai báo thông số kết nối MySQL. |
| **11** | `define('DB_HOST', getenv('DB_HOST') ?: 'localhost');` | Hằng số địa chỉ máy chủ MySQL (ưu tiên biến môi trường, mặc định `'localhost'`). |
| **12** | `define('DB_PORT', getenv('DB_PORT') ?: '3306');` | Hằng số cổng kết nối MySQL (mặc định `'3306'`). |
| **13** | `define('DB_NAME', getenv('DB_NAME') ?: 'camera_store_db');` | Hằng số tên cơ sở dữ liệu (`'camera_store_db'`). |
| **14** | `define('DB_USER', getenv('DB_USER') ?: 'root');` | Hằng số tài khoản đăng nhập MySQL (mặc định `'root'` trên XAMPP). |
| **15** | `define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');` | Hằng số mật khẩu MySQL (mặc định chuỗi rỗng `''` trên XAMPP). |
| **16** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **17** | `// BƯỚC 2: Tự động nhận diện đường dẫn gốc của website (_HOST_URL và _BASE_PATH)` | Chú thích Bước 2: tự động nhận diện URL gốc dù đặt ở thư mục con nào trong `htdocs`. |
| **18** | `$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';` | Xác định giao thức hiện tại là `http` hay `https`. |
| **19** | `$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');` | Lấy đường dẫn thư mục chứa `index.php` (ví dụ: `/camera-store`), chuẩn hóa dấu gạch chéo `/` trên Windows. |
| **20** | `define('_BASE_PATH', $basePath);` | Định nghĩa hằng số `_BASE_PATH` (ví dụ: `/camera-store`). |
| **21** | `define('_HOST_URL', $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $basePath);` | Định nghĩa hằng số `_HOST_URL` đầy đủ (ví dụ: `http://localhost/camera-store`) để tạo link tuyệt đối cho CSS, JS, ảnh và điều hướng. |
| **22** | `define('ROOT_DIR', __DIR__);` | Định nghĩa đường dẫn thư mục vật lý gốc trên ổ đĩa (`c:\xampp\htdocs\camera-store`). |
| **23** | *(Dòng trống)* | Dòng trống phân tách khối lệnh. |
| **24** | `// BƯỚC 3: Thiết lập múi giờ Việt Nam và các hằng số giới hạn nghiệp vụ` | Chú thích Bước 3: múi giờ và hằng số nghiệp vụ. |
| **25** | `date_default_timezone_set('Asia/Ho_Chi_Minh');` | Đặt múi giờ chuẩn Việt Nam (`GMT+7`) cho các hàm `date()`, `strtotime()`. |
| **26** | `define('PER_PAGE_SHOP', 9);          // Số sản phẩm mỗi trang ngoài cửa hàng` | Giới hạn 9 sản phẩm/trang ở trang danh mục khách hàng (lưới 3x3). |
| **27** | `define('PER_PAGE_ADMIN', 10);        // Số dòng mỗi trang trong quản trị` | Giới hạn 10 bản ghi/trang ở các bảng quản trị Admin. |
| **28** | `define('MAX_COMPARE', 3);            // Tối đa 3 sản phẩm trong bảng so sánh` | Giới hạn tối đa 3 thiết bị được chọn vào bảng so sánh cùng lúc. |
| **29** | `define('MAX_RECENT', 8);             // Tối đa 8 sản phẩm đã xem gần đây` | Giới hạn lưu tối đa 8 sản phẩm đã xem gần đây trong `$_SESSION['recent']`. |
| **30** | `define('UPLOAD_MAX_BYTES', 2097152); // Giới hạn ảnh tải lên: 2 MB` | Giới hạn kích thước file ảnh đại diện tải lên tối đa 2 MB (`2,097,152` bytes). |

---

## 4.3. File `.htaccess` & `uploads/products/.htaccess` — Bảo mật máy chủ Apache `[BE]`

### 4.3.1. File `.htaccess` ở thư mục gốc (8 dòng)
- **Đường dẫn file:** [`.htaccess`](file:///c:/xampp/htdocs/camera-store/.htaccess)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1** | `# Chặn liệt kê danh sách thư mục` | Chú thích cấu hình tắt Directory Listing. |
| **2** | `Options -Indexes` | Cấm Apache tự động liệt kê danh sách file trong các thư mục không có `index.php` (như `images/`, `js/`). |
| **3** | *(Dòng trống)* | Dòng trống phân tách. |
| **4** | `# Chặn truy cập trực tiếp vào thư mục includes/ và database/ từ trình duyệt` | Chú thích bảo vệ thư mục mã nguồn lõi và file SQL. |
| **5** | `<IfModule mod_rewrite.c>` | Kiểm tra nếu module `mod_rewrite` của Apache đang bật. |
| **6** | `    RewriteEngine On` | Kích hoạt bộ máy viết lại URL (`RewriteEngine`). |
| **7** | `    RewriteRule ^(includes\|database)(/\|$) - [F,L]` | Chặn mọi request truy cập thẳng vào `/includes/...` hoặc `/database/...` bằng mã `403 Forbidden` (`[F,L]`). |
| **8** | `</IfModule>` | Đóng khối `<IfModule>`. |

### 4.3.2. File `uploads/products/.htaccess` (5 dòng)
- **Đường dẫn file:** [`uploads/products/.htaccess`](file:///c:/xampp/htdocs/camera-store/uploads/products/.htaccess)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1** | `# Chặn thực thi mọi loại script trong thư mục ảnh tải lên` | Chú thích mục đích chống thực thi Webshell trong thư mục upload. |
| **2** | `Options -Indexes -ExecCGI` | Tắt liệt kê thư mục và cấm chạy CGI script trong `uploads/products/`. |
| **3** | `<FilesMatch "\.(php\|php5\|php7\|php8\|phtml\|pl\|py\|cgi\|sh\|svg\|html\|htm\|js)$">` | Khớp mọi file có đuôi kịch bản nguy hiểm (`.php`, `.phtml`, `.svg`, `.html`, `.js`...). |
| **4** | `    Require all denied` | Từ chối hoàn toàn quyền truy cập/thực thi các loại file trên (trả về HTTP 403). |
| **5** | `</FilesMatch>` | Đóng khối `<FilesMatch>`. |

---

## 4.4. File `includes/connect.php` — Kết nối PDO MySQL & 5 Hàm Truy Vấn `[BE]`

- **Đường dẫn file:** [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php) (67 dòng)
- **Mục đích của file:** Khởi tạo đối tượng `$pdo` kết nối tới MySQL với `utf8mb4` và cung cấp 5 hàm truy vấn dùng Prepared Statement 100%: `getOne()`, `getAll()`, `getValue()`, `insert()`, `execute()`.
- **File được gọi từ đâu:** Nạp tại dòng 17 của [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php).
- **File gọi tới đâu:** Đọc hằng số `DB_*` từ `config.php`.

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–7** | `<?php /** ... includes/connect.php ... */` | Mở thẻ PHP và chú thích đầu file. |
| **8** | `if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }` | Chặn truy cập trực tiếp vào file nếu không đi qua `index.php`. |
| **9–10** | `// BƯỚC 1: Mở kết nối PDO tới MySQL với bảng mã utf8mb4` | Chú thích mở kết nối cơ sở dữ liệu. |
| **11** | `try {` | Mở khối `try` bắt lỗi kết nối MySQL. |
| **12** | `    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';` | Tạo chuỗi DSN khai báo host, port, tên DB (`camera_store_db`) và bảng mã `utf8mb4`. |
| **13** | `    $pdo = new PDO($dsn, DB_USER, DB_PASS, [` | Khởi tạo đối tượng kết nối `$pdo` của lớp `PDO` với 3 tùy chọn cấu hình quan trọng: |
| **14** | `        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,` | Bắt buộc PDO ném ngoại lệ `PDOException` ngay khi có lỗi SQL (giúp Transaction biết để `rollBack`). |
| **15** | `        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,` | Mặc định trả về mỗi dòng dữ liệu là mảng kết hợp theo tên cột (`['id' => 1, 'name' => '...']`). |
| **16** | `        PDO::ATTR_EMULATE_PREPARES   => false,` | Tắt giả lập Prepared Statement, ép MySQL biên dịch câu lệnh SQL và dữ liệu tách rời thật sự (chống SQL Injection triệt để). |
| **17** | `    ]);` | Đóng khởi tạo `new PDO(...)`. |
| **18** | `} catch (PDOException $e) {` | Bắt lỗi nếu dịch vụ MySQL chưa bật hoặc sai thông tin cấu hình. |
| **19** | `    error_log('[DB Connect Error] ' . $e->getMessage());` | Ghi nguyên nhân lỗi kết nối thực tế vào log máy chủ. |
| **20** | `    die('Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra dịch vụ MySQL.');` | Dừng chương trình và hiện thông báo gọn gàng (không làm lộ mật khẩu DB ra màn hình). |
| **21** | `}` | Đóng khối `try...catch`. |
| **23–24** | `function getOne(string $sql, array $params = []): ?array` | Khai báo hàm `getOne()`: chạy câu `SELECT` lấy **đúng 1 dòng**; trả về mảng kết hợp hoặc `null` nếu không tìm thấy. |
| **25–28** | `{ global $pdo; $stmt = $pdo->prepare($sql); $stmt->execute($params);` | Sử dụng biến toàn cục `$pdo`, chuẩn bị câu lệnh `prepare($sql)` và truyền tham số `execute($params)`. |
| **29–31** | `    $row = $stmt->fetch(); return $row === false ? null : $row; }` | Lấy 1 dòng bằng `fetch()`; nếu PDO trả về `false` (không có dữ liệu) thì chuẩn hóa thành `null`. |
| **33–34** | `function getAll(string $sql, array $params = []): array` | Khai báo hàm `getAll()`: chạy câu `SELECT` lấy **danh sách nhiều dòng** (luôn trả về mảng `array`). |
| **35–40** | `{ global $pdo; $stmt = $pdo->prepare($sql); $stmt->execute($params); return $stmt->fetchAll(); }` | Chuẩn bị, thực thi truy vấn có tham số và trả về toàn bộ các dòng kết quả qua `$stmt->fetchAll()`. |
| **42–43** | `function getValue(string $sql, array $params = [])` | Khai báo hàm `getValue()`: lấy **1 giá trị đơn** ở cột đầu tiên của dòng đầu tiên (chuyên dùng cho `SELECT COUNT(*)`, `SUM()`). |
| **44–49** | `{ global $pdo; $stmt = $pdo->prepare($sql); $stmt->execute($params); return $stmt->fetchColumn(); }` | Thực thi truy vấn và trả về giá trị cột đầu tiên bằng `$stmt->fetchColumn()`. |
| **51–52** | `function insert(string $sql, array $params = []): int` | Khai báo hàm `insert()`: thực thi câu lệnh `INSERT INTO` và trả về khóa chính `id` vừa tự tăng. |
| **53–58** | `{ global $pdo; $stmt = $pdo->prepare($sql); $stmt->execute($params); return (int) $pdo->lastInsertId(); }` | Thực thi câu lệnh chèn dữ liệu và ép kiểu kết quả `$pdo->lastInsertId()` về số nguyên `int`. |
| **60–61** | `function execute(string $sql, array $params = []): int` | Khai báo hàm `execute()`: thực thi câu lệnh `UPDATE` hoặc `DELETE` và trả về số dòng bị tác động. |
| **62–67** | `{ global $pdo; $stmt = $pdo->prepare($sql); $stmt->execute($params); return $stmt->rowCount(); }` | Thực thi câu lệnh cập nhật/xóa và trả về số bản ghi thay đổi qua `$stmt->rowCount()`. |

---

## 4.5. File `includes/functions.php` — Bộ 28 Hàm Dùng Chung Toàn Hệ Thống `[BE]`

- **Đường dẫn file:** [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php) (247 dòng)
- **Mục đích của file:** Cung cấp 7 nhóm hàm tiện ích: (1) Điều hướng & Hiển thị, (2) Flash Message & JSON, (3) Bảo mật CSRF & Đăng nhập Admin, (4) Đọc Input & Kiểm tra dữ liệu, (5) Nhãn tồn kho & Phân trang, (6) Lọc sản phẩm, Cây danh mục, Đã xem gần đây & So sánh, (7) Upload & Xóa ảnh sản phẩm an toàn.

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–8** | `<?php /** ... includes/functions.php ... */ if (!defined('_STORE_ACCESS')) ...` | Phần mở đầu file và kiểm tra hằng bảo vệ `_STORE_ACCESS`. |
| **10–15** | `function url(string $module, string $action = 'index', array $params = []): string { ... }` | Hàm tạo địa chỉ URL chuẩn (ví dụ: `url('catalog', 'detail', ['id' => 5])` $\to$ `http://localhost/camera-store/index.php?module=catalog&action=detail&id=5`), tự động lọc bỏ các tham số rỗng `''`, `null`, `[]`. |
| **16** | `function redirect(string $url): never { header('Location: ' . $url); exit; }` | Gửi HTTP Header `Location` để chuyển hướng trình duyệt sang `$url` và dừng ngay script (`exit`). |
| **17** | `function redirectTo(string $module, string $action = 'index', array $params = []): never { redirect(url($module, $action, $params)); }` | Hàm tắt kết hợp `redirect(url(...))` giúp chuyển hướng nhanh giữa các module/action theo mô hình PRG (Post/Redirect/Get). |
| **18** | `function e($text): string { return htmlspecialchars((string) ($text ?? ''), ENT_QUOTES, 'UTF-8'); }` | **Hàm chống XSS cốt lõi**: biến đổi `<`, `>`, `&`, `"`, `'` thành thực thể HTML an toàn trước khi in ra giao diện. |
| **19** | `function formatMoney($amount): string { return number_format((float) $amount, 0, ',', '.') . ' đ'; }` | Định dạng số nguyên thành tiền tệ Việt Nam có dấu chấm phân cách hàng nghìn (ví dụ: `58990000` $\to$ `'58.990.000 đ'`). |
| **21–26** | `function imageUrl($path): string { ... }` | Chuẩn hóa đường dẫn ảnh sản phẩm: nếu rỗng trả về ảnh mặc định `default-gear.svg`; nếu bắt đầu bằng `uploads/` hoặc `images/` thì ghép với `_HOST_URL`; nếu chỉ lưu tên file thì ghép vào `/images/products/`. |
| **29** | `function setFlash(string $type, string $message): void { $_SESSION['flashes'][] = ['type' => $type, 'message' => $message]; }` | Lưu một thông báo tạm thời (`success`, `error`, `warning`, `info`) vào mảng `$_SESSION['flashes']` để hiển thị ở lần tải trang kế tiếp. |
| **30–34** | `function getFlashes(): array { $flashes = $_SESSION['flashes'] ?? []; unset($_SESSION['flashes']); return $flashes; }` | Lấy toàn bộ thông báo Flash hiện có và xóa ngay khỏi `$_SESSION` để thông báo chỉ hiện đúng 1 lần duy nhất. |
| **35–40** | `function jsonResponse(array $data, int $code = 200): never { ... }` | Đặt mã HTTP (`$code`), gắn header `Content-Type: application/json; charset=utf-8`, in chuỗi JSON giữ nguyên tiếng Việt (`JSON_UNESCAPED_UNICODE`) và `exit`. |
| **43–46** | `function csrfToken(): string { if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); } return $_SESSION['csrf_token']; }` | Sinh mã ngẫu nhiên mật mã học 64 ký tự hex (`random_bytes(32)`) lưu vào Session làm CSRF Token của phiên làm việc. |
| **47** | `function csrfField(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">'; }` | Trả về thẻ `<input type="hidden" name="csrf_token">` để nhúng vào bên trong mọi thẻ `<form method="post">`. |
| **48–55** | `function csrfCheck(bool $asJson = false): void { ... }` | Đọc token từ `$_POST['csrf_token']` hoặc header `$_SERVER['HTTP_X_CSRF_TOKEN']` (do `callApi()` gửi lên), so sánh an toàn bằng `hash_equals()`. Nếu sai: trả JSON 403 (nếu là API) hoặc báo lỗi Flash rồi redirect quay lại. |
| **56** | `function isLogin(): bool { return !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'ADMIN'); }` | Kiểm tra người dùng hiện tại đã đăng nhập và có đúng vai trò `'ADMIN'` hay không. |
| **57** | `function currentUser(): ?array { return isLogin() ? $_SESSION['user'] : null; }` | Trả về mảng thông tin quản trị viên đang đăng nhập (`id`, `username`, `full_name`, `email`, `role`) hoặc `null`. |
| **58–64** | `function requireAdmin(bool $asJson = false): void { ... }` | Chặn truy cập trái phép vào khu vực Admin: nếu `!isLogin()` thì trả JSON 401 (cho AJAX) hoặc ghi Flash lỗi rồi chuyển hướng sang `?module=auth&action=login`. |
| **67–70** | `function post(...)`, `function get(...)`, `function postInt(...)`, `function getInt(...)` | Bộ 4 hàm đọc dữ liệu từ `$_POST` và `$_GET` an toàn: tự động kiểm tra `is_scalar`/`is_numeric`, cắt khoảng trắng thừa `trim()` hoặc ép kiểu số nguyên `(int)`. |
| **71** | `function isPhone(string $phone): bool { return (bool) preg_match('/^0\d{9,10}$/', $phone); }` | Kiểm tra định dạng số điện thoại Việt Nam (bắt đầu bằng số `0` và dài 10–11 chữ số). |
| **72** | `function isEmail(string $email): bool { return (bool) filter_var($email, FILTER_VALIDATE_EMAIL); }` | Kiểm tra định dạng địa chỉ Email chuẩn bằng `filter_var`. |
| **73** | `function textLength(string $text): int { return mb_strlen($text, 'UTF-8'); }` | Đếm số ký tự tiếng Việt có dấu chính xác theo bảng mã UTF-8 (`mb_strlen`). |
| **76–81** | `function stockInfo(int $quantity, int $minStock, string $status = 'ACTIVE'): array { ... }` | Xác định trạng thái tồn kho của sản phẩm theo thứ tự ưu tiên: `INACTIVE` ("Ngừng kinh doanh" - xám) $\to$ `quantity <= 0` (`OUT` "Hết hàng" - đỏ) $\to$ `quantity <= minStock` (`LOW` "Sắp hết" - vàng) $\to$ `IN` ("Còn hàng" - xanh lá). |
| **82–85** | `function stockBadge(array $product): string { ... }` | Gọi `stockInfo()` và trả về chuỗi HTML `<span class="badge-stock badge ...">` kèm icon Bootstrap tương ứng. |
| **86–91** | `function paginate(int $total, int $page, int $perPage): array { ... }` | Tính toán tổng số trang `$pages = ceil($total / $perPage)`, kẹp `$page` trong khoảng `[1..$pages]` và tính vị trí bắt đầu `$offset = ($page - 1) * $perPage`. |
| **92–104** | `function renderPagination(int $page, int $pages, array $params): string { ... }` | Sinh chuỗi HTML thanh phân trang `<ul class="pagination">`, giữ nguyên toàn bộ tham số lọc hiện tại trong `$params` và gắn thuộc tính `data-page="$i"` trên từng nút `<a class="page-link">` để hỗ trợ phân trang AJAX. |
| **107–136** | `function buildProductWhere(array $filters, bool $isShop): array { ... }` | Xây dựng mệnh đề `WHERE` và mảng tham số `$params` cho câu truy vấn sản phẩm: nếu ngoài cửa hàng (`$isShop = true`) thì luôn ép `p.status = 'ACTIVE'`; lọc theo từ khóa `q` (cột `name` hoặc `code`, có `addcslashes` chống ký tự đại diện `%_`), lọc theo danh mục cha + các danh mục con của nó (`IN (SELECT id FROM categories WHERE parent_id = ?)`), lọc theo mảng nhiều thương hiệu `brand_ids[]` (`p.brand_id IN (?,?,...)`). |
| **138–154** | `function applyPriceAndStockWhere(array $filters, array &$conditions, array &$params): void { ... }` | Bổ sung điều kiện lọc khoảng giá (`price_min`, `price_max` — tự động hoán đổi nếu khách nhập giá Từ lớn hơn giá Đến!) và lọc theo 4 mức tình trạng kho (`in_stock`, `low_stock`, `out_of_stock`, `alert`). |
| **156–167** | `function findProducts(array $filters, bool $isShop = true, int $page = 1, int $perPage = 9): array { ... }` | Hàm trung tâm tìm kiếm sản phẩm cho cả Khách hàng, Admin và Xuất CSV: gọi `buildProductWhere()`, ánh xạ thứ tự sắp xếp `ORDER BY` theo danh sách trắng `$sortOptions`, đếm tổng số dòng bằng `getValue()`, phân trang bằng `paginate()` (hoặc lấy toàn bộ nếu `$perPage <= 0` khi xuất CSV), và tự động gắn tối đa 3 thông số kỹ thuật (`attachSpecs`) nếu đang ở ngoài cửa hàng. |
| **169–180** | `function attachSpecs(array &$products): void { ... }` | Giải quyết bài toán truy vấn `N+1`: gom tất cả `id` sản phẩm trên trang hiện tại vào 1 câu `SELECT ... FROM product_specs WHERE product_id IN (...)` duy nhất rồi chia tối đa 3 thông số vào từng sản phẩm để hiển thị trên thẻ `product_card.php`. |
| **182–200** | `function getCategoryTree(): array { ... }` | Truy vấn toàn bộ danh mục kèm số lượng sản phẩm và sắp xếp thành cây phân cấp 2 tầng: danh mục gốc (`level = 0`) đứng trước, ngay bên dưới là các danh mục con (`level = 1`, có tiền tố `'— '`). |
| **202–206** | `function pushRecent(int $productId): void { ... }` | Đẩy ID sản phẩm vừa xem lên đầu mảng `$_SESSION['recent']` (xóa ID cũ nếu trùng để không lặp) và cắt giữ tối đa `MAX_RECENT` (8 sản phẩm). |
| **208–217** | `function getRecentProducts(): array { ... }` | Truy vấn thông tin các sản phẩm `ACTIVE` có ID nằm trong `$_SESSION['recent']` và sắp xếp lại đúng theo thứ tự thời gian vừa xem gần nhất. |
| **219–227** | `function getCompareIds(): array { ... }` | Làm sạch mảng `$_SESSION['compare']`: kiểm tra trong CSDL chỉ giữ lại các sản phẩm còn tồn tại và đang `ACTIVE`, giới hạn tối đa `MAX_COMPARE` (3 sản phẩm). |
| **230–242** | `function saveProductImage(array $file): string { ... }` | **Hàm bảo mật tải ảnh**: kiểm tra mã lỗi upload, kiểm tra dung lượng `<= 2MB`, dùng `finfo_file()` đọc MIME thực tế bên trong nội dung file kết hợp `getimagesize()`, chỉ chấp nhận `JPG/PNG/WEBP` (từ chối SVG để chống XSS), đổi tên file thành chuỗi ngẫu nhiên 32 ký tự hex (`bin2hex(random_bytes(16))`) và lưu vào `uploads/products/`. |
| **244–247** | `function deleteProductImage(?string $path): void { ... }` | Xóa file ảnh cũ trong thư mục `uploads/products/` khi Admin thay ảnh mới hoặc xóa cứng sản phẩm (chỉ xóa file bắt đầu bằng `'uploads/products/'`, không bao giờ xóa nhầm ảnh mẫu trong `'images/products/'`). |

---

## 4.6. File `includes/stock.php` — Nghiệp vụ Tồn Kho & Phiếu Nhập Transaction `[BE]`

- **Đường dẫn file:** [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php) (116 dòng)
- **Mục đích của file:** Cổng kiểm soát duy nhất đối với cột `products.quantity`: mọi thao tác tăng/giảm tồn kho đều phải đi qua `changeStock()` hoặc `createReceipt()` có khóa dòng `FOR UPDATE` và lưu vết vào bảng `stock_logs`.

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–8** | `<?php /** ... includes/stock.php ... */ if (!defined('_STORE_ACCESS')) ...` | Mở file PHP và kiểm tra hằng bảo vệ `_STORE_ACCESS`. |
| **11–13** | `function changeStock(int $productId, int $delta, string $type, string $reason, int $userId, ?int $receiptId = null): int { global $pdo;` | Khai báo hàm `changeStock()`: thay đổi tồn kho của sản phẩm `$productId` một lượng `$delta` (`+` hoặc `-`), với loại `$type` (`IMPORT`, `EXPORT`, `ADJUSTMENT`), lý do `$reason` và người thực hiện `$userId`. |
| **14–17** | `    $reason = trim($reason); if ($delta === 0 \|\| $reason === '' \|\| textLength($reason) > 255 \|\| !in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)) { throw new Exception(...); }` | Kiểm tra nghiêm ngặt: lượng thay đổi khác `0`, bắt buộc có lý do (`<= 255` ký tự) và loại biến động phải nằm trong 3 giá trị hợp lệ. |
| **19–20** | `    $ownTx = !$pdo->inTransaction(); if ($ownTx) { $pdo->beginTransaction(); }` | Kiểm tra thông minh: nếu bên ngoài (như `createReceipt` hoặc `products/save.php`) đã mở Transaction rồi thì dùng chung Transaction đó (`$ownTx = false`); nếu chưa mở thì tự mở `beginTransaction()` mới (`$ownTx = true`). |
| **21–26** | `    try { $row = getOne('SELECT id, quantity FROM products WHERE id = ? FOR UPDATE', [$productId]); if (!$row) { throw new Exception(...); }` | **Bước 1:** Truy vấn số lượng tồn hiện tại kèm mệnh đề `FOR UPDATE` để khóa dòng sản phẩm này trong InnoDB cho tới khi Transaction kết thúc, ngăn chặn 2 người xuất kho cùng lúc gây lệch số tồn. |
| **29–33** | `        $before = (int) $row['quantity']; $after = $before + $delta; if ($after < 0) { throw new Exception("Tồn kho không đủ (hiện còn {$before}, cần trừ " . abs($delta) . ').'); }` | **Bước 2:** Tính số lượng tồn sau biến động `$after = $before + $delta`. Nếu `$after < 0` thì ném ngoại lệ chặn đứng ngay lập tức (đảm bảo tồn kho không bao giờ âm). |
| **36** | `        execute('UPDATE products SET quantity = ? WHERE id = ?', [$after, $productId]);` | **Bước 3a:** Cập nhật số lượng tồn kho mới `$after` vào bảng `products`. |
| **37–40** | `        insert('INSERT INTO stock_logs (product_id, user_id, type, change_qty, quantity_before, quantity_after, reason, receipt_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [...]);` | **Bước 3b:** Ghi ngay 1 dòng nhật ký kiểm toán vào bảng `stock_logs` lưu rõ tồn trước (`$before`), lượng thay đổi (`$delta`), tồn sau (`$after`), lý do và mã phiếu nhập (nếu có). |
| **41–42** | `        if ($ownTx) { $pdo->commit(); } return $after;` | Nếu hàm tự mở Transaction thì gọi `commit()` xác nhận lưu vĩnh viễn và trả về số lượng tồn mới `$after`. |
| **43–46** | `    } catch (Throwable $e) { if ($ownTx && $pdo->inTransaction()) { $pdo->rollBack(); } throw $e; }` | Nếu có bất kỳ lỗi nào: hoàn tác `rollBack()` (nếu tự mở Transaction) và ném tiếp ngoại lệ ra ngoài để tầng gọi xử lý. |
| **50–58** | `function validateReceiptInput(int $supplierId, string $importDate, array $lines): void { ... }` | Kiểm tra hợp lệ đầu vào của phiếu nhập kho trước khi mở Transaction: nhà cung cấp phải tồn tại, ngày nhập đúng định dạng `Y-m-d` và không được nằm ở tương lai (`> date('Y-m-d')`). |
| **59–75** | `    if (empty($lines)) ... foreach ($lines as $line) { ... if (isset($seen[$pid])) { throw new Exception('Không được chọn trùng một sản phẩm trên nhiều dòng...'); } $seen[$pid] = true; }` | Duyệt kiểm tra từng dòng hàng trong phiếu nhập: phải có ít nhất 1 dòng, mỗi dòng có `product_id > 0`, `1 <= quantity <= 100000`, `import_price >= 0` và dùng mảng `$seen[$pid]` để chặn chọn trùng 1 sản phẩm trên nhiều dòng của cùng 1 phiếu nhập. |
| **78–83** | `function createReceipt(int $supplierId, string $importDate, array $lines, string $note, int $userId): int { ... usort($lines, fn($a, $b) => ((int) $a['product_id']) <=> ((int) $b['product_id']));` | Hàm lập phiếu nhập kho: sau khi gọi `validateReceiptInput()`, sắp xếp các dòng hàng theo thứ tự tăng dần của `product_id` trước khi khóa dòng `FOR UPDATE` — đây là kỹ thuật chuẩn để **phòng chống Deadlock** khi 2 phiếu nhập chạy song song! |
| **84–90** | `    $pdo->beginTransaction(); try { $receiptId = insert('INSERT INTO import_receipts ... VALUES (?, ?, ?, 0, ?)', ...); $receiptCode = sprintf('PN-%06d', $receiptId); $totalAmount = 0;` | Mở Transaction, tạo bản ghi đầu phiếu trong bảng `import_receipts` với tổng tiền tạm `= 0`, lấy `$receiptId` vừa tạo để định dạng mã phiếu `#PN-000001`. |
| **92–100** | `        foreach ($lines as $line) { ... $subtotal = $qty * $price; $totalAmount += $subtotal; insert('INSERT INTO import_receipt_details ...'); changeStock($pid, $qty, 'IMPORT', "Nhập kho theo phiếu #{$receiptCode}", $userId, $receiptId); }` | Duyệt từng dòng: **Backend tự tính lại** `$subtotal = $qty * $price` (không tin tưởng số tiền từ Frontend gửi lên), chèn vào bảng `import_receipt_details`, và gọi `changeStock()` để cộng tồn kho + ghi `stock_logs` gắn với `$receiptId`. |
| **103–105** | `        execute('UPDATE import_receipts SET total_amount = ? WHERE id = ?', [$totalAmount, $receiptId]); $pdo->commit(); return $receiptId;` | Cập nhật tổng tiền chính thức `$totalAmount` vào bảng `import_receipts`, gọi `$pdo->commit()` hoàn tất giao dịch và trả về `$receiptId`. |
| **106–110** | `    } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } throw $e; }` | Nếu bất kỳ dòng hàng nào bị lỗi, `rollBack()` toàn bộ phiếu nhập và tồn kho về nguyên trạng thái trước khi bấm nút. |
| **113–116** | `function countLowOrOut(): int { return (int) getValue("SELECT COUNT(*) FROM products WHERE status = 'ACTIVE' AND (quantity = 0 OR (min_stock > 0 AND quantity <= min_stock))"); }` | Đếm số lượng thiết bị đang kinh doanh (`ACTIVE`) bị hết hàng hoặc chạm ngưỡng sắp hết để hiển thị con số cảnh báo màu đỏ trên thanh menu Admin. |

---

## 4.7. Nhóm 5 File Giao Diện Dùng Chung Trong `templates/`

### 4.7.1. File `templates/header.php` (100 dòng) `[FE + BE]`
- **Đường dẫn file:** [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–8** | `<?php /** ... templates/header.php ... */ if (!defined('_STORE_ACCESS')) ...` | Phần mở đầu và chặn truy cập trực tiếp. |
| **10–15** | `$pageTitle = ...; $currentMod = $module ?? 'home'; $isAdminArea = in_array(...); $compareCount = count(getCompareIds()); $alertCount = isLogin() ? countLowOrOut() : 0; $flashes = getFlashes();` | Chuẩn bị dữ liệu cho thanh Header: tiêu đề trang, kiểm tra xem đang đứng ở phân hệ Admin hay Khách (`$isAdminArea`), đếm số sản phẩm đang so sánh (`$compareCount`), đếm số sản phẩm cần nhập hàng (`$alertCount`) và lấy danh sách thông báo Flash (`$flashes`). |
| **17–21** | `<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" ...>` | Khai báo chuẩn HTML5 tiếng Việt và thẻ responsive `viewport`. |
| **22–23** | `<meta name="csrf-token" content="<?= e(csrfToken()) ?>">` `<meta name="host-url" content="<?= e(_HOST_URL) ?>">` | **2 thẻ `<meta>` cực kỳ quan trọng**: cung cấp CSRF Token và địa chỉ gốc `_HOST_URL` cho hàm `getMetaContent()` trong `js/app.js` đọc khi gọi AJAX. |
| **24–29** | `<title>...</title><link ... Be+Vietnam+Pro><link ... bootstrap.min.css><link ... bootstrap-icons.min.css><link ... style.css></head>` | In tiêu đề trang và nạp font chữ `Be Vietnam Pro`, `Bootstrap 5.3.3 CSS`, `Bootstrap Icons 1.11.3` cùng file `templates/assets/css/style.css`. |
| **30–40** | `<body class="d-flex flex-column min-vh-100 bg-light"><nav class="navbar navbar-expand-lg navbar-dark bg-dark ...">...` | Mở thẻ `<body>` nền sáng (`bg-light`), thanh điều hướng `<nav>` cố định đầu trang (`sticky-top`), logo `ProGear Studio` dẫn về trang chủ và nút hamburger `#mainNav` cho màn hình di động. |
| **42–62** | `<?php if ($isAdminArea && isLogin()): ?> <ul class="navbar-nav ..."> ... </ul> <div ...>Cửa hàng / Đăng xuất</div>` | **Khi đang ở khu vực Quản trị (`$isAdminArea && isLogin()`)**: hiển thị 6 mục menu quản trị (`Sản phẩm` kèm badge đỏ `$alertCount`, `Danh mục`, `Thương hiệu`, `Nhà cung cấp`, `Phiếu nhập`, `Lịch sử kho`), nút ra ngoài `Cửa hàng` và form POST `Đăng xuất` có `csrfField()`. |
| **63–71** | `<?php else: ?> <form class="d-flex ..." method="get" action=".../index.php"><input type="hidden" name="module" value="catalog"><input type="hidden" name="action" value="list"><input type="search" name="q" ...>` | **Khi đang ở khu vực Khách hàng**: hiển thị ô tìm kiếm nhanh trên thanh menu gửi GET tới `?module=catalog&action=list&q=...`. |
| **72–86** | `<ul class="navbar-nav ms-auto ...">Trang chủ | Danh mục | So sánh (<span id="nav-compare-count"><?= $compareCount ?></span>/<?= MAX_COMPARE ?>) | Quản trị</ul><?php endif; ?>` | Hiển thị các mục menu của Khách hàng, trong đó thẻ `<span id="nav-compare-count">` sẽ được `js/app.js` cập nhật tức thì mỗi khi khách bấm nút So sánh AJAX. Nút `Quản trị` tự dẫn vào `products/list` (nếu đã đăng nhập) hoặc `auth/login` (nếu chưa đăng nhập). |
| **91** | `<div id="ajax-message-box" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>` | Khung cố định ở góc trên bên phải màn hình (`z-index: 1080`) để hàm `showMessage()` trong `js/app.js` chèn thông báo nổi khi thao tác AJAX. |
| **93–100** | `<main class="container py-4 flex-grow-1"><?php foreach ($flashes as $flash): ?> ... <div class="alert <?= $bs ?> alert-dismissible fade show">...</div><?php endforeach; ?>` | Mở thẻ `<main>` chứa nội dung chính của trang và duyệt hiển thị toàn bộ các thông báo Flash Message từ Session. |

### 4.7.2. File `templates/footer.php` (25 dòng) `[FE + BE]`
- **Đường dẫn file:** [`templates/footer.php`](file:///c:/xampp/htdocs/camera-store/templates/footer.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–11** | `<?php ... $currentMod = $module ?? 'home'; ?></main>` | Kiểm tra `_STORE_ACCESS`, xác định module hiện tại và đóng thẻ `</main>` đã mở ở `header.php`. |
| **13–18** | `<footer class="bg-dark text-light border-top py-4 mt-auto">...</footer>` | Hiển thị chân trang (Footer) chứa tên hệ thống ProGear Studio. |
| **20** | `<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>` | Nạp thư viện JavaScript của Bootstrap 5.3.3 (cần cho Modal, Alert dismiss, Navbar collapse). |
| **21** | `<script src="<?= e(_HOST_URL) ?>/js/app.js"></script>` | Nạp file `js/app.js` trên mọi trang (chứa `callApi`, `showMessage` và sự kiện nút So sánh). |
| **22** | `<?php if ($currentMod === 'catalog'): ?><script src="<?= e(_HOST_URL) ?>/js/catalog.js"></script><?php endif; ?>` | Chỉ nạp `js/catalog.js` khi người dùng đang ở module `catalog`. |
| **23** | `<?php if (in_array($currentMod, ['products', 'categories', 'brands', 'suppliers', 'receipts'], true)): ?><script src="<?= e(_HOST_URL) ?>/js/admin.js"></script><?php endif; ?>` | Chỉ nạp `js/admin.js` khi người dùng đang ở các trang quản trị có tương tác JS/Modal/AJAX. |
| **24–25** | `</body></html>` | Đóng thẻ `<body>` và `<html>` kết thúc tài liệu. |

### 4.7.3. File `templates/product_card.php` (45 dòng) `[FE + BE]`
- **Đường dẫn file:** [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–9** | `<?php /** ... templates/product_card.php ... */ if (!defined('_STORE_ACCESS')) ...` | Phần mở đầu và chặn truy cập trực tiếp. |
| **10–13** | `$compareIds = $compareIds ?? getCompareIds(); $inCompare = in_array((int) $product['id'], $compareIds, true); $detailLink = url('catalog', 'detail', ['id' => (int) $product['id']]); $specs = $product['specs'] ?? [];` | Kiểm tra xem sản phẩm hiện tại đã nằm trong danh sách so sánh chưa (`$inCompare`), tạo link chi tiết sản phẩm `$detailLink` và lấy mảng 3 thông số kỹ thuật tóm tắt `$specs`. |
| **15–18** | `<div class="card h-100 product-card shadow-sm"><a href="<?= e($detailLink) ?>" ...><img src="<?= e(imageUrl($product['image'] ?? '')) ?>" ... loading="lazy"></a>` | Mở khung thẻ `.card`, hiển thị ảnh đại diện sản phẩm có `loading="lazy"` bọc trong link dẫn tới trang chi tiết. |
| **19–25** | `<div class="card-body d-flex flex-column"> ... <span class="badge ..."><?= e($product['code']) ?></span> <?= stockBadge($product) ?> ... <h6 class="card-title"><a href="<?= e($detailLink) ?>"><?= e($product['name']) ?></a></h6>` | Hiển thị mã SKU, nhãn tình trạng tồn kho (`stockBadge`), tên thương hiệu, tên danh mục và tên sản phẩm. |
| **27–33** | `<?php if (!empty($specs)): ?><ul class="list-unstyled small ..."><?php foreach ($specs as $spec): ?><li><strong><?= e($spec['spec_name']) ?>:</strong> <?= e($spec['spec_value']) ?></li><?php endforeach; ?></ul><?php endif; ?>` | In tối đa 3 thông số kỹ thuật nổi bật ngay trên thẻ sản phẩm (nhờ hàm `attachSpecs()`). |
| **35–44** | `<div class="mt-auto pt-2 border-top ..."><span class="fs-6 fw-bold text-primary"><?= e(formatMoney($product['price'])) ?></span> ... <button type="button" class="btn btn-sm ... btn-compare" data-product-id="<?= (int) $product['id'] ?>">...</button><a href="<?= e($detailLink) ?>" ...>Chi tiết</a></div></div></div>` | Phần chân thẻ luôn đẩy sát đáy (`mt-auto`): hiển thị giá tiền, nút **So sánh** AJAX (`.btn-compare` mang `data-product-id`) và nút **Chi tiết**. |

### 4.7.4. File `templates/product_grid.php` (37 dòng) `[FE + BE]`
- **Đường dẫn file:** [`templates/product_grid.php`](file:///c:/xampp/htdocs/camera-store/templates/product_grid.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–16** | `<?php ... $items = $result['items'] ?? []; $total = (int) ($result['total'] ?? 0); $page = (int) ($result['page'] ?? 1); $pages = (int) ($result['pages'] ?? 1); $compareIds = getCompareIds(); $filterParams = $filterParams ?? []; ?>` | Giải nén dữ liệu từ mảng `$result` do `findProducts()` trả về. |
| **17–21** | `<div class="d-flex ...">Tìm thấy <strong class="text-dark"><?= $total ?></strong> thiết bị phù hợp <?= $pages > 1 ? "(Trang {$page}/{$pages})" : '' ?></div>` | Hiển thị tổng số sản phẩm khớp bộ lọc và số trang hiện tại. |
| **23–29** | `<?php if (empty($items)): ?><div class="card bg-white shadow-sm p-5 text-center">...<h5>Không tìm thấy thiết bị nào phù hợp</h5>...<a href="<?= e(url('catalog', 'list')) ?>" ...>Xóa toàn bộ bộ lọc</a></div>` | Nếu không có sản phẩm nào khớp điều kiện lọc: hiển thị hộp thông báo trống kèm nút `Xóa toàn bộ bộ lọc`. |
| **30–35** | `<?php else: ?><div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3"><?php foreach ($items as $product): ?><div class="col"><?php require ROOT_DIR . '/templates/product_card.php'; ?></div><?php endforeach; ?></div>` | Nếu có sản phẩm: lặp qua từng `$product` và nạp `templates/product_card.php` trong lưới 3 cột (`row-cols-lg-3`). |
| **36–37** | `<?= renderPagination($page, $pages, array_merge($filterParams, ['module' => 'catalog', 'action' => 'list'])) ?><?php endif; ?>` | Vẽ thanh phân trang giữ nguyên các tham số lọc trong `$filterParams`. |

### 4.7.5. File `templates/assets/css/style.css` (24 dòng) `[FE]`
- **Đường dẫn file:** [`templates/assets/css/style.css`](file:///c:/xampp/htdocs/camera-store/templates/assets/css/style.css)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–5** | `/* ... style.css - CSS TỐI GIẢN BỔ TRỢ CHO BOOTSTRAP 5.3 ... */` | Chú thích đầu file CSS. |
| **7–14** | `.product-thumb-wrap { display: flex; align-items: center; justify-content: center; height: 190px; padding: 1rem; background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; }` | Cố định chiều cao vùng chứa ảnh trên thẻ sản phẩm là `190px` và căn giữa ảnh theo cả 2 chiều để các thẻ luôn bằng nhau. |
| **16–20** | `.product-thumb { max-height: 160px; width: auto; max-width: 100%; object-fit: contain; }` | Giữ nguyên tỷ lệ ảnh thiết bị (`object-fit: contain`), không bị méo hay cắt mất góc máy ảnh/ống kính. |
| **22–24** | `.is-loading { opacity: 0.5; pointer-events: none; transition: opacity 0.15s ease; }` | Hiệu ứng làm mờ 50% và khóa click tạm thời trên `#catalog-grid-box` trong lúc đang chờ phản hồi AJAX từ `api/products.php`. |


---

## 4.8. File `modules/home/index.php` — Trang Chủ Cửa Hàng `[FE + BE]`

- **Đường dẫn file:** [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) (93 dòng)
- **Mục đích của file:** Truy vấn danh sách danh mục gốc kèm tổng số thiết bị `ACTIVE` (bao gồm cả sản phẩm nằm trong danh mục con), lấy 6 sản phẩm mới cập nhật nhất và danh sách sản phẩm đã xem gần đây để hiển thị trên Trang chủ.

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–8** | `<?php /** ... modules/home/index.php ... */ if (!defined('_STORE_ACCESS')) ...` | Phần mở đầu và chặn truy cập trực tiếp. |
| **11–16** | `$categories = getAll("SELECT c.id, c.name, c.description, (SELECT COUNT(*) FROM products p WHERE p.status = 'ACTIVE' AND (p.category_id = c.id OR p.category_id IN (SELECT sub.id FROM categories sub WHERE sub.parent_id = c.id))) AS active_count FROM categories c WHERE c.parent_id IS NULL ORDER BY c.id ASC");` | Truy vấn các danh mục gốc (`parent_id IS NULL`) kèm subquery đếm tổng số sản phẩm đang kinh doanh thuộc chính danh mục đó hoặc thuộc các danh mục con của nó. |
| **19–22** | `$latestResult = findProducts(['sort' => 'newest'], true, 1, 6); $latestProducts = $latestResult['items']; $compareIds = getCompareIds(); $recentProducts = getRecentProducts();` | Gọi `findProducts()` lấy 6 thiết bị `ACTIVE` mới nhất, lấy danh sách ID đang so sánh và danh sách sản phẩm vừa xem trong Session. |
| **24–25** | `$pageTitle = '...'; require ROOT_DIR . '/templates/header.php';` | Đặt tiêu đề trang và nạp `templates/header.php`. |
| **28–41** | `<section class="p-4 p-md-5 mb-4 rounded-3 bg-white border shadow-sm"> ... <a href="<?= e(url('catalog', 'list')) ?>" ...>Khám phá Danh mục</a> <a href="<?= e(url('compare', 'index')) ?>" ...>So sánh Thiết bị</a> ... </section>` | Khối Hero Banner giới thiệu hệ thống với 2 nút hành động chính dẫn sang trang Danh mục và trang So sánh. |
| **43–59** | `<section class="mb-5"> ... <?php foreach ($categories as $cat): ?> ... <a href="<?= e(url('catalog', 'list', ['category_id' => (int) $cat['id']])) ?>" ...><?= e($cat['name']) ?> ... <?= (int) $cat['active_count'] ?> thiết bị</a> ... <?php endforeach; ?></section>` | Lưới 5 cột hiển thị các thẻ Danh mục gốc; bấm vào thẻ nào sẽ lọc ngay sản phẩm thuộc nhánh danh mục đó. |
| **61–71** | `<section class="mb-5"> ... <?php foreach ($latestProducts as $product): ?><div class="col"><?php require ROOT_DIR . '/templates/product_card.php'; ?></div><?php endforeach; ?> ... </section>` | Lưới 3 cột hiển thị 6 thiết bị mới cập nhật nhất bằng cách tái sử dụng `templates/product_card.php`. |
| **73–91** | `<?php if (!empty($recentProducts)): ?><section class="mb-4"> ... <form method="post" action="<?= e(url('catalog', 'clear_recent')) ?>"><?= csrfField() ?><button type="submit" ...>Xóa lịch sử xem</button></form> ... <?php foreach ($recentProducts as $recent): ?> ... <?php endforeach; ?></section><?php endif; ?>` | Khu vực "Đã xem gần đây" (chỉ hiện khi `$_SESSION['recent']` có sản phẩm): gồm nút POST `Xóa lịch sử xem` và danh sách các thẻ sản phẩm rút gọn. |
| **93** | `<?php require ROOT_DIR . '/templates/footer.php'; ?>` | Nạp chân trang và các file JS. |

---

## 4.9. Nhóm 3 File Module Danh Mục Khách Hàng (`modules/catalog/`)

### 4.9.1. File `modules/catalog/list.php` (93 dòng) `[FE + BE]`
- **Đường dẫn file:** [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–8** | `<?php /** ... modules/catalog/list.php ... */ if (!defined('_STORE_ACCESS')) ...` | Phần mở đầu và chặn truy cập trực tiếp. |
| **11–13** | `$rawBrands = $_GET['brand_ids'] ?? []; $selectedBrands = array_values(array_filter(array_map('intval', ...))); $filterParams = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_ids' => $selectedBrands, 'price_min' => get('price_min'), 'price_max' => get('price_max'), 'stock' => get('stock'), 'sort' => get('sort', 'newest')];` | Đọc và làm sạch 7 tiêu chí lọc từ thanh địa chỉ URL (`$_GET`), hỗ trợ chọn nhiều thương hiệu cùng lúc qua mảng `brand_ids[]`. |
| **16–20** | `$result = findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP); $categories = getCategoryTree(); $brands = getAll('SELECT id, name FROM brands ORDER BY name ASC'); ... require ROOT_DIR . '/templates/header.php';` | Truy vấn danh sách sản phẩm khớp bộ lọc (9 sản phẩm/trang), lấy cây danh mục 2 cấp và danh sách thương hiệu để đổ vào cột bộ lọc bên trái. |
| **28–43** | `<div class="row g-4"><div class="col-lg-3"><form method="get" action="..." id="catalog-filter-form" ...><input type="hidden" name="module" value="catalog"><input type="hidden" name="action" value="list"><input type="hidden" name="page" id="catalog-page-input" value="1"> ... <input type="search" name="q" id="catalog-search-input" ...> <select name="category_id" ...>` | Mở form bộ lọc `#catalog-filter-form` ở cột trái (`col-lg-3`): gồm ô ẩn `#catalog-page-input`, ô từ khóa `#catalog-search-input` và dropdown chọn Danh mục 2 cấp. |
| **44–55** | `<div class="mb-3"><label ...>Thương hiệu (chọn nhiều)</label><div class="border shadow-sm rounded p-2 bg-dark" ...><?php foreach ($brands as $brand): ?> ... <input class="form-check-input" type="checkbox" name="brand_ids[]" value="<?= $bId ?>" ...><?php endforeach; ?></div></div>` | Khung cuộn chứa danh sách các checkbox `brand_ids[]` cho phép khách hàng tích chọn nhiều hãng cùng lúc. |
| **56–85** | `<input type="number" name="price_min" ...><input type="number" name="price_max" ...><select name="stock" ...><select name="sort" ...><button type="submit" class="btn btn-primary btn-sm">Áp dụng bộ lọc</button><a href="<?= e(url('catalog', 'list')) ?>" ...>Đặt lại mặc định</a></form>` | Các ô lọc khoảng giá (`price_min`, `price_max`), tình trạng tồn kho (`stock`), thứ tự sắp xếp (`sort`), nút submit `Áp dụng bộ lọc` và nút `Đặt lại mặc định`. |
| **88–93** | `<div class="col-lg-9"><div id="catalog-grid-box"><?php require ROOT_DIR . '/templates/product_grid.php'; ?></div></div></div><?php require ROOT_DIR . '/templates/footer.php'; ?>` | Cột phải (`col-lg-9`) chứa `#catalog-grid-box` nạp `templates/product_grid.php` (khi lọc AJAX, `js/catalog.js` sẽ thay thế `gridBox.innerHTML` tại đây). |

### 4.9.2. File `modules/catalog/detail.php` (133 dòng) `[FE + BE]`
- **Đường dẫn file:** [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **12–19** | `$productId = getInt('id'); $product = getOne("SELECT p.*, c.name AS category_name, b.name AS brand_name, s.name AS supplier_name FROM products p JOIN categories c ... LEFT JOIN brands b ... JOIN suppliers s ... WHERE p.id = ? AND p.status = 'ACTIVE'", [$productId]);` | Truy vấn thông tin sản phẩm đang kinh doanh (`ACTIVE`) theo `id` kèm tên danh mục, thương hiệu và nhà phân phối. |
| **21–28** | `if (!$product) { http_response_code(404); ... exit; }` | Nếu sản phẩm không tồn tại hoặc đã ngừng kinh doanh (`INACTIVE`) thì trả về mã HTTP `404` và giao diện báo không tìm thấy thiết bị. |
| **31–34** | `pushRecent($productId); $specs = getAll('SELECT spec_name, spec_value FROM product_specs WHERE product_id = ? ORDER BY id ASC', [$productId]); $compareIds = getCompareIds(); $inCompare = in_array($productId, $compareIds, true);` | Ghi nhận sản phẩm vào lịch sử đã xem (`$_SESSION['recent']`), lấy toàn bộ bảng thông số kỹ thuật từ `product_specs` và kiểm tra trạng thái nút So sánh. |
| **36–43** | `$mountValue = ''; foreach ($specs as $spec) { if (mb_strtolower(trim($spec['spec_name']), 'UTF-8') === 'ngàm') { $mountValue = trim($spec['spec_value']); break; } }` | **Thuật toán gợi ý thông minh (Bước 1):** Quét danh sách thông số kỹ thuật của sản phẩm để tìm giá trị của thông số `"Ngàm"` (ví dụ: `Sony E`, `Canon RF`, `Nikon Z`, `Bowens`). |
| **45–55** | `if ($mountValue !== '') { $relatedProducts = getAll("SELECT DISTINCT p.*, ... FROM products p ... JOIN product_specs ps ON ps.product_id = p.id WHERE p.status = 'ACTIVE' AND p.id <> ? AND p.category_id <> ? AND ps.spec_name = 'Ngàm' AND ps.spec_value = ? ORDER BY (p.quantity > 0) DESC, p.updated_at DESC LIMIT 4", ...); }` | **Thuật toán gợi ý thông minh (Bước 2):** Nếu sản phẩm có thông số Ngàm, tìm tối đa 4 thiết bị **ở danh mục khác** (`p.category_id <> ?`) nhưng có **cùng giá trị Ngàm** (ví dụ: đang xem thân máy `Sony E` sẽ gợi ý ống kính `Sony E`), ưu tiên thiết bị còn hàng lên trước (`(p.quantity > 0) DESC`). |
| **56–65** | `if (empty($relatedProducts)) { $relatedProducts = getAll("... WHERE p.status = 'ACTIVE' AND p.id <> ? AND p.category_id = ? ... LIMIT 4", ...); } attachSpecs($relatedProducts);` | **Fallback dự phòng:** Nếu sản phẩm không có thông số Ngàm (như chân máy, thẻ nhớ, tủ chống ẩm), hệ thống tự động gợi ý 4 sản phẩm cùng danh mục và gắn thông số tóm tắt qua `attachSpecs()`. |
| **71–106** | `<nav aria-label="breadcrumb">...</nav><div class="card ..."> ... <button type="button" class="btn ... btn-compare" data-product-id="<?= $productId ?>">...</button><a href="<?= e(url('compare', 'index')) ?>" ...>Mở bảng so sánh</a></div>` | Hiển thị thanh đường dẫn Breadcrumb, khung ảnh lớn, mã SKU, badge tồn kho, badge Ngàm, giá bán, mô tả, nút `Thêm vào so sánh` (`.btn-compare`) và nút `Mở bảng so sánh`. |
| **108–120** | `<div class="card bg-white shadow-sm mb-5"> ... <table class="table table-striped mb-0"> ... <?php foreach ($specs as $spec): ?><tr><th><?= e($spec['spec_name']) ?></th><td><?= e($spec['spec_value']) ?></td></tr><?php endforeach; ?></table></div>` | Bảng hiển thị toàn bộ thông số kỹ thuật chi tiết của thiết bị. |
| **122–133** | `<?php if (!empty($relatedProducts)): ?><section class="mb-4"> ... <?php foreach ($relatedProducts as $product): ?><div class="col"><?php require ROOT_DIR . '/templates/product_card.php'; ?></div><?php endforeach; ?></section><?php endif; ?><?php require ROOT_DIR . '/templates/footer.php'; ?>` | Hiển thị lưới 4 thiết bị tương thích cùng Ngàm (hoặc cùng danh mục) ở cuối trang. |

### 4.9.3. File `modules/catalog/clear_recent.php` (21 dòng) `[BE]`
- **Đường dẫn file:** [`modules/catalog/clear_recent.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/clear_recent.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **1–15** | `<?php ... if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }` | Mở file PHP và chặn truy cập trực tiếp. |
| **17–18** | `unset($_SESSION['recent']); setFlash('info', 'Đã xóa danh sách thiết bị đã xem gần đây.');` | Xóa mảng `$_SESSION['recent']` và ghi thông báo Flash. |
| **21** | `redirectTo('home');` | Chuyển hướng trình duyệt quay về Trang chủ. |

---

## 4.10. File `modules/compare/index.php` — Bảng So Sánh Thiết Bị `[FE + BE]`

- **Đường dẫn file:** [`modules/compare/index.php`](file:///c:/xampp/htdocs/camera-store/modules/compare/index.php) (88 dòng)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–14** | `$compareIds = getCompareIds(); $products = []; $allSpecs = []; $specMap = [];` | Lấy mảng ID các sản phẩm đang chọn so sánh (tối đa 3 thiết bị `ACTIVE`). |
| **16–22** | `if (!empty($compareIds)) { $marks = implode(',', array_fill(0, count($compareIds), '?')); $rows = getAll("SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p ... WHERE p.status = 'ACTIVE' AND p.id IN ($marks)", $compareIds); ... }` | Truy vấn thông tin cơ bản của các sản phẩm đang so sánh và giữ đúng thứ tự người dùng đã chọn. |
| **23–29** | `    $specRows = getAll("SELECT product_id, spec_name, spec_value FROM product_specs WHERE product_id IN ($marks) ORDER BY id ASC", $compareIds); foreach ($specRows as $sr) { $sName = trim($sr['spec_name']); $specMap[(int) $sr['product_id']][$sName] = $sr['spec_value']; if (!in_array($sName, $allSpecs, true)) { $allSpecs[] = $sName; } } }` | Truy vấn toàn bộ thông số của các máy đang chọn, gom vào ma trận 2 chiều `$specMap[$productId][$specName]` và hợp nhất tất cả tên thông số duy nhất vào mảng `$allSpecs`. |
| **35–51** | `<button type="button" class="btn btn-outline-danger btn-sm btn-compare-clear">Xóa toàn bộ</button> ... <?php if (count($products) < 2): ?><div class="alert alert-warning ...">Bạn cần chọn ít nhất 2 thiết bị...</div><?php endif; ?>` | Thanh tiêu đề có nút `.btn-compare-clear` (xóa sạch bảng so sánh qua AJAX) và hộp nhắc nhở nếu mới chọn dưới 2 thiết bị. |
| **53–86** | `<table class="table table-bordered align-middle mb-0"><thead>...<button type="button" class="btn btn-sm btn-outline-danger btn-compare-remove" data-product-id="<?= (int) $p['id'] ?>">Bỏ khỏi so sánh</button>...</thead><tbody>...<?php foreach ($allSpecs as $specName): ?><tr><th><?= e($specName) ?></th><?php foreach ($products as $p): ?><td><?= e($specMap[(int) $p['id']][$specName] ?? '—') ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table>` | Vẽ bảng đối chiếu trực quan: mỗi cột là 1 thiết bị (kèm nút `.btn-compare-remove`), mỗi hàng là 1 tiêu chí thông số (nếu thiết bị nào không có thông số đó thì hiển thị dấu gạch ngang `'—'`). |

---

## 4.11. Nhóm 2 File Module Xác Thực (`modules/auth/`)

### 4.11.1. File `modules/auth/login.php` (63 dòng) `[FE + BE]`
- **Đường dẫn file:** [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11** | `if (isLogin()) { redirectTo('products', 'list'); }` | Nếu quản trị viên đã đăng nhập rồi thì chuyển thẳng vào trang Quản lý sản phẩm. |
| **14–20** | `if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') { $username = post('username'); $password = (string) ($_POST['password'] ?? ''); if ($username === '' \|\| $password === '') { setFlash('error', ...); redirectTo('auth', 'login'); }` | Khi người dùng bấm nút Đăng nhập (`POST`): kiểm tra không để trống `username` và `password`. |
| **23–25** | `    $user = getOne('SELECT id, username, password, full_name, email, role, status FROM users WHERE username = ?', [$username]); $dummyHash = '$2y$10$RgDTmqJERaqj4yyEoLaAXeQIVu.kx44BDlprAP6AxyV29ORyFPvEO'; $passwordOk = password_verify($password, $user ? (string) $user['password'] : $dummyHash);` | Tìm tài khoản theo `username`. Đặc biệt: luôn gọi `password_verify()` với `$dummyHash` ngay cả khi không tìm thấy `$user` để thời gian phản hồi luôn bằng nhau (chống Timing Attack dò tên tài khoản). |
| **27–30** | `    if (!$user \|\| !$passwordOk \|\| $user['role'] !== 'ADMIN' \|\| $user['status'] !== 'ACTIVE') { setFlash('error', 'Sai tên đăng nhập hoặc mật khẩu.'); redirectTo('auth', 'login'); }` | Nếu sai tài khoản, sai mật khẩu, không phải quyền `ADMIN` hoặc tài khoản bị khóa thì báo lỗi chung và quay lại form đăng nhập. |
| **33–37** | `    session_regenerate_id(true); $_SESSION['user'] = ['id' => (int) $user['id'], 'username' => $user['username'], 'full_name' => $user['full_name'], 'email' => $user['email'], 'role' => $user['role']]; setFlash('success', ...); redirectTo('products', 'list'); }` | Khi đăng nhập thành công: tạo lại Session ID mới (`session_regenerate_id(true)` chống Session Fixation), lưu thông tin vào `$_SESSION['user']` (không lưu mật khẩu) và chuyển vào trang Quản lý sản phẩm. |
| **39–63** | `$pageTitle = '...'; require ROOT_DIR . '/templates/header.php'; ... <form method="post" action="<?= e(url('auth', 'login')) ?>"> <?= csrfField() ?> ... </form> ...` | Phần giao diện HTML hiển thị thẻ đăng nhập có `csrfField()`, ô `username`, ô `password` và nút `Đăng nhập hệ thống`. |

### 4.11.2. File `modules/auth/logout.php` (41 dòng) `[BE]`
- **Đường dẫn file:** [`modules/auth/logout.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/logout.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **17–20** | `if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { setFlash('warning', 'Thao tác đăng xuất phải thực hiện qua nút Đăng xuất.'); redirectTo('home'); }` | Chặn truy cập bằng phương thức `GET` (chỉ cho phép `POST` từ form đăng xuất có CSRF token). |
| **23–36** | `$_SESSION = []; if (ini_get('session.use_cookies')) { $params = session_get_cookie_params(); setcookie(session_name(), '', time() - 42000, ...); } session_destroy();` | Xóa sạch mảng `$_SESSION`, đặt thời gian hết hạn của cookie phiên về quá khứ (`time() - 42000`) để trình duyệt xóa cookie và hủy phiên trên máy chủ (`session_destroy()`). |
| **39–41** | `session_start(); setFlash('success', 'Đã đăng xuất khỏi phiên quản trị.'); redirectTo('home');` | Mở phiên mới sạch để ghi thông báo Flash thành công rồi chuyển hướng về Trang chủ. |

---

## 4.12. Nhóm 4 File Module API AJAX (`modules/api/`)

### 4.12.1. File `modules/api/products.php` (22 dòng) `[BE]`
- **Đường dẫn file:** [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–13** | `$rawBrands = $_GET['brand_ids'] ?? []; $selectedBrands = ...; $filterParams = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_ids' => $selectedBrands, 'price_min' => get('price_min'), 'price_max' => get('price_max'), 'stock' => get('stock'), 'sort' => get('sort', 'newest')];` | Đọc bộ tham số lọc từ query string giống hệt `modules/catalog/list.php`. |
| **16–19** | `$result = findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP); ob_start(); require ROOT_DIR . '/templates/product_grid.php'; $gridHtml = ob_get_clean();` | Truy vấn danh sách sản phẩm khớp lọc, mở bộ đệm đầu ra `ob_start()`, nạp `templates/product_grid.php` và thu toàn bộ chuỗi HTML vừa vẽ vào biến `$gridHtml`. |
| **22** | `jsonResponse(['ok' => true, 'html' => $gridHtml, 'total' => (int) $result['total'], 'page' => (int) $result['page'], 'pages' => (int) $result['pages']]);` | Trả về đối tượng JSON chứa chuỗi HTML lưới sản phẩm để `js/catalog.js` gán thẳng vào `gridBox.innerHTML`. |

### 4.12.2. File `modules/api/compare.php` (48 dòng) `[BE]`
- **Đường dẫn file:** [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–14** | `$rawBody = file_get_contents('php://input'); $jsonIn = ...; $act = trim((string) ($_POST['action'] ?? ($jsonIn['action'] ?? 'toggle'))); $prodId = (int) ($_POST['product_id'] ?? ($jsonIn['product_id'] ?? 0));` | Đọc lệnh thao tác `$act` (`toggle`, `remove`, `clear`) và mã sản phẩm `$prodId` từ `$_POST` (FormData) hoặc JSON body. |
| **17–20** | `if ($act === 'clear') { $_SESSION['compare'] = []; jsonResponse(['ok' => true, 'count' => 0, ...]); }` | Nếu `$act === 'clear'`: xóa trắng danh sách so sánh trong Session và trả JSON `count: 0`. |
| **21–26** | `if ($act === 'remove') { $_SESSION['compare'] = array_values(array_filter($current, fn($id) => $id !== $prodId)); $validIds = getCompareIds(); jsonResponse(['ok' => true, 'count' => count($validIds), ...]); }` | Nếu `$act === 'remove'`: loại bỏ `$prodId` khỏi mảng `$_SESSION['compare']` và trả JSON. |
| **29–37** | `$validIds = getCompareIds(); if ($prodId <= 0) { jsonResponse(..., 422); } if (in_array($prodId, $validIds, true)) { $_SESSION['compare'] = ...; jsonResponse(['ok' => true, ..., 'in_compare' => false, 'message' => 'Đã gỡ thiết bị khỏi bảng so sánh.']); }` | Khi `$act === 'toggle'`: nếu sản phẩm đã có trong danh sách thì gỡ ra và trả về `in_compare: false`. |
| **38–40** | `if (count($validIds) >= MAX_COMPARE) { jsonResponse(['ok' => false, ..., 'message' => 'Chỉ được so sánh tối đa ' . MAX_COMPARE . ' thiết bị cùng lúc.'], 422); }` | Nếu danh sách đã đủ 3 thiết bị (`MAX_COMPARE = 3`) mà bấm chọn thêm thiết bị thứ 4 thì chặn lại bằng mã HTTP `422`. |
| **42–48** | `$activeProduct = getOne("SELECT id, name FROM products WHERE id = ? AND status = 'ACTIVE'", [$prodId]); if (!$activeProduct) { jsonResponse(..., 404); } $validIds[] = $prodId; $_SESSION['compare'] = $validIds; jsonResponse(['ok' => true, 'count' => count($validIds), 'in_compare' => true, ...]);` | Kiểm tra sản phẩm tồn tại và đang `ACTIVE` trong CSDL, thêm vào `$_SESSION['compare']` và trả JSON `in_compare: true`. |

### 4.12.3. File `modules/api/sku_check.php` (20 dòng) `[BE]`
- **Đường dẫn file:** [`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–13** | `$code = strtoupper(get('code')); $productId = getInt('id'); if ($code === '') { jsonResponse(['ok' => true, 'exists' => false, 'message' => '']); }` | Đọc mã SKU cần kiểm tra (chuẩn hóa chữ in hoa) và ID sản phẩm hiện tại (để loại trừ chính nó khi đang ở chế độ Sửa). |
| **16–20** | `$existing = getOne('SELECT id, name FROM products WHERE code = ? AND id <> ?', [$code, $productId]); if ($existing) { jsonResponse(['ok' => true, 'exists' => true, 'message' => 'Mã SKU "' . $code . '" đã được dùng cho: ' . $existing['name']]); } jsonResponse(['ok' => true, 'exists' => false, 'message' => 'Mã SKU "' . $code . '" hợp lệ, có thể sử dụng.']);` | Truy vấn bảng `products`: nếu trùng mã SKU thì trả `exists: true` kèm tên sản phẩm bị trùng; nếu chưa trùng trả `exists: false`. |

### 4.12.4. File `modules/api/quick_edit.php` (39 dòng) `[BE]`
- **Đường dẫn file:** [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–14** | `$rawBody = file_get_contents('php://input'); ... $input = !empty($_POST) ? $_POST : ...;` | Đọc dữ liệu gửi lên từ `js/admin.js`. |
| **16–18** | `if (array_key_exists('quantity', $input)) { jsonResponse(['ok' => false, 'message' => 'Không được phép sửa trực tiếp số lượng tồn kho qua chức năng sửa nhanh.'], 422); }` | **Chốt chặn bảo vệ bất biến tồn kho:** Nếu ai đó cố tình giả mạo request gửi thêm trường `quantity` vào API sửa nhanh, hệ thống lập tức từ chối với mã `422`. |
| **21–32** | `$productId = ...; $price = ...; $minStock = ...; $status = ...; if ($productId <= 0 \|\| $price < 0 \|\| $minStock < 0 \|\| !in_array($status, ['ACTIVE', 'INACTIVE'], true)) { jsonResponse(..., 422); } $product = getOne('SELECT id, name, quantity FROM products WHERE id = ?', [$productId]); if (!$product) { jsonResponse(..., 404); }` | Kiểm tra hợp lệ `price >= 0`, `min_stock >= 0`, `status` thuộc `['ACTIVE', 'INACTIVE']` và sản phẩm tồn tại trong CSDL. |
| **35–39** | `execute('UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?', [$price, $minStock, $status, $productId]); $info = stockInfo(...); $rowClass = ...; $badge = stockBadge(...); jsonResponse(['ok' => true, 'message' => ..., 'badge_html' => $badge, 'row_class' => $rowClass]);` | Cập nhật 3 cột `price`, `min_stock`, `status`; tính lại màu dòng `$rowClass` và nhãn `$badge` mới (vì khi đổi ngưỡng `min_stock` hoặc `status` thì nhãn tồn kho có thể đổi từ "Còn hàng" sang "Sắp hết" hoặc "Ngừng kinh doanh") rồi trả về cho JS cập nhật DOM. |

---

## 4.13. Nhóm 6 File Module Quản Lý Sản Phẩm (`modules/products/`)

### 4.13.1. File `modules/products/list.php` (149 dòng) `[FE + BE]`
- **Đường dẫn file:** [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–17** | `$filters = ['q' => get('q'), 'category_id' => getInt('category_id'), 'brand_id' => getInt('brand_id'), 'stock' => get('stock'), 'status' => get('status'), 'sort' => get('sort', 'newest')]; $result = findProducts($filters, false, getInt('page', 1), PER_PAGE_ADMIN); ...` | Đọc 6 tham số lọc từ URL và gọi `findProducts($filters, false, ...)` (`$isShop = false` để lấy cả sản phẩm `ACTIVE` lẫn `INACTIVE`, phân trang 10 dòng/trang). |
| **20–30** | `<a href="<?= e(url('products', 'list', ['stock' => 'alert'])) ?>" ...>Lọc nhanh: Sắp hết / Hết hàng</a> <a href="<?= e(url('products', 'export', $filters)) ?>" ...>Xuất CSV theo bộ lọc</a> <a href="<?= e(url('products', 'form')) ?>" ...>Thêm sản phẩm mới</a>` | Thanh công cụ đầu trang gồm 3 nút: Lọc nhanh sản phẩm cần nhập hàng, Xuất file CSV theo đúng bộ lọc đang chọn và Thêm sản phẩm mới. |
| **32–81** | `<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card ..."><input type="hidden" name="module" value="products"><input type="hidden" name="action" value="list"> ... <button type="submit" class="btn btn-primary btn-sm px-3">Lọc</button></form>` | Biểu mẫu lọc sản phẩm Admin theo phương thức `GET` truyền thống (gồm 6 ô: `q`, `category_id`, `brand_id`, `stock`, `status`, `sort` và nút `Lọc`). |
| **83–118** | `<table class="table table-hover align-middle mb-0"> ... <?php foreach ($products as $p): ?> ... <tr class="<?= $rowClass ?>" data-product-id="<?= (int) $p['id'] ?>"> ... <input type="number" class="... quick-price" ... data-original="..."> ... <input type="number" class="... quick-min-stock" ... data-original="..."> ... <select class="... quick-status" data-original="..."> ... <button type="button" class="... btn-quick-save" data-id="<?= (int) $p['id'] ?>">...</button><button type="button" class="... btn-open-adjust" data-bs-toggle="modal" data-bs-target="#adjustModal" ...>...</button><a href="<?= e(url('products', 'form', ['id' => (int) $p['id']])) ?>" ...>...</a><button type="button" class="... btn-open-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" ...>...</button></tr><?php endforeach; ?></table>` | Bảng danh sách sản phẩm: tự động tô màu dòng (`table-danger` khi hết hàng, `table-warning` khi sắp hết), chứa 3 ô sửa nhanh kèm thuộc tính `data-original` (để hoàn tác nếu lưu AJAX lỗi) và 4 nút thao tác trên mỗi dòng. |
| **120** | `<?= renderPagination($result['page'], $result['pages'], array_merge($filters, ['module' => 'products', 'action' => 'list'])) ?>` | In thanh phân trang giữ nguyên 6 tiêu chí lọc. |
| **122–136** | `<div class="modal fade" id="adjustModal" ...><form method="post" action="<?= e(url('products', 'adjust')) ?>" ...><?= csrfField() ?><input type="hidden" name="product_id" id="adjust-product-id" value="0"> ... <select name="adjust_type" ...><input type="number" name="quantity" ...><input type="text" name="reason" ...><button type="submit" class="btn btn-primary">Ghi nhận</button></form></div>` | Hộp thoại Modal `#adjustModal` để thực hiện Xuất kho (`EXPORT`) hoặc Điều chỉnh kiểm kê (`ADJUSTMENT_ADD` / `ADJUSTMENT_SUB`). |
| **138–147** | `<div class="modal fade" id="deleteModal" ...><form method="post" action="<?= e(url('products', 'delete')) ?>" ...><?= csrfField() ?><input type="hidden" name="id" id="delete-target-id" value="0"> ... <button type="submit" class="btn btn-danger">Xác nhận</button></form></div>` | Hộp thoại Modal `#deleteModal` xác nhận xóa sản phẩm. |

### 4.13.2. File `modules/products/form.php` (125 dòng) `[FE + BE]`
- **Đường dẫn file:** [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–17** | `$productId = getInt('id'); $product = $productId > 0 ? getOne('SELECT * FROM products WHERE id = ?', [$productId]) : null; if ($productId > 0 && !$product) { setFlash('error', ...); redirectTo('products', 'list'); } $isEdit = ($product !== null);` | Kiểm tra tham số `?id=`: nếu có ID hợp lệ thì bật chế độ Chỉnh sửa (`$isEdit = true`), nếu không có ID thì ở chế độ Thêm mới (`$isEdit = false`). |
| **20–24** | `$categories = getCategoryTree(); $brands = getAll(...); $suppliers = getAll(...); $specs = $isEdit ? getAll('SELECT spec_name, spec_value FROM product_specs WHERE product_id = ? ORDER BY id ASC', [$productId]) : [['spec_name' => 'Ngàm', 'spec_value' => ''], ['spec_name' => 'Cảm biến', 'spec_value' => '']];` | Lấy danh mục, thương hiệu, nhà cung cấp và danh sách thông số kỹ thuật hiện có (khi thêm mới thì gợi ý sẵn 2 dòng `Ngàm` và `Cảm biến`). |
| **35–74** | `<form method="post" action="<?= e(url('products', 'save')) ?>" enctype="multipart/form-data"><?= csrfField() ?><input type="hidden" name="id" id="product-id" ...> ... <input type="text" id="sku-input" name="code" ...><div id="sku-feedback" ...></div> ...` | Phần 1 của biểu mẫu: nhập Mã SKU (`#sku-input` có kiểm tra trùng AJAX), Tên thiết bị, Danh mục, Thương hiệu, Nhà cung cấp và Mô tả chi tiết. |
| **76–90** | `<div class="card ..."> ... <button type="button" id="btn-add-spec" ...>Thêm dòng</button> ... <div class="card-body" id="specs-container"><?php foreach ($specs as $spec): ?><div class="row g-2 mb-2 spec-row ..."><input type="text" name="spec_name[]" ...><input type="text" name="spec_value[]" ...><button type="button" class="... btn-remove-spec">&times;</button></div><?php endforeach; ?></div></div>` | Phần 2 của biểu mẫu: danh sách các cặp ô `spec_name[]` và `spec_value[]` có thể thêm/bớt dòng động nhờ `js/admin.js`. |
| **94–112** | `<div class="card ..."> ... <input type="number" name="price" ...> <?php if (!$isEdit): ?><input type="number" name="initial_quantity" ...><?php else: ?><div>Tồn kho hiện tại (chỉ đổi qua Nhập/Xuất kho): <?= (int) $product['quantity'] ?> sản phẩm</div><?php endif; ?> <input type="number" name="min_stock" ...><select name="status">...</select></div>` | Phần 3 của biểu mẫu: nhập Giá bán, Ngưỡng cảnh báo và Trạng thái. **Khi sửa sản phẩm (`$isEdit = true`), không có ô sửa số lượng tồn kho** để bảo vệ sổ kho. |
| **113–123** | `<img src="<?= e(imageUrl($product['image'] ?? '')) ?>" ...><input type="file" name="image" ... accept=".jpg,.jpeg,.png,.webp"><button type="submit" class="btn btn-primary w-100 py-2">...</button></form>` | Phần 4 của biểu mẫu: xem trước ảnh hiện tại, chọn file ảnh mới và nút submit lưu sản phẩm. |

### 4.13.3. File `modules/products/save.php` (96 dòng) `[BE]`
- **Đường dẫn file:** [`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–22** | `$productId = postInt('id'); $code = strtoupper(post('code')); $name = post('name'); $categoryId = postInt('category_id'); $brandId = postInt('brand_id'); $supplierId = postInt('supplier_id'); $price = postInt('price', -1); $minStock = postInt('min_stock', -1); $initialQty = postInt('initial_quantity', 0); $status = ...; $description = post('description');` | Thu thập và chuẩn hóa toàn bộ dữ liệu từ form POST. |
| **25–44** | `if ($code === '' \|\| textLength($code) > 50 \|\| $name === '' \|\| textLength($name) > 200) ... if ($price < 0 \|\| $minStock < 0 ...) ... if (!getOne('SELECT id FROM categories ...')) ... if (getOne('SELECT id FROM products WHERE code = ? AND id <> ?', [$code, $productId])) ...` | Kiểm tra toàn diện ở phía Server: độ dài mã SKU và tên, giá và ngưỡng không âm, khóa ngoại Danh mục/Nhà cung cấp/Thương hiệu phải tồn tại, và mã SKU không được trùng với sản phẩm khác. |
| **47–57** | `$oldProduct = ...; $newImagePath = null; if (!empty($_FILES['image']['name'])) { try { $newImagePath = saveProductImage($_FILES['image']); } catch (Throwable $e) { setFlash('error', $e->getMessage()); redirectTo('products', 'form', $backParams); } } $finalImage = $newImagePath ?? ($oldProduct['image'] ?? null);` | Nếu người dùng chọn tải ảnh mới lên thì gọi `saveProductImage()` kiểm tra MIME và lưu file; nếu không chọn ảnh mới thì giữ nguyên đường dẫn ảnh cũ. |
| **60–72** | `global $pdo; $pdo->beginTransaction(); try { if ($productId > 0) { execute('UPDATE products SET ... WHERE id=?', ...); execute('DELETE FROM product_specs WHERE product_id = ?', [$productId]); } else { $productId = insert('INSERT INTO products (..., quantity, ...) VALUES (..., 0, ...)', ...); if ($initialQty > 0) { changeStock($productId, $initialQty, 'ADJUSTMENT', 'Tồn đầu kỳ', (int) (currentUser()['id'] ?? 1)); } }` | Mở Transaction: nếu là Sửa thì `UPDATE products` (không đụng tới cột `quantity`) và xóa thông số cũ; nếu là Thêm mới thì chèn sản phẩm với `quantity = 0` trước, rồi nếu `$initialQty > 0` thì gọi `changeStock()` để cộng tồn đầu kỳ và tạo bản ghi `stock_logs`! |
| **74–84** | `$specNames = $_POST['spec_name'] ?? []; $specValues = $_POST['spec_value'] ?? []; ... foreach ($specNames as $idx => $sName) { ... if ($sName !== '' && $sVal !== '') { insert('INSERT INTO product_specs (product_id, spec_name, spec_value) VALUES (?, ?, ?)', ...); } }` | Duyệt mảng thông số kỹ thuật gửi lên, bỏ qua các dòng trống và chèn từng cặp `(spec_name, spec_value)` vào bảng `product_specs`. |
| **86–96** | `$pdo->commit(); if ($newImagePath !== null && !empty($oldProduct['image'])) { deleteProductImage($oldProduct['image']); } setFlash('success', ...); redirectTo('products', 'list'); } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } if ($newImagePath !== null) { deleteProductImage($newImagePath); } ... }` | Nếu thành công: `commit()` Transaction và xóa file ảnh cũ (nếu vừa thay ảnh mới). Nếu lỗi: `rollBack()` CSDL và xóa ngay file ảnh mới vừa tải lên để không оставлять file rác trên ổ đĩa! |

### 4.13.4. File `modules/products/delete.php` (46 dòng) `[BE]`
- **Đường dẫn file:** [`modules/products/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/products/delete.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **20–27** | `$productId = postInt('id'); $product = getOne('SELECT id, code, name, image FROM products WHERE id = ?', [$productId]); if (!$product) { setFlash('error', ...); redirectTo('products', 'list'); }` | Đọc ID sản phẩm cần xóa và kiểm tra tồn tại. |
| **30–31** | `$logCount = (int) getValue('SELECT COUNT(*) FROM stock_logs WHERE product_id = ?', [$productId]); $receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipt_details WHERE product_id = ?', [$productId]);` | Đếm số bản ghi lịch sử kho (`stock_logs`) và số dòng phiếu nhập (`import_receipt_details`) của sản phẩm này. |
| **34–40** | `if ($logCount > 0 \|\| $receiptCount > 0) { execute("UPDATE products SET status = 'INACTIVE' WHERE id = ?", [$productId]); setFlash('warning', 'Sản phẩm ... đã có lịch sử kho ... nên đã được chuyển sang trạng thái "Ngừng kinh doanh" (xóa mềm).'); }` | **Trường hợp 1 (Xóa mềm):** Nếu đã có lịch sử kho hoặc phiếu nhập, giữ nguyên bản ghi và chuyển `status = 'INACTIVE'` để không làm hỏng chứng từ kế toán kho. |
| **40–46** | `} else { execute('DELETE FROM products WHERE id = ?', [$productId]); deleteProductImage($product['image'] ?? ''); setFlash('success', 'Đã xóa vĩnh viễn sản phẩm...'); } redirectTo('products', 'list');` | **Trường hợp 2 (Xóa cứng):** Nếu sản phẩm chưa từng phát sinh lịch sử kho, thực hiện `DELETE` khỏi bảng `products` (tự động xóa `product_specs` nhờ `ON DELETE CASCADE`) và xóa file ảnh upload. |

### 4.13.5. File `modules/products/adjust.php` (41 dòng) `[BE]`
- **Đường dẫn file:** [`modules/products/adjust.php`](file:///c:/xampp/htdocs/camera-store/modules/products/adjust.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–20** | `$productId = postInt('product_id'); $adjustType = post('adjust_type'); $quantity = postInt('quantity'); $reason = post('reason'); if ($productId <= 0 \|\| $quantity < 1 \|\| $quantity > 100000 \|\| $reason === '' \|\| textLength($reason) > 255) { ... }` | Đọc dữ liệu từ Modal `#adjustModal` và kiểm tra số lượng trong khoảng `1..100000`, bắt buộc nhập lý do. |
| **23–32** | `$typeMap = ['EXPORT' => ['EXPORT', -$quantity], 'ADJUSTMENT_ADD' => ['ADJUSTMENT', $quantity], 'ADJUSTMENT_SUB' => ['ADJUSTMENT', -$quantity]]; ... [$type, $delta] = $typeMap[$adjustType];` | Ánh xạ lựa chọn của Admin thành cặp `[$type, $delta]` có dấu âm/dương tương ứng. |
| **35–41** | `try { $newStock = changeStock($productId, $delta, $type, $reason, (int) (currentUser()['id'] ?? 1)); setFlash('success', ...); } catch (Throwable $e) { setFlash('error', ...); } redirectTo('products', 'list');` | Gọi `changeStock()` để khóa dòng `FOR UPDATE`, kiểm tra không âm kho, cập nhật `products.quantity` và ghi `stock_logs`. |

### 4.13.6. File `modules/products/export.php` (34 dòng) `[BE]`
- **Đường dẫn file:** [`modules/products/export.php`](file:///c:/xampp/htdocs/camera-store/modules/products/export.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–14** | `function sanitizeCsvCell($value): string { $text = (string) ($value ?? ''); return ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) ? "'" . $text : $text; }` | Hàm bảo mật chống **CSV Formula Injection**: nếu nội dung ô bắt đầu bằng `=`, `+`, `-`, `@` thì thêm dấu nháy đơn `'` ở đầu để Microsoft Excel không tự chạy công thức độc hại. |
| **17–19** | `$filters = [...]; $result = findProducts($filters, false, 1, 0); $products = $result['items'];` | Lấy toàn bộ danh sách sản phẩm khớp bộ lọc hiện tại (`$perPage = 0` = không giới hạn số dòng). |
| **22–26** | `header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="progear-products-' . date('Ymd-His') . '.csv"'); $output = fopen('php://output', 'w'); fwrite($output, "\xEF\xBB\xBF");` | Gửi HTTP Header tải file `.csv` và ghi 3 byte UTF-8 BOM (`\xEF\xBB\xBF`) giúp Excel hiển thị tiếng Việt có dấu chuẩn xác. |
| **28–34** | `fputcsv($output, ['ID', 'Mã SKU', ...]); foreach ($products as $p) { $info = stockInfo(...); fputcsv($output, [...]); } fclose($output); exit;` | Ghi dòng tiêu đề cột và từng dòng dữ liệu sản phẩm ra luồng tải về rồi kết thúc script. |


---

## 4.14. Nhóm 9 File Quản Lý Danh Mục, Thương Hiệu & Nhà Cung Cấp (`categories/`, `brands/`, `suppliers/`)

### 4.14.1. File `modules/categories/list.php` (106 dòng), `save.php` (54 dòng), `delete.php` (43 dòng)
- **Đường dẫn:** [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php), [`modules/categories/save.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/save.php), [`modules/categories/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/delete.php)

| File & Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **`list.php` 11–15** | `$categories = getCategoryTree(); $rootCats = getAll('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY name ASC'); $editId = getInt('edit'); $editingCat = $editId > 0 ? getOne(...) : null; $isEdit = ($editingCat !== null);` | Lấy cây danh mục 2 cấp (`getCategoryTree()`) để vẽ bảng bên phải, lấy danh sách danh mục gốc (`parent_id IS NULL`) để đổ vào dropdown chọn Danh mục cha bên trái, và kiểm tra tham số `?edit=ID`. |
| **`list.php` 36–59** | `<form method="post" action="<?= e(url('categories', 'save')) ?>"><?= csrfField() ?><input type="hidden" name="id" ...><input type="text" name="name" ...><select name="parent_id" ...><textarea name="description" ...><button type="submit">...</button></form>` | Biểu mẫu Thêm mới / Cập nhật danh mục ở cột trái (`col-lg-4`). Khi đang sửa 1 danh mục thì ẩn chính nó khỏi dropdown `parent_id` (`(int) $root['id'] !== (int) $editingCat['id']`). |
| **`list.php` 67–105** | `<table class="table ..."> ... <?php foreach ($categories as $cat): ?> ... <a href="<?= e(url('categories', 'list', ['edit' => (int) $cat['id']])) ?>">Sửa</a> <button type="button" class="... btn-open-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" ...>Xóa</button> ... </table> <div class="modal fade" id="deleteModal">...</div>` | Bảng danh mục 2 cấp ở cột phải (`col-lg-8`) kèm nút `Sửa` và nút mở hộp thoại `#deleteModal`. |
| **`save.php` 11–27** | `$categoryId = postInt('id'); $name = post('name'); $parentId = postInt('parent_id'); ... if ($name === '' \|\| textLength($name) > 120 ...) ... if (getOne('SELECT id FROM categories WHERE name = ? AND id <> ?', [$name, $categoryId])) ...` | Kiểm tra tên danh mục (1–120 ký tự), mô tả (`<= 255` ký tự) và không trùng tên với danh mục khác. |
| **`save.php` 30–44** | `if ($parentVal !== null) { if ($parentVal === $categoryId) ... $parentRow = getOne('SELECT id, parent_id FROM categories WHERE id = ?', [$parentVal]); if (!$parentRow \|\| $parentRow['parent_id'] !== null) ... if ($categoryId > 0 && (int) getValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$categoryId]) > 0) ... }` | **3 chốt chặn bảo vệ cây 2 cấp:** (1) Không nhận chính mình làm cha; (2) Danh mục cha phải là danh mục gốc (`parent_id IS NULL`); (3) Danh mục đang có con không được biến thành danh mục cấp 2. |
| **`save.php` 47–54** | `if ($categoryId > 0) { execute('UPDATE categories SET ...'); } else { insert('INSERT INTO categories ...'); } redirectTo('categories', 'list');` | Lưu vào bảng `categories` và chuyển hướng PRG. |
| **`delete.php` 17–43** | `$childCount = (int) getValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$categoryId]); if ($childCount > 0) ... $productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE category_id = ?', [$categoryId]); if ($productCount > 0) ... execute('DELETE FROM categories WHERE id = ?', [$categoryId]);` | Chặn xóa nếu danh mục đang có danh mục con (`$childCount > 0`) hoặc đang có sản phẩm (`$productCount > 0`); chỉ xóa khi cả 2 đều bằng `0`. |

### 4.14.2. File `modules/brands/list.php` (79 dòng), `save.php` (54 dòng), `delete.php` (36 dòng)
- **Đường dẫn:** [`modules/brands/list.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/list.php), [`modules/brands/save.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/save.php), [`modules/brands/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/delete.php)

| File & Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **`list.php` 11–14** | `$brands = getAll('SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) AS product_count FROM brands b ORDER BY b.name ASC'); $editId = getInt('edit'); $editingBrand = ...;` | Lấy danh sách thương hiệu kèm số sản phẩm của mỗi hãng và đọc trạng thái sửa `?edit=ID`. |
| **`list.php` 28–77** | `<form method="post" action="<?= e(url('brands', 'save')) ?>">...</form> ... <table class="table ...">...</table> <div class="modal fade" id="deleteModal">...</div>` | Giao diện 2 cột: Form Thêm/Sửa thương hiệu (`name`, `logo`) bên trái, bảng danh sách thương hiệu bên phải và hộp thoại `#deleteModal`. |
| **`save.php` 17–54** | `$brandId = postInt('id'); $name = post('name'); $logo = post('logo'); ... if ($duplicate) ... if ($brandId > 0) { execute('UPDATE brands ...'); } else { insert('INSERT INTO brands ...'); } redirectTo('brands', 'list');` | Kiểm tra độ dài tên (`<= 100`), kiểm tra trùng tên thương hiệu và thực thi `INSERT` hoặc `UPDATE` bảng `brands`. |
| **`delete.php` 17–36** | `$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE brand_id = ?', [$brandId]); if ($productCount > 0) { setFlash('error', ...); redirectTo('brands', 'list'); } execute('DELETE FROM brands WHERE id = ?', [$brandId]);` | Chặn xóa nếu còn sản phẩm thuộc thương hiệu này (`$productCount > 0`); nếu bằng `0` thì xóa khỏi bảng `brands`. |

### 4.14.3. File `modules/suppliers/list.php` (115 dòng), `save.php` (45 dòng), `delete.php` (38 dòng)
- **Đường dẫn:** [`modules/suppliers/list.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/list.php), [`modules/suppliers/save.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/save.php), [`modules/suppliers/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/delete.php)

| File & Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **`list.php` 11–18** | `$suppliers = getAll('SELECT s.*, (SELECT COUNT(*) FROM products p WHERE p.supplier_id = s.id) AS product_count, (SELECT COUNT(*) FROM import_receipts r WHERE r.supplier_id = s.id) AS receipt_count FROM suppliers s ORDER BY s.id DESC'); ...` | Truy vấn danh sách nhà cung cấp kèm số lượng sản phẩm (`product_count`) và số phiếu nhập kho (`receipt_count`). |
| **`list.php` 34–113** | `<form method="post" action="<?= e(url('suppliers', 'save')) ?>">...</form> ... <table class="table ...">...</table> <div class="modal fade" id="deleteModal">...</div>` | Giao diện 2 cột: Form Thêm/Sửa nhà cung cấp (`name`, `phone`, `email`, `address`) bên trái, bảng nhà cung cấp bên phải và `#deleteModal`. |
| **`save.php` 18–29** | `if ($name === '' \|\| textLength($name) > 150 \|\| textLength($address) > 255) ... if (!isPhone($phone)) ... if ($email !== '' && (!isEmail($email) \|\| textLength($email) > 100)) ...` | Kiểm tra tên nhà cung cấp, số điện thoại Việt Nam hợp lệ (`isPhone`: bắt đầu bằng số `0`, dài 10–11 số) và định dạng Email (`isEmail`). |
| **`save.php` 32–45** | `if (getOne('SELECT id FROM suppliers WHERE name = ? AND id <> ?', [$name, $supplierId])) ... if ($supplierId > 0) { execute('UPDATE suppliers ...'); } else { insert('INSERT INTO suppliers ...'); }` | Kiểm tra không trùng tên nhà cung cấp rồi lưu vào bảng `suppliers`. |
| **`delete.php` 27–38** | `$productCount = (int) getValue('SELECT COUNT(*) FROM products WHERE supplier_id = ?', [$supplierId]); $receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipts WHERE supplier_id = ?', [$supplierId]); if ($productCount > 0 \|\| $receiptCount > 0) ... execute('DELETE FROM suppliers WHERE id = ?', [$supplierId]);` | Chặn xóa nếu nhà cung cấp đã gắn với bất kỳ sản phẩm hoặc phiếu nhập kho nào; chỉ cho phép xóa khi cả 2 đều bằng `0`. |

---

## 4.15. Nhóm 5 File Quản Lý Phiếu Nhập Kho & Lịch Sử Kho (`receipts/`, `stock/`)

### 4.15.1. File `modules/receipts/list.php` (91 dòng) `[FE + BE]`
- **Đường dẫn:** [`modules/receipts/list.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/list.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–20** | `$supplierId = getInt('supplier_id'); $dateFrom = get('date_from'); $dateTo = get('date_to'); $conditions = ['1 = 1']; $params = []; if ($supplierId > 0) ... if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) ...` | Đọc bộ lọc Nhà cung cấp và khoảng ngày nhập (`date_from` $\to$ `date_to`), kiểm tra định dạng ngày `YYYY-MM-DD`. |
| **23–31** | `$total = (int) getValue("SELECT COUNT(*) FROM import_receipts r WHERE $whereSql", $params); $paging = paginate($total, getInt('page', 1), PER_PAGE_ADMIN); $sql = "SELECT r.*, s.name AS supplier_name, u.full_name AS creator_name, (SELECT COUNT(*) FROM import_receipt_details d WHERE d.receipt_id = r.id) AS item_count FROM import_receipts r JOIN suppliers s ... JOIN users u ... LIMIT ...";` | Đếm tổng số phiếu, tính phân trang và truy vấn danh sách phiếu nhập kèm tên nhà cung cấp, người lập và tổng số dòng mặt hàng (`item_count`). |
| **37–62** | `<a href="<?= e(url('receipts', 'add')) ?>" class="btn btn-primary btn-sm">Lập phiếu nhập mới</a> ... <form method="get" ...><select name="supplier_id">...<input type="date" name="date_from"><input type="date" name="date_to"><button type="submit">Lọc</button></form>` | Nút chuyển sang trang lập phiếu mới và thanh bộ lọc phiếu nhập theo phương thức `GET`. |
| **64–91** | `<table class="table ..."> ... <?php foreach ($receipts as $r): ?> ... <a href="<?= e(url('receipts', 'detail', ['id' => (int) $r['id']])) ?>">Chi tiết</a> <a href="<?= e(url('receipts', 'print', ['id' => (int) $r['id']])) ?>" target="_blank">In</a> ... </table> <?= renderPagination(...) ?>` | Bảng danh sách phiếu nhập (mã phiếu định dạng `PN-000001`), nút xem `Chi tiết` và nút mở trang `In` ở tab mới. |

### 4.15.2. File `modules/receipts/add.php` (112 dòng) `[FE + BE]`
- **Đường dẫn:** [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–15** | `$supplierId = postInt('supplier_id'); $importDate = post('import_date', date('Y-m-d')); $note = post('note'); $lines = [['product_id' => 0, 'quantity' => 1, 'import_price' => 0]]; $errorMsg = '';` | Khởi tạo giá trị mặc định cho form lập phiếu nhập (mặc định ngày hôm nay và có sẵn 1 dòng sản phẩm). |
| **17–34** | `if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') { $pids = $_POST['product_id'] ?? []; ... foreach ($pids as $idx => $pid) { $lines[] = [...]; } try { $receiptId = createReceipt($supplierId, $importDate, $lines, $note, (int) (currentUser()['id'] ?? 1)); setFlash('success', ...); redirectTo('receipts', 'detail', ['id' => $receiptId]); } catch (Throwable $e) { $errorMsg = $e->getMessage(); } }` | Khi submit form `POST`: gom 3 mảng `product_id[]`, `quantity[]`, `import_price[]` thành mảng `$lines` rồi gọi `createReceipt()`. Nếu thành công thì chuyển sang trang chi tiết phiếu vừa lập; nếu có lỗi (như chọn trùng sản phẩm trên 2 dòng) thì giữ nguyên toàn bộ các dòng `$lines` người dùng đã nhập và hiển thị `$errorMsg`! |
| **49–72** | `<form method="post" action="<?= e(url('receipts', 'add')) ?>" id="receipt-form"><?= csrfField() ?> ... <select name="supplier_id" required> ... <input type="date" name="import_date" max="<?= date('Y-m-d') ?>" ...> <input type="text" name="note" ...>` | Phần 1 của biểu mẫu: chọn Nhà cung cấp, Ngày nhập kho (không vượt quá ngày hiện tại) và Ghi chú. |
| **74–110** | `<button type="button" id="btn-add-receipt-line" ...>Thêm dòng</button> ... <tbody id="receipt-lines-body"><?php foreach ($lines as $line): ?><tr class="receipt-line-row"><td><select name="product_id[]" class="... receipt-product-select" required>...</select></td><td><input type="number" name="quantity[]" class="... receipt-qty" ...></td><td><input type="number" name="import_price[]" class="... receipt-price" ...></td><td class="... receipt-line-subtotal">0 đ</td><td><button type="button" class="... btn-remove-receipt-line">&times;</button></td></tr><?php endforeach; ?></tbody><tfoot>...<th id="receipt-grand-total">0 đ</th>...</tfoot> ... <button type="submit" ...>Hoàn tất &amp; Nhập kho</button></form>` | Phần 2 của biểu mẫu: bảng các dòng mặt hàng nhập kho có thể thêm/bớt dòng động và tự tính Tạm tính từng dòng + Tổng cộng phiếu nhập theo thời gian thực nhờ `js/admin.js`. |

### 4.15.3. File `modules/receipts/detail.php` (71 dòng) & `print.php` (62 dòng) `[FE + BE]`
- **Đường dẫn:** [`modules/receipts/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/detail.php), [`modules/receipts/print.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/print.php)

| File & Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **`detail.php` 11–24** | `$receiptId = getInt('id'); $receipt = getOne('SELECT r.*, s.name AS supplier_name, s.phone AS supplier_phone, s.address AS supplier_address, u.full_name AS creator_name FROM import_receipts r JOIN suppliers s ... JOIN users u ... WHERE r.id = ?', [$receiptId]); ... $details = getAll('SELECT d.*, p.code AS product_code, p.name AS product_name FROM import_receipt_details d JOIN products p ON p.id = d.product_id WHERE d.receipt_id = ? ORDER BY d.id ASC', [$receiptId]);` | Truy vấn thông tin đầu phiếu từ `import_receipts` và danh sách các dòng thiết bị đã nhập từ `import_receipt_details`. |
| **`detail.php` 29–71** | `<a href="<?= e(url('receipts', 'print', ['id' => $receiptId])) ?>" target="_blank" class="btn btn-primary btn-sm">In phiếu nhập</a> ... <table class="table ...">...</table>` | Hiển thị chi tiết phiếu nhập trên giao diện quản trị kèm nút mở trang In ở tab mới. |
| **`print.php` 22–62** | `<!DOCTYPE html><html lang="vi"><head>...<style>body{background:#fff;color:#000;...} @media print{.no-print{display:none!important;}}</style></head><body>...<button type="button" onclick="window.print()" class="btn btn-primary btn-sm">In phiếu ngay (Ctrl + P)</button>...<div class="row text-center mt-5 pt-2 small"><div class="col-4"><strong>Người lập phiếu</strong></div><div class="col-4"><strong>Người giao hàng</strong></div><div class="col-4"><strong>Thủ kho</strong></div></div></body></html>` | Trang HTML độc lập không nạp `header.php`/`footer.php`, dùng nền trắng chữ đen chuẩn khổ giấy A4, ẩn thanh nút bấm khi in nhờ `@media print {.no-print{display:none!important;}}` và có khung 3 chữ ký cuối phiếu. |

### 4.15.4. File `modules/stock/logs.php` (109 dòng) `[FE + BE]`
- **Đường dẫn:** [`modules/stock/logs.php`](file:///c:/xampp/htdocs/camera-store/modules/stock/logs.php)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **11–22** | `$productId = getInt('product_id'); $type = get('type'); $dateFrom = get('date_from'); $dateTo = get('date_to'); ... if ($productId > 0) ... if (in_array($type, ['IMPORT', 'EXPORT', 'ADJUSTMENT'], true)) ...` | Đọc 4 tham số lọc lịch sử kho (theo thiết bị, loại biến động `IMPORT`/`EXPORT`/`ADJUSTMENT`, từ ngày, đến ngày). |
| **25–32** | `$total = (int) getValue("SELECT COUNT(*) FROM stock_logs l WHERE $whereSql", $params); $paging = paginate($total, getInt('page', 1), PER_PAGE_ADMIN); $sql = "SELECT l.*, p.code AS product_code, p.name AS product_name, u.full_name AS user_name FROM stock_logs l JOIN products p ... JOIN users u ... ORDER BY l.created_at DESC, l.id DESC LIMIT ...";` | Truy vấn nhật ký biến động tồn kho phân trang 10 dòng/trang, mới nhất xếp trên cùng. |
| **43–71** | `<form method="get" ...><input type="hidden" name="module" value="stock"><input type="hidden" name="action" value="logs"><select name="product_id">...<select name="type">...<input type="date" name="date_from"><input type="date" name="date_to"><button type="submit">Lọc</button></form>` | Biểu mẫu lọc lịch sử kho bằng phương thức `GET`. |
| **73–109** | `<table class="table ..."> ... <?php foreach ($logs as $log): ?> ... <?= (int) $log['quantity_before'] ?> &rarr; <strong><?= (int) $log['quantity_after'] ?></strong> ... <?php if (!empty($log['receipt_id'])): ?><a href="<?= e(url('receipts', 'detail', ['id' => (int) $log['receipt_id']])) ?>">#<?= e(sprintf('PN-%06d', (int) $log['receipt_id'])) ?></a><?php endif; ?> ... </table>` | Hiển thị từng dòng biến động với dấu `+`/`-` đổi màu xanh/đỏ, số tồn trước $\to$ sau, lý do, người thực hiện và link bấm thẳng vào mã phiếu nhập `#PN-xxxxxx` liên quan. |

---

## 4.16. Nhóm 3 File JavaScript Frontend (`js/app.js`, `js/catalog.js`, `js/admin.js`) `[FE]`

### 4.16.1. File `js/app.js` (134 dòng) `[FE]`
- **Đường dẫn:** [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **12–15** | `function getMetaContent(name) { var meta = document.querySelector('meta[name="' + name + '"]'); return meta ? meta.getAttribute('content') : ''; }` | Hàm đọc nội dung của thẻ `<meta name="csrf-token">` và `<meta name="host-url">` được in sẵn trên `<head>` của `templates/header.php`. |
| **18–39** | `async function callApi(url, options) { options = options \|\| {}; options.headers = options.headers \|\| {}; options.headers['X-CSRF-Token'] = getMetaContent('csrf-token'); options.headers['X-Requested-With'] = 'XMLHttpRequest'; try { var response = await fetch(url, options); var data = await response.json(); ... return data; } catch (error) { return { ok: false, status: 0, message: 'Lỗi kết nối mạng...' }; } }` | **Hàm gọi AJAX trung tâm của toàn dự án:** Tự động đính kèm header `X-CSRF-Token` vào mọi request `fetch()`, tự động giải mã JSON và bắt mọi lỗi mất mạng để không bao giờ gây văng lỗi Uncaught Promise. |
| **42–58** | `function showMessage(text, type) { var box = document.getElementById('ajax-message-box'); ... alertDiv.textContent = text; box.appendChild(alertDiv); setTimeout(..., 3200); }` | Tạo hộp thông báo nổi (Toast) ở góc trên bên phải màn hình, dùng `textContent` (không dùng `innerHTML`) để chống XSS tuyệt đối và tự động biến mất sau `3.2` giây. |
| **61–103** | `document.addEventListener('click', async function (event) { ... var btnToggle = event.target.closest('.btn-compare'); if (btnToggle) { ... var res = await callApi(apiUrl, { method: 'POST', body: formData }); ... } ... });` | Sử dụng **Event Delegation** lắng nghe click trên `.btn-compare`: gửi `action=toggle` và `product_id` tới `api/compare.php`, cập nhật con số trên `#nav-compare-count`, đổi màu nút giữa `btn-primary` ("Đã chọn") và `btn-outline-secondary` ("So sánh"). |
| **106–134** | `var btnRemove = event.target.closest('.btn-compare-remove'); ... var btnClear = event.target.closest('.btn-compare-clear'); ...` | Xử lý nút bỏ 1 sản phẩm (`.btn-compare-remove`) và nút xóa sạch bảng so sánh (`.btn-compare-clear`) trên trang `compare/index.php`: gọi `api/compare.php` thành công thì `window.location.reload()` để vẽ lại bảng. |

### 4.16.2. File `js/catalog.js` (114 dòng) `[FE]`
- **Đường dẫn:** [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **10–19** | `(function () { var filterForm = document.getElementById('catalog-filter-form'); var gridBox = document.getElementById('catalog-grid-box'); ... if (!filterForm \|\| !gridBox) return;` | Bọc trong IIFE tránh làm bẩn biến toàn cục; lấy các phần tử DOM của trang Danh mục khách hàng. |
| **22–50** | `async function loadCatalogProducts(pushUrl) { ... var data = await callApi(apiUrl, { method: 'GET' }); ... gridBox.innerHTML = data.html; if (pushUrl) { window.history.pushState({ query: queryStr }, '', pageUrl); } }` | Thu thập toàn bộ giá trị đang chọn trong `#catalog-filter-form`, thêm class `.is-loading` làm mờ lưới, gọi `GET index.php?module=api&action=products&...`, gán `gridBox.innerHTML = data.html` và cập nhật thanh địa chỉ bằng `history.pushState()`. |
| **53–69** | `function syncFormWithUrl() { var urlParams = new URLSearchParams(window.location.search); ... }` | Đọc lại các tham số trên thanh địa chỉ URL để điền ngược vào các ô input/select/checkbox khi người dùng bấm nút Back hoặc Forward của trình duyệt. |
| **72–94** | `searchInput.addEventListener('input', ... 300); filterForm.addEventListener('change', ...); filterForm.addEventListener('submit', function (event) { event.preventDefault(); ... });` | Gắn 3 sự kiện kích hoạt lọc AJAX: gõ ô tìm kiếm (debounce `300ms`), thay đổi bất kỳ dropdown/checkbox nào (`change`), hoặc bấm nút Submit form (`submit`). Mọi thao tác lọc mới đều đưa `page` về `1`. |
| **97–107** | `gridBox.addEventListener('click', function (event) { var pageLink = event.target.closest('.page-link[data-page]'); if (pageLink) { event.preventDefault(); pageInput.value = pageLink.getAttribute('data-page'); loadCatalogProducts(true); window.scrollTo({ top: 0, behavior: 'smooth' }); } });` | Bắt sự kiện click vào các nút số trang `.page-link[data-page]` bên trong `#catalog-grid-box` để chuyển trang bằng AJAX và cuộn mượt lên đầu trang. |
| **110–113** | `window.addEventListener('popstate', function () { syncFormWithUrl(); loadCatalogProducts(false); });` | Khi người dùng bấm nút **Back / Forward** trên trình duyệt: đồng bộ lại form và tải lại đúng lưới sản phẩm của trạng thái lịch sử đó. |

### 4.16.3. File `js/admin.js` (178 dòng) `[FE]`
- **Đường dẫn:** [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js)

| Dòng | Code gốc | Giải thích chi tiết |
| :---: | :--- | :--- |
| **15–44** | `var skuInput = document.getElementById('sku-input'); ... skuInput.addEventListener('input', function () { clearTimeout(skuTimer); ... skuTimer = setTimeout(async function () { var url = hostUrl + '/index.php?module=api&action=sku_check&code=' + ...; var data = await callApi(url, { method: 'GET' }); ... }, 300); });` | **Bước 1 (Kiểm tra SKU AJAX):** Khi Admin ngừng gõ `300ms` trên ô `#sku-input`, gọi `api/sku_check.php` và hiển thị dòng thông báo màu đỏ (`text-danger` nếu trùng) hoặc màu xanh lá (`text-success` nếu hợp lệ) ngay bên dưới ô nhập. |
| **47–87** | `document.addEventListener('click', async function (event) { var btnSave = event.target.closest('.btn-quick-save'); ... var res = await callApi(url, { method: 'POST', body: formData }); if (!res.ok) { priceEl.value = priceEl.getAttribute('data-original'); ... return; } ... if (res.badge_html) { oldBadge.outerHTML = res.badge_html; } ... });` | **Bước 2 (Sửa nhanh AJAX trên dòng):** Khi bấm `.btn-quick-save`, gửi `id`, `price`, `min_stock`, `status` tới `api/quick_edit.php`. Nếu báo lỗi thì tự động khôi phục các ô về giá trị cũ trong `data-original`; nếu thành công thì cập nhật lại `data-original`, thay mới `.badge-stock`, đổi màu cảnh báo của hàng `<tr>` và hiện thông báo nổi. |
| **90–108** | `document.addEventListener('click', function (event) { var btnDel = event.target.closest('.btn-open-delete'); ... var btnAdj = event.target.closest('.btn-open-adjust'); ... });` | **Bước 3 (Đổ dữ liệu vào Modal):** Khi bấm nút `.btn-open-delete` hoặc `.btn-open-adjust`, đọc các thuộc tính `data-id`, `data-name`, `data-qty` trên nút rồi điền vào các thẻ input ẩn và nhãn chữ bên trong `#deleteModal` / `#adjustModal`. |
| **111–132** | `var specsContainer = document.getElementById('specs-container'); var btnAddSpec = document.getElementById('btn-add-spec'); ...` | **Bước 4 (Dòng thông số kỹ thuật động):** Nhân bản `.spec-row` khi bấm `#btn-add-spec` và xóa dòng khi bấm `.btn-remove-spec` (nếu chỉ còn 1 dòng cuối cùng thì xóa trắng chữ thay vì xóa mất dòng). |
| **135–178** | `var receiptBody = document.getElementById('receipt-lines-body'); ... function updateReceiptTotals() { ... }` | **Bước 5 (Bảng dòng phiếu nhập kho động):** Tự động tính lại `Tạm tính = Số lượng × Đơn giá nhập` trên từng dòng và cộng `Tổng cộng phiếu nhập` mỗi khi gõ số lượng/đơn giá hoặc thêm/xóa dòng mặt hàng. |


---

# PHẦN 5. PHÂN TÍCH RIÊNG CÁC CHỨC NĂNG AJAX VÀ KHÔNG AJAX

## 5.1. Bảng tổng hợp toàn bộ chức năng trên website (AJAX vs Không AJAX)

| STT | Trang / Khu vực | Chức năng cụ thể | File Frontend (FE) | File JavaScript (JS) | File Backend (BE) | Phương thức xử lý | Bảng MySQL tác động |
| :-: | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| **1** | Thanh Navbar chung | Tìm kiếm nhanh sản phẩm trên menu | [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php) | *(Không dùng JS)* | [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php) | **Form `GET`** | `products`, `categories`, `brands`, `suppliers`, `product_specs` |
| **2** | Thanh Navbar chung | Đăng xuất tài khoản Quản trị viên | [`templates/header.php`](file:///c:/xampp/htdocs/camera-store/templates/header.php) | *(Không dùng JS)* | [`modules/auth/logout.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/logout.php) | **Form `POST`** | *(Xóa `$_SESSION` + Cookie)* |
| **3** | Trang chủ | Xem danh mục gốc, 6 SP mới nhất, SP vừa xem | [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) | *(Không dùng JS)* | [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) | **Link `GET` (SSR)** | `categories`, `products`, `brands`, `suppliers`, `product_specs` |
| **4** | Trang chủ | Xóa lịch sử sản phẩm đã xem gần đây | [`modules/home/index.php`](file:///c:/xampp/htdocs/camera-store/modules/home/index.php) | *(Không dùng JS)* | [`modules/catalog/clear_recent.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/clear_recent.php) | **Form `POST`** | *(Xóa `$_SESSION['recent']`)* |
| **5** | Mọi thẻ sản phẩm & Chi tiết SP | Thêm / Bỏ sản phẩm khỏi danh sách So sánh (`.btn-compare`) | [`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php), [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php) | [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js) (`callApi`) | [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php) | **AJAX `POST`** (`action=toggle`) | `products` + `$_SESSION['compare']` |
| **6** | Danh mục Khách hàng | Lọc sản phẩm theo từ khóa, danh mục, nhiều hãng, khoảng giá, tồn kho, sắp xếp | [`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php) | [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js) (`loadCatalogProducts`) | [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php) | **AJAX `GET`** *(+ Fallback Form `GET`)* | `products`, `categories`, `brands`, `suppliers`, `product_specs` |
| **7** | Danh mục Khách hàng | Chuyển trang phân trang (`.page-link[data-page]`) & Nút Back/Forward | [`templates/product_grid.php`](file:///c:/xampp/htdocs/camera-store/templates/product_grid.php) | [`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js) (`loadCatalogProducts`, `popstate`) | [`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php) | **AJAX `GET`** *(+ `history.pushState`)* | `products`, `categories`, `brands`, `suppliers`, `product_specs` |
| **8** | Chi tiết sản phẩm | Xem thông số kỹ thuật & 4 thiết bị tương thích cùng `"Ngàm"` | [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php) | *(Không dùng JS)* | [`modules/catalog/detail.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/detail.php) | **Link `GET` (SSR)** | `products`, `product_specs`, `categories`, `brands`, `suppliers` |
| **9** | Bảng so sánh | Bỏ 1 thiết bị (`.btn-compare-remove`) hoặc Xóa toàn bộ (`.btn-compare-clear`) | [`modules/compare/index.php`](file:///c:/xampp/htdocs/camera-store/modules/compare/index.php) | [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js) (`callApi` + `reload`) | [`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php) | **AJAX `POST`** (`remove` / `clear`) | `products` + `$_SESSION['compare']` |
| **10** | Đăng nhập Admin | Xác thực tài khoản Quản trị viên | [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php) | *(Không dùng JS)* | [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php) | **Form `POST`** | `users` |
| **11** | Quản lý sản phẩm (Admin) | Lọc danh sách sản phẩm theo 6 tiêu chí & Phân trang | [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | *(Không dùng JS)* | [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | **Form `GET`** | `products`, `categories`, `brands`, `suppliers` |
| **12** | Quản lý sản phẩm (Admin) | Lưu sửa nhanh Giá bán, Ngưỡng báo, Trạng thái trên dòng (`.btn-quick-save`) | [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) (`callApi`) | [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php) | **AJAX `POST`** | `products` (`SELECT` & `UPDATE`) |
| **13** | Quản lý sản phẩm (Admin) | Xuất kho / Điều chỉnh kiểm kê qua `#adjustModal` | [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) *(đổ `data-*` vào Modal)* | [`modules/products/adjust.php`](file:///c:/xampp/htdocs/camera-store/modules/products/adjust.php) | **Form `POST`** | `products`, `stock_logs` (Transaction) |
| **14** | Quản lý sản phẩm (Admin) | Xóa cứng hoặc Xóa mềm sản phẩm qua `#deleteModal` | [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) *(đổ `data-*` vào Modal)* | [`modules/products/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/products/delete.php) | **Form `POST`** | `products`, `stock_logs`, `import_receipt_details` |
| **15** | Quản lý sản phẩm (Admin) | Xuất danh sách sản phẩm theo bộ lọc ra file Excel CSV | [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php) | *(Không dùng JS)* | [`modules/products/export.php`](file:///c:/xampp/htdocs/camera-store/modules/products/export.php) | **Link `GET`** *(Tải file CSV)* | `products`, `categories`, `brands`, `suppliers` |
| **16** | Form Thêm/Sửa sản phẩm | Kiểm tra trùng mã SKU ngay khi đang gõ (`#sku-input`) | [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) (debounce `300ms`) | [`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php) | **AJAX `GET`** | `products` |
| **17** | Form Thêm/Sửa sản phẩm | Thêm / Xóa dòng thông số kỹ thuật (`#btn-add-spec`, `.btn-remove-spec`) | [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) | *(Xử lý DOM tại chỗ)* | **DOM JS thuần** | *(Lưu khi submit form)* |
| **18** | Form Thêm/Sửa sản phẩm | Lưu sản phẩm mới hoặc cập nhật sản phẩm + Upload ảnh | [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php) | *(Không dùng JS)* | [`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php) | **Form `POST`** (`multipart/form-data`) | `products`, `product_specs`, `stock_logs` |
| **19** | Quản lý Danh mục 2 cấp | Thêm / Sửa / Xóa danh mục thiết bị | [`modules/categories/list.php`](file:///c:/xampp/htdocs/camera-store/modules/categories/list.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) *(Modal xóa)* | `categories/save.php`, `delete.php` | **Form `POST`** | `categories`, `products` |
| **20** | Quản lý Thương hiệu | Thêm / Sửa / Xóa thương hiệu | [`modules/brands/list.php`](file:///c:/xampp/htdocs/camera-store/modules/brands/list.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) *(Modal xóa)* | `brands/save.php`, `delete.php` | **Form `POST`** | `brands`, `products` |
| **21** | Quản lý Nhà cung cấp | Thêm / Sửa / Xóa nhà cung cấp | [`modules/suppliers/list.php`](file:///c:/xampp/htdocs/camera-store/modules/suppliers/list.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) *(Modal xóa)* | `suppliers/save.php`, `delete.php` | **Form `POST`** | `suppliers`, `products`, `import_receipts` |
| **22** | Quản lý Phiếu nhập kho | Lọc danh sách phiếu nhập theo Nhà cung cấp & Ngày nhập | [`modules/receipts/list.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/list.php) | *(Không dùng JS)* | [`modules/receipts/list.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/list.php) | **Form `GET`** | `import_receipts`, `import_receipt_details`, `suppliers`, `users` |
| **23** | Lập Phiếu nhập kho mới | Thêm/xóa dòng hàng & Tự tính Tạm tính + Tổng tiền phiếu nhập | [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php) | [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js) (`updateReceiptTotals`) | *(Tính nháp trên DOM)* | **DOM JS thuần** | *(Server tự tính lại khi lưu)* |
| **24** | Lập Phiếu nhập kho mới | Hoàn tất lưu phiếu nhập kho & Cộng tồn kho | [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php) | *(Không dùng JS)* | [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php) $\to$ `createReceipt()` | **Form `POST`** | `import_receipts`, `import_receipt_details`, `products`, `stock_logs` |
| **25** | Chi tiết & In phiếu nhập | Xem chi tiết phiếu nhập & In phiếu khổ A4 (`window.print()`) | `receipts/detail.php`, `print.php` | `onclick="window.print()"` | `receipts/detail.php`, `print.php` | **Link `GET`** | `import_receipts`, `import_receipt_details`, `products`, `suppliers`, `users` |
| **26** | Lịch sử biến động kho | Lọc nhật ký biến động tồn kho theo Thiết bị, Loại, Ngày | [`modules/stock/logs.php`](file:///c:/xampp/htdocs/camera-store/modules/stock/logs.php) | *(Không dùng JS)* | [`modules/stock/logs.php`](file:///c:/xampp/htdocs/camera-store/modules/stock/logs.php) | **Form `GET`** | `stock_logs`, `products`, `users` |

---

## 5.2. Giải thích chuyên sâu 8 câu hỏi về cơ chế AJAX trong dự án

1. **AJAX là gì?**
   - **AJAX** (*Asynchronous JavaScript and XML*, ngày nay dùng định dạng **JSON** và hàm `fetch()`) là kỹ thuật cho phép trình duyệt dùng JavaScript gửi HTTP Request ngầm đến máy chủ PHP ở hậu cảnh và nhận dữ liệu trả về để cập nhật một phần nhỏ trên giao diện (`DOM`) **mà không cần tải lại (reload) toàn bộ trang web**.
2. **Tại sao chức năng đó dùng AJAX? (4 chức năng dùng AJAX trong `camera-store`)**
   - **Lọc và phân trang Danh mục khách hàng (`api/products.php`):** Khi khách tích chọn từng checkbox thương hiệu hoặc gõ từ khóa tìm kiếm, AJAX giúp lưới sản phẩm bên phải đổi ngay lập tức mà cột bộ lọc bên trái không bị nháy trắng hay cuộn lại lên đầu trang.
   - **Thêm/Bỏ sản phẩm so sánh (`api/compare.php`):** Khách đang lướt danh sách hàng chục máy ảnh có thể bấm chọn 3 máy liên tiếp để so sánh mà không bị văng khỏi vị trí đang cuộn.
   - **Kiểm tra trùng mã SKU khi đang gõ (`api/sku_check.php`):** Giúp Admin phát hiện mã SKU bị trùng ngay ở giây đầu tiên gõ phím, không phải đợi điền hết cả biểu mẫu dài rồi bấm Lưu mới biết bị trùng.
   - **Sửa nhanh Giá bán / Ngưỡng báo / Trạng thái (`api/quick_edit.php`):** Khi Admin cần điều chỉnh giá bán cho 10 mặt hàng trên bảng, chỉ cần sửa số và bấm nút tích xanh `.btn-quick-save` ngay trên dòng đó mà không phải mở 10 trang Sửa sản phẩm riêng biệt.
3. **Tại sao các chức năng khác KHÔNG dùng AJAX?**
   - Các thao tác như **Đăng nhập, Đăng xuất, Lưu sản phẩm mới (có upload file ảnh), Xóa sản phẩm, Xuất/Điều chỉnh kho, Lập phiếu nhập kho** đều là các giao dịch thay đổi trạng thái lớn cần chuyển trang theo mô hình **PRG (Post – Redirect – Get)** kèm thông báo `Flash Message` rõ ràng, hoặc như **Lọc bảng quản trị Admin (`products/list.php`, `receipts/list.php`, `stock/logs.php`)** sử dụng Form `GET` thuần để code đơn giản, dễ đọc, dễ bảo trì và chia sẻ URL báo cáo trực tiếp.
4. **Hàm `callApi()` trong [`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js#L18-L39) hoạt động như thế nào?**
   - Nhận vào `url` và `options`.
   - Tự động gọi `getMetaContent('csrf-token')` lấy mã CSRF từ thẻ `<meta name="csrf-token">` gắn vào HTTP Header `X-CSRF-Token`, đồng thời gắn `X-Requested-With: XMLHttpRequest`.
   - Gọi `await fetch(url, options)` và `await response.json()`.
   - Bọc trong `try...catch`: nếu rớt mạng hoặc server trả về lỗi không phải JSON, hàm tự trả về đối tượng `{ ok: false, status: 0, message: 'Lỗi kết nối mạng...' }` để các file gọi nó không bao giờ bị treo.
5. **CSRF Token được gửi trong AJAX như thế nào?**
   - Khi tải trang, PHP (`templates/header.php` dòng 22) in `<meta name="csrf-token" content="<?= e(csrfToken()) ?>">`.
   - Khi gọi AJAX `POST`, hàm `callApi()` (`js/app.js` dòng 21) đọc giá trị thẻ meta này và đặt vào header: `options.headers['X-CSRF-Token'] = ...`.
   - Ở phía PHP, khi HTTP Header `X-CSRF-Token` đi qua Apache/PHP, nó được ánh xạ tự động thành biến `$_SERVER['HTTP_X_CSRF_TOKEN']`. Hàm `csrfCheck()` (`includes/functions.php` dòng 49) đọc `$_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')` và kiểm tra bằng `hash_equals()`.
6. **Backend trả dữ liệu JSON bằng hàm nào?**
   - Bằng hàm `jsonResponse(array $data, int $code = 200): never` tại [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L35-L40): đặt `http_response_code($code)`, gửi header `Content-Type: application/json; charset=utf-8`, in `json_encode($data, JSON_UNESCAPED_UNICODE)` và gọi `exit`.
7. **Frontend nhận JSON và cập nhật DOM như thế nào?**
   - Với `api/products`: gán `gridBox.innerHTML = data.html` (`js/catalog.js` dòng 46).
   - Với `api/compare`: cập nhật `countSpan.textContent = String(res.count)` và đổi class/chữ của nút `.btn-compare` (`js/app.js` dòng 85–100).
   - Với `api/sku_check`: gán `skuFeedback.textContent = data.message` và đổi màu chữ xanh/đỏ (`js/admin.js` dòng 40–41).
   - Với `api/quick_edit`: thay thế `oldBadge.outerHTML = res.badge_html`, đổi màu hàng `row.classList` và hiện thông báo `showMessage(res.message, 'success')` (`js/admin.js` dòng 80–86).
8. **Nếu AJAX xảy ra lỗi thì xử lý ra sao?**
   - Nếu dữ liệu không hợp lệ (ví dụ: nhập giá âm ở sửa nhanh hoặc chọn quá 3 sản phẩm so sánh), Backend trả mã HTTP `422` kèm `ok: false` và câu thông báo lỗi tiếng Việt.
   - Tại `js/admin.js` (dòng 68–75), khi `res.ok === false`, code **tự động hoàn tác (rollback trên giao diện)** cả 3 ô Giá bán, Ngưỡng báo, Trạng thái về đúng giá trị cũ lưu trong thuộc tính `data-original` rồi gọi `showMessage(res.message, 'error')` hiện hộp báo lỗi màu đỏ.

---

# PHẦN 6. PHÂN TÍCH CÁC HÀM DÙNG CHUNG VÀ CƠ CHẾ BẢO MẬT

## 6.1. Bảng phân tích toàn bộ các hàm trong `includes/` (37 hàm)

### A. File [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php) (5 hàm truy vấn CSDL)

| Tên hàm & Dòng | Tham số đầu vào | Cách hoạt động bên trong | Giá trị trả về | Được gọi ở đâu? | Tại sao cần hàm này? |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **`getOne()`** *(Dòng 24–31)* | `string $sql`, `array $params = []` | `$pdo->prepare($sql)` $\to$ `execute($params)` $\to$ `$stmt->fetch()`. | `?array` (Mảng 1 dòng hoặc `null`) | `auth/login.php`, `catalog/detail.php`, `products/save.php`, `stock.php`... | Lấy nhanh 1 bản ghi theo ID/SKU an toàn tuyệt đối khỏi SQL Injection. |
| **`getAll()`** *(Dòng 34–40)* | `string $sql`, `array $params = []` | `$pdo->prepare($sql)` $\to$ `execute($params)` $\to$ `$stmt->fetchAll()`. | `array` (Mảng danh sách các dòng) | Hầu hết các file `list.php`, `detail.php`, `functions.php`... | Lấy danh sách nhiều dòng dữ liệu chỉ với 1 dòng gọi hàm gọn gàng. |
| **`getValue()`** *(Dòng 43–49)* | `string $sql`, `array $params = []` | `$pdo->prepare($sql)` $\to$ `execute($params)` $\to$ `$stmt->fetchColumn()`. | `mixed` (Giá trị cột đầu tiên) | `findProducts()`, `countLowOrOut()`, các file `delete.php`, `receipts/list.php`... | Tối ưu cho các câu đếm `SELECT COUNT(*)` mà không cần bóc tách mảng. |
| **`insert()`** *(Dòng 52–58)* | `string $sql`, `array $params = []` | `$pdo->prepare($sql)` $\to$ `execute($params)` $\to$ `(int)$pdo->lastInsertId()`. | `int` (ID vừa tự tăng) | `products/save.php`, `categories/save.php`, `brands/save.php`, `stock.php`... | Vừa chèn bản ghi mới vừa lấy ngay khóa chính `id` để chèn bảng phụ (`product_specs`, `stock_logs`). |
| **`execute()`** *(Dòng 61–67)* | `string $sql`, `array $params = []` | `$pdo->prepare($sql)` $\to$ `execute($params)` $\to$ `$stmt->rowCount()`. | `int` (Số dòng bị ảnh hưởng) | Tất cả các file `save.php`, `delete.php`, `api/quick_edit.php`, `stock.php`. | Thực thi `UPDATE` và `DELETE` có tham số bảo vệ ngắn gọn. |

### B. File [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php) (28 hàm tiện ích)

| Nhóm | Tên hàm & Dòng | Tham số đầu vào | Cách hoạt động & Giá trị trả về | Được gọi ở đâu? |
| :--- | :--- | :--- | :--- | :--- |
| **1. Điều hướng & Hiển thị** | `url()` *(11–15)* | `$module`, `$action='index'`, `$params=[]` | Ghép `_HOST_URL . '/index.php?' . http_build_query(...)`, lọc bỏ tham số rỗng $\to$ `string`. | Toàn bộ 35 file module & template. |
| | `redirect()` *(16)* | `string $url` | Gửi `header('Location: ' . $url); exit;` $\to$ `never`. | `redirectTo()`, `csrfCheck()`. |
| | `redirectTo()` *(17)* | `$module`, `$action='index'`, `$params=[]` | Gọi `redirect(url($module, $action, $params))` $\to$ `never`. | Mọi file xử lý `POST` (`login`, `logout`, `save`, `delete`, `adjust`). |
| | `e()` *(18)* | `$text` | Gọi `htmlspecialchars((string)($text ?? ''), ENT_QUOTES, 'UTF-8')` $\to$ `string`. | Toàn bộ các file có in dữ liệu ra HTML. |
| | `formatMoney()` *(19)* | `$amount` | `number_format((float)$amount, 0, ',', '.') . ' đ'` $\to$ `string`. | `product_card.php`, `detail.php`, `compare/index.php`, `receipts/*`. |
| | `imageUrl()` *(21–26)* | `$path` | Trả về URL đầy đủ tới `/uploads/products/...`, `/images/products/...` hoặc `default-gear.svg`. | `home/index.php`, `product_card.php`, `detail.php`, `products/list.php`, `form.php`. |
| **2. Flash & JSON** | `setFlash()` *(29)* | `$type`, `$message` | Thêm thông báo vào `$_SESSION['flashes'][]` $\to$ `void`. | Mọi file xử lý hành động cần báo kết quả sau redirect. |
| | `getFlashes()` *(30–34)* | *(Không có)* | Lấy mảng `$_SESSION['flashes']` và `unset()` ngay $\to$ `array`. | `templates/header.php` (dòng 15). |
| | `jsonResponse()` *(35–40)* | `array $data`, `int $code=200` | Đặt mã HTTP, gửi header JSON, `echo json_encode(...)` và `exit` $\to$ `never`. | `index.php`, `csrfCheck()`, `requireAdmin()`, `modules/api/*.php`. |
| **3. Bảo mật CSRF & Auth** | `csrfToken()` *(43–46)* | *(Không có)* | Tạo/lấy chuỗi `bin2hex(random_bytes(32))` trong `$_SESSION['csrf_token']` $\to$ `string`. | `templates/header.php`, `csrfField()`, `csrfCheck()`. |
| | `csrfField()` *(47)* | *(Không có)* | Trả về `<input type="hidden" name="csrf_token" value="...">` $\to$ `string`. | Mọi `<form method="post">` trên toàn hệ thống. |
| | `csrfCheck()` *(48–55)* | `bool $asJson=false` | Đối chiếu token bằng `hash_equals()`; nếu sai trả JSON 403 hoặc redirect kèm Flash lỗi. | `index.php` (dòng 36). |
| | `isLogin()` *(56)* | *(Không có)* | Kiểm tra `!empty($_SESSION['user']) && role === 'ADMIN'` $\to$ `bool`. | `header.php`, `auth/login.php`, `requireAdmin()`. |
| | `currentUser()` *(57)* | *(Không có)* | Trả về mảng `$_SESSION['user']` hoặc `null` $\to$ `?array`. | `products/save.php`, `products/adjust.php`, `receipts/add.php`. |
| | `requireAdmin()` *(58–64)* | `bool $asJson=false` | Nếu `!isLogin()` thì trả JSON 401 hoặc redirect về `auth/login`. | `index.php` (dòng 31). |
| **4. Đọc Input & Validate** | `post()`, `get()`, `postInt()`, `getInt()` *(67–70)* | `$key`, `$default` | Đọc `$_POST`/`$_GET` an toàn, `trim()` chuỗi hoặc ép kiểu `(int)`. | Tất cả các file trong `modules/`. |
| | `isPhone()` *(71)* | `string $phone` | Kiểm tra Regex `/^0\d{9,10}$/` $\to$ `bool`. | `modules/suppliers/save.php`. |
| | `isEmail()` *(72)* | `string $email` | Kiểm tra ` filter_var($email, FILTER_VALIDATE_EMAIL)` $\to$ `bool`. | `modules/suppliers/save.php`. |
| | `textLength()` *(73)* | `string $text` | Đếm độ dài chuỗi tiếng Việt bằng `mb_strlen($text, 'UTF-8')` $\to$ `int`. | Các file `save.php`, `adjust.php`, `stock.php`. |
| **5. Nhãn kho & Phân trang** | `stockInfo()` *(76–81)* | `$quantity`, `$minStock`, `$status` | Trả về mảng `['code', 'label', 'class', 'icon']` theo 4 trạng thái tồn kho. | `stockBadge()`, `products/list.php`, `products/export.php`, `api/quick_edit.php`. |
| | `stockBadge()` *(82–85)* | `array $product` | Trả về thẻ HTML `<span class="badge-stock ...">` $\to$ `string`. | `product_card.php`, `detail.php`, `compare/index.php`, `products/list.php`. |
| | `paginate()` *(86–91)* | `$total`, `$page`, `$perPage` | Tính `pages`, kẹp `page` hợp lệ và tính `offset` $\to$ `array`. | `findProducts()`, `receipts/list.php`, `stock/logs.php`. |
| | `renderPagination()` *(92–104)* | `$page`, `$pages`, `array $params` | Vẽ thanh `<ul class="pagination">` giữ nguyên bộ lọc và có `data-page` $\to$ `string`. | `product_grid.php`, `products/list.php`, `receipts/list.php`, `stock/logs.php`. |
| **6. Lọc SP, Đã xem & So sánh** | `buildProductWhere()` *(107–136)* | `array $filters`, `bool $isShop` | Tạo câu điều kiện `WHERE` và mảng `$params` cho tìm kiếm/lọc sản phẩm. | `findProducts()`. |
| | `applyPriceAndStockWhere()` *(138–154)* | `$filters`, `&$conditions`, `&$params` | Thêm điều kiện lọc khoảng giá (tự đảo nếu min > max) và tình trạng kho. | `buildProductWhere()`. |
| | `findProducts()` *(156–167)* | `$filters`, `$isShop`, `$page`, `$perPage` | Truy vấn danh sách sản phẩm có lọc, sắp xếp, phân trang và gắn thông số. | `home/index.php`, `catalog/list.php`, `api/products.php`, `products/list.php`, `export.php`. |
| | `attachSpecs()` *(169–180)* | `array &$products` | Gắn tối đa 3 thông số kỹ thuật vào mảng sản phẩm bằng 1 câu `WHERE IN (...)`. | `findProducts()`, `catalog/detail.php`. |
| | `getCategoryTree()` *(182–200)* | *(Không có)* | Trả về mảng danh mục phân cấp 2 tầng (Cha $\to$ Con có dấu `'— '`). | `catalog/list.php`, `products/list.php`, `products/form.php`, `categories/list.php`. |
| | `pushRecent()` & `getRecentProducts()` *(202–217)* | `int $productId` | Lưu và lấy tối đa 8 sản phẩm đã xem gần đây trong `$_SESSION['recent']`. | `catalog/detail.php`, `home/index.php`. |
| | `getCompareIds()` *(219–227)* | *(Không có)* | Lọc giữ tối đa 3 ID sản phẩm `ACTIVE` trong `$_SESSION['compare']`. | `header.php`, `home/index.php`, `product_card.php`, `compare/index.php`, `api/compare.php`. |
| **7. Upload ảnh** | `saveProductImage()` & `deleteProductImage()` *(230–247)* | `$file` / `?string $path` | Kiểm tra MIME thật (`finfo_file`), lưu ảnh tên ngẫu nhiên vào `uploads/products/` và xóa ảnh cũ an toàn. | `modules/products/save.php`, `modules/products/delete.php`. |

### C. File [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php) (4 hàm nghiệp vụ kho)

| Tên hàm & Dòng | Tham số đầu vào | Cách hoạt động bên trong | Giá trị trả về | Được gọi ở đâu? |
| :--- | :--- | :--- | :--- | :--- |
| **`changeStock()`** *(Dòng 11–47)* | `$productId`, `$delta`, `$type`, `$reason`, `$userId`, `$receiptId=null` | Mở/dùng chung Transaction $\to$ `SELECT ... FOR UPDATE` $\to$ Chặn `$after < 0` $\to$ `UPDATE products` $\to$ `INSERT INTO stock_logs`. | `int` (Số lượng tồn kho mới `$after`) | `products/save.php` (dòng 70), `products/adjust.php` (dòng 36), `createReceipt()` (dòng 99). |
| **`validateReceiptInput()`** *(Dòng 50–75)* | `$supplierId`, `$importDate`, `array $lines` | Kiểm tra nhà cung cấp tồn tại, ngày nhập `<= hôm nay`, số lượng `1..100000`, giá `>= 0` và không trùng sản phẩm trên nhiều dòng. | `void` *(Ném `Exception` nếu sai)* | `createReceipt()` (dòng 81). |
| **`createReceipt()`** *(Dòng 78–110)* | `$supplierId`, `$importDate`, `$lines`, `$note`, `$userId` | Sắp xếp `$lines` theo `product_id` chống Deadlock $\to$ Mở Transaction $\to$ Tạo `import_receipts` $\to$ Chèn `import_receipt_details` + gọi `changeStock('IMPORT')` $\to$ Cập nhật `total_amount` $\to$ `commit()`. | `int` (`$receiptId` vừa tạo) | `modules/receipts/add.php` (dòng 28). |
| **`countLowOrOut()`** *(Dòng 113–116)* | *(Không có)* | Đếm số sản phẩm `ACTIVE` có `quantity = 0` hoặc `quantity <= min_stock`. | `int` | `templates/header.php` (dòng 14). |

---

## 6.2. Phân tích 10 Cơ Chế Bảo Mật & Toàn Vẹn Dữ Liệu (Đủ 7 tiêu chí bắt buộc)

| STT | Cơ chế bảo mật | 1. Là gì? & 2. Rủi ro nếu không có | 3–5. Triển khai ở file nào, dòng nào & Code hoạt động ra sao? | 6–7. Khi dữ liệu hợp lệ vs Khi vi phạm |
| :-: | :--- | :--- | :--- | :--- |
| **1** | **Bảo vệ Session & Chống Session Fixation** | Cơ chế quản lý phiên đăng nhập trên Server. Nếu thiếu `httponly` hoặc không đổi Session ID khi đăng nhập, kẻ tấn công có thể dùng XSS đọc `document.cookie` hoặc gài sẵn `PHPSESSID` (Session Fixation) để chiếm quyền Admin. | - [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php#L12-L13): `session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']); session_start();`<br>- [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php#L33): gọi `session_regenerate_id(true);` ngay khi xác thực mật khẩu thành công.<br>- [`modules/auth/logout.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/logout.php#L23-L36): xóa sạch `$_SESSION`, xóa cookie trình duyệt và `session_destroy()`. | - **Hợp lệ:** Duy trì phiên Admin an toàn qua cookie `httponly`.<br>- **Vi phạm:** Cookie cũ bị hủy ngay khi đăng nhập/đăng xuất; JS không thể đọc được `PHPSESSID`. |
| **2** | **Xác thực Mật khẩu Admin (`bcrypt` + Chống Timing Attack)** | Lưu mật khẩu dạng băm một chiều `bcrypt` (`$2y$10$...`). Nếu lưu mật khẩu dạng văn bản thuần (plain text) hoặc MD5, lộ DB sẽ lộ toàn bộ mật khẩu. | - [`modules/auth/login.php`](file:///c:/xampp/htdocs/camera-store/modules/auth/login.php#L23-L25): Truy vấn user theo `username`, luôn chạy `password_verify($password, $user ? $user['password'] : $dummyHash)` để thời gian tính toán CPU luôn như nhau dù tài khoản có tồn tại hay không. | - **Hợp lệ:** Lưu `$_SESSION['user']` và chuyển vào `products/list`.<br>- **Vi phạm:** Ghi Flash lỗi `'Sai tên đăng nhập hoặc mật khẩu.'` và quay lại trang login. |
| **3** | **Kiểm soát Quyền truy cập tập trung (`requireAdmin` & `_STORE_ACCESS`)** | Chặn khách vãng lai truy cập vào các trang/API quản trị và chặn gõ URL chạy trực tiếp file con. Nếu thiếu, khách có thể tự gõ `?module=products&action=delete` để xóa dữ liệu. | - [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php#L14) định nghĩa `_STORE_ACCESS`; toàn bộ 38 file PHP con đều có `if (!defined('_STORE_ACCESS')) { die('Truy cập không hợp lệ'); }` ở dòng 8.<br>- [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php#L26-L32) kiểm tra `$adminModules` và `$adminApiActions`, gọi `requireAdmin($isApi)` ([`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L58-L64)). | - **Hợp lệ:** Cho phép nạp file module quản trị.<br>- **Vi phạm:** Trả JSON `401 Unauthorized` (với AJAX) hoặc chuyển hướng về `?module=auth&action=login`. |
| **4** | **Chống tấn công CSRF (`csrfToken`, `csrfField`, `csrfCheck`)** | Chống giả mạo yêu cầu liên trang (Cross-Site Request Forgery). Nếu không có, trang web độc hại bên ngoài có thể tự động gửi form ẩn đến `camera-store` để xóa sản phẩm hoặc đăng xuất Admin. | - [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L43-L55): sinh token 64 ký tự hex bằng `random_bytes(32)`, nhúng vào mọi form qua `csrfField()` và thẻ `<meta name="csrf-token">`.<br>- [`index.php`](file:///c:/xampp/htdocs/camera-store/index.php#L35-L37): tự động gọi `csrfCheck($isApi)` cho **mọi request POST** trên toàn hệ thống, so sánh bằng `hash_equals()`. | - **Hợp lệ:** Cho phép request POST đi tiếp vào module.<br>- **Vi phạm:** Trả JSON `403 Forbidden` (với AJAX) hoặc báo Flash lỗi `'Phiên biểu mẫu không hợp lệ'` và dừng ngay. |
| **5** | **Chống tấn công SQL Injection (`PDO Prepared Statements` + Whitelist `ORDER BY`)** | Tách biệt hoàn toàn câu lệnh SQL và dữ liệu người dùng nhập. Nếu nối chuỗi trực tiếp (`"WHERE name = '$q'"`), kẻ tấn công có thể nhập `' OR 1=1 --` để phá hủy CSDL. | - [`includes/connect.php`](file:///c:/xampp/htdocs/camera-store/includes/connect.php#L16): đặt `PDO::ATTR_EMULATE_PREPARES => false` và dùng `$pdo->prepare($sql)` + `$stmt->execute($params)` trong cả 5 hàm truy vấn.<br>- [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L158-L159): mệnh đề `ORDER BY` được lọc qua mảng danh sách trắng cố định `$sortOptions`. | - **Hợp lệ:** Truy vấn chính xác kể cả khi từ khóa có dấu nháy `'`, `"`, `%`, `_`.<br>- **Vi phạm:** Mọi mã SQL độc hại bị coi là chuỗi văn bản thuần túy, vô hiệu hóa 100% SQL Injection. |
| **6** | **Chống tấn công XSS (`e()` & `textContent`)** | Ngăn chặn chèn mã kịch bản `<script>` độc hại vào tên sản phẩm, mô tả, lý do kho hoặc thông báo lỗi. | - Phía PHP: hàm `e($text)` ([`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L18)) dùng `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` ở mọi câu lệnh `<?= e(...) ?>`.<br>- Phía JS: hàm `showMessage()` ([`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js#L50)), `#sku-feedback` và Modal trong `js/admin.js` đều gán bằng `.textContent` thay vì `.innerHTML`. | - **Hợp lệ:** Hiển thị đúng văn bản gốc trên màn hình.<br>- **Vi phạm:** Chuỗi `<script>alert(1)</script>` bị biến thành `&lt;script&gt;...` vô hại. |
| **7** | **Bảo mật Upload Ảnh (`saveProductImage` + `.htaccess`)** | Ngăn chặn kẻ tấn công đổi đuôi file mã độc `shell.php` thành `shell.jpg` hoặc tải file `.svg` chứa `<script>` lên máy chủ để chiếm quyền điều khiển (RCE / Stored XSS). | - [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L230-L242): kiểm tra `size <= 2MB`, dùng `finfo_file()` kiểm tra MIME thực tế bên trong file + `getimagesize()`, chỉ cho phép `image/jpeg`, `image/png`, `image/webp` (cấm SVG), đổi tên file thành `bin2hex(random_bytes(16))`.<br>- [`uploads/products/.htaccess`](file:///c:/xampp/htdocs/camera-store/uploads/products/.htaccess): chặn thực thi mọi file script trong thư mục upload. | - **Hợp lệ:** Lưu ảnh với tên ngẫu nhiên an toàn vào `uploads/products/`.<br>- **Vi phạm:** Ném `Exception` từ chối lưu file và báo lỗi Flash trên form. |
| **8** | **Nguyên tắc Bất biến Tồn kho (Stock Invariant Control)** | Đảm bảo số lượng tồn kho `products.quantity` luôn khớp 100% với tổng biến động trong `stock_logs` và không bao giờ bị âm. | - [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php#L100-L102) & [`save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php#L65): khi sửa sản phẩm không cho sửa cột `quantity`.<br>- [`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php#L16-L18): chặn mã `422` nếu gửi trường `quantity`.<br>- [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L11-L47): chỉ `changeStock()` mới được cập nhật `quantity` kèm kiểm tra `$after < 0`. | - **Hợp lệ:** Cập nhật tồn kho và tự động sinh dòng `stock_logs` đối ứng.<br>- **Vi phạm:** Chặn đứng mọi hành vi sửa chui tồn kho hoặc xuất quá số lượng hiện còn. |
| **9** | **Giao dịch Cơ sở dữ liệu (`PDO Transaction`)** | Đảm bảo một nghiệp vụ gồm nhiều câu lệnh SQL (`INSERT`/`UPDATE` trên nhiều bảng) hoặc thành công toàn bộ (`commit`), hoặc hoàn tác toàn bộ (`rollBack`) nếu có lỗi ở bất kỳ bước nào. | - Triển khai tại 3 nơi: `changeStock()` ([`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L19-L46)), `createReceipt()` ([`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L84-L109)) và [`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php#L61-L95). | - **Hợp lệ:** `$pdo->commit()` lưu đồng bộ tất cả các bảng.<br>- **Vi phạm:** `$pdo->rollBack()` khôi phục dữ liệu về nguyên trạng như chưa từng chạy. |
| **10** | **Khóa dòng chống tranh chấp (`SELECT ... FOR UPDATE` + Sắp xếp chống Deadlock)** | Ngăn chặn lỗi **Race Condition** (2 quản trị viên bấm xuất kho cùng 1 máy ảnh ở cùng 1 мили-giây khiến tồn kho bị trừ sai hoặc bị âm) và chống **Deadlock** khi lập 2 phiếu nhập cùng lúc. | - [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L23): `SELECT id, quantity FROM products WHERE id = ? FOR UPDATE` khóa cứng dòng sản phẩm trong suốt Transaction.<br>- [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L82): `usort($lines, ...)` sắp xếp các dòng hàng theo `product_id` tăng dần trước khi khóa dòng để 2 Transaction không bao giờ khóa chéo nhau. | - **Hợp lệ:** Các giao dịch xếp hàng tuần tự xử lý chính xác từng đơn vị tồn kho.<br>- **Vi phạm:** Nếu giao dịch trước đã xuất hết hàng, giao dịch đến sau đọc số tồn mới (`0`), thấy `$after < 0` nên tự `rollBack()` an toàn. |

---

# PHẦN 7. TỔNG HỢP TOÀN BỘ LUỒNG LIÊN KẾT GIỮA CÁC FILE

## 7.1. Sơ đồ kiến trúc liên kết tổng thể toàn bộ hệ thống (`Master Architecture Diagram`)

```mermaid
flowchart TD
    Browser["Trình duyệt Người dùng (Khách hàng & Admin)"]

    subgraph FE_Assets["Tầng Frontend Tĩnh (CSS & JS)"]
        StyleCSS["templates/assets/css/style.css"]
        AppJS["js/app.js (callApi, showMessage, .btn-compare)"]
        CatJS["js/catalog.js (loadCatalogProducts, popstate)"]
        AdmJS["js/admin.js (SKU check, Quick edit, Modal, Dynamic rows)"]
    end

    Browser -->|"Mọi HTTP GET / POST / AJAX"| IndexPHP["index.php (Front Controller)"]

    subgraph Core_BE["Tầng Lõi Backend (Config & Includes)"]
        ConfigPHP["config.php (Hằng số DB, _HOST_URL, Giới hạn)"]
        ConnectPHP["includes/connect.php (PDO + getOne, getAll, getValue, insert, execute)"]
        FuncPHP["includes/functions.php (28 hàm: URL, XSS, CSRF, Auth, Filter, Upload)"]
        StockPHP["includes/stock.php (changeStock, validateReceiptInput, createReceipt)"]
    end

    IndexPHP --> ConfigPHP --> ConnectPHP --> FuncPHP --> StockPHP

    subgraph Templates_Shared["Tầng Giao diện Dùng chung (templates/)"]
        HeaderPHP["templates/header.php (Navbar, CSRF meta, Flash)"]
        FooterPHP["templates/footer.php (Footer, nạp JS)"]
        CardPHP["templates/product_card.php (Thẻ sản phẩm)"]
        GridPHP["templates/product_grid.php (Lưới SP + Phân trang)"]
    end

    subgraph Modules_Public["Phân hệ Khách hàng (modules/)"]
        HomeMod["home/index.php"]
        CatList["catalog/list.php"]
        CatDetail["catalog/detail.php"]
        CatClear["catalog/clear_recent.php"]
        CompMod["compare/index.php"]
    end

    subgraph Modules_API["Phân hệ API AJAX (modules/api/)"]
        ApiProd["api/products.php"]
        ApiComp["api/compare.php"]
        ApiSku["api/sku_check.php"]
        ApiQuick["api/quick_edit.php"]
    end

    subgraph Modules_Admin["Phân hệ Quản trị Kho (modules/)"]
        AuthMod["auth/login.php & logout.php"]
        ProdMod["products/list, form, save, delete, adjust, export.php"]
        CatAdmin["categories/list, save, delete.php"]
        BrandAdmin["brands/list, save, delete.php"]
        SupAdmin["suppliers/list, save, delete.php"]
        RecAdmin["receipts/list, add, detail, print.php"]
        StockAdmin["stock/logs.php"]
    end

    IndexPHP --> Modules_Public
    IndexPHP --> Modules_API
    IndexPHP -->|"requireAdmin() + csrfCheck()"| Modules_Admin

    CatJS -.->|"AJAX GET"| ApiProd
    AppJS -.->|"AJAX POST"| ApiComp
    AdmJS -.->|"AJAX GET/POST"| ApiSku & ApiQuick

    HomeMod & CatDetail --> CardPHP
    CatList & ApiProd --> GridPHP --> CardPHP
    Modules_Public & Modules_Admin --> HeaderPHP & FooterPHP
    HeaderPHP -.-> StyleCSS
    FooterPHP -.-> AppJS & CatJS & AdmJS

    ConnectPHP <-->|"PDO Prepared Statements + Transaction"| MySQL[("MySQL: camera_store_db\n(9 Bảng: users, categories, brands,\nsuppliers, products, product_specs,\nimport_receipts, import_receipt_details, stock_logs)")]
```

---

## 7.2. Sơ đồ liên kết chi tiết theo từng nhóm chức năng

### 1. Sơ đồ luồng xem, lọc sản phẩm và gợi ý cùng Ngàm (Phân hệ Khách hàng)
```text
[Khách hàng truy cập ?module=catalog&action=list]
        │
        ├─► (Lần tải đầu SSR): index.php ──► modules/catalog/list.php
        │       ├── gọi getCategoryTree(), getAll('SELECT * FROM brands')
        │       ├── gọi findProducts($filterParams, true, $page, 9) (includes/functions.php)
        │       │       ├── gọi buildProductWhere() + applyPriceAndStockWhere()
        │       │       ├── gọi getValue('SELECT COUNT(*) FROM products ...')
        │       │       ├── gọi getAll('SELECT p.*, c.name, b.name, s.name FROM products ... LIMIT 9 OFFSET ...')
        │       │       └── gọi attachSpecs() (SELECT ... FROM product_specs WHERE product_id IN (...))
        │       └── nạp templates/header.php ──► templates/product_grid.php ──► templates/product_card.php ──► templates/footer.php
        │
        ├─► (Khi gõ tìm kiếm / đổi bộ lọc / bấm số trang AJAX):
        │       js/catalog.js (loadCatalogProducts) ──► js/app.js (callApi)
        │       ──► GET index.php?module=api&action=products&...
        │       ──► modules/api/products.php ──► findProducts() ──► ob_start() nạp templates/product_grid.php
        │       ──► jsonResponse({ok: true, html, total, page, pages})
        │       ──► js/catalog.js gán gridBox.innerHTML = data.html + history.pushState()
        │
        └─► (Khi bấm vào 1 sản phẩm ?module=catalog&action=detail&id=ID):
                index.php ──► modules/catalog/detail.php
                ├── gọi getOne() lấy sản phẩm từ bảng products JOIN categories, brands, suppliers
                ├── gọi pushRecent($productId) lưu vào $_SESSION['recent']
                ├── gọi getAll() lấy thông số từ bảng product_specs
                └── tìm thông số 'Ngàm' ──► truy vấn 4 sản phẩm khác danh mục có cùng 'Ngàm' ──► nạp templates/product_card.php
```

### 2. Sơ đồ luồng So sánh sản phẩm (AJAX + Session + Union thông số)
```text
[Khách bấm nút ".btn-compare" trên thẻ sản phẩm hoặc trang chi tiết]
        │
        ▼
js/app.js (Dòng 66-103) bắt sự kiện click ──► gọi callApi('index.php?module=api&action=compare', POST {action: 'toggle', product_id})
        │
        ▼
index.php (csrfCheck) ──► modules/api/compare.php
        ├── gọi getCompareIds() kiểm tra các ID trong $_SESSION['compare']
        ├── nếu đã có ──► gỡ khỏi $_SESSION['compare'] (in_compare = false)
        ├── nếu chưa có & count < 3 ──► kiểm tra SP ACTIVE trong bảng products ──► thêm vào $_SESSION['compare'] (in_compare = true)
        └── nếu đã đủ 3 SP ──► trả lỗi HTTP 422 "Chỉ được so sánh tối đa 3 thiết bị cùng lúc."
        │
        ▼
js/app.js nhận JSON ──► cập nhật số đếm #nav-compare-count + đổi màu nút + gọi showMessage()
        │
        ▼
[Khi khách mở trang ?module=compare&action=index]
        │
        ▼
modules/compare/index.php
        ├── gọi getCompareIds() lấy mảng ID từ $_SESSION['compare']
        ├── gọi getAll() trên bảng products và bảng product_specs
        ├── hợp nhất toàn bộ tên thông số vào $allSpecs và ánh xạ $specMap[$productId][$specName]
        └── vẽ bảng đối chiếu trực tiếp (nút .btn-compare-remove / .btn-compare-clear gọi lại api/compare.php rồi reload)
```

### 3. Sơ đồ luồng Quản lý Sản phẩm, Kiểm tra SKU & Sửa nhanh (Phân hệ Admin)
```text
[Quản trị viên vào ?module=products&action=list]
        │
        ├─► Sửa nhanh trên dòng (.quick-price, .quick-min-stock, .quick-status + click .btn-quick-save):
        │       js/admin.js (Dòng 47-87) ──► callApi('index.php?module=api&action=quick_edit', POST)
        │       ──► index.php (requireAdmin + csrfCheck) ──► modules/api/quick_edit.php
        │       ──► Chặn nếu có 'quantity' (422) ──► execute('UPDATE products SET price=?, min_stock=?, status=? WHERE id=?')
        │       ──► Tính lại stockInfo() + stockBadge() ──► trả JSON ──► js/admin.js cập nhật badge & màu dòng (lỗi thì hoàn tác từ data-original)
        │
        ├─► Thêm / Sửa sản phẩm (?module=products&action=form ──► POST ?module=products&action=save):
        │       ├── Khi gõ #sku-input: js/admin.js (Dòng 15-44) ──► GET ?module=api&action=sku_check ──► modules/api/sku_check.php
        │       └── Khi Submit form: modules/products/save.php
        │               ├── Validate dữ liệu + kiểm tra trùng mã SKU
        │               ├── Gọi saveProductImage($_FILES['image']) lưu ảnh vào uploads/products/
        │               └── Mở PDO Transaction:
        │                     ├── [Sửa]: UPDATE products + DELETE product_specs cũ + INSERT product_specs mới
        │                     └── [Thêm mới]: INSERT products (quantity=0) + INSERT product_specs + nếu initial_quantity > 0 thì gọi changeStock('ADJUSTMENT', 'Tồn đầu kỳ')
        │
        └─► Xóa sản phẩm (POST ?module=products&action=delete từ #deleteModal):
                modules/products/delete.php
                ├── Đếm COUNT(*) trong stock_logs và import_receipt_details
                ├── Nếu > 0: UPDATE products SET status = 'INACTIVE' (Xóa mềm bảo vệ lịch sử kho)
                └── Nếu = 0: DELETE FROM products + deleteProductImage() (Xóa cứng)
```

### 4. Sơ đồ luồng Lập Phiếu Nhập Kho, Xuất Kho & Kiểm Kê (`Transaction` + `FOR UPDATE`)
```text
  [Luồng A: Lập Phiếu Nhập Kho]                        [Luồng B: Xuất Kho / Kiểm Kê]
  modules/receipts/add.php (Form POST)                 modules/products/list.php (#adjustModal POST)
               │                                                    │
               ▼                                                    ▼
  createReceipt() (includes/stock.php)                 modules/products/adjust.php
  1. validateReceiptInput() (chặn trùng SP,            1. Kiểm tra quantity (1..100000) & reason
     kiểm tra ngày nhập <= hôm nay)                    2. Quy đổi dấu (+/-) theo EXPORT /
  2. usort($lines) theo product_id (chống Deadlock)       ADJUSTMENT_ADD / ADJUSTMENT_SUB
  3. $pdo->beginTransaction()                                       │
  4. INSERT INTO import_receipts                                    │
  5. Duyệt từng dòng:                                               │
     INSERT INTO import_receipt_details                             │
               │                                                    │
               └──────────────────────┐      ┌──────────────────────┘
                                      ▼      ▼
                     changeStock($productId, $delta, $type, $reason, $userId, $receiptId)
                                 (includes/stock.php Dòng 11-47)
                     ┌──────────────────────────────────────────────────────────┐
                     │ 1. Mở hoặc dùng chung PDO Transaction                    │
                     │ 2. SELECT id, quantity FROM products WHERE id=?          │
                     │    FOR UPDATE  (Khóa dòng chống 2 người xuất cùng lúc)   │
                     │ 3. Tính $after = $before + $delta                        │
                     │    Nếu $after < 0 ──► throw Exception ──► rollBack()!    │
                     │ 4. UPDATE products SET quantity = $after WHERE id = ?    │
                     │ 5. INSERT INTO stock_logs (product_id, user_id, type,    │
                     │    change_qty, quantity_before, quantity_after, reason,  │
                     │    receipt_id)                                           │
                     │ 6. $pdo->commit()                                        │
                     └──────────────────────────────────────────────────────────┘
                                                 │
                                                 ▼
                     Tra cứu đối soát tại: modules/stock/logs.php (?module=stock&action=logs)
                     và In chứng từ A4 tại: modules/receipts/print.php (?module=receipts&action=print&id=...)
```
