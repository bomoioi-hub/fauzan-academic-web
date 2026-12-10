# Dokumen Arsitektur — Fauzan Academic Web

## 1. Tujuan dan Lingkup

Fauzan Academic Web adalah aplikasi web berbasis Laravel yang menjadi pusat identitas akademik Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs. Aplikasi ini menggabungkan lima fungsi dalam satu platform: profil akademik, perpustakaan e-book digital dengan pembaca PDF di peramban, daftar publikasi dan penelitian, blog pribadi, serta formulir kontak. Seluruh konten (termasuk identitas pemilik, logo, favicon, warna tema, dan tautan akademik) disimpan di database dan dikelola melalui dashboard Super Admin, sehingga tidak ada identitas yang dikunci di dalam kode sumber. Kode sumber bersifat publik (lisensi MIT) dan dapat dipakai akademisi lain cukup dengan mengganti isi pengaturan melalui dashboard.

## 2. Teknologi

Aplikasi dibangun dengan Laravel 13 (PHP ≥ 8.3) memakai pola MVC, MySQL/MariaDB sebagai database, Bootstrap 5.3 dan Bootstrap Icons untuk antarmuka, Vanilla JavaScript untuk interaksi, PDF.js (Mozilla) untuk pembaca e-book, serta Quill sebagai editor WYSIWYG artikel. Semua aset frontend pihak ketiga disertakan sebagai berkas statis di `public/vendor`, sehingga aplikasi dapat dijalankan di XAMPP Windows tanpa Node.js dan tanpa proses build. Konfigurasi ini juga membuat aplikasi mudah dipindahkan ke hosting PHP/MySQL biasa, termasuk hosting gratis seperti InfinityFree yang tidak menyediakan akses SSH.

## 3. Arsitektur Lapisan

Permintaan HTTP masuk melalui `public/index.php`, melewati middleware global Laravel (sesi, CSRF, enkripsi cookie), lalu middleware khusus aplikasi: `role` (memeriksa peran pengguna), `permission` (memeriksa izin granular RBAC), `active` (menolak akun yang diblokir), dan `verified` (mewajibkan verifikasi email untuk membaca buku). Controller dipisah menjadi tiga namespace: `Public` untuk halaman pengunjung, `Member` untuk area anggota, dan `Admin` untuk dashboard Super Admin. Logika yang dipakai ulang ditempatkan di kelas `Services` (misalnya `SettingService` untuk pengaturan website yang di-cache, `AuditLogger` untuk jejak audit, `BackupService` untuk cadangan database dan berkas, dan `ImageService` untuk optimasi gambar unggahan). Model Eloquent memegang relasi dan *scope* query, sementara validasi masukan ditangani oleh kelas `FormRequest`.

```
Browser ──► public/index.php ──► Middleware (session, CSRF, throttle, role, permission, active, verified)
                                      │
                ┌─────────────────────┼─────────────────────┐
         Public Controllers    Member Controllers     Admin Controllers
                │                     │                     │
                └──────────► Services (Setting, Audit, Backup, Image, BookAccess)
                                      │
                               Eloquent Models ──► MySQL/MariaDB
                                      │
                    Storage: public disk (cover, gambar) | private disk (PDF e-book, backup)
```

## 4. Strategi Keamanan Berkas E-Book

Berkas PDF tidak pernah disimpan di folder `public`. Setiap unggahan PDF disimpan di disk `private` (`storage/app/private/books`) dengan nama acak hasil UUID, sehingga nama berkas tidak dapat ditebak. Pembaca PDF.js tidak memuat berkas melalui URL statis, melainkan melalui rute terproteksi `/reader/{book}/stream` yang menjalankan pemeriksaan berurutan: pengguna harus login, email terverifikasi, akun aktif, buku berstatus terbit, dan buku tersebut boleh diakses menurut aturan aksesnya (semua anggota, atau hanya anggota tertentu yang diberi izin oleh administrator). Respons stream dikirim dengan header `Content-Disposition: inline`, `Cache-Control: private, no-store`, dan `X-Content-Type-Options: nosniff`. Unduhan berjalan melalui rute terpisah yang hanya aktif bila buku diatur sebagai "dapat dibaca dan diunduh", dan setiap unduhan dicatat ke `book_download_histories`. Sebagai lapisan tambahan, `storage/app/.htaccess` menolak akses langsung bila server salah konfigurasi.

Perlu dinyatakan secara jujur bahwa perlindungan ini mengurangi risiko penyebaran, tetapi tidak dapat mencegah penyalinan sepenuhnya. Siapa pun yang berhak membaca sebuah buku di peramban secara teknis menerima isi halaman tersebut, dan dapat menangkap layar atau mengekstrak data dari memori peramban. Yang dijamin sistem ini adalah bahwa berkas tidak dapat diunduh tanpa login dan izin, akses setiap pengguna tercatat, dan administrator dapat mencabut akses kapan saja.

## 5. Model Akses Buku

Setiap buku memiliki dua atribut akses. Atribut `access_mode` menentukan perilaku baca, dengan nilai `read_only` (hanya dibaca online), `read_download` (dibaca dan diunduh), atau `restricted` (hanya anggota tertentu). Untuk mode `restricted`, daftar anggota yang berhak disimpan di tabel pivot `book_user_access`, dan izin unduh untuk mode ini mengikuti kolom `restricted_allow_download`. Atribut `preview_pages` menentukan berapa halaman pertama yang dapat dilihat pengunjung yang belum login. Saat PDF diunggah, `BookPreviewService` memotong N halaman pertama menjadi berkas PDF pratinjau tersendiri (memakai pustaka FPDI) yang juga disimpan di disk privat. Dengan cara ini pengunjung anonim tidak pernah menerima berkas lengkap. FPDI versi gratis tidak dapat membaca sebagian PDF modern yang memakai *cross-reference stream* terkompresi; bila pemotongan gagal, dashboard menampilkan pemberitahuan dan administrator dapat mengunggah PDF pratinjau secara manual.

## 6. Role-Based Access Control

RBAC diimplementasikan dengan tabel `roles`, `permissions`, dan `role_permissions`, ditambah kolom `role_id` pada `users`. Dua peran awal adalah `super_admin` (memiliki seluruh izin) dan `member`. Izin didefinisikan secara granular (misalnya `books.manage`, `blog.manage`, `members.manage`, `settings.manage`, `backup.manage`, `audit.view`), sehingga di masa depan dapat ditambahkan peran seperti "Editor Blog" tanpa mengubah kode controller. Registrasi publik selalu menghasilkan peran `member`; akun Super Admin hanya dibuat melalui seeder atau oleh Super Admin lain.

## 7. Pengaturan Dinamis

Tabel `website_settings` menyimpan pasangan kunci–nilai bertipe (teks, gambar, warna, boolean, JSON). `SettingService` memuat semua pengaturan sekali, menyimpannya di cache, dan membagikannya ke seluruh view melalui *view composer*. Cache dihapus otomatis setiap kali pengaturan disimpan. Warna tema disuntikkan sebagai CSS custom property (`--brand-primary`, `--brand-accent`), sehingga perubahan warna di dashboard langsung tercermin di seluruh halaman tanpa kompilasi ulang CSS.

## 8. Audit dan Pencadangan

Setiap aksi administratif yang mengubah data (membuat, memperbarui, menghapus, memblokir, mencadangkan, memulihkan) serta peristiwa autentikasi penting (login berhasil, login gagal, reset password) dicatat ke `audit_logs` bersama alamat IP, user agent, dan ringkasan perubahan. Pencadangan database dibuat dengan dump SQL murni PHP (tanpa bergantung pada `mysqldump`, agar berjalan di hosting yang tidak menyediakan shell), sedangkan pencadangan berkas membungkus folder unggahan ke dalam arsip ZIP. Berkas cadangan disimpan di disk privat dan hanya dapat diunduh oleh Super Admin.

## 9. Pemisahan Kode dan Konten

Kode sumber berada di repositori Git, sedangkan konten pribadi (berkas PDF, sampul, foto, gambar artikel, berkas cadangan, dan `.env`) berada di `storage/` dan diabaikan oleh `.gitignore`. Seeder hanya berisi data demonstrasi yang aman dipublikasikan, dan buku demonstrasi memakai PDF contoh yang dibuat sendiri oleh aplikasi, bukan karya berhak cipta.
