<?php
// includes/config.php

// Konfigurasi Database
define('DB_HOST', '127.0.0.1');   // Alamat server database
define('DB_NAME', 'school_site'); // Nama database
define('DB_USER', 'root');        // Username MySQL
define('DB_PASS', '');            // Password MySQL

// Path dasar (untuk URL/link). Sesuaikan jika project ada di subfolder.
define('BASE_PATH', '/school-site');

// Konfigurasi Email (PHPMailer)
define('MAIL_FROM', 'noreply@yourschool.test');   // Email pengirim
define('MAIL_FROM_NAME', 'Your School');          // Nama pengirim
define('MAIL_TO', 'admin@yourschool.test');       // Email tujuan (penerima pesan kontak)

// Konfigurasi SMTP (jika menggunakan SMTP untuk kirim email)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'smtp-user');
define('SMTP_PASS', 'smtp-pass');
define('SMTP_SECURE', 'tls'); // Pilihan: 'tls' atau 'ssl'
