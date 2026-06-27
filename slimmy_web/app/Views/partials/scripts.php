function showToast(message, type = 'info', duration = 4500) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = {
        success: 'check-circle',
        error: 'alert-circle',
        info: 'info',
        warning: 'alert-triangle',
    };

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML =
        '<span class="toast-icon"><i data-lucide="' + (icons[type] || icons.info) + '" style="width:16px;height:16px;"></i></span>' +
        '<span class="toast-body"></span>' +
        '<button type="button" class="toast-close" aria-label="Tutup"><i data-lucide="x" style="width:14px;height:14px;"></i></button>';
    toast.querySelector('.toast-body').textContent = message;

    const close = () => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(12px)';
        setTimeout(() => toast.remove(), 200);
    };

    toast.querySelector('.toast-close').addEventListener('click', close);
    container.appendChild(toast);
    if (typeof lucide !== 'undefined') lucide.createIcons({ nodes: [toast] });

    if (duration > 0) setTimeout(close, duration);
}

function showConfirm(message, onConfirm) {
    const overlay = document.getElementById('confirmOverlay');
    const msgEl = document.getElementById('confirmMessage');
    const okBtn = document.getElementById('confirmOkBtn');
    const cancelBtn = document.getElementById('confirmCancelBtn');
    if (!overlay || !msgEl || !okBtn || !cancelBtn) return;

    msgEl.textContent = message;
    overlay.classList.add('active');

    const cleanup = () => {
        overlay.classList.remove('active');
        okBtn.removeEventListener('click', onOk);
        cancelBtn.removeEventListener('click', onCancel);
        overlay.removeEventListener('mousedown', onBackdrop);
    };

    const onOk = () => {
        cleanup();
        if (typeof onConfirm === 'function') onConfirm();
    };

    const onCancel = () => cleanup();

    const onBackdrop = (e) => {
        if (e.target === overlay) onCancel();
    };

    okBtn.addEventListener('click', onOk);
    cancelBtn.addEventListener('click', onCancel);
    overlay.addEventListener('mousedown', onBackdrop);
}

function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            showConfirm(form.dataset.confirm, () => {
                form.removeAttribute('data-confirm');
                form.submit();
            });
        });
    });
}

function setButtonLoading(btn, loading) {
    if (!btn) return;
    btn.classList.toggle('is-loading', loading);
    btn.disabled = loading;
}

function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    document.querySelectorAll('.error-message, .success-message').forEach(el => el.style.display = 'none');
}
function switchModal(closeId, openId) {
    closeModal(closeId);
    setTimeout(() => openModal(openId), 200);
}

document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('mousedown', (e) => {
        if (e.target === overlay) closeModal(overlay.id);
    });
});

function openCheckoutModal(id, name) {
    document.getElementById('checkoutServiceId').value = id;
    document.getElementById('checkoutServiceName').innerText = name;
    openModal('checkoutModal');
}

function handleCheckout(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    setButtonLoading(btn, true);
    const id = document.getElementById('checkoutServiceId').value;
    fetch('/checkout/' + id, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        if (res.status === 'success') {
            const succ = document.getElementById('checkoutSuccess');
            succ.innerText = res.message;
            succ.style.display = 'block';
            showToast(res.message, 'success');
            setTimeout(() => closeModal('checkoutModal'), 4000);
        } else {
            const err = document.getElementById('checkoutError');
            err.innerText = res.message;
            err.style.display = 'block';
            err.parentElement.classList.add('shake');
            showToast(res.message, 'error');
            setTimeout(() => err.parentElement.classList.remove('shake'), 400);
        }
    }).catch(() => showToast('Checkout gagal. Silakan coba lagi.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function handleLogin(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    setButtonLoading(btn, true);
    const fd = new FormData();
    fd.append('username', document.getElementById('loginUsername').value);
    fd.append('password', document.getElementById('loginPassword').value);
    fetch('/auth/login', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        if (res.status === 'success') {
            window.location.href = res.redirect;
        } else if (res.require_otp) {
            document.getElementById('otpEmail').value = res.email;
            document.getElementById('otpEmailDisplay').innerText = res.email;
            switchModal('loginModal', 'otpModal');
        } else {
            const err = document.getElementById('loginError');
            err.innerText = res.message;
            err.style.display = 'block';
            showToast(res.message, 'error');
        }
    }).catch(() => {
        const err = document.getElementById('loginError');
        err.innerText = 'Gagal memproses login. Silakan coba lagi.';
        err.style.display = 'block';
        showToast('Gagal memproses login. Silakan coba lagi.', 'error');
    }).finally(() => setButtonLoading(btn, false));
}

function handleRegister(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    setButtonLoading(btn, true);
    const fd = new FormData();
    fd.append('username', document.getElementById('registerUsername').value);
    fd.append('password', document.getElementById('registerPassword').value);
    fetch('/auth/register', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        if (res.status === 'success') {
            document.getElementById('otpEmail').value = res.email;
            document.getElementById('otpEmailDisplay').innerText = res.email;
            switchModal('registerModal', 'otpModal');
            showToast('Registrasi berhasil. Cek OTP di inbox simulasi.', 'success');
            setTimeout(() => window.open('/auth/mockInbox', '_blank'), 800);
        } else {
            const err = document.getElementById('registerError');
            err.innerText = res.message;
            err.style.display = 'block';
            showToast(res.message, 'error');
        }
    }).catch(() => {
        const err = document.getElementById('registerError');
        err.innerText = 'Gagal memproses registrasi. Silakan coba lagi.';
        err.style.display = 'block';
        showToast('Gagal memproses registrasi. Silakan coba lagi.', 'error');
    }).finally(() => setButtonLoading(btn, false));
}

function handleOTP(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button[type="submit"]');
    setButtonLoading(btn, true);
    const fd = new FormData();
    fd.append('email', document.getElementById('otpEmail').value);
    fd.append('otp_code', document.getElementById('otpCode').value);
    fetch('/auth/otp', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        if (res.status === 'success') {
            document.getElementById('otpSuccess').innerText = res.message;
            document.getElementById('otpSuccess').style.display = 'block';
            showToast(res.message, 'success');
            setTimeout(() => switchModal('otpModal', 'loginModal'), 2000);
        } else {
            document.getElementById('otpError').innerText = res.message;
            document.getElementById('otpError').style.display = 'block';
            showToast(res.message, 'error');
        }
    }).catch(() => showToast('Verifikasi OTP gagal. Silakan coba lagi.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function updateCartBadge(count) {
    document.querySelectorAll('.cart-badge, #sidebarCartBadge, #statCartCount').forEach(el => {
        el.innerText = count;
        el.style.display = count > 0 ? '' : 'none';
    });
}

function updateCheckoutBtn(count) {
    const btn = document.getElementById('cartCheckoutBtn');
    if (btn) btn.style.display = count > 0 ? '' : 'none';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function encodeRowData(obj) {
    return encodeURIComponent(JSON.stringify(obj));
}

function decodeRowData(str) {
    try { return JSON.parse(decodeURIComponent(str)); } catch { return null; }
}

function detailMetaRow(label, value) {
    return '<div class="modal-detail-row"><span>' + escapeHtml(label) + '</span><span>' + value + '</span></div>';
}

function renderDetailThumb(imageUrl) {
    if (imageUrl) {
        return '<img src="' + escapeHtml(imageUrl) + '" alt="" class="modal-detail-thumb">';
    }
    return '<div class="modal-detail-thumb-placeholder"><i data-lucide="box" style="width:32px;height:32px;"></i></div>';
}

function handleCartRowClick(event, el) {
    if (event.target.closest('button')) return;
    const item = decodeRowData(el.dataset.item);
    if (item) openCartItemModal(item);
}

function handleClientOrderRowClick(event, el) {
    if (event.target.closest('button')) return;
    const order = decodeRowData(el.dataset.order);
    if (order) openClientOrderModal(order);
}

function handleAdminOrderRowClick(event, el) {
    if (event.target.closest('button, select, form')) return;
    const order = decodeRowData(el.dataset.order);
    if (order) openAdminOrderModal(order);
}

function openCartItemModal(item) {
    document.getElementById('cartItemModalTitle').textContent = item.name;
    document.getElementById('cartItemModalSubtitle').textContent = item.category_name || '-';
    document.getElementById('cartItemModalBody').innerHTML =
        renderDetailThumb(item.image_url) +
        '<div class="modal-detail-meta">' +
        detailMetaRow('Kategori', escapeHtml(item.category_name || '-')) +
        detailMetaRow('Qty', String(item.quantity)) +
        detailMetaRow('Harga', escapeHtml(item.price_formatted)) +
        detailMetaRow('Tipe', escapeHtml(item.service_type === 'fixed' ? 'Harga Tetap' : 'Custom Request')) +
        (item.description ? detailMetaRow('Deskripsi', escapeHtml(item.description)) : '') +
        '</div>';

    document.getElementById('cartItemModalActions').innerHTML =
        '<button type="button" class="btn" onclick="checkoutCartItem(' + item.id + ', this)">Checkout Sekarang</button>' +
        '<button type="button" class="btn btn-outline" style="color:#ff6b6b;border-color:rgba(255,107,107,0.3);" onclick="removeFromCart(' + item.id + ', this); closeModal(\'cartItemModal\');">Hapus dari Keranjang</button>' +
        (item.slug ? '<a href="/product/' + escapeHtml(item.slug) + '" class="btn btn-outline">Lihat Produk</a>' : '');

    openModal('cartItemModal');
    if (typeof lucide !== 'undefined') lucide.createIcons({ nodes: [document.getElementById('cartItemModal')] });
}

function openClientOrderModal(order) {
    document.getElementById('clientOrderModalTitle').textContent = order.product_name;
    document.getElementById('clientOrderModalSubtitle').textContent = 'Pesanan #' + order.id;
    document.getElementById('clientOrderModalBody').innerHTML =
        renderDetailThumb(order.image_url) +
        '<div class="modal-detail-meta">' +
        detailMetaRow('ID Pesanan', '#' + order.id) +
        detailMetaRow('Kode Verifikasi', '<span style="font-family:var(--font-mono);">' + escapeHtml(order.verification_code) + '</span>') +
        detailMetaRow('Status', '<span class="tag">' + escapeHtml(order.order_status) + '</span>') +
        detailMetaRow('Harga', escapeHtml(order.price_formatted || '-')) +
        detailMetaRow('Tanggal', escapeHtml(order.created_at)) +
        '</div>';

    let actions = '';
    if (order.order_status === 'pending') {
        actions += '<button type="button" class="btn btn-outline" style="color:#ff6b6b;border-color:rgba(255,107,107,0.3);" onclick="cancelClientOrder(' + order.id + ', this)">Batalkan Pesanan</button>';
    }
    if (order.product_slug) {
        actions += '<a href="/product/' + escapeHtml(order.product_slug) + '" class="btn btn-outline">Lihat Produk</a>';
    }
    document.getElementById('clientOrderModalActions').innerHTML = actions;

    openModal('clientOrderModal');
    if (typeof lucide !== 'undefined') lucide.createIcons({ nodes: [document.getElementById('clientOrderModal')] });
}

function openAdminOrderModal(order) {
    document.getElementById('adminOrderModalTitle').textContent = order.product_name;
    document.getElementById('adminOrderModalSubtitle').textContent = 'Pesanan #' + order.id + ' · ' + (order.s_account_prefix || '') + '@scount.com';
    document.getElementById('adminOrderModalBody').innerHTML =
        renderDetailThumb(order.image_url) +
        '<div class="modal-detail-meta">' +
        detailMetaRow('ID Pesanan', '#' + order.id) +
        detailMetaRow('Pelanggan', escapeHtml((order.s_account_prefix || '') + '@scount.com')) +
        detailMetaRow('Kode Verifikasi', '<span style="font-family:var(--font-mono);">' + escapeHtml(order.verification_code) + '</span>') +
        detailMetaRow('Harga', escapeHtml(order.price_formatted || '-')) +
        detailMetaRow('Tanggal', escapeHtml(order.created_at)) +
        detailMetaRow('Status Saat Ini', '<span class="tag">' + escapeHtml(order.order_status) + '</span>') +
        '</div>' +
        '<div class="form-field" style="margin-top:12px;"><label>Ubah Status</label>' +
        '<select id="adminOrderStatusSelect" style="width:100%;padding:10px;background:var(--bg-color);border:1px solid var(--border-color);color:var(--text-main);border-radius:6px;">' +
        ['pending', 'processing', 'completed', 'cancelled'].map(st =>
            '<option value="' + st + '"' + (order.order_status === st ? ' selected' : '') + '>' + st + '</option>'
        ).join('') +
        '</select></div>';

    document.getElementById('adminOrderModalActions').innerHTML =
        '<button type="button" class="btn" onclick="saveAdminOrderStatus(' + order.id + ', this)">Simpan Status</button>' +
        '<div class="status-actions">' +
        '<button type="button" class="btn btn-outline" style="font-size:0.82rem;padding:6px 12px;" onclick="saveAdminOrderQuickStatus(' + order.id + ', \'processing\', this)">Proses</button>' +
        '<button type="button" class="btn btn-outline" style="font-size:0.82rem;padding:6px 12px;" onclick="saveAdminOrderQuickStatus(' + order.id + ', \'completed\', this)">Selesai</button>' +
        '<button type="button" class="btn btn-outline" style="font-size:0.82rem;padding:6px 12px;color:#ff6b6b;border-color:rgba(255,107,107,0.3);" onclick="saveAdminOrderQuickStatus(' + order.id + ', \'cancelled\', this)">Batalkan</button>' +
        '</div>';

    openModal('adminOrderModal');
    if (typeof lucide !== 'undefined') lucide.createIcons({ nodes: [document.getElementById('adminOrderModal')] });
}

function checkoutCartItem(itemId, btn) {
    setButtonLoading(btn, true);
    fetch('/cart/checkout-item/' + itemId, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        showToast(res.message, res.status === 'success' ? 'success' : 'error');
        if (res.status === 'success') {
            closeModal('cartItemModal');
            updateCartBadge(res.cart_count);
            updateCheckoutBtn(res.cart_count);
            refreshCart();
            refreshOrders();
        }
    }).catch(() => showToast('Checkout gagal. Silakan coba lagi.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function cancelClientOrder(orderId, btn) {
    showConfirm('Batalkan pesanan ini?', () => {
        setButtonLoading(btn, true);
        fetch('/dashboard/orders/cancel/' + orderId, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json()).then(res => {
            showToast(res.message, res.status === 'success' ? 'success' : 'error');
            if (res.status === 'success') {
                closeModal('clientOrderModal');
                refreshOrders();
            }
        }).catch(() => showToast('Gagal membatalkan pesanan.', 'error'))
        .finally(() => setButtonLoading(btn, false));
    });
}

function saveAdminOrderStatus(orderId, btn) {
    const status = document.getElementById('adminOrderStatusSelect')?.value;
    if (!status) return;
    updateAdminOrderStatus(orderId, status, btn);
}

function saveAdminOrderQuickStatus(orderId, status, btn) {
    const select = document.getElementById('adminOrderStatusSelect');
    if (select) select.value = status;
    updateAdminOrderStatus(orderId, status, btn);
}

function updateAdminOrderStatus(orderId, status, btn) {
    setButtonLoading(btn, true);
    const fd = new FormData();
    fd.append('order_status', status);
    fetch('/admin/orders/status/' + orderId, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        showToast(res.message, res.status === 'success' ? 'success' : 'error');
        if (res.status === 'success') {
            closeModal('adminOrderModal');
            refreshAdminOrders();
        }
    }).catch(() => showToast('Gagal memperbarui status.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function renderCartItems(items) {
    if (!items.length) {
        return '<p style="color:var(--text-muted);text-align:center;padding:24px;">Keranjang kosong.</p>';
    }

    return items.map(item => {
        const thumb = item.image_url
            ? '<img src="' + escapeHtml(item.image_url) + '" alt="">'
            : '<div class="cart-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--accent);"><i data-lucide="box" style="width:20px;"></i></div>';

        return '<div class="cart-row cart-row-clickable" id="cart-item-' + item.id + '" data-item="' + encodeRowData(item) + '" onclick="handleCartRowClick(event, this)">' +
            thumb +
            '<div class="cart-row-info"><h4>' + escapeHtml(item.name) + '</h4><p>' + escapeHtml(item.category_name || '-') + ' · Qty: ' + item.quantity + '</p></div>' +
            '<span class="cart-row-price">' + escapeHtml(item.price_formatted) + '</span>' +
            '<button class="btn btn-outline" style="padding:6px 10px;font-size:0.78rem;color:#ff6b6b;border-color:rgba(255,107,107,0.3);" onclick="event.stopPropagation(); removeFromCart(' + item.id + ', this)">Hapus</button>' +
            '</div>';
    }).join('');
}

function renderOrdersRows(orders, fullTable) {
    if (!orders.length) {
        const cols = fullTable ? 5 : 4;
        return '<tr><td colspan="' + cols + '" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada pesanan.</td></tr>';
    }

    return orders.map(order => {
        const dataAttr = ' data-order="' + encodeRowData(order) + '" onclick="handleClientOrderRowClick(event, this)" class="clickable-row"';
        if (fullTable) {
            return '<tr' + dataAttr + '><td style="font-family:var(--font-mono);">#' + order.id + '</td><td>' + escapeHtml(order.product_name) + '</td><td style="font-family:var(--font-mono);">' + escapeHtml(order.verification_code) + '</td><td><span class="tag">' + escapeHtml(order.order_status) + '</span></td><td style="font-size:0.82rem;color:var(--text-muted);">' + escapeHtml(order.created_at) + '</td></tr>';
        }
        return '<tr' + dataAttr + '><td>' + escapeHtml(order.product_name) + '</td><td style="font-family:var(--font-mono);font-size:0.82rem;">' + escapeHtml(order.verification_code) + '</td><td><span class="tag">' + escapeHtml(order.order_status) + '</span></td><td style="font-size:0.82rem;color:var(--text-muted);">' + escapeHtml(order.created_at) + '</td></tr>';
    }).join('');
}

function renderAdminOrdersRows(orders) {
    if (!orders.length) {
        return '<tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada pesanan</td></tr>';
    }

    return orders.map(order => {
        const dataAttr = ' data-order="' + encodeRowData(order) + '" onclick="handleAdminOrderRowClick(event, this)" class="clickable-row"';
        return '<tr' + dataAttr + '>' +
            '<td style="font-family:var(--font-mono);">#' + order.id + '</td>' +
            '<td>' + escapeHtml(order.s_account_prefix) + '@scount.com</td>' +
            '<td>' + escapeHtml(order.product_name) + '</td>' +
            '<td style="font-family:var(--font-mono);">' + escapeHtml(order.verification_code) + '</td>' +
            '<td><span class="tag">' + escapeHtml(order.order_status) + '</span></td>' +
            '<td style="font-size:0.78rem;color:var(--text-muted);">' + escapeHtml(order.created_at) + '</td>' +
            '<td><span style="font-size:0.78rem;color:var(--text-muted);">Klik baris untuk detail</span></td>' +
            '</tr>';
    }).join('');
}

function refreshAdminOrders() {
    const tbody = document.querySelector('#adminOrdersTable tbody');
    if (!tbody) return Promise.resolve();

    tbody.closest('.panel')?.classList.add('is-loading-block');
    return fetch('/admin/orders/list', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json())
    .then(res => {
        if (res.status !== 'success') return;
        tbody.innerHTML = renderAdminOrdersRows(res.orders);
    })
    .catch(() => showToast('Gagal memuat pesanan.', 'error'))
    .finally(() => tbody.closest('.panel')?.classList.remove('is-loading-block'));
}

function refreshCart() {
    const container = document.getElementById('cartContainer');
    if (container) container.classList.add('is-loading-block');

    return fetch('/cart/list', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json())
    .then(res => {
        if (res.status !== 'success') return;
        updateCartBadge(res.cart_count);
        updateCheckoutBtn(res.cart_count);
        if (container) {
            container.innerHTML = renderCartItems(res.items);
            if (typeof lucide !== 'undefined') lucide.createIcons({ nodes: [container] });
        }
    })
    .catch(() => showToast('Gagal memuat keranjang.', 'error'))
    .finally(() => {
        if (container) container.classList.remove('is-loading-block');
    });
}

function refreshOrders() {
    const overviewBody = document.querySelector('#overviewOrders tbody');
    const ordersBody = document.querySelector('#ordersTable tbody');
    if (!overviewBody && !ordersBody) return Promise.resolve();

    return fetch('/dashboard/orders', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json())
    .then(res => {
        if (res.status !== 'success') return;
        if (overviewBody) overviewBody.innerHTML = renderOrdersRows(res.recent, false);
        if (ordersBody) ordersBody.innerHTML = renderOrdersRows(res.orders, true);
        const statOrders = document.getElementById('statOrdersCount');
        if (statOrders) statOrders.innerText = res.orders.length;
    })
    .catch(() => showToast('Gagal memuat pesanan.', 'error'));
}

function addToCart(productId, btn) {
    setButtonLoading(btn, true);
    fetch('/cart/add/' + productId, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        if (res.status === 'success') {
            updateCartBadge(res.cart_count);
            updateCheckoutBtn(res.cart_count);
            showToast(res.message, 'success');
            refreshCart();
        } else {
            showToast(res.message || 'Gagal menambahkan ke keranjang.', 'error');
        }
    }).catch(() => showToast('Gagal menambahkan ke keranjang.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function removeFromCart(itemId, btn) {
    setButtonLoading(btn, true);
    fetch('/cart/remove/' + itemId, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        if (res.status === 'success') {
            updateCartBadge(res.cart_count);
            updateCheckoutBtn(res.cart_count);
            showToast(res.message, 'success');
            refreshCart();
        } else {
            showToast(res.message || 'Gagal menghapus item.', 'error');
        }
    }).catch(() => showToast('Gagal menghapus item.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function checkoutCart(btn) {
    setButtonLoading(btn, true);
    fetch('/cart/checkout', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json()).then(res => {
        showToast(res.message, res.status === 'success' ? 'success' : 'error');
        if (res.status === 'success') {
            updateCartBadge(0);
            updateCheckoutBtn(0);
            refreshCart();
            refreshOrders();
        }
    }).catch(() => showToast('Checkout gagal. Silakan coba lagi.', 'error'))
    .finally(() => setButtonLoading(btn, false));
}

function initHubFilter() {
    const nav = document.querySelector('.hub-quick-nav[data-hub-filter]');
    if (!nav) return;

    const blocks = document.querySelectorAll('.hub-block');

    const applyFilter = (hubId, activeBtn) => {
        nav.querySelectorAll('.hub-quick-link').forEach(b => b.classList.remove('active'));
        if (activeBtn) activeBtn.classList.add('active');

        blocks.forEach(block => {
            block.style.display = (!hubId || block.id === 'hub-' + hubId) ? '' : 'none';
        });
    };

    nav.querySelectorAll('.hub-quick-link').forEach(btn => {
        btn.addEventListener('click', () => applyFilter(btn.dataset.hub || '', btn));
    });

    const hash = window.location.hash.match(/^#hub-(\d+)$/);
    if (hash) {
        const btn = nav.querySelector('.hub-quick-link[data-hub="' + hash[1] + '"]');
        if (btn) {
            applyFilter(hash[1], btn);
            return;
        }
    }

    applyFilter('', nav.querySelector('.hub-quick-link[data-hub=""]'));
}

function bootUi() {
    initConfirmForms();
    initHubFilter();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootUi);
} else {
    bootUi();
}
