<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class PickupRequest
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function getWargaSummary(int $wargaId): array
    {
        // 1. Total Saldo Terkumpul & Saldo Bulan Ini
        $stmtSaldo = $this->db->prepare(
            'SELECT
                COALESCE(SUM(total_bersih), 0) AS total_saldo,
                COALESCE(SUM(CASE WHEN MONTH(tgl_setor) = MONTH(CURDATE()) AND YEAR(tgl_setor) = YEAR(CURDATE()) THEN total_bersih ELSE 0 END), 0) AS saldo_bulan_ini
             FROM deposits
             WHERE warga_id = :warga_id'
        );
        $stmtSaldo->execute(['warga_id' => $wargaId]);
        $saldoRow = $stmtSaldo->fetch() ?: ['total_saldo' => 0, 'saldo_bulan_ini' => 0];

        // 2. Total Berat Sampah Bersih & Kotor (Kg)
        $stmtBerat = $this->db->prepare(
            'SELECT
                COALESCE(SUM(CASE WHEN di.kondisi = "bersih" THEN di.berat ELSE 0 END), 0) AS berat_bersih,
                COALESCE(SUM(CASE WHEN di.kondisi = "kotor" THEN di.berat ELSE 0 END), 0) AS berat_kotor
             FROM deposit_items di
             INNER JOIN deposits d ON di.deposit_id = d.id_deposit
             WHERE d.warga_id = :warga_id'
        );
        $stmtBerat->execute(['warga_id' => $wargaId]);
        $beratRow = $stmtBerat->fetch() ?: ['berat_bersih' => 0, 'berat_kotor' => 0];

        // 3. Jumlah Request Penjemputan Status Menunggu
        $stmtPending = $this->db->prepare(
            'SELECT COUNT(*) AS jumlah FROM pickup_requests WHERE warga_id = :warga_id AND status = "Menunggu"'
        );
        $stmtPending->execute(['warga_id' => $wargaId]);
        $pendingCount = (int)($stmtPending->fetch()['jumlah'] ?? 0);

        return [
            'total_saldo'     => (int)$saldoRow['total_saldo'],
            'saldo_bulan_ini' => (int)$saldoRow['saldo_bulan_ini'],
            'berat_bersih'    => (float)$beratRow['berat_bersih'],
            'berat_kotor'     => (float)$beratRow['berat_kotor'],
            'pending_count'   => $pendingCount,
        ];
    }

    public function getWasteTariffs(): array
    {
        $sql = 'SELECT
                    wt.id_jenis,
                    wt.nama_jenis,
                    wt.deskripsi,
                    MAX(CASE WHEN wp.kondisi = "bersih" THEN wp.harga ELSE 0 END) AS harga_bersih,
                    MAX(CASE WHEN wp.kondisi = "kotor" THEN wp.harga ELSE 0 END) AS harga_kotor
                FROM waste_types wt
                LEFT JOIN waste_prices wp ON wt.id_jenis = wp.jenis_id AND wp.status = "aktif"
                GROUP BY wt.id_jenis, wt.nama_jenis, wt.deskripsi
                ORDER BY wt.id_jenis ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function getDepositHistoryByWarga(int $wargaId, ?int $limit = null): array
    {
        $sql = 'SELECT
                    d.id_deposit,
                    d.tgl_setor,
                    d.metode,
                    d.total_harga,
                    d.potongan_jemput,
                    d.total_bersih,
                    wt.nama_jenis,
                    di.kondisi,
                    di.berat,
                    di.harga_satuan,
                    di.subtotal
                FROM deposits d
                INNER JOIN deposit_items di ON d.id_deposit = di.deposit_id
                INNER JOIN waste_types wt ON di.jenis_id = wt.id_jenis
                WHERE d.warga_id = :warga_id
                ORDER BY d.tgl_setor DESC, d.id_deposit DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int)$limit;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['warga_id' => $wargaId]);

        return $stmt->fetchAll();
    }

    public function getRequestsByWarga(int $wargaId): array
    {
        $sql = 'SELECT pr.*, u.nama AS nama_kurir
                FROM pickup_requests pr
                LEFT JOIN users u ON pr.kurir_id = u.id_users
                WHERE pr.warga_id = :warga_id
                ORDER BY pr.created_at DESC, pr.id_request DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['warga_id' => $wargaId]);

        return $stmt->fetchAll();
    }

    public function createPickupRequest(int $wargaId, string $alamatJemput, string $catatan): bool
    {
        $sql = 'INSERT INTO pickup_requests (warga_id, kurir_id, alamat_jemput, catatan, tarif_jemput, status, tgl_request)
                VALUES (:warga_id, NULL, :alamat_jemput, :catatan, 2000, "Menunggu", CURDATE())';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'warga_id'      => $wargaId,
            'alamat_jemput' => $alamatJemput,
            'catatan'       => $catatan,
        ]);
    }
}