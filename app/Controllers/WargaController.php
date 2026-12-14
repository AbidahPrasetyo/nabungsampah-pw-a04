<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\PickupRequest;
use App\Services\AuthService;

class WargaController
{
    private PickupRequest $pickupModel;

    public function __construct()
    {
        $this->pickupModel = new PickupRequest();
    }

    public function dashboard(): void
    {
        $user         = AuthService::requireRole('warga');
        $wargaId      = (int)$user['id_users'];
        $summary      = $this->pickupModel->getWargaSummary($wargaId);
        $tariffs      = $this->pickupModel->getWasteTariffs();
        $recentItems  = $this->pickupModel->getDepositHistoryByWarga($wargaId, 5);
        $pendingCount = $summary['pending_count'];

        $pageTitle      = 'Dashboard Warga - NabungSampah';
        $headerTitle    = 'Overview';
        $headerSubtitle = 'Pantau aktivitas bank sampah Anda hari ini.';
        $activeMenu     = 'dashboard';

        require __DIR__ . '/../../views/warga/dashboard.php';
    }

    public function requestForm(): void
    {
        $user         = AuthService::requireRole('warga');
        $wargaId      = (int)$user['id_users'];
        $summary      = $this->pickupModel->getWargaSummary($wargaId);
        $tariffs      = $this->pickupModel->getWasteTariffs();
        $requests     = $this->pickupModel->getRequestsByWarga($wargaId);
        $pendingCount = $summary['pending_count'];

        $pageTitle      = 'Request Penjemputan - NabungSampah';
        $headerTitle    = 'Request Penjemputan';
        $headerSubtitle = 'Ajukan penjemputan sampah daur ulang ke rumah Anda (tarif flat Rp2.000).';
        $activeMenu     = 'request';

        require __DIR__ . '/../../views/warga/request_penjemputan.php';
    }

    public function submitPickupRequest(): void
    {
        $user    = AuthService::requireRole('warga');
        $wargaId = (int)$user['id_users'];

        $alamatJemput = trim($_POST['alamat_jemput'] ?? '');
        $jenisSampah  = $_POST['jenis_sampah'] ?? [];
        $catatanExtra = trim($_POST['catatan'] ?? '');

        if ($alamatJemput === '' || empty($jenisSampah)) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Kolom Wajib Diisi',
                'message' => 'Alamat penjemputan dan minimal satu jenis sampah wajib dipilih.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=warga-request');
            exit;
        }

        // Gabungkan pilihan jenis sampah wajib dengan catatan tambahan warga
        $jenisList = implode(', ', array_map('trim', $jenisSampah));
        $catatanFinal = 'Jenis Sampah: ' . $jenisList;
        if ($catatanExtra !== '') {
            $catatanFinal .= ' | Catatan: ' . $catatanExtra;
        }

        $saved = $this->pickupModel->createPickupRequest($wargaId, $alamatJemput, $catatanFinal);

        if ($saved) {
            $_SESSION['flash'] = [
                'type'    => 'success',
                'title'   => 'Request Berhasil Dikirim',
                'message' => 'Permintaan penjemputan berstatus Menunggu. Tarif penjemputan flat Rp2.000 akan dipotong otomatis dari hasil setoran.',
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Mengirim Request',
                'message' => 'Terjadi gangguan saat menyimpan permintaan penjemputan.',
            ];
        }

        header('Location: ' . BASE_URL . '/index.php?page=warga-request');
        exit;
    }

    public function riwayat(): void
    {
        $user         = AuthService::requireRole('warga');
        $wargaId      = (int)$user['id_users'];
        $summary      = $this->pickupModel->getWargaSummary($wargaId);
        $deposits     = $this->pickupModel->getDepositHistoryByWarga($wargaId);
        $pendingCount = $summary['pending_count'];

        $pageTitle      = 'Riwayat Setoran - NabungSampah';
        $headerTitle    = 'Riwayat & Laporan Setoran';
        $headerSubtitle = 'Rekapitulasi seluruh setoran sampah langsung maupun penjemputan.';
        $activeMenu     = 'riwayat';

        require __DIR__ . '/../../views/warga/riwayat.php';
    }

    public function cetakPdf(): void
    {
        $user     = AuthService::requireRole('warga');
        $wargaId  = (int)$user['id_users'];
        $summary  = $this->pickupModel->getWargaSummary($wargaId);
        $deposits = $this->pickupModel->getDepositHistoryByWarga($wargaId);

        require __DIR__ . '/../../views/warga/cetak_pdf.php';
    }
}