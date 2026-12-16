<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="mb-3">
        <a href="<?= BASE_URL ?>/index.php?page=kurir-dashboard" class="btn btn-outline-secondary rounded-pill px-4 btn-sm">
            &larr; Kembali ke Daftar Tugas
        </a>
    </div>

    <div class="bento-card p-4 p-md-5">
        <div class="row g-3 bg-light p-4 rounded-4 mb-4">
            <div class="col-12 col-md-6">
                <div class="small text-secondary fw-semibold">Warga Pemohon Penjemputan</div>
                <div class="h5 font-black-title text-dark mb-1"><?= htmlspecialchars($task['nama_warga']) ?></div>
                <div class="small text-secondary"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($task['no_hp_warga']) ?></div>
            </div>
            <div class="col-12 col-md-6">
                <div class="small text-secondary fw-semibold">Alamat &amp; Catatan Lokasi</div>
                <div class="fw-bold text-ns-primary"><?= htmlspecialchars($task['alamat_jemput']) ?></div>
                <div class="small text-secondary">Catatan: <?= htmlspecialchars($task['catatan'] ?? '-') ?></div>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="h5 font-black-title text-ns-primary mb-1">Input Data Sampah Real-Time di Lokasi</h2>
                <p class="text-secondary small mb-0">Sistem otomatis menambahkan tarif penjemputan flat <strong>Rp2.000</strong> ke total hasil penimbangan.</p>
            </div>
            <button type="button" id="btnAddWasteRow" class="btn btn-ns-outline rounded-pill px-4 py-2 align-self-start">
                <i class="bi bi-plus-circle me-1"></i> Tambah Baris Sampah
            </button>
        </div>

        <form action="<?= BASE_URL ?>/index.php?page=kurir-complete" method="POST"
              class="waste-calculator-form" data-pickup-fee="2000">
            <input type="hidden" name="id_request" value="<?= (int)$task['id_request'] ?>">

            <div class="table-responsive mb-4">
                <table class="table table-bento align-middle mb-0" id="wasteItemsTable">
                    <thead>
                        <tr>
                            <th style="width: 28%;">Jenis Sampah</th>
                            <th style="width: 22%;">Kondisi Sampah</th>
                            <th style="width: 18%;">Berat (Kg)</th>
                            <th style="width: 22%;" class="text-end">Estimasi Subtotal</th>
                            <th style="width: 10%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="wasteItemsBody">
                        <tr class="waste-item-row">
                            <td>
                                <select name="jenis_id[]" class="form-select rounded-3 item-jenis" required>
                                    <?php foreach ($priceMap as $idJenis => $info): ?>
                                        <option value="<?= (int)$idJenis ?>"
                                                data-bersih="<?= (int)($info['tarif']['bersih'] ?? 0) ?>"
                                                data-kotor="<?= (int)($info['tarif']['kotor'] ?? 0) ?>">
                                            <?= htmlspecialchars($info['nama_jenis']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="kondisi[]" class="form-select rounded-3 item-kondisi" required>
                                    <option value="bersih">Bersih (Tarif Tinggi)</option>
                                    <option value="kotor">Kotor (Belum Dipilah)</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="berat[]" class="form-control rounded-3 item-berat"
                                       step="0.1" min="0.1" placeholder="0.0" required>
                            </td>
                            <td class="text-end fw-bold text-ns-primary item-subtotal">Rp 0</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle btn-remove-row" title="Hapus Baris">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row g-3 align-items-center bg-light p-4 rounded-4 mb-4">
                <div class="col-12 col-md-7">
                    <div class="small text-secondary">
                        <div>Total Nilai Sampah (Bruto): <strong id="previewTotalBruto">Rp 0</strong></div>
                        <div>Tambahan Tarif Penjemputan Flat: <strong class="text-success">+Rp 2.000</strong></div>
                    </div>
                </div>
                <div class="col-12 col-md-5 text-md-end">
                    <div class="small text-secondary fw-semibold">Total Nominal Akhir (Termasuk Tarif Jemput)</div>
                    <div class="h3 font-black-title text-ns-primary mb-0" id="previewTotalBersih">Rp 0</div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-ns-primary btn-lg rounded-pill px-5 py-3 fs-6 shadow-sm">
                    <i class="bi bi-check2-circle me-2"></i>Simpan Data &amp; Selesaikan Penjemputan
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>