# LauKita Catering - Aplikasi Web Manajemen Katering

Aplikasi web manajemen katering profesional dengan dukungan multi-role (**Owner**, **Juru Masak**, **Karyawan**, dan **Pelanggan**) menggunakan Laravel, PostgreSQL, Tailwind CSS, Chart.js, dan Lucide SVG Icons.

## 1. Konfigurasi Database PostgreSQL (`.env`)

Secara default, file `.env` telah dikonfigurasi untuk **PostgreSQL**:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ayamqu_catering
DB_USERNAME=postgres
DB_PASSWORD=
```

Pastikan service PostgreSQL aktif dan database `ayamqu_catering` sudah dibuat, kemudian jalankan:

```bash
php artisan migrate:fresh --seed
```

*(Catatan Development: Apabila service PostgreSQL lokal sedang belum aktif, Anda juga dapat menjalankan migrasi/seeder atau pengujian otomatis dengan SQLite melalui `php -d extension=pdo_sqlite -d extension=sqlite3 artisan migrate:fresh --seed --database=sqlite`)*

## 2. Menjalankan Aplikasi

```bash
npm run build
php artisan serve
```

Buka `http://localhost:8000` di browser.

## 3. Akun Demo Development

Seluruh akun demo menggunakan password: `password123`

| Role | Nama | Email | Hak Akses Utama |
|---|---|---|---|
| **Owner** | H. Ifnu Setiawan | `owner@ayamqu.id` | Akses penuh: Dashboard, Pesanan, Kalender, Produk, Resep & HPP, Produksi & Rekap Bahan, Inventory, Pembelian, Pengeluaran, Keuangan (Laba Rugi & Cashflow), 11 Laporan, Karyawan, Pelanggan, Pengaturan, Audit Log |
| **Juru Masak** | Ibu Siti Aminah | `dapur@ayamqu.id` | Dashboard Dapur, Rekap Produksi Harian, Rekap Kebutuhan Bahan Otomatis, Checklist 6 Tahap Produksi, Catatan Produksi (Tanpa akses keuangan/laba) |
| **Karyawan 1** | Rizky Pratama | `karyawan1@ayamqu.id` | Tugas Belanja Bahan & Pencatatan Nota Pembelian |
| **Karyawan 2** | Dewi Lestari | `karyawan2@ayamqu.id` | Tugas Persiapan Bahan & Dapur |
| **Karyawan 3** | Bagus Saputra | `karyawan3@ayamqu.id` | Tugas Packing Pesanan |
| **Karyawan 4** | Agus Purnomo | `karyawan4@ayamqu.id` | Tugas Pengiriman & Dokumentasi Pesanan |
| **Pelanggan** | Andi Wijaya | `pelanggan@ayamqu.id` | Riwayat Pesanan, Pembayaran DP, Pelacakan Status (Pelanggan juga dapat memesan langsung tanpa akun) |

## 4. Menjalankan Automated Tests

```bash
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit -c phpunit.xml --filter=AyamQuCateringTest
```
