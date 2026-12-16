# CÁC NÚT PHÂN TRANG (TRANG DANH MỤC & CÁC TRANG QUẢN TRỊ)

- **Trang xuất hiện:** Trang Danh mục khách (`templates/product_grid.php`, dòng 36), Quản lý Sản phẩm (`products/list.php`, dòng 125), Phiếu nhập (`receipts/list.php`, dòng 89), Lịch sử kho (`stock/logs.php`, dòng 107).
- **File sinh nút (BE + FE):** `includes/functions.php` — hàm `paginate()` (dòng 86–91) và `renderPagination()` (dòng 92–104).
- **Phương thức:** `GET` truyền thống (giữ nguyên toàn bộ tham số lọc đang có, chỉ thay đổi `page=i`).

---

## 1. Luồng hoạt động

```text
Người dùng bấm vào số trang (VD: Trang 2)
  │
  ▼ Trình duyệt gửi GET giữ nguyên toàn bộ bộ lọc + &page=2
    VD: index.php?module=catalog&action=list&category_id=2&page=2
  │
  ▼ File module đọc getInt('page', 1) = 2
  │
  ▼ paginate($total, 2, $perPage) tính $offset = (2 - 1) * 9 = 9
  │
  ▼ MySQL chạy SELECT ... LIMIT 9 OFFSET 9 -> trả 9 sản phẩm của trang 2
```

---

## 2. Giải thích từng dòng code (`includes/functions.php`, dòng 86–104)

```php
function paginate(int $total, int $page, int $perPage): array {
    $perPage = max(1, $perPage);
    $pages   = max(1, (int) ceil($total / $perPage));
    $page    = max(1, min($page, $pages));
    return ['total' => $total, 'page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'perPage' => $perPage];
}
function renderPagination(int $page, int $pages, array $params): string {
    if ($pages <= 1) { return ''; }
    $mod = $params['module'] ?? 'catalog';
    $act = $params['action'] ?? 'list';
    unset($params['module'], $params['action']);
    $html = '<nav aria-label="Phân trang"><ul class="pagination justify-content-center mt-4 mb-0">';
    for ($i = 1; $i <= $pages; $i++) {
        $active = ($i === $page) ? ' active' : '';
        $link   = url($mod, $act, array_merge($params, ['page' => $i]));
        $html  .= '<li class="page-item' . $active . '"><a class="page-link" data-page="' . $i . '" href="' . e($link) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `$pages = max(1, (int) ceil($total / $perPage));` | Chia tổng số bản ghi cho số dòng/trang rồi làm tròn lên (`ceil`), luôn tối thiểu là 1 trang. |
| `$page = max(1, min($page, $pages));` | Kẹp trang hiện tại trong đoạn `[1, $pages]` — nếu ai sửa URL thành `page=999` hay `page=-5` sẽ tự về trang hợp lệ. |
| `'offset' => ($page - 1) * $perPage` | Tính vị trí bản ghi bắt đầu cắt cho mệnh đề SQL `OFFSET`. |
| `if ($pages <= 1) { return ''; }` | Nếu chỉ có 1 trang duy nhất thì không cần vẽ thanh phân trang. |
| `array_merge($params, ['page' => $i])` | Giữ nguyên toàn bộ điều kiện lọc đang có (`q`, `category_id`, `brand_ids`...), chỉ thay số `page`. |
| `$active = ($i === $page) ? ' active' : '';` | Tô xanh ô số trang đang đứng hiện tại. |

---

## 3. Kết quả trên màn hình
Chuyển sang đúng trang dữ liệu tiếp theo mà không bị mất các điều kiện lọc đã chọn trước đó.
