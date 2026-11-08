# NHẬT KÝ XÂY DỰNG & KIỂM THỬ HỆ THỐNG — PROGEAR STUDIO (CAMERA-STORE)

> **Dự án:** Viết lại toàn bộ website **ProGear Studio** theo kiến trúc hàm thuần PHP (phong cách **SpeedShip** — `baiweb`)
> **Thư mục cài đặt:** `c:\xampp\htdocs\camera-store` (`http://localhost/camera-store`)
> **Cơ sở dữ liệu:** `camera_store_db` (MySQL / MariaDB `utf8mb4_unicode_ci`)

---

## TỔNG QUAN CHỈ SỐ ĐẠT ĐƯỢC (ĐỐI CHIẾU MỤC 15 & 16)

| Tiêu chí | Yêu cầu trong đặc tả | Kết quả thực tế | Đánh giá |
|---|---|---|---|
| Kiến trúc PHP | Hàm thuần 100%, không `class`, `namespace`, `autoload`, `Composer`, `match`, `?->` | **0 class, 0 namespace, 28 hàm dùng chung + 5 hàm PDO + 4 hàm kho** | ĐẠT |
| Tổng số file PHP | `35 – 45` file (`<= 45`) | **40 file PHP** (+ 3 file JS, 1 file CSS, 1 file SQL, 3 file tài liệu `.md`) | ĐẠT |
| Tổng số dòng code PHP | `< 3.000` dòng (không tính `.md` và `schema.sql`) | **2.892 dòng PHP** | ĐẠT |
| Độ dài mỗi file module / template | `<= 150` dòng | Cao nhất **149 dòng** (`modules/products/list.php`) | ĐẠT |
| Độ dài mỗi hàm trong `includes/` | `<= 40` dòng | Cao nhất **36 dòng** (`changeStock()`), tất cả 28 hàm trong `functions.php` `<= 30` dòng | ĐẠT |
| Kiểm tra cú pháp `php -l` | 100% file `No syntax errors detected` | **40/40 file PHP hợp lệ** | ĐẠT |
| Điều kiện bất biến tồn kho | `products.quantity == SUM(stock_logs.change_qty)` (`0` dòng lệch) | **0 dòng lệch** trên toàn bộ 28 sản phẩm | ĐẠT |

---

## CHI TIẾT 9 BƯỚC TRIỂN KHAI & KIỂM THỬ

### Bước 1 — Khung sườn, Cấu hình, Kết nối DB, Layout & Trang chủ
- **Các file đã tạo:**
  - `index.php` (61 dòng), `config.php` (30 dòng), `.htaccess`, `uploads/products/.htaccess`
  - `includes/connect.php` (67 dòng), `includes/functions.php` (247 dòng), `includes/stock.php` (116 dòng)
  - `templates/header.php` (100 dòng), `templates/footer.php` (25 dòng), `templates/product_card.php` (45 dòng), `templates/product_grid.php` (37 dòng), `templates/assets/css/style.css`
  - `modules/home/index.php` (93 dòng), `database/schema.sql`, `images/products/*.svg`
- **Kiểm thử Bước 1:**
  - Import `database/schema.sql` vào MySQL thành công: tạo đủ **9 bảng** và **28 sản phẩm mẫu** (27 `ACTIVE`, 1 `INACTIVE`).
  - Truy cập `index.php` hiển thị đúng Hero banner, các danh mục gốc kèm bộ đếm sản phẩm và 6 thiết bị mới nhất.
  - Truy cập trực tiếp `includes/connect.php` bị chặn bởi `.htaccess` (`403 Forbidden`) và chốt `_STORE_ACCESS`.
- **Git Commit:** `aa64616` — *Buoc 1: Khung suon, ket noi CSDL, layout va trang chu*

---

### Bước 2 — Đăng nhập, Đăng xuất & Chốt chặn quyền Admin tập trung
- **Các file đã tạo:**
  - `modules/auth/login.php` (63 dòng)
  - `modules/auth/logout.php` (41 dòng)
- **Kiểm thử Bước 2:**
  - Chưa đăng nhập truy cập `?module=products&action=list` tự động chuyển hướng về `?module=auth&action=login` kèm Flash message.
  - Gọi API quản trị `?module=api&action=quick_edit` khi chưa đăng nhập trả về JSON mã HTTP `401`.
  - Đăng nhập với `admin` / `Admin@123` cấp lại `session_id` mới (`session_regenerate_id(true)`) và hiển thị thanh công cụ Admin kèm badge cảnh báo tồn kho.
  - Gửi `GET ?module=auth&action=logout` bị từ chối; chỉ `POST` kèm CSRF token hợp lệ mới đăng xuất thành công.
- **Git Commit:** `a2812c7` — *Buoc 2: Dang nhap, dang xuat va bao ve admin*

---

### Bước 3 — Quản lý Danh mục (Cây 2 cấp), Thương hiệu & Nhà cung cấp
- **Các file đã tạo:**
  - `modules/categories/list.php` (106 dòng), `save.php` (54 dòng), `delete.php` (43 dòng)
  - `modules/brands/list.php` (79 dòng), `save.php` (54 dòng), `delete.php` (36 dòng)
  - `modules/suppliers/list.php` (115 dòng), `save.php` (45 dòng), `delete.php` (38 dòng)
- **Kiểm thử Bước 3:**
  - Danh mục hiển thị đúng cấu trúc cha — con 2 cấp (`getCategoryTree()`).
  - Chặn tạo danh mục cấp 3, chặn chọn chính mình làm danh mục cha, và chặn biến danh mục đang có con thành danh mục con.
  - Chặn xóa danh mục/thương hiệu/nhà cung cấp khi đang có sản phẩm hoặc phiếu nhập liên kết.
  - Kiểm tra định dạng số điện thoại Việt Nam (`/^0\d{9,10}$/`) và email của nhà cung cấp hoạt động chính xác.
- **Git Commit:** `0f2c96f` — *Buoc 3: CRUD danh muc, thuong hieu, nha cung cap*

---

### Bước 4 — Quản lý Sản phẩm, Thông số kỹ thuật, Xuất kho & Xuất CSV
- **Các file đã tạo:**
  - `modules/products/list.php` (149 dòng), `form.php` (125 dòng), `save.php` (96 dòng)
  - `modules/products/delete.php` (46 dòng), `adjust.php` (41 dòng), `export.php` (34 dòng)
- **Kiểm thử Bước 4:**
  - Thêm sản phẩm mới có `initial_quantity = 5`: lưu sản phẩm, lưu `product_specs` và tự động ghi 1 dòng `ADJUSTMENT (+5)` vào `stock_logs` trong cùng 1 Transaction.
  - Khi sửa sản phẩm: form ẩn hoàn toàn ô nhập tồn kho, giữ nguyên `quantity` hiện tại.
  - Xuất kho quá số lượng hiện có bị `changeStock()` chặn và rollback, không bao giờ xảy ra tồn kho âm.
  - Xóa sản phẩm đã có lịch sử kho tự động chuyển sang `status = 'INACTIVE'` (xóa mềm); sản phẩm mới tạo chưa có lịch sử kho được xóa cứng (`DELETE`).
  - Xuất CSV có BOM UTF-8 (`\xEF\xBB\xBF`) và tự động thêm dấu `'` trước các ô bắt đầu bằng `=`, `+`, `-`, `@`.
- **Git Commit:** `a1c8455` — *Buoc 4: Quan ly san pham, xuat kho va xuat CSV*

---

### Bước 5 — Lập Phiếu nhập kho nhiều dòng, In phiếu & Lịch sử biến động kho
- **Các file đã tạo:**
  - `modules/receipts/list.php` (91 dòng), `add.php` (112 dòng), `detail.php` (71 dòng), `print.php` (62 dòng)
  - `modules/stock/logs.php` (109 dòng)
- **Kiểm thử Bước 5:**
  - Lập phiếu nhập 2 mặt hàng: server tự tính `subtotal = quantity * import_price` và `total_amount`, tự động cộng tồn kho từng sản phẩm và ghi 2 dòng `IMPORT` vào `stock_logs` có `receipt_id` khớp phiếu vừa tạo.
  - Thử gửi phiếu nhập có 2 dòng trùng cùng 1 `product_id` hoặc ngày nhập ở tương lai: bị `validateReceiptInput()` chặn ngay và giữ lại dữ liệu trên form.
  - Trang in phiếu nhập (`?module=receipts&action=print&id=...`) hiển thị bố cục giấy trắng A4 sạch sẽ kèm khung chữ ký.
- **Git Commit:** `35ec585` — *Buoc 5: Phieu nhap kho nhieu dong va lich su ton kho*

---

### Bước 6 — Cửa hàng Khách: Danh mục bộ lọc, Chi tiết, Phụ kiện cùng Ngàm & So sánh
- **Các file đã tạo:**
  - `modules/catalog/list.php` (93 dòng), `detail.php` (133 dòng), `clear_recent.php` (18 dòng)
  - `modules/compare/index.php` (88 dòng)
- **Kiểm thử Bước 6:**
  - Lọc theo danh mục cha tự động lấy cả sản phẩm thuộc các danh mục con; lọc khoảng giá khi nhập `price_min > price_max` tự động hoán đổi.
  - Trang chi tiết sản phẩm `ACTIVE` đẩy ID vào `$_SESSION['recent']` (tối đa 8 sản phẩm) và gợi ý tối đa 4 phụ kiện ở danh mục khác có cùng thông số `"Ngàm"` (ưu tiên còn hàng lên trước).
  - Truy cập chi tiết sản phẩm `INACTIVE` (ID 28) trả về mã HTTP `404`.
  - Trang so sánh đối chiếu đầy đủ các hàng thông số kỹ thuật của tối đa 3 thiết bị.
- **Git Commit:** `72af6c0` — *Buoc 6: Cua hang khach, phu kien cung ngam va so sanh*

---

### Bước 7 & Bước 8 — 4 Endpoint AJAX JSON & 3 File JavaScript Thuần
- **Các file đã tạo:**
  - `modules/api/products.php` (22 dòng), `compare.php` (48 dòng), `sku_check.php` (20 dòng), `quick_edit.php` (36 dòng)
  - `js/app.js` (133 dòng), `js/catalog.js` (109 dòng), `js/admin.js` (145 dòng)
- **Kiểm thử Bước 7 & 8:**
  - `api/products`: trả về JSON chứa HTML lưới sản phẩm đã lọc và thông tin phân trang.
  - `api/compare`: thêm đến sản phẩm thứ 4 trả về mã HTTP `422`; lệnh `remove` gỡ được cả sản phẩm vừa chuyển sang `INACTIVE`.
  - `api/sku_check`: phát hiện chính xác mã SKU trùng, loại trừ chính sản phẩm đang sửa (`exclude_id`).
  - `api/quick_edit`: cập nhật nhanh `price`, `min_stock`, `status` và trả về `badge_html` mới; từ chối mã HTTP `422` nếu cố tình gửi trường `quantity`.
- **Git Commit:** `0a74e54` — *Buoc 7 & 8: 4 API AJAX va 3 file JS thuan*

---

### Bước 9 — Tài liệu hóa (`README.md`, `GIAI_THICH_CODE.md`, `NHAT_KY.md`) & Nghiệm thu tổng thể
- **Các file đã tạo & hoàn thiện:**
  - `README.md`: Hướng dẫn cài đặt 3 bước trên XAMPP, thông tin đăng nhập và cấu trúc thư mục.
  - `GIAI_THICH_CODE.md`: Giải thích chi tiết từng file, từng khối lệnh, từ điển thuật ngữ và câu hỏi vấn đáp bảo vệ đồ án.
  - `NHAT_KY.md`: Nhật ký xây dựng và kiểm thử từng bước.
- **Kiểm tra điều kiện bất biến tồn kho sau toàn bộ kịch bản kiểm thử:**
  ```sql
  SELECT p.id, p.code, p.quantity,
         COALESCE((SELECT SUM(change_qty) FROM stock_logs l WHERE l.product_id = p.id), 0) AS log_sum
  FROM products p
  WHERE p.quantity <> COALESCE((SELECT SUM(change_qty) FROM stock_logs l WHERE l.product_id = p.id), 0);
  ```
  $\to$ **Kết quả: `0 rows` (Không có bất kỳ sự sai lệch nào).**
