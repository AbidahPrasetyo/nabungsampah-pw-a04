<?php
$activeMenu = $activeMenu ?? 'dashboard';
$userRole   = $_SESSION['user']['role'] ?? 'warga';
?>
<aside id="appSidebar" class="app-sidebar no-print">
    <div class="d-flex align-items-center px-4" style="height: 84px;">
        <div class="bg-ns-primary-soft p-2 rounded-3 me-3">
            <i class="bi bi-recycle fs-3 text-ns-primary"></i>
        </div>
        <span class="fs-4 font-black-title text-ns-primary">NabungSampah</span>
    </div>

    <nav class="flex-grow-1 px-3 py-3 d-flex flex-column gap-2">
        <small class="px-3 text-uppercase fw-bold text-secondary" style="font-size: 0.72rem; letter-spacing: 0.06em;">
            Menu <?= htmlspecialchars(ucfirst($userRole)) ?>
        </small>

        <?php if ($userRole === 'warga'): ?>
            <a href="<?= BASE_URL ?>/index.php?page=warga-dashboard"
               class="nav-link-bento <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill fs-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=warga-request"
               class="nav-link-bento <?= $activeMenu === 'request' ? 'active' : '' ?>">
                <i class="bi bi-truck fs-5"></i>
                <span>Request Penjemputan</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=warga-riwayat"
               class="nav-link-bento <?= $activeMenu === 'riwayat' ? 'active' : '' ?>">
                <i class="bi bi-clock-history fs-5"></i>
                <span>Riwayat Setoran</span>
            </a>
        <?php elseif ($userRole === 'pengelola'): ?>
            <a href="<?= BASE_URL ?>/index.php?page=pengelola-dashboard"
               class="nav-link-bento <?= $activeMenu === 'pengelola-dashboard' ? 'active' : '' ?>">
                <i class="bi bi-box-seam-fill fs-5"></i>
                <span>Setor Langsung</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=pengelola-riwayat"
               class="nav-link-bento <?= $activeMenu === 'pengelola-riwayat' ? 'active' : '' ?>">
                <i class="bi bi-clock-history fs-5"></i>
                <span>Riwayat Setoran</span>
            </a>
        <?php elseif ($userRole === 'kurir'): ?>
            <a href="<?= BASE_URL ?>/index.php?page=kurir-dashboard"
               class="nav-link-bento <?= $activeMenu === 'kurir-dashboard' ? 'active' : '' ?>">
                <i class="bi bi-truck fs-5"></i>
                <span>Tugas Penjemputan</span>
            </a>
        <?php elseif ($userRole === 'admin'): ?>
            <a href="<?= BASE_URL ?>/index.php?page=admin-dashboard"
               class="nav-link-bento <?= $activeMenu === 'admin-users' ? 'active' : '' ?>">
                <i class="bi bi-people-fill fs-5"></i>
                <span>Kelola Data Pengguna</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?page=admin-tarif-monitoring"
               class="nav-link-bento <?= $activeMenu === 'admin-tarif-monitoring' ? 'active' : '' ?>">
                <i class="bi bi-tags-fill fs-5"></i>
                <span>Tarif &amp; Monitoring</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="p-3 border-top">
        <a href="<?= BASE_URL ?>/index.php?page=logout"
           class="nav-link-bento text-danger">
            <i class="bi bi-box-arrow-left fs-5"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>