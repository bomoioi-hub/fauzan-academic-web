# Kebijakan Keamanan

Bila Anda menemukan celah keamanan, mohon **jangan** membukanya sebagai *issue* publik. Kirim laporan melalui formulir kontak di website pemilik atau melalui fitur *Private vulnerability reporting* GitHub (tab Security pada repositori), dengan menyertakan langkah reproduksi, dampak, dan versi yang terdampak. Laporan akan ditanggapi secepatnya, dan perbaikan dirilis sebelum detail celah diumumkan.

Bagi yang memasang aplikasi ini: set `APP_DEBUG=false` dan `APP_ENV=production` di server, gunakan HTTPS, ganti password Super Admin bawaan, jangan pernah mengunggah `.env` ke repositori, dan jalankan backup berkala. Menu **Status Keamanan** di dashboard memeriksa sebagian besar butir ini secara otomatis.
