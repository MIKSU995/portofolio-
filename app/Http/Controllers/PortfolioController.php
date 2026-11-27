<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = [
            'name' => 'Fahmi Hartanto',
            'title' => 'Mahasiswa S1 Teknik Informatika | Junior Web Developer',
            'tagline' => 'Building Sleek, High-Performance Web Applications & Relational Systems',
            'bio' => 'Mahasiswa S1 Teknik Informatika dengan pengalaman sebagai Junior Developer dan minat pada pengembangan aplikasi web. Memiliki pengalaman dalam membangun project menggunakan framework pemrograman, mengelola database, serta mengimplementasikan fitur dan menyelesaikan masalah teknis. Aktif dalam organisasi dan memiliki pengalaman kepemimpinan, administrasi, serta koordinasi sebagai Sekretaris Umum dan Wakil Kepala Divisi Syiar UKM LDK IKMI. Memiliki kemampuan problem solving, komunikasi, kerja tim, dan kemauan untuk terus berkembang di bidang teknologi.',
            'profile_image' => asset('images/profile.jpg'),
            'location' => 'Bekasi Utara, Indonesia',
            'email' => 'fahmihartanto@gmail.com',
            'phone' => '085283905537',
            'github' => 'https://github.com/MIKSU995/portofolio-',
            'whatsapp' => 'https://wa.me/6285283905537',
            'status' => 'Open for Junior Developer & Internship Opportunities',
            'roles' => ['Junior Web Developer', 'Informatics Student', 'GIS & Web Developer', 'Organization Leader']
        ];

        $stats = [
            ['label' => 'Project Unggulan', 'value' => 3, 'suffix' => ' Major Apps'],
            ['label' => 'Teknologi Dikuasai', 'value' => 12, 'suffix' => '+'],
            ['label' => 'Pengalaman Organisasi', 'value' => 2, 'suffix' => ' Peran Utama'],
            ['label' => 'Komitmen & Presisi', 'value' => 100, 'suffix' => '%']
        ];

        $skills = [
            'Backend & Database' => [
                ['name' => 'PHP 8.x', 'level' => 92, 'icon' => 'code'],
                ['name' => 'Laravel Framework', 'level' => 90, 'icon' => 'layers'],
                ['name' => 'MySQL Database', 'level' => 88, 'icon' => 'database'],
                ['name' => 'RESTful API & Integration', 'level' => 86, 'icon' => 'cpu'],
                ['name' => 'CodeIgniter', 'level' => 82, 'icon' => 'server'],
            ],
            'Frontend & Styling' => [
                ['name' => 'JavaScript (ES6+)', 'level' => 85, 'icon' => 'zap'],
                ['name' => 'Tailwind CSS v4', 'level' => 92, 'icon' => 'feather'],
                ['name' => 'Alpine.js & 3D Interactive UI', 'level' => 85, 'icon' => 'activity'],
                ['name' => 'HTML5 / CSS3 Modern', 'level' => 95, 'icon' => 'layout'],
                ['name' => 'Responsive & Spatial Design', 'level' => 92, 'icon' => 'smartphone'],
            ],
            'Tools & Methodology' => [
                ['name' => 'GIS Mapping & Spatial Data', 'level' => 84, 'icon' => 'map-pin'],
                ['name' => 'Git & GitHub Version Control', 'level' => 88, 'icon' => 'git-branch'],
                ['name' => 'VS Code & Web Tools', 'level' => 92, 'icon' => 'terminal'],
                ['name' => 'Leadership & Administration', 'level' => 95, 'icon' => 'users'],
            ]
        ];

        $experiences = [
            [
                'role' => 'Sekretaris Umum',
                'organization' => 'UKM LDK IKMI',
                'period' => '2024 - Sekarang',
                'type' => 'Kepemimpinan & Administrasi',
                'description' => 'Memimpin tata kelola administrasi organisasi secara menyeluruh, mengoordinasikan antar divisi internal, menyusun dokumen strategis dan proposal program kerja, serta mengawal pencapaian target organisasi.',
                'highlights' => [
                    'Mengoordinasikan alur kerja seluruh divisi internal organisasi',
                    'Mengelola arsip, legalitas, dan standarisasi surat-menyurat resmi',
                    'Fasilitator utama komunikasi antara pengurus harian dan pembina'
                ]
            ],
            [
                'role' => 'Wakil Kepala Divisi Syiar',
                'organization' => 'UKM LDK IKMI',
                'period' => '2023 - 2024',
                'type' => 'Manajemen Divisi & Media',
                'description' => 'Mendampingi Kepala Divisi dalam merancang, mempublikasikan, dan mengoordinasikan kegiatan penyiaran informasi edukatif, keagamaan, serta event sosial bagi mahasiswa.',
                'highlights' => [
                    'Mengonsep kampanye edukasi digital & event webinar mahasiswa',
                    'Mengkoordinasi tim publikasi, visual media, dan kepanitiaan acara',
                    'Meningkatkan engagement pesan syiar di platform media organisasi'
                ]
            ],
            [
                'role' => 'Junior Web Developer',
                'organization' => 'Freelance & Academic Projects',
                'period' => '2023 - Sekarang',
                'type' => 'Pengembangan Software',
                'description' => 'Mengembangkan aplikasi web interaktif. Berfokus pada arsitektur kode yang rapi, performa responsif, integrasi GIS & database MySQL, serta pemecahan masalah teknis.',
                'highlights' => [
                    'Membangun System Command Center Tanggap Bencana Berbasis GIS & Real-Time Logistics Matching',
                    'Membangun platform portal streaming & rekomendasi film "Bukan Cuma Nonton (Flixora)"',
                    'Merancang sistem portal informasi & edukasi "Palestine Knowledge Hub"',
                ]
            ]
        ];

        $projects = [
            [
                'id' => 'disaster-response-gis',
                'title' => 'System Command Center Tanggap Bencana Berbasis GIS & Real-Time Logistics Matching',
                'category' => 'GIS / AI / Web App',
                'category_label' => 'Command Center & GIS Logistics',
                'image' => asset('images/projects/disaster-response.png'),
                'description' => 'Aplikasi web Command Center tanggap bencana end-to-end yang mengintegrasikan pemetaan wilayah GIS secara real-time, alokasi otomatis bantuan logistik (Auto-Matching Engine), serta sistem peringatan dini (Early Warning System). Sistem ini dirancang untuk mempercepat distribusi bantuan posko dan mempermudah pemantauan darurat dari satu dashboard terpadu.',
                'long_description' => 'Command Center Tanggap Bencana Berbasis GIS & Real-Time Logistics Matching dirancang sebagai solusi penanggulangan bencana skala besar. Fitur unggulan meliputi pemetaan wilayah darurat berbasis GIS, algoritma Auto-Matching Engine untuk alokasi logistik otomatis dari donatur ke posko kritis, integrasi sistem peringatan dini BMKG (Early Warning System), Demand Forecasting 7-Hari berbasis AI Predictor, Fleet Tracking bantuan, serta portal crowdsourcing laporan kerusakan warga.',
                'tech' => ['GIS Pemetaan', 'Auto-Matching Engine', 'AI Demand Forecasting', 'BMKG EWS API', 'PHP / JavaScript', 'Tailwind CSS', 'MySQL'],
                'demo_url' => '#',
                'github_url' => 'https://github.com/MIKSU995/portofolio-',
                'featured' => true,
                'metrics' => 'Real-Time GIS Mapping & AI Logistics Demand Forecasting'
            ],
            [
                'id' => 'bukan-cuma-nonton',
                'title' => 'Bukan Cuma Nonton (Flixora)',
                'category' => 'Laravel',
                'category_label' => 'Web App / Laravel',
                'image' => asset('images/projects/bukan-cuma-nonton.png'),
                'description' => 'Platform katalog, pencarian, dan rekomendasi film modern dengan tampilan dark mode minimalist. Dilengkapi sistem pencarian cepat, rating interaktif, trailer viewer, dan detail rincian film.',
                'long_description' => 'Aplikasi web "Bukan Cuma Nonton (Flixora)" dibangun untuk memberikan pengalaman navigasi sinematik yang mulus. Menggunakan arsitektur Laravel untuk pengolahan data backend, integrasi API eksternal (TMDB API) untuk metadata film real-time, serta komponen UI responsif dengan Tailwind CSS dan Alpine.js.',
                'tech' => ['Laravel 10', 'PHP 8.2', 'Tailwind CSS', 'Alpine.js', 'REST API', 'MySQL'],
                'demo_url' => '#',
                'github_url' => 'https://github.com/MIKSU995/portofolio-',
                'featured' => true,
                'metrics' => 'Real-Time Movie Search & Dynamic Trailer Player'
            ],
            [
                'id' => 'palestine-hub',
                'title' => 'Palestine Knowledge Hub',
                'category' => 'Laravel',
                'category_label' => 'Educational & Real-Time Portal',
                'image' => asset('images/projects/palestine-hub.png'),
                'description' => 'Portal edukasi & berita terpadu yang mempublikasikan materi sejarah, artikel edukatif, peta berita interaktif, gallery multimedia, serta modul quiz interaktif.',
                'long_description' => 'Platform edukasi berbasis web yang dirancang khusus untuk mempublikasikan pengetahuan dan wawasan secara terstruktur. Fitur utama mencakup manajemen berita terintegrasi, resources repository, modul kuis interaktif, sitemap SEO otomatis, dan tampilan responsive.',
                'tech' => ['Laravel', 'Blade Components', 'Tailwind CSS', 'MySQL', 'REST API'],
                'demo_url' => '#',
                'github_url' => 'https://github.com/MIKSU995/portofolio-',
                'featured' => true,
                'metrics' => 'Interactive Quizzes & Real-Time News Updates'
            ]
        ];

        $certificateCategories = [
            'all' => ['label' => 'Semua Sertifikat', 'icon' => 'award'],
            'tech' => ['label' => 'Teknologi & Pemrograman', 'icon' => 'code-2'],
            'leadership' => ['label' => 'Kepemimpinan & Organisasi', 'icon' => 'users'],
            'development' => ['label' => 'Pengembangan Diri & Komunikasi', 'icon' => 'mic'],
            'academic' => ['label' => 'Akademik & Kemahasiswaan', 'icon' => 'graduation-cap'],
        ];

        $certificates = [
            [
                'id' => 'komdigi-programming-fundamental-2026',
                'title' => 'Programming Fundamental - Nasional (Digital Talent Academy)',
                'issuer' => 'KOMDIGI — Pusat Pengembangan Talenta Digital (DTS 2026)',
                'date' => '23 November 2026',
                'role' => 'Peserta (102 JP)',
                'category' => 'tech',
                'category_label' => 'Teknologi & Pemrograman',
                'certificate_no' => '21212094840-1228/DTA/BLSDM.Komdigi/2026',
                'file_url' => asset('certificates/komdigi-programming-fundamental-2026.pdf'),
                'is_pdf' => true,
                'description' => 'Pelatihan intensif 102 Jam Pelatihan (26 Feb - 31 Des 2026) mencakup Introduction Full Stack Developers & Dasar Pemrograman, HTML Fundamentals, CSS Fundamentals, JavaScript Fundamentals, serta DOM Manipulation & Interactivity.'
            ],
            [
                'id' => 'komdigi-assistant-web-dev-2026',
                'title' => 'Fundamental of Assistant Web Developer - Nasional',
                'issuer' => 'KOMDIGI — Pusat Pengembangan Talenta Digital (DTS 2026)',
                'date' => '22 November 2026',
                'role' => 'Peserta (11.5 JP)',
                'category' => 'tech',
                'category_label' => 'Teknologi & Pemrograman',
                'certificate_no' => '21211988840-11675/DTA/BLSDM.Komdigi/2026',
                'file_url' => asset('certificates/komdigi-assistant-web-dev-2026.pdf'),
                'is_pdf' => true,
                'description' => 'Pelatihan Digital Talent Academy (11.5 JP) mencakup implementasi User Interface, penerapan perintah eksekusi bahasa pemrograman berbasis teks, grafik, dan multimedia, serta pengorganisasian fungsi dan sumber daya pemrograman.'
            ],
            [
                'id' => 'komdigi-keamanan-informasi-2026',
                'title' => 'Keamanan Informasi Dasar: Mengamankan Akun Digital dari Peretasan',
                'issuer' => 'BBLSDM Komdigi Medan — Micro Skill DTS 2026',
                'date' => '22 November 2026',
                'role' => 'Peserta (2 JP)',
                'category' => 'tech',
                'category_label' => 'Teknologi & Pemrograman',
                'certificate_no' => '229123831040-2137/MS/BLSDM.Komdigi/2026',
                'file_url' => asset('certificates/komdigi-keamanan-informasi-2026.pdf'),
                'is_pdf' => true,
                'description' => 'Pelatihan Micro Skill Digital Talent Scholarship 2026 mencakup Deteksi Dini & Mode Kunci, Prosedur Pemulihan Akun platform utama (Google, Instagram), serta Benteng Pertahanan Pasca-Serangan.'
            ],
            [
                'id' => 'pekan-it-unsika-2024',
                'title' => 'Webinar PEKAN IT 2024: The Future Of Mobile Technology',
                'issuer' => 'HIMTIKA Fakultas Ilmu Komputer — UNSIKA',
                'date' => '2024',
                'role' => 'Peserta',
                'category' => 'tech',
                'category_label' => 'Teknologi & Pemrograman',
                'certificate_no' => '-',
                'file_url' => asset('certificates/pekan-it-unsika-2024.jpg'),
                'is_pdf' => false,
                'description' => 'Sertifikat penghargaan sebagai peserta Webinar PEKAN IT 2024 bertema "Beyond The Screen: The Future Of Mobile Technology and its Impact on Society" yang diselenggarakan oleh HIMTIKA Fakultas Ilmu Komputer.'
            ],
            [
                'id' => 'takjil-ldk-ikmi-2025',
                'title' => 'Kegiatan Pembagian Takjil Ramadhan 1446 H / 2025 M',
                'issuer' => 'LDK IKMI Universitas Esa Unggul Kampus Bekasi',
                'date' => 'Ramadhan 1446 H / 2025',
                'role' => 'Peserta & Ketua Pelaksana',
                'category' => 'leadership',
                'category_label' => 'Kepemimpinan & Organisasi',
                'certificate_no' => '-',
                'file_url' => asset('certificates/takjil-ldk-ikmi-2025.jpg'),
                'is_pdf' => false,
                'description' => 'Sertifikat penghargaan dalam rangkaian Acara Bulan Ramadhan 1446 H / 2025 M yang diselenggarakan oleh UKM LDK IKMI Universitas Esa Unggul Kampus Bekasi.'
            ],
            [
                'id' => 'bootcamp-bem-ueu-2025',
                'title' => 'Bootcamp: Lead With Impact, Solve With Action',
                'issuer' => 'BEM Wilayah Bekasi — Universitas Esa Unggul',
                'date' => '04 Oktober 2025',
                'role' => 'Peserta',
                'category' => 'leadership',
                'category_label' => 'Kepemimpinan & Organisasi',
                'certificate_no' => '-',
                'file_url' => asset('certificates/bootcamp-bem-ueu-2025.jpg'),
                'is_pdf' => false,
                'description' => 'Sertifikat penghargaan sebagai peserta dalam kegiatan Bootcamp bertema "Lead With Impact, Solve With Action" yang diselenggarakan oleh Badan Eksekutif Mahasiswa Universitas Esa Unggul Wilayah Bekasi.'
            ],
            [
                'id' => 'sekolah-kastrat-vol2-2025',
                'title' => 'Sekolah Kastrat Vol II: For The Voiceless, Against Injustice',
                'issuer' => 'BEM Wilayah Bekasi — Universitas Esa Unggul',
                'date' => '19 Juli 2025',
                'role' => 'Peserta',
                'category' => 'leadership',
                'category_label' => 'Kepemimpinan & Organisasi',
                'certificate_no' => '-',
                'file_url' => asset('certificates/sekolah-kastrat-vol2-2025.jpg'),
                'is_pdf' => false,
                'description' => 'Sertifikat penghargaan sebagai peserta kegiatan Sekolah Kastrat Vol II bertema "For The Voiceless, Against Injustice" yang diselenggarakan oleh BEM Universitas Esa Unggul Kampus Bekasi.'
            ],
            [
                'id' => 'nilai-kebangsaan-lemhannas-2024',
                'title' => 'Sosialisasi Nilai Kebangsaan: Pemuda sebagai Garda Terdepan',
                'issuer' => 'Alumni TOT Pemantapan Nilai Kebangsaan Angkatan 2 LEMHANNAS RI',
                'date' => '26 Oktober 2024',
                'role' => 'Peserta (3 Jam Pelatihan)',
                'category' => 'leadership',
                'category_label' => 'Kepemimpinan & Organisasi',
                'certificate_no' => '02/SNB/TTL/2024',
                'file_url' => asset('certificates/nilai-kebangsaan-lemhannas-2024.pdf'),
                'is_pdf' => true,
                'description' => 'Sertifikat Webinar Nasional Sosialisasi Nilai Kebangsaan bertema "Pemuda sebagai Garda Terdepan dalam Menguatkan Kebhinekaan Indonesia" selama 3 Jam Pelatihan.'
            ],
            [
                'id' => 'public-speaking-2024',
                'title' => 'Basic Public Speaking: Effective Communication Skill',
                'issuer' => 'Speaking Official',
                'date' => '23 - 25 Oktober 2024',
                'role' => 'Peserta (30 JPL)',
                'category' => 'development',
                'category_label' => 'Pengembangan Diri & Komunikasi',
                'certificate_no' => 'C4/SP/SO/X/2024',
                'file_url' => asset('certificates/public-speaking-2024.pdf'),
                'is_pdf' => true,
                'description' => 'Sertifikat Webinar Nasional Basic Public Speaking (30 JPL) mencakup Pengantar Public Speaking, Teknik Pembukaan Presentasi, Content Mastery, Delivery Mastery, Ice Breaking, Profesional Public Speaker, dan Praktik.'
            ],
            [
                'id' => 'kelas-literasi-ueu-2024',
                'title' => 'Kelas Literasi: Pemanfaatan E-Resources Perpustakaan',
                'issuer' => 'Perpustakaan Universitas Esa Unggul',
                'date' => '09 November 2024',
                'role' => 'Peserta',
                'category' => 'development',
                'category_label' => 'Pengembangan Diri & Komunikasi',
                'certificate_no' => '001/Perp/KL/XI/2024',
                'file_url' => asset('certificates/kelas-literasi-ueu-2024.png'),
                'is_pdf' => false,
                'description' => 'Sertifikat peserta Kelas Literasi dengan tema "Pemanfaatan e-resources Perpustakaan Universitas Esa Unggul" untuk mendukung riset dan literasi akademik.'
            ],
            [
                'id' => 'pre-university-ueu-2024',
                'title' => 'Pre University Program TA.2024/2025',
                'issuer' => 'Universitas Esa Unggul',
                'date' => '05 September 2024',
                'role' => 'Peserta',
                'category' => 'academic',
                'category_label' => 'Akademik & Kemahasiswaan',
                'certificate_no' => '-',
                'file_url' => asset('certificates/pre-university-ueu-2024.png'),
                'is_pdf' => false,
                'description' => 'Sertifikat peserta Pre University Program TA.2024/2025 bertema "Enjoy Your Study With World Class University" bersama pembicara Sujiwo Tejo.'
            ],
            [
                'id' => 'mtqmn-ueu-2025',
                'title' => 'Seleksi Lomba MTQMN Tingkat Universitas 2025 (Tilawatil Qur\'an)',
                'issuer' => 'Universitas Esa Unggul',
                'date' => 'Juli 2025',
                'role' => 'Peserta Tilawatil Qur\'an',
                'category' => 'academic',
                'category_label' => 'Akademik & Kemahasiswaan',
                'certificate_no' => '009/Sert/Warek-III/PESERTA MTQMN-UEU/VII/2025',
                'file_url' => asset('certificates/mtqmn-ueu-2025.jpg'),
                'is_pdf' => false,
                'description' => 'Sertifikat peserta cabang Tilawatil Qur\'an pada seleksi Lomba Musabaqah Tilawatil Qur\'an Mahasiswa Nasional (MTQMN) Tingkat Universitas Esa Unggul Tahun 2025.'
            ]
        ];

        return view('portfolio.index', compact('profile', 'stats', 'skills', 'experiences', 'projects', 'certificates', 'certificateCategories'));
    }
}
