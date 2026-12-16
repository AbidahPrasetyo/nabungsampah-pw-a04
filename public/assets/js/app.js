document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const appSidebar = document.getElementById('appSidebar');
    if (sidebarToggle && appSidebar) {
        sidebarToggle.addEventListener('click', function () {
            appSidebar.classList.toggle('show');
        });
    }

    const tabButtons = document.querySelectorAll('[data-auth-tab]');
    const tabPanels = document.querySelectorAll('[data-auth-panel]');

    function switchAuthTab(targetTab) {
        tabButtons.forEach((btn) => {
            btn.classList.toggle('active', btn.getAttribute('data-auth-tab') === targetTab);
        });
        tabPanels.forEach((panel) => {
            if (panel.getAttribute('data-auth-panel') === targetTab) {
                panel.classList.remove('d-none');
            } else {
                panel.classList.add('d-none');
            }
        });
    }

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            switchAuthTab(this.getAttribute('data-auth-tab'));
        });
    });

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const nama = document.getElementById('regNama').value.trim();
            const noHp = document.getElementById('regNoHp').value.trim();
            const alamat = document.getElementById('regAlamat').value.trim();
            const email = document.getElementById('regEmail').value.trim();
            const password = document.getElementById('regPassword').value.trim();

            if (!nama || !noHp || !alamat || !email || !password) {
                e.preventDefault();
                showPopupModal('Peringatan Validasi', 'Semua kolom pendaftaran wajib diisi!', 'danger');
                return;
            }

            if (!email.includes('@')) {
                e.preventDefault();
                showPopupModal('Format Email Salah', "Email harus mengandung simbol '@' yang valid!", 'danger');
            }
        });
    }

    const pickupForm = document.getElementById('pickupRequestForm');
    if (pickupForm) {
        pickupForm.addEventListener('submit', function (e) {
            const alamat = document.getElementById('alamatJemput').value.trim();
            const checkedJenis = document.querySelectorAll('input[name="jenis_sampah[]"]:checked');

            if (!alamat || checkedJenis.length === 0) {
                e.preventDefault();
                showPopupModal(
                    'Data Belum Lengkap',
                    'Alamat penjemputan dan minimal satu jenis sampah wajib diisi!',
                    'danger'
                );
            }
        });
    }

    const flashModalEl = document.getElementById('feedbackModal');
    if (flashModalEl && flashModalEl.dataset.autoshow === 'true') {
        const modal = new bootstrap.Modal(flashModalEl);
        modal.show();
    }

    // Kalkulator Multi-Item Sampah Real-Time (Pengelola & Kurir)
    const calcForm = document.querySelector('.waste-calculator-form');
    const itemsBody = document.getElementById('wasteItemsBody');
    const btnAddRow = document.getElementById('btnAddWasteRow');

    function formatRupiah(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
    }

    function recalculateWasteTable() {
        if (!calcForm || !itemsBody) return;

        const pickupFee = parseInt(calcForm.dataset.pickupFee || '0', 10);
        let totalBruto = 0;

        itemsBody.querySelectorAll('.waste-item-row').forEach((row) => {
            const jenisSelect = row.querySelector('.item-jenis');
            const kondisiSelect = row.querySelector('.item-kondisi');
            const beratInput = row.querySelector('.item-berat');
            const subtotalCell = row.querySelector('.item-subtotal');

            const selectedOpt = jenisSelect.options[jenisSelect.selectedIndex];
            const kondisi = kondisiSelect.value;
            const hargaSatuan = parseInt(selectedOpt.dataset[kondisi] || '0', 10);
            const berat = parseFloat(beratInput.value || '0');

            const subtotal = berat > 0 ? Math.round(berat * hargaSatuan) : 0;
            totalBruto += subtotal;
            subtotalCell.textContent = formatRupiah(subtotal);
        });

        const totalBersih = totalBruto > 0 ? (totalBruto + pickupFee) : 0;
        const brutoEl = document.getElementById('previewTotalBruto');
        const bersihEl = document.getElementById('previewTotalBersih');

        if (brutoEl) brutoEl.textContent = formatRupiah(totalBruto);
        if (bersihEl) bersihEl.textContent = formatRupiah(totalBersih);
    }

    if (calcForm && itemsBody) {
        itemsBody.addEventListener('input', recalculateWasteTable);
        itemsBody.addEventListener('change', recalculateWasteTable);

        itemsBody.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.btn-remove-row');
            if (!removeBtn) return;

            const rows = itemsBody.querySelectorAll('.waste-item-row');
            if (rows.length > 1) {
                removeBtn.closest('.waste-item-row').remove();
                recalculateWasteTable();
            } else {
                showPopupModal('Minimal Satu Baris', 'Minimal harus terdapat 1 rincian sampah pada formulir.', 'danger');
            }
        });

        if (btnAddRow) {
            btnAddRow.addEventListener('click', function () {
                const firstRow = itemsBody.querySelector('.waste-item-row');
                const newRow = firstRow.cloneNode(true);
                newRow.querySelector('.item-berat').value = '';
                newRow.querySelector('.item-subtotal').textContent = 'Rp 0';
                itemsBody.appendChild(newRow);
            });
        }
    }
});

function showPopupModal(title, message, type = 'success') {
    const modalEl = document.getElementById('feedbackModal');
    if (!modalEl) {
        alert(title + ': ' + message);
        return;
    }

    const iconWrap = document.getElementById('feedbackModalIcon');
    const titleEl = document.getElementById('feedbackModalTitle');
    const msgEl = document.getElementById('feedbackModalMessage');

    titleEl.textContent = title;
    msgEl.textContent = message;

    if (type === 'success') {
        iconWrap.className = 'mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success';
        iconWrap.innerHTML = '<i class="bi bi-check-lg fs-1"></i>';
    } else {
        iconWrap.className = 'mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger';
        iconWrap.innerHTML = '<i class="bi bi-exclamation-triangle-fill fs-2"></i>';
    }

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}