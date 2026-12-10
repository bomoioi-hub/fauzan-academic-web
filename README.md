# Fauzan Academic Web

Website profil akademik, perpustakaan e-book digital, publikasi ilmiah, dan blog pribadi dalam satu platform yang dapat dikelola sendiri tanpa pengetahuan pemrograman. Dibangun untuk **Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs.** (Universitas Sumatera Utara), dan dapat dipakai akademisi lain karena seluruh identitas (nama, gelar, foto, logo, warna, tautan akademik) disimpan di database dan diubah melalui dashboard, bukan di kode sumber.

![Beranda](docs/screenshots/01-beranda.jpg)

## Fitur Utama

Halaman publik terdiri atas beranda (hero dengan foto, ringkasan profil, pendidikan, pengalaman, keahlian, buku unggulan, publikasi, penelitian berjalan, artikel terbaru, dan formulir kontak), halaman Tentang Saya, katalog **E-Book Library** berbasis rak sampul dengan pencarian, filter kategori, pengurutan, buku unggulan, dan buku terkait, halaman detail buku dengan daftar isi, halaman Publikasi dengan sitasi gaya APA 7 dan tautan DOI, Blog dengan artikel pilihan, kategori, tag, pencarian, estimasi waktu baca, dan artikel terkait, serta halaman Kontak.

Sistem keanggotaan menyediakan registrasi dengan persetujuan kebijakan privasi, login, logout, verifikasi email, lupa dan reset password, ubah password, edit profil dan foto, serta dashboard anggota yang berisi buku terakhir dibaca, riwayat baca, favorit, riwayat unduhan, dan rekomendasi.

**Pembaca e-book** berbasis PDF.js berjalan langsung di peramban dengan navigasi halaman, zoom, sesuaikan lebar, layar penuh, daftar halaman bergambar mini, pencarian teks, pintasan papan ketik, dan fitur *lanjutkan membaca* yang menyimpan halaman terakhir setiap anggota. Berkas PDF disimpan di penyimpanan privat dan hanya dikirim melalui endpoint terproteksi setelah pemeriksaan login, verifikasi email, status akun, status buku, dan hak akses. Setiap buku dapat diatur sebagai *hanya baca online*, *baca dan unduh*, atau *hanya anggota tertentu*. Pengunjung yang belum login hanya menerima PDF pratinjau berisi beberapa halaman pertama.

**Dashboard Super Admin** menampilkan statistik anggota, buku, artikel, pembacaan, unduhan, dan kunjungan, serta menyediakan pengelolaan pengaturan website, profil pemilik, e-book dan kategori, blog (editor WYSIWYG, unggah gambar, draft, penjadwalan, SEO), publikasi dan penelitian, anggota (blokir, aktifkan, hapus, riwayat baca dan unduh, pemberian akses buku), pesan masuk, audit log, backup dan restore, serta status keamanan.

## Teknologi

Laravel 13 (PHP ≥ 8.3) dengan arsitektur MVC modular, MySQL/MariaDB, Bootstrap 5.3, Bootstrap Icons, Vanilla JavaScript, PDF.js 4, dan editor Quill 2. Seluruh aset frontend disertakan di `public/vendor`, sehingga aplikasi berjalan di XAMPP Windows **tanpa Node.js dan tanpa proses build**, dan dapat dipindahkan ke hosting PHP/MySQL biasa, termasuk hosting tanpa SSH.

## Instalasi Cepat (XAMPP)

```bat
cd C:\xampp\htdocs
git clone https://github.com/bomoioi-hub/fauzan-academic-web.git
cd fauzan-academic-web
composer install
copy .env.example .env
php artisan key:generate
:: buat database fauzan_web di phpMyAdmin, lalu sesuaikan DB_* dan ADMIN_* di .env
php artisan migrate --seed
```

Buka `http://localhost/fauzan-academic-web/public`, lalu login di `/login` dengan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`. Langkah lengkap beserta konfigurasi `php.ini` ada di [Panduan Instalasi XAMPP](docs/manual/01-instalasi-xampp.md).

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [Instalasi XAMPP](docs/manual/01-instalasi-xampp.md) | Instalasi XAMPP, aplikasi, konfigurasi database, migration, login Super Admin |
| [Administrator Manual](docs/manual/02-administrator-manual.md) | Identitas website, profil, unggah sampul & PDF, hak akses buku, anggota, blog, publikasi, pesan, audit |
| [Member Manual](docs/manual/03-member-manual.md) | Registrasi, verifikasi, membaca, pencarian, favorit, riwayat, profil |
| [Backup & Restore](docs/manual/04-backup-restore.md) | Pencadangan database & berkas, pemulihan, pemindahan antarserver |
| [Deployment Hosting](docs/manual/05-deployment-hosting.md) | Pemasangan di InfinityFree/shared hosting dan hosting ber-SSH |
| [Arsitektur](docs/analisis/01-arsitektur.md) | Lapisan aplikasi, keamanan berkas, model akses, RBAC |
| [ERD & Database](docs/analisis/02-erd-database.md) | Diagram relasi dan kamus tabel |
| [Struktur Folder & Roadmap](docs/analisis/03-struktur-folder-dan-roadmap.md) | Organisasi kode dan tahapan pembangunan |
| [Laporan Fase](docs/analisis/04-laporan-fase.md) | Berkas, tabel, fitur, hasil uji, dan galat per fase |

Semua tangkapan layar di dokumentasi diambil dari aplikasi yang sedang berjalan.

## Keamanan

Autentikasi Laravel dengan hashing bcrypt, token CSRF pada setiap formulir, escaping output Blade dan sanitasi HTML editor dengan Symfony HtmlSanitizer untuk mencegah XSS, query terparameter Eloquent untuk mencegah SQL injection, middleware peran dan izin (RBAC), penguncian login 15 menit setelah 5 kegagalan ditambah *rate limiting* pada login, registrasi, kontak, dan pembaca, validasi unggahan berdasarkan isi berkas (MIME dan tanda tangan biner `%PDF-`), pembatasan ukuran berkas, regenerasi sesi saat login, pengeluaran otomatis akun yang diblokir, header keamanan HTTP, serta audit log. Berkas e-book tidak pernah berada di folder publik. Perlu dinyatakan dengan jujur bahwa perlindungan ini mengurangi risiko penyebaran dan mencatat setiap akses, tetapi tidak dapat mencegah penyalinan sepenuhnya oleh orang yang berhak membaca (misalnya dengan tangkapan layar). Laporkan celah keamanan sesuai [SECURITY.md](SECURITY.md).

## Pengujian

```bash
php artisan test
```

Memerlukan database `fauzan_test`. Rangkaian 37 pengujian fungsional dan keamanan mencakup registrasi (termasuk upaya menyisipkan peran admin), proteksi brute force, akun terblokir, reset password, isolasi berkas PDF, hak akses baca/unduh/terbatas, penolakan berkas PHP yang menyamar sebagai PDF, sanitasi XSS, penjadwalan artikel, backup, dan sitemap.

## Pemisahan Kode dan Konten

Repositori hanya berisi kode sumber. Konten pribadi yang diunggah administrator (PDF e-book, sampul, foto, gambar artikel, berkas backup) dan berkas `.env` diabaikan oleh Git melalui `.gitignore`. Buku demonstrasi pada seeder memakai PDF yang dibuat otomatis oleh aplikasi, bukan karya berhak cipta.

## Lisensi

Kode sumber dirilis dengan [lisensi MIT](LICENSE): siapa pun boleh melihat, menyalin, memodifikasi, dan mengembangkannya. Lisensi ini **tidak** mencakup konten yang diunggah melalui aplikasi (buku, artikel, foto), yang tetap menjadi hak cipta pemiliknya. Pustaka pihak ketiga tercantum di [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).
