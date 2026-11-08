/**
 * ============================================================
 * js/catalog.js - LỌC DANH MỤC SẢN PHẨM BẰNG AJAX & BACK/FORWARD
 * ============================================================
 * Làm     : 1. Nghe sự kiện input (debounce 300ms), change, submit trên form lọc.
 *           2. Gọi API api/products để lấy lưới HTML mới mà không tải lại trang.
 *           3. Cập nhật thanh địa chỉ bằng history.pushState và hỗ trợ nút Back/Forward.
 */

(function () {
    var filterForm = document.getElementById('catalog-filter-form');
    var gridBox = document.getElementById('catalog-grid-box');
    var pageInput = document.getElementById('catalog-page-input');
    var searchInput = document.getElementById('catalog-search-input');
    var debounceTimer = null;

    if (!filterForm || !gridBox) {
        return;
    }

    // BƯỚC 1: Hàm đọc dữ liệu form lọc, gọi API và cập nhật lưới sản phẩm
    async function loadCatalogProducts(pushUrl) {
        var hostUrl = getMetaContent('host-url');
        var formData = new FormData(filterForm);
        var params = new URLSearchParams();

        formData.forEach(function (value, key) {
            if (key !== 'module' && key !== 'action' && String(value).trim() !== '') {
                params.append(key, String(value).trim());
            }
        });

        var queryStr = params.toString();
        var apiUrl = hostUrl + '/index.php?module=api&action=products' + (queryStr ? '&' + queryStr : '');
        var pageUrl = hostUrl + '/index.php?module=catalog&action=list' + (queryStr ? '&' + queryStr : '');

        gridBox.classList.add('is-loading');
        var data = await callApi(apiUrl, { method: 'GET' });
        gridBox.classList.remove('is-loading');

        if (!data.ok) {
            showMessage(data.message || 'Không thể tải danh sách thiết bị.', 'error');
            return;
        }

        gridBox.innerHTML = data.html;
        if (pushUrl) {
            window.history.pushState({ query: queryStr }, '', pageUrl);
        }
    }

    // BƯỚC 2: Đồng bộ lại các ô trong form từ thanh địa chỉ khi bấm nút Back/Forward
    function syncFormWithUrl() {
        var urlParams = new URLSearchParams(window.location.search);
        if (searchInput) searchInput.value = urlParams.get('q') || '';
        if (pageInput) pageInput.value = urlParams.get('page') || '1';

        ['category_id', 'price_min', 'price_max', 'stock', 'sort'].forEach(function (name) {
            var el = filterForm.querySelector('[name="' + name + '"]');
            if (el) {
                el.value = urlParams.get(name) || (name === 'sort' ? 'newest' : '');
            }
        });

        var selectedBrands = urlParams.getAll('brand_ids[]');
        filterForm.querySelectorAll('input[name="brand_ids[]"]').forEach(function (chk) {
            chk.checked = selectedBrands.indexOf(chk.value) !== -1;
        });
    }

    // BƯỚC 3: Gắn sự kiện gõ từ khóa (chờ 300ms sau khi ngừng gõ mới gọi API)
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                if (pageInput) pageInput.value = '1';
                loadCatalogProducts(true);
            }, 300);
        });
    }

    // BƯỚC 4: Gắn sự kiện khi đổi dropdown hoặc tích chọn thương hiệu
    filterForm.addEventListener('change', function (event) {
        if (event.target === searchInput) return;
        if (pageInput) pageInput.value = '1';
        loadCatalogProducts(true);
    });

    // BƯỚC 5: Chặn submit form truyền thống để lọc bằng AJAX
    filterForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (pageInput) pageInput.value = '1';
        loadCatalogProducts(true);
    });

    // BƯỚC 6: Bắt sự kiện bấm số trang trong lưới sản phẩm
    gridBox.addEventListener('click', function (event) {
        var pageLink = event.target.closest('.page-link[data-page]');
        if (pageLink) {
            event.preventDefault();
            if (pageInput) {
                pageInput.value = pageLink.getAttribute('data-page') || '1';
            }
            loadCatalogProducts(true);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    // BƯỚC 7: Hỗ trợ nút Back / Forward của trình duyệt
    window.addEventListener('popstate', function () {
        syncFormWithUrl();
        loadCatalogProducts(false);
    });
})();
