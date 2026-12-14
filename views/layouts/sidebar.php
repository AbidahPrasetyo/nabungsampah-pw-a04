<?php $activeMenu = $activeMenu ?? 'dashboard'; ?>
<aside id="appSidebar" class="app-sidebar no-print">
    <!-- Logo Brand -->
    <div class="d-flex align-items-center px-4" style="height: 84px;">
        <div class="bg-ns-primary-soft p-2 rounded-3 me-3">
            <i class="bi bi-recycle fs-3 text-ns-primary"></i>
        </div>
        <span class="fs-4 font-black-title text-ns-primary">NabungSampah</span>
    </div>

    <!-- Menu Utama Warga -->
    <nav class="flex-grow-1 px-3 py-3 d-flex flex-column gap-2">
        <small class="px-3 text-uppercase fw-bold text-secondary" style="font-size: 0.72rem; letter-spacing: 0.06em;">
            Menu Utama
        </small>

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
    </nav>

    <!-- Footer Sidebar -->
    <div class="p-3 border-top">
        <a href="<?= BASE_URL ?>/index.php?page=logout"
           class="nav-link-bento text-danger">
            <i class="bi bi-box-arrow-left fs-5"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>