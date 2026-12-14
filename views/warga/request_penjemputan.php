<?php
/**
 * @var array $user
 * @var array $tariffs
 * @var array $requests
 */
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="row g-4">
        <!-- Form Pengajuan Request Penjemputan -->
        <div class="col-12 col-lg-5">
            <div class="bento-card p-4">
                <h3 class="h5 font-black-title text-ns-primary mb-1">Formulir Request Penjemputan</h3>
                <p class="text-secondary small mb-4">Kurir akan mendatangi alamat rumah Anda dan melakukan penimbangan secara real-time.</p>

                <div class="alert border-0 rounded-4 bg-ns-primary-soft text-ns-primary small mb-4">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    <strong>Info Tarif Jemput:</strong> Setiap layanan penjemputan dikenakan pemotongan tarif flat <strong>Rp2.000</strong> dari total hasil setoran.
                </div>

                <form id="pickupRequestForm" action="<?= BASE_URL ?>/index.php?page=warga-request" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="alamatJemput" class="form-label fw-bold small text-secondary">Alamat Penjemputan (Puri Indah)</label>
                        <textarea class="form-control rounded-4" id="alamatJemput" name="alamat_jemput" rows="2" required><?= htmlspecialchars($user['alamat']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary d-block">Pilih Jenis Sampah Daur Ulang</label>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($tariffs as $t): ?>
                                <div class="form-check p-3 border rounded-4 bg-light">
                                    <input class="form-check-input ms-0 me-2" type="checkbox"
                                           name="jenis_sampah[]"
                                           value="<?= htmlspecialchars($t['nama_jenis']) ?>"
                                           id="jenis_<?= (int)$t['id_jenis'] ?>">
                                    <label class="form-check-label fw-semibold text-dark" for="jenis_<?= (int)$t['id_jenis'] ?>">
                                        <?= htmlspecialchars($t['nama_jenis']) ?>
                                        <span class="text-secondary fw-normal small d-block">
                                            Bersih: Rp<?= number_format((int)$t['harga_bersih'], 0, ',', '.') ?>/kg |
                                            Kotor: Rp<?= number_format((int)$t['harga_kotor'], 0, ',', '.') ?>/kg
                                        </span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="catatanJemput" class="form-label fw-bold small text-secondary">Catatan Tambahan (Opsional)</label>
                        <input type="text" class="form-control rounded-4 py-2" id="catatanJemput" name="catatan"
                               placeholder="Contoh: Sampah diletakkan di depan pagar warna cokelat">
                    </div>

                    <button type="submit" class="btn btn-ns-primary w-100 rounded-pill py-3 shadow-sm">
                        <i class="bi bi-send-fill me-2"></i>Kirim Request Penjemputan
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Status Request Penjemputan Warga -->
        <div class="col-12 col-lg-7">
            <div class="bento-card overflow-hidden">
                <div class="p-4 border-bottom">
                    <h3 class="h5 font-black-title text-ns-primary mb-1">Riwayat Status Penjemputan</h3>
                    <p class="text-secondary small mb-0">Pantau status permintaan penjemputan sampah Anda secara berkala.</p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bento mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Alamat &amp; Catatan</th>
                                <th>Tarif Jemput</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($requests)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Belum ada riwayat request penjemputan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($requests as $req): ?>
                                    <tr>
                                        <td class="fw-semibold text-nowrap"><?= date('d M Y', strtotime($req['tgl_request'])) ?></td>
                                        <td>
                                            <div class="fw-bold text-dark small"><?= htmlspecialchars($req['alamat_jemput']) ?></div>
                                            <div class="text-secondary small"><?= htmlspecialchars($req['catatan'] ?? '-') ?></div>
                                        </td>
                                        <td class="fw-semibold text-danger text-nowrap">
                                            -Rp <?= number_format((int)$req['tarif_jemput'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <?php if ($req['status'] === 'Selesai'): ?>
                                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Selesai</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                                                    <?= htmlspecialchars($req['status']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>