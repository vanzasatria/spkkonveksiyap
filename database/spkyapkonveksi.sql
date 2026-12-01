-- SPK YAP KONVEKSI - Database SQL untuk Import Langsung ke XAMPP phpMyAdmin
-- Buat database dan import file ini jika tidak ingin menjalankan artisan migrate

CREATE DATABASE IF NOT EXISTS `spkyapkonveksi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `spkyapkonveksi`;

-- Catatan: Setelah menjalankan `composer install`, disarankan menjalankan:
-- C:\xampp\php\php.exe artisan migrate --seed
-- agar seluruh tabel, foreign key, dan data seeder terpasang otomatis.
