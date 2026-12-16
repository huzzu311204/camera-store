# NÚT "THÊM DÒNG" & NÚT "×" THÔNG SỐ KỸ THUẬT (FORM SẢN PHẨM)

- **Trang xuất hiện:** Mục "2. Thông số kỹ thuật" trên trang Thêm / Sửa sản phẩm (`modules/products/form.php`).
- **File chứa nút (FE):** `modules/products/form.php` (dòng 78–88).
- **File xử lý (JS DOM thuần):** `js/admin.js` (dòng 33–55).
- **Phương thức:** **JavaScript thao tác DOM trực tiếp trên trình duyệt** (không gửi request lên server, không dùng AJAX). Dữ liệu chỉ gửi lên server khi bấm nút Lưu form.

---

## 1. Luồng hoạt động

```text
Admin bấm "+ Thêm dòng" (#btn-add-spec)
  │
  ▼ js/admin.js (dòng 37–43)
    Lấy dòng .spec-row đầu tiên -> nhân bản bằng cloneNode(true)
    -> xóa trắng chữ trong các ô input -> appendChild vào #specs-container

Admin bấm nút "×" (.btn-remove-spec) ở 1 dòng
  │
  ▼ js/admin.js (dòng 45–54)
    - Nếu đang có > 1 dòng: xóa hẳn dòng .spec-row đó khỏi DOM
    - Nếu chỉ còn 1 dòng duy nhất: giữ lại dòng đó nhưng xóa trắng chữ trong ô
```

---

## 2. Giải thích từng dòng code (`js/admin.js`, dòng 33–55)

```javascript
var specsContainer = document.getElementById('specs-container');
var btnAddSpec = document.getElementById('btn-add-spec');
if (specsContainer && btnAddSpec) {
    btnAddSpec.addEventListener('click', function () {
        var firstRow = specsContainer.querySelector('.spec-row');
        if (!firstRow) return;
        var clone = firstRow.cloneNode(true);
        clone.querySelectorAll('input').forEach(function (inp) { inp.value = ''; });
        specsContainer.appendChild(clone);
    });

    specsContainer.addEventListener('click', function (event) {
        var btnRm = event.target.closest('.btn-remove-spec');
        if (!btnRm) return;
        var rows = specsContainer.querySelectorAll('.spec-row');
        if (rows.length > 1) {
            btnRm.closest('.spec-row').remove();
        } else {
            rows[0].querySelectorAll('input').forEach(function (inp) { inp.value = ''; });
        }
    });
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `var clone = firstRow.cloneNode(true);` | Sao chép toàn bộ thẻ HTML của dòng thông số mẫu (`true` = sao chép luôn các thẻ con `<input>`, `<button>` bên trong). |
| `clone.querySelectorAll('input').forEach(inp => inp.value = '')` | Xóa trắng nội dung copy từ dòng đầu để dòng mới trống sẵn cho Admin nhập. |
| `specsContainer.addEventListener('click', ...)` | Kỹ thuật **Event Delegation**: gắn sự kiện lên thẻ cha `#specs-container` để kể cả các dòng mới vừa thêm động vẫn bấm nút `×` xóa được. |
| `if (rows.length > 1) { ...remove(); }` | Luôn giữ lại tối thiểu 1 dòng làm mẫu cho nút "Thêm dòng" lần sau. |

---

## 3. Kết quả trên màn hình
Thêm hoặc bớt ngay các cặp ô `spec_name[]` và `spec_value[]` ngay lập tức trên giao diện mà không tải lại trang. Khi bấm Lưu sản phẩm, toàn bộ các dòng có nhập chữ sẽ được gửi thành mảng lên `modules/products/save.php`.
