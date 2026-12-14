<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Deposit;
use App\Services\AuthService;
use App\Services\PriceCalculator;
use Throwable;

class KurirController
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
        $user           = AuthService::requireRole('kurir');
        $kurirId        = (int)$user['id_users'];
        $pendingTasks   = $this->depositModel->getPendingPickupTasks();
        $completedTasks = $this->depositModel->getCompletedTasksByKurir($kurirId);

        $pageTitle      = 'Dashboard Kurir - NabungSampah';
        $headerTitle    = 'Daftar Tugas Penjemputan';
        $headerSubtitle = 'Datangi alamat warga dan catat berat sampah secara real-time di lokasi.';
        $activeMenu     = 'kurir-dashboard';

        require __DIR__ . '/../../views/kurir/dashboard.php';
    }

    public function inputForm(): void
    {
        $user      = AuthService::requireRole('kurir');
        $requestId = (int)($_GET['id'] ?? 0);
        $task      = $this->depositModel->getPickupTaskById($requestId);

        if (!$task || $task['status'] !== 'Menunggu') {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Tugas Tidak Tersedia',
                'message' => 'Tugas penjemputan tidak ditemukan atau sudah berstatus Selesai.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=kurir-dashboard');
            exit;
        }

        $priceMap = $this->calculator->getActivePriceMap();

        $pageTitle      = 'Input Sampah Real-Time - NabungSampah';
        $headerTitle    = 'Pendataan Penjemputan Real-Time';
        $headerSubtitle = 'Input rincian sampah di lokasi warga. Tarif penjemputan flat Rp2.000 dipotong otomatis.';
        $activeMenu     = 'kurir-dashboard';

        require __DIR__ . '/../../views/kurir/input_penjemputan.php';
    }

    public function completePickup(): void
    {
        $user      = AuthService::requireRole('kurir');
        $kurirId   = (int)$user['id_users'];
        $requestId = (int)($_POST['id_request'] ?? 0);
        $task      = $this->depositModel->getPickupTaskById($requestId);

        if (!$task || $task['status'] !== 'Menunggu') {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Tugas Tidak Valid',
                'message' => 'Permintaan penjemputan sudah diproses sebelumnya.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=kurir-dashboard');
            exit;
        }

        $jenisIds = $_POST['jenis_id'] ?? [];
        $kondisis = $_POST['kondisi'] ?? [];
        $berats   = $_POST['berat'] ?? [];

        $rawItems = [];
        $count    = count($jenisIds);
        for ($i = 0; $i < $count; $i++) {
            $rawItems[] = [
                'jenis_id' => $jenisIds[$i] ?? 0,
                'kondisi'  => $kondisis[$i] ?? '',
                'berat'    => $berats[$i] ?? 0,
            ];
        }

        $calculation = $this->calculator->calculateDeposit($rawItems, 'Penjemputan');

        if (empty($calculation['items'])) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Data Sampah Tidak Valid',
                'message' => 'Masukkan minimal satu jenis sampah beserta kondisi dan berat yang valid.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=kurir-input&id=' . $requestId);
            exit;
        }

        try {
            $this->depositModel->createDepositTransaction(
                (int)$task['warga_id'],
                $kurirId,
                'Penjemputan',
                $calculation,
                $requestId
            );

            $brutoFormatted  = number_format($calculation['total_harga'], 0, ',', '.');
            $bersihFormatted = number_format($calculation['total_bersih'], 0, ',', '.');

            $_SESSION['flash'] = [
                'type'    => 'success',
                'title'   => 'Penjemputan Selesai',
                'message' => "Total sampah Rp {$brutoFormatted} dipotong tarif jemput Rp 2.000. Total nominal bersih warga: Rp {$bersihFormatted}.",
            ];
        } catch (Throwable $e) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Menyimpan Penjemputan',
                'message' => 'Terjadi gangguan saat menyimpan data penjemputan.',
            ];
        }

        header('Location: ' . BASE_URL . '/index.php?page=kurir-dashboard');
        exit;
    }
}