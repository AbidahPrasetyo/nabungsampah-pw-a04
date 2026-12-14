<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use Throwable;

class WasteMaster
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function getAdminSummary(): array
    {
        $sqlUsers = 'SELECT
                        COUNT(CASE WHEN role = "warga" THEN 1 END) AS total_warga,
                        COUNT(CASE WHEN role = "pengelola" THEN 1 END) AS total_pengelola,
                        COUNT(CASE WHEN role = "kurir" THEN 1 END) AS total_kurir,
                        COUNT(CASE WHEN status = "diblokir" THEN 1 END) AS total_diblokir
                     FROM users';
        $userStats = $this->db->query($sqlUsers)->fetch() ?: [];

        $sqlTrans = 'SELECT
                        COUNT(*) AS total_setoran,
                        COALESCE(SUM(total_bersih), 0) AS total_nominal_bersih
                     FROM deposits';
        $transStats = $this->db->query($sqlTrans)->fetch() ?: [];

        $sqlPickup = 'SELECT
                        COUNT(CASE WHEN status = "Menunggu" THEN 1 END) AS pickup_menunggu,
                        COUNT(CASE WHEN status = "Selesai" THEN 1 END) AS pickup_selesai
                      FROM pickup_requests';
        $pickupStats = $this->db->query($sqlPickup)->fetch() ?: [];

        return [
            'total_warga'          => (int)($userStats['total_warga'] ?? 0),
            'total_pengelola'      => (int)($userStats['total_pengelola'] ?? 0),
            'total_kurir'          => (int)($userStats['total_kurir'] ?? 0),
            'total_diblokir'       => (int)($userStats['total_diblokir'] ?? 0),
            'total_setoran'        => (int)($transStats['total_setoran'] ?? 0),
            'total_nominal_bersih' => (int)($transStats['total_nominal_bersih'] ?? 0),
            'pickup_menunggu'      => (int)($pickupStats['pickup_menunggu'] ?? 0),
            'pickup_selesai'       => (int)($pickupStats['pickup_selesai'] ?? 0),
        ];
    }

    public function getUsersByRoles(array $roles = ['warga', 'pengelola', 'kurir']): array
    {
        $placeholders = implode(',', array_fill(0, count($roles), '?'));
        $sql = "SELECT id_users, nama, email, no_hp, alamat, role, status, failed_attempts, last_login, created_at
                FROM users
                WHERE role IN ({$placeholders})
                ORDER BY FIELD(role, 'pengelola', 'kurir', 'warga'), nama ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($roles);

        return $stmt->fetchAll();
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $stmt = $this->db->prepare('SELECT id_users FROM users WHERE email = :email AND id_users != :id LIMIT 1');
            $stmt->execute(['email' => $email, 'id' => $excludeUserId]);
        } else {
            $stmt = $this->db->prepare('SELECT id_users FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
        }

        return $stmt->fetch() !== false;
    }

    public function createUser(array $data): bool
    {
        $sql = 'INSERT INTO users (nama, email, password, no_hp, alamat, role, status, failed_attempts)
                VALUES (:nama, :email, :password, :no_hp, :alamat, :role, :status, 0)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'no_hp'    => $data['no_hp'],
            'alamat'   => $data['alamat'],
            'role'     => $data['role'],
            'status'   => $data['status'] ?? 'aktif',
        ]);
    }

    public function updateUser(int $userId, array $data): bool
    {
        if (!empty($data['password'])) {
            $sql = 'UPDATE users
                    SET nama = :nama, email = :email, password = :password, no_hp = :no_hp, alamat = :alamat, role = :role, status = :status
                    WHERE id_users = :id AND role != "admin"';
            $params = [
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'no_hp'    => $data['no_hp'],
                'alamat'   => $data['alamat'],
                'role'     => $data['role'],
                'status'   => $data['status'],
                'id'       => $userId,
            ];
        } else {
            $sql = 'UPDATE users
                    SET nama = :nama, email = :email, no_hp = :no_hp, alamat = :alamat, role = :role, status = :status
                    WHERE id_users = :id AND role != "admin"';
            $params = [
                'nama'   => $data['nama'],
                'email'  => $data['email'],
                'no_hp'  => $data['no_hp'],
                'alamat' => $data['alamat'],
                'role'   => $data['role'],
                'status' => $data['status'],
                'id'     => $userId,
            ];
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function unblockUser(int $userId): bool
    {
        $sql = 'UPDATE users
                SET status = "aktif", failed_attempts = 0
                WHERE id_users = :id AND role != "admin"';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $userId]);
    }

    public function deleteUser(int $userId): bool
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM users WHERE id_users = :id AND role != "admin"');
            return $stmt->execute(['id' => $userId]);
        } catch (Throwable $e) {
            return false;
        }
    }

    public function getAllWasteTypes(): array
    {
        return $this->db->query('SELECT * FROM waste_types ORDER BY id_jenis ASC')->fetchAll();
    }

    public function getAllWastePrices(): array
    {
        $sql = 'SELECT
                    wp.id_harga,
                    wp.jenis_id,
                    wt.nama_jenis,
                    wt.deskripsi,
                    wp.kondisi,
                    wp.harga,
                    wp.status
                FROM waste_prices wp
                INNER JOIN waste_types wt ON wp.jenis_id = wt.id_jenis
                ORDER BY wt.id_jenis ASC, FIELD(wp.kondisi, "bersih", "kotor")';

        return $this->db->query($sql)->fetchAll();
    }

    public function createWastePrice(int $jenisId, string $kondisi, int $harga, string $status = 'aktif'): bool
    {
        $check = $this->db->prepare('SELECT id_harga FROM waste_prices WHERE jenis_id = :jenis_id AND kondisi = :kondisi LIMIT 1');
        $check->execute(['jenis_id' => $jenisId, 'kondisi' => $kondisi]);
        if ($check->fetch()) {
            return false;
        }

        $sql = 'INSERT INTO waste_prices (jenis_id, kondisi, harga, status)
                VALUES (:jenis_id, :kondisi, :harga, :status)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'jenis_id' => $jenisId,
            'kondisi'  => $kondisi,
            'harga'    => $harga,
            'status'   => $status,
        ]);
    }

    public function updateWastePrice(int $idHarga, int $jenisId, string $kondisi, int $harga, string $status): bool
    {
        $sql = 'UPDATE waste_prices
                SET jenis_id = :jenis_id, kondisi = :kondisi, harga = :harga, status = :status
                WHERE id_harga = :id_harga';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'jenis_id' => $jenisId,
            'kondisi'  => $kondisi,
            'harga'    => $harga,
            'status'   => $status,
            'id_harga' => $idHarga,
        ]);
    }

    public function deleteWastePrice(int $idHarga): bool
    {
        $stmt = $this->db->prepare('DELETE FROM waste_prices WHERE id_harga = :id_harga');
        return $stmt->execute(['id_harga' => $idHarga]);
    }

    public function getAllDepositsMonitoring(): array
    {
        $sql = 'SELECT
                    d.id_deposit,
                    d.tgl_setor,
                    d.metode,
                    d.total_harga,
                    d.potongan_jemput,
                    d.total_bersih,
                    w.nama AS nama_warga,
                    w.alamat AS alamat_warga,
                    p.nama AS nama_petugas,
                    p.role AS role_petugas
                FROM deposits d
                INNER JOIN users w ON d.warga_id = w.id_users
                INNER JOIN users p ON d.petugas_id = p.id_users
                ORDER BY d.tgl_setor DESC, d.id_deposit DESC';

        $deposits = $this->db->query($sql)->fetchAll();

        $stmtItems = $this->db->prepare(
            'SELECT di.*, wt.nama_jenis
             FROM deposit_items di
             INNER JOIN waste_types wt ON di.jenis_id = wt.id_jenis
             WHERE di.deposit_id = :deposit_id
             ORDER BY di.id_item ASC'
        );

        foreach ($deposits as &$dep) {
            $stmtItems->execute(['deposit_id' => $dep['id_deposit']]);
            $dep['items'] = $stmtItems->fetchAll();
        }
        unset($dep);

        return $deposits;
    }

    public function getAllPickupsMonitoring(): array
    {
        $sql = 'SELECT
                    pr.id_request,
                    pr.tgl_request,
                    pr.alamat_jemput,
                    pr.catatan,
                    pr.tarif_jemput,
                    pr.status,
                    w.nama AS nama_warga,
                    w.no_hp AS no_hp_warga,
                    k.nama AS nama_kurir
                FROM pickup_requests pr
                INNER JOIN users w ON pr.warga_id = w.id_users
                LEFT JOIN users k ON pr.kurir_id = k.id_users
                ORDER BY FIELD(pr.status, "Menunggu", "Selesai"), pr.tgl_request DESC, pr.id_request DESC';

        return $this->db->query($sql)->fetchAll();
    }
}