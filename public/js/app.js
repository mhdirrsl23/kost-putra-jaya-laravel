/* =========================================================
   Kost Putra Jaya - app.js (Laravel)
   ========================================================= */

let currentFilter = 'all';
let currentMaxPrice = 0;
let currentSearch = '';
let selectedRoomData = null;
let inventoryRowIndex = 0;

let validationType = '';
let currentApproveUrl = '';
let currentApproveMethod = 'POST';
let currentRejectUrl = '';
let currentRejectMethod = 'POST';
let currentRejectMessage = '';

/* ---------- UTIL ---------- */

function csrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

function getModal(id) {
    const el = document.getElementById(id);
    if (!el || typeof bootstrap === 'undefined') return null;
    return bootstrap.Modal.getOrCreateInstance(el);
}

function showCustomAlert(message, type = 'success') {
    const iconContainer = document.getElementById('alertIcon');
    const title = document.getElementById('alertTitle');
    const msg = document.getElementById('alertMessage');
    if (!iconContainer || !title || !msg) {
        window.alert(message);
        return;
    }

    let iconClass = 'bi-check-circle-fill alert-success-icon';
    if (type === 'error') iconClass = 'bi-x-circle-fill alert-danger-icon';
    if (type === 'warning') iconClass = 'bi-exclamation-triangle-fill alert-warning-icon';

    iconContainer.innerHTML = `<i class="bi ${iconClass}"></i>`;
    title.innerText = type === 'error' ? 'Gagal' : 'Berhasil';
    msg.innerText = message;

    getModal('alertModal')?.show();
}

function showCustomConfirm(message, onYes) {
    const msg = document.getElementById('confirmMessage');
    if (!msg) {
        if (window.confirm(message) && onYes) onYes();
        return;
    }

    msg.innerText = message;
    const modal = getModal('confirmModal');
    const btnYes = document.getElementById('btnConfirmYes');
    if (!modal || !btnYes) {
        if (window.confirm(message) && onYes) onYes();
        return;
    }

    const newBtnYes = btnYes.cloneNode(true);
    btnYes.parentNode.replaceChild(newBtnYes, btnYes);

    newBtnYes.addEventListener('click', () => {
        modal.hide();
        if (onYes) onYes();
    });

    modal.show();
}

function submitForm(url, method = 'POST', data = {}) {
    if (!url) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    form.style.display = 'none';

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = csrfToken();
    form.appendChild(csrf);

    if (method && method.toUpperCase() !== 'POST') {
        const spoof = document.createElement('input');
        spoof.type = 'hidden';
        spoof.name = '_method';
        spoof.value = method.toUpperCase();
        form.appendChild(spoof);
    }

    Object.entries(data).forEach(([key, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    });

    document.body.appendChild(form);
    form.submit();
}

function confirmDelete(url, message) {
    showCustomConfirm(message || 'Yakin ingin menghapus data ini?', () => submitForm(url, 'DELETE'));
}

function confirmPost(url, message) {
    showCustomConfirm(message || 'Lanjutkan aksi ini?', () => submitForm(url, 'POST'));
}

function errorMessageFrom(data) {
    if (data && data.errors) {
        const first = Object.values(data.errors)[0];
        if (Array.isArray(first) && first.length) return first[0];
    }
    return data && data.message ? data.message : 'Terjadi kesalahan pada server.';
}

function reloadAfterAlert(url) {
    const modalEl = document.getElementById('alertModal');
    if (!modalEl) {
        window.location.href = url;
        return;
    }
    modalEl.addEventListener('hidden.bs.modal', () => {
        window.location.href = url;
    }, { once: true });
}

/* ---------- SESSION / FLASH ---------- */

function initFlash() {
    const flash = document.getElementById('flash-data');
    if (!flash) return;

    const success = flash.dataset.success;
    const error = flash.dataset.error;
    const warning = flash.dataset.warning;
    const openLogin = flash.dataset.openLogin === '1';
    const openRegister = flash.dataset.openRegister === '1';

    if (success) showCustomAlert(success, 'success');
    else if (error) showCustomAlert(error, 'error');
    else if (warning) showCustomAlert(warning, 'warning');
    else if (openLogin) openLoginModal();
    else if (openRegister) openRegisterModal();
}

/* ---------- LOADING ---------- */

function hideSpinner() {
    const spinner = document.getElementById('loading-spinner');
    if (!spinner || spinner.style.display === 'none') return;
    spinner.style.opacity = '0';
    setTimeout(() => {
        spinner.style.display = 'none';
        spinner.style.visibility = 'hidden';
    }, 500);
}

/* ---------- KAMAR / LANDING ---------- */

function renderRooms() {
    const cards = document.querySelectorAll('.room-card-col');
    const noMsg = document.getElementById('no-rooms-msg');
    let count = 0;

    cards.forEach((card) => {
        const name = (card.dataset.name || '').toLowerCase();
        const type = (card.dataset.type || '').toLowerCase();
        const price = parseInt(card.dataset.price || '0', 10);

        const matchType = currentFilter === 'all' || (card.dataset.type || '') === currentFilter;
        const matchSearch = !currentSearch || name.includes(currentSearch) || type.includes(currentSearch);
        const matchPrice = currentMaxPrice === 0 || price <= currentMaxPrice;
        const visible = matchType && matchSearch && matchPrice;

        card.classList.toggle('is-hidden', !visible);
        if (visible) count++;
    });

    if (noMsg) noMsg.classList.toggle('d-none-custom', count !== 0);
}

function setFilter(type, btnElement) {
    currentFilter = type;
    const buttons = document.getElementById('filter-buttons');
    if (buttons) {
        for (const btn of buttons.children) {
            btn.className = 'btn btn-white text-primary-custom fw-bold px-4 py-2 rounded-0 border-start border-primary-custom';
        }
    }
    if (btnElement) {
        btnElement.className = 'btn btn-white text-primary-custom fw-bold px-4 py-2 rounded-0 active bg-primary-custom text-white';
    }
    renderRooms();
}

function handleHeroSearch(event) {
    if (event) event.preventDefault();
    const searchInput = document.getElementById('heroSearchInput');
    const priceInput = document.getElementById('heroPriceInput');
    currentSearch = searchInput ? searchInput.value.toLowerCase().trim() : '';
    currentMaxPrice = priceInput ? (parseInt(priceInput.value, 10) || 0) : 0;
    document.getElementById('kamar')?.scrollIntoView({ behavior: 'smooth' });
    renderRooms();
}

function switchInfoTab(tab, btn) {
    const parent = btn.parentElement;
    if (parent) {
        for (const b of parent.children) b.className = 'btn btn-terms-inactive';
    }
    btn.className = 'btn btn-terms-active';

    if (tab === 'announcement') {
        document.getElementById('info-announcement')?.classList.remove('d-none');
        document.getElementById('info-terms')?.classList.add('d-none');
    } else {
        document.getElementById('info-announcement')?.classList.add('d-none');
        document.getElementById('info-terms')?.classList.remove('d-none');
    }
}

function openModal(id) {
    const room = (window.roomsData || []).find((r) => String(r.id) === String(id));
    if (!room) {
        showCustomAlert('Data kamar tidak ditemukan.', 'error');
        return;
    }

    selectedRoomData = room;

    document.getElementById('modalRoomName').innerText = room.name;
    document.getElementById('modalRoomPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(room.price);
    document.getElementById('modalRoomType').innerText = room.type;
    document.getElementById('modalRoomFloor').innerText = room.floor;

    const img = document.getElementById('modalImg');
    img.src = room.img;
    img.onerror = function () { this.src = 'https://placehold.co/600x400?text=No+Image'; };

    const badge = document.getElementById('modalStatusBadge');
    badge.className = `badge rounded-pill ${room.status === 'kosong' ? 'bg-primary-custom' : 'bg-danger'}`;
    badge.innerText = room.status === 'kosong' ? 'Tersedia' : 'Terisi';

    const invContainer = document.getElementById('modalInventory');
    invContainer.innerHTML = '';
    const ul = document.createElement('ul');
    ul.className = 'list-group list-group-flush';
    (room.inventory || []).forEach((item) => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between bg-transparent px-0 py-2 border-bottom-dashed';

        const name = document.createElement('span');
        name.textContent = item.name;

        const cond = document.createElement('span');
        cond.className = 'fw-bold small ' + (String(item.cond).toLowerCase().includes('baik') ? 'text-success' : 'text-danger');
        cond.textContent = item.cond;

        li.appendChild(name);
        li.appendChild(cond);
        ul.appendChild(li);
    });
    invContainer.appendChild(ul);

    const btnBooking = document.getElementById('btnOpenBooking');
    if (room.status === 'terisi') {
        btnBooking.disabled = true;
        btnBooking.innerHTML = "<i class='bi bi-lock-fill me-2'></i> Kamar Sedang Terisi";
        btnBooking.classList.remove('btn-primary-custom');
        btnBooking.classList.add('btn-secondary');
    } else {
        btnBooking.disabled = false;
        btnBooking.innerHTML = 'Ajukan Sewa Kamar Ini';
        btnBooking.classList.add('btn-primary-custom');
        btnBooking.classList.remove('btn-secondary');
    }

    getModal('roomModal')?.show();
}

function openBookingForm() {
    getModal('roomModal')?.hide();

    if (selectedRoomData) {
        document.getElementById('bookingRoomId').value = selectedRoomData.id;
    }

    const prefill = window.bookingPrefill || null;
    document.getElementById('bookingName').value = prefill?.nama || '';
    document.getElementById('bookingPhone').value = prefill?.hp || '';
    document.getElementById('bookingOrigin').value = prefill?.asal || '';

    document.getElementById('bookingProof').value = '';
    getModal('bookingModal')?.show();
}

function updatePaymentProofLabel() {
    const method = document.getElementById('bookingPaymentMethod').value;
    const label = document.getElementById('paymentProofLabel');
    label.innerText = method === 'Tunai' ? 'Upload Foto Nota (Cap Basah Pemilik)' : 'Upload Bukti Transfer';
}

async function handleBookingSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);
    const btnSubmit = form.querySelector('button[type="submit"]');
    const originalText = btnSubmit.innerText;

    btnSubmit.innerText = 'Mengirim...';
    btnSubmit.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: formData,
        });

        const result = await response.json();

        if (response.ok && result.success) {
            getModal('bookingModal')?.hide();
            showCustomAlert(result.message || 'Booking berhasil dikirim!');
            form.reset();
            reloadAfterAlert(result.redirect || window.location.href);
        } else {
            showCustomAlert(errorMessageFrom(result), 'error');
        }
    } catch (error) {
        console.error(error);
        showCustomAlert('Terjadi kesalahan koneksi saat booking.', 'error');
    } finally {
        btnSubmit.innerText = originalText;
        btnSubmit.disabled = false;
    }
}

/* ---------- AUTH ---------- */

function openLoginModal() {
    document.getElementById('loginPassword').value = '';
    getModal('loginModal')?.show();
}

function openRegisterModal() {
    getModal('loginModal')?.hide();
    getModal('registerModal')?.show();
}

function switchToLoginModal() {
    getModal('registerModal')?.hide();
    getModal('loginModal')?.show();
}

async function handleLoginSubmit(event) {
    event.preventDefault();
    const form = event.target;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: new FormData(form),
        });

        const result = await response.json();

        if (response.ok && result.success) {
            window.location.href = result.redirect;
        } else {
            showCustomAlert(errorMessageFrom(result), 'error');
        }
    } catch (error) {
        console.error(error);
        showCustomAlert('Terjadi kesalahan server.', 'error');
    }
}

async function handleRegisterSubmit(event) {
    event.preventDefault();
    const form = event.target;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: new FormData(form),
        });

        const result = await response.json();

        if (response.ok && result.success) {
            showCustomAlert(result.message || 'Akun berhasil dibuat! Silakan login.');
            getModal('registerModal')?.hide();
            document.getElementById('loginUsername').value = document.getElementById('regKodeKamar').value;
            form.reset();
            getModal('loginModal')?.show();
        } else {
            showCustomAlert(errorMessageFrom(result), 'error');
        }
    } catch (error) {
        console.error(error);
        showCustomAlert('Terjadi kesalahan server saat registrasi.', 'error');
    }
}

function handleLogout() {
    showCustomConfirm('Apakah Anda yakin ingin keluar?', () => {
        document.getElementById('logout-form')?.submit();
    });
}

/* ---------- DASHBOARD TABS ---------- */

function switchDashboardTab(role, tabName, btn) {
    const context = document.getElementById(role + '-dashboard-page');
    if (!context) return;

    context.querySelectorAll('.dashboard-tab-pane').forEach((el) => el.classList.remove('active'));
    context.querySelectorAll('.dashboard-menu-item').forEach((el) => el.classList.remove('active'));

    document.getElementById('tab-' + role + '-' + tabName)?.classList.add('active');
    if (btn) btn.classList.add('active');

    const url = new URL(window.location.href);
    url.searchParams.set('tab', tabName);
    window.history.replaceState(null, '', url.toString());
}

/* ---------- ADMIN: KAMAR ---------- */

function openAddRoomModal() {
    const form = document.getElementById('roomForm');
    form.reset();
    document.getElementById('editRoomId').value = '';
    document.getElementById('inputRoomId').disabled = false;
    document.getElementById('roomFormTitle').innerText = 'Tambah Kamar';
    document.getElementById('roomMethod').value = 'POST';
    form.action = form.dataset.storeUrl;
    document.getElementById('inputRoomImage').value = '';

    document.getElementById('inventorySection').classList.remove('d-none');
    document.getElementById('inventoryInputs').innerHTML = '';
    inventoryRowIndex = 0;
    addInventoryRow();

    getModal('addRoomModal')?.show();
}

function openEditRoomModal(id) {
    const room = (window.adminRooms || []).find((r) => String(r.id) === String(id));
    if (!room) return;

    const form = document.getElementById('roomForm');
    document.getElementById('editRoomId').value = room.id;
    document.getElementById('inputRoomId').value = room.id;
    document.getElementById('inputRoomId').disabled = true;
    document.getElementById('inputRoomName').value = room.name;
    document.getElementById('inputRoomType').value = room.type;
    document.getElementById('inputRoomFloor').value = room.floor;
    document.getElementById('inputRoomPrice').value = room.price;
    document.getElementById('inputRoomStatus').value = room.status;
    document.getElementById('inputRoomImage').value = '';
    document.getElementById('roomFormTitle').innerText = 'Edit Kamar';
    document.getElementById('roomMethod').value = 'PUT';
    form.action = form.dataset.updateUrl.replace('__ID__', encodeURIComponent(room.id));

    const invContainer = document.getElementById('inventoryInputs');
    invContainer.innerHTML = '';
    inventoryRowIndex = 0;
    (room.inventory || []).forEach((item) => addInventoryRow(item.name, item.cond));

    document.getElementById('inventorySection').classList.remove('d-none');
    getModal('addRoomModal')?.show();
}

function addInventoryRow(name = '', cond = 'Baik') {
    const container = document.getElementById('inventoryInputs');
    if (!container) return;

    const row = document.createElement('div');
    row.className = 'row mb-2 align-items-center g-2 inventory-edit-row';
    const rowIndex = inventoryRowIndex++;

    const colName = document.createElement('div');
    colName.className = 'col-5';
    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'form-control form-control-sm bg-white';
    input.placeholder = 'Nama Barang';
    input.name = `inventory[${rowIndex}][nama_barang]`;
    input.value = name;
    colName.appendChild(input);

    const colCond = document.createElement('div');
    colCond.className = 'col-5';
    const select = document.createElement('select');
    select.className = 'form-select form-select-sm inv-cond-select';
    select.name = `inventory[${rowIndex}][kondisi]`;
    ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'].forEach((optionValue) => {
        const option = document.createElement('option');
        option.value = optionValue;
        option.textContent = optionValue;
        option.selected = optionValue === cond;
        select.appendChild(option);
    });
    colCond.appendChild(select);

    const colAction = document.createElement('div');
    colAction.className = 'col-2 text-center';
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'btn btn-sm btn-outline-danger';
    remove.innerHTML = '<i class="bi bi-trash"></i>';
    remove.addEventListener('click', () => row.remove());
    colAction.appendChild(remove);

    row.appendChild(colName);
    row.appendChild(colCond);
    row.appendChild(colAction);
    container.appendChild(row);
}

function handleSaveRoom(event) {
    // Form disubmit normal; action & method sudah diatur oleh openAddRoomModal/openEditRoomModal.
}

function deleteRoom(id) {
    const template = window.kamarDestroyUrl || '';
    const url = template.replace('__ID__', encodeURIComponent(id));
    showCustomConfirm('Yakin ingin menghapus kamar ini? Data tidak bisa dikembalikan.', () => {
        submitForm(url, 'DELETE');
    });
}

/* ---------- ADMIN: PROOF / VALIDASI ---------- */

function openProofModal(button) {
    const data = button.dataset;

    validationType = data.proofType || '';
    currentApproveUrl = data.approveUrl || '';
    currentApproveMethod = data.approveMethod || 'POST';
    currentRejectUrl = data.rejectUrl || '';
    currentRejectMethod = data.rejectMethod || 'POST';
    currentRejectMessage = data.rejectMessage || 'Apakah Anda yakin ingin menolak ini?';

    document.getElementById('proofModalTitle').innerText = data.title || 'Validasi Pembayaran';

    const img = document.getElementById('proofImage');
    img.src = data.image || 'https://placehold.co/400x600?text=Foto+Tidak+Ditemukan';
    img.onerror = function () { this.src = 'https://placehold.co/400x600?text=Foto+Tidak+Ditemukan'; };

    const btnApprove = document.getElementById('btnApprove');
    const btnReject = document.getElementById('btnReject');

    if (data.viewOnly === '1' || !currentApproveUrl) {
        btnApprove.style.display = 'none';
        btnReject.style.display = 'none';
    } else {
        btnApprove.style.display = 'inline-block';
        btnReject.style.display = 'inline-block';
    }

    btnApprove.onclick = function () { approveItem(); };
    btnReject.onclick = function () { rejectItem(); };

    getModal('proofModal')?.show();
}

function approveItem() {
    getModal('proofModal')?.hide();
    if (!currentApproveUrl) return;
    submitForm(currentApproveUrl, currentApproveMethod);
}

function rejectItem(button) {
    getModal('proofModal')?.hide();

    if (button && button.dataset && button.dataset.rejectUrl) {
        currentRejectUrl = button.dataset.rejectUrl;
        currentRejectMethod = button.dataset.rejectMethod || 'DELETE';
        currentRejectMessage = button.dataset.rejectMessage || 'Apakah Anda yakin?';
    }

    if (!currentRejectUrl) return;

    showCustomConfirm(currentRejectMessage, () => {
        submitForm(currentRejectUrl, currentRejectMethod);
    });
}

/* ---------- ADMIN: PENGUMUMAN ---------- */

function openAddAnnouncementModal() {
    document.getElementById('annTitle').value = '';
    document.getElementById('annContent').value = '';
    document.getElementById('annAuthor').value = 'Admin';
    getModal('addAnnouncementModal')?.show();
}

/* ---------- TENANT ---------- */

function openComplaintModal() {
    document.getElementById('complaintDesc').value = '';
    document.getElementById('complaintProof').value = '';
    getModal('complaintModal')?.show();
}

function openPayBillModal(button) {
    const data = button.dataset;
    const form = document.getElementById('payBillForm');

    form.action = data.payUrl;
    document.getElementById('payBillMonth').value = data.billMonth || '';
    document.getElementById('payBillAmount').value = data.billAmount || '';
    document.getElementById('tenantPayProof').value = '';

    getModal('payBillModal')?.show();
}

/* ---------- INIT ---------- */

function initApp() {
    hideSpinner();
    setTimeout(hideSpinner, 5000);

    initFlash();

    const cards = document.querySelectorAll('.room-card');
    cards.forEach((card, index) => {
        const col = card.closest('.room-card-col');
        if (col) {
            col.classList.add('fade-in-up');
            col.style.animationDelay = `${index * 0.1}s`;
        }
    });

    const heroSearch = document.getElementById('heroSearchInput');
    const heroPrice = document.getElementById('heroPriceInput');
    if (heroSearch) {
        heroSearch.addEventListener('input', () => {
            currentSearch = heroSearch.value.toLowerCase().trim();
            renderRooms();
        });
    }
    if (heroPrice) {
        heroPrice.addEventListener('input', () => {
            currentMaxPrice = parseInt(heroPrice.value, 10) || 0;
            renderRooms();
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
