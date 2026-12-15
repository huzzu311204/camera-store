# HƯỚNG DẪN CHI TIẾT TOÀN BỘ DỰ ÁN PROGEAR STUDIO (`camera-store`)
> **Tài liệu học tập & bảo vệ đồ án PHP & MySQL (Phong cách hàm thuần SpeedShip)**
>
> Tài liệu này gồm **3 phần lớn** theo đúng yêu cầu của bạn:
> - **PHẦN 1:** Giới thiệu toàn bộ thư mục và từng file trong dự án (có những folder gì, file gì, dùng để làm gì).
> - **PHẦN 2:** Luồng hoạt động tổng thể của code (từ lúc người dùng bấm trên trình duyệt $\to$ `index.php` $\to$ Module $\to$ MySQL $\to$ trả kết quả về màn hình).
> - **PHẦN 3:** Giải thích chi tiết **từng nút chức năng** và **từng dòng code** chạy từ Frontend (HTML / JS) sang Backend (PHP / SQL), chỉ rõ đi từ file nào sang file nào.

---

# PHẦN 1: GIỚI THIỆU CẤU TRÚC THƯ MỤC & TỪNG FILE TRONG WEBSITE

## 1.1. Sơ đồ cây thư mục tổng thể — Phân biệt rõ đâu là FE (Frontend) và đâu là BE (Backend)

> **Quy ước nhãn ký hiệu trong sơ đồ cây:**
> - **`[BE]` (100% Backend):** Chạy hoàn toàn trên máy chủ (PHP / MySQL). Chỉ xử lý logic, kiểm tra bảo mật, ghi CSDL hoặc trả về JSON/CSV, **không chứa giao diện HTML**.
> - **`[FE]` (100% Frontend):** Chạy hoàn toàn trên trình duyệt của người dùng (CSS trang trí màu sắc, JavaScript bắt sự kiện click/gõ phím, file hình ảnh).
> - **`[BE + FE]` (Kết hợp cả hai):** Đặc trưng dễ hiểu nhất của PHP thuần — **Nửa đầu file là `[BE]`** (viết code PHP lấy dữ liệu từ MySQL), **Nửa dưới file là `[FE]`** (viết thẻ HTML + Bootstrap để vẽ bảng, form, thẻ sản phẩm ra màn hình).

```text
camera-store/
├── index.php                       # [BE] CỔNG CHÍNH (Front Controller): mở session, kiểm tra quyền Admin + CSRF rồi nạp module
├── config.php                      # [BE] CẤU HÌNH: khai báo tên CSDL, đường dẫn gốc _HOST_URL, số dòng mỗi trang
├── .htaccess                       # [BE] BẢO MẬT APACHE: chặn người ngoài gõ trực tiếp đường dẫn vào includes/ và database/
│
├── includes/                       # ================= [100% BE - THƯ VIỆN HÀM DÙNG CHUNG, KHÔNG CÓ HTML] =================
│   ├── connect.php                 # [BE] Kết nối PDO MySQL + 5 hàm truy vấn: getOne, getAll, getValue, insert, execute
│   ├── functions.php               # [BE] 28 hàm tiện ích: tạo link url(), chống XSS e(), CSRF, kiểm tra đăng nhập, lọc SP, upload ảnh
│   └── stock.php                   # [BE] Nghiệp vụ kho (Transaction): changeStock(), validateReceiptInput(), createReceipt(), countLowOrOut()
│
├── templates/                      # ================= [FE & BE+FE - KHUNG GIAO DIỆN DÙNG CHUNG] ==========================
│   ├── header.php                  # [BE + FE] Đọc thông tin user/flash (BE) + Vẽ <head>, thanh menu Navbar Khách/Admin (FE)
│   ├── footer.php                  # [FE] Chân trang HTML + nạp Bootstrap JS và 3 file js/app.js, catalog.js, admin.js
│   ├── product_card.php            # [BE + FE] Tính nhãn tồn kho (BE) + Vẽ khung HTML của 1 thẻ sản phẩm & nút So sánh (FE)
│   ├── product_grid.php            # [BE + FE] Vòng lặp vẽ lưới nhiều thẻ sản phẩm + thanh phân trang HTML
│   └── assets/css/
│       └── style.css               # [FE - 100%] File CSS giao diện tối Dark Studio (#121316) và màu vàng hổ phách (#f0a23b)
│
├── modules/                        # ================= [CÁC CHỨC NĂNG CỦA WEBSITE] ========================================
│   ├── home/
│   │   └── index.php               # [BE + FE] Truy vấn 6 SP mới nhất (BE) + Vẽ giao diện Trang chủ, Hero banner (FE)
│   ├── catalog/
│   │   ├── list.php                # [BE + FE] Lọc SP từ URL (BE) + Vẽ cột bộ lọc bên trái & lưới sản phẩm bên phải (FE)
│   │   ├── detail.php              # [BE + FE] Lấy chi tiết SP & phụ kiện cùng "Ngàm" (BE) + Vẽ trang chi tiết SP (FE)
│   │   └── clear_recent.php        # [BE] Xử lý nút "Xóa lịch sử đã xem gần đây" (xóa $_SESSION['recent'] rồi chuyển hướng)
│   ├── compare/
│   │   └── index.php               # [BE + FE] Gộp thông số của tối đa 3 SP (BE) + Vẽ bảng HTML đối chiếu từng dòng (FE)
│   ├── auth/
│   │   ├── login.php               # [BE + FE] Kiểm tra tài khoản/mật khẩu khi POST (BE) + Vẽ khung Form đăng nhập (FE)
│   │   └── logout.php              # [BE] Xử lý nút Đăng xuất Admin (chỉ nhận POST, xóa sạch session rồi chuyển hướng)
│   ├── products/                   # --- QUẢN TRỊ SẢN PHẨM ---
│   │   ├── list.php                # [BE + FE] Truy vấn SP theo 6 ô lọc (BE) + Vẽ thanh lọc, bảng SP, Modal Xuất/Xóa (FE)
│   │   ├── form.php                # [BE + FE] Đọc dữ liệu SP cần sửa (BE) + Vẽ Form Thêm/Sửa SP & dòng thông số (FE)
│   │   ├── save.php                # [BE] Xử lý khi bấm nút "Lưu" trên form.php (kiểm tra hợp lệ, upload ảnh, lưu DB)
│   │   ├── delete.php              # [BE] Xử lý khi bấm "Xác nhận xóa" (có lịch sử -> INACTIVE; chưa có -> DELETE)
│   │   ├── adjust.php              # [BE] Xử lý khi bấm "Ghi nhận" trong Modal Xuất/Điều chỉnh kho (gọi changeStock)
│   │   └── export.php              # [BE] Xuất danh sách sản phẩm đang lọc ra file Excel CSV tải về máy
│   ├── categories/                 # --- QUẢN TRỊ DANH MỤC 2 CẤP ---
│   │   ├── list.php                # [BE + FE] Lấy cây danh mục (BE) + Vẽ Form Thêm/Sửa cột trái & Bảng cây cột phải (FE)
│   │   ├── save.php                # [BE] Xử lý lưu danh mục (kiểm tra trùng tên, chặn tạo quá 2 cấp cha-con)
│   │   └── delete.php              # [BE] Xử lý xóa danh mục (chặn xóa nếu còn danh mục con hoặc còn sản phẩm)
│   ├── brands/                     # --- QUẢN TRỊ THƯƠNG HIỆU ---
│   │   ├── list.php                # [BE + FE] Lấy danh sách hãng (BE) + Vẽ Form cột trái & Bảng hãng cột phải (FE)
│   │   ├── save.php                # [BE] Xử lý lưu thương hiệu (kiểm tra trùng tên)
│   │   └── delete.php              # [BE] Xử lý xóa thương hiệu (chặn xóa nếu đang có sản phẩm thuộc hãng đó)
│   ├── suppliers/                  # --- QUẢN TRỊ NHÀ CUNG CẤP ---
│   │   ├── list.php                # [BE + FE] Lấy danh sách NCC (BE) + Vẽ Form cột trái & Bảng NCC cột phải (FE)
│   │   ├── save.php                # [BE] Xử lý lưu nhà cung cấp (kiểm tra trùng tên, SĐT Việt Nam và Email)
│   │   └── delete.php              # [BE] Xử lý xóa nhà cung cấp (chặn xóa nếu đã có sản phẩm hoặc phiếu nhập kho)
│   ├── receipts/                   # --- QUẢN TRỊ PHIẾU NHẬP KHO ---
│   │   ├── list.php                # [BE + FE] Lọc phiếu nhập theo ngày/NCC (BE) + Vẽ bảng danh sách phiếu nhập (FE)
│   │   ├── add.php                 # [BE + FE] Gọi createReceipt() khi POST (BE) + Vẽ Form lập phiếu nhập nhiều dòng (FE)
│   │   ├── detail.php              # [BE + FE] Lấy các dòng hàng của phiếu (BE) + Vẽ bảng chi tiết phiếu nhập (FE)
│   │   └── print.php               # [BE + FE] Lấy dữ liệu phiếu (BE) + Vẽ tờ giấy A4 trắng đen để in chứng từ (FE)
│   ├── stock/
│   │   └── logs.php                # [BE + FE] Lọc bảng stock_logs (BE) + Vẽ bảng Lịch sử biến động tồn kho (FE)
│   └── api/                        # --- [100% BE] 4 FILE XỬ LÝ NGẦM CHO AJAX (CHỈ TRẢ VỀ JSON) ---
│       ├── products.php            # [BE] Trả JSON chứa HTML lưới sản phẩm khi Khách lọc trên catalog/list.php
│       ├── compare.php             # [BE] Thêm/Bỏ/Xóa sản phẩm trong $_SESSION['compare'], trả JSON số lượng
│       ├── sku_check.php           # [BE] Kiểm tra mã SKU có trùng trong DB không, trả JSON {exists: true/false}
│       └── quick_edit.php          # [BE] UPDATE nhanh Giá bán, Ngưỡng báo, Trạng thái trong DB, trả JSON
│
├── js/                             # ================= [100% FE - JAVASCRIPT CHẠY TRÊN TRÌNH DUYỆT] =======================
│   ├── app.js                      # [FE] Nạp ở MỌI trang: hàm callApi(), thông báo nổi showMessage(), sự kiện nút So sánh
│   ├── catalog.js                  # [FE] Chỉ nạp ở trang Danh mục Khách: bắt sự kiện lọc -> gọi api/products -> đổi HTML
│   └── admin.js                    # [FE] Chỉ nạp ở trang Admin: bắt sự kiện gõ SKU, bấm nút Lưu nhanh, mở Modal, thêm dòng
│
├── images/products/                # [FE] Chứa 28 ảnh minh họa sản phẩm có sẵn (*.svg) hiển thị trên giao diện
├── uploads/products/               # [FE + BE] Chứa ảnh sản phẩm do Admin tải lên + .htaccess [BE] chặn chạy file .php
└── database/
    └── schema.sql                  # [BE - CSDL] File SQL tạo bảng và dữ liệu mẫu trong MySQL (camera_store_db)
```

---

## 1.2. Cách phân biệt nhanh 3 nhóm file khi thầy cô hỏi *"Đâu là Frontend, đâu là Backend?"*

| Phân loại | Gồm những file nào? | Dấu hiệu nhận biết cực dễ |
|---|---|---|
| **1. Thuần Frontend (`[FE]`)** | - `templates/assets/css/style.css`<br>- `js/app.js`, `js/catalog.js`, `js/admin.js`<br>- `images/products/*.svg` | Không có thẻ `<?php`. Chạy trực tiếp trên trình duyệt Chrome/Edge của người dùng để trang trí màu sắc và bắt sự kiện click chuột, gõ phím. |
| **2. Thuần Backend (`[BE]`)** | - `index.php`, `config.php`<br>- Toàn bộ thư mục `includes/` (`connect.php`, `functions.php`, `stock.php`)<br>- Toàn bộ thư mục `modules/api/` (`products.php`, `compare.php`, `sku_check.php`, `quick_edit.php`)<br>- Tất cả các file hành động: `save.php`, `delete.php`, `adjust.php`, `export.php`, `logout.php`, `clear_recent.php` | Mở file ra chỉ có `<?php ...` từ đầu đến cuối, **tuyệt đối không có thẻ HTML (`<div>`, `<table>`, `<form>`)**. Nhiệm vụ là kiểm tra dữ liệu, chạy lệnh SQL rồi `redirectTo()` hoặc trả về `jsonResponse()`. |
| **3. Kết hợp (`[BE + FE]`)** | - Các file hiển thị trang: `list.php`, `detail.php`, `form.php`, `add.php`, `print.php`, `login.php`, `home/index.php`, `compare/index.php`, `stock/logs.php`<br>- `templates/header.php`, `product_card.php`, `product_grid.php` | Chia làm **2 nửa rõ rệt** ngăn cách bởi dấu đóng `?>`:<br>• **Nửa trên (`<?php ... ?>`) là Backend:** Gọi `getOne()`, `getAll()`, `findProducts()` để lấy dữ liệu từ MySQL.<br>• **Nửa dưới là Frontend (HTML):** Dùng vòng lặp `foreach` và `<?= e(...) ?>` để đổ dữ liệu đó vào bảng/thẻ HTML. |

---

# PHẦN 2: LUỒNG HOẠT ĐỘNG TỔNG THỂ CỦA CODE

Toàn bộ website hoạt động dựa trên cơ chế điều hướng qua 2 tham số trên thanh địa chỉ URL là **`module`** (tên thư mục con trong `modules/`) và **`action`** (tên file `.php` bên trong thư mục đó):

$$\text{URL: } \texttt{index.php?module=}\underbrace{\texttt{products}}_{\text{Thư mục}}\texttt{\&action=}\underbrace{\texttt{list}}_{\text{File}} \quad\Longrightarrow\quad \text{Nạp file: }\texttt{modules/products/list.php}$$

Trong hệ thống có **3 luồng hoạt động chính**:

---

## 2.1. Luồng 1: Khi người dùng mở 1 trang hoặc lọc dữ liệu bằng Form GET (`GET Request`)
*(Áp dụng cho: Mở Trang chủ, Xem chi tiết SP, Mở danh sách SP Admin, Lọc SP trong Admin, Xem phiếu nhập, Xem lịch sử kho)*

```text
[1. Trình duyệt (FE)]
   Người dùng bấm link hoặc bấm nút "Lọc" (method="get")
   VD: index.php?module=products&action=list&category_id=2
         │
         ▼
[2. File index.php (Cổng chính BE)]
   - Dòng 13: session_start() (mở phiên làm việc)
   - Dòng 16-19: Nạp config.php, connect.php, functions.php, stock.php
   - Dòng 22-23: Đọc $_GET['module'] = 'products', $_GET['action'] = 'list'
   - Dòng 30-32: Thấy 'products' nằm trong $adminModules -> gọi requireAdmin() kiểm tra đã đăng nhập chưa
   - Dòng 43: require 'modules/products/list.php'
         │
         ▼
[3. File modules/products/list.php]
   - Dòng 11: Đọc các điều kiện lọc từ URL bằng hàm get(), getInt()
   - Dòng 12: Gọi hàm findProducts() (trong includes/functions.php) -> chạy câu lệnh SELECT lấy dữ liệu từ MySQL
   - Dòng 17: Nạp templates/header.php (in thanh Menu + thông báo Flash nếu có)
   - Dòng 20-147: Dùng vòng lặp foreach ($products as $p) để in từng dòng sản phẩm ra bảng HTML
   - Dòng 149: Nạp templates/footer.php (đóng thẻ HTML, nạp file JS)
         │
         ▼
[4. Trình duyệt (FE)]
   Nhận mã HTML hoàn chỉnh và hiển thị lên màn hình.
```

---

## 2.2. Luồng 2: Khi Admin bấm nút Lưu / Xóa / Xuất kho bằng Form POST (`Mô hình PRG: Post - Redirect - Get`)
*(Áp dụng cho: Đăng nhập, Lưu sản phẩm, Xóa sản phẩm, Xuất/Điều chỉnh kho, Lập phiếu nhập kho, Thêm/Sửa/Xóa Danh mục, Thương hiệu, Nhà cung cấp)*

```text
[1. Trình duyệt (FE)]
   Admin điền form và bấm nút Submit (<form method="post" action="index.php?module=brands&action=save">)
   Bên trong form luôn có thẻ ẩn <?= csrfField() ?> chứa mã bảo mật 64 ký tự.
         │
         ▼
[2. File index.php (Cổng chính BE)]
   - Dòng 30-32: Gọi requireAdmin() -> Chưa đăng nhập thì đuổi về trang login ngay.
   - Dòng 35-37: Thấy REQUEST_METHOD === 'POST' -> Gọi csrfCheck() đối chiếu mã csrf_token.
                 Nếu sai hoặc thiếu mã CSRF -> Chặn đứng ngay lập tức!
   - Dòng 43: Hợp lệ -> Nạp file xử lý 'modules/brands/save.php'.
         │
         ▼
[3. File modules/brands/save.php (Chỉ xử lý ngầm, KHÔNG in HTML)]
   - Bước 1: Đọc dữ liệu người dùng gửi lên bằng post('name'), postInt('id').
   - Bước 2: Kiểm tra hợp lệ (rỗng? quá dài? trùng tên trong DB?).
             Nếu lỗi -> gọi setFlash('error', '...') rồi redirectTo('brands', 'list') để quay lại báo lỗi.
   - Bước 3: Nếu hợp lệ -> Gọi hàm insert() hoặc execute() (trong includes/connect.php) lưu vào MySQL.
   - Bước 4: Gọi setFlash('success', 'Đã lưu thành công!') rồi gọi redirectTo('brands', 'list').
         │
         ▼
[4. Trình duyệt (FE)]
   Nhận lệnh chuyển hướng (HTTP 302 Location) -> Tự động mở trang GET index.php?module=brands&action=list
   và hiển thị hộp thông báo màu xanh ở đầu trang. (Nhờ vậy bấm F5 không bị gửi lặp lại dữ liệu!).
```

---

## 2.3. Luồng 3: Khi người dùng thao tác bằng AJAX (`Không tải lại trang`)
*(Chỉ áp dụng ở đúng 4 chỗ: Lọc danh mục ngoài trang Khách, Nút So sánh, Kiểm tra trùng mã SKU khi gõ, và Nút Lưu sửa nhanh `✓` trên bảng Admin)*

```text
[1. Trình duyệt - File HTML]
   Người dùng bấm nút hoặc gõ phím trên giao diện (VD: bấm nút Lưu sửa nhanh .btn-quick-save)
         │
         ▼
[2. Trình duyệt - File JS (js/app.js, js/catalog.js, js/admin.js)]
   - Bắt sự kiện click / input / change bằng addEventListener.
   - Gom dữ liệu cần gửi vào FormData hoặc URLSearchParams.
   - Gọi hàm dùng chung callApi(url, options) (trong js/app.js dòng 18):
     + Tự động đọc mã CSRF từ thẻ <meta name="csrf-token"> gắn vào header X-CSRF-Token.
     + Dùng hàm fetch() gửi ngầm yêu cầu lên index.php?module=api&action=...
         │
         ▼
[3. Máy chủ PHP - index.php -> modules/api/*.php]
   - index.php kiểm tra quyền Admin (nếu là sku_check, quick_edit) và kiểm tra CSRF (nếu là POST).
   - File trong modules/api/ chạy câu lệnh SQL, sau đó gọi hàm jsonResponse([...]) (includes/functions.php dòng 35)
     để trả kết quả về dạng chuỗi JSON: {"ok": true, "message": "..."}
         │
         ▼
[4. Trình duyệt - File JS nhận lại JSON]
   - Nếu res.ok === false: Gọi showMessage(res.message, 'error') hiện thông báo đỏ và khôi phục dữ liệu cũ.
   - Nếu res.ok === true : Cập nhật trực tiếp phần tử HTML trên màn hình và hiện thông báo xanh.
```

---

# PHẦN 3: CÁCH HOẠT ĐỘNG CỦA TỪNG NÚT CHỨC NĂNG (TỪ FRONTEND QUA BACKEND, TỪ FILE NÀY ĐẾN FILE KHÁC)

Dưới đây là giải thích chi tiết từng dòng code cho **tất cả các nút chức năng** trên website, theo đúng hành trình: **Giao diện HTML (FE) $\to$ JavaScript (nếu có) $\to$ `index.php` $\to$ File xử lý PHP (BE) $\to$ Hàm CSDL (`includes/`)**.

---

## CHỨC NĂNG 1: THANH LỌC & SẮP XẾP SẢN PHẨM TRONG ADMIN (6 Ô LỌC + NÚT "LỌC")
*(Đây chính là khu vực thanh công cụ lọc trên trang Quản lý sản phẩm mà bạn đã gửi ảnh)*

### 1. Điểm xuất phát ở Frontend: File [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L32-L81) (Dòng 32 – 81)
Trong bản mới `camera-store`, toàn bộ 6 ô lọc này nằm trong một thẻ `<form method="get">` thuần PHP (không cần JS phức tạp):

```html
<!-- Dòng 32-33: Mở form gửi bằng phương thức GET về index.php -->
<form method="get" action="<?= e(_HOST_URL . '/index.php') ?>" class="card bg-surface border-secondary-subtle p-3 mb-4">
    <!-- 2 ô ẩn này báo cho index.php biết khi submit sẽ mở lại đúng file modules/products/list.php -->
    <input type="hidden" name="module" value="products">
    <input type="hidden" name="action" value="list">
```
- **Giải thích:** Khi form dùng `method="get"`, trình duyệt sẽ lấy thuộc tính `name="..."` và giá trị `value="..."` của tất cả các ô bên trong ghép thẳng lên thanh địa chỉ URL.
  - **Ô 1 — Tìm theo mã SKU hoặc tên (Dòng 37):**
    ```html
    <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="VD: CAM-SN-A7M4, Sony...">
    ```
    $\to$ Gửi tham số `q` lên URL. Thuộc tính `value="<?= e($filters['q']) ?>"` giúp giữ lại chữ bạn vừa gõ sau khi trang tải xong.
  - **Ô 2 — Hộp chọn Danh mục (Dòng 41–44):**
    ```php
    <select name="category_id" class="form-select form-select-sm">
        <option value="">Tất cả danh mục</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= $filters['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['display_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    ```
    $\to$ Duyệt mảng `$categories` (được lấy từ hàm `getCategoryTree()` ở dòng 14) để in ra từng dòng `<option>`. Toán tử 3 ngôi `<?= $filters['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>` kiểm tra nếu danh mục nào trùng với danh mục đang lọc thì gắn chữ `selected` để hộp chọn hiển thị đúng tên danh mục đó.
  - **Ô 3 — Hộp chọn Thương hiệu (Dòng 48–51):** Gửi tham số `name="brand_id"`.
  - **Ô 4 — Hộp chọn Tình trạng tồn (Dòng 55–61):** Gửi tham số `name="stock"` với 4 giá trị: `in_stock` (Còn hàng), `low_stock` (Sắp hết), `out_of_stock` (Hết hàng), `alert` (Sắp hết + Hết).
  - **Ô 5 — Hộp chọn Trạng thái (Dòng 65–69):** Gửi tham số `name="status"` (`ACTIVE` hoặc `INACTIVE`).
  - **Ô 6 — Hộp chọn Sắp xếp & Nút "Lọc" (Dòng 72–78):**
    ```html
    <select name="sort" class="form-select form-select-sm">
        <option value="newest" ...>Mới nhất</option>
        <option value="price_asc" ...>Giá tăng dần</option>
        <option value="price_desc" ...>Giá giảm dần</option>
        <option value="name_asc" ...>Tên A-Z</option>
    </select>
    <button type="submit" class="btn btn-amber btn-sm px-3">Lọc</button>
    ```
    $\to$ Khi bạn bấm nút **`Lọc`**, trình duyệt chuyển tới địa chỉ:
    `http://localhost/camera-store/index.php?module=products&action=list&q=Sony&category_id=2&brand_id=1&stock=&status=ACTIVE&sort=price_asc`

### 2. Chuyển sang Backend bước 1: Đầu file [`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L10-L13) (Dòng 10 – 13)
Khi URL trên được gửi lên, `index.php` nạp lại `modules/products/list.php`. Ngay ở dòng 11–13:
```php
// Dòng 11: Gom cả 6 tiêu chí trên thanh địa chỉ URL vào mảng $filters
$filters  = [
    'q'           => get('q'),               // Đọc $_GET['q'] và cắt khoảng trắng thừa
    'category_id' => getInt('category_id'),  // Đọc $_GET['category_id'] và ép kiểu số nguyên (int)
    'brand_id'    => getInt('brand_id'),
    'stock'       => get('stock'),
    'status'      => get('status'),
    'sort'        => get('sort', 'newest'),  // Nếu không chọn sort thì mặc định là 'newest'
];
// Dòng 12: Truyền mảng $filters sang hàm findProducts() ở file includes/functions.php
$result   = findProducts($filters, false, getInt('page', 1), PER_PAGE_ADMIN);
$products = $result['items'];
```

### 3. Chuyển sang Backend bước 2: Hàm `findProducts()` và `buildProductWhere()` trong [`includes/functions.php`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L107-L167) (Dòng 107 – 167)
Đây là nơi biến 6 ô lọc của bạn thành câu lệnh SQL an toàn:
```php
// Dòng 107-109 (includes/functions.php): Khởi tạo mảng điều kiện WHERE và mảng tham số ?
function buildProductWhere(array $filters, bool $isShop): array {
    $conditions = ['1 = 1']; // Mẹo giúp các điều kiện sau luôn nối bằng chữ AND dễ dàng
    $params     = [];

    // Dòng 110-115: Nếu là trang Khách ($isShop = true) thì bắt buộc chỉ lấy sản phẩm ACTIVE.
    // Nếu là trang Admin ($isShop = false) thì lọc theo hộp chọn Trạng thái (ACTIVE / INACTIVE)
    if ($isShop) {
        $conditions[] = "p.status = 'ACTIVE'";
    } elseif (!empty($filters['status']) && in_array($filters['status'], ['ACTIVE', 'INACTIVE'], true)) {
        $conditions[] = 'p.status = ?';
        $params[]     = $filters['status'];
    }

    // Dòng 116-121: Nếu có gõ ô tìm kiếm q -> tìm trong cả cột tên (p.name) lẫn mã SKU (p.code)
    $q = trim((string) ($filters['q'] ?? ''));
    if ($q !== '') {
        $conditions[] = '(p.name LIKE ? OR p.code LIKE ?)';
        $like         = '%' . addcslashes($q, '%_\\') . '%'; // Bọc % hai đầu để tìm gần đúng
        array_push($params, $like, $like);
    }

    // Dòng 122-126: Nếu có chọn Danh mục -> lấy sản phẩm thuộc danh mục đó HOẶC thuộc danh mục con của nó
    $catId = (int) ($filters['category_id'] ?? 0);
    if ($catId > 0) {
        $conditions[] = '(p.category_id = ? OR p.category_id IN (SELECT id FROM categories WHERE parent_id = ?))';
        array_push($params, $catId, $catId);
    }
```
Và ở hàm `findProducts()` (dòng 156–167):
```php
    // Dòng 158-159: Đối chiếu giá trị sort với danh sách trắng (Whitelist) để ghép vào ORDER BY
    $sortOptions = [
        'newest'     => 'p.updated_at DESC, p.id DESC',
        'price_asc'  => 'p.price ASC, p.id DESC',
        'price_desc' => 'p.price DESC, p.id DESC',
        'name_asc'   => 'p.name ASC, p.id DESC'
    ];
    $orderBy = $sortOptions[$filters['sort'] ?? 'newest'] ?? $sortOptions['newest'];

    // Dòng 160-164: Đếm tổng số dòng (COUNT) để tính số trang, rồi chạy getAll() lấy 10 sản phẩm của trang hiện tại
    $total  = (int) getValue("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
    $paging = paginate($total, $page, $perPage);
    $items  = getAll($sql . ' LIMIT ' . (int) $paging['perPage'] . ' OFFSET ' . (int) $paging['offset'], $params);
```
$\to$ Kết quả `$items` được trả ngược lại cho `modules/products/list.php` để vẽ ra bảng HTML!

---

## CHỨC NĂNG 2: LỌC & PHÂN TRANG SẢN PHẨM NGOÀI TRANG KHÁCH (CHẠY BẰNG AJAX)

Khác với trang Admin, ngoài trang Khách ([`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php)), khi khách hàng gõ tìm kiếm, tích chọn nhiều thương hiệu hoặc đổi sắp xếp thì **danh sách sản phẩm bên phải tự động cập nhật mượt mà không cần tải lại trang**.

### Hành trình đi từ Frontend sang Backend:
1. **Giao diện HTML ([`modules/catalog/list.php`](file:///c:/xampp/htdocs/camera-store/modules/catalog/list.php#L19-L90)):**
   - Cột trái (dòng 19–62) là `<form id="catalog-filter-form">`, bên trong có ô tìm kiếm `#catalog-search-input`, các ô checkbox thương hiệu `name="brand_ids[]"` và ô ẩn `#catalog-page-input`.
   - Cột phải (dòng 88–90) là khung `<div id="catalog-grid-box">` chứa lưới sản phẩm (được vẽ bằng file [`templates/product_grid.php`](file:///c:/xampp/htdocs/camera-store/templates/product_grid.php)).
2. **Bắt sự kiện ở JavaScript ([`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L72-L107)):**
   - **Khi gõ vào ô tìm kiếm (dòng 72–80):**
     ```javascript
     searchInput.addEventListener('input', function () {
         clearTimeout(debounceTimer);               // Xóa bộ đếm 300ms cũ nếu người dùng vẫn đang gõ tiếp
         debounceTimer = setTimeout(function () {
             if (pageInput) pageInput.value = '1';  // Quay về trang 1
             loadCatalogProducts(true);             // Gọi hàm tải sản phẩm bằng AJAX
         }, 300);                                   // Chờ đúng 300ms sau khi ngừng tay mới gửi yêu cầu
     });
     ```
   - **Khi đổi bất kỳ ô chọn Danh mục, Thương hiệu, Sắp xếp nào (dòng 83–87):**
     ```javascript
     filterForm.addEventListener('change', function (event) {
         if (event.target === searchInput) return;  // Ô tìm kiếm đã xử lý riêng ở trên
         if (pageInput) pageInput.value = '1';      // Reset về trang 1
         loadCatalogProducts(true);                 // Gọi hàm tải sản phẩm bằng AJAX
     });
     ```
3. **Hàm `loadCatalogProducts()` gửi AJAX ([`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L22-L50)):**
   ```javascript
   // Dòng 24-31: Thu thập toàn bộ các ô đang chọn trong #catalog-filter-form
   var formData = new FormData(filterForm);
   var params = new URLSearchParams();
   formData.forEach(function (value, key) {
       if (key !== 'module' && key !== 'action' && String(value).trim() !== '') {
           params.append(key, String(value).trim());
       }
   });
   // Dòng 34: Tạo địa chỉ gọi tới file modules/api/products.php
   var apiUrl = hostUrl + '/index.php?module=api&action=products&' + params.toString();
   // Dòng 38: Gọi hàm callApi() (ở js/app.js) gửi yêu cầu GET ngầm lên server
   var data = await callApi(apiUrl, { method: 'GET' });
   ```
4. **Xử lý ở Backend ([`modules/api/products.php`](file:///c:/xampp/htdocs/camera-store/modules/api/products.php#L10-L22)):**
   ```php
   // Dòng 16: Gọi cùng hàm findProducts(..., true, ...) giống hệt trang catalog/list.php
   $result = findProducts($filterParams, true, getInt('page', 1), PER_PAGE_SHOP);

   // Dòng 17-19: Bật bộ nhớ đệm ob_start() để hứng toàn bộ mã HTML của templates/product_grid.php vào biến $gridHtml
   ob_start();
   require ROOT_DIR . '/templates/product_grid.php';
   $gridHtml = ob_get_clean();

   // Dòng 22: Đóng gói HTML đó vào JSON trả về cho trình duyệt
   jsonResponse(['ok' => true, 'html' => $gridHtml, 'total' => (int) $result['total'], 'page' => (int) $result['page'], 'pages' => (int) $result['pages']]);
   ```
5. **Cập nhật lại màn hình ở JavaScript ([`js/catalog.js`](file:///c:/xampp/htdocs/camera-store/js/catalog.js#L46-L49)):**
   ```javascript
   gridBox.innerHTML = data.html; // Thay ruột khung danh sách sản phẩm bằng HTML mới vừa nhận
   if (pushUrl) {
       window.history.pushState({ query: queryStr }, '', pageUrl); // Đổi URL trên thanh địa chỉ mà không reload trang
   }
   ```

---

## CHỨC NĂNG 3: NÚT "SO SÁNH" SẢN PHẨM (CHẠY BẰNG AJAX)

### Hành trình đi từ Frontend sang Backend:
1. **Nút bấm HTML trên thẻ sản phẩm ([`templates/product_card.php`](file:///c:/xampp/htdocs/camera-store/templates/product_card.php#L38-L40)):**
   ```html
   <button type="button" class="btn btn-sm <?= $inCompare ? 'btn-amber' : 'btn-outline-secondary' ?> btn-compare" data-product-id="<?= $pid ?>">
       <i class="bi bi-arrow-left-right me-1"></i><span class="compare-label"><?= $inCompare ? 'Đã chọn' : 'So sánh' ?></span>
   </button>
   ```
   - Chú ý 2 chi tiết quan trọng: class **`btn-compare`** (để JS nhận diện nút) và thuộc tính **`data-product-id="<?= $pid ?>"`** (chứa ID của sản phẩm trên thẻ đó).
2. **Bắt sự kiện click ở JavaScript ([`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js#L61-L103)):**
   ```javascript
   // Dòng 66: Kiểm tra xem thứ người dùng vừa click có phải là nút .btn-compare không
   var btnToggle = event.target.closest('.btn-compare');
   if (btnToggle) {
       var productId = btnToggle.getAttribute('data-product-id'); // Lấy ID sản phẩm từ nút bấm
       var formData = new FormData();
       formData.append('action', 'toggle');
       formData.append('product_id', productId);

       // Dòng 76: Gửi POST ngầm tới index.php?module=api&action=compare
       var res = await callApi(apiUrl, { method: 'POST', body: formData });
   ```
3. **Xử lý ở Backend ([`modules/api/compare.php`](file:///c:/xampp/htdocs/camera-store/modules/api/compare.php#L28-L48)):**
   - **Dòng 29:** Gọi `getCompareIds()` (trong `includes/functions.php` dòng 219) để lấy mảng các ID sản phẩm đang có trong `$_SESSION['compare']`.
   - **Dòng 33–37:** Nếu `$prodId` đã có trong danh sách rồi $\to$ hiểu là người dùng bấm lần 2 để **Bỏ chọn** $\to$ lọc bỏ ID đó khỏi `$_SESSION['compare']` và trả về `'in_compare' => false`.
   - **Dòng 38–40:** Nếu chưa có nhưng danh sách đã đủ 3 sản phẩm (`count($validIds) >= MAX_COMPARE`) $\to$ Chặn lại, trả mã lỗi **422** kèm thông báo *"Chỉ được so sánh tối đa 3 thiết bị cùng lúc"*.
   - **Dòng 42–48:** Kiểm tra sản phẩm có đang `ACTIVE` không, nếu hợp lệ thì đẩy thêm `$prodId` vào `$_SESSION['compare']` và trả về JSON `'in_compare' => true, 'count' => ...`.
4. **Cập nhật nút bấm ở JavaScript ([`js/app.js`](file:///c:/xampp/htdocs/camera-store/js/app.js#L85-L101)):**
   - Dòng 85–88: Cập nhật con số trên thanh menu (`#nav-compare-count`).
   - Dòng 92–100: Nếu `res.in_compare === true`, đổi màu nút sang vàng (`btn-amber`) và đổi chữ thành `"Đã chọn"`. Cuối cùng gọi `showMessage(res.message, 'success')` hiện thông báo góc phải màn hình.

---

## CHỨC NĂNG 4: NÚT LƯU SỬA NHANH (`✓`) TRÊN DÒNG BẢNG SẢN PHẨM ADMIN (CHẠY BẰNG AJAX)

Trên bảng danh sách sản phẩm Admin ([`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L98-L108)), mỗi dòng có 3 ô cho phép sửa trực tiếp mà không cần mở trang Sửa: **Giá bán**, **Ngưỡng báo tồn**, **Trạng thái**, đi kèm nút dấu tích xanh **`✓`**.

### Hành trình đi từ Frontend sang Backend:
1. **HTML trên mỗi dòng `<tr>` ([`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L98-L108)):**
   ```html
   <!-- Mỗi ô đều lưu giá trị gốc ban đầu vào thuộc tính data-original để nếu nhập sai thì khôi phục lại -->
   <td><input type="number" class="form-control form-control-sm quick-price" value="<?= (int) $p['price'] ?>" data-original="<?= (int) $p['price'] ?>"></td>
   ...
   <td><input type="number" class="form-control form-control-sm quick-min-stock" value="<?= (int) $p['min_stock'] ?>" data-original="<?= (int) $p['min_stock'] ?>"></td>
   <td><select class="form-select form-select-sm quick-status" data-original="<?= e($p['status']) ?>">...</select></td>
   <td>
       <button type="button" class="btn btn-sm btn-outline-success btn-quick-save" data-id="<?= (int) $p['id'] ?>"><i class="bi bi-check2"></i></button>
   </td>
   ```
2. **Bắt sự kiện ở JavaScript ([`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L47-L87)):**
   ```javascript
   // Dòng 48-55: Khi bấm vào nút .btn-quick-save, tìm thẻ <tr> chứa nút đó (btnSave.closest('tr'))
   // để lấy đúng 3 ô input .quick-price, .quick-min-stock, .quick-status của dòng đó
   var row = btnSave.closest('tr');
   var priceEl = row.querySelector('.quick-price');
   var minEl = row.querySelector('.quick-min-stock');
   var statusEl = row.querySelector('.quick-status');
   var productId = btnSave.getAttribute('data-id');

   // Dòng 58-65: Đóng gói vào FormData và gửi POST tới index.php?module=api&action=quick_edit
   var res = await callApi(url, { method: 'POST', body: formData });
   ```
3. **Xử lý ở Backend ([`modules/api/quick_edit.php`](file:///c:/xampp/htdocs/camera-store/modules/api/quick_edit.php#L15-L39)):**
   - **Dòng 16–18:** Kiểm tra nếu dữ liệu gửi lên có chứa trường `quantity` $\to$ Chặn ngay với mã lỗi **422** (vì tồn kho bắt buộc phải qua phiếu nhập hoặc xuất kho để có lịch sử `stock_logs`).
   - **Dòng 26–28:** Kiểm tra `$price >= 0`, `$minStock >= 0`, `$status` thuộc `['ACTIVE', 'INACTIVE']`. Nếu Admin gõ giá âm (`-5000`), trả về `ok: false` mã **422**.
   - **Dòng 35–39:** Chạy câu lệnh `execute('UPDATE products SET price = ?, min_stock = ?, status = ? WHERE id = ?', ...)` rồi tính lại nhãn tồn kho mới (`$badge`) trả về JSON.
4. **Phản hồi trên màn hình ở JavaScript ([`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L68-L86)):**
   - **Nếu lỗi (`!res.ok` - dòng 68–75):** Tự động lấy giá trị cũ trong `data-original` gán trả lại cho 3 ô input (`priceEl.value = priceEl.getAttribute('data-original')`) và hiện thông báo đỏ.
   - **Nếu thành công (dòng 77–86):** Cập nhật `data-original` bằng giá trị mới, thay nhãn tồn kho `.badge-stock` mới (ví dụ khi tăng ngưỡng báo tồn lên cao hơn số tồn hiện tại thì nhãn đổi ngay sang vàng *"Sắp hết"*) và hiện thông báo xanh.

---

## CHỨC NĂNG 5: THÊM MỚI / SỬA SẢN PHẨM + KIỂM TRA TRÙNG MÃ SKU + THÊM DÒNG THÔNG SỐ

Khi Admin bấm nút **"Thêm sản phẩm mới"** hoặc nút cây bút **"Sửa"** trên bảng sản phẩm, trình duyệt mở trang [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php). Trên trang này có **3 cơ chế phối hợp**:

### 5.1. Khi gõ vào ô Mã SKU $\to$ Tự động kiểm tra trùng bằng AJAX
- **HTML ([`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php#L52-L54)):** Ô `<input id="sku-input" name="code">` và thẻ chữ `<div id="sku-feedback">` nằm ngay bên dưới.
- **JS ([`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L20-L44)):** Lắng nghe sự kiện `input` trên `#sku-input`, chờ 300ms sau khi dừng gõ rồi gọi GET tới `index.php?module=api&action=sku_check&code=...&id=...`.
- **PHP ([`modules/api/sku_check.php`](file:///c:/xampp/htdocs/camera-store/modules/api/sku_check.php#L11-L20)):**
  ```php
  // Tìm xem có sản phẩm nào KHÁC (id <> ?) đang dùng mã code này không
  $existing = getOne('SELECT id, name FROM products WHERE code = ? AND id <> ?', [$code, $productId]);
  ```
  - Nếu có (`$existing` khác null) $\to$ JS đổi màu chữ `#sku-feedback` sang đỏ (`text-danger`): *"Mã SKU đã được dùng cho: ..."*.
  - Nếu chưa có $\to$ JS đổi màu chữ sang xanh (`text-success`): *"Mã SKU hợp lệ, có thể sử dụng"*.

### 5.2. Khi bấm nút "+ Thêm dòng thông số" hoặc nút `X` xóa dòng thông số
- **JS ([`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L105-L126)):**
  - Khi bấm `#btn-add-spec`: Dùng `firstRow.cloneNode(true)` nhân bản dòng thông số đầu tiên (gồm 2 ô `name="spec_name[]"` và `name="spec_value[]"`), xóa trắng chữ bên trong rồi gắn thêm vào cuối `#specs-container`.
  - Nhờ đặt tên là mảng `spec_name[]` và `spec_value[]`, khi bấm Lưu, PHP sẽ nhận được toàn bộ các dòng thông số dưới dạng 2 mảng `$_POST['spec_name']` và `$_POST['spec_value']`.

### 5.3. Khi bấm nút "Lưu thông tin sản phẩm" (Form POST)
- **Điểm xuất phát:** Thẻ `<form method="post" action="index.php?module=products&action=save" enctype="multipart/form-data">` ở [`modules/products/form.php`](file:///c:/xampp/htdocs/camera-store/modules/products/form.php#L46).
- **Chuyển sang Backend ([`modules/products/save.php`](file:///c:/xampp/htdocs/camera-store/modules/products/save.php#L10-L96)):**
  - **Bước 1 (Dòng 11–28):** Đọc toàn bộ các ô input (`id`, `code`, `name`, `category_id`, `brand_id`, `supplier_id`, `price`, `min_stock`, `initial_quantity`, `status`, `description`) và đọc 2 mảng thông số `spec_name[]`, `spec_value[]` ghép vào mảng `$specs`.
  - **Bước 2 (Dòng 30–42):** Kiểm tra tính hợp lệ (tên rỗng, giá âm, trùng mã SKU, sai danh mục/nhà cung cấp). Nếu có lỗi thì lưu dữ liệu vừa nhập vào `$_SESSION['old_product']` rồi chuyển hướng quay lại `form.php` để Admin không phải gõ lại từ đầu.
  - **Bước 3 (Dòng 44–54):** Nếu Admin có chọn file ảnh mới trong `$_FILES['image']`, gọi hàm [`saveProductImage($_FILES['image'])`](file:///c:/xampp/htdocs/camera-store/includes/functions.php#L230-L242) để kiểm tra dung lượng `<= 2MB`, kiểm tra MIME thật bằng `finfo_file()`, từ chối ảnh `.svg` hoặc file `.php` giả mạo, và lưu vào `uploads/products/`.
  - **Bước 4 (Dòng 56–95):** Mở `$pdo->beginTransaction()`:
    - Nếu là **Sửa (`$isEdit`)**: chạy `execute('UPDATE products SET ... WHERE id = ?')` (tuyệt đối không đụng vào cột `quantity`).
    - Nếu là **Thêm mới (`!$isEdit`)**: chạy `insert('INSERT INTO products ... quantity = 0 ...')` lấy `$productId` mới. Nếu Admin nhập **Tồn đầu kỳ (`$initialQty > 0`)**, gọi luôn hàm `changeStock($productId, $initialQty, 'ADJUSTMENT', 'Tồn đầu kỳ khi tạo sản phẩm', ...)` để vừa cộng tồn kho vừa ghi vào bảng `stock_logs`.
    - Xóa thông số cũ (`DELETE FROM product_specs WHERE product_id = ?`) và chèn lại từng dòng trong mảng `$specs` vào bảng `product_specs`.
    - Gọi `$pdo->commit()` hoàn tất giao dịch và chuyển hướng về danh sách sản phẩm!

---

## CHỨC NĂNG 6: NÚT "XUẤT / ĐIỀU CHỈNH KHO" (`⇄`) TRÊN BẢNG SẢN PHẨM ADMIN

### Hành trình đi từ Frontend sang Backend:
1. **Nút bấm trên dòng sản phẩm ([`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L109)):**
   ```html
   <button type="button" class="btn btn-sm btn-outline-warning btn-open-adjust"
           data-bs-toggle="modal" data-bs-target="#adjustModal"
           data-id="<?= (int) $p['id'] ?>" data-name="<?= e($p['name']) ?>" data-qty="<?= (int) $p['quantity'] ?>">
       <i class="bi bi-arrow-left-right"></i>
   </button>
   ```
2. **JS điền thông tin sản phẩm vào hộp thoại Modal ([`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L93-L101)):**
   Khi bạn bấm nút `⇄` ở dòng sản phẩm nào, đoạn JS này đọc `data-id`, `data-name`, `data-qty` trên nút vừa bấm và điền vào ô ẩn `#adjust-product-id`, tên `#adjust-product-name` và số tồn hiện tại `#adjust-product-qty` bên trong hộp thoại `#adjustModal`.
3. **Khi bấm nút "Ghi nhận" trong Modal $\to$ Gửi POST sang [`modules/products/adjust.php`](file:///c:/xampp/htdocs/camera-store/modules/products/adjust.php#L10-L41):**
   ```php
   // Dòng 21-31: Quy đổi loại giao dịch thành số lượng thay đổi ($delta mang dấu + hoặc -)
   if ($adjustType === 'EXPORT') {
       $delta   = -$quantity; // Xuất kho -> trừ tồn (số âm)
       $logType = 'EXPORT';
   } elseif ($adjustType === 'ADJUSTMENT_SUB') {
       $delta   = -$quantity; // Kiểm kê giảm -> trừ tồn (số âm)
       $logType = 'ADJUSTMENT';
   } else {
       $delta   = $quantity;  // Kiểm kê tăng -> cộng tồn (số dương)
       $logType = 'ADJUSTMENT';
   }
   // Dòng 34: Gọi hàm changeStock() trong includes/stock.php
   changeStock($productId, $delta, $logType, $reason, (int) currentUser()['id']);
   ```
4. **Bên trong hàm `changeStock()` ([`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L11-L47)) — Trái tim của hệ thống tồn kho:**
   - **Dòng 20:** Mở Transaction `$pdo->beginTransaction()`.
   - **Dòng 23:** Chạy `SELECT id, quantity FROM products WHERE id = ? FOR UPDATE` — Khóa cứng dòng sản phẩm này lại trong lúc đang tính toán.
   - **Dòng 29–33:** Tính `$after = $before + $delta`. Nếu `$after < 0` (xuất nhiều hơn số hàng đang có trong kho) $\to$ Ném lỗi `Exception`, nhảy xuống `catch` gọi `$pdo->rollBack()` hủy bỏ ngay lập tức $\to$ **Không bao giờ bị âm kho**.
   - **Dòng 36–41:** Cập nhật `UPDATE products SET quantity = ?` và ghi vết `INSERT INTO stock_logs (...)` (lưu rõ tồn trước, lượng thay đổi, tồn sau, người thực hiện, lý do), rồi gọi `$pdo->commit()`.

---

## CHỨC NĂNG 7: NÚT "XÓA SẢN PHẨM" (`🗑`) — TỰ ĐỘNG PHÂN BIỆT XÓA CỨNG & XÓA MỀM

1. **Khi bấm nút thùng rác `.btn-open-delete` ([`modules/products/list.php`](file:///c:/xampp/htdocs/camera-store/modules/products/list.php#L111)):**
   - Đoạn JS ở [`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L85-L91) lấy `data-id` và `data-name` của sản phẩm điền vào hộp thoại xác nhận `#deleteModal` (dòng 138–147 của `modules/products/list.php`).
2. **Khi bấm "Xác nhận" trong Modal $\to$ Gửi POST sang [`modules/products/delete.php`](file:///c:/xampp/htdocs/camera-store/modules/products/delete.php#L10-L46):**
   ```php
   // Dòng 21-22: Đếm xem sản phẩm này đã từng xuất hiện trong lịch sử kho hay phiếu nhập chưa
   $logCount     = (int) getValue('SELECT COUNT(*) FROM stock_logs WHERE product_id = ?', [$productId]);
   $receiptCount = (int) getValue('SELECT COUNT(*) FROM import_receipt_details WHERE product_id = ?', [$productId]);

   // Dòng 24-28: Nếu ĐÃ CÓ lịch sử (> 0) -> Chỉ chuyển trạng thái sang INACTIVE (Xóa mềm) để bảo toàn chứng từ kế toán
   if ($logCount > 0 || $receiptCount > 0) {
       execute("UPDATE products SET status = 'INACTIVE' WHERE id = ?", [$productId]);
       setFlash('warning', 'Sản phẩm đã có lịch sử kho/phiếu nhập nên được chuyển sang trạng thái "Ngừng kinh doanh".');
       redirectTo('products', 'list');
   }

   // Dòng 31-33: Nếu CHƯA CÓ lịch sử nào (= 0) -> Xóa hẳn khỏi CSDL (Xóa cứng) và xóa luôn file ảnh tải lên
   execute('DELETE FROM products WHERE id = ?', [$productId]);
   deleteProductImage($product['image']);
   ```

---

## CHỨC NĂNG 8: LẬP PHIẾU NHẬP KHO NHIỀU DÒNG & IN PHIẾU NHẬP (A4)

### 8.1. Trang Lập phiếu nhập mới ([`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php))
1. **Ở Frontend ([`js/admin.js`](file:///c:/xampp/htdocs/camera-store/js/admin.js#L128-L171)):**
   - Khi bấm nút **"+ Thêm dòng hàng"** (`#btn-add-receipt-line` - dòng 151): JS nhân bản 1 dòng `<tr>` trong bảng chi tiết phiếu nhập (gồm hộp chọn sản phẩm `product_id[]`, ô số lượng `quantity[]`, ô đơn giá nhập `import_price[]`).
   - Khi gõ số lượng hoặc đơn giá (dòng 133–145): Hàm `updateReceiptTotals()` tự nhân `Số lượng * Đơn giá` để hiển thị cột Thành tiền và Tổng cộng tạm tính ngay trên màn hình cho Admin dễ nhìn.
2. **Khi bấm nút "Hoàn tất & Nhập kho" $\to$ Gửi POST về chính file [`modules/receipts/add.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/add.php#L15-L42):**
   - Gom 3 mảng `$_POST['product_id']`, `$_POST['quantity']`, `$_POST['import_price']` thành mảng `$lines` rồi gọi hàm `createReceipt($supplierId, $importDate, $lines, $note, $userId)` trong [`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L78-L110).
3. **Bên trong hàm `createReceipt()` ([`includes/stock.php`](file:///c:/xampp/htdocs/camera-store/includes/stock.php#L50-L110)):**
   - **Bước kiểm tra (`validateReceiptInput` - dòng 50–75):** Kiểm tra nhà cung cấp có tồn tại không, ngày nhập không được ở tương lai (`> date('Y-m-d')`), mỗi dòng phải có số lượng `> 0`, giá nhập `>= 0`, và **chặn chọn trùng 1 sản phẩm trên 2 dòng của cùng 1 phiếu**.
   - **Bước Transaction (dòng 84–105):**
     1. Tạo dòng đầu phiếu trong bảng `import_receipts` (lấy `$receiptId`, tạo mã phiếu `PN-000001`).
     2. Duyệt từng dòng hàng: **Server tự nhân lại** `$subtotal = $qty * $price` (không tin số tiền từ trình duyệt gửi lên), lưu vào bảng `import_receipt_details`, đồng thời gọi `changeStock($pid, $qty, 'IMPORT', "Nhập kho theo phiếu #$receiptCode", $userId, $receiptId)` để cộng tồn kho và ghi `stock_logs`.
     3. Cập nhật tổng tiền `UPDATE import_receipts SET total_amount = ? WHERE id = ?` rồi `$pdo->commit()`.

### 8.2. Nút "In phiếu (A4)" ([`modules/receipts/print.php`](file:///c:/xampp/htdocs/camera-store/modules/receipts/print.php))
- Khi xem danh sách hoặc chi tiết phiếu nhập, bấm nút **"In phiếu"** sẽ mở tab mới tới `?module=receipts&action=print&id=...`.
- File này không nạp `header.php` / `footer.php` tối màu mà dựng một trang giấy trắng A4 chuẩn kế toán có bảng kê mặt hàng, tổng tiền và 3 cột chữ ký (*Người lập phiếu - Người giao hàng - Thủ kho*), kèm nút gọi lệnh `window.print()` của trình duyệt.

---

## CHỨC NĂNG 9: CÁC NÚT THÊM / SỬA / XÓA DANH MỤC, THƯƠNG HIỆU, NHÀ CUNG CẤP

Cả 3 mục **Danh mục** (`modules/categories/`), **Thương hiệu** (`modules/brands/`), **Nhà cung cấp** (`modules/suppliers/`) đều được thiết kế theo **cùng 1 khuôn mẫu 3 file cực kỳ đồng nhất**:

1. **Nút "Sửa" (`pencil`) trên bảng danh sách (`list.php`):**
   - Là thẻ `<a href="index.php?module=categories&action=list&edit=ID">`.
   - Khi bấm vào, đầu file `list.php` thấy trên URL có tham số `edit` $\to$ chạy `getOne('SELECT * FROM ... WHERE id = ?', [$editId])` lấy thông tin cũ đổ sẵn vào Form bên cột trái, và đổi nút Submit từ *"Thêm mới"* thành *"Cập nhật"*.
2. **Nút "Thêm mới" / "Cập nhật" trên Form bên trái $\to$ Gửi POST sang `save.php`:**
   - Kiểm tra tên không được rỗng, không được trùng với dòng khác (`SELECT id FROM ... WHERE name = ? AND id <> ?`).
   - Nếu `$id > 0` thì chạy `execute('UPDATE ...')`, nếu `$id === 0` thì chạy `insert('INSERT INTO ...')`, sau đó gọi `redirectTo(..., 'list')`.
3. **Nút "Xóa" (`trash`) trên bảng danh sách $\to$ Gửi POST sang `delete.php`:**
   - Luôn chạy câu lệnh `getValue('SELECT COUNT(*) FROM products WHERE ... = ?')` để đếm xem có sản phẩm hay phiếu nhập nào đang gắn với mục đó không.
   - Nếu đang có dữ liệu liên quan (`> 0`) $\to$ **Chặn xóa** và hiện thông báo đỏ giải thích rõ đang vướng bao nhiêu sản phẩm.
   - Nếu không vướng dữ liệu nào (`=== 0`) $\to$ Chạy `execute('DELETE FROM ... WHERE id = ?')` và thông báo xóa thành công.
