<?php
$currentUser = $_SESSION['user'] ?? ['nama' => 'Pengguna', 'role' => 'warga'];
$words = explode(' ', trim($currentUser['nama']));
$initials = strtoupper(substr($words[0] ?? 'P', 0, 1) . substr($words[1] ?? '', 0, 1));
?>
<div class="app-main">
    <header class="app-navbar d-flex align-items-center justify-content-between px-4 px-lg-5 no-print">
        <div class="d-flex align-items-center gap-3">
            <button id="sidebarToggle" type="button" class="btn btn-light d-lg-none">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div>
                <h1 class="h4 mb-0 font-black-title text-ns-primary"><?= htmlspecialchars($headerTitle ?? 'Overview') ?></h1>
                <small class="text-secondary d-none d-md-block"><?= htmlspecialchars($headerSubtitle ?? 'Pantau aktivitas bank sampah Anda hari ini.') ?></small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <?php if (($currentUser['role'] ?? '') === 'warga'): ?>
                <a href="<?= BASE_URL ?>/index.php?page=warga-request" class="btn btn-light rounded-circle position-relative p-2" title="Status Penjemputan">
                    <i class="bi bi-bell fs-5 text-secondary"></i>
                    <?php if (!empty($pendingCount) && $pendingCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    <?php endif; ?>
                </a>
                <div class="vr d-none d-sm-block" style="height: 28px;"></div>
            <?php endif; ?>

            <div class="d-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill border">
                <div class="rounded-circle bg-ns-primary text-white fw-bold d-flex align-items-center justify-content-center"
                     style="width: 38px; height: 38px; font-size: 0.85rem;">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <div class="d-none d-md-block text-end">
                    <div class="fw-bold text-dark small lh-sm"><?= htmlspecialchars($currentUser['nama']) ?></div>
                    <div class="text-ns-primary fw-semibold" style="font-size: 0.72rem;">
                        <?= htmlspecialchars(ucfirst($currentUser['role'])) ?> &bull; Puri Indah
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow-1 p-4 p-lg-5">