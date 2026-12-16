<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/sidebar.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <!-- Bento Box: 3 Kartu Statistik Pengelola -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-ns-primary-soft text-ns-primary p-3 rounded-4">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Akumulasi Bersih</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Nilai Setoran Warga</div>
                    <div class="h2 font-black-title text-dark mb-0">
                        Rp <?= number_format($stats['total_nominal_bersih'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-primary-subtle text-primary p-3 rounded-4">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">3 Kategori Wajib</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Sampah Terkumpul</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h2 font-black-title text-dark mb-0"><?= number_format($stats['total_berat_kg'], 1, '.', '') ?></span>
                        <span class="fw-bold text-secondary">Kg</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-4">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2"><?= $stats['total_transaksi'] ?> Transaksi</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Warga Terdaftar Aktif</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="h2 font-black-title text-dark mb-0"><?= $stats['total_warga'] ?></span>
                        <span class="fw-bold text-secondary">Warga</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bento Box: Form Pendataan Setor Langsung Multi-Item -->
    <div class="bento-card p-4 p-md-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
            <div>
                <h2 class="h4 font-black-title text-ns-primary mb-1">Formulir Input Setor Langsung</h2>
                <p class="text-secondary small mb-0">
                    Metode Setor Langsung tidak dikenakan potongan ongkos jemput (Rp 0). Harga dihitung otomatis berdasarkan kondisi <strong>Bersih</strong> atau <strong>Kotor</strong>.
                </p>
            </div>
            <button type="button" id="btnAddWasteRow" class="btn btn-ns-outline rounded-pill px-4 py-2 align-self-start">
                <i class="bi bi-plus-circle me-1"></i> Tambah Baris Sampah
            </button>
        </div>

        <form action="<?= BASE_URL ?>/index.php?page=pengelola-store" method="POST"
              class="waste-calculator-form" data-pickup-fee="0">
            <!-- Pilih Warga Penyetor -->
            <div class="mb-4">
                <label for="wargaId" class="form-label fw-bold small text-secondary">Pilih Warga Penyetor (Wajib Memiliki Akun)</label>
                <select class="form-select form-select-lg rounded-4 fs-6" id="wargaId" name="warga_id" required>
                    <option value="">-- Pilih Nama Warga Komplek Puri Indah --</option>
                    <?php foreach ($wargaList as $w): ?>
                        <option value="<?= (int)$w['id_users'] ?>">
                            <?= htmlspecialchars($w['nama']) ?> — <?= htmlspecialchars($w['alamat']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tabel Multi-Item Sampah -->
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

            <!-- Ringkasan Kalkulasi Otomatis -->
            <div class="row g-3 align-items-center bg-light p-4 rounded-4 mb-4">
                <div class="col-12 col-md-7">
                    <div class="small text-secondary">
                        <div>• Metode Penyetoran: <strong>Setor Langsung ke Bank Sampah</strong></div>
                        <div>• Potongan Tarif Jemput: <strong class="text-success">Rp 0 (Gratis)</strong></div>
                    </div>
                </div>
                <div class="col-12 col-md-5 text-md-end">
                    <div class="small text-secondary fw-semibold">Total Nominal Setoran Bersih</div>
                    <div class="h3 font-black-title text-ns-primary mb-0" id="previewTotalBersih">Rp 0</div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-ns-primary btn-lg rounded-pill px-5 py-3 fs-6 shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i>Simpan Setoran Warga
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>