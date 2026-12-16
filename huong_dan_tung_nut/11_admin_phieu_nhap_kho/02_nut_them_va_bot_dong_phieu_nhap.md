# NÚT "THÊM DÒNG" & NÚT "×" PHIẾU NHẬP + TỰ TÍNH TẠM TÍNH

- **Trang xuất hiện:** Mục "2. Chi tiết thiết bị nhập kho" trên trang Lập phiếu nhập (`modules/receipts/add.php`).
- **File chứa nút (FE):** `modules/receipts/add.php` (dòng 77 và dòng 84–105).
- **File xử lý (JS DOM thuần):** `js/admin.js` (dòng 57–99).
- **Phương thức:** **JavaScript thao tác DOM trực tiếp trên trình duyệt** (không AJAX). Khi gửi form, server PHP vẫn tự tính lại toàn bộ tiền.

---

## 1. Luồng hoạt động

```text
1. Admin bấm "+ Thêm dòng" (#btn-add-receipt-line):
   └─> js/admin.js nhân bản dòng .receipt-line-row đầu tiên, đặt lại product = '', qty = 1, price = 0
       -> gắn vào #receipt-lines-body -> gọi updateReceiptTotals()

2. Admin gõ Số lượng hoặc Đơn giá nhập (event 'input'):
   └─> js/admin.js chạy updateReceiptTotals():
       Duyệt từng dòng -> sub = max(0, qty * price) -> cộng dồn $total
       -> cập nhật ô .receipt-line-subtotal và ô #receipt-grand-total theo định dạng tiền Việt

3. Admin bấm nút "×" (.btn-remove-receipt-line):
   └─> Nếu đang có > 1 dòng -> xóa dòng đó khỏi bảng -> gọi lại updateReceiptTotals()
```

---

## 2. Giải thích từng dòng code (`js/admin.js`, dòng 57–99)

```javascript
var receiptBody = document.getElementById('receipt-lines-body');
var btnAddLine = document.getElementById('btn-add-receipt-line');
var grandTotalEl = document.getElementById('receipt-grand-total');

function updateReceiptTotals() {
    if (!receiptBody || !grandTotalEl) return;
    var total = 0;
    receiptBody.querySelectorAll('.receipt-line-row').forEach(function (row) {
        var qty = parseInt(row.querySelector('.receipt-qty').value, 10) || 0;
        var price = parseInt(row.querySelector('.receipt-price').value, 10) || 0;
        var sub = Math.max(0, qty * price);
        total += sub;
        var subCell = row.querySelector('.receipt-line-subtotal');
        if (subCell) subCell.textContent = sub.toLocaleString('vi-VN') + ' đ';
    });
    grandTotalEl.textContent = total.toLocaleString('vi-VN') + ' đ';
}

if (receiptBody && btnAddLine) {
    updateReceiptTotals();
    receiptBody.addEventListener('input', updateReceiptTotals);

    btnAddLine.addEventListener('click', function () {
        var firstLine = receiptBody.querySelector('.receipt-line-row');
        if (!firstLine) return;
        var clone = firstLine.cloneNode(true);
        clone.querySelector('.receipt-product-select').value = '';
        clone.querySelector('.receipt-qty').value = '1';
        clone.querySelector('.receipt-price').value = '0';
        receiptBody.appendChild(clone);
        updateReceiptTotals();
    });
    ...
}
```

| Dòng code | Giải thích chi tiết |
|---|---|
| `parseInt(..., 10) \|\| 0` | Chuyển chuỗi ô input sang số nguyên hệ cơ số 10; nếu ô đang trống (`NaN`) thì tính là `0`. |
| `sub.toLocaleString('vi-VN') + ' đ'` | Định dạng dấu chấm ngăn cách hàng nghìn chuẩn Việt Nam (VD: `25.000.000 đ`). |
| `receiptBody.addEventListener('input', updateReceiptTotals)` | Chỉ cần 1 listener gắn lên `<tbody>` để tự tính lại ngay mỗi khi Admin gõ bất kỳ ô số lượng/đơn giá nào (kể cả dòng vừa thêm mới). |

---

## 3. Kết quả trên màn hình
Thêm/xóa dòng sản phẩm nhập kho tức thì và cột Tạm tính + Tổng cộng phiếu nhập tự nhảy số ngay khi gõ.
