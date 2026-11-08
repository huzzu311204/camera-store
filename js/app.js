/**
 * ============================================================
 * js/app.js - HÀM DÙNG CHUNG (CALL API, THÔNG BÁO) & NÚT SO SÁNH
 * ============================================================
 * Làm     : 1. callApi(url, options): gọi fetch kèm header X-CSRF-Token,
 *              tự bắt lỗi mạng và lỗi JSON.
 *           2. showMessage(text, type): hiện thông báo nổi bằng textContent.
 *           3. Lắng nghe nút .btn-compare, .btn-compare-remove, .btn-compare-clear.
 */

// BƯỚC 1: Đọc CSRF token và địa chỉ gốc từ thẻ <meta> trên phần <head>
function getMetaContent(name) {
    var meta = document.querySelector('meta[name="' + name + '"]');
    return meta ? meta.getAttribute('content') : '';
}

// BƯỚC 2: Hàm gọi AJAX dùng chung cho toàn bộ website
async function callApi(url, options) {
    options = options || {};
    options.headers = options.headers || {};
    options.headers['X-CSRF-Token'] = getMetaContent('csrf-token');
    options.headers['X-Requested-With'] = 'XMLHttpRequest';

    try {
        var response = await fetch(url, options);
        var data = await response.json();
        data.status = response.status;
        if (!response.ok && data.ok === undefined) {
            data.ok = false;
        }
        return data;
    } catch (error) {
        return {
            ok: false,
            status: 0,
            message: 'Lỗi kết nối mạng hoặc máy chủ không phản hồi. Vui lòng thử lại.'
        };
    }
}

// BƯỚC 3: Hiển thị thông báo nổi góc trên bên phải (dùng textContent để chống XSS)
function showMessage(text, type) {
    var box = document.getElementById('ajax-message-box');
    if (!box || !text) {
        return;
    }
    var alertDiv = document.createElement('div');
    var bsClass = type === 'error' ? 'alert-danger' : (type === 'warning' ? 'alert-warning' : 'alert-success');
    alertDiv.className = 'alert ' + bsClass + ' shadow-sm py-2 px-3 mb-2 small';
    alertDiv.textContent = text;
    box.appendChild(alertDiv);

    setTimeout(function () {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 3200);
}

// BƯỚC 4: Xử lý các nút So sánh sản phẩm bằng Event Delegation
document.addEventListener('click', async function (event) {
    var hostUrl = getMetaContent('host-url');
    var apiUrl = hostUrl + '/index.php?module=api&action=compare';

    // 4.1. Nút Thêm/Bỏ so sánh trên thẻ sản phẩm hoặc trang chi tiết
    var btnToggle = event.target.closest('.btn-compare');
    if (btnToggle) {
        event.preventDefault();
        var productId = btnToggle.getAttribute('data-product-id');
        btnToggle.disabled = true;

        var formData = new FormData();
        formData.append('action', 'toggle');
        formData.append('product_id', productId);

        var res = await callApi(apiUrl, { method: 'POST', body: formData });
        btnToggle.disabled = false;

        if (!res.ok) {
            showMessage(res.message || 'Không thể cập nhật so sánh.', 'error');
            return;
        }

        // Cập nhật số đếm trên thanh Navbar
        var countSpan = document.getElementById('nav-compare-count');
        if (countSpan && res.count !== undefined) {
            countSpan.textContent = String(res.count);
        }

        // Cập nhật trạng thái nút vừa bấm
        var labelSpan = btnToggle.querySelector('.compare-label');
        if (res.in_compare) {
            btnToggle.classList.remove('btn-outline-secondary', 'btn-outline-warning');
            btnToggle.classList.add('btn-amber');
            if (labelSpan) labelSpan.textContent = 'Đã chọn';
        } else {
            btnToggle.classList.remove('btn-amber');
            btnToggle.classList.add('btn-outline-secondary');
            if (labelSpan) labelSpan.textContent = 'So sánh';
        }
        showMessage(res.message, 'success');
        return;
    }

    // 4.2. Nút Bỏ 1 sản phẩm ngay trong trang Bảng so sánh
    var btnRemove = event.target.closest('.btn-compare-remove');
    if (btnRemove) {
        event.preventDefault();
        var rmData = new FormData();
        rmData.append('action', 'remove');
        rmData.append('product_id', btnRemove.getAttribute('data-product-id'));
        var rmRes = await callApi(apiUrl, { method: 'POST', body: rmData });
        if (rmRes.ok) {
            window.location.reload();
        } else {
            showMessage(rmRes.message, 'error');
        }
        return;
    }

    // 4.3. Nút Xóa toàn bộ danh sách so sánh
    var btnClear = event.target.closest('.btn-compare-clear');
    if (btnClear) {
        event.preventDefault();
        var clrData = new FormData();
        clrData.append('action', 'clear');
        var clrRes = await callApi(apiUrl, { method: 'POST', body: clrData });
        if (clrRes.ok) {
            window.location.reload();
        } else {
            showMessage(clrRes.message, 'error');
        }
    }
});
