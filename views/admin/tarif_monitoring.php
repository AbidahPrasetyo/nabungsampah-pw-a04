<?php
/** @var array $wasteTypes */
/** @var array $tariffs */
/** @var array $deposits */
/** @var array $pickups */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="bento-card overflow-hidden mb-4">
        <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h2 class="h5 font-black-title text-ns-primary mb-1">Kelola Data Tarif Sampah (Bersih vs Kotor)</h2>
                <p class="text-secondary small mb-0">
                    Dibatasi pada 3 jenis sampah daur ulang: <strong>Botol Plastik</strong>, <strong>Galon Plastik</strong>, dan <strong>Kardus</strong>. Tarif sampah bersih lebih mahal dari sampah kotor.
                </p>
            </div>
            <button type="button" class="btn btn-ns-primary rounded-pill px-4 py-2 align-self-start"
                    data-bs-toggle="modal" data-bs-target="#addTariffModal">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Tarif
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>Jenis Sampah</th>
                        <th>Deskripsi</th>
                        <th>Kondisi</th>
                        <th class="text-end">Tarif per Kg</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tariffs)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada data tarif sampah.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tariffs as $t): ?>
                            <tr>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($t['nama_jenis']) ?></td>
                                <td class="small text-secondary"><?= htmlspecialchars($t['deskripsi'] ?? '-') ?></td>
                                <td>
                                    <?php if ($t['kondisi'] === 'bersih'): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">Bersih</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1">Kotor</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end font-black-title text-ns-primary">
                                    Rp <?= number_format((int)$t['harga'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?= $t['status'] === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> px-3 py-1">
                                        <?= ucfirst(htmlspecialchars($t['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button"
                                            class="btn btn-sm btn-ns-outline rounded-pill px-3 me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editTariffModal<?= (int)$t['id_harga'] ?>">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <form action="<?= BASE_URL ?>/index.php?page=admin-tarif-delete" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus entri tarif ini?');">
                                        <input type="hidden" name="id_harga" value="<?= (int)$t['id_harga'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bento-card overflow-hidden mb-4">
        <div class="p-4 border-bottom">
            <h2 class="h5 font-black-title text-ns-primary mb-1">Monitoring Permintaan Penjemputan Warga</h2>
            <p class="text-secondary small mb-0">Pantau seluruh status request penjemputan (tarif jemput flat Rp2.000) dan kurir penanggung jawab.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Warga Pemohon</th>
                        <th>Alamat &amp; Catatan</th>
                        <th>Kurir</th>
                        <th class="text-end">Tarif Jemput</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pickups)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada data request penjemputan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pickups as $pk): ?>
                            <tr>
                                <td class="fw-bold">#<?= (int)$pk['id_request'] ?></td>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($pk['tgl_request'])) ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($pk['nama_warga']) ?></div>
                                    <div class="small text-secondary"><?= htmlspecialchars($pk['no_hp_warga']) ?></div>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= htmlspecialchars($pk['alamat_jemput']) ?></div>
                                    <div class="small text-secondary"><?= htmlspecialchars($pk['catatan'] ?? '-') ?></div>
                                </td>
                                <td class="small"><?= htmlspecialchars($pk['nama_kurir'] ?? 'Belum ditugaskan') ?></td>
                                <td class="text-end text-danger fw-semibold">
                                    Rp <?= number_format((int)$pk['tarif_jemput'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if ($pk['status'] === 'Selesai'): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Selesai</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">Menunggu</span>
                                    <?php endif; ?>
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
            <h2 class="h5 font-black-title text-ns-primary mb-1">Monitoring Seluruh Transaksi Setoran</h2>
            <p class="text-secondary small mb-0">Rekap keseluruhan transaksi Setor Langsung maupun Penjemputan lengkap dengan rincian per item.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Warga Penyetor</th>
                        <th>Petugas Pencatat</th>
                        <th>Metode</th>
                        <th class="text-end">Total Bruto</th>
                        <th class="text-end">Potongan</th>
                        <th class="text-end">Total Bersih</th>
                        <th class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deposits)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">Belum ada transaksi setoran tercatat.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deposits as $dep): ?>
                            <tr>
                                <td class="fw-bold">#<?= (int)$dep['id_deposit'] ?></td>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($dep['tgl_setor'])) ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($dep['nama_warga']) ?></td>
                                <td class="small text-secondary">
                                    <?= htmlspecialchars($dep['nama_petugas']) ?>
                                    <span class="badge bg-light text-dark border ms-1"><?= htmlspecialchars($dep['role_petugas']) ?></span>
                                </td>
                                <td>
                                    <?php if ($dep['metode'] === 'Penjemputan'): ?>
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">Penjemputan</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Setor Langsung</span>
                                    <?php endif; ?>
                                </td>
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
                                            data-bs-target="#adminDetailModal<?= (int)$dep['id_deposit'] ?>">
                                        Lihat (<?= count($dep['items']) ?>)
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

<!-- Modal Tambah Tarif Sampah -->
<div class="modal fade" id="addTariffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <form action="<?= BASE_URL ?>/index.php?page=admin-tarif-store" method="POST" class="admin-tariff-form" novalidate>
                <div class="modal-header border-bottom px-4 pt-4">
                    <h5 class="modal-title font-black-title text-ns-primary">Tambah Tarif Sampah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Jenis Sampah (3 Kategori Wajib)</label>
                        <select name="jenis_id" class="form-select rounded-3" required>
                            <?php foreach ($wasteTypes as $wt): ?>
                                <option value="<?= (int)$wt['id_jenis'] ?>"><?= htmlspecialchars($wt['nama_jenis']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Kondisi Sampah</label>
                        <select name="kondisi" class="form-select rounded-3" required>
                            <option value="bersih">Bersih (Sudah dipilah &amp; bersih)</option>
                            <option value="kotor">Kotor (Belum dibersihkan/dipilah)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Harga per Kg (Rp)</label>
                        <input type="number" name="harga" class="form-control rounded-3 tariff-price-input" min="100" step="100" placeholder="Contoh: 3000" required>
                        <div class="form-text tariff-price-preview text-ns-primary fw-semibold">Preview: Rp 0 / Kg</div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-secondary">Status Tarif</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ns-primary rounded-pill px-4">Simpan Tarif</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Tarif Sampah -->
<?php foreach ($tariffs as $t): ?>
<div class="modal fade" id="editTariffModal<?= (int)$t['id_harga'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <form action="<?= BASE_URL ?>/index.php?page=admin-tarif-update" method="POST" class="admin-tariff-form" novalidate>
                <input type="hidden" name="id_harga" value="<?= (int)$t['id_harga'] ?>">
                <div class="modal-header border-bottom px-4 pt-4">
                    <h5 class="modal-title font-black-title text-ns-primary">Edit Tarif &mdash; <?= htmlspecialchars($t['nama_jenis']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Jenis Sampah</label>
                        <select name="jenis_id" class="form-select rounded-3" required>
                            <?php foreach ($wasteTypes as $wt): ?>
                                <option value="<?= (int)$wt['id_jenis'] ?>" <?= (int)$wt['id_jenis'] === (int)$t['jenis_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($wt['nama_jenis']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Kondisi Sampah</label>
                        <select name="kondisi" class="form-select rounded-3" required>
                            <option value="bersih" <?= $t['kondisi'] === 'bersih' ? 'selected' : '' ?>>Bersih</option>
                            <option value="kotor" <?= $t['kondisi'] === 'kotor' ? 'selected' : '' ?>>Kotor</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Harga per Kg (Rp)</label>
                        <input type="number" name="harga" class="form-control rounded-3 tariff-price-input" min="100" step="100" value="<?= (int)$t['harga'] ?>" required>
                        <div class="form-text tariff-price-preview text-ns-primary fw-semibold">
                            Preview: Rp <?= number_format((int)$t['harga'], 0, ',', '.') ?> / Kg
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-secondary">Status</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="aktif" <?= $t['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $t['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ns-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Detail Transaksi Setoran -->
<?php foreach ($deposits as $dep): ?>
<div class="modal fade" id="adminDetailModal<?= (int)$dep['id_deposit'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <div class="modal-header border-bottom px-4 pt-4">
                <div>
                    <h5 class="modal-title font-black-title text-ns-primary">
                        Rincian Setoran #<?= (int)$dep['id_deposit'] ?> &mdash; <?= htmlspecialchars($dep['nama_warga']) ?>
                    </h5>
                    <small class="text-secondary">
                        Tanggal: <?= date('d M Y', strtotime($dep['tgl_setor'])) ?> | Metode: <?= htmlspecialchars($dep['metode']) ?> | Petugas: <?= htmlspecialchars($dep['nama_petugas']) ?>
                    </small>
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
                                <th class="text-end">Harga/Kg</th>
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
                                <th colspan="4" class="text-end">Total Bruto</th>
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