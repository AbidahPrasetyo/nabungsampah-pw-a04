# NabungSampah - Website Pemetaan & Penjemputan Bank Sampah Puri Indah

Tugas Ujian Akhir Semester (UAS) Mata Kuliah **Pemrograman Web**  
Program Studi **D4 Manajemen Informatika** — Fakultas Vokasi, Universitas Negeri Surabaya (2026)

## Anggota Kelompok 4 (Kelas 2025A)
1. **Abidah Azka Zaen Prasetyo** (25091397018) — Arsitektur OOP, Database, Autentikasi, & Modul Warga
2. **M. Abdulloh Baarigh Harvarda** (25091397020) — Modul Pengelola Bank Sampah, Kurir Penjemputan, & Kalkulasi Tarif
3. **Lukman Hakim** (25091397029) — Modul Admin Master Data, Monitoring, Bagan Sistem, & Laporan

## Teknologi yang Digunakan
- **Frontend:** HTML5, CSS3, JavaScript (ES6), Bootstrap 5.3
- **Backend:** PHP Native berbasis Object-Oriented Programming (OOP) dengan **Composer PSR-4** (`App\`) tanpa framework PHP
- **Database:** MySQL / MariaDB (`database/db_nabungsampah.sql`)

## Cara Instalasi Lokal
1. Clone repositori ini ke folder `htdocs/` (XAMPP) atau `www/` (Laragon).
2. Jalankan `composer dump-autoload` pada terminal di dalam folder proyek.
3. Buat database `db_nabungsampah` di phpMyAdmin dan import file `database/db_nabungsampah.sql`.
4. Sesuaikan kredensial database pada `app/Config/Database.php` jika diperlukan.
5. Akses aplikasi melalui browser di `http://localhost/nabungsampah-pw-a04/`.