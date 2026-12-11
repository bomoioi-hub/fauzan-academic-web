<?php

namespace Database\Seeders;

use App\Models\MediaArticle;
use Illuminate\Database\Seeder;

/**
 * Artikel opini Dr. Fauzan Nur Ahmadi yang sudah terbit di media daring.
 * Setiap entri diperiksa langsung di halaman aslinya (byline "Oleh: Fauzan
 * Nur Ahmadi"); berita yang hanya mengutip beliau sebagai narasumber tidak
 * dimasukkan. Ringkasan ditulis ulang, bukan disalin dari artikel.
 * Aman dijalankan berulang: kunci unik adalah URL.
 */
class MediaArticleSeeder extends Seeder
{
    public const ARTICLES = [
        ['Klaim 90 Juta Data Paspor dan Pola Kerentanan yang Terus Berulang', 'dailyklik.id', '2026-12-07', 'https://www.dailyklik.id/2026/12/07/klaim-90-juta-data-paspor-dan-pola-kerentanan-yang-terus-berulang/', null, 'technology', 'Menimbang klaim peretas atas 90 juta data paspor yang telah dibantah pemerintah, lalu menyoroti lemahnya tata kelola data identitas yang membuat kebocoran serupa terus berulang.', true],
        ['Ketika Alat Sadap Disalahgunakan, Kasus Dugaan Penyadapan Presiden Jadi Peringatan bagi Masa Depan Teknologi', 'dailyklik.id', '2026-11-07', 'https://www.dailyklik.id/2026/11/07/ketika-alat-sadap-disalahgunakan-kasus-dugaan-penyadapan-presiden-jadi-peringatan-bagi-masa-depan-teknologi/', null, 'law', 'Dugaan penyadapan nomor Presiden lewat sistem resmi dibaca sebagai kegagalan kontrol akses dan pencatatan; penulis mendorong audit independen, dasar hukum penyadapan yang lebih kuat, dan aturan ketat bagi AI dalam penegakan hukum.', true],
        ['Ketika Harapan Menjadi Mahal: AI, Biaya Modal, dan Perebutan Kuasa atas Teknologi', 'dailyklik.id', '2026-10-20', 'https://www.dailyklik.id/2026/10/20/ketika-harapan-menjadi-mahal-ai-biaya-modal-dan-perebutan-kuasa-atas-teknologi/', null, 'technology', 'Membedah ekspansi pusat data AI di Indonesia yang bertumpu pada modal asing dan utang, serta kerentanannya ketika biaya modal global naik.', true],
        ['Kamera di Tangan Rakyat, Pasal di Tangan Negara', 'dailyklik.id', '2026-08-05', 'https://www.dailyklik.id/2026/08/05/kamera-di-tangan-rakyat-pasal-di-tangan-negara/', null, 'law', 'Mengulas kegelisahan warga yang merekam di ruang publik di tengah tafsir pasal pelindungan data pribadi, dan batas antara privasi dengan hak publik untuk mengawasi.', true],
        ['Koperasi Desa dan Jalan Panjang Industrialisasi Desa', 'dailyklik.id', '2026-07-24', 'https://www.dailyklik.id/2026/07/24/koperasi-desa-dan-jalan-panjang-industrialisasi-desa/', null, 'economy', 'Program Koperasi Desa Merah Putih dinilai punya cita-cita besar bagi ekonomi desa, tetapi gerainya masih lebih banyak menjual produk pabrikan ketimbang hasil usaha lokal.', false],
        ['Ironi Perang Melawan Korupsi di Rumah Sendiri', 'dailyklik.id', '2026-07-11', 'https://www.dailyklik.id/2026/07/11/ironi-perang-melawan-korupsi-di-rumah-sendiri/', null, 'law', 'Refleksi atas paradoks penegakan hukum ketika lembaga yang seharusnya memberantas korupsi justru tersandung persoalan di internalnya sendiri.', false],
        ['Lau Debuk-Debuk Menangis: Ketika Surga Alam Dijadikan Ladang Pemerasan', 'dailyklik.id', '2026-06-29', 'https://www.dailyklik.id/2026/06/29/lau-debuk-debuk-menangis-ketika-surga-alam-dijadikan-ladang-pemerasan/', null, 'public', 'Pungutan liar yang terus berulang di kawasan wisata Tanah Karo meski pelakunya pernah ditangkap, dan dampaknya bagi pariwisata daerah.', false],
        ['Ketika Korupsi Bersembunyi di Balik Angka Kecil', 'dailyklik.id', '2026-06-24', 'https://www.dailyklik.id/2026/06/24/ketika-korupsi-bersembunyi-di-balik-angka-kecil/', null, 'law', 'Mengajak publik memperhatikan korupsi pengadaan bernilai kecil yang tersebar luas dan kerap luput dari pengawasan, bukan hanya proyek miliaran rupiah.', false],
        ['Apakah Kita Warga Digital atau Tahanan Digital?', 'dailyklik.id', '2025-08-06', 'https://www.dailyklik.id/2025/08/06/apakah-kita-warga-digital-atau-tahanan-digital/', null, 'technology', 'Mempertanyakan kebebasan warga di ruang digital Indonesia dengan menyoroti Permenkominfo 5/2020 dan rencana Deep Packet Inspection.', false],
        ['Blockchain Crypto Solusi Radikal Atasi Konflik Sertifikat Hak Milik', 'dailyklik.id', '2025-04-30', 'https://www.dailyklik.id/2025/04/30/blockchain-crypto-solusi-radikal-atasi-konflik-sertifikat-hak-milik/', null, 'technology', 'Mengusulkan pencatatan sertifikat tanah berbasis blockchain untuk menekan pemalsuan, tumpang tindih data, dan sengketa kepemilikan.', false],
        ['Memanfaatkan Medan One Data (MOD) untuk Menutup Kebocoran PAD Kota Medan', 'dailyklik.id', '2025-04-01', 'https://www.dailyklik.id/2025/04/01/memanfaatkan-medan-one-data-mod-untuk-menutup-kebocoran-pad-kota-medan/', null, 'public', 'Integrasi data lewat Medan One Data dan pencatatan transaksi waktu nyata diusulkan untuk menutup kebocoran pajak restoran, hotel, parkir, dan PBB.', false],
        ['Koperasi Superholding, Transformasi untuk Ekonomi Lebih Kuat', 'dailyklik.id', '2025-03-18', 'https://www.dailyklik.id/2025/03/18/koperasi-superholding-transformasi-untuk-ekonomi-lebih-kuat/', 'Devis Karmoy', 'economy', 'Gagasan koperasi superholding: koperasi dikelola terintegrasi dan profesional seperti korporasi agar lebih kuat mengelola aset dan mengakses modal.', false],
        ['BUMN Berjiwa Koperasi dan Karakter Korporat Bersama Membangun Indonesia', 'dailyklik.id', '2024-02-13', 'https://www.dailyklik.id/2024/02/13/bumn-berjiwa-koperasi-dan-karakter-korporat-bersama-membangun-indonesia/', null, 'economy', 'Usulan memadukan semangat inklusif koperasi dengan tata kelola korporat yang efisien di BUMN, termasuk kemitraan dengan koperasi dan transparansi.', false],
        ['Teknologi AI dalam Penyebaran Informasi Palsu, Tantangan dalam Pemilu', 'dailyklik.id', '2023-06-25', 'https://www.dailyklik.id/2023/06/25/teknologi-ai-dalam-penyebaran-informasi-palsu-tantangan-dalam-pemilu/', null, 'technology', 'Bagaimana AI mempermudah produksi dan sebaran hoaks yang dapat menggiring pemilih dan menggerus kepercayaan terhadap pemilu.', false],
        ['Universal Service Obligation untuk Masyarakat Daerah', 'mediatipikor.com', '2023-06-04', 'https://www.mediatipikor.com/2023/06/universal-service-obligation-untuk-masyarakar-daerah/', null, 'technology', 'Peran kewajiban pelayanan universal (USO) telekomunikasi dalam memeratakan akses komunikasi bagi daerah terpencil serta manfaatnya bagi ekonomi, kesehatan, dan pendidikan.', false],
        ['Pancasila Bukanlah Dokumen Sejarah atau Konsep', 'dailyklik.id', '2023-06-01', 'https://www.dailyklik.id/2023/06/01/pancasila-bukanlah-dokumen-sejarah-atau-konsep/', null, 'public', 'Pancasila ditempatkan sebagai milik seluruh rakyat, bukan partai atau golongan, sehingga rakyat berhak mengkritik dan ikut menentukan kebijakan publik.', false],
        ['Omnibus Law Indonesia dan Koperasi Indonesia', 'dailyklik.id', '2023-03-26', 'https://www.dailyklik.id/2023/03/26/omnibus-law-indonesia-dan-koperasi-indonesia/', null, 'economy', 'Uraian tentang pengertian, ciri, dan prinsip dasar koperasi dalam kaitannya dengan kerangka Omnibus Law.', false],
        ['Lintah Darat, Koperasi Simpan Pinjam, dan Lembaga OJK', 'dailyklik.id', '2023-03-26', 'https://www.dailyklik.id/2023/03/26/lintah-darat-koperasi-simpan-pinjam-dan-lembaga-ojk/', null, 'economy', 'Membandingkan rentenir, koperasi simpan pinjam, dan peran OJK, lalu menawarkan koperasi sebagai alternatif pembiayaan yang lebih aman dan teratur.', false],
    ];

    public function run(): void
    {
        foreach (self::ARTICLES as [$title, $outlet, $date, $url, $co, $topic, $summary, $featured]) {
            $item = MediaArticle::withTrashed()->updateOrCreate(['url' => $url], [
                'title' => $title, 'outlet' => $outlet, 'published_at' => $date, 'co_authors' => $co,
                'topic' => $topic, 'summary' => $summary, 'is_featured' => $featured,
            ]);
            if ($item->trashed()) {
                $item->restore();
            }
        }
    }
}
