# Struktur Folder dan Roadmap Implementasi

## Struktur Folder

```
fauzan-academic-web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/      # Dashboard Super Admin (buku, blog, profil, anggota, pesan, publikasi, backup, audit, pengaturan)
│   │   │   ├── Auth/       # Registrasi, login, verifikasi email, lupa/reset password
│   │   │   ├── Member/     # Dashboard anggota, profil, favorit, riwayat, reader
│   │   │   └── Site/       # Halaman publik (beranda, tentang, buku, blog, publikasi, kontak, sitemap)
│   │   ├── Middleware/     # EnsureRole, EnsurePermission, EnsureUserIsActive, TrackVisit, SecurityHeaders
│   │   └── Requests/       # Validasi masukan (FormRequest)
│   ├── Models/             # Eloquent model + relasi + scope
│   ├── Services/           # SettingService, AuditLogger, BackupService, ImageService, BookAccessService, DemoPdfGenerator
│   ├── Support/            # Helper (sanitasi HTML, estimasi waktu baca)
│   └── Providers/
├── database/
│   ├── migrations/         # Skema lengkap
│   └── seeders/            # Peran, izin, Super Admin, pengaturan, data demo
├── docs/
│   ├── analisis/           # Arsitektur, ERD, roadmap
│   ├── manual/             # Panduan instalasi, Administrator Manual, Member Manual, backup & restore, deployment
│   └── screenshots/        # Tangkapan layar aktual aplikasi
├── public/
│   ├── css/app.css, js/app.js
│   └── vendor/             # Bootstrap, Bootstrap Icons, PDF.js, Quill (tanpa build Node.js)
├── resources/views/
│   ├── layouts/            # site.blade.php, admin.blade.php, auth.blade.php
│   ├── site/  member/  admin/  auth/  emails/  components/
├── routes/web.php
├── storage/app/private/    # PDF e-book & berkas cadangan (tidak publik, diabaikan Git)
├── storage/app/public/     # Sampul, foto, gambar artikel (diabaikan Git)
└── tests/Feature/          # Pengujian fungsional & keamanan
```

## Roadmap

Fase 1 (Foundation) membangun proyek Laravel, seluruh migrasi database, seeder, autentikasi lengkap (registrasi dengan persetujuan kebijakan privasi, login dengan pembatasan percobaan, logout, verifikasi email, lupa dan reset password, ubah password, edit profil dan foto), RBAC beserta middleware, serta layout publik, anggota, dan admin. Fase 2 (Personal Profile) membangun beranda dinamis, halaman Tentang Saya, manajemen profil (biografi, pendidikan, pengalaman, keahlian, aktivitas akademik), pengaturan website, dan formulir kontak dengan manajemen pesan. Fase 3 (E-Book Library) membangun manajemen buku dan kategori, unggah PDF dan sampul dengan validasi MIME, penyimpanan privat, katalog dengan pencarian, filter, dan pengurutan, halaman detail dengan buku terkait, pembaca PDF.js dengan navigasi, zoom, layar penuh, daftar halaman, pencarian teks dan lanjut-baca, serta favorit, riwayat baca, riwayat unduh, dan dashboard anggota. Fase 4 (Blog) membangun CMS artikel dengan editor WYSIWYG, unggah gambar, draft, penjadwalan, kategori, tag, SEO title, meta description, slug otomatis, estimasi waktu baca, dan artikel terkait. Fase 5 (Dashboard & Analytics) membangun statistik dashboard, manajemen anggota beserta riwayatnya, manajemen publikasi dan penelitian, audit log, serta backup dan restore. Fase 6 (Testing & Deployment) menjalankan pengujian fungsional dan keamanan otomatis, pengujian responsif melalui tangkapan layar pada tiga ukuran layar, menyusun sitemap XML, robots.txt, dan Open Graph, lalu menulis dokumentasi bertangkapan layar asli serta panduan deployment ke hosting.

Setiap fase ditutup dengan laporan berisi berkas yang dibuat, tabel yang ditambahkan, fitur yang selesai, hasil pengujian, serta galat yang ditemukan dan solusinya (lihat `CHANGELOG.md` dan `docs/analisis/04-laporan-fase.md`).
