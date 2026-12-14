<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use Throwable;

class Deposit
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Mengambil seluruh daftar warga aktif untuk pilihan penyetor di dashboard Pengelola
     */
    public function getActiveWargaList(): array
    {
        $sql = 'SELECT id_users, nama, email, no_hp, alamat
                FROM users
                WHERE role = "warga" AND status = "aktif"
                ORDER BY nama ASC';

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Menyimpan transaksi setoran (header deposits + rincian deposit_items)
     * Jika berasal dari penjemputan kurir, sekaligus memperbarui status pickup_requests -> Selesai
     */
    public function createDepositTransaction(
        int $wargaId,
        int $petugasId,
        string $metode,
        array $calculation,
        ?int $pickupId = null
    ): int {
        try {
            $this->db->beginTransaction();

            $sqlHeader = 'INSERT INTO deposits
                            (warga_id, petugas_id, pickup_id, metode, tgl_setor, total_harga, potongan_jemput, total_bersih)
                          VALUES
                            (:warga_id, :petugas_id, :pickup_id, :metode, CURDATE(), :total_harga, :potongan_jemput, :total_bersih)';

            $stmtHeader = $this->db->prepare($sqlHeader);
            $stmtHeader->execute([
                'warga_id'        => $wargaId,
                'petugas_id'      => $petugasId,
                'pickup_id'       => $pickupId,
                'metode'          => $metode,
                'total_harga'     => $calculation['total_harga'],
                'potongan_jemput' => $calculation['potongan_jemput'],
                'total_bersih'    => $calculation['total_bersih'],
            ]);

            $depositId = (int)$this->db->lastInsertId();

            $sqlItem = 'INSERT INTO deposit_items
                            (deposit_id, jenis_id, kondisi, berat, harga_satuan, subtotal)
                        VALUES
                            (:deposit_id, :jenis_id, :kondisi, :berat, :harga_satuan, :subtotal)';
            $stmtItem = $this->db->prepare($sqlItem);

            foreach ($calculation['items'] as $item) {
                $stmtItem->execute([
                    'deposit_id'   => $depositId,
                    'jenis_id'     => $item['jenis_id'],
                    'kondisi'      => $item['kondisi'],
                    'berat'        => $item['berat'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal'     => $item['subtotal'],
                ]);
            }

            if ($pickupId !== null && $metode === 'Penjemputan') {
                $sqlPickup = 'UPDATE pickup_requests
                              SET status = "Selesai", kurir_id = :kurir_id
                              WHERE id_request = :id_request';
                $stmtPickup = $this->db->prepare($sqlPickup);
                $stmtPickup->execute([
                    'kurir_id'   => $petugasId,
                    'id_request' => $pickupId,
                ]);
            }

            $this->db->commit();
            return $depositId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Statistik ringkasan operasional untuk Dashboard Pengelola Bank Sampah
     */
    public function getPengelolaStats(): array
    {
        $sql = 'SELECT
                    COUNT(DISTINCT d.id_deposit) AS total_transaksi,
                    COALESCE(SUM(d.total_bersih), 0) AS total_nominal_bersih,
                    COALESCE((SELECT SUM(berat) FROM deposit_items), 0) AS total_berat_kg,
                    (SELECT COUNT(*) FROM users WHERE role = "warga" AND status = "aktif") AS total_warga
                FROM deposits d';

        $row = $this->db->query($sql)->fetch();

        return [
            'total_transaksi'      => (int)($row['total_transaksi'] ?? 0),
            'total_nominal_bersih' => (int)($row['total_nominal_bersih'] ?? 0),
            'total_berat_kg'       => (float)($row['total_berat_kg'] ?? 0),
            'total_warga'          => (int)($row['total_warga'] ?? 0),
        ];
    }

    /**
     * Mengambil seluruh daftar transaksi setoran beserta rincian item untuk halaman Riwayat Pengelola
     */
    public function getAllDepositsWithItems(): array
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
                    p.nama AS nama_petugas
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

    /**
     * Mengambil daftar tugas penjemputan berstatus Menunggu untuk Kurir
     */
    public function getPendingPickupTasks(): array
    {
        $sql = 'SELECT
                    pr.*,
                    u.nama AS nama_warga,
                    u.no_hp AS no_hp_warga
                FROM pickup_requests pr
                INNER JOIN users u ON pr.warga_id = u.id_users
                WHERE pr.status = "Menunggu"
                ORDER BY pr.tgl_request ASC, pr.id_request ASC';

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Mengambil riwayat tugas yang telah diselesaikan oleh Kurir tertentu
     */
    public function getCompletedTasksByKurir(int $kurirId): array
    {
        $sql = 'SELECT
                    pr.id_request,
                    pr.tgl_request,
                    pr.alamat_jemput,
                    pr.status,
                    u.nama AS nama_warga,
                    d.total_harga,
                    d.potongan_jemput,
                    d.total_bersih
                FROM pickup_requests pr
                INNER JOIN users u ON pr.warga_id = u.id_users
                LEFT JOIN deposits d ON pr.id_request = d.pickup_id
                WHERE pr.kurir_id = :kurir_id AND pr.status = "Selesai"
                ORDER BY pr.id_request DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['kurir_id' => $kurirId]);

        return $stmt->fetchAll();
    }

    /**
     * Mengambil detail satu tugas penjemputan berdasarkan id_request
     */
    public function getPickupTaskById(int $requestId): ?array
    {
        $sql = 'SELECT
                    pr.*,
                    u.nama AS nama_warga,
                    u.no_hp AS no_hp_warga
                FROM pickup_requests pr
                INNER JOIN users u ON pr.warga_id = u.id_users
                WHERE pr.id_request = :id_request
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_request' => $requestId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}