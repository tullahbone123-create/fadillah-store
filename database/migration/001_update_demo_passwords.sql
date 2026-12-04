-- ============================================================================
-- Migration 001 (Tahap 3): Pembaruan Password Akun Demo sesuai Spesifikasi Tahap 3
-- Jalankan query ini di phpMyAdmin apabila database Tahap 2 sudah terlanjur di-import.
--   admin -> Admin123!
--   kasir -> Kasir123!
-- ============================================================================

USE `db_toko_baju`;

UPDATE `users`
SET `password` = '$2y$12$fH/6mYz2Q0RcRqViaYNcgeVSfCXGzhOm1wFfcUOMDE73fEVhvRidO'
WHERE `username` = 'admin';

UPDATE `users`
SET `password` = '$2y$12$OdV1XUptFVrfvkJdFKKXtOHtd5zQ5Dckj1woIK0N7JQTZGzm8.u6e'
WHERE `username` = 'kasir';
