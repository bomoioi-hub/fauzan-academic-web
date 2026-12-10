# Administrator Manual

Manual ini ditujukan bagi Super Admin, yaitu pemilik website. Seluruh pekerjaan dilakukan melalui peramban tanpa menyentuh kode. Tangkapan layar diambil dari aplikasi yang sedang berjalan.

## 1. Mengenal Dashboard

Setelah login, Anda masuk ke **Dashboard** (`/admin`). Baris atas menampilkan total anggota beserta pertambahan 30 hari terakhir, total e-book, total artikel, total pembacaan buku, total unduhan, dan jumlah kunjungan 30 hari. Grafik di bawahnya membandingkan kunjungan harian dengan jumlah pembaca buku selama 14 hari. Statistik kunjungan dihitung di server tanpa cookie pelacak pihak ketiga, dan kunjungan dari bot mesin pencari diabaikan. Panel lain menampilkan anggota terbaru, buku dan artikel terpopuler, serta aktivitas administratif terakhir. Menu di sisi kiri dikelompokkan menjadi Konten, Profil & Situs, Pengguna, dan Keamanan; pada ponsel, menu dibuka melalui tombol ☰.

![Dashboard](../screenshots/06-admin-dashboard.jpg)

## 2. Mengatur Identitas Website

Buka **Pengaturan Website**. Pengaturan dibagi menjadi tab Identitas Website, Warna Tema, Kontak, Tautan Akademik & Sosial, SEO, Beranda, serta Keanggotaan & Privasi. Pada tab **Identitas Website** Anda dapat mengubah nama website, tagline, deskripsi singkat (dipakai sebagai meta description bawaan), logo, favicon, teks logo yang tampil bila belum ada gambar logo, dan teks footer. Tekan **Simpan Pengaturan** setelah selesai; perubahan langsung tampil di seluruh halaman.

![Pengaturan identitas](../screenshots/07-pengaturan-identitas.jpg)

Tab **Tautan Akademik & Sosial** menyimpan alamat Google Scholar, Scopus, SINTA, ORCID, ResearchGate, LinkedIn, GitHub, dan media sosial. Tautan yang dikosongkan tidak akan ditampilkan. Tautan yang diisi otomatis muncul di footer, halaman Tentang, halaman Publikasi, dan halaman Kontak.

![Tautan akademik](../screenshots/08-pengaturan-tautan-akademik.jpg)

Tab **Warna Tema** mengatur warna utama (navy) dan warna aksen (gold). Pilih warna dengan pemilih warna atau ketik kode heksadesimal seperti `#14213d`.

![Warna tema](../screenshots/09-pengaturan-warna-tema.jpg)

Tab **Keanggotaan & Privasi** berisi tiga pengaturan penting: membuka atau menutup registrasi anggota, mewajibkan verifikasi email sebelum anggota membaca buku, dan teks kebijakan privasi yang harus disetujui saat pendaftaran.

## 3. Mengelola Profil Pemilik

Nama, gelar, foto, dan biografi yang tampil di beranda serta halaman Tentang diatur di menu **Profil Pemilik**. Tab **Biografi** memuat gelar depan, nama lengkap, gelar belakang, jabatan, institusi, fakultas, *headline* (kalimat besar di beranda), deskripsi singkat, bidang penelitian (satu per baris, ditampilkan sebagai label), dan biografi lengkap dengan editor teks. Unggah foto profil pada kolom di sisi kiri; potret vertikal dengan rasio 4:5 memberi hasil terbaik. Foto diperkecil dan dikonversi ke format WebP secara otomatis. Anda juga dapat mengunggah CV dalam format PDF untuk ditampilkan sebagai tombol unduh di halaman Tentang.

![Profil pemilik](../screenshots/10-profil-pemilik.jpg)

Tab **Pendidikan**, **Pengalaman**, **Keahlian**, dan **Aktivitas Akademik** bekerja dengan pola yang sama: isi formulir di kiri lalu tekan **Tambah**; untuk mengubah data, tekan ikon pensil pada kartu di kanan, ubah isinya, lalu **Simpan perubahan**; untuk menghapus, tekan ikon tempat sampah. Pada Keahlian, isian *Level* (0–100) menentukan panjang bar, dan isian ikon memakai nama Bootstrap Icons seperti `bi-cpu` atau `bi-bank` (daftar lengkap di https://icons.getbootstrap.com).

![Riwayat pendidikan](../screenshots/11-profil-pendidikan.jpg)

## 4. Mengunggah E-Book

Siapkan kategori terlebih dahulu melalui **Kategori Buku** (contoh bawaan: Buku Teks, Monograf, Buku Populer, Fiksi). Isi nama, lalu tekan Tambah; slug URL dibuat otomatis.

![Kategori buku](../screenshots/12-kategori-buku.jpg)

Buka **E-Book → Unggah Buku Baru**. Kolom kiri berisi informasi buku: judul, subjudul, penulis, penerbit, tahun terbit, jumlah halaman (boleh dikosongkan; akan dihitung otomatis dari PDF), bahasa, edisi, ISBN, ringkasan singkat untuk kartu katalog, deskripsi lengkap dengan editor teks, dan daftar isi (satu bab per baris). Bagian SEO di bawahnya opsional.

![Formulir unggah buku](../screenshots/13-unggah-buku-form.jpg)

Kolom kanan mengatur publikasi dan berkas. Pilih **Status** *Terbit* agar buku tampil di katalog (pilih *Draft* untuk menyembunyikannya sementara), pilih **Ketersediaan** (Tersedia, Segera Hadir, Tidak Tersedia), centang **Buku unggulan** bila buku ingin tampil di beranda dan rak unggulan, lalu centang kategorinya.

**Mengunggah sampul.** Pada kartu *Sampul Buku*, pilih gambar JPG, PNG, atau WebP dengan rasio 2:3 (contoh 1200×1800 piksel). Pratinjau langsung tampil sebelum disimpan. Gambar diperkecil dan dikonversi otomatis, dan sampul inilah yang menjadi elemen visual utama di katalog.

**Mengunggah PDF.** Pada kartu *Berkas PDF*, pilih berkas naskah. Sistem memeriksa bahwa isi berkas benar-benar PDF (bukan hanya ekstensinya), lalu menyimpannya di penyimpanan privat dengan nama acak sehingga tidak dapat dibuka lewat alamat URL langsung. Isian **Halaman pratinjau untuk pengunjung** menentukan berapa halaman pertama yang boleh dilihat pengunjung yang belum login; setelah disimpan, sistem memotong halaman-halaman itu menjadi PDF pratinjau tersendiri. Untuk PDF modern yang tidak dapat dipotong di server, pratinjau dibuat otomatis melalui peramban Anda (biarkan halaman tetap terbuka beberapa detik setelah menyimpan sampai muncul tanda centang hijau). Bila perlu, Anda juga dapat mengunggah PDF pratinjau buatan sendiri melalui tautan *Unggah PDF pratinjau manual*.

Tekan **Simpan Buku**. Halaman akan kembali ke formulir edit dengan pesan berhasil, dan tombol **Preview buku** membuka buku di pembaca untuk diperiksa.

![Buku berhasil disimpan](../screenshots/14-unggah-buku-berhasil.jpg)

## 5. Mengatur Hak Akses Buku

Kartu **Pengaturan Akses** menawarkan tiga mode. *Hanya baca online* membuat buku dapat dibaca di pembaca peramban oleh semua anggota yang login, tanpa tombol unduh. *Baca online & unduh* menambahkan tombol **Unduh PDF**, dan setiap unduhan tercatat. *Hanya anggota tertentu* membatasi buku untuk anggota yang Anda pilih; saat mode ini dipilih, muncul daftar anggota dengan kotak pencarian, dan sakelar *Anggota terpilih boleh mengunduh* menentukan apakah anggota terpilih juga boleh mengunduh. Akses dapat dicabut kapan saja dengan menghapus centang.

![Hak akses buku](../screenshots/15-hak-akses-buku.jpg)

Hak akses juga dapat diberikan dari sisi anggota melalui **Anggota → Edit → Akses Buku Terbatas**. Perlu diingat bahwa perlindungan ini membatasi siapa yang dapat membuka dan mengunduh berkas serta mencatat setiap aksesnya, tetapi tidak ada teknologi yang dapat sepenuhnya mencegah orang yang berhak membaca untuk menangkap layar. Untuk naskah yang sangat sensitif, gunakan mode *Hanya baca online* atau *Hanya anggota tertentu*.

Daftar seluruh buku dapat dilihat di menu **E-Book**, lengkap dengan status, mode akses, serta jumlah baca dan unduh. Ikon mata membuka halaman publik, pensil membuka formulir edit, dan tempat sampah menghapus buku (penghapusan lunak; data dapat dipulihkan dari backup).

![Daftar buku](../screenshots/16-daftar-buku.jpg)

## 6. Mengelola Anggota

Menu **Anggota** menampilkan seluruh akun beserta status, status verifikasi email (ikon centang hijau), jumlah buku dibaca, dan jumlah unduhan. Gunakan kotak pencarian serta filter status dan peran untuk menyaring.

![Daftar anggota](../screenshots/24-daftar-anggota.jpg)

Ikon lingkaran bergaris memblokir anggota; anggota yang diblokir langsung dikeluarkan dari sesinya dan tidak dapat login hingga diaktifkan kembali. Ikon tempat sampah menghapus akun. Halaman **Edit** memungkinkan Anda mengubah data akun, peran, status, menandai email sebagai terverifikasi (berguna bila email verifikasi tidak sampai), mengatur ulang password anggota, dan memberi akses buku terbatas. Anda tidak dapat memblokir, menurunkan peran, atau menghapus akun Anda sendiri.

![Edit anggota](../screenshots/25-edit-anggota.jpg)

Halaman detail anggota (ikon mata) menampilkan riwayat pembacaan lengkap dengan halaman terakhir, riwayat unduhan dengan waktu dan alamat IP, buku favorit, serta akses buku khusus.

![Riwayat anggota](../screenshots/26-riwayat-anggota.jpg)

## 7. Membuat Artikel Blog

Buka **Artikel Blog → Tulis Artikel**. Ketik judul pada kolom besar di atas; slug URL terisi otomatis dan dapat diubah. Tulis isi artikel di editor WYSIWYG yang mendukung judul bagian, cetak tebal dan miring, tautan, kutipan, blok kode, daftar, video YouTube, dan gambar. Tombol gambar pada toolbar mengunggah gambar langsung ke server. Jumlah kata dan estimasi waktu baca diperbarui saat Anda mengetik.

![Menulis artikel](../screenshots/17-tulis-artikel.jpg)

Di kolom kanan pilih kategori, isi tag yang dipisahkan koma (tag baru dibuat otomatis), dan unggah gambar utama. Bagian *Ringkasan & SEO* memuat ringkasan, SEO title, dan meta description; bila dikosongkan, ringkasan dibuat otomatis dari isi artikel. Tiga tombol publikasi tersedia: **Terbitkan Sekarang**, **Jadwalkan** (isi dahulu tanggal dan jam pada kolom *Jadwal terbit*; artikel otomatis tampil saat waktunya tiba), dan **Simpan sebagai Draft**. Sakelar *artikel pilihan* menjadikan artikel tampil besar di bagian atas halaman Blog. Isi artikel dibersihkan dari skrip berbahaya sebelum disimpan.

Kategori dan tag dikelola melalui menu **Kategori Artikel** dan **Tag Artikel**.

![Daftar artikel](../screenshots/18-daftar-artikel.jpg)

## 8. Mengelola Publikasi Ilmiah dan Penelitian

Menu **Publikasi** menyimpan artikel jurnal, prosiding, bab buku, dan buku. Tulis penulis dalam format APA (contoh `Ahmadi, F. N., & Rahman, A.`) karena halaman Publikasi menyusun sitasi gaya APA 7 dari data ini. Kolom DOI cukup diisi dengan bentuk `10.xxxx/...`; sistem memvalidasi formatnya dan membuat tautan `https://doi.org/...` secara otomatis. Sakelar *Tampilkan di beranda* memprioritaskan publikasi di bagian Research & Publications beranda.

![Tambah publikasi](../screenshots/19-tambah-publikasi.jpg)

![Daftar publikasi](../screenshots/20-daftar-publikasi.jpg)

Menu **Penelitian & Proyek** menyimpan penelitian, proyek pengembangan, dan pengabdian masyarakat beserta peran, pendana, periode, dan status. Penelitian berstatus *Berjalan* tampil di beranda.

![Penelitian dan proyek](../screenshots/21-penelitian-proyek.jpg)

## 9. Pesan Masuk

Pesan dari formulir kontak masuk ke menu **Pesan Masuk**, dengan tab penyaring Baru, Dibaca, Dibalas, dan Diarsipkan. Membuka pesan otomatis mengubah statusnya menjadi *Dibaca*. Tombol **Balas via Email** membuka aplikasi email Anda dengan subjek terisi; setelah membalas, ubah status menjadi *Dibalas*. Untuk menerima notifikasi email setiap ada pesan baru, aktifkan pengaturan di tab Kontak (memerlukan konfigurasi SMTP).

![Pesan masuk](../screenshots/22-pesan-masuk.jpg)

![Detail pesan](../screenshots/23-detail-pesan.jpg)

## 10. Keamanan dan Audit

Menu **Audit Log** mencatat setiap aksi administratif (membuat, mengubah, menghapus, memblokir, backup, restore) dan peristiwa autentikasi (login berhasil, login gagal, reset password) beserta pengguna, waktu, dan alamat IP. Gunakan filter kategori, tanggal, dan pencarian untuk menelusuri.

![Audit log](../screenshots/29-audit-log.jpg)

Menu **Status Keamanan** memeriksa konfigurasi server (mode debug, HTTPS, password bawaan, ekstensi PHP, batas unggah), menampilkan jumlah login gagal 24 jam terakhir, dan menyediakan tombol pembersih cache. Usahakan semua butir bertanda centang hijau sebelum website dipublikasikan.

![Status keamanan](../screenshots/30-status-keamanan.jpg)

Pencadangan dan pemulihan dijelaskan di [Panduan Backup & Restore](04-backup-restore.md).
