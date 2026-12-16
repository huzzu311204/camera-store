# NÚT "XÓA LỊCH SỬ XEM" (TRANG CHỦ)

- **Trang xuất hiện:** Mục "Đã xem gần đây" ở cuối Trang chủ (`modules/home/index.php`) — chỉ hiển thị khi khách đã xem ít nhất 1 sản phẩm.
- **File chứa nút (FE):** `modules/home/index.php` (dòng 77).
- **File xử lý (BE):** `index.php` → `modules/catalog/clear_recent.php`.
- **Phương thức:** `POST` kèm CSRF Token (PRG).

---

## 1. Luồng hoạt động

```text
Khách bấm nút "Xóa lịch sử xem"
  │
  ▼ Trình duyệt gửi POST tới index.php?module=catalog&action=clear_recent (kèm csrf_token)
  │
  ▼ index.php -> gọi csrfCheck()
  │
  ▼ modules/catalog/clear_recent.php
    1. unset($_SESSION['recent'])
    2. setFlash('info', 'Đã xóa danh sách thiết bị đã xem gần đây.')
    3. redirectTo('home')
  │
  ▼ Trang chủ tải lại: mục "Đã xem gần đây" biến mất, hiện thông báo xanh nhạt
```

---

## 2. Giải thích từng dòng code

### A. Code nút bấm tại `modules/home/index.php` (dòng 77)

```php
<form method="post" action="<?= e(url('catalog', 'clear_recent')) ?>"><?= csrfField() ?><button type="submit" class="btn btn-sm btn-outline-secondary">Xóa lịch sử xem</button></form>
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `<form method="post" action="<?= e(url('catalog', 'clear_recent')) ?>">` | Dùng `POST` để tránh link lạ xóa mất dữ liệu phiên của khách. |
| `<?= csrfField() ?>` | Gửi kèm mã CSRF token. |

### B. Code xử lý tại `modules/catalog/clear_recent.php` (dòng 17–21)

```php
unset($_SESSION['recent']);
setFlash('info', 'Đã xóa danh sách thiết bị đã xem gần đây.');
redirectTo('home');
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `unset($_SESSION['recent']);` | Xóa mảng lưu ID các sản phẩm đã xem khỏi Session. |
| `setFlash('info', ...);` | Gắn thông báo màu xanh dương nhạt (`alert-info`). |
| `redirectTo('home');` | Chuyển hướng quay lại Trang chủ. |

---

## 3. Tác động Database & Kết quả
- **Database:** Không truy vấn CSDL (chỉ xóa Session).
- **Màn hình:** Khối "Đã xem gần đây" không còn hiển thị và xuất hiện thông báo xác nhận đã xóa.
