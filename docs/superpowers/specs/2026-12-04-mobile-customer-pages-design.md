# Perbaikan Tampilan Mobile Halaman Pelanggan LauKita

## Tujuan

Membuat seluruh alur pelanggan nyaman dipakai di ponsel dan menampilkan logo LauKita yang sudah tersedia di `resources/logo LauKita 1.webp`.

## Kondisi Saat Ini

- Beranda memakai header dan navigasi bawah tetap. Tautan Menu Favorit dapat terdesak di lebar ponsel, dan navigasi bawah dapat menutupi isi di tepi layar.
- Halaman katalog, detail produk, keranjang, checkout, pembayaran, tracking, riwayat pesanan, masuk, dan daftar memakai `x-customer-layout`, tetapi beberapa baris aksi dan ringkasan perlu ditata ulang pada lebar sempit.
- Verifikasi email, konfirmasi kata sandi, dan reset kata sandi memakai `layouts.guest`, yang saat ini memakai identitas dan tema dari proyek lama.
- Logo LauKita ada di `resources`, tetapi belum tersedia melalui `public` untuk dipakai langsung oleh Blade.

## Pendekatan

1. **Fokus beranda:** perbaiki beranda, header, dan navigasi bawah saja. Cepat, tetapi halaman pelanggan lain dan alur akun akan tetap tidak konsisten.
2. **Seluruh pengalaman pelanggan (dipilih):** sesuaikan layout pelanggan bersama, halaman storefront dan akun, serta layout guest agar reflow pada layar kecil, tombol mudah disentuh, tidak ada konten penting yang tertutup, dan mereknya konsisten.
3. **Bangun ulang antarmuka pelanggan:** mengganti struktur dan gaya seluruh storefront. Dampak visual lebih besar, tetapi berisiko mengubah perilaku halaman yang sudah berjalan tanpa kebutuhan dari screenshot.

Pendekatan 2 dipilih oleh pengguna. Implementasi akan mengikuti Blade, Tailwind, dan pola warna yang sudah ada; logo yang disediakan akan disalin ke lokasi publik agar bisa dimuat halaman.

## Rencana Perubahan

- Gunakan logo LauKita pada header dan footer pelanggan, termasuk layar autentikasi.
- Ganti identitas proyek lama pada seluruh source aktif, panel admin, dan email menjadi identitas LauKita. Hapus artefak etalase lama yang tidak memiliki rute atau pemanggil aktif.
- Atur header dan navigasi bawah untuk ponsel, termasuk jarak area aman perangkat dan ruang konten agar tombol navigasi tetap mudah dijangkau tanpa menutupi isi.
- Rapikan susunan beranda: hero dan tombolnya, judul serta tautan Menu Favorit, kartu menu, dan bagian informasi.
- Tinjau halaman menu, detail produk, keranjang, checkout, pembayaran, tracking, riwayat pesanan, masuk, daftar, verifikasi, konfirmasi, dan reset kata sandi pada lebar ponsel. Perbaiki pembungkus, susunan kolom, dan target sentuh yang terdesak atau berpotensi overflow.
- Pertahankan alur, validasi, rute, dan data yang sudah ada; gunakan palet hijau dan krem yang didefinisikan proyek.

## Batasan dan Kriteria Selesai

- Perubahan berfokus pada tampilan responsif dan konsistensi merek; tidak mengubah proses bisnis pemesanan atau pembayaran.
- Layout harus tetap reflow pada desktop, tidak menghasilkan scroll horizontal pada ponsel, serta menyisakan ruang bagi navigasi tetap dan area aman perangkat.
- Formulir dan tautan tetap dapat dipakai dengan keyboard dan layar sentuh, dengan label yang tetap terlihat dan fokus yang jelas.
- Tidak membuat aset visual baru; hanya memakai ulang logo yang sudah diberikan.
- Pencarian source proyek harus menunjukkan tidak ada lagi nama atau copy merek lama. File historis migrasi database tidak diubah jika tidak memuat identitas tersebut.

## Verifikasi

- Tinjau halaman pada lebar ponsel kecil, ponsel umum, tablet, dan desktop.
- Jalankan build frontend untuk memastikan Blade/CSS/JS dan logo dapat dimuat.
