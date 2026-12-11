<?php

namespace Database\Seeders;

use App\Models\Publication;
use Illuminate\Database\Seeder;

/**
 * Publikasi ilmiah asli Dr. Fauzan Nur Ahmadi (SINTA ID 6662309).
 *
 * Sumber: profil SINTA (tab Scopus dan Google Scholar), Garuda, metadata
 * Crossref (DOI, urutan penulis, volume, halaman), dan halaman dokumen
 * Scopus untuk lima artikel JATIT yang tidak ber-DOI. Nama penulis ditulis
 * sesuai yang tercetak pada artikel ("Nurahmadi, F."). Untuk artikel JATIT,
 * Scopus hanya menampilkan penulis pertama, sehingga penulis ketiga ditulis
 * "dkk." sampai dilengkapi lewat dashboard.
 *
 * Aman dijalankan berulang (kunci: judul). Entri contoh bawaan instalasi
 * yang judulnya diakhiri "(contoh)" dihapus.
 */
class PublicationSeeder extends Seeder
{
    private const JATIT = 'Journal of Theoretical and Applied Information Technology';
    private const KUTA_MBELIN_TEAM = 'Efendi, S., Nurahmadi, F., Manik, F. Y., Seniman, Harumy, T. H. F., Jaya, I., Absah, Y., Syahputra, M. R., Hastuti, L. D. S., Nainggolan, P. I., Herianto, T. J., Ginting, D. S. Br, & Yudhistira';

    /** [judul, penulis, jenis, wadah, penerbit, indeksasi, tahun, volume, nomor, halaman, doi, url, unggulan] */
    public static function rows(): array
    {
        return [
            // --- Terindeks Scopus (tercatat di SINTA) ---
            ['Digital Governance Readiness and Pentahelix Collaboration in Sustainable Tourism Governance: A Serial Mediation Model in Rural Indonesia', 'Sinulingga, S., Marpaung, J. L., Atmanegara, A. W., Nasrullah, Nurahmadi, F., Pardosi, J., & Harnika, N. N.', 'journal', 'International Journal of Sustainable Development and Planning', 'IIETA', 'Scopus Q2', 2026, '21', '7', null, '10.18280/ijsdp.210714', null, true],
            ['Queueing Theory Meets Pilgrimage Logistics: A Machine Learning-Based Departure Scheduling Framework for Hajj Flights from Medan Embarkation', 'Nurahmadi, F.', 'conference', '2025 International Conference on Computing and Applied Informatics (ICCAI)', 'IEEE', 'Scopus', 2025, null, null, '1–5', '10.1109/iccai65301.2025.11279643', null, true],
            ['Emotion-Based NPC Behavior in Game', 'Al Fikri, M. S., Tarigan, J. T., & Nurahmadi, F.', 'conference', '2025 IEEE International Conference on Advanced Information Scientific Development (ICAISD)', 'IEEE', 'Scopus', 2025, null, null, '198–203', '10.1109/icaisd68166.2025.11385367', null, false],
            ['Perceptron Neural Network Model on Predicting Postpartum Depression in the Puerperium', 'Ginting, D. S. Br, Manik, F. Y., Nurahmadi, F., Nasution, N. A., & Aldeena, M. I.', 'conference', 'AIP Conference Proceedings', 'AIP Publishing', 'Scopus Q4', 2024, '2987', null, '020038', '10.1063/5.0199482', null, false],
            ['IoT-Based Electrical Energy Counter System Using Atmega328 Microcontroller and PLC', 'Lubis, F., Nurahmadi, F., & Nainggolan, P. I.', 'conference', 'AIP Conference Proceedings', 'AIP Publishing', 'Scopus Q4', 2024, '2987', null, '020014', '10.1063/5.0200766', null, false],
            ['A Hybrid Approach Combining Long Short-Term Memory and Random Forest Feature Selection for Network Intrusion Detection', 'Handrizal, Nurahmadi, F., dkk.', 'journal', self::JATIT, null, 'Scopus Q3', 2024, '102', '23', '8677–8685', null, 'https://www.scopus.com/pages/publications/85212851512', false],
            ['Multi-Objective Method Combination Analysis Optimization on the Basis on Ration Analysis (MOORA) and Best First Search Algorithm in the Selection of Obstetrician and Gynecology Practices', 'Handrizal, Nurahmadi, F., dkk.', 'journal', self::JATIT, null, 'Scopus Q3', 2024, '102', '6', '2442–2450', null, 'https://www.scopus.com/pages/publications/85189238623', false],
            ['Securing and Compressing Text Files Using the AES 256 Algorithm and Levenstein Code', 'Handrizal, Nurahmadi, F., dkk.', 'journal', self::JATIT, null, 'Scopus Q4', 2023, '101', '22', '7080–7087', null, 'https://www.scopus.com/pages/publications/85180117610', false],
            ['Analysis of Best First Search and Forward Chaining Algorithm on Diagnosis System of Broiler Chicken Diseases', 'Handrizal, Nurahmadi, F., dkk.', 'journal', self::JATIT, null, 'Scopus Q4', 2023, '101', '9', '3465–3475', null, 'https://www.scopus.com/pages/publications/85163170232', false],
            ['Hybrid Cryptosystem Using ElGamal Algorithm and Beaufort Cipher Algorithm for Data Security', 'Handrizal, Nurahmadi, F., dkk.', 'journal', self::JATIT, null, 'Scopus Q4', 2022, '100', '7', '2111–2118', null, 'https://www.scopus.com/pages/publications/85128648977', false],
            ['Implementation of Profile Matching Method and S-Ord Algorithm in Gadget Selection and Determination of Nearest Gadgets Store', 'Rachmawati, D., Nurahmadi, F., & Kurniawan, P. T. A.', 'conference', '2022 6th International Conference on Electrical, Telecommunication and Computer Engineering (ELTICOM)', 'IEEE', 'Scopus', 2022, null, null, '215–221', '10.1109/elticom57747.2022.10037991', null, false],
            ['The Role of Recurrent Convolutional Neural Network in IoT for Building a Security Artificial Intelligence and Home Assistance System', 'Efendi, S., Nurahmadi, F., & Nainggolan, P. I.', 'journal', 'International Journal of Safety and Security Engineering', 'IIETA', null, 2023, '13', '3', '403–408', '10.18280/ijsse.130303', null, false],

            // --- Jurnal & prosiding nasional/internasional lain (Garuda, Google Scholar) ---
            ['KUTA-TRANSPARAN: Model Sistem Informasi Terintegrasi untuk Pencegahan Pungutan Liar pada Desa Wisata Berbasis Fraud Risk Management dan Akuntansi Digital', 'Nurahmadi, F., Sarif, M. I., Nainggolan, P. I., & Harumy, T. H. F.', 'journal', 'METHOMIKA: Jurnal Manajemen Informatika & Komputerisasi Akuntansi', 'Universitas Methodist Indonesia', null, 2026, '10', '1', '168–177', '10.46880/jmika.Vol10No1.pp168-177', null, true],
            ['Development of an Intelligent Smart Farming Model Based on the Internet of Things and Data-Driven Decision-Making for Optimizing Sustainable Agricultural Technopreneurship', 'Aryza, S., Novelan, M. S., Tarigan, R. R. A., Nurahmadi, F., Tambunan, M. V. D. M., & Wanny, P.', 'conference', 'Proceedings of the International Conference on Computer Science, Engineering, Social Science, and Multi-Disciplinary Studies', 'CV Raskha Media Group', null, 2026, '2', null, '146–153', '10.64803/cessmuds.v2.183', null, false],
            ['IoT-Based Data-Driven Smart Farming Training and Mentoring for Sustainable Agricultural Technopreneurship', 'Aryza, S., Novelan, M. S., Tarigan, R. R. A., Nurahmadi, F., Tambunan, M. V. D. M., & Wanny, P.', 'conference', 'Proceedings of the International Conference on Computer Science, Engineering, Social Science, and Multi-Disciplinary Studies', 'CV Raskha Media Group', null, 2026, '2', null, '309–315', '10.64803/cessmuds.v2.207', null, false],
            ['Digitalisasi Administrasi Desa Kuta Mbelin Berbasis SID untuk Tata Kelola Pemerintahan yang Efektif Berkelanjutan', self::KUTA_MBELIN_TEAM, 'journal', 'Jurdimas (Jurnal Pengabdian Kepada Masyarakat) Royal', 'STMIK Royal', null, 2026, '9', '1', '111–116', '10.33330/jurdimas.v9i1.4326', null, false],
            ['Inovasi Digital dan Teknologi untuk Pembangunan Berkelanjutan di Desa Kuta Mbelin', self::KUTA_MBELIN_TEAM, 'journal', 'Jurnal Pemberdayaan Sosial dan Teknologi Masyarakat', 'Smart Education', null, 2025, '5', '2', '421–425', '10.54314/jpstm.v5i2.5154', null, false],
            ['Optimization of Outpatient Service Schedule at Type C Hospital', 'Nurahmadi, F.', 'journal', 'Instal: Jurnal Komputer', 'Cattleya Darmaya Fortuna', null, 2025, '17', '04', '148–152', '10.54209/jurnalinstall.v17i04.370', null, false],
            ['Improvement of Population Data for Kuta Mbelin Village, STM Hulu District, Deliserdang Regency to Open SID Based Population Data', self::KUTA_MBELIN_TEAM, 'journal', 'ABDIMAS TALENTA: Jurnal Pengabdian Kepada Masyarakat', 'Talenta Publisher', null, 2024, '9', '2', '142–147', '10.32734/abdimastalenta.v9i2.18782', null, false],
            ['Pelatihan Penggunaan Aplikasi Penjualan Hewan Ternak yang Ada di Kampung Kunyit Desa Tumpatan Nibung untuk Peningkatan Pendapatan Ekonomi', 'Nurahmadi, F., & Sihombing, P.', 'journal', 'Jurnal Masyarakat Indonesia (Jumas)', 'Cattleya Darmaya Fortuna', null, 2024, '3', '01', null, '10.54209/jumas.v3i01.85', null, false],
            ['Utilization of Information Technology as a Marketing Medium for Agricultural Products at BUMDes Liang Muda STM Hulu Deli Serdang', 'Efendi, S., Elveny, M., Lubis, F., Nurahmadi, F., & Jaya, I.', 'journal', 'ABDIMAS TALENTA: Jurnal Pengabdian Kepada Masyarakat', 'Talenta Publisher', null, 2023, '8', '1', '200–206', '10.32734/abdimastalenta.v8i1.8580', null, false],
            ['Analysis of Deep Learning Architecture in Classifying SNI Masks', 'Nurahmadi, F., Lubis, F., & Nainggolan, P. I.', 'journal', 'Journal of Informatics and Telecommunication Engineering (JITE)', 'Universitas Medan Area', null, 2022, '5', '2', '473–482', '10.31289/jite.v5i2.6341', null, false],
            ['Enhance Decision Support Systems Method of Measure Student Levels and Attitude Cigarette Danger for Health Based on AHP', 'Nurahmadi, F.', 'journal', 'Jurnal Mantik', 'Institute of Computer Science (IOCS)', null, 2021, '4', '4', '2613–2617', '10.35335/mantik.Vol4.2021.1221.pp2613-2617', null, false],
            ['Sistem Kontrol dan Monitoring Suhu Jarak Jauh Memanfaatkan Embedded System Mikroprosesor W5100 dan ATMega8535', 'Nurahmadi, F., & Ashari, A.', 'journal', 'IJEIS (Indonesian Journal of Electronics and Instrumentation Systems)', 'Universitas Gadjah Mada', null, 2011, '1', '2', null, '10.22146/ijeis.1963', null, false],
        ];
    }

    /**
     * Buku dan bab buku dari tab Books SINTA. Nama ditulis sesuai yang tercatat
     * di SINTA/ISBN untuk tiap buku ("Ahmadi, F. N." atau "Nurahmadi, F.").
     * [judul, penulis, editor, jenis, judul buku induk, penerbit, kategori SINTA, tahun, isbn]
     */
    public static function books(): array
    {
        return [
            ['Filsafat Barat & Islam: Dari Logika Aristoteles sampai AI Ethics', 'Ahmadi, F. N., Efendi, S., & Iqbal, M.', null, 'book', null, 'CV. Pustakaki Press', 'Buku Ajar', 2026, '9786238321728'],
            ['Leveraging UAV and Geospatial Technologies to Monitor Agricultural P… (judul bab lengkap menyusul)', 'Nurahmadi, F., dkk.', null, 'book_chapter', 'Resilient Landscapes and Livelihoods: Multidisciplinary Approaches to Achieving the SDGs in Tropical Regions', 'Nova Science Publishers', 'Buku Referensi', 2026, '9798901343197'],
            ['Meta Optimasi: Evolusi Kesadaran Algoritmik menuju Efisiensi tanpa Batas', 'Nurahmadi, F.', null, 'book', null, 'CV. Taqaddum Press', 'Buku Monograf', 2025, '9786349625340'],
            ['Mengurai UU ITE melalui Lensa Sistem Informasi', 'Nurahmadi, F.', null, 'book', null, 'Nusa Skill Profesi', 'Buku Referensi', 2024, '9786231011190'],
            ['Seni Berdiskusi dan Bernegosiasi', 'Nurahmadi, F.', null, 'book', null, 'PT. Tri Selaras Cendekia', 'Buku Referensi', 2023, '9786230962493'],
            ['Kagama Sumut 2015–2017: Dari Bulaksumur untuk Sumatera Utara', 'Rimbananto, Siswoyo, B., & Abbas, W.', 'R. Doni & F. N. Ahmadi', 'book', null, 'Puspantara', null, 2017, '9786026026699'],
            ['Jaringan Komputer dan Pengenalan MikroTik-OS', 'Ahmadi, F. N.', 'V. Sitepu', 'book', null, 'Puspantara', null, 2016, '9786027363427'],
            ['Mengenal Bitcoin dan Cryptocurrency', 'Wijaya, D. A.', 'F. Nurahmadi & V. Sitepu', 'book', null, 'Puspantara', null, 2016, '9786027363441'],
            ['Bitcoin Tingkat Lanjut', 'Wijaya, D. A.', 'F. N. Ahmadi & V. Sitepu', 'book', null, 'Puspantara', null, 2016, '9786026026613'],
            ['Politik Hukum dalam Sistem Ketatanegaraan Indonesia', 'Nasution, M.', 'F. N. Ahmadi', 'book', null, 'Puspantara', 'Buku Referensi', 2015, '9786027363403'],
        ];
    }

    public function run(): void
    {
        Publication::withTrashed()->where('title', 'like', '%(contoh)')->forceDelete();

        foreach (self::rows() as [$title, $authors, $type, $venue, $publisher, $indexing, $year, $volume, $issue, $pages, $doi, $url, $featured]) {
            $item = Publication::withTrashed()->updateOrCreate(['title' => $title], compact(
                'authors', 'type', 'venue', 'publisher', 'indexing', 'year', 'volume', 'issue', 'pages', 'doi', 'url'
            ) + ['is_featured' => $featured]);
            if ($item->trashed()) {
                $item->restore();
            }
        }

        foreach (self::books() as [$title, $authors, $editors, $type, $venue, $publisher, $indexing, $year, $isbn]) {
            $item = Publication::withTrashed()->updateOrCreate(['title' => $title], compact(
                'authors', 'editors', 'type', 'venue', 'publisher', 'indexing', 'year', 'isbn'
            ) + ['is_featured' => false]);
            if ($item->trashed()) {
                $item->restore();
            }
        }
    }
}
