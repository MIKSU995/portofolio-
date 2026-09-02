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
            'bio' => 'Mahasiswa S1 Teknik Informatika dengan pengalaman sebagai Junior Developer dan minat pada pengembangan aplikasi web. Memiliki pengalaman dalam membangun project menggunakan framework pemrograman, mengelola database, serta mengimplementasikan fitur dan menyelesaikan masalah teknis. Aktif dalam organisasi dan memiliki pengalaman kepemimpinan, administrasi, serta koordinasi sebagai Sekretaris Jenderal dan Wakil Kepala Divisi Syiar UKM LDK IKMI. Memiliki kemampuan problem solving, komunikasi, kerja tim, dan kemauan untuk terus berkembang di bidang teknologi.',
            'profile_image' => asset('images/profile.jpg'),
            'location' => 'Bekasi Utara, Indonesia',
            'email' => 'fahmihartanto@gmail.com',
            'phone' => '085283905537',
            'github' => 'https://github.com/MIKSU995/portofolio-',
            'whatsapp' => 'https://wa.me/6285283905537',
            'status' => 'Open for Junior Developer & Internship Opportunities',
            'roles' => ['Junior Web Developer', 'Informatics Student', 'Laravel Enthusiast', 'Organization Leader']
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
                'role' => 'Sekretaris Jenderal',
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
                'description' => 'Mengembangkan aplikasi web interaktif berbasis Laravel. Berfokus pada arsitektur kode yang rapi, performa responsif, integrasi GIS & database MySQL, serta pemecahan masalah teknis.',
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
                'category' => 'Laravel / GIS / AI',
                'category_label' => 'Command Center & GIS Logistics',
                'image' => asset('images/projects/disaster-response.png'),
                'description' => 'Aplikasi web Command Center tanggap bencana end-to-end yang mengintegrasikan pemetaan wilayah GIS secara real-time, alokasi otomatis bantuan logistik (Auto-Matching Engine), serta sistem peringatan dini (Early Warning System). Sistem ini dirancang untuk mempercepat distribusi bantuan posko dan mempermudah pemantauan darurat dari satu dashboard terpadu.',
                'long_description' => 'Command Center Tanggap Bencana Berbasis GIS & Real-Time Logistics Matching dirancang sebagai solusi penanggulangan bencana skala besar. Fitur unggulan meliputi pemetaan wilayah darurat berbasis GIS, algoritma Auto-Matching Engine untuk alokasi logistik otomatis dari donatur ke posko kritis, integrasi sistem peringatan dini BMKG (Early Warning System), Demand Forecasting 7-Hari berbasis AI Predictor, Fleet Tracking bantuan, serta portal crowdsourcing laporan kerusakan warga.',
                'tech' => ['Laravel', 'GIS Pemetaan', 'Auto-Matching Engine', 'AI Demand Forecasting', 'BMKG EWS API', 'Tailwind CSS', 'MySQL'],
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

        return view('portfolio.index', compact('profile', 'stats', 'skills', 'experiences', 'projects'));
    }
}
