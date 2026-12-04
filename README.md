# FADILLAH STORE

**Sistem Informasi Manajemen Stok dan Penjualan Toko Pakaian**  
Objek: Toko Fadillah, Lewa-Lewa (Penjualan Pakaian Laki-Laki)

---

## Teknologi yang Digunakan
- **Backend:** PHP Native (Arsitektur MVC, PHP 8.x direkomendasikan)
- **Database:** MySQL / MariaDB dengan PHP PDO (Prepared Statements)
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript, Bootstrap Icons / Lucide Icons
- **Server Lokal:** XAMPP (Apache + MySQL + phpMyAdmin)

---

## Status Tahap Pengembangan Saat Ini
- [x] **Tahap 1:** Analisis kebutuhan, arsitektur MVC, rancangan database 3NF, ERD, dan struktur folder (`docs_hki/01_analisis_dan_rancangan_tahap_1.md`)
- [x] **Tahap 2:** Implementasi database SQL (`database/db_toko_baju.sql`) dan koneksi PDO (`app/config/Config.php`, `app/config/Database.php`)
- [x] **Tahap 3:** Autentikasi login/logout, session aman, proteksi CSRF & role (Admin/Kasir), dan manajemen akun kasir (`Auth.php`, `AuthController.php`, `UserController.php`)
- [x] **Tahap 4:** Layout utama reusable (sidebar role-based, breadcrumb, profil dropdown) serta Dashboard Admin & Dashboard Kasir terhubung database (`ProductVariant.php`, `Sale.php`, `DashboardController.php`)
- [x] **Tahap 5:** CRUD Master Data Kategori, Produk, Variasi Warna/Ukuran (`S–XXL` & `28–38`), Pencarian Stok Cepat, dan Penyesuaian Stok dengan audit `stock_movements` (`CategoryController.php`, `ProductController.php`, `VariantController.php`, `StockController.php`)
- [x] **Tahap 6:** Sistem Transaksi Penjualan Tunai (POS Kasir), keranjang multi-item, validasi pembayaran tunai & kembalian, pengurangan stok atomik (`FOR UPDATE`), dan cetak struk (`SaleController.php`, `Sale.php`, `sales/create.php`, `sales/show.php`)
- [x] **Tahap 7:** Laporan & Rekapitulasi (Dashboard Laporan, Laporan Penjualan, Produk Terlaris, Stok & Valuasi Modal, Pergerakan Stok, Riwayat Kasir, serta Export Excel/PDF & Cetak) (`Report.php`, `ReportController.php`, `ReportExporter.php`)
- [ ] **Tahap 8–10:** Penyempurnaan, Pengujian Menyeluruh, dan Dokumentasi HKI Program Komputer

---

## Cara Membuat Database & Menghubungkannya ke PHP (XAMPP)

### 1. Salin Folder Proyek ke `htdocs`
Salin folder `fadillah-store` ke direktori `htdocs` XAMPP Anda:
- **Windows:** `C:\xampp\htdocs\fadillah-store`
- **macOS:** `/Applications/XAMPP/htdocs/fadillah-store`
- **Linux:** `/opt/lampp/htdocs/fadillah-store`

### 2. Jalankan Apache dan MySQL di XAMPP Control Panel
1. Buka **XAMPP Control Panel**.
2. Klik **Start** pada modul **Apache** dan **MySQL**.

### 3. Buat & Import Database via phpMyAdmin
1. Buka browser dan akses `http://localhost/phpmyadmin`.
2. Klik menu **Import** pada bagian atas (atau buat database `db_toko_baju` terlebih dahulu dengan collation `utf8mb4_unicode_ci`).
3. Klik **Choose File** lalu pilih file:
   `fadillah-store/database/db_toko_baju.sql`
4. Klik tombol **Import / Go** di bagian bawah halaman.
   *(Jika Anda sudah meng-import database sejak Tahap 2/3, jalankan query pada `database/migrations/001_update_demo_passwords.sql` dan `database/migrations/002_add_cash_payment_columns.sql` di tab SQL phpMyAdmin.)*
5. Pastikan terdapat **7 tabel**:
   - `users`
   - `categories`
   - `products`
   - `product_variants`
   - `stock_movements`
   - `sales`
   - `sale_details`

### 4. Periksa Konfigurasi Koneksi (`app/config/Config.php`)
Buka `fadillah-store/app/config/Config.php` dan pastikan pengaturannya sesuai dengan XAMPP Anda:
```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_toko_baju');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP kosong; isi jika MySQL Anda memakai password
```

### 5. Opsional: Instalasi Library Export Excel & PDF via Composer
Secara bawaan, tombol **Export Excel** dan **Export PDF** sudah langsung berfungsi menggunakan generator PHP Native bawaan di `app/core/ReportExporter.php`. Jika Anda ingin menghasilkan format `.xlsx` (PhpSpreadsheet) dan rendering HTML ke PDF (Dompdf) secara penuh:
1. Pastikan **Composer** sudah terinstal di komputer Anda.
2. Buka terminal di folder `fadillah-store/`, lalu jalankan:
```bash
composer install
```
3. Folder `vendor/` akan terbentuk dan otomatis dideteksi oleh `ReportExporter.php`.

### 6. Jalankan Aplikasi
Buka browser dan kunjungi:
`http://localhost/fadillah-store/`

---

## Akun Awal Sistem
Password akun bawaan telah di-hash menggunakan bcrypt pada tabel `users`:
- **Admin** — Username: `admin` | Password: `Admin123!`
- **Kasir** — Username: `kasir` | Password: `Kasir123!`
*(Segera ubah kata sandi melalui menu Akun Kasir atau phpMyAdmin sebelum digunakan secara operasional.)*
