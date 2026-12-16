# ProGear Studio — Hệ thống Quản lý Sản phẩm & Tồn kho Thiết bị Nhiếp ảnh

> **Phiên bản PHP thuần + MySQL + Bootstrap 5.3 (không dùng Framework, không dùng AJAX)**

---

## 1. Hướng dẫn Clone & Chạy nhanh trên XAMPP

### Bước 1: Bật XAMPP
Mở **XAMPP Control Panel** → bấm **Start** cho **Apache** và **MySQL**.

### Bước 2: Clone mã nguồn từ GitHub vào `htdocs`
Mở **Command Prompt (`cmd`)** và chạy:
```cmd
cd C:\xampp\htdocs
git clone https://github.com/huzzu311204/camera-store.git camera-store
```

### Bước 3: Nạp Cơ sở dữ liệu (`camera_store_db`)
Chạy tiếp lệnh sau trong **Command Prompt (`cmd`)**:
```cmd
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < C:\xampp\htdocs\camera-store\database\schema.sql
```
*(Hoặc mở `http://localhost/phpmyadmin` → tab **Import** → chọn file `C:\xampp\htdocs\camera-store\database\schema.sql` → bấm **Import / Go**.)*

### Bước 4: Mở Website trên trình duyệt
- **Trang Cửa hàng (Khách):** `http://localhost/camera-store/`
- **Danh mục & Lọc thiết bị:** `http://localhost/camera-store/index.php?module=catalog&action=list`
- **Bảng So sánh thiết bị:** `http://localhost/camera-store/index.php?module=compare&action=index`
- **Đăng nhập Quản trị (Admin):** `http://localhost/camera-store/index.php?module=auth&action=login`
- **Tài khoản Admin mặc định:** `admin` / `Admin@123`

*(Nếu máy đổi cổng MySQL hoặc mật khẩu root khác mặc định, chỉnh lại trong file `config.php`.)*

---

## 2. Yêu cầu Hệ thống

- **PHP:** Phiên bản `8.0` trở lên (khuyến nghị PHP `8.1` / `8.2` trên XAMPP).
- **PHP Extensions:** `pdo_mysql`, `mbstring`, `fileinfo`.
- **Cơ sở dữ liệu:** MySQL `5.7+` hoặc MariaDB `10.4+` (`utf8mb4_unicode_ci`).
- **Web Server:** Apache `2.4+`.

---

## 3. Cấu trúc Thư mục (Phân biệt FE & BE)

- **`[BE]` (100% Backend):** Chạy trên máy chủ PHP / MySQL, không có HTML.
- **`[FE]` (100% Frontend):** Chạy trên trình duyệt (CSS, JS thao tác DOM, ảnh).
- **`[BE + FE]` (Kết hợp):** Nửa trên PHP lấy dữ liệu từ MySQL, nửa dưới HTML Bootstrap hiển thị ra màn hình.

```text
camera-store/
├── index.php                  # [BE] Cổng điều hướng duy nhất (?module=...&action=...), kiểm tra Admin & CSRF
├── config.php                 # [BE] Cấu hình kết nối DB, tự nhận _HOST_URL, múi giờ, hằng số giới hạn
├── .htaccess                  # [BE] Chặn truy cập trực tiếp thư mục includes/ và database/
├── includes/                  # [100% BE - Thư viện hàm dùng chung]
│   ├── connect.php            # [BE] PDO MySQL + 5 hàm: getOne, getAll, getValue, insert, execute
│   ├── functions.php          # [BE] Hàm tiện ích (url, e, Flash, CSRF, đăng nhập, phân trang, lọc SP, upload ảnh)
│   └── stock.php              # [BE] Nghiệp vụ kho Transaction + FOR UPDATE (changeStock, createReceipt, countLowOrOut)
├── modules/
│   ├── home/index.php         # [BE + FE] Trang chủ cửa hàng
│   ├── catalog/               # list.php [BE+FE], detail.php [BE+FE], clear_recent.php [BE]
│   ├── compare/               # index.php [BE+FE], update.php [BE - POST thuần]
│   ├── auth/                  # login.php [BE+FE], logout.php [BE - chỉ nhận POST]
│   ├── products/              # list.php, form.php [BE+FE] | save.php, quick_edit.php, delete.php, adjust.php, export.php [BE]
│   ├── categories/            # list.php [BE+FE] | save.php, delete.php [BE] (cây danh mục 2 cấp)
│   ├── brands/                # list.php [BE+FE] | save.php, delete.php [BE]
│   ├── suppliers/             # list.php [BE+FE] | save.php, delete.php [BE]
│   ├── receipts/              # list.php, add.php, detail.php, print.php [BE + FE]
│   └── stock/logs.php         # [BE + FE] Lịch sử biến động tồn kho
├── templates/
│   ├── header.php             # [BE + FE] Đầu trang dùng chung (Navbar Khách/Admin + Flash message)
│   ├── footer.php             # [FE] Chân trang + nạp Bootstrap JS và js/admin.js (ở trang Admin)
│   ├── product_card.php       # [BE + FE] Thẻ hiển thị 1 sản phẩm
│   ├── product_grid.php       # [BE + FE] Lưới sản phẩm + thanh phân trang
│   └── assets/css/style.css   # [FE] CSS bổ trợ tối thiểu cho Bootstrap 5.3 mặc định
├── js/
│   └── admin.js               # [FE] JS DOM thuần (điền dữ liệu Modal, thêm/bớt dòng thông số & phiếu nhập)
├── images/products/           # [FE] Ảnh SVG minh họa sản phẩm có sẵn
├── uploads/products/          # [FE + BE] Ảnh do Admin tải lên (+ .htaccess chặn chạy script)
├── database/schema.sql        # [BE - CSDL] Cấu trúc 9 bảng và dữ liệu mẫu 28 thiết bị
└── README.md                  # Hướng dẫn clone, cài đặt và vận hành
```

---

## 4. Các Biện pháp Bảo mật & Toàn vẹn Dữ liệu

1. **Chống SQL Injection:** 100% câu truy vấn dùng PDO Prepared Statements (`?`), `ORDER BY` lọc theo whitelist, `LIMIT/OFFSET` ép kiểu `(int)`.
2. **Chống XSS:** Toàn bộ dữ liệu in ra HTML đi qua hàm `e()` (`htmlspecialchars` UTF-8).
3. **Chống CSRF & Phân quyền tập trung:** Kiểm tra tại duy nhất `index.php` cho mọi form `POST` và mọi module quản trị.
4. **Bất biến Tồn kho:** Cột `products.quantity` không bao giờ được sửa trực tiếp; mọi biến động tồn kho bắt buộc đi qua `changeStock()` / `createReceipt()` trong `includes/stock.php` (Transaction + `SELECT ... FOR UPDATE` + ghi `stock_logs`).
5. **Upload ảnh an toàn:** Giới hạn `<= 2 MB`, kiểm tra MIME thật bằng `finfo_file()` + `getimagesize()`, chỉ nhận `JPG/PNG/WEBP`, đổi tên ngẫu nhiên.
6. **Xóa mềm / Xóa cứng:** Sản phẩm đã phát sinh lịch sử kho hoặc phiếu nhập sẽ tự động chuyển sang `INACTIVE` (xóa mềm) để bảo toàn chứng từ.

---

## 5. Đổi Mật khẩu Quản trị viên (`admin`)

1. Tạo chuỗi băm Bcrypt mới bằng PHP CLI:
   ```cmd
   C:\xampp\php\php.exe -r "echo password_hash('MatKhauMoiCuaBan', PASSWORD_BCRYPT) . PHP_EOL;"
   ```
2. Cập nhật trong MySQL:
   ```sql
   USE camera_store_db;
   UPDATE users SET password = '<CHUOI_HASH_VUA_TAO>' WHERE username = 'admin';
   ```
