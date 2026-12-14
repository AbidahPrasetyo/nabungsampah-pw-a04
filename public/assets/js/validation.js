document.addEventListener('DOMContentLoaded', function () {
    function formatIdr(value) {
        const num = Number(value) || 0;
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    }

    function triggerWireframeModal(title, message, type = 'danger') {
        if (typeof window.showPopupModal === 'function') {
            window.showPopupModal(title, message, type);
            return;
        }
        alert(title + ': ' + message);
    }

    document.querySelectorAll('.admin-user-form').forEach((form) => {
        form.addEventListener('submit', function (e) {
            const nama = (form.querySelector('[name="nama"]')?.value || '').trim();
            const email = (form.querySelector('[name="email"]')?.value || '').trim();
            const noHp = (form.querySelector('[name="no_hp"]')?.value || '').trim();
            const alamat = (form.querySelector('[name="alamat"]')?.value || '').trim();
            const passInput = form.querySelector('[name="password"]');
            const isRequiredPass = passInput && passInput.hasAttribute('required');
            const password = (passInput?.value || '').trim();

            if (!nama || !email || !noHp || !alamat || (isRequiredPass && !password)) {
                e.preventDefault();
                triggerWireframeModal('Kolom Wajib Diisi', 'Seluruh kolom data pengguna wajib dilengkapi sebelum menyimpan.', 'danger');
                return;
            }

            if (!email.includes('@')) {
                e.preventDefault();
                triggerWireframeModal('Format Email Salah', "Alamat email harus mengandung simbol '@' yang valid.", 'danger');
            }
        });
    });

    document.querySelectorAll('.admin-tariff-form').forEach((form) => {
        const priceInput = form.querySelector('.tariff-price-input');
        const previewEl = form.querySelector('.tariff-price-preview');

        if (priceInput && previewEl) {
            priceInput.addEventListener('input', function () {
                const val = parseInt(this.value || '0', 10);
                previewEl.textContent = 'Preview: ' + formatIdr(Math.max(0, val)) + ' / Kg';
            });
        }

        form.addEventListener('submit', function (e) {
            const harga = parseInt(priceInput?.value || '0', 10);
            if (isNaN(harga) || harga <= 0) {
                e.preventDefault();
                triggerWireframeModal('Nominal Tarif Tidak Valid', 'Tarif sampah per Kg harus lebih besar dari Rp 0.', 'danger');
            }
        });
    });

    const roleFilter = document.getElementById('adminRoleFilter');
    const usersTable = document.getElementById('adminUsersTable');

    if (roleFilter && usersTable) {
        roleFilter.addEventListener('change', function () {
            const selectedRole = this.value;
            usersTable.querySelectorAll('tbody tr[data-user-role]').forEach((row) => {
                const rowRole = row.getAttribute('data-user-role');
                row.style.display = (selectedRole === 'all' || rowRole === selectedRole) ? '' : 'none';
            });
        });
    }
});