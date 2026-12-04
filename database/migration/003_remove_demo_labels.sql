-- ============================================================================
-- Migrasi 003: Membersihkan Label [DEMO] pada Data Awal di Database
-- Lokasi: database/migrations/003_remove_demo_labels.sql
-- Jalankan di tab SQL phpMyAdmin apabila database sudah di-import sebelumnya.
-- ============================================================================

USE `db_toko_baju`;

UPDATE `users`
SET `name` = TRIM(REPLACE(`name`, '[DEMO] ', ''))
WHERE `name` LIKE '%[DEMO]%';

UPDATE `products`
SET `name` = TRIM(REPLACE(`name`, '[DEMO] ', '')),
    `description` = TRIM(REPLACE(`description`, 'Data demo: ', ''))
WHERE `name` LIKE '%[DEMO]%' OR `description` LIKE '%Data demo:%';

UPDATE `sales`
SET `invoice_number` = REPLACE(`invoice_number`, 'INV-DEMO-', 'INV-')
WHERE `invoice_number` LIKE 'INV-DEMO-%';

UPDATE `sale_details`
SET `product_name_snapshot` = TRIM(REPLACE(`product_name_snapshot`, '[DEMO] ', ''))
WHERE `product_name_snapshot` LIKE '%[DEMO]%';

UPDATE `stock_movements`
SET `movement_code` = REPLACE(`movement_code`, 'STK-DEMO-', 'STK-20261120-'),
    `notes` = TRIM(REPLACE(REPLACE(`notes`, '[DATA DEMO] ', ''), 'INV-DEMO-', 'INV-'))
WHERE `movement_code` LIKE 'STK-DEMO-%' OR `notes` LIKE '%[DATA DEMO]%';
