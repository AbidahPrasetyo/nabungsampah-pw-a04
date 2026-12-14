</main>

    <footer class="px-4 px-lg-5 py-3 text-center text-secondary small border-top bg-white no-print">
        &copy; <?= date('Y') ?> <strong>NabungSampah</strong> &mdash; Sistem Pemetaan &amp; Penjemputan Bank Sampah Komplek Perumahan Puri Indah (Kelompok 4 - D4 MI 2025A)
    </footer>
</div> <!-- Tutup .app-main -->
</div> <!-- Tutup .app-wrapper -->

<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!-- Modal Pop-up Notifikasi Berhasil/Gagal (Sesuai Wireframe Halaman 16) -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true"
     data-autoshow="<?= $flash ? 'true' : 'false' ?>">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <div class="modal-body text-center p-4">
                <div id="feedbackModalIcon"
                     class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle <?= ($flash['type'] ?? 'success') === 'success' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>"
                     style="width: 68px; height: 68px;">
                    <i class="bi <?= ($flash['type'] ?? 'success') === 'success' ? 'bi-check-lg fs-1' : 'bi-exclamation-triangle-fill fs-2' ?>"></i>
                </div>
                <h5 id="feedbackModalTitle" class="font-black-title text-dark mb-2">
                    <?= htmlspecialchars($flash['title'] ?? 'Informasi') ?>
                </h5>
                <p id="feedbackModalMessage" class="text-secondary small mb-4">
                    <?= htmlspecialchars($flash['message'] ?? '') ?>
                </p>
                <button type="button" class="btn btn-ns-primary w-100 rounded-pill py-2" data-bs-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom App JS -->
<script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>
</body>
</html>