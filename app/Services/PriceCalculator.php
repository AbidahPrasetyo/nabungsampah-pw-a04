<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use PDO;

class PriceCalculator
{
    public const ONGKOS_JEMPUT_FLAT = 2000;
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Mengambil matriks tarif aktif untuk seluruh jenis sampah (kondisi bersih & kotor)
     */
    public function getActivePriceMap(): array
    {
        $sql = 'SELECT
                    wt.id_jenis,
                    wt.nama_jenis,
                    wp.kondisi,
                    wp.harga
                FROM waste_types wt
                INNER JOIN waste_prices wp ON wt.id_jenis = wp.jenis_id
                WHERE wp.status = "aktif"
                ORDER BY wt.id_jenis ASC';

        $rows = $this->db->query($sql)->fetchAll();
        $map  = [];

        foreach ($rows as $row) {
            $jenisId   = (int)$row['id_jenis'];
            $kondisi   = strtolower((string)$row['kondisi']);
            $map[$jenisId]['nama_jenis']      = $row['nama_jenis'];
            $map[$jenisId]['tarif'][$kondisi] = (int)$row['harga'];
        }

        return $map;
    }

    /**
     * Menghitung rincian multi-item setoran, total harga kotor/bersih, dan potongan ongkos jemput
     *
     * @param array  $rawItems Array berisi ['jenis_id' => int, 'kondisi' => 'bersih'|'kotor', 'berat' => float]
     * @param string $metode   'Langsung' atau 'Penjemputan'
     */
    public function calculateDeposit(array $rawItems, string $metode = 'Langsung'): array
    {
        $priceMap      = $this->getActivePriceMap();
        $calculated    = [];
        $totalHarga    = 0;

        foreach ($rawItems as $item) {
            $jenisId = (int)($item['jenis_id'] ?? 0);
            $kondisi = strtolower(trim((string)($item['kondisi'] ?? '')));
            $berat   = (float)($item['berat'] ?? 0);

            if ($jenisId <= 0 || !in_array($kondisi, ['bersih', 'kotor'], true) || $berat <= 0) {
                continue;
            }

            if (!isset($priceMap[$jenisId]['tarif'][$kondisi])) {
                continue;
            }

            $hargaSatuan = (int)$priceMap[$jenisId]['tarif'][$kondisi];
            $subtotal    = (int)round($berat * $hargaSatuan);
            $totalHarga += $subtotal;

            $calculated[] = [
                'jenis_id'     => $jenisId,
                'nama_jenis'   => $priceMap[$jenisId]['nama_jenis'],
                'kondisi'      => $kondisi,
                'berat'        => round($berat, 2),
                'harga_satuan' => $hargaSatuan,
                'subtotal'     => $subtotal,
            ];
        }

        $potonganJemput = ($metode === 'Penjemputan') ? self::ONGKOS_JEMPUT_FLAT : 0;
        $totalBersih    = max(0, $totalHarga - $potonganJemput);

        return [
            'items'           => $calculated,
            'total_harga'     => $totalHarga,
            'potongan_jemput' => $potonganJemput,
            'total_bersih'    => $totalBersih,
        ];
    }
}