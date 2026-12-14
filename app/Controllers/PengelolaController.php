<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Deposit;
use App\Services\AuthService;
use App\Services\PriceCalculator;
use Throwable;

class PengelolaController
{
    private Deposit $depositModel;
    private PriceCalculator $calculator;

    public function __construct()
    {
        $this->depositModel = new Deposit();
        $this->calculator   = new PriceCalculator();
    }

    public function dashboard(): void
    {
        $user      = AuthService::requireRole('pengelola');
        $stats     = $this->depositModel->getPengelolaStats();
        $wargaList = $this->depositModel->getActiveWargaList();
        $priceMap  = $this->calculator->getActivePriceMap();

        $pageTitle      = 'Dashboard Pengelola - NabungSampah';
        $headerTitle    = 'Pendataan Setor Langsung';
        $headerSubtitle = 'Catat setoran sampah warga yang datang langsung ke Bank Sampah Puri Indah.';
        $activeMenu     = 'pengelola-dashboard';

        require __DIR__ . '/../../views/pengelola/dashboard.php';
    }

    public function storeDirectDeposit(): void
    {
        $user        = AuthService::requireRole('pengelola');
        $pengelolaId = (int)$user['id_users'];
        $wargaId     = (int)($_POST['warga_id'] ?? 0);

        $jenisIds = $_POST['jenis_id'] ?? [];
        $kondisis = $_POST['kondisi'] ?? [];
        $berats   = $_POST['berat'] ?? [];

        if ($wargaId <= 0 || empty($jenisIds)) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Data Tidak Valid',
                'message' => 'Pilih warga penyetor dan masukkan minimal satu rincian sampah.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=pengelola-dashboard');
            exit;
        }

        $rawItems = [];
        $count    = count($jenisIds);
        for ($i = 0; $i < $count; $i++) {
            $rawItems[] = [
                'jenis_id' => $jenisIds[$i] ?? 0,
                'kondisi'  => $kondisis[$i] ?? '',
                'berat'    => $berats[$i] ?? 0,
            ];
        }

        $calculation = $this->calculator->calculateDeposit($rawItems, 'Langsung');

        if (empty($calculation['items']) || $calculation['total_bersih'] <= 0) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Data Sampah Tidak Lengkap',
                'message' => 'Pastikan jenis sampah, kondisi (kotor/bersih), dan berat (> 0 Kg) terisi benar.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=pengelola-dashboard');
            exit;
        }

        try {
            $this->depositModel->createDepositTransaction(
                $wargaId,
                $pengelolaId,
                'Langsung',
                $calculation,
                null
            );

            $nominalFormatted = number_format($calculation['total_bersih'], 0, ',', '.');
            $_SESSION['flash'] = [
                'type'    => 'success',
                'title'   => 'Setoran Berhasil Disimpan',
                'message' => "Pendataan setor langsung berhasil dicatat. Total nominal setoran warga: Rp {$nominalFormatted}.",
            ];
        } catch (Throwable $e) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Menyimpan Setoran',
                'message' => 'Terjadi kesalahan saat menyimpan transaksi ke basis data.',
            ];
        }

        header('Location: ' . BASE_URL . '/index.php?page=pengelola-dashboard');
        exit;
    }

    public function riwayat(): void
    {
        $user     = AuthService::requireRole('pengelola');
        $deposits = $this->depositModel->getAllDepositsWithItems();

        $pageTitle      = 'Riwayat Setoran Warga - NabungSampah';
        $headerTitle    = 'Riwayat & Detail Setoran';
        $headerSubtitle = 'Seluruh transaksi setoran langsung dan hasil penjemputan kurir.';
        $activeMenu     = 'pengelola-riwayat';

        require __DIR__ . '/../../views/pengelola/riwayat.php';
    }
}