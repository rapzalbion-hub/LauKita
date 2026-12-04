<?php

/**
 * Konfigurasi DOMPDF untuk aplikasi katering.
 * Digunakan untuk generate invoice PDF
 */
return [

    /*
     * Opsi-opsi yang diteruskan langsung ke DOMPDF
     */
    'options' => [
        /**
         * Folder untuk menyimpan font dan temporary files
         */
        'font_dir'               => storage_path('fonts/'),
        'font_cache'             => storage_path('fonts/'),
        'temp_dir'               => sys_get_temp_dir(),
        'chroot'                 => realpath(base_path()),
        'log_output_file'        => null,

        /**
         * Aktifkan HTML5 parser agar mendukung tag modern
         */
        'enable_html5_parser'    => true,

        /**
         * Aktifkan remote jika butuh load gambar dari URL
         * Set false untuk keamanan di production
         */
        'enable_remote'          => false,

        /**
         * Font default jika font tidak ditemukan
         */
        'default_font'           => 'helvetica',

        /**
         * DPI untuk rendering gambar
         */
        'dpi'                    => 96,

        /**
         * Ukuran font default (pt)
         */
        'default_font_size'      => 12,

        /**
         * Encoding karakter
         */
        'encoding'               => 'UTF-8',

        /**
         * Enable PHP dalam template PDF (tidak disarankan di production)
         */
        'enable_php'             => false,

        /**
         * Enable JavaScript (tidak semua browser PDF mendukung)
         */
        'enable_javascript'      => false,

        /**
         * Jenis media CSS yang digunakan
         */
        'css_target_media'       => 'print',

        /**
         * Deflate/compress output PDF
         */
        'pdf_backend'            => 'CPDF',

        /**
         * Ukuran kertas default
         */
        'default_paper_size'     => 'a4',

        /**
         * Orientasi kertas: portrait atau landscape
         */
        'default_paper_orientation' => 'portrait',

        /**
         * Izinkan @font-face di CSS
         */
        'enable_font_subsetting' => false,

        /**
         * Artificial bold (jika font bold tidak tersedia)
         */
        'font_height_ratio'      => 1.1,
    ],

    /*
     * Apakah menampilkan error DOMPDF
     * Set false di production
     */
    'show_warnings' => env('APP_DEBUG', false),

    /*
     * Orientasi default dokumen
     */
    'orientation' => 'portrait',

    /*
     * Ukuran kertas default
     */
    'paper_size' => 'a4',

];
