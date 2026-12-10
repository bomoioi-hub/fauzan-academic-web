# Panduan Backup dan Restore

Website ini menyimpan dua jenis data yang harus dicadangkan secara terpisah. **Database** berisi akun anggota, metadata buku, artikel, publikasi, pengaturan, riwayat baca, dan audit log. **Berkas** berisi PDF e-book, PDF pratinjau, sampul, foto profil, logo, dan gambar artikel. Keduanya dapat dicadangkan dan dipulihkan langsung dari dashboard tanpa memerlukan akses shell, sehingga cara yang sama berlaku di XAMPP maupun di shared hosting.

![Backup dan restore](../screenshots/28-backup-restore.jpg)

## Membuat Backup

Buka **Backup & Restore**. Tekan **Buat Backup Database** untuk menghasilkan berkas `db-TANGGAL-JAM.sql`, dan tekan **Buat Backup Berkas** untuk menghasilkan `files-TANGGAL-JAM.zip`. Backup berkas memerlukan ekstensi PHP `zip`. Keduanya muncul di tabel di bawahnya bersama ukuran, waktu, dan pembuatnya. Tekan ikon unduh untuk menyimpan salinan ke komputer Anda.

Berkas backup disimpan di `storage/app/private/backups`, yang tidak dapat diakses lewat URL dan hanya dapat diunduh oleh Super Admin. Meski demikian, backup yang hanya tersimpan di server yang sama tidak melindungi dari kerusakan server. Kebiasaan yang disarankan adalah membuat backup database setiap minggu dan setiap kali selesai mengunggah buku atau artikel penting, membuat backup berkas setiap kali menambah buku baru, lalu menyimpan salinannya di luar server, misalnya di Google Drive atau diska eksternal. Hapus backup lama dari server secara berkala agar tidak memenuhi kuota hosting. Karena backup database memuat data anggota (nama, email, hash password), perlakukan berkasnya sebagai data rahasia.

## Restore dari Backup yang Ada di Server

Tekan ikon panah melingkar pada baris backup yang dikehendaki. Jendela konfirmasi akan meminta password akun Anda sebagai pengaman. **Restore database mengganti seluruh isi database** dengan isi berkas backup, sehingga data yang dibuat setelah backup tersebut akan hilang; buatlah backup terbaru terlebih dahulu bila ragu. Restore berkas menyalin kembali isi ZIP ke folder unggahan dan menimpa berkas bernama sama. Setelah restore database, Anda mungkin perlu login ulang.

## Restore dari Berkas Unggahan

Bagian **Restore dari Berkas Unggahan** dipakai untuk memindahkan data antarserver, misalnya dari XAMPP di komputer ke hosting. Pilih jenis (Database `.sql` atau Berkas `.zip`), pilih berkas, masukkan password Anda, lalu tekan **Restore**. Sistem hanya menerima berkas `.sql` yang dihasilkan aplikasi ini dan arsip `.zip` yang berisi folder unggahan; isi ZIP diperiksa agar tidak dapat menulis di luar folder yang diizinkan dan berkas skrip PHP diabaikan.

Batas ukuran berkas unggahan mengikuti `upload_max_filesize` dan `post_max_size` di server. Pada hosting gratis yang membatasi ukuran unggahan (InfinityFree membatasi sekitar 10 MB per berkas), arsip berkas yang besar sebaiknya dipindahkan lewat FTP ke `public/uploads` dan `storage/app/private`, sedangkan database dipindahkan lewat phpMyAdmin seperti dijelaskan di bawah.

## Alternatif melalui phpMyAdmin

Berkas `.sql` hasil backup adalah dump MySQL standar, sehingga dapat juga diimpor melalui phpMyAdmin: pilih database, buka tab **Import**, pilih berkas `.sql`, lalu tekan **Go**. Sebaliknya, ekspor dari phpMyAdmin (tab **Export** → format SQL) dapat dipakai sebagai backup manual. Restore melalui dashboard hanya menerima berkas yang dibuat oleh dashboard, sedangkan ekspor phpMyAdmin harus diimpor kembali melalui phpMyAdmin.

## Backup Manual Tanpa Dashboard

Bila dashboard tidak dapat diakses, cadangkan dengan menyalin folder `public/uploads` dan `storage/app/private`, berkas `.env`, serta mengekspor database melalui phpMyAdmin. Tiga komponen itu, ditambah kode sumber dari GitHub, cukup untuk membangun ulang website sepenuhnya.

## Pengujian Fitur Ini

Siklus backup dan restore telah diuji dengan merusak data (mengubah judul buku dan menghapus seluruh artikel), lalu memulihkan dari backup; jumlah baris dan isi kembali utuh, termasuk teks yang mengandung tanda kutip, titik koma, dan baris yang diawali `--`. Restore berkas juga diuji dengan menghapus sampul buku lalu memulihkannya dari arsip ZIP.
