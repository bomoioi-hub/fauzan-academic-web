<?php

namespace Database\Seeders;

use App\Models\AcademicActivity;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\ContactMessage;
use App\Models\EducationHistory;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\ResearchProject;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use App\Services\BookPreviewService;
use App\Services\DemoPdfGenerator;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data demonstrasi agar setiap halaman langsung terisi setelah instalasi.
 * Semua teks bertanda "contoh" wajib diperbarui pemilik melalui dashboard.
 * Berkas PDF dibuat otomatis (bukan karya berhak cipta), sampul dibuat dengan GD.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::firstOrCreate([], [
            'full_name' => 'Fauzan Nur Ahmadi',
            'front_title' => 'Dr.',
            'back_title' => 'S.Kom., M.Cs.',
            'position' => 'Dosen & Peneliti',
            'institution' => 'Universitas Sumatera Utara',
            'department' => 'Fakultas Ilmu Komputer dan Teknologi Informasi',
            'headline' => 'Membangun kecerdasan buatan yang dapat dipercaya untuk hukum dan tata kelola publik.',
            'short_bio' => 'Dosen dan peneliti di Universitas Sumatera Utara dengan konsentrasi Kecerdasan Buatan. Riset saya berfokus pada Large Language Models untuk informatika hukum, bias algoritmik, dan tata kelola AI, sambil aktif menulis buku teks, monograf, buku populer, dan fiksi.',
            'biography' => "<p>Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs. adalah dosen dan peneliti di Fakultas Ilmu Komputer dan Teknologi Informasi, Universitas Sumatera Utara (USU), Medan. Ia menempuh pendidikan sarjana di USU, magister di Universitas Gadjah Mada, dan meraih gelar doktor dari perguruan tinggi di Indonesia.</p><p>Fokus risetnya adalah pemanfaatan <strong>Large Language Models (LLM)</strong> di bidang hukum, khususnya sistem yang membantu menyusun produk hukum agar tidak tumpang tindih dengan regulasi yang sudah ada. Ia memberi perhatian khusus pada bias dalam keluaran hukum yang dihasilkan AI dan pada tata kelola AI di sektor publik.</p><p>Di luar riset, ia mengampu mata kuliah Kecerdasan Buatan dan Kewirausahaan Digital, membimbing mahasiswa, serta menulis lebih dari sepuluh judul buku yang mencakup buku teks, monograf, buku populer, dan fiksi.</p><p><em>Teks biografi ini adalah contoh awal dan dapat diubah melalui dashboard.</em></p>",
            'research_interests' => "Large Language Models\nLegal Informatics\nAlgorithmic Bias & AI Governance\nNatural Language Processing\nRetrieval-Augmented Generation\nAI untuk Sektor Publik",
        ]);

        if ($profile->educations()->doesntExist()) {
            $profile->educations()->createMany([
                ['degree' => 'S3', 'major' => 'Doktor Ilmu Komputer (contoh — perbarui)', 'institution' => 'Perguruan Tinggi di Indonesia', 'location' => 'Indonesia', 'end_year' => null, 'sort_order' => 1],
                ['degree' => 'S2', 'major' => 'Magister Ilmu Komputer (M.Cs.)', 'institution' => 'Universitas Gadjah Mada', 'location' => 'Yogyakarta', 'sort_order' => 2],
                ['degree' => 'S1', 'major' => 'Ilmu Komputer (S.Kom.)', 'institution' => 'Universitas Sumatera Utara', 'location' => 'Medan', 'sort_order' => 3],
            ]);
            $profile->experiences()->createMany([
                ['title' => 'Dosen (Lektor)', 'organization' => 'Fasilkom-TI, Universitas Sumatera Utara', 'type' => 'academic', 'start_year' => 2018, 'is_current' => true, 'description' => 'Mengampu Kecerdasan Buatan dan Kewirausahaan Digital; membimbing skripsi S1 di bidang AI dan IoT.'],
                ['title' => 'Peneliti Utama — LegalMind-ID', 'organization' => 'Riset LLM untuk Regulasi Daerah', 'type' => 'academic', 'start_year' => 2025, 'is_current' => true, 'description' => 'Mengembangkan sistem berbasis LLM dan RAG untuk mendeteksi konflik norma dalam peraturan daerah di Indonesia.'],
                ['title' => 'Penulis Buku', 'organization' => 'Buku teks, monograf, buku populer, dan fiksi', 'type' => 'professional', 'start_year' => 2019, 'is_current' => true, 'description' => 'Lebih dari 10 judul buku diterbitkan.'],
            ]);
            foreach ([['Large Language Models', 95, 'bi-cpu'], ['Natural Language Processing', 90, 'bi-chat-square-text'], ['Legal Informatics', 85, 'bi-bank'], ['Machine Learning (Python)', 90, 'bi-graph-up'], ['AI Ethics & Governance', 85, 'bi-shield-check'], ['Penulisan Akademik', 90, 'bi-pen']] as $i => [$n, $l, $ic]) {
                $profile->skills()->create(['name' => $n, 'level' => $l, 'icon' => $ic, 'category' => 'expertise', 'sort_order' => $i]);
            }
            $profile->activities()->createMany([
                ['title' => 'Pengabdian SiPerKa — aplikasi pengingat imunisasi', 'role' => 'Ketua tim', 'organizer' => 'LPPM USU', 'activity_date' => '2026-06-01', 'description' => 'Contoh aktivitas akademik — perbarui melalui dashboard.'],
                ['title' => 'Narasumber workshop pemanfaatan AI untuk penulisan akademik', 'role' => 'Narasumber', 'organizer' => 'Contoh penyelenggara', 'activity_date' => '2026-03-15'],
            ]);
        }

        if (Publication::count() === 0) {
            Publication::insert([
                ['title' => 'Detecting Normative Conflicts in Indonesian Regional Regulations with Retrieval-Augmented LLMs (contoh)', 'authors' => 'Ahmadi, F. N.', 'type' => 'journal', 'venue' => 'Contoh Jurnal Internasional', 'indexing' => 'Scopus', 'year' => 2026, 'volume' => null, 'issue' => null, 'pages' => null, 'doi' => null, 'url' => null, 'abstract' => 'Entri contoh. Ganti dengan publikasi asli beserta DOI melalui menu Publikasi.', 'is_featured' => true, 'publisher' => null, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Algorithmic Bias in AI-Generated Legal Drafts: A Systematic Literature Review (contoh)', 'authors' => 'Ahmadi, F. N.', 'type' => 'journal', 'venue' => 'Contoh Jurnal', 'indexing' => 'Scopus', 'year' => 2025, 'volume' => null, 'issue' => null, 'pages' => null, 'doi' => null, 'url' => null, 'abstract' => 'Entri contoh.', 'is_featured' => true, 'publisher' => null, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Hallucination Mitigation for Domain-Specific Language Models (contoh)', 'authors' => 'Ahmadi, F. N.', 'type' => 'conference', 'venue' => 'Contoh Prosiding Konferensi', 'indexing' => 'IEEE Xplore', 'year' => 2025, 'volume' => null, 'issue' => null, 'pages' => null, 'doi' => null, 'url' => null, 'abstract' => 'Entri contoh.', 'is_featured' => false, 'publisher' => null, 'created_at' => now(), 'updated_at' => now()],
            ]);
            ResearchProject::insert([
                ['title' => 'LegalMind-ID: Deteksi Konflik Norma Peraturan Daerah berbasis LLM dan RAG', 'kind' => 'research', 'role' => 'Peneliti utama', 'funder' => null, 'start_year' => 2025, 'end_year' => null, 'status' => 'ongoing', 'description' => 'Sistem yang membantu perancang regulasi mendeteksi tumpang tindih dan konflik hierarki antara rancangan perda dan peraturan yang lebih tinggi.', 'url' => null, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'SiPerKa: Aplikasi Pengingat Imunisasi dan ANC', 'kind' => 'community_service', 'role' => 'Ketua', 'funder' => 'LPPM USU', 'start_year' => 2026, 'end_year' => 2026, 'status' => 'ongoing', 'description' => 'Pengabdian kepada masyarakat di Puskesmas Plus Perbaungan.', 'url' => null, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        $this->seedBooks();
        $this->seedBlog();

        if (! User::where('email', 'anggota@example.com')->exists()) {
            User::create([
                'role_id' => Role::idFor(Role::MEMBER), 'name' => 'Anggota Demo', 'email' => 'anggota@example.com',
                'password' => Hash::make('Anggota#123'), 'status' => 'active', 'email_verified_at' => now(), 'privacy_accepted_at' => now(),
                'institution' => 'Universitas Sumatera Utara',
            ]);
        }

        if (ContactMessage::count() === 0) {
            ContactMessage::create(['name' => 'Rahmat Hidayat', 'email' => 'rahmat@example.com', 'subject' => 'Permohonan narasumber seminar AI', 'message' => 'Selamat pagi Pak, kami dari himpunan mahasiswa ingin mengundang Bapak sebagai narasumber seminar tentang LLM. Mohon informasi ketersediaan waktu. Terima kasih. (pesan contoh)', 'status' => 'new']);
        }
    }

    private function seedBooks(): void
    {
        if (Book::count() > 0) {
            return;
        }
        $cats = collect([
            ['Buku Teks', 'buku-teks'], ['Monograf', 'monograf'], ['Buku Populer', 'buku-populer'], ['Fiksi', 'fiksi'],
        ])->mapWithKeys(fn ($c, $i) => [$c[1] => BookCategory::create(['name' => $c[0], 'slug' => $c[1], 'sort_order' => $i])]);

        $books = [
            ['Algoritma yang Memihak', 'Bias Algoritmik dan Tata Kelola Kecerdasan Buatan', 'monograf', '#14213d', 'read_download', true, ['Pendahuluan: Ketika Mesin Memutuskan', 'Anatomi Bias Algoritmik', 'Bias dalam Sistem Hukum', 'Kerangka Tata Kelola AI', 'Penutup']],
            ['Halusinasi Model Bahasa Besar', 'Teori, Pengukuran, dan Mitigasi', 'monograf', '#3a2e5c', 'read_only', true, ['Fenomena Halusinasi', 'Taksonomi dan Metrik', 'Retrieval-Augmented Generation', 'Studi Kasus LegalMind-ID']],
            ['Panduan OpenSID', 'Digitalisasi Desa dari Instalasi hingga Smart Village', 'buku-teks', '#1d4e3a', 'read_download', true, ['Mengenal OpenSID', 'Instalasi Lokal dengan XAMPP', 'Hosting dan Domain', 'Keamanan Sistem Desa']],
            ['Dari Lapak ke Layar', 'Bisnis Digital untuk Pemula dalam Gaya Novel', 'buku-populer', '#7a3b1d', 'read_only', false, ['Lapak Pak Darto', 'Membuka Toko Online', 'Iklan Pertama', 'Pelanggan Setia']],
            ['Bayang-Bayang Sang Republik II', 'Sebuah Novel Sejarah', 'fiksi', '#4a1c1c', 'restricted', false, ['Medan, 1946', 'Surat dari Bukittinggi', 'Jalan Panjang']],
        ];

        $gen = new DemoPdfGenerator();
        foreach ($books as $i => [$title, $subtitle, $cat, $color, $access, $featured, $chapters]) {
            $slug = Str::slug($title);
            $file = 'books/' . Str::uuid() . '.pdf';
            Storage::disk('private')->put($file, $gen->make($title, 'Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs.', $chapters));
            $cover = $this->makeCover($title, $subtitle, $color, $slug);

            $book = Book::create([
                'title' => $title, 'slug' => $slug, 'subtitle' => $subtitle,
                'author' => 'Fauzan Nur Ahmadi', 'publisher' => 'Contoh Penerbit', 'published_year' => 2026 - $i,
                'language' => 'Indonesia', 'excerpt' => $subtitle . '. Deskripsi contoh — perbarui melalui dashboard.',
                'description' => "<p>{$subtitle}. Ini adalah deskripsi contoh untuk buku <strong>{$title}</strong>. Berkas PDF yang dilampirkan merupakan dokumen demonstrasi yang dibuat otomatis oleh aplikasi untuk menguji pembaca e-book.</p><p>Ganti sampul, deskripsi, dan berkas PDF dengan naskah asli melalui menu E-Book di dashboard Super Admin.</p>",
                'table_of_contents' => implode("\n", array_map(fn ($c, $k) => 'Bab ' . ($k + 1) . ' — ' . $c, $chapters, array_keys($chapters))),
                'cover_path' => $cover, 'file_path' => $file, 'file_size' => Storage::disk('private')->size($file),
                'preview_pages' => 3, 'access_mode' => $access, 'availability' => 'available', 'status' => 'published',
                'is_featured' => $featured,
            ]);
            $book->categories()->attach($cats[$cat]->id);
            app(BookPreviewService::class)->generate($book);
        }
    }

    private function makeCover(string $title, string $subtitle, string $hex, string $slug): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }
        $w = 600; $h = 900;
        $im = imagecreatetruecolor($w, $h);
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
        imagefill($im, 0, 0, imagecolorallocate($im, $r, $g, $b));
        $gold = imagecolorallocate($im, 201, 162, 39);
        $white = imagecolorallocate($im, 245, 243, 238);
        imagefilledrectangle($im, 50, 90, 550, 94, $gold);
        imagefilledrectangle($im, 50, 806, 550, 810, $gold);
        $font = resource_path('fonts/cover-serif.ttf');
        if (is_file($font)) {
            $y = 290;
            foreach ($this->wrap($title, $font, 42, 490) as $line) {
                imagettftext($im, 42, 0, 55, $y, $white, $font, $line);
                $y += 60;
            }
            $y += 18;
            foreach ($this->wrap($subtitle, $font, 21, 490) as $line) {
                imagettftext($im, 21, 0, 55, $y, $gold, $font, $line);
                $y += 32;
            }
            imagettftext($im, 20, 0, 55, 770, $white, $font, 'Fauzan Nur Ahmadi');
        } else {
            imagestring($im, 5, 55, 300, $title, $white);
        }
        $path = 'covers/demo/' . $slug . '.jpg';
        ob_start();
        imagejpeg($im, null, 88);
        Storage::disk('public')->put($path, ob_get_clean());
        imagedestroy($im);
        return $path;
    }

    /** Bungkus teks berdasarkan lebar piksel aktual font. */
    private function wrap(string $text, string $font, int $size, int $maxWidth): array
    {
        $lines = [];
        $line = '';
        foreach (explode(' ', $text) as $word) {
            $try = trim($line . ' ' . $word);
            $box = imagettfbbox($size, 0, $font, $try);
            if ($line !== '' && ($box[2] - $box[0]) > $maxWidth) {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $try;
            }
        }
        if ($line !== '') {
            $lines[] = $line;
        }
        return $lines;
    }

    private function seedBlog(): void
    {
        if (BlogPost::count() > 0) {
            return;
        }
        $admin = User::whereHas('role', fn ($q) => $q->where('code', Role::SUPER_ADMIN))->first();
        $cats = collect(['Kecerdasan Buatan', 'Hukum & Teknologi', 'Menulis & Publikasi', 'Catatan Kuliah'])
            ->mapWithKeys(fn ($n) => [$n => BlogCategory::create(['name' => $n, 'slug' => Str::slug($n)])]);
        $tags = collect(['LLM', 'RAG', 'Etika AI', 'Scopus', 'Regulasi', 'Mahasiswa'])
            ->mapWithKeys(fn ($n) => [$n => BlogTag::create(['name' => $n, 'slug' => Str::slug($n)])]);

        $posts = [
            ['Mengapa LLM Berhalusinasi Saat Membaca Peraturan?', 'Kecerdasan Buatan', ['LLM', 'RAG', 'Regulasi'], true, 2],
            ['Bias Algoritmik dalam Rancangan Produk Hukum', 'Hukum & Teknologi', ['Etika AI', 'Regulasi'], false, 6],
            ['Lima Kebiasaan Menulis Artikel untuk Jurnal Bereputasi', 'Menulis & Publikasi', ['Scopus'], false, 10],
            ['Catatan Kuliah: Mengenal Retrieval-Augmented Generation', 'Catatan Kuliah', ['RAG', 'Mahasiswa', 'LLM'], false, 15],
        ];
        foreach ($posts as [$title, $cat, $tg, $featured, $daysAgo]) {
            $content = HtmlSanitizer::clean("<p>Artikel ini adalah <strong>contoh</strong> yang dibuat saat instalasi untuk menunjukkan tampilan blog. Silakan edit atau hapus melalui menu Blog di dashboard.</p><h2>Latar belakang</h2><p>Model bahasa besar bekerja dengan memprediksi token berikutnya berdasarkan pola statistik. Ketika diminta menjawab pertanyaan hukum yang menuntut ketepatan pasal dan hierarki peraturan, pendekatan ini rawan menghasilkan rujukan yang terdengar meyakinkan tetapi tidak ada.</p><h2>Pendekatan</h2><p>Salah satu mitigasi adalah retrieval-augmented generation, yakni memberi model potongan dokumen sumber yang relevan sebelum menjawab, sehingga jawaban dapat ditelusuri kembali ke teks aslinya.</p><blockquote>Keandalan sistem AI hukum ditentukan oleh seberapa mudah keluarannya diverifikasi.</blockquote><p>Uraian lengkap akan dibahas pada tulisan berikutnya.</p>");
            $post = BlogPost::create([
                'blog_category_id' => $cats[$cat]->id, 'author_id' => $admin?->id, 'title' => $title, 'slug' => Str::slug($title),
                'excerpt' => 'Contoh artikel blog: ' . mb_strtolower($title) . ' Ringkasan singkat untuk kartu artikel dan meta description.',
                'content' => $content, 'status' => 'published', 'published_at' => now()->subDays($daysAgo), 'is_featured' => $featured,
                'reading_minutes' => HtmlSanitizer::readingMinutes($content), 'views' => rand(20, 300),
            ]);
            $post->tags()->sync($tags->only($tg)->pluck('id'));
        }
    }
}
