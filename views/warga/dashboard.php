<?php
/**
 * @var array $user
 * @var array $summary
 * @var array $tariffs
 * @var array $recentItems
 */
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <!-- Welcome Banner -->
    <div class="bento-banner p-4 p-md-5 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
        <div class="position-relative" style="z-index: 2;">
            <h2 class="h2 font-black-title mb-2">
                Halo, <?= htmlspecialchars(explode(' ', $user['nama'])[0]) ?>! 👋
            </h2>
            <p class="mb-0 text-white-50" style="max-width: 540px;">
                Terima kasih telah berkontribusi menjaga kebersihan Komplek Puri Indah.
                <?php if ($summary['pending_count'] > 0): ?>
                    Anda memiliki <span class="badge bg-white bg-opacity-25 text-white fw-bold"><?= $summary['pending_count'] ?> request penjemputan</span> yang sedang menunggu kurir.
                <?php else: ?>
                    Belum ada request penjemputan aktif saat ini.
                <?php endif; ?>
            </p>
        </div>
        <div class="position-relative" style="z-index: 2;">
            <a href="<?= BASE_URL ?>/index.php?page=warga-request"
               class="btn btn-light text-ns-primary fw-bold rounded-pill px-4 py-3 shadow-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill fs-5"></i>
                <span>Request Baru</span>
            </a>
        </div>
        <i class="bi bi-recycle bento-banner-watermark"></i>
    </div>

    <!-- Bento Box: 3 Kartu Statistik -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Total Saldo -->
        <div class="col-12 col-md-4">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="bg-ns-primary-soft text-ns-primary p-3 rounded-4">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                        <i class="bi bi-graph-up-arrow me-1"></i> +Rp<?= number_format($summary['saldo_bulan_ini'], 0, ',', '.') ?> bln ini
                    </span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Saldo Terkumpul</div>
                    <div class="h2 font-black-title text-dark mb-0">
                        Rp <?= number_format($summary['total_saldo'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Sampah Bersih -->
        <div class="col-12 col-md-4">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="bg-primary-subtle text-primary p-3 rounded-4">
                        <i class="bi bi-stars fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">Tarif Tinggi</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Sampah Bersih</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h2 font-black-title text-dark mb-0"><?= number_format($summary['berat_bersih'], 1, '.', '') ?></span>
                        <span class="fw-bold text-secondary">Kg</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Sampah Kotor -->
        <div class="col-12 col-md-4">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-4">
                        <i class="bi bi-trash3 fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">Belum Dipilah</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Sampah Kotor</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h2 font-black-title text-dark mb-0"><?= number_format($summary['berat_kotor'], 1, '.', '') ?></span>
                        <span class="fw-bold text-secondary">Kg</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bento Box: Informasi Kategori & Tarif Sampah (3 Jenis Wajib) -->
    <div class="bento-card overflow-hidden mb-4">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h3 class="h5 font-black-title text-ns-primary mb-1">Informasi Kategori &amp; Tarif Sampah</h3>
                <p class="text-secondary small mb-0">Pendataan dibatasi pada 3 jenis sampah daur ulang dengan tarif berbeda untuk kondisi Bersih &amp; Kotor.</p>
            </div>
            <span class="badge rounded-pill bg-ns-primary-soft text-ns-primary px-3 py-2">Ongkos Jemput Flat: Rp2.000</span>
        </div>
        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>Jenis Sampah</th>
                        <th>Keterangan</th>
                        <th class="text-end">Tarif Sampah Bersih (/Kg)</th>
                        <th class="text-end">Tarif Sampah Kotor (/Kg)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tariffs as $t): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($t['nama_jenis']) ?></td>
                            <td class="text-secondary small"><?= htmlspecialchars($t['deskripsi'] ?? '-') ?></td>
                            <td class="text-end fw-bold text-primary">
                                Rp <?= number_format((int)$t['harga_bersih'], 0, ',', '.') ?>
                            </td>
                            <td class="text-end fw-bold text-warning-emphasis">
                                Rp <?= number_format((int)$t['harga_kotor'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bento Box: Tabel Riwayat & Laporan Setoran Terbaru -->
    <div class="bento-card overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h3 class="h5 font-black-title text-ns-primary mb-1">Riwayat &amp; Laporan Setoran</h3>
                <p class="text-secondary small mb-0">Daftar setoran sampah terakhir (Setor Langsung maupun Penjemputan).</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?page=warga-cetak-pdf" target="_blank"
               class="btn btn-ns-outline rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 align-self-start">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                <span>Ekspor PDF</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jenis Sampah</th>
                        <th>Kondisi</th>
                        <th>Berat (Kg)</th>
                        <th class="text-end">Total Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentItems)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada data setoran sampah.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentItems as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= date('d M Y', strtotime($item['tgl_setor'])) ?></td>
                                <td>
                                    <?php if ($item['metode'] === 'Penjemputan'): ?>
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">
                                            <i class="bi bi-truck me-1"></i> Penjemputan (-2k)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                            <i class="bi bi-shop me-1"></i> Setor Langsung
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-medium"><?= htmlspecialchars($item['nama_jenis']) ?></td>
                                <td>
                                    <?php if ($item['kondisi'] === 'bersih'): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Bersih</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Kotor</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= number_format((float)$item['berat'], 1, '.', '') ?></td>
                                <td class="text-end font-black-title text-ns-primary">
                                    Rp <?= number_format((int)$item['total_bersih'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="p-3 bg-light text-center border-top">
            <a href="<?= BASE_URL ?>/index.php?page=warga-riwayat" class="fw-bold text-ns-primary text-decoration-none small">
                Lihat Semua Riwayat Setoran &rarr;
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>