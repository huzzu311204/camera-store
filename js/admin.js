/**
 * ============================================================
 * js/admin.js - JAVASCRIPT HỖ TRỢ GIAO DIỆN QUẢN TRỊ (KHÔNG AJAX)
 * ============================================================
 * Làm     : 1. Điền dữ liệu vào Modal Xóa và Modal Xuất/Điều chỉnh kho.
 *           2. Thêm/bớt dòng thông số kỹ thuật trên form sản phẩm.
 *           3. Thêm/bớt dòng phiếu nhập kho và tự tính tạm tính.
 */

(function () {
    // BƯỚC 1: Điền dữ liệu vào Modal Xóa và Modal Xuất/Điều chỉnh kho từ thuộc tính data-*
    document.addEventListener('click', function (event) {
        var btnDel = event.target.closest('.btn-open-delete');
        if (btnDel) {
            var targetId = document.getElementById('delete-target-id');
            var targetName = document.getElementById('delete-target-name');
            if (targetId) targetId.value = btnDel.getAttribute('data-id') || '0';
            if (targetName) targetName.textContent = btnDel.getAttribute('data-name') || '';
        }

        var btnAdj = event.target.closest('.btn-open-adjust');
        if (btnAdj) {
            var adjId = document.getElementById('adjust-product-id');
            var adjName = document.getElementById('adjust-product-name');
            var adjQty = document.getElementById('adjust-product-qty');
            if (adjId) adjId.value = btnAdj.getAttribute('data-id') || '0';
            if (adjName) adjName.textContent = btnAdj.getAttribute('data-name') || '';
            if (adjQty) adjQty.textContent = btnAdj.getAttribute('data-qty') || '0';
        }
    });

    // BƯỚC 2: Thêm / Bớt dòng thông số kỹ thuật trên form sản phẩm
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

    // BƯỚC 3: Thêm / Bớt dòng phiếu nhập kho và tự tính tạm tính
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

        receiptBody.addEventListener('click', function (event) {
            var btnRm = event.target.closest('.btn-remove-receipt-line');
            if (!btnRm) return;
            var rows = receiptBody.querySelectorAll('.receipt-line-row');
            if (rows.length > 1) {
                btnRm.closest('.receipt-line-row').remove();
                updateReceiptTotals();
            }
        });
    }
})();
