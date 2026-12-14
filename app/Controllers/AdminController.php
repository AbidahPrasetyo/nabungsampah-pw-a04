<?php

namespace App\Controllers;

use App\Models\WasteMaster;
use App\Services\AuthService;

class AdminController
{
    private WasteMaster $masterModel;

    public function __construct()
    {
        $this->masterModel = new WasteMaster();
    }

    public function usersDashboard(): void
    {
        $user    = AuthService::requireRole('admin');
        $summary = $this->masterModel->getAdminSummary();
        $users   = $this->masterModel->getUsersByRoles(['warga', 'pengelola', 'kurir']);

        $pageTitle      = 'Dashboard Admin & Kelola Pengguna - NabungSampah';
        $headerTitle    = 'Dashboard Admin & Data Pengguna';
        $headerSubtitle = 'Kelola akun Warga, Pengelola Bank Sampah, Kurir Penjemputan, dan buka blokir akun.';
        $activeMenu     = 'admin-users';

        require __DIR__ . '/../../views/admin/users.php';
    }

    public function storeUser(): void
    {
        AuthService::requireRole('admin');

        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $noHp     = trim($_POST['no_hp'] ?? '');
        $alamat   = trim($_POST['alamat'] ?? '');
        $role     = trim($_POST['role'] ?? '');

        $allowedRoles = ['warga', 'pengelola', 'kurir'];

        if ($nama === '' || $email === '' || $password === '' || $noHp === '' || $alamat === '' || !in_array($role, $allowedRoles, true)) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Data Tidak Lengkap',
                'message' => 'Harap lengkapi seluruh data pengguna dan pilih peran yang valid.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }

        if (strpos($email, '@') === false) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Format Email Salah',
                'message' => "Alamat email wajib mengandung simbol '@'.",
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }

        if ($this->masterModel->emailExists($email)) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Email Sudah Terdaftar',
                'message' => 'Gunakan alamat email lain yang belum terdaftar di sistem.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }

        $created = $this->masterModel->createUser([
            'nama'     => $nama,
            'email'    => $email,
            'password' => $password,
            'no_hp'    => $noHp,
            'alamat'   => $alamat,
            'role'     => $role,
            'status'   => 'aktif',
        ]);

        $_SESSION['flash'] = $created
            ? ['type' => 'success', 'title' => 'Pengguna Ditambahkan', 'message' => "Akun {$nama} ({$role}) berhasil disimpan."]
            : ['type' => 'danger', 'title' => 'Gagal Menambah Akun', 'message' => 'Terjadi kesalahan saat menyimpan data pengguna.'];

        header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
        exit;
    }

    public function updateUser(): void
    {
        AuthService::requireRole('admin');

        $userId   = (int)($_POST['id_users'] ?? 0);
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $noHp     = trim($_POST['no_hp'] ?? '');
        $alamat   = trim($_POST['alamat'] ?? '');
        $role     = trim($_POST['role'] ?? '');
        $status   = trim($_POST['status'] ?? 'aktif');

        $allowedRoles  = ['warga', 'pengelola', 'kurir'];
        $allowedStatus = ['aktif', 'diblokir'];

        if ($userId <= 0 || $nama === '' || $email === '' || $noHp === '' || $alamat === '' || !in_array($role, $allowedRoles, true) || !in_array($status, $allowedStatus, true)) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Data Edit Tidak Valid',
                'message' => 'Pastikan seluruh kolom wajib terisi dengan benar.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }

        if ($this->masterModel->emailExists($email, $userId)) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Email Duplikat',
                'message' => 'Email tersebut sudah digunakan oleh akun lain.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }

        $updated = $this->masterModel->updateUser($userId, [
            'nama'     => $nama,
            'email'    => $email,
            'password' => $password,
            'no_hp'    => $noHp,
            'alamat'   => $alamat,
            'role'     => $role,
            'status'   => $status,
        ]);

        $_SESSION['flash'] = $updated
            ? ['type' => 'success', 'title' => 'Data Diperbarui', 'message' => "Data pengguna {$nama} berhasil diperbarui."]
            : ['type' => 'danger', 'title' => 'Gagal Memperbarui', 'message' => 'Terjadi gangguan saat memperbarui data pengguna.'];

        header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
        exit;
    }

    public function unblockUser(): void
    {
        AuthService::requireRole('admin');
        $userId = (int)($_POST['id_users'] ?? 0);

        if ($userId > 0 && $this->masterModel->unblockUser($userId)) {
            $_SESSION['flash'] = [
                'type'    => 'success',
                'title'   => 'Blokir Akun Dibuka',
                'message' => 'Status akun telah dikembalikan menjadi Aktif dan jumlah gagal login direset ke 0.',
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Membuka Blokir',
                'message' => 'Akun tidak ditemukan atau gagal diperbarui.',
            ];
        }

        header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
        exit;
    }

    public function deleteUser(): void
    {
        AuthService::requireRole('admin');
        $userId = (int)($_POST['id_users'] ?? 0);

        if ($userId > 0 && $this->masterModel->deleteUser($userId)) {
            $_SESSION['flash'] = [
                'type'    => 'success',
                'title'   => 'Pengguna Dihapus',
                'message' => 'Data akun pengguna berhasil dihapus dari basis data.',
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Menghapus Akun',
                'message' => 'Akun tidak dapat dihapus karena masih memiliki riwayat transaksi terkait.',
            ];
        }

        header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
        exit;
    }

    public function tarifMonitoring(): void
    {
        $user       = AuthService::requireRole('admin');
        $wasteTypes = $this->masterModel->getAllWasteTypes();
        $tariffs    = $this->masterModel->getAllWastePrices();
        $deposits   = $this->masterModel->getAllDepositsMonitoring();
        $pickups    = $this->masterModel->getAllPickupsMonitoring();

        $pageTitle      = 'Tarif Sampah & Monitoring - NabungSampah';
        $headerTitle    = 'Data Tarif Sampah & Monitoring';
        $headerSubtitle = 'Kelola tarif sampah kotor/bersih serta pantau seluruh transaksi setoran & penjemputan.';
        $activeMenu     = 'admin-tarif-monitoring';

        require __DIR__ . '/../../views/admin/tarif_monitoring.php';
    }

    public function storeTariff(): void
    {
        AuthService::requireRole('admin');

        $jenisId = (int)($_POST['jenis_id'] ?? 0);
        $kondisi = strtolower(trim($_POST['kondisi'] ?? ''));
        $harga   = (int)($_POST['harga'] ?? 0);
        $status  = trim($_POST['status'] ?? 'aktif');

        if ($jenisId <= 0 || !in_array($kondisi, ['bersih', 'kotor'], true) || $harga <= 0) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Input Tarif Tidak Valid',
                'message' => 'Pilih jenis sampah, kondisi (bersih/kotor), dan masukkan nominal harga (> Rp 0).',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
            exit;
        }

        $saved = $this->masterModel->createWastePrice($jenisId, $kondisi, $harga, $status);

        $_SESSION['flash'] = $saved
            ? ['type' => 'success', 'title' => 'Tarif Ditambahkan', 'message' => 'Data tarif sampah baru berhasil disimpan.']
            : ['type' => 'danger', 'title' => 'Tarif Sudah Ada', 'message' => 'Tarif untuk jenis sampah dan kondisi tersebut sudah terdaftar. Silakan gunakan tombol Edit.'];

        header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
        exit;
    }

    public function updateTariff(): void
    {
        AuthService::requireRole('admin');

        $idHarga = (int)($_POST['id_harga'] ?? 0);
        $jenisId = (int)($_POST['jenis_id'] ?? 0);
        $kondisi = strtolower(trim($_POST['kondisi'] ?? ''));
        $harga   = (int)($_POST['harga'] ?? 0);
        $status  = trim($_POST['status'] ?? 'aktif');

        if ($idHarga <= 0 || $jenisId <= 0 || !in_array($kondisi, ['bersih', 'kotor'], true) || $harga <= 0) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Memperbarui Tarif',
                'message' => 'Pastikan nominal harga lebih dari Rp 0 dan kondisi valid.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
            exit;
        }

        $updated = $this->masterModel->updateWastePrice($idHarga, $jenisId, $kondisi, $harga, $status);

        $_SESSION['flash'] = $updated
            ? ['type' => 'success', 'title' => 'Tarif Diperbarui', 'message' => 'Perubahan harga sampah berhasil disimpan dan langsung berlaku pada kalkulasi sistem.']
            : ['type' => 'danger', 'title' => 'Gagal Update', 'message' => 'Terjadi gangguan saat memperbarui data tarif.'];

        header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
        exit;
    }

    public function deleteTariff(): void
    {
        AuthService::requireRole('admin');
        $idHarga = (int)($_POST['id_harga'] ?? 0);

        if ($idHarga > 0 && $this->masterModel->deleteWastePrice($idHarga)) {
            $_SESSION['flash'] = [
                'type'    => 'success',
                'title'   => 'Tarif Dihapus',
                'message' => 'Entri tarif sampah berhasil dihapus.',
            ];
        } else {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Gagal Menghapus Tarif',
                'message' => 'Data tarif gagal dihapus.',
            ];
        }

        header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
        exit;
    }
}