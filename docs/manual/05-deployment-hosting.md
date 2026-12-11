# Panduan Deployment ke Hosting

Aplikasi ini dapat dipasang di hosting PHP/MySQL biasa, termasuk hosting gratis tanpa akses SSH seperti InfinityFree. Struktur pemasangan di bawah ini sudah diuji dengan Apache yang meniru tata letak `htdocs` InfinityFree: seluruh proyek berada di akar domain dan berkas `.htaccess` di akar proyek meneruskan setiap permintaan ke folder `public/`, sehingga `.env`, kode aplikasi, dan berkas e-book privat tidak dapat dijangkau lewat URL.

## 1. Kenali Batasan Hosting Gratis

Ada tiga batasan InfinityFree yang berpengaruh langsung pada perpustakaan e-book. Pertama, InfinityFree menerapkan batas ukuran 10 MB per berkas di tingkat sistem berkas, yang berlaku juga untuk unggahan FTP dan tidak dapat diubah lewat pengaturan PHP. Artinya **PDF buku di atas 10 MB tidak dapat disimpan di InfinityFree**; kompres PDF terlebih dahulu (misalnya dengan fitur *Reduce File Size* di Acrobat atau layanan kompresi PDF) dan set `BOOK_MAX_UPLOAD_MB=10` di `.env`. Kedua, akun gratis dibatasi jumlah berkas dan folder (*inode*); karena itu pasang hanya dependensi produksi (`--no-dev`) dan jangan unggah folder `tests`, `docs`, dan `.git`. Ketiga, InfinityFree tidak menyediakan layanan pengiriman email bawaan, sehingga verifikasi email dan reset password memerlukan SMTP eksternal. Bila SMTP belum tersedia, matikan sementara **Wajib verifikasi email** di Pengaturan → Keanggotaan & Privasi agar anggota baru tetap dapat membaca.

Untuk koleksi buku berukuran besar atau trafik tinggi, hosting berbayar dengan PHP 8.3, akses SSH, dan batas unggah yang lebih longgar akan jauh lebih nyaman.

## 2. Menyiapkan Paket di Komputer Lokal

Di folder proyek pada komputer Anda, jalankan:

```bat
composer install --no-dev --prefer-dist --optimize-autoloader
```

Perintah ini membuang pustaka khusus pengembangan sehingga jumlah berkas jauh berkurang. Setelah deployment selesai, jalankan `composer install` biasa untuk mengembalikan pustaka pengembangan di komputer lokal.

## 3. Membuat Akun, Domain, dan Database

Daftar di InfinityFree, buat akun hosting, dan pilih subdomain gratis (misalnya `namaanda.infinityfree.io`) atau domain milik sendiri. Di **Control Panel**, pastikan versi PHP yang dipakai adalah 8.3 atau lebih baru. Buka menu **MySQL Databases**, buat database baru, lalu catat empat informasi yang ditampilkan: *MySQL Host Name* (misalnya `sqlXXX.infinityfree.com`), *MySQL User Name*, *MySQL Password* (sama dengan password akun hosting, terlihat di halaman akun), dan nama database lengkap (berawalan `if0_`).

## 4. Mengunggah Berkas

Gunakan FileZilla dengan kredensial FTP dari halaman akun hosting. Perhatikan folder tujuannya: domain utama akun memakai folder `htdocs` di akar FTP, sedangkan setiap domain tambahan (*addon domain*) memakai foldernya sendiri, misalnya `/namadomain.infinityfree.io/htdocs`. Mengunggah ke folder yang salah akan menimpa website lain di akun yang sama, dan semua website di satu akun berbagi kuota jumlah berkas yang sama. Unggah **seluruh isi** folder proyek ke dalam folder `htdocs` milik domain tersebut, kecuali folder `tests`, `docs`, `.git`, dan `node_modules` bila ada. Setelah selesai, struktur `htdocs` harus memuat `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `vendor`, berkas `.htaccess` (di akar), `artisan`, dan `composer.json`. Hapus berkas bawaan hosting seperti `htdocs/index2.html` bila ada. Unggahan `vendor` memakan waktu cukup lama karena terdiri dari ribuan berkas kecil; bila FileZilla melaporkan kegagalan, ulangi transfer untuk berkas yang gagal.

## 5. Membuat Berkas `.env` di Server

Di komputer lokal, salin `.env.example` menjadi `.env.production`, isi seperti di bawah, lalu unggah ke `htdocs` dan ubah namanya menjadi `.env` melalui File Manager atau FileZilla.

```ini
APP_NAME="Dr. Fauzan Nur Ahmadi"
APP_ENV=production
APP_KEY=base64:SALIN_DARI_.env_LOKAL_ATAU_BUAT_BARU
APP_DEBUG=false
APP_URL=https://namaanda.infinityfree.io
FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true

DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_XXXXXXXX_fauzan
DB_USERNAME=if0_XXXXXXXX
DB_PASSWORD="password-akun-hosting"

SESSION_DRIVER=database
CACHE_STORE=file
QUEUE_CONNECTION=sync

ADMIN_EMAIL=email-anda@usu.ac.id
ADMIN_PASSWORD="PasswordSangatKuat#2026"
SEED_DEMO=false
BOOK_MAX_UPLOAD_MB=10
IMAGE_MAX_UPLOAD_MB=4
```

Apit nilai yang memuat karakter `#`, spasi, atau `$` dengan tanda kutip ganda; tanpa tanda kutip, `#` dianggap awal komentar dan nilainya terpotong. `APP_KEY` dapat disalin dari `.env` lokal (nilai yang dibuat `php artisan key:generate`). Aktifkan sertifikat SSL gratis di Control Panel InfinityFree (menu *Free SSL Certificates*) sebelum menyetel `FORCE_HTTPS=true`; bila SSL belum aktif, biarkan `false` agar website tidak dialihkan ke alamat yang belum bersertifikat.

## 6. Mengisi Database

Karena hosting gratis tidak menyediakan terminal untuk menjalankan `php artisan migrate`, database diisi dengan mengimpor hasil backup dari komputer lokal. Ada dua cara yang sama-sama sudah diuji.

**Cara A — memindahkan instalasi lokal apa adanya (disarankan).** Siapkan website di XAMPP sampai rapi (profil, buku, artikel), lalu buat **Backup Database** dan **Backup Berkas** di dashboard lokal dan unduh keduanya. Di hosting, buka phpMyAdmin dari Control Panel, pilih database `if0_...`, buka tab **Import**, pilih berkas `db-....sql`, lalu tekan **Go**. Berkas unggahan dipindahkan dengan menyalin isi folder `public/uploads` dan `storage/app/private` lokal ke folder yang sama di `htdocs` melalui FTP (lebih andal daripada mengunggah arsip ZIP karena batas 10 MB). Login ke website menggunakan akun Super Admin yang sama seperti di komputer lokal.

**Cara B — instalasi bersih.** Di XAMPP lokal buat database kosong, set `SEED_DEMO=false`, jalankan `php artisan migrate --seed`, lalu ekspor database tersebut melalui phpMyAdmin lokal (tab **Export**, format SQL) dan impor ke phpMyAdmin hosting. Hasilnya adalah website kosong dengan akun Super Admin dari `.env` lokal, pengaturan awal, serta peran dan izin.

## 7. Memastikan Folder Dapat Ditulis

Melalui FileZilla, pastikan folder `storage` (beserta subfolder `framework/cache`, `framework/sessions`, `framework/views`, `logs`, `app/private`), `bootstrap/cache`, dan `public/uploads` memiliki izin tulis (755 umumnya cukup di InfinityFree). Bila `bootstrap/cache` berisi berkas `config.php` atau `routes-*.php` yang ikut terunggah dari komputer lokal, hapus berkas tersebut agar server membaca konfigurasi dari `.env` yang baru.

## 8. Verifikasi

Buka domain Anda. Beranda harus tampil dengan foto, buku, dan artikel. Lalu lakukan pemeriksaan berikut: buka `https://domain-anda/.env` dan pastikan hasilnya ditolak (403 atau 404, tidak pernah menampilkan isi berkas); login sebagai Super Admin dan buka **Status Keamanan** untuk memastikan semua butir bertanda centang hijau; dari akun anggota uji, buka sebuah buku di pembaca dan pastikan halaman tampil serta posisi baca tersimpan. Terakhir, daftarkan sitemap `https://domain-anda/sitemap.xml` di Google Search Console, dan isi kode verifikasinya di Pengaturan → SEO.

## 9. Memperbarui Aplikasi di Kemudian Hari

Bila ada pembaruan kode di GitHub, tarik pembaruan di komputer lokal (`git pull`), jalankan `composer install --no-dev --optimize-autoloader`, lalu unggah ulang folder yang berubah (biasanya `app`, `config`, `resources`, `routes`, `public/css`, `public/js`, dan `vendor` bila dependensi berubah). **Jangan menimpa** `.env`, `public/uploads`, dan `storage/app/private` di server karena berisi konten Anda. Bila pembaruan menambah migrasi database, jalankan migrasi di lokal, lalu terapkan perubahan skema ke server melalui backup/impor database, atau gunakan hosting yang menyediakan SSH agar cukup menjalankan `php artisan migrate --force`.

## Hosting dengan SSH (cPanel/VPS)

Pada hosting yang menyediakan SSH dan pengaturan *document root*, arahkan document root langsung ke folder `public`, lalu jalankan:

```bash
git clone https://github.com/bomoioi-hub/fauzan-academic-web.git
cd fauzan-academic-web
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate   # lalu sunting .env
php artisan migrate --seed --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
chmod -R 775 storage bootstrap/cache public/uploads
```

Artikel terjadwal tidak memerlukan *cron job*: artikel otomatis tampil saat waktu terbitnya tiba karena status publikasi diperiksa setiap kali halaman dimuat.
