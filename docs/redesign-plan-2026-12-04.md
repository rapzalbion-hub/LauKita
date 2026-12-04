# Rencana Redesign LauKita Catering

## Audit

- Pelanggan menggunakan `resources/views/components/customer-layout.blade.php`; halaman: `customer/{home,menu,product-detail,cart,checkout,payment,tracking,my-orders}.blade.php`, `auth/{login,register,confirm-password,forgot-password,reset-password,verify-email}.blade.php`, dan `profile/{edit,partials/*}.blade.php`.
- Owner, juru masak, dan karyawan memakai `resources/views/components/dashboard-layout.blade.php`; halaman owner ada di `owner/{dashboard,orders,calendar,products,recipes,production,inventory,purchases,expenses,finance,reports,employees,customers,settings}`, dapur di `kitchen/{dashboard,ingredients}`, karyawan di `employee/dashboard`.
- Ikon sudah berupa SVG stroke di `components/icon.blade.php`; tabel, formulir, status, logo, dan layout diwariskan oleh komponen Blade bersama. Frontend dibangun dengan Tailwind/Vite.
- Foto lokal di `public/images/` mencakup ayam bakar utuh dan ayam dengan telur/sayur. Sumber isi Paket C di `database/seeders/DatabaseSeeder.php` sudah menyatakan ayam bakar utuh, sayur, telur, puding, tanpa nasi; harga tetap diambil dari model/database.
- Tidak ada route terpisah untuk tiap jenis tugas karyawan atau supplier; fungsi tersebut muncul pada dashboard tugas, pembelian, dan persediaan. Rute dan controller tidak akan diubah.

## Arah visual

Warm Indonesian Catering: Poppins, latar warm cream, teks dark brown, tombol utama warm brown dengan teks putih, terracotta sebagai aksen, soft orange untuk bidang penekanan dengan teks dark brown. Border memakai #EADCCB. Success, info, warning, danger mengikuti warna yang diberikan. Area internal memakai sidebar dark brown dan konten kerja terang; tabel dan formulir menjadi permukaan utama, sementara panel/card hanya untuk kelompok yang memang perlu dipisahkan. Foto makanan lokal dipakai dengan alt text dan ukuran responsif.

## Urutan implementasi

1. Tetapkan token warna, font Poppins, focus state, tabel/form/status responsif, dan ikon Lucide-style SVG di CSS/Tailwind serta komponen bersama.
2. Redesign shell pelanggan, shell dashboard internal, shell guest/profil; benahi navigasi mobile dan logo teks LauKita.
3. Redesign halaman pelanggan dan auth/profil; pastikan Paket C menampilkan konten dari data produk, termasuk tanda Tanpa Nasi, tanpa harga statis.
4. Redesign seluruh halaman owner, dapur, dan karyawan; gunakan shell dan komponen bersama tanpa mengubah nama field, action, route, controller, atau izin.
5. Sesuaikan branding panel Filament yang masih aktif tanpa mengubah resource actions/permissions.
6. Verifikasi aset, audit perubahan tampilan, jalankan build, kompilasi Blade, smoke test route/fitur yang tersedia, dan tinjau responsivitas pada breakpoint desktop/tablet/mobile.

## Batas

## Hasil verifikasi

- `npm run build`: berhasil.
- `php artisan view:cache`: berhasil.
- Beranda lokal: HTTP 200; nama LauKita dan label Paket C tanpa nasi ditemukan pada HTML.
- `AyamQuCateringTest`: 15 tes, 218 assertion, lulus.
- Suite penuh PHPUnit sebelumnya menghasilkan 18 failure dan 2 error pada pengujian route autentikasi yang tidak tersedia serta setup koneksi DB pengujian. Tidak ada migrasi atau perubahan alur backend untuk mengatasi hasil tersebut.
- Nilai penerima transfer dan identitas QRIS yang sudah tersimpan tetap menjadi sumber tampilan pembayaran. Perubahan nama di sini dibatasi pada branding dan nilai cadangan agar proses pembayaran tidak berubah.

Tidak mengubah schema/migrasi, route, controller, validasi, role/permission, aturan paket/harga, atau alur pembayaran. Jangan memperkenalkan angka harga contoh. Perubahan mencakup file tampilan, aset yang dipakai, token frontend, konfigurasi nama aplikasi, dan branding visual.
