# ERD dan Dokumentasi Database

Database dirancang relasional dengan *foreign key*, indeks, dan *unique constraint* pada kolom yang harus unik (email, slug, kunci pengaturan, kode peran dan izin). Penghapusan lunak (*soft delete*) diterapkan pada entitas konten yang berisiko terhapus tidak sengaja, yaitu `users`, `books`, `blog_posts`, `publications`, dan `research_projects`. Seluruh tabel memakai mesin InnoDB dengan *collation* `utf8mb4_unicode_ci`.

## Diagram Relasi

```mermaid
erDiagram
    roles ||--o{ users : "memiliki"
    roles ||--o{ role_permissions : ""
    permissions ||--o{ role_permissions : ""
    users ||--o{ book_reading_histories : "membaca"
    users ||--o{ book_download_histories : "mengunduh"
    users ||--o{ bookmarks : "memfavoritkan"
    users ||--o{ book_user_access : "diberi akses"
    users ||--o{ blog_posts : "menulis"
    users ||--o{ audit_logs : "melakukan"
    books ||--o{ book_category_relations : ""
    book_categories ||--o{ book_category_relations : ""
    books ||--o{ book_reading_histories : ""
    books ||--o{ book_download_histories : ""
    books ||--o{ bookmarks : ""
    books ||--o{ book_user_access : ""
    blog_categories ||--o{ blog_posts : "mengelompokkan"
    blog_posts ||--o{ blog_post_tags : ""
    blog_tags ||--o{ blog_post_tags : ""
    profiles ||--o{ education_histories : ""
    profiles ||--o{ experiences : ""
    profiles ||--o{ skills : ""
    profiles ||--o{ academic_activities : ""
```

## Kamus Tabel

| Tabel | Fungsi | Kolom kunci dan batasan |
|---|---|---|
| `roles` | Daftar peran (super_admin, member) | `code` unik |
| `permissions` | Daftar izin granular | `code` unik, `group` |
| `role_permissions` | Pivot peran–izin | PK gabungan (`role_id`,`permission_id`), FK cascade |
| `users` | Akun pengguna | `email` unik, FK `role_id`, `status` (active/blocked), `email_verified_at`, `avatar_path`, soft delete |
| `password_reset_tokens`, `sessions` | Bawaan Laravel | — |
| `profiles` | Profil pemilik website (biografi, jabatan, institusi, bidang riset) | satu baris aktif |
| `education_histories` | Riwayat pendidikan | FK `profile_id`, `sort_order` |
| `experiences` | Pengalaman akademik/profesional | FK `profile_id`, `start_year`, `end_year` |
| `skills` | Bidang keahlian | FK `profile_id`, `level` 0–100 |
| `academic_activities` | Aktivitas akademik (seminar, reviewer, pengabdian) | FK `profile_id`, `activity_date` |
| `books` | Metadata e-book | `slug` unik, `file_path` (disk privat), `cover_path`, `access_mode`, `is_featured`, `status`, indeks (`status`,`published_year`), soft delete |
| `book_categories` | Kategori buku | `slug` unik |
| `book_category_relations` | Pivot buku–kategori | PK gabungan, FK cascade |
| `book_user_access` | Anggota yang berhak atas buku `restricted` | PK gabungan |
| `book_reading_histories` | Riwayat baca + halaman terakhir | unik (`user_id`,`book_id`), `last_page`, `total_pages`, `read_count`, `last_read_at` |
| `book_download_histories` | Log unduhan | FK, `ip_address`, `created_at` terindeks |
| `bookmarks` | Buku favorit | unik (`user_id`,`book_id`) |
| `blog_categories` | Kategori artikel | `slug` unik |
| `blog_tags` | Tag artikel | `slug` unik |
| `blog_posts` | Artikel | `slug` unik, `status` (draft/scheduled/published), `published_at` terindeks, `seo_title`, `meta_description`, `views`, soft delete |
| `blog_post_tags` | Pivot artikel–tag | PK gabungan |
| `publications` | Publikasi ilmiah | `type`, `doi`, `url`, `year` terindeks, soft delete |
| `research_projects` | Penelitian dan proyek | `kind` (research/project), `status`, soft delete |
| `contact_messages` | Pesan pengunjung | `status` (new/read/replied/archived) terindeks |
| `website_settings` | Pengaturan kunci–nilai | `key` unik, `type`, `group` |
| `audit_logs` | Jejak audit | FK `user_id` nullable, `action`, `subject_type/id`, `ip_address`, indeks `created_at` |
| `page_visits` | Statistik kunjungan harian ringan | unik (`visit_date`,`path_group`) |
| `backups` | Daftar berkas cadangan | `type` (database/files), `file_name`, `size` |

## Seeder

`RolePermissionSeeder` membuat peran dan izin, `SuperAdminSeeder` membuat akun Super Admin awal dari variabel `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`; bila kosong dipakai nilai bawaan yang wajib diganti setelah login pertama), `SettingSeeder` mengisi identitas awal website, dan `DemoContentSeeder` mengisi profil, publikasi, artikel, serta buku demonstrasi yang PDF-nya dibuat otomatis sehingga tidak ada berkas berhak cipta di repositori.
