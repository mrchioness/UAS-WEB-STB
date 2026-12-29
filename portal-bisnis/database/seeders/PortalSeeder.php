<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        // Program Studi
        $programs = [
            [
                'name' => 'Manajemen Bisnis',
                'slug' => 'manajemen-bisnis',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'duration' => '4 Tahun (8 Semester)',
                'description' => 'Mempersiapkan pemimpin bisnis strategis dengan penguasaan pemasaran modern, keuangan korporasi, manajemen operasional, dan kewirausahaan berbasis data.',
                'career_prospects' => 'Business Strategist, Brand Manager, Operations Lead, Founder Startup, Konsultan Bisnis.',
                'icon' => 'briefcase',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Akuntansi & Keuangan',
                'slug' => 'akuntansi-keuangan',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'duration' => '4 Tahun (8 Semester)',
                'description' => 'Memadukan akuntansi keuangan standar internasional, audit digital, perpajakan, serta analisis investasi untuk ekosistem korporasi maupun usaha rintisan.',
                'career_prospects' => 'Financial Analyst, Auditor, Tax Consultant, CFO Startup, Perencana Keuangan.',
                'icon' => 'chart',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Bisnis Digital',
                'slug' => 'bisnis-digital',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'duration' => '4 Tahun (8 Semester)',
                'description' => 'Mengintegrasikan model bisnis e-commerce, product management, analitik konsumen, serta strategi pertumbuhan digital untuk mencetak wirausaha teknologi.',
                'career_prospects' => 'Product Manager, Growth Marketer, E-Commerce Specialist, Digital Business Analyst.',
                'icon' => 'globe',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Kewirausahaan & Inovasi',
                'slug' => 'kewirausahaan-inovasi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'duration' => '4 Tahun (8 Semester)',
                'description' => 'Program unggulan berbasis praktik inkubasi sejak semester awal, membimbing mahasiswa memvalidasi ide, membangun MVP, hingga komersialisasi produk.',
                'career_prospects' => 'Tech & Creative Entrepreneur, Innovation Manager, Venture Builder, SME Advisor.',
                'icon' => 'rocket',
                'is_featured' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }

        // Fasilitas Kampus
        $facilities = [
            [
                'name' => 'Inkubator Bisnis & Coworking Space',
                'slug' => 'inkubator-bisnis-coworking-space',
                'category' => 'Inkubator & Inovasi',
                'location' => 'Gedung Inovasi Lt. 2',
                'capacity' => '120 Mahasiswa',
                'description' => 'Ruang kolaborasi modern dengan meja kerja tim startup, ruang diskusi kaca, high-speed Wi-Fi, dan akses mentoring rutin bersama praktisi industri.',
                'image' => 'images/facility-coworking.jpg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Auditorium & Pitching Hall',
                'slug' => 'auditorium-pitching-hall',
                'category' => 'Kegiatan & Acara',
                'location' => 'Gedung Utama Lt. 3',
                'capacity' => '450 Kursi',
                'description' => 'Ruang presentasi berstandar konferensi untuk Demo Day startup, seminar bisnis nasional, kuliah tamu eksekutif, serta peluncuran produk mahasiswa.',
                'image' => 'images/news-demoday.jpg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Perpustakaan & Atrium Literasi Bisnis',
                'slug' => 'perpustakaan-atrium-literasi-bisnis',
                'category' => 'Akademik',
                'location' => 'Gedung Utama Lt. 1',
                'capacity' => '200 Pengunjung',
                'description' => 'Akses koleksi buku manajemen, jurnal bisnis internasional, laporan riset pasar, dan ruang baca tenang bernuansa arsitektur modern.',
                'image' => 'images/campus-welcome.jpg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Galeri Produk & Showroom Mahasiswa',
                'slug' => 'galeri-produk-showroom-mahasiswa',
                'category' => 'Inkubator & Inovasi',
                'location' => 'Sayap Timur Lt. 1',
                'capacity' => '40 Display Brand',
                'description' => 'Etalase resmi yang memamerkan dan memasarkan produk-produk pilihan hasil inkubasi mahasiswa kepada sivitas akademika, tamu, dan mitra industri.',
                'image' => 'images/startup-nusacraft.jpg',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Laboratorium Riset Produk & Kemasan',
                'slug' => 'laboratorium-riset-produk-kemasan',
                'category' => 'Laboratorium',
                'location' => 'Gedung Inovasi Lt. 3',
                'capacity' => '50 Mahasiswa',
                'description' => 'Fasilitas uji kualitas produk pangan, kriya, dan formulasi kosmetik herbal beserta studio fotografi produk untuk kebutuhan katalog komersial.',
                'image' => 'images/startup-botanikalab.jpg',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Kompleks Kampus & Area Diskusi Terbuka',
                'slug' => 'kompleks-kampus-area-diskusi',
                'category' => 'Fasilitas Umum',
                'location' => 'Plaza Tengah STB',
                'capacity' => 'Area Terbuka',
                'description' => 'Lingkungan kampus hijau yang dirancang mendukung interaksi lintas program studi, networking, dan ekosistem kreatif mahasiswa sepanjang hari.',
                'image' => 'images/hero-campus.jpg',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        // Berita Kampus
        $newsList = [
            [
                'title' => 'STB Gelar Demo Day Inkubator Bisnis 2026 Bersama Investor Nasional',
                'slug' => 'stb-gelar-demo-day-inkubator-bisnis-2026',
                'category' => 'Inkubator Bisnis',
                'excerpt' => 'Sebanyak 18 startup mahasiswa terpilih mempresentasikan inovasi produk dan capaian traksi bisnis di hadapan panel juri serta mitra pembiayaan.',
                'content' => "Sekolah Tinggi Bisnis (STB) sukses menyelenggarakan Demo Day Inkubator Bisnis 2026 di Auditorium & Pitching Hall Gedung Utama. Kegiatan tahunan ini menjadi puncak rangkaian pembinaan selama enam bulan bagi para mahasiswa wirausaha lintas program studi.\n\nPada tahun ini, sebanyak 18 tim startup yang mencakup sektor food & beverage, kriya berkelanjutan, kosmetik herbal, hingga layanan digital tampil mempresentasikan validasi pasar, model bisnis, serta rencana ekspansi usaha mereka.\n\nDirektur Inkubator Bisnis STB menyampaikan bahwa kolaborasi antara kurikulum akademik dan mentor praktisi berhasil mendorong sebagian besar tim mencapai tahap komersialisasi awal sebelum lulus. Beberapa tim juga berhasil memperoleh komitmen kemitraan ritel dan pendanaan awal dari jejaring alumni serta investor lokal.",
                'image' => 'images/news-demoday.jpg',
                'author_name' => 'Humas STB',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'KopiLab Nusantara Tembus Distribusi Ritel di 15 Kedai Spesialti',
                'slug' => 'kopilab-nusantara-tembus-distribusi-ritel-15-kedai',
                'category' => 'Prestasi Startup',
                'excerpt' => 'Startup binaan angkatan 2024 ini berhasil memperluas rantai pasok langsung petani kopi Jawa Barat menuju pasar ritel modern.',
                'content' => "Salah satu kebanggaan Inkubator Bisnis STB, KopiLab Nusantara, resmi menandatangani kerja sama distribusi produk drip bag arabika dengan 15 kedai kopi spesialti dan toko oleh-oleh modern di wilayah Bandung dan Jakarta.\n\nBerawal dari tugas riset rantai pasok mata kuliah Kewirausahaan, tim mahasiswa yang dipimpin Raka Pratama mengembangkan sistem kurasi biji kopi langsung dari kelompok tani lokal dengan standar sangrai konsisten.\n\nMelalui pendampingan desain kemasan, legalitas PIRT, dan strategi pemasaran digital di Inkubator STB, omzet bulanan KopiLab Nusantara meningkat signifikan dalam dua kuartal terakhir.",
                'image' => 'images/startup-kopilab.jpg',
                'author_name' => 'Tim Redaksi STB',
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Pameran Kriya & Eco-Fashion Mahasiswa Tarik Minat Mitra Kreatif',
                'slug' => 'pameran-kriya-eco-fashion-mahasiswa-stb',
                'category' => 'Berita Kampus',
                'excerpt' => 'NusaCraft Studio dan tenant kriya lainnya menampilkan inovasi produk fesyen ramah lingkungan di Galeri Produk STB.',
                'content' => "Galeri Produk & Showroom Mahasiswa STB dipadati pengunjung selama penyelenggaraan Pekan Kriya & Ekonomi Kreatif 2026. Acara ini menghadirkan pameran kurasi produk mahasiswa, diskusi bisnis berkelanjutan, serta sesi business matching.\n\nProduk unggulan seperti tas kanvas batik ecoprint dari NusaCraft Studio dan perangkat perawatan kulit herbal BotanikaLab ID mendapatkan sambutan positif dari pengunjung maupun mitra hotel butik yang menjajaki pengadaan suvenir eksklusif.\n\nKegiatan ini menegaskan komitmen Sekolah Tinggi Bisnis dalam membangun ekosistem wirausaha kreatif yang berdampak pada masyarakat dan lingkungan.",
                'image' => 'images/startup-nusacraft.jpg',
                'author_name' => 'Humas STB',
                'published_at' => now()->subDays(11),
            ],
            [
                'title' => 'Workshop Validasi Produk dan Branding Digital untuk Tenant Baru',
                'slug' => 'workshop-validasi-produk-branding-digital',
                'category' => 'Akademik',
                'excerpt' => 'Mahasiswa peserta pra-inkubasi mengikuti pelatihan intensif penyusunan value proposition dan fotografi produk komersial.',
                'content' => "Inkubator Bisnis STB kembali membuka rangkaian workshop pengembangan kapasitas bagi mahasiswa yang tergabung dalam program pra-inkubasi semester ganjil.\n\nMateri pelatihan berfokus pada wawancara pelanggan, penyusunan minimum viable product (MVP), kalkulasi harga pokok produksi, serta visual branding agar produk mahasiswa memiliki daya saing setara merek komersial.\n\nPeserta yang menyelesaikan seluruh tahapan workshop akan mendapatkan kesempatan mengajukan pendampingan lanjutan dan akses ruang kerja di Coworking Space STB.",
                'image' => 'images/facility-coworking.jpg',
                'author_name' => 'Unit Inkubator STB',
                'published_at' => now()->subDays(17),
            ],
            [
                'title' => 'STB Perkuat Kerja Sama Kurikulum Industri Bersama Asosiasi Pengusaha',
                'slug' => 'stb-perkuat-kerja-sama-kurikulum-industri',
                'category' => 'Kerja Sama',
                'excerpt' => 'Penandatanganan nota kesepahaman menghadirkan praktisi bisnis sebagai dosen tamu dan mentor startup kampus.',
                'content' => "Dalam rangka menyelaraskan kompetensi lulusan dengan kebutuhan dunia usaha terkini, Sekolah Tinggi Bisnis menandatangani nota kesepahaman bersama sejumlah asosiasi pengusaha dan komunitas startup nasional.\n\nKerja sama ini mencakup penyusunan studi kasus industri aktual, program magang terarah di perusahaan rintisan maupun korporasi, serta keterlibatan langsung praktisi dalam penilaian proyek bisnis mahasiswa.\n\nMelalui sinergi ini, mahasiswa diharapkan mampu menguasai teori manajemen sekaligus terampil mengeksekusi peluang usaha secara nyata.",
                'image' => 'images/campus-welcome.jpg',
                'author_name' => 'Humas STB',
                'published_at' => now()->subDays(24),
            ],
            [
                'title' => 'Inovasi Pangan Lokal Mahasiswa Lolos Kurasi Kompetisi Wirausaha Nasional',
                'slug' => 'inovasi-pangan-lokal-mahasiswa-lolos-kurasi-nasional',
                'category' => 'Prestasi Startup',
                'excerpt' => 'TempeCrunch Co. berhasil masuk jajaran finalis nasional berkat inovasi camilan protein nabati rendah minyak.',
                'content' => "Tim mahasiswa program studi Kewirausahaan & Inovasi melalui merek TempeCrunch Co. berhasil menembus babak final kompetisi kewirausahaan mahasiswa tingkat nasional.\n\nProduk keripik tempe panggang dengan bumbu rempah nusantara yang mereka kembangkan dinilai unggul dari aspek keamanan pangan, kemasan modern, serta potensi pasar ekspor ringan.\n\nSaat ini tim tengah mempersiapkan peningkatan kapasitas produksi bersama mentor industri di Laboratorium Riset Produk & Kemasan STB.",
                'image' => 'images/startup-tempecrunch.jpg',
                'author_name' => 'Tim Redaksi STB',
                'published_at' => now()->subDays(31),
            ],
        ];

        foreach ($newsList as $news) {
            News::updateOrCreate(['slug' => $news['slug']], $news);
        }

        // Pengumuman
        $announcements = [
            [
                'title' => 'Pendaftaran Seleksi Inkubator Bisnis Mahasiswa Batch 2026 Dibuka',
                'slug' => 'pendaftaran-seleksi-inkubator-bisnis-batch-2026',
                'category' => 'Inkubator Bisnis',
                'summary' => 'Kesempatan bagi mahasiswa aktif STB untuk memperoleh pendampingan bisnis, fasilitas coworking space, dan akses jaringan mitra industri.',
                'content' => "Unit Inkubator Bisnis Mahasiswa Sekolah Tinggi Bisnis membuka pendaftaran Batch 2026 bagi tim mahasiswa yang memiliki ide bisnis inovatif atau usaha rintisan yang sedang berjalan.\n\nPersyaratan umum meliputi tim terdiri dari 2–5 mahasiswa aktif STB, menyusun ringkasan model bisnis (Business Model Canvas), dan bersedia mengikuti sesi mentoring mingguan selama satu semester.\n\nBatas akhir pengumpulan berkas adalah 31 Januari 2027 melalui sekretariat Gedung Inovasi Lt. 2.",
                'is_important' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Jadwal Pengumpulan Laporan Kemajuan Startup Semester Ganjil',
                'slug' => 'jadwal-pengumpulan-laporan-kemajuan-startup-ganjil',
                'category' => 'Akademik',
                'summary' => 'Seluruh tenant aktif wajib menyerahkan laporan capaian produk, penjualan, dan evaluasi mentor sebelum 15 Januari 2027.',
                'content' => "Diberitahukan kepada seluruh tim startup binaan yang berada pada tahap Inkubasi Awal maupun Tahap MVP agar mengumpulkan laporan kemajuan semester ganjil.\n\nDokumen mencakup perkembangan prototipe produk, ringkasan transaksi atau hasil uji pasar, serta daftar kebutuhan pendampingan untuk semester berikutnya. Evaluasi ini menjadi dasar penentuan kelayakan akses fasilitas lanjutan dan pameran produk kampus.",
                'is_important' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Pembukaan Kurasi Katalog Produk Mahasiswa Edisi Triwulan I',
                'slug' => 'pembukaan-kurasi-katalog-produk-triwulan-1',
                'category' => 'Produk & Pameran',
                'summary' => 'Tenant dapat mendaftarkan produk baru untuk ditampilkan pada portal publik dan etalase Galeri Produk STB.',
                'content' => "Portal STB Business & Innovation membuka sesi pembaruan katalog produk mahasiswa untuk periode Triwulan I. Setiap startup dapat mendaftarkan foto produk beresolusi baik, deskripsi lengkap, spesifikasi, dan harga jual terbaru.\n\nProduk yang lolos kurasi akan ditampilkan pada halaman katalog utama dan dipromosikan pada kunjungan mitra industri serta acara penerimaan mahasiswa baru.",
                'is_important' => false,
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Kalender Akademik & Pelaksanaan Ujian Akhir Semester',
                'slug' => 'kalender-akademik-pelaksanaan-uas',
                'category' => 'Akademik',
                'summary' => 'Informasi resmi pelaksanaan evaluasi akhir semester genap dan batas unggah laporan proyek kewirausahaan.',
                'content' => "Bagian Akademik Sekolah Tinggi Bisnis mengingatkan mahasiswa seluruh program studi untuk memperhatikan jadwal evaluasi akhir semester serta batas akhir pengumpulan tugas proyek bisnis.\n\nPastikan seluruh persyaratan administrasi telah diselesaikan sebelum minggu ujian dimulai. Informasi rincian ruang dan jadwal dapat diakses melalui pengumuman resmi di papan informasi program studi.",
                'is_important' => false,
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Kuliah Tamu Eksekutif: Strategi Keuangan untuk Usaha Rintisan',
                'slug' => 'kuliah-tamu-eksekutif-strategi-keuangan-startup',
                'category' => 'Kegiatan Kampus',
                'summary' => 'Hadir bersama praktisi keuangan korporasi di Auditorium Utama pada Rabu, 20 Januari 2027 pukul 09.00 WIB.',
                'content' => "Sekolah Tinggi Bisnis mengundang seluruh mahasiswa untuk menghadiri kuliah tamu bertema pengelolaan arus kas, valuasi sederhana, dan kesiapan pendanaan bagi startup tahap awal.\n\nKegiatan ini wajib diikuti oleh peserta mata kuliah Kewirausahaan dan terbuka bagi seluruh tenant Inkubator Bisnis STB.",
                'is_important' => false,
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(['slug' => $announcement['slug']], $announcement);
        }

        // Startup Mahasiswa (Modul Khusus)
        $startups = [
            [
                'name' => 'KopiLab Nusantara',
                'slug' => 'kopilab-nusantara',
                'code' => 'KL',
                'founder_team' => 'Raka Pratama, Nadia Putri, Fajar Ramadhan',
                'category' => 'Minuman & F&B',
                'batch' => 'Batch 2024',
                'description' => 'Platform kopi spesialti rantai pasok langsung petani Jawa Barat dengan kemasan drip bag praktis.',
                'story' => "KopiLab Nusantara lahir dari kolaborasi mahasiswa Manajemen Bisnis dan Bisnis Digital yang ingin mempersingkat rantai distribusi kopi petani lokal sekaligus menghadirkan seduhan arabika berkualitas bagi konsumen urban.\n\nMelalui kemitraan langsung dengan koperasi petani di wilayah Priangan, setiap kemasan dilengkapi informasi asal kebun, profil rasa, dan tanggal sangrai yang transparan. Saat ini produk KopiLab Nusantara telah tersedia secara daring dan di 15 kedai mitra.",
                'image' => 'images/startup-kopilab.jpg',
                'status' => 'Komersial',
                'website_url' => 'https://stb-portal.ac.id/startup/kopilab-nusantara',
                'email' => 'kopilab@stb-portal.ac.id',
                'is_featured' => true,
            ],
            [
                'name' => 'NusaCraft Studio',
                'slug' => 'nusacraft-studio',
                'code' => 'NC',
                'founder_team' => 'Salsabila Azzahra, Dimas Aditya, Kirana Dewi',
                'category' => 'Fashion & Kriya',
                'batch' => 'Batch 2024',
                'description' => 'Studio desain tas kanvas dan aksesori batik ecoprint ramah lingkungan karya mahasiswa.',
                'story' => "NusaCraft Studio menggabungkan warisan motif nusantara dengan gaya desain modern minimalis yang fungsional untuk mahasiswa maupun profesional muda.\n\nSeluruh produk menggunakan kain kanvas katun alami dan pewarna nabati hasil kerja sama perajin lokal. Model produksi batch kecil memastikan kualitas jahitan tetap rapi sekaligus meminimalkan limbah tekstil.",
                'image' => 'images/startup-nusacraft.jpg',
                'status' => 'Komersial',
                'website_url' => 'https://stb-portal.ac.id/startup/nusacraft-studio',
                'email' => 'nusacraft@stb-portal.ac.id',
                'is_featured' => true,
            ],
            [
                'name' => 'BotanikaLab ID',
                'slug' => 'botanikalab-id',
                'code' => 'BL',
                'founder_team' => 'Alya Maharani, Farhan Hakim, Intan Permata',
                'category' => 'Kosmetik & Kesehatan',
                'batch' => 'Batch 2025',
                'description' => 'Formulasi perawatan kulit berbasis ekstrak herbal tropis lokal dengan kemasan kaca daur ulang.',
                'story' => "BotanikaLab ID fokus mengembangkan produk skincare harian berbahan aktif alami dari tumbuhan tropis Indonesia yang lembut untuk kulit sensitif.\n\nSaat ini tim telah menyelesaikan tahap uji coba prototipe produk serum dan krim wajah bersama pendampingan laboratorium kampus serta tengah mempersiapkan proses sertifikasi lanjutan sebelum peluncuran skala penuh.",
                'image' => 'images/startup-botanikalab.jpg',
                'status' => 'Tahap MVP',
                'website_url' => null,
                'email' => 'botanikalab@stb-portal.ac.id',
                'is_featured' => true,
            ],
            [
                'name' => 'TempeCrunch Co.',
                'slug' => 'tempecrunch-co',
                'code' => 'TC',
                'founder_team' => 'Bima Santoso, Tania Lestari, Bagas Wijaya',
                'category' => 'Makanan & Camilan',
                'batch' => 'Batch 2025',
                'description' => 'Camilan keripik tempe panggang tinggi protein nabati dengan varian bumbu rempah modern.',
                'story' => "TempeCrunch Co. mengangkat makanan tradisional tempe menjadi camilan sehat bernilai tambah tinggi dengan teknik pemanggangan rendah minyak.\n\nDengan kemasan pouch kedap udara yang praktis, tim menargetkan segmen mahasiswa, pekerja aktif, dan pusat kebugaran yang membutuhkan alternatif camilan gurih bergizi.",
                'image' => 'images/startup-tempecrunch.jpg',
                'status' => 'Inkubasi Awal',
                'website_url' => null,
                'email' => 'tempecrunch@stb-portal.ac.id',
                'is_featured' => true,
            ],
            [
                'name' => 'EduFlow Analytics',
                'slug' => 'eduflow-analytics',
                'code' => 'EF',
                'founder_team' => 'Gilang Saputra, Mei Ling, Rizky Akbar',
                'category' => 'Teknologi & Jasa',
                'batch' => 'Batch 2025',
                'description' => 'Dasbor analitik arus kas dan inventaris sederhana berbasis cloud untuk UMKM kuliner dan ritel.',
                'story' => "Berawal dari tantangan pencatatan keuangan yang dialami usaha mikro di sekitar kampus, EduFlow Analytics merancang aplikasi pencatatan penjualan dan proyeksi stok yang mudah digunakan melalui ponsel.\n\nProgram inkubasi STB membantu tim memvalidasi fitur utama langsung kepada lebih dari 25 pemilik kedai dan toko kelontong lokal.",
                'image' => 'images/facility-coworking.jpg',
                'status' => 'Tahap MVP',
                'website_url' => null,
                'email' => 'eduflow@stb-portal.ac.id',
                'is_featured' => false,
            ],
            [
                'name' => 'RupaRuang Kreatif',
                'slug' => 'ruparuang-kreatif',
                'code' => 'RR',
                'founder_team' => 'Candra Wijaya, Hana Kartika',
                'category' => 'Teknologi & Jasa',
                'batch' => 'Batch 2026',
                'description' => 'Agensi kreatif mahasiswa yang menyediakan jasa fotografi produk, identitas merek, dan katalog digital.',
                'story' => "RupaRuang Kreatif hadir sebagai solusi komunikasi visual terjangkau bagi sesama startup mahasiswa dan pelaku UMKM lokal agar mampu tampil profesional di kanal pemasaran daring.\n\nTim ini menggabungkan kompetensi pemasaran digital dengan kurasi estetika studio yang rapi dan konsisten.",
                'image' => 'images/campus-welcome.jpg',
                'status' => 'Inkubasi Awal',
                'website_url' => null,
                'email' => 'ruparuang@stb-portal.ac.id',
                'is_featured' => false,
            ],
        ];

        $startupModels = [];
        foreach ($startups as $startup) {
            $startupModels[$startup['slug']] = Startup::updateOrCreate(['slug' => $startup['slug']], $startup);
        }

        // Produk Mahasiswa (relasi many-to-one ke Startup)
        $products = [
            [
                'startup_slug' => 'kopilab-nusantara',
                'name' => 'Arabika Drip Box Priangan',
                'slug' => 'arabika-drip-box-priangan',
                'category' => 'Minuman & F&B',
                'description' => 'Kotak isi 5 sachet kopi arabika drip bag dengan notes cokelat, karamel, dan keasaman buah segar. Praktis diseduh di mana saja.',
                'specifications' => "Isi: 5 sachet x 12 gram\nAsal Biji: Jawa Barat (1.400 mdpl)\nTingkat Sangrai: Medium Roast\nKemasan: Kotak karton food-grade",
                'price' => 45000,
                'image' => 'images/startup-kopilab.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => true,
            ],
            [
                'startup_slug' => 'kopilab-nusantara',
                'name' => 'KopiLib House Blend 250g',
                'slug' => 'kopilab-house-blend-250g',
                'category' => 'Minuman & F&B',
                'description' => 'Paduan biji arabika dan robusta pilihan untuk seduhan espresso maupun kopi susu gula aren dengan body seimbang.',
                'specifications' => "Berat Bersih: 250 gram\nPilihan: Biji utuh / Giling halus\nKomposisi: 70% Arabika, 30% Robusta\nMasa Simpan: 6 bulan",
                'price' => 78000,
                'image' => 'images/startup-kopilab.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => false,
            ],
            [
                'startup_slug' => 'nusacraft-studio',
                'name' => 'Totebag Kanvas Batik Indigo',
                'slug' => 'totebag-kanvas-batik-indigo',
                'category' => 'Fashion & Kriya',
                'description' => 'Tas kanvas tebal dengan aksen kain batik motif indigo buatan tangan, dilengkapi kompartemen laptop 14 inci dan saku dalam.',
                'specifications' => "Material: Kanvas katun 12oz & batik cap\nDimensi: 38 x 32 x 10 cm\nPenutup: Ritsleting kuningan\nPerawatan: Cuci lembut terpisah",
                'price' => 135000,
                'image' => 'images/startup-nusacraft.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => true,
            ],
            [
                'startup_slug' => 'nusacraft-studio',
                'name' => 'Notebook Sampul Kain Ecoprint',
                'slug' => 'notebook-sampul-kain-ecoprint',
                'category' => 'Fashion & Kriya',
                'description' => 'Buku catatan ukuran A5 dengan sampul kain bermotif daun alami yang unik di setiap produksi, cocok untuk jurnal bisnis atau suvenir.',
                'specifications' => "Ukuran: A5 (14,8 x 21 cm)\nJumlah Halaman: 160 halaman cream paper 90gsm\nJilid: Hardcover jahit benang\nMotif: Handmade (limited)",
                'price' => 65000,
                'image' => 'images/startup-nusacraft.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => false,
            ],
            [
                'startup_slug' => 'botanikalab-id',
                'name' => 'Serum Herbal Centella Glow 30ml',
                'slug' => 'serum-herbal-centella-glow-30ml',
                'category' => 'Kosmetik & Kesehatan',
                'description' => 'Serum wajah bertekstur ringan dengan ekstrak centella asiatica dan niacinamide alami untuk menenangkan dan melembapkan kulit.',
                'specifications' => "Isi Bersih: 30 ml\nKemasan: Botol pipet kaca amber\nJenis Kulit: Semua jenis kulit\nStatus: Prototipe Uji Pasar",
                'price' => 89000,
                'image' => 'images/startup-botanikalab.jpg',
                'stock_status' => 'Pre-Order',
                'is_featured' => true,
            ],
            [
                'startup_slug' => 'botanikalab-id',
                'name' => 'Krim Pelembap Botanikal Harian',
                'slug' => 'krim-pelembap-botanikal-harian',
                'category' => 'Kosmetik & Kesehatan',
                'description' => 'Pelembap ringan berbahan ekstrak teh hijau dan aloe vera untuk menjaga hidrasi kulit sepanjang aktivitas di kampus.',
                'specifications' => "Isi Bersih: 50 gram\nAroma: Bebas pewangi sintetis\nKemasan: Jar kaca daur ulang\nStatus: Prototipe Uji Pasar",
                'price' => 95000,
                'image' => 'images/startup-botanikalab.jpg',
                'stock_status' => 'Pre-Order',
                'is_featured' => false,
            ],
            [
                'startup_slug' => 'tempecrunch-co',
                'name' => 'Keripik Tempe Panggang Original',
                'slug' => 'keripik-tempe-panggang-original',
                'category' => 'Makanan & Camilan',
                'description' => 'Camilan renyah dari tempe fermentasi pilihan yang dipanggang tanpa minyak berlebih dengan bumbu bawang dan ketumbar.',
                'specifications' => "Berat Bersih: 100 gram\nProses: Dipanggang (non-deep fry)\nKemasan: Stand-up pouch zip lock\nMasa Simpan: 4 bulan",
                'price' => 25000,
                'image' => 'images/startup-tempecrunch.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => true,
            ],
            [
                'startup_slug' => 'tempecrunch-co',
                'name' => 'Keripik Tempe Rempah Balado',
                'slug' => 'keripik-tempe-rempah-balado',
                'category' => 'Makanan & Camilan',
                'description' => 'Varian pedas gurih dengan racikan cabai dan rempah nusantara kering yang pas menemani waktu belajar maupun bersantai.',
                'specifications' => "Berat Bersih: 100 gram\nTingkat Pedas: Sedang\nKemasan: Stand-up pouch zip lock\nMasa Simpan: 4 bulan",
                'price' => 27000,
                'image' => 'images/startup-tempecrunch.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => false,
            ],
            [
                'startup_slug' => 'eduflow-analytics',
                'name' => 'Paket Starter Dasbor Keuangan UMKM',
                'slug' => 'paket-starter-dasbor-keuangan-umkm',
                'category' => 'Teknologi & Jasa',
                'description' => 'Layanan pencatatan penjualan harian, laporan laba-rugi sederhana, dan peringatan stok minimum untuk bisnis skala mikro.',
                'specifications' => "Akses: Berbasis Web & Mobile\nDurasi: Langganan bulanan\nDukungan: Onboarding 1-on-1 tim STB\nIdeal untuk: Kedai, Kafe, Toko Ritel",
                'price' => 99000,
                'image' => 'images/facility-coworking.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => false,
            ],
            [
                'startup_slug' => 'ruparuang-kreatif',
                'name' => 'Paket Foto Produk Katalog Dasar',
                'slug' => 'paket-foto-produk-katalog-dasar',
                'category' => 'Teknologi & Jasa',
                'description' => 'Sesi pemotretan studio profesional untuk 10 foto produk siap pakai bagi marketplace, media sosial, dan proposal usaha.',
                'specifications' => "Output: 10 foto retouch resolusi tinggi\nKonsep: Latar polos & styling tematik\nEstimasi: 3 hari kerja\nLokasi: Studio Inkubator STB",
                'price' => 250000,
                'image' => 'images/campus-welcome.jpg',
                'stock_status' => 'Tersedia',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $item) {
            $startup = $startupModels[$item['startup_slug']] ?? null;
            if (! $startup) {
                continue;
            }

            unset($item['startup_slug']);
            $item['startup_id'] = $startup->id;

            Product::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
