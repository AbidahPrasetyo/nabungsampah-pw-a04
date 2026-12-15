</main>
    </div>
</div>

<!-- Modal Popup Notifikasi Global (Flash Session & Validasi JS) -->
<div class="modal fade" id="globalPopupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg text-center p-4" style="border-radius: 1.75rem;">
            <div class="mb-3">
                <div id="popupModalIconWrap" class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success" style="width: 60px; height: 60px;">
                    <i id="popupModalIcon" class="bi bi-check-circle-fill fs-2"></i>
                </div>
            </div>
            <h5 id="popupModalTitle" class="font-black-title text-dark mb-2">Berhasil</h5>
            <p id="popupModalMessage" class="text-secondary small mb-4">Operasi berhasil dijalankan.</p>
            <button type="button" class="btn btn-ns-primary rounded-pill px-4 w-100" data-bs-dismiss="modal">Tutup</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.showPopupModal = function (title, message, type = 'success') {
    const modalEl = document.getElementById('globalPopupModal');
    if (!modalEl || typeof bootstrap === 'undefined') {
        alert(title + ': ' + message);
        return;
    }

    const iconWrap = document.getElementById('popupModalIconWrap');
    const iconEl = document.getElementById('popupModalIcon');
    const titleEl = document.getElementById('popupModalTitle');
    const msgEl = document.getElementById('popupModalMessage');

    titleEl.textContent = title;
    msgEl.textContent = message;

    if (type === 'danger' || type === 'error') {
        iconWrap.className = 'd-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger';
        iconEl.className = 'bi bi-exclamation-triangle-fill fs-2';
    } else {
        iconWrap.className = 'd-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success';
        iconEl.className = 'bi bi-check-circle-fill fs-2';
    }

    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalInstance.show();
};
</script>

<?php if (!empty($_SESSION['flash'])): ?>
    <?php
    $flashType = $_SESSION['flash']['type'] ?? 'success';
    $flashTitle = $_SESSION['flash']['title'] ?? 'Informasi';
    $flashMessage = $_SESSION['flash']['message'] ?? '';
    unset($_SESSION['flash']);
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        window.showPopupModal(
            <?= json_encode($flashTitle, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
            <?= json_encode($flashMessage, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
            <?= json_encode($flashType, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
        );
    });
    </script>
<?php endif; ?>

<script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/validation.js"></script>
</body>
</html>