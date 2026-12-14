document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle Sidebar di Layar Mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const appSidebar = document.getElementById('appSidebar');
    if (sidebarToggle && appSidebar) {
        sidebarToggle.addEventListener('click', function () {
            appSidebar.classList.toggle('show');
        });
    }

    // 2. Kontrol Tab Login & Daftar Baru pada Halaman Auth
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

    // 3. Validasi Sisi Klien Form Registrasi (Cek kolom kosong & simbol '@')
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

    // 4. Validasi Sisi Klien Form Request Penjemputan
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

    // 5. Otomatis Tampilkan Modal Pop-up Flash Message dari PHP Session
    const flashModalEl = document.getElementById('feedbackModal');
    if (flashModalEl && flashModalEl.dataset.autoshow === 'true') {
        const modal = new bootstrap.Modal(flashModalEl);
        modal.show();
    }
});

// Fungsi Helper Pop-up Berhasil/Gagal Sesuai Wireframe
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