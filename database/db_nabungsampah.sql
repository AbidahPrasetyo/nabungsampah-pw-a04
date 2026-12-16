-- 1. Tabel users
CREATE DATABASE IF NOT EXISTS db_nabungsampah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_nabungsampah;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS deposit_items;
DROP TABLE IF EXISTS deposits;
DROP TABLE IF EXISTS pickup_requests;
DROP TABLE IF EXISTS waste_prices;
DROP TABLE IF EXISTS waste_types;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel users
CREATE TABLE users (
    id_users INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'warga',
    status VARCHAR(20) NOT NULL DEFAULT 'aktif',
    failed_attempts INT NOT NULL DEFAULT 0,
    last_login TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel waste_types (Dibatasi ketat hanya 3 jenis sampah daur ulang)
CREATE TABLE waste_types (
    id_jenis INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(50) NOT NULL,
    deskripsi TEXT NULL
) ENGINE=InnoDB;

-- 3. Tabel waste_prices (Tarif Sampah Bersih lebih mahal dari Sampah Kotor)
CREATE TABLE waste_prices (
    id_harga INT AUTO_INCREMENT PRIMARY KEY,
    jenis_id INT NOT NULL,
    kondisi VARCHAR(10) NOT NULL,
    harga INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aktif',
    CONSTRAINT fk_waste_prices_jenis FOREIGN KEY (jenis_id) REFERENCES waste_types(id_jenis) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel pickup_requests (Tarif penjemputan flat Rp2.000)
CREATE TABLE pickup_requests (
    id_request INT AUTO_INCREMENT PRIMARY KEY,
    warga_id INT NOT NULL,
    kurir_id INT NULL DEFAULT NULL,
    alamat_jemput TEXT NOT NULL,
    catatan TEXT NULL,
    tarif_jemput INT NOT NULL DEFAULT 2000,
    status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
    tgl_request DATE NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pickup_warga FOREIGN KEY (warga_id) REFERENCES users(id_users) ON DELETE CASCADE,
    CONSTRAINT fk_pickup_kurir FOREIGN KEY (kurir_id) REFERENCES users(id_users) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. Tabel deposits
CREATE TABLE deposits (
    id_deposit INT AUTO_INCREMENT PRIMARY KEY,
    warga_id INT NOT NULL,
    petugas_id INT NOT NULL,
    pickup_id INT NULL DEFAULT NULL,
    metode VARCHAR(20) NOT NULL,
    tgl_setor DATE NOT NULL,
    total_harga INT NOT NULL DEFAULT 0,
    potongan_jemput INT NOT NULL DEFAULT 0,
    total_bersih INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_deposits_warga FOREIGN KEY (warga_id) REFERENCES users(id_users) ON DELETE CASCADE,
    CONSTRAINT fk_deposits_petugas FOREIGN KEY (petugas_id) REFERENCES users(id_users) ON DELETE RESTRICT,
    CONSTRAINT fk_deposits_pickup FOREIGN KEY (pickup_id) REFERENCES pickup_requests(id_request) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. Tabel deposit_items
CREATE TABLE deposit_items (
    id_item INT AUTO_INCREMENT PRIMARY KEY,
    deposit_id INT NOT NULL,
    jenis_id INT NOT NULL,
    kondisi VARCHAR(10) NOT NULL,
    berat DECIMAL(10,2) NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal INT NOT NULL,
    CONSTRAINT fk_items_deposit FOREIGN KEY (deposit_id) REFERENCES deposits(id_deposit) ON DELETE CASCADE,
    CONSTRAINT fk_items_jenis FOREIGN KEY (jenis_id) REFERENCES waste_types(id_jenis) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================================
-- DATA AWAL (SEEDER) UNTUK PENGUJIAN SISTEM
-- Password default untuk semua akun di bawah: password
-- ==========================================================
INSERT INTO users (id_users, nama, email, password, role, no_hp, alamat, created_at)
VALUES 
(
    1,
    'Administrator Sistem',
    'admin@nabungsampah.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    '081200000001',
    'Kantor Pusat NabungSampah',
    NOW()
),
(
    2,
    'Pengelola Bank Sampah',
    'pengelola@nabungsampah.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'pengelola',
    '081200000002',
    'Unit Bank Sampah Melati',
    NOW()
),
(
    3,
    'Kurir Penjemputan',
    'kurir@nabungsampah.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'kurir',
    '081200000003',
    'Pos Operasional Kurir',
    NOW()
),
(
    4,
    'Abidah Azka',
    'warga@nabungsampah.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'warga',
    '081234567890',
    'Komplek Perumahan Puri Indah Blok A-04',
    NOW()
)
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO waste_types (id_jenis, nama_jenis, deskripsi) VALUES
(1, 'Botol Plastik', 'Botol kemasan minuman berbahan plastik PET/HDPE'),
(2, 'Galon Plastik', 'Galon air mineral bekas berbahan plastik keras'),
(3, 'Kardus', 'Kardus kemasan karton kering tidak basah/berminyak');

INSERT INTO waste_prices (jenis_id, kondisi, harga, status) VALUES
(1, 'bersih', 3000, 'aktif'),
(1, 'kotor', 2000, 'aktif'),
(2, 'bersih', 4000, 'aktif'),
(2, 'kotor', 2500, 'aktif'),
(3, 'bersih', 2500, 'aktif'),
(3, 'kotor', 2000, 'aktif');

-- Data dummy riwayat setoran & request penjemputan milik Warga (id_users = 4)
INSERT INTO pickup_requests (id_request, warga_id, kurir_id, alamat_jemput, catatan, tarif_jemput, status, tgl_request) VALUES
(1, 4, 3, 'Komplek Perumahan Puri Indah Blok A-04', 'Botol Plastik bersih 1 karung', 2000, 'Selesai', '2026-10-12'),
(2, 4, 3, 'Komplek Perumahan Puri Indah Blok A-04', 'Galon Plastik bersih 2 buah', 2000, 'Selesai', '2026-09-28'),
(3, 4, NULL, 'Komplek Perumahan Puri Indah Blok A-04', 'Kardus bekas pindahan & botol plastik di teras', 2000, 'Menunggu', CURDATE());

INSERT INTO deposits (id_deposit, warga_id, petugas_id, pickup_id, metode, tgl_setor, total_harga, potongan_jemput, total_bersih) VALUES
(1, 4, 3, 1, 'Penjemputan', '2026-10-12', 15000, 2000, 17000),
(2, 4, 2, NULL, 'Langsung', '2026-10-05', 16400, 0, 16400),
(3, 4, 3, 2, 'Penjemputan', '2026-09-28', 10000, 2000, 12000);

INSERT INTO deposit_items (deposit_id, jenis_id, kondisi, berat, harga_satuan, subtotal) VALUES
(1, 1, 'bersih', 5.00, 3000, 15000),
(2, 3, 'kotor', 8.20, 2000, 16400),
(3, 2, 'bersih', 2.50, 4000, 10000);