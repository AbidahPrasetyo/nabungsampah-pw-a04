
<?php
/** @var string $activeTab */
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$activeTab = $activeTab ?? 'login';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &amp; Daftar - NabungSampah Puri Indah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/public/assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-5 px-3">

<div class="container" style="max-width: 520px;">
    <!-- Header Logo -->
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-ns-primary text-white rounded-4 p-3 mb-3 shadow">
            <i class="bi bi-recycle fs-1"></i>
        </div>
        <h1 class="h3 font-black-title text-ns-primary mb-1">NabungSampah</h1>
        <p class="text-secondary small mb-0">Sistem Pemetaan &amp; Penjemputan Bank Sampah Puri Indah</p>
    </div>

    <!-- Card Utama -->
    <div class="bento-card p-4 p-md-5">
        <!-- Switcher Tab Masuk / Daftar Baru -->
        <div class="bg-light p-1 rounded-pill d-grid mb-4" style="grid-template-columns: 1fr 1fr;">
            <button type="button"
                    class="auth-tab-btn <?= $activeTab === 'login' ? 'active' : '' ?>"
                    data-auth-tab="login">
                Masuk (Login)
            </button>
            <button type="button"
                    class="auth-tab-btn <?= $activeTab === 'register' ? 'active' : '' ?>"
                    data-auth-tab="register">
                Daftar Baru
            </button>
        </div>

        <!-- PANEL 1: FORM LOGIN -->
        <div data-auth-panel="login" class="<?= $activeTab === 'login' ? '' : 'd-none' ?>">
            <form action="<?= BASE_URL ?>/index.php?page=login" method="POST">
                <div class="mb-3">
                    <label for="loginEmail" class="form-label fw-bold small text-secondary">Alamat Email</label>
                    <input type="email" class="form-control form-control-lg rounded-4 fs-6"
                           id="loginEmail" name="email" placeholder="contoh: abidah@puriindah.id" required>
                </div>

                <div class="mb-4">
                    <label for="loginPassword" class="form-label fw-bold small text-secondary">Password</label>
                    <input type="password" class="form-control form-control-lg rounded-4 fs-6"
                           id="loginPassword" name="password" placeholder="Masukkan password Anda" required>
                </div>

                <button type="submit" class="btn btn-ns-primary btn-lg w-100 rounded-pill fs-6 py-3 shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
                </button>
            </form>

            <div class="mt-4 p-3 rounded-4 bg-light small text-secondary">
                <div class="fw-bold text-ns-primary mb-1">Akun Demo Pengujian (Password: <code>123456</code>):</div>
                <div>&bull; Warga: <code>abidah@puriindah.id</code></div>
                <div>&bull; Pengelola: <code>pengelola@puriindah.id</code></div>
                <div>&bull; Kurir: <code>kurir@puriindah.id</code></div>
                <div>&bull; Admin: <code>admin@puriindah.id</code></div>
            </div>
        </div>

        <!-- PANEL 2: FORM REGISTRASI WARGA -->
        <div data-auth-panel="register" class="<?= $activeTab === 'register' ? '' : 'd-none' ?>">
            <form id="registerForm" action="<?= BASE_URL ?>/index.php?page=register" method="POST" novalidate>
                <div class="mb-3">
                    <label for="regNama" class="form-label fw-bold small text-secondary">Nama Lengkap Warga</label>
                    <input type="text" class="form-control rounded-4 py-2"
                           id="regNama" name="nama" placeholder="Masukkan nama lengkap">
                </div>

                <div class="mb-3">
                    <label for="regNoHp" class="form-label fw-bold small text-secondary">Nomor HP / WhatsApp</label>
                    <input type="text" class="form-control rounded-4 py-2"
                           id="regNoHp" name="no_hp" placeholder="0812xxxxxxxx">
                </div>

                <div class="mb-3">
                    <label for="regAlamat" class="form-label fw-bold small text-secondary">Alamat Blok Komplek Puri Indah</label>
                    <textarea class="form-control rounded-4" id="regAlamat" name="alamat" rows="2"
                              placeholder="Contoh: Komplek Perumahan Puri Indah Blok B-12"></textarea>
                </div>

                <div class="mb-3">
                    <label for="regEmail" class="form-label fw-bold small text-secondary">Email</label>
                    <input type="email" class="form-control rounded-4 py-2"
                           id="regEmail" name="email" placeholder="nama@email.com">
                </div>

                <div class="mb-4">
                    <label for="regPassword" class="form-label fw-bold small text-secondary">Password</label>
                    <input type="password" class="form-control rounded-4 py-2"
                           id="regPassword" name="password" placeholder="Buat password akun">
                </div>

                <button type="submit" class="btn btn-ns-primary btn-lg w-100 rounded-pill fs-6 py-3 shadow-sm">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pop-up Notifikasi -->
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>
</body>
</html>