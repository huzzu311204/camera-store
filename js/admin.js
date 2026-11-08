/**
 * ============================================================
 * js/admin.js - JAVASCRIPT QUẢN TRỊ (SKU, SỬA NHANH, MODAL, DÒNG ĐỘNG)
 * ============================================================
 * Làm     : 1. Kiểm tra trùng mã SKU bằng AJAX (debounce 300ms).
 *           2. Sửa nhanh giá/ngưỡng/trạng thái bằng AJAX (lỗi thì hoàn tác giá trị cũ).
 *           3. Điền dữ liệu vào Modal Xóa và Modal Xuất/Điều chỉnh kho.
 *           4. Thêm/bớt dòng thông số kỹ thuật và dòng phiếu nhập kho + tính tạm tính.
 */

(function () {
    var hostUrl = getMetaContent('host-url');

    // BƯỚC 1: Kiểm tra trùng mã SKU trực tiếp khi gõ trên form sản phẩm
    var skuInput = document.getElementById('sku-input');
    var skuFeedback = document.getElementById('sku-feedback');
    var productIdInput = document.getElementById('product-id');
    var skuTimer = null;

    if (skuInput && skuFeedback) {
        skuInput.addEventListener('input', function () {
            clearTimeout(skuTimer);
            var code = skuInput.value.trim();
            if (code === '') {
                skuFeedback.textContent = '';
                return;
            }
            skuFeedback.textContent = 'Đang kiểm tra mã SKU...';
            skuFeedback.className = 'form-text small text-secondary';

            skuTimer = setTimeout(async function () {
                var id = productIdInput ? productIdInput.value : '0';
                var url = hostUrl + '/index.php?module=api&action=sku_check&code=' + encodeURIComponent(code) + '&id=' + encodeURIComponent(id);
                var data = await callApi(url, { method: 'GET' });
                if (!data.ok) {
                    skuFeedback.textContent = data.message || 'Không kiểm tra được mã SKU.';
                    skuFeedback.className = 'form-text small text-warning';
                    return;
                }
                skuFeedback.textContent = data.message;
                skuFeedback.className = data.exists ? 'form-text small text-danger fw-semibold' : 'form-text small text-success';
            }, 300);
        });
    }

    // BƯỚC 2: Sửa nhanh Giá bán / Ngưỡng báo / Trạng thái trên bảng sản phẩm
    document.addEventListener('click', async function (event) {
        var btnSave = event.target.closest('.btn-quick-save');
        if (!btnSave) return;

        var row = btnSave.closest('tr');
        var priceEl = row.querySelector('.quick-price');
        var minEl = row.querySelector('.quick-min-stock');
        var statusEl = row.querySelector('.quick-status');
        var productId = btnSave.getAttribute('data-id');

        btnSave.disabled = true;
        var formData = new FormData();
        formData.append('id', productId);
        formData.append('price', priceEl.value);
        formData.append('min_stock', minEl.value);
        formData.append('status', statusEl.value);

        var url = hostUrl + '/index.php?module=api&action=quick_edit';
        var res = await callApi(url, { method: 'POST', body: formData });
        btnSave.disabled = false;

        if (!res.ok) {
            // Hoàn tác các ô về đúng giá trị cũ trước khi sửa
            priceEl.value = priceEl.getAttribute('data-original');
            minEl.value = minEl.getAttribute('data-original');
            statusEl.value = statusEl.getAttribute('data-original');
            showMessage(res.message || 'Lỗi cập nhật nhanh.', 'error');
            return;
        }

        priceEl.setAttribute('data-original', priceEl.value);
        minEl.setAttribute('data-original', minEl.value);
        statusEl.setAttribute('data-original', statusEl.value);
        showMessage(res.message, 'success');
    });

    // BƯỚC 3: Điền dữ liệu vào Modal Xóa và Modal Xuất/Điều chỉnh kho từ thuộc tính data-*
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

    // BƯỚC 4: Thêm / Bớt dòng thông số kỹ thuật trên form sản phẩm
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

    // BƯỚC 5: Thêm / Bớt dòng phiếu nhập kho và tự tính tạm tính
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
