# Laporan Pembangunan per Fase

Dokumen ini mencatat, untuk setiap fase, berkas yang dibuat, tabel yang ditambahkan, fitur yang selesai, hasil pengujian, serta galat yang ditemukan beserta solusinya. Seluruh pengujian dijalankan pada PHP 8.3, Laravel 13.46, dan MariaDB; pengujian server dilakukan dengan server bawaan PHP serta Apache + mod_php (meniru XAMPP) dalam dua tata letak: subfolder `htdocs/fauzan-academic-web/public` dan akar domain bergaya InfinityFree.

## Fase 1 — Foundation

**Berkas utama:** `database/migrations/*` (4 berkas), `app/Models/*` (22 model), `app/Http/Middleware/{EnsureRole,EnsurePermission,EnsureUserIsActive,SecurityHeaders,TrackVisit}.php`, `app/Http/Controllers/Auth/*` (4 kontroler), `app/Services/{SettingService,AuditLogger,ImageService}.php`, `app/Notifications/*`, `database/seeders/{RolePermissionSeeder,SuperAdminSeeder,SettingSeeder}.php`, `resources/views/layouts/{site,member,admin}.blade.php`, `public/css/app.css`, `public/css/admin.css`, `public/js/app.js`, serta aset vendor lokal di `public/vendor`.

**Tabel:** `roles`, `permissions`, `role_permissions`, `users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, `website_settings`, `audit_logs`, `page_visits`.

**Fitur selesai:** registrasi dengan persetujuan privasi dan honeypot anti-bot, login dengan penguncian brute force, logout, verifikasi email, lupa dan reset password, ubah password, edit profil dan foto, RBAC dengan 2 peran dan 13 izin, pengaturan dinamis yang di-cache, header keamanan, dan layout publik, anggota, serta admin.

**Galat dan solusi:** server pengembangan PHP gagal memuat `server.php` karena dijalankan dari folder yang salah; diperbaiki dengan menjalankannya dari folder `public`. Pengujian CSRF semula mencari kelas `ValidateCsrfToken`, padahal Laravel 13 menamainya `PreventRequestForgery`; pengujian disesuaikan agar memeriksa keduanya.

## Fase 2 — Personal Profile

**Berkas utama:** `Site/HomeController`, `Site/ContactController`, `Site/PublicationController`, `Admin/ProfileController`, `Admin/ProfileItemController`, `Admin/SettingController`, `Admin/MessageController`, view `site/home`, `site/about`, `site/contact`, `site/publications`, `admin/settings`, `admin/profile/*`, `admin/messages/*`.

**Tabel:** `profiles`, `education_histories`, `experiences`, `skills`, `academic_activities`, `contact_messages`, `publications`, `research_projects`.

**Fitur selesai:** beranda dinamis (hero, about, buku unggulan, publikasi, penelitian, blog, kontak), halaman Tentang lengkap, manajemen profil pemilik dengan unggah foto dan CV, CRUD pendidikan, pengalaman, keahlian, dan aktivitas akademik, tujuh kelompok pengaturan website, formulir kontak dengan honeypot dan rate limiting, serta manajemen status pesan.

**Galat dan solusi:** foto bawaan di hero tampak abu-abu pudar karena kelas `.placeholder` bentrok dengan kelas *placeholder loading* bawaan Bootstrap 5; kelas diganti menjadi `.photo-ph`. Kartu penelitian di beranda memanjang dan menimpa bagian blog karena gaya `height:100%`; kartu dalam kolom bertumpuk diberi `h-auto`. Pada ponsel foto terlalu besar sehingga nama baru terlihat setelah digulir; lebar foto pada layar kecil dibatasi 230 px.

## Fase 3 — E-Book Library

**Berkas utama:** `Site/BookController`, `Member/ReaderController`, `Member/LibraryController`, `Member/DashboardController`, `Admin/BookController`, `Admin/BookCategoryController`, `Services/BookAccessService`, `Services/BookPreviewService`, `Services/DemoPdfGenerator`, view `site/books/*`, `member/*` (termasuk `member/reader` berbasis PDF.js), `admin/books/*`, `components/book-card`.

**Tabel:** `book_categories`, `books`, `book_category_relations`, `book_user_access`, `book_reading_histories`, `book_download_histories`, `bookmarks`.

**Fitur selesai:** katalog rak sampul dengan pencarian, filter, pengurutan, rak unggulan, dan buku terkait; detail buku dengan JSON-LD; unggah sampul (dioptimasi ke WebP) dan PDF ke penyimpanan privat bernama UUID; tiga mode akses plus daftar anggota berizin; pratinjau terbatas untuk tamu; pembaca PDF.js dengan navigasi, zoom, layar penuh, daftar halaman, pencarian teks, pintasan, dan lanjut-baca; favorit, riwayat baca, riwayat unduhan, dan dashboard anggota.

**Galat dan solusi:** (1) Pengujian menemukan galat *Undefined array key "slug"* ketika kolom opsional tidak dikirim; kontroler diperbaiki memakai `?? null`. (2) Berkas PHP yang diberi ekstensi `.pdf` semula lolos dalam pengujian karena `UploadedFile::fake()` menebak MIME dari ekstensi; pengujian diganti memakai berkas unggahan sungguhan, dan sebagai pertahanan berlapis ditambahkan pemeriksaan tanda tangan biner `%PDF-`. (3) Pustaka FPDI versi gratis gagal membaca PDF modern ber-*object stream* (dikonfirmasi dengan PDF 1.7 terkompresi); ditambahkan jalur cadangan yang merender halaman pratinjau di peramban admin dengan PDF.js lalu menyusunnya menjadi PDF di server. (4) Rancangan awal menyimpan status pratinjau sebagai properti dinamis pada model, yang berisiko ikut tersimpan sebagai kolom; dipindah ke properti kontroler. (5) Pratinjau sampul di formulir tidak tampil karena di dalam *inline handler* `URL` terbaca sebagai `document.URL`; diganti `window.URL`. (6) Teks judul sampul demo terpotong; pembungkusan baris diubah berdasarkan lebar piksel font. (7) Jumlah halaman buku demo di seeder adalah perkiraan yang meleset; kini dihitung dari PDF.

## Fase 4 — Blog

**Berkas utama:** `Site/BlogController`, `Admin/BlogPostController`, `Admin/BlogCategoryController`, `Admin/BlogTagController`, `Support/HtmlSanitizer`, view `site/blog/*`, `admin/posts/*`, `admin/taxonomy`, `components/post-card`.

**Tabel:** `blog_categories`, `blog_tags`, `blog_posts`, `blog_post_tags`.

**Fitur selesai:** CRUD artikel dengan editor Quill, unggah gambar dari editor, gambar utama, draft, terbit, penjadwalan tanpa cron, artikel pilihan, kategori, tag otomatis dari teks, SEO title, meta description, slug otomatis dan unik, estimasi waktu baca, artikel terkait, progres baca, Open Graph dan JSON-LD `BlogPosting`, serta sanitasi XSS.

**Galat dan solusi:** logika tombol *Terbitkan* semula memakai ekspresi `match` yang mengubah status sebelum membaca status lama, sehingga tanggal terbit asli bisa tertimpa; ditulis ulang agar tanggal terbit dipertahankan bila artikel sudah pernah tayang.

## Fase 5 — Dashboard & Analytics

**Berkas utama:** `Admin/DashboardController`, `Admin/MemberController`, `Admin/AuditLogController`, `Admin/BackupController`, `Admin/SecurityController`, `Admin/PublicationController`, `Admin/ResearchProjectController`, `Services/BackupService`, view `admin/dashboard` (grafik SVG tanpa pustaka), `admin/members/*`, `admin/audit`, `admin/backups`, `admin/security`, `admin/publications/*`, `admin/research/*`.

**Tabel:** `backups` (ditambah pemanfaatan `audit_logs` dan `page_visits`).

**Fitur selesai:** KPI dan grafik 14 hari, anggota terbaru, buku dan artikel populer, manajemen anggota (lihat, edit, blokir, aktifkan, hapus, riwayat baca dan unduh, akses buku), audit log dengan filter, backup database murni PHP dan backup berkas ZIP, restore dari server maupun unggahan dengan konfirmasi password, serta daftar periksa keamanan.

**Galat dan solusi:** dump database semula membaca nama kolom dari variabel baris setelah perulangan selesai (bernilai `false`); diperbaiki dengan menyimpan nama kolom dari baris pertama. Label sumbu grafik berulang karena pembulatan; nilai maksimum dibulatkan ke kelipatan empat. Judul kartu "Anggota Terbaru" tampil terlalu besar karena selektor CSS hanya menangkap anak langsung; selektor diperluas.

**Hasil uji khusus:** siklus backup → perusakan data (mengubah judul buku dan menghapus semua artikel) → restore mengembalikan 7 buku, 3 pengguna, dan 5 artikel secara utuh; teks berisi tanda kutip, titik koma, garis miring terbalik, dan baris berawalan `--` pulih identik; sampul yang dihapus pulih dari arsip ZIP.

## Fase 6 — Testing & Deployment

**Berkas utama:** `tests/Feature/{AuthTest,BookAccessTest,AdminContentTest}.php`, `tests/TestCase.php`, `Site/SeoController`, `.htaccess` (akar), `public/.htaccess`, `public/.user.ini`, `.env.example`, `README.md`, `LICENSE`, `SECURITY.md`, `THIRD_PARTY_NOTICES.md`, dan seluruh berkas `docs/`.

**Pengujian fungsional dan keamanan otomatis:** 37 pengujian, 152 asersi, **semua lulus**. Cakupannya meliputi registrasi dan upaya menyisipkan peran admin, password lemah, honeypot, login dan pengalihan per peran, penguncian setelah 5 kegagalan, akun terblokir, reset password, ubah password, pembatasan akses admin, CSRF, isolasi berkas PDF dari URL publik, akses tamu, anggota belum terverifikasi, mode baca saja, unduh tercatat, akses terbatas, buku draft, penolakan permintaan lintas situs, progres baca, pratinjau terbatas tepat N halaman, favorit, pencarian katalog, unggah buku lengkap, penolakan berkas PHP berkedok PDF, sunting dan hapus lunak buku, sanitasi XSS artikel, penjadwalan artikel (dengan perjalanan waktu), slug unik, pengaturan identitas, validasi warna tema terhadap injeksi CSS, kontak, blokir anggota, validasi DOI, CRUD profil, backup, pratinjau dari peramban, sitemap, dan robots.txt.

**Pengujian end-to-end di peramban (Chrome headless):** 31 halaman admin dan anggota dibuka tanpa galat JavaScript; alur nyata unggah foto profil, unggah buku dengan sampul dan PDF, pengaturan akses terbatas, menulis dan menerbitkan artikel, menambah publikasi, backup database dan berkas, registrasi anggota baru, verifikasi oleh admin, membaca, berpindah halaman, membuka daftar halaman, mencari teks, menambah favorit, dan mengunduh berjalan berurutan dan menghasilkan 54 tangkapan layar dokumentasi.

**Pengujian responsif:** tangkapan layar pada lebar 1366 px (desktop), 820 px (tablet), dan 390 px (ponsel, rasio piksel 2) untuk beranda, katalog, dan detail buku.

**Pengujian keamanan di Apache:** akses langsung ke `.env`, `composer.json`, `vendor/autoload.php`, kode aplikasi, seeder, log, dan berkas PDF privat ditolak (403/404) baik pada tata letak subfolder XAMPP maupun tata letak akar domain bergaya InfinityFree; aset publik tetap tersaji.

**Pengujian performa ringan:** aset dilayani dengan kompresi dan header kedaluwarsa 30 hari (font 1 tahun), gambar dikonversi ke WebP dan diberi `loading="lazy"`, PDF di pembaca dirender per halaman hanya saat mendekati layar, dan sitemap di-cache satu jam.

**Galat dan solusi:** `.htaccess` akar versi awal memblokir semua jalur berawalan `vendor`, sehingga aset PDF.js dan Bootstrap di `public/vendor` ikut tertolak pada tata letak InfinityFree; diganti dengan aturan yang meneruskan seluruh permintaan ke `public/`, sehingga berkas di luar `public` tidak mungkin dijangkau. Pengujian otomatis sempat gagal massal karena mewarisi `APP_URL` subfolder dari `.env`; `APP_URL` kini dikunci di `phpunit.xml`.

**Penelusuran batasan hosting:** InfinityFree membatasi ukuran berkas 10 MB di tingkat sistem berkas serta jumlah berkas per akun; batasan ini dan cara menyiasatinya dicatat di panduan deployment.
