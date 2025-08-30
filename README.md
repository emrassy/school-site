# School Site (PHP + MySQL + Bootstrap + Axios)

Website sekolah sederhana yang menampilkan informasi sekolah, kegiatan, berita terbaru, dan formulir kontak.
Dibangun menggunakan HTML, CSS, JavaScript (Bootstrap + Axios), serta PHP (PDO) dengan MySQL.
Dibuat pada 29 Agustus 2025.

## Fitur

* Antarmuka responsif menggunakan Bootstrap 5 + CSS kustom.
* Halaman: Beranda, Tentang, Kegiatan, Berita, Kontak.
* Tata letak kartu untuk menampilkan kegiatan dan berita.
* Formulir kontak dengan:

  * Validasi sisi klien (JS) + animasi sederhana.
  * Validasi sisi server (PHP) dan perlindungan CSRF.
  * Menyimpan pesan ke database MySQL (`contacts` table).
  * (Opsional) Mengirim email melalui PHPMailer jika tersedia.
* Struktur folder yang rapi dengan pemisahan logika (HTML/CSS/JS/PHP).

## Prasyarat

* PHP >= 8.0, MySQL 5.7+ atau MariaDB 10.4+, Composer (opsional untuk PHPMailer).
* Server lokal (XAMPP/Laragon/MAMP) atau stack LAMP lainnya.

## Cara Cepat Menjalankan

1. Salin folder ini ke root server web Anda (contoh: `htdocs/school-site` untuk XAMPP).

2. Buat database dan tabel:

   * Import file `sql/schema.sql` ke server MySQL Anda (via phpMyAdmin atau CLI).

3. Atur konfigurasi database di `includes/config.php`:

   * Sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
   * (Opsional) Atur SMTP jika ingin mengirim email dengan PHPMailer.

4. (Opsional) Instal PHPMailer:

   ```bash
   cd /path/to/school-site
   composer require phpmailer/phpmailer
   ```

   Perintah ini akan membuat folder `vendor/` dan memungkinkan website mengirim email dari formulir kontak.
   Jika PHPMailer tidak diinstal, pesan tetap tersimpan di DB, hanya saja tidak terkirim lewat email.

5. Jalankan:

   * Buka `http://localhost/school-site/index.php` di browser.

## Catatan

* Untuk menguji formulir kontak: buka halaman Kontak, isi form, lalu kirim.
* Jika berhasil, akan ada respons JSON (AJAX), muncul notifikasi (toast), dan form otomatis dikosongkan.
* Cek tabel `contacts` di database untuk melihat entri baru.
* Jika PHPMailer dikonfigurasi, email juga akan terkirim ke alamat yang diset.

## Struktur Folder

```
school-site/
├─ assets/
│  ├─ css/style.css
│  ├─ js/main.js
│  └─ img/ (tempat menyimpan gambar)
├─ includes/
│  ├─ header.php
│  ├─ footer.php
│  ├─ config.php
│  ├─ db.php
│  ├─ csrf.php
│  └─ data.php
├─ php/
│  └─ contact_process.php
├─ sql/
│  └─ schema.sql
├─ index.php
├─ about.php
├─ activities.php
├─ news.php
├─ contact.php
├─ composer.json (opsional; untuk PHPMailer)
└─ README.md
```