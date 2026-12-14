<?php
/**
 * @var array $summary
 * @var array $deposits
 */
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="bento-card overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h3 class="h5 font-black-title text-ns-primary mb-1">Laporan Lengkap Setoran Sampah</h3>
                <p class="text-secondary small mb-0">
                    Total Saldo Terkumpul: <strong class="text-ns-primary">Rp <?= number_format($summary['total_saldo'], 0, ',', '.') ?></strong>
                </p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?page=warga-cetak-pdf" target="_blank"
               class="btn btn-ns-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 align-self-start">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                <span>Ekspor PDF</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jenis Sampah</th>
                        <th>Kondisi</th>
                        <th>Berat (Kg)</th>
                        <th class="text-end">Harga/Kg</th>
                        <th class="text-end">Potongan Jemput</th>
                        <th class="text-end">Total Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deposits)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">Belum ada transaksi setoran tercatat.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deposits as $idx => $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= $idx + 1 ?></td>
                                <td class="fw-semibold text-nowrap"><?= date('d M Y', strtotime($row['tgl_setor'])) ?></td>
                                <td>
                                    <?php if ($row['metode'] === 'Penjemputan'): ?>
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">Penjemputan</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Setor Langsung</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_jenis']) ?></td>
                                <td>
                                    <span class="badge <?= $row['kondisi'] === 'bersih' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' ?>">
                                        <?= ucfirst(htmlspecialchars($row['kondisi'])) ?>
                                    </span>
                                </td>
                                <td class="fw-bold"><?= number_format((float)$row['berat'], 2, '.', '') ?></td>
                                <td class="text-end">Rp <?= number_format((int)$row['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="text-end text-danger">
                                    <?= (int)$row['potongan_jemput'] > 0 ? '-Rp ' . number_format((int)$row['potongan_jemput'], 0, ',', '.') : 'Rp 0' ?>
                                </td>
                                <td class="text-end font-black-title text-ns-primary">
                                    Rp <?= number_format((int)$row['total_bersih'], 0, ',', '.') ?>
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