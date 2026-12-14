<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="bento-banner p-4 p-md-5 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="position-relative" style="z-index: 2;">
            <h2 class="h3 font-black-title mb-2">Halo, <?= htmlspecialchars($user['nama']) ?>! 🚚</h2>
            <p class="mb-0 text-white-50">
                Terdapat <span class="badge bg-white bg-opacity-25 text-white fw-bold"><?= count($pendingTasks) ?> tugas penjemputan</span> berstatus <strong>Menunggu</strong> di Komplek Perumahan Puri Indah.
            </p>
        </div>
        <div class="position-relative text-md-end" style="z-index: 2;">
            <span class="badge rounded-pill bg-white text-ns-primary px-4 py-2 fw-bold">
                Tarif Jemput Flat: Rp2.000
            </span>
        </div>
        <i class="bi bi-truck bento-banner-watermark"></i>
    </div>

    <div class="bento-card overflow-hidden mb-4">
        <div class="p-4 border-bottom">
            <h3 class="h5 font-black-title text-ns-primary mb-1">Tugas Penjemputan Menunggu</h3>
            <p class="text-secondary small mb-0">Pilih tugas untuk melihat alamat penjemputan warga dan mendata sampah secara real-time.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal Request</th>
                        <th>Nama &amp; Kontak Warga</th>
                        <th>Alamat Penjemputan</th>
                        <th>Catatan Sampah</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pendingTasks)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Tidak ada tugas penjemputan yang menunggu saat ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pendingTasks as $task): ?>
                            <tr>
                                <td class="fw-bold">#<?= (int)$task['id_request'] ?></td>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($task['tgl_request'])) ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($task['nama_warga']) ?></div>
                                    <div class="small text-secondary"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($task['no_hp_warga']) ?></div>
                                </td>
                                <td class="fw-medium"><?= htmlspecialchars($task['alamat_jemput']) ?></td>
                                <td class="small text-secondary"><?= htmlspecialchars($task['catatan'] ?? '-') ?></td>
                                <td>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                                        Menunggu
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= BASE_URL ?>/index.php?page=kurir-input&id=<?= (int)$task['id_request'] ?>"
                                       class="btn btn-ns-primary rounded-pill px-4 py-2 btn-sm">
                                        <i class="bi bi-clipboard-check me-1"></i> Jemput &amp; Input
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="p-4 border-bottom">
            <h3 class="h5 font-black-title text-ns-primary mb-1">Riwayat Tugas Selesai Anda</h3>
            <p class="text-secondary small mb-0">Daftar penjemputan yang telah selesai didata dan dipotong tarif Rp2.000.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Warga</th>
                        <th>Alamat Jemput</th>
                        <th class="text-end">Total Harga</th>
                        <th class="text-end">Potongan</th>
                        <th class="text-end">Total Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($completedTasks)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada riwayat penjemputan selesai.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($completedTasks as $done): ?>
                            <tr>
                                <td class="fw-bold">#<?= (int)$done['id_request'] ?></td>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($done['tgl_request'])) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($done['nama_warga']) ?></td>
                                <td class="small text-secondary"><?= htmlspecialchars($done['alamat_jemput']) ?></td>
                                <td class="text-end">Rp <?= number_format((int)($done['total_harga'] ?? 0), 0, ',', '.') ?></td>
                                <td class="text-end text-danger">-Rp <?= number_format((int)($done['potongan_jemput'] ?? 2000), 0, ',', '.') ?></td>
                                <td class="text-end font-black-title text-ns-primary">
                                    Rp <?= number_format((int)($done['total_bersih'] ?? 0), 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>