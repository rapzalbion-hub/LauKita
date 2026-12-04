# DESIGN.md - AyamQu Catering Design Direction & System

## Brand Identity & Visual Language
- **Product Name:** AyamQu Catering (configurable via Settings)
- **Domain:** Aplikasi Manajemen & Pemesanan Katering Operasional (Pelanggan, Owner, Dapur/Juru Masak, Karyawan)
- **Visual Language:** Warm Culinary Craft & Operational Clarity (mengacu langsung pada prototype referensi `WebApp Katering`)
- **Dial:** `ENERGY 2 / RHYTHM 2 / MOTION 1`

## Color Palette (2 Core + 1 Neutral + 1 Deliberate Accent)
1. **Core Primary (Forest Culinary Green):** `#14532D` (Hijau Tua Sidebar, Header Tag, & Brand Primary — rasio kontras dengan teks putih `#FFFFFF` adalah **9.24:1**, lulus WCAG AAA).
2. **Core Action Green:** `#15803D` (Tombol CTA Utama & Status Selesai/Tersedia — rasio kontras dengan teks putih `#FFFFFF` adalah **5.18:1**, lulus WCAG AA).
3. **Neutral Surfaces:**
   - Warm Cream Canvas: `#F8FAF7` / `#F4F6F3` (Latar utama halaman dan dashboard agar bersih namun hangat, tidak steril)
   - Pure White Card Surface: `#FFFFFF` dengan border halus `#E2E8F0`
   - Deep Slate Text: `#0F172A` (Heading & angka utama, kontras > 15:1) dan `#334155` (Body text, kontras > 9:1)
   - Muted Label Text: `#475569` (Kontras 7.5:1 di atas putih, menghindari teks abu-abu muda yang gagal WCAG AA)
4. **Deliberate Accent (Warm Harvest Amber):** `#B45309` pada latar `#FEF3C7` (Digunakan khusus untuk penanda status *Menunggu DP* / *Dalam Produksi* / *Kapasitas Hampir Penuh* — kontras teks `#92400E` di atas `#FEF3C7` adalah **6.8:1**, lulus WCAG AA).
   - Semantic Danger (Batal / Penuh / Tolak / Kurang Stok): Teks `#991B1B` di atas `#FEE2E2` (Kontras **7.3:1**).

## Typography & Hierarchy
- **Font Family:** Plus Jakarta Sans / Inter system stack (`'Plus Jakarta Sans', 'Inter', system-ui, sans-serif`) — dipilih karena keterbacaan angka tabel dan nominal Rupiah (`tabular-nums`) yang sangat tinggi untuk operasional dapur dan kasir.
- **Numeric Formatting:** Seluruh nominal Rupiah (`Rp18.000`), jumlah box (`220 Kotak`), dan kuota kapasitas (`180 / 300`) menggunakan `font-variant-numeric: tabular-nums`.

## Structural & Component Rules (One-Line Reasons per R-31)
- **Sidebar Hijau Tua (`#14532D`) dengan Indikator Aktif Solid:** Memisahkan area navigasi permanen dari area kerja data putih/krem sesuai prototype referensi untuk Owner, Dapur, dan Karyawan.
- **Multi-Step Checkout Bar (1. Pilih Menu -> 2. Tanggal -> 3. Data -> 4. Checkout):** Memecah validasi kapasitas 300 box dan lead time H-3/H-7 sebelum pelanggan mengisi detail pengiriman.
- **Kartu Metrik Operasional dengan Konteks Keputusan:** Hanya menampilkan metrik yang membutuhkan tindakan nyata (Omzet Hari Ini, Pesanan Hari Ini, Produksi Hari Ini/Kotak, Belum Lunas).
- **Tabel & Checklist Dapur Berbasis Keputusan:** Dirancang dengan target sentuh minimal `44x44px` agar juru masak dan karyawan mudah menandai checklist persiapan bahan, memasak, dan packing melalui tablet atau ponsel.
- **No AI Slop Patterns:** Tanpa gradien ungu-biru, tanpa em-dash (`—`), tanpa testimoni/angka palsu, tanpa dekorasi emoji di UI, dan seluruh tombol/form memiliki aksi nyata yang terhubung ke database.
