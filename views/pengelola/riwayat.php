<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="bento-card overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h2 class="h5 font-black-title text-ns-primary mb-1">Riwayat &amp; Detail Setoran Warga</h2>
                <p class="text-secondary small mb-0">Rekap seluruh setoran langsung maupun penjemputan kurir beserta rincian itemnya.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?page=pengelola-dashboard" class="btn btn-ns-primary rounded-pill px-4 py-2 align-self-start">
                <i class="bi bi-plus-circle me-1"></i> Input Setoran Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Nama Warga</th>
                        <th>Metode</th>
                        <th>Petugas</th>
                        <th class="text-end">Total Bruto</th>
                        <th class="text-end">Potongan Jemput</th>
                        <th class="text-end">Total Bersih</th>
                        <th class="text-center">Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deposits)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">Belum ada data setoran warga.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deposits as $dep): ?>
                            <tr>
                                <td class="fw-bold">#<?= (int)$dep['id_deposit'] ?></td>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($dep['tgl_setor'])) ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($dep['nama_warga']) ?></div>
                                    <div class="small text-secondary"><?= htmlspecialchars($dep['alamat_warga']) ?></div>
                                </td>
                                <td>
                                    <?php if ($dep['metode'] === 'Penjemputan'): ?>
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">
                                            <i class="bi bi-truck me-1"></i> Penjemputan
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                            <i class="bi bi-shop me-1"></i> Setor Langsung
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-secondary"><?= htmlspecialchars($dep['nama_petugas']) ?></td>
                                <td class="text-end">Rp <?= number_format((int)$dep['total_harga'], 0, ',', '.') ?></td>
                                <td class="text-end text-danger">
                                    <?= (int)$dep['potongan_jemput'] > 0 ? '-Rp ' . number_format((int)$dep['potongan_jemput'], 0, ',', '.') : 'Rp 0' ?>
                                </td>
                                <td class="text-end font-black-title text-ns-primary">
                                    Rp <?= number_format((int)$dep['total_bersih'], 0, ',', '.') ?>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-ns-outline rounded-pill px-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailModal<?= (int)$dep['id_deposit'] ?>">
                                        Detail (<?= count($dep['items']) ?>)
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($deposits as $dep): ?>
<div class="modal fade" id="detailModal<?= (int)$dep['id_deposit'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <div class="modal-header border-bottom px-4 pt-4">
                <div>
                    <h5 class="modal-title font-black-title text-ns-primary">
                        Detail Setoran #<?= (int)$dep['id_deposit'] ?> &mdash; <?= htmlspecialchars($dep['nama_warga']) ?>
                    </h5>
                    <small class="text-secondary">Tanggal: <?= date('d M Y', strtotime($dep['tgl_setor'])) ?> | Metode: <?= htmlspecialchars($dep['metode']) ?></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Jenis Sampah</th>
                                <th>Kondisi</th>
                                <th class="text-end">Berat (Kg)</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dep['items'] as $item): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($item['nama_jenis']) ?></td>
                                    <td><?= ucfirst(htmlspecialchars($item['kondisi'])) ?></td>
                                    <td class="text-end"><?= number_format((float)$item['berat'], 2, '.', '') ?></td>
                                    <td class="text-end">Rp <?= number_format((int)$item['harga_satuan'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-bold">Rp <?= number_format((int)$item['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total Harga Sampah</th>
                                <th class="text-end">Rp <?= number_format((int)$dep['total_harga'], 0, ',', '.') ?></th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end text-danger">Potongan Tarif Jemput</th>
                                <th class="text-end text-danger">-Rp <?= number_format((int)$dep['potongan_jemput'], 0, ',', '.') ?></th>
                            </tr>
                            <tr class="table-light">
                                <th colspan="4" class="text-end text-ns-primary">Total Nominal Bersih</th>
                                <th class="text-end text-ns-primary font-black-title">Rp <?= number_format((int)$dep['total_bersih'], 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>