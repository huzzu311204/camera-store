# ProGear Studio — Hệ thống Quản lý Sản phẩm & Tồn kho Thiết bị Nhiếp ảnh

> **Phiên bản viết lại theo kiến trúc Hàm Thuần PHP (SpeedShip Style)**
> Ngắn gọn, trực quan, không dùng Class/Namespace/Framework — người mới học PHP đọc từ trên xuống là hiểu ngay luồng hoạt động.

---

## 1. Yêu cầu Hệ thống

- **PHP:** Phiên bản `8.0` trở lên (khuyến nghị PHP `8.1` / `8.2` trên XAMPP).
- **PHP Extensions bắt buộc:**
  - `pdo_mysql` (kết nối MySQL bằng Prepared Statements)
  - `mbstring` (xử lý chuỗi tiếng Việt UTF-8)
  - `fileinfo` (kiểm tra MIME thực tế của file ảnh tải lên)
- **Cơ sở dữ liệu:** MySQL `5.7+` hoặc MariaDB `10.4+` (bộ mã `utf8mb4_unicode_ci`).
- **Web Server:** Apache `2.4+` (bật `mod_rewrite` để `.htaccess` bảo vệ thư mục nội bộ).

---

## 2. Hướng dẫn Cài đặt trên XAMPP

### Bước 1: Đặt mã nguồn vào thư mục `htdocs`
Sao chép toàn bộ thư mục dự án vào:
```text
C:\xampp\htdocs\camera-store
```

### Bước 2: Khởi động dịch vụ
Mở **XAMPP Control Panel** và bấm **Start** cho **Apache** và **MySQL**.

### Bước 3: Khởi tạo Cơ sở dữ liệu (`camera_store_db`)
Chạy lệnh nạp file `database/schema.sql` với bảng mã `utf8mb4` trong Command Prompt / PowerShell:
```bash
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < C:\xampp\htdocs\camera-store\database\schema.sql
```
*(Hoặc mở `http://localhost/phpmyadmin`, vào tab **Import**, chọn file `database/schema.sql`, chọn Character set là `utf8mb4` rồi bấm **Go**).*

### Bước 4: Cấu hình kết nối (nếu MySQL khác mặc định)
Mặc định file `config.php` kết nối tới `localhost:3306`, database `camera_store_db`, user `root`, mật khẩu rỗng. Bạn có thể ghi đè qua biến môi trường (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`) hoặc sửa trực tiếp trong `config.php`.

---

## 3. Địa chỉ Truy cập

- **Trang Cửa hàng (Khách):** `http://localhost/camera-store/index.php`
- **Danh mục & Lọc thiết bị:** `http://localhost/camera-store/index.php?module=catalog&action=list`
- **Bảng So sánh thiết bị:** `http://localhost/camera-store/index.php?module=compare&action=index`
- **Đăng nhập Quản trị (Admin):** `http://localhost/camera-store/index.php?module=auth&action=login`
- **Quản lý Sản phẩm & Tồn kho:** `http://localhost/camera-store/index.php?module=products&action=list`

---

## 4. Cách Đặt / Đổi Mật khẩu Quản trị viên (`admin`)

Để đảm bảo an toàn bảo mật, mật khẩu văn bản thuần **không** được ghi trong kho mã nguồn. Khi mới cài đặt hoặc cần đổi mật khẩu cho tài khoản `admin`:

1. Mở terminal và tạo chuỗi băm Bcrypt mới bằng PHP CLI:
   ```bash
   C:\xampp\php\php.exe -r "echo password_hash('MatKhauMoiCuaBan', PASSWORD_BCRYPT) . PHP_EOL;"
   ```
2. Cập nhật chuỗi băm vừa sinh ra vào bảng `users` trong MySQL:
   ```sql
   USE camera_store_db;
   UPDATE users
   SET password = '<CHUOI_HASH_VUA_TAO>'
   WHERE username = 'admin';
   ```

---

## 5. Cấu trúc Thư mục (Phân loại rõ đâu là FE, đâu là BE)

- **`[BE]` (100% Backend):** Chạy trên máy chủ PHP / MySQL, không có giao diện HTML.
- **`[FE]` (100% Frontend):** Chạy trên trình duyệt của người dùng (CSS, JavaScript, ảnh).
- **`[BE + FE]` (Kết hợp):** Nửa đầu file là code PHP lấy dữ liệu từ MySQL (`[BE]`), nửa dưới file là khung giao diện HTML hiển thị ra màn hình (`[FE]`).

```text
camera-store/
├── index.php                  # [BE] Cổng điều hướng duy nhất (?module=...&action=...)
├── config.php                 # [BE] Cấu hình kết nối DB, _HOST_URL, múi giờ, hằng số giới hạn
├── .htaccess                  # [BE] Chặn truy cập trực tiếp thư mục includes/ và database/
├── includes/                  # [100% BE - Thư viện hàm dùng chung, không chứa HTML]
│   ├── connect.php            # [BE] Khởi tạo PDO + 5 hàm: getOne, getAll, getValue, insert, execute
│   ├── functions.php          # [BE] Bộ hàm dùng chung (URL, escape XSS, CSRF, phân trang, lọc SP, upload ảnh)
│   └── stock.php              # [BE] Nghiệp vụ kho (changeStock, createReceipt, countLowOrOut)
├── modules/
│   ├── home/index.php         # [BE + FE] Trang chủ cửa hàng
│   ├── catalog/               # list.php [BE+FE], detail.php [BE+FE], clear_recent.php [BE]
│   ├── compare/index.php      # [BE + FE] Bảng so sánh tối đa 3 thiết bị
│   ├── auth/                  # login.php [BE+FE], logout.php [BE - chỉ nhận POST]
│   ├── products/              # list.php [BE+FE], form.php [BE+FE] | save.php, delete.php, adjust.php, export.php [100% BE]
│   ├── categories/            # list.php [BE+FE] | save.php, delete.php [100% BE] (cây danh mục 2 cấp)
│   ├── brands/                # list.php [BE+FE] | save.php, delete.php [100% BE]
│   ├── suppliers/             # list.php [BE+FE] | save.php, delete.php [100% BE]
│   ├── receipts/              # list.php, add.php, detail.php, print.php [BE + FE]
│   ├── stock/logs.php         # [BE + FE] Lịch sử biến động tồn kho
│   └── api/                   # [100% BE - Trả JSON cho AJAX] products.php, compare.php, sku_check.php, quick_edit.php
├── templates/
│   ├── header.php             # [BE + FE] Đầu trang dùng chung (Navbar Khách/Admin + Flash message)
│   ├── footer.php             # [FE] Chân trang + nạp JS
│   ├── product_card.php       # [BE + FE] Thẻ hiển thị 1 sản phẩm
│   ├── product_grid.php       # [BE + FE] Lưới sản phẩm + phân trang (dùng cho cả SSR và API AJAX)
│   └── assets/css/style.css   # [100% FE] Giao diện tối ProGear Studio (#121316 / #f0a23b)
├── js/                        # [100% FE - JavaScript chạy trên trình duyệt]
│   ├── app.js                 # [FE] Hàm callApi(), showMessage() và xử lý nút So sánh
│   ├── catalog.js             # [FE] Lọc danh mục bằng AJAX + hỗ trợ Back/Forward
│   └── admin.js               # [FE] Kiểm tra trùng SKU, sửa nhanh AJAX, modal và dòng động
├── images/products/           # [FE] Ảnh SVG minh họa sản phẩm có sẵn
├── uploads/products/          # [FE + BE] Thư mục lưu ảnh do Admin tải lên (+ .htaccess [BE] chặn thực thi script)
├── database/schema.sql        # [BE - CSDL] Cấu trúc 9 bảng và dữ liệu mẫu 28 thiết bị
├── README.md                  # Hướng dẫn cài đặt và vận hành
├── GIAI_THICH_CODE.md         # Giải thích chi tiết từng file code theo phong cách dạy học
└── NHAT_KY.md                 # Nhật ký thực hiện và kiểm thử thực tế
```

---

## 6. Các Biện pháp Bảo mật & Toàn vẹn Dữ liệu

1. **Chống SQL Injection:** 100% truy vấn có dữ liệu người dùng sử dụng PDO Prepared Statements (`?`), `ORDER BY` lọc qua danh sách trắng (whitelist), `LIMIT/OFFSET` ép kiểu `(int)`.
2. **Chống XSS:** Toàn bộ dữ liệu in ra HTML đi qua hàm `e()`; thông báo phía trình duyệt dùng `textContent`.
3. **Chống CSRF & Phân quyền tập trung:** Kiểm tra tại một nơi duy nhất là `index.php` cho mọi form POST và mọi request AJAX (`X-CSRF-Token`).
4. **Bất biến Tồn kho:** Cột `products.quantity` không bao giờ được sửa trực tiếp từ form sửa sản phẩm hay API sửa nhanh, mà bắt buộc đi qua `changeStock()` / `createReceipt()` trong `includes/stock.php` (dùng Transaction + `SELECT ... FOR UPDATE` chống âm kho khi nhiều người thao tác cùng lúc).
5. **Upload ảnh an toàn:** Kiểm tra kích thước `<= 2 MB`, kiểm tra MIME thật bằng `finfo_file()` và `getimagesize()`, chỉ nhận `JPG/PNG/WEBP` (từ chối `SVG` và script giả mạo), đổi tên ngẫu nhiên 32 ký tự hex.

---

## 7. Hạn chế Đã biết (Thiết kế Đơn giản hóa)

- Hệ thống chỉ phục vụ **1 vai trò Quản trị viên (`ADMIN`)**; không có chức năng đăng ký tài khoản khách hàng hay giỏ hàng thanh toán trực tuyến.
- Phiếu nhập kho sau khi lập thành công sẽ khóa lịch sử (không cho sửa/xóa phiếu nhập); nếu cần điều chỉnh sai lệch thực tế, quản trị viên sử dụng chức năng **Điều chỉnh kiểm kê** để lưu vết minh bạch trong `stock_logs`.
