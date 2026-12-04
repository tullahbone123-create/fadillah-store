-- ============================================================================
-- Migrasi 002: Penambahan Kolom Uang Diterima & Kembalian pada Tabel sales
-- Lokasi: database/migrations/002_add_cash_payment_columns.sql
-- Jalankan di tab SQL phpMyAdmin jika database sudah di-import sejak Tahap 2.
-- ============================================================================

USE `db_toko_baju`;

ALTER TABLE `sales`
  ADD COLUMN `cash_received` DECIMAL(12,2) NULL AFTER `total_amount`,
  ADD COLUMN `change_amount` DECIMAL(12,2) NULL AFTER `cash_received`;

-- Isi nilai default untuk data transaksi demo Tahap 2
UPDATE `sales`
SET `cash_received` = `total_amount`,
    `change_amount` = 0.00
WHERE `cash_received` IS NULL;
