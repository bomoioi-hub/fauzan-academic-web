# Panduan Instalasi di XAMPP (Windows)

Panduan ini membawa Anda dari komputer kosong sampai website berjalan di `http://localhost/fauzan-academic-web/public` dan Anda berhasil masuk sebagai Super Admin. Seluruh langkah sudah diuji pada Apache + PHP 8.3 + MariaDB, konfigurasi yang sama dengan XAMPP.

## 1. Menginstal XAMPP

Unduh XAMPP untuk Windows dari situs resmi Apache Friends (https://www.apachefriends.org) dan **pilih versi dengan PHP 8.3 atau lebih baru**, karena aplikasi ini memakai Laravel 13 yang mensyaratkan PHP ≥ 8.3. Jalankan pemasangnya, biarkan komponen Apache, MySQL, PHP, dan phpMyAdmin tercentang, dan pasang di `C:\xampp`. Setelah selesai, buka **XAMPP Control Panel**, lalu tekan **Start** pada baris Apache dan MySQL hingga keduanya berwarna hijau.

Sebelum melanjutkan, aktifkan ekstensi PHP yang dibutuhkan. Pada XAMPP Control Panel tekan tombol **Config** di baris Apache, pilih **PHP (php.ini)**, lalu pastikan baris berikut tidak diawali titik koma (`;`):

```ini
extension=gd
extension=zip
extension=intl
extension=mbstring
extension=fileinfo
extension=pdo_mysql
```

Di berkas yang sama, naikkan batas unggah agar berkas e-book berukuran besar dapat diunggah:

```ini
upload_max_filesize = 64M
post_max_size = 70M
max_execution_time = 300
memory_limit = 256M
```

Simpan, lalu **Stop** dan **Start** ulang Apache agar perubahan berlaku.

## 2. Menginstal Composer dan Git

Composer adalah pengelola pustaka PHP yang dipakai Laravel. Unduh `Composer-Setup.exe` dari https://getcomposer.org, jalankan, dan ketika ditanya lokasi PHP arahkan ke `C:\xampp\php\php.exe`. Git dapat diunduh dari https://git-scm.com. Buka **Command Prompt** baru, lalu periksa:

```bat
php -v
composer -V
git --version
```

Ketiganya harus menampilkan nomor versi. Bila `php -v` menampilkan versi di bawah 8.3, berarti versi XAMPP Anda terlalu lama.

## 3. Mengunduh Aplikasi

```bat
cd C:\xampp\htdocs
git clone https://github.com/bomoioi-hub/fauzan-academic-web.git
cd fauzan-academic-web
composer install
```

Bila tidak memakai Git, unduh ZIP dari halaman GitHub (**Code → Download ZIP**), ekstrak ke `C:\xampp\htdocs\fauzan-academic-web`, lalu jalankan `composer install` dari folder tersebut. Aset frontend (Bootstrap, ikon, PDF.js, editor Quill, dan font) sudah disertakan di `public/vendor`, sehingga **tidak diperlukan Node.js maupun npm**.

## 4. Konfigurasi Database

Buka `http://localhost/phpmyadmin`, pilih tab **Databases**, isi nama `fauzan_web`, pilih *collation* `utf8mb4_unicode_ci`, lalu tekan **Create**.

Kembali ke Command Prompt, salin berkas konfigurasi contoh dan buat kunci aplikasi:

```bat
copy .env.example .env
php artisan key:generate
```

Buka berkas `.env` dengan Notepad atau VS Code dan sesuaikan bagian berikut. Pada XAMPP bawaan, pengguna database adalah `root` tanpa password.

```ini
APP_URL=http://localhost/fauzan-academic-web/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fauzan_web
DB_USERNAME=root
DB_PASSWORD=

ADMIN_NAME="Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs."
ADMIN_EMAIL=email-anda@usu.ac.id
ADMIN_PASSWORD="GantiDenganPasswordKuat#2026"
```

`ADMIN_EMAIL` dan `ADMIN_PASSWORD` dipakai untuk membuat akun Super Admin pertama. Gunakan password kuat milik Anda sendiri (minimal 8 karakter dengan huruf besar, huruf kecil, dan angka), jangan menyalin contoh di atas. **Selalu apit password dengan tanda kutip ganda** bila memuat karakter `#`, spasi, atau `$`, karena tanpa tanda kutip karakter `#` dianggap awal komentar dan sisa password terpotong. Bila `ADMIN_PASSWORD` dibiarkan kosong, sistem membuat password acak dan menampilkannya **sekali** di Command Prompt saat seeder berjalan; catat password tersebut. Aplikasi sengaja tidak memiliki password bawaan agar tidak ada kredensial yang diketahui publik. Setelah akun dibuat, nilai `ADMIN_PASSWORD` di `.env` boleh dikosongkan kembali.

## 5. Menjalankan Migration dan Seeder

```bat
php artisan migrate --seed
```

Perintah ini membuat seluruh tabel (pengguna, peran dan izin, profil, buku, blog, publikasi, audit, dan lainnya), lalu mengisi peran dan izin, akun Super Admin, pengaturan awal website, serta data demonstrasi berupa lima buku contoh dengan PDF yang dibuat otomatis, empat artikel, dan satu akun anggota demo (`anggota@example.com` / `Anggota#123`). Untuk instalasi produksi yang bersih tanpa data contoh, isi `SEED_DEMO=false` di `.env` sebelum menjalankan perintah di atas.

Pastikan Apache dapat menulis ke folder penyimpanan. Pada Windows biasanya tidak perlu tindakan apa pun; pada Linux jalankan `chmod -R 775 storage bootstrap/cache public/uploads`.

## 6. Membuka Website dan Login Super Admin

Buka `http://localhost/fauzan-academic-web/public`. Beranda akan tampil dengan data demonstrasi.

![Beranda](../screenshots/01-beranda.jpg)

Untuk masuk ke dashboard, buka `http://localhost/fauzan-academic-web/public/login` dan gunakan email serta password yang Anda tulis di `.env`. Tidak ada halaman registrasi administrator yang terbuka untuk publik; registrasi publik selalu menghasilkan akun Member.

![Halaman login](../screenshots/05-login.jpg)

Setelah berhasil, Anda diarahkan ke Dashboard Super Admin.

![Dashboard Super Admin](../screenshots/06-admin-dashboard.jpg)

Langkah pertama yang disarankan adalah mengganti password melalui menu avatar di kanan atas → **Profil Akun & Password**, kemudian mengatur identitas website seperti dijelaskan dalam [Administrator Manual](02-administrator-manual.md).

## 7. Email Verifikasi di Komputer Lokal

Secara bawaan `MAIL_MAILER=log`, artinya email verifikasi dan reset password tidak benar-benar dikirim, melainkan ditulis ke `storage/logs/laravel.log`. Untuk uji coba lokal, buka berkas log tersebut dan salin tautan verifikasinya ke peramban, atau verifikasi anggota secara manual dari menu **Anggota → Edit → Email terverifikasi**. Untuk mengirim email sungguhan, isi konfigurasi SMTP di `.env`, misalnya dengan Gmail dan *App Password*:

```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat@gmail.com
MAIL_PASSWORD=app-password-16-karakter
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 8. Menjalankan Pengujian Otomatis (opsional)

Buat database kedua bernama `fauzan_test` di phpMyAdmin, lalu jalankan:

```bat
php artisan test
```

Rangkaian 37 pengujian memeriksa autentikasi, proteksi brute force, hak akses berkas PDF, unggah buku dan validasi berkas, sanitasi XSS pada blog, penjadwalan artikel, backup, dan SEO.

## Pemecahan Masalah

Bila muncul halaman **404 Not Found** dari Apache, pastikan `mod_rewrite` aktif (di XAMPP aktif secara bawaan) dan Anda membuka alamat yang diakhiri `/public`. Bila muncul **500 Server Error**, ubah sementara `APP_DEBUG=true` di `.env` untuk melihat pesan galatnya, lalu kembalikan ke `false`. Bila unggahan PDF gagal dengan pesan ukuran berkas, periksa kembali `upload_max_filesize` dan `post_max_size` di `php.ini`, serta `BOOK_MAX_UPLOAD_MB` di `.env`. Bila perubahan pengaturan belum tampil, buka **Status Keamanan → Bersihkan Cache Aplikasi** atau jalankan `php artisan optimize:clear`.
