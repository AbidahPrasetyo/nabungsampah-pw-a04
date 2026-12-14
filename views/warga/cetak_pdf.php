<?php
/**
 * @var array $user
 * @var array $summary
 * @var array $deposits
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Setoran Bank Sampah - <?= htmlspecialchars($user['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/public/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-white p-4">

<div class="container print-container" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="<?= BASE_URL ?>/index.php?page=warga-riwayat" class="btn btn-outline-secondary rounded-pill px-4">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="btn btn-ns-primary rounded-pill px-4">
            Simpan / Cetak sebagai PDF
        </button>
    </div>

    <!-- Kop Laporan -->
    <div class="border-bottom border-2 pb-3 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h4 font-black-title text-ns-primary mb-1">LAPORAN SETORAN BANK SAMPAH</h1>
            <div class="text-secondary small">NabungSampah &mdash; Komplek Perumahan Puri Indah</div>
        </div>
        <div class="text-end small">
            <div><strong>Tanggal Cetak:</strong> <?= date('d/m/Y') ?></div>
        </div>
    </div>

    <!-- Identitas Warga & Ringkasan -->
    <div class="row mb-4 small">
        <div class="col-6">
            <div><strong>Nama Warga:</strong> <?= htmlspecialchars($user['nama']) ?></div>
            <div><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>
            <div><strong>Alamat:</strong> <?= htmlspecialchars($user['alamat']) ?></div>
        </div>
        <div class="col-6 text-end">
            <div><strong>Total Sampah Bersih:</strong> <?= number_format($summary['berat_bersih'], 2, '.', '') ?> Kg</div>
            <div><strong>Total Sampah Kotor:</strong> <?= number_format($summary['berat_kotor'], 2, '.', '') ?> Kg</div>
            <div class="fs-6 mt-1"><strong>Total Saldo Terkumpul: Rp <?= number_format($summary['total_saldo'], 0, ',', '.') ?></strong></div>
        </div>
    </div>

    <!-- Tabel Rincian Setoran -->
    <table class="table table-bordered align-middle small">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Jenis Sampah</th>
                <th>Kondisi</th>
                <th class="text-end">Berat (Kg)</th>
                <th class="text-end">Potongan Jemput</th>
                <th class="text-end">Total Bersih</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($deposits)): ?>
                <tr>
                    <td colspan="8" class="text-center py-3">Tidak ada data setoran.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($deposits as $i => $d): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= date('d/m/Y', strtotime($d['tgl_setor'])) ?></td>
                        <td><?= htmlspecialchars($d['metode']) ?></td>
                        <td><?= htmlspecialchars($d['nama_jenis']) ?></td>
                        <td><?= ucfirst(htmlspecialchars($d['kondisi'])) ?></td>
                        <td class="text-end"><?= number_format((float)$d['berat'], 2, '.', '') ?></td>
                        <td class="text-end">Rp <?= number_format((int)$d['potongan_jemput'], 0, ',', '.') ?></td>
                        <td class="text-end fw-bold">Rp <?= number_format((int)$d['total_bersih'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>
</body>
</html>