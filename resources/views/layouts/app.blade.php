<!DOCTYPE html>
<html lang="id" class="scroll-smooth" x-data="{ 
    darkMode: localStorage.getItem('theme') !== 'light',
    toggleTheme() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
    }
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fahmi Hartanto | Junior Web Developer & Informatics Student</title>
    <meta name="description" content="Portofolio resmi Fahmi Hartanto - Mahasiswa S1 Teknik Informatika & Junior Web Developer berpengalaman dalam Laravel, PHP, MySQL, & Tailwind CSS.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            base: '#080c14',
                            surface: '#0f172a',
                            card: 'rgba(15, 23, 42, 0.75)',
                            border: 'rgba(255, 255, 255, 0.08)'
                        },
                        brand: {
                            cyan: '#38bdf8',
                            indigo: '#6366f1',
                            violet: '#a855f7'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        /* Dark Mode Glass */
        .dark .glass-panel {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        }
        .dark .glass-nav {
            background: rgba(8, 12, 20, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Light Mode Glass */
        html:not(.dark) .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 20px 40px -15px rgba(148, 163, 184, 0.25);
        }
        html:not(.dark) .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .dark .text-gradient {
            background: linear-gradient(135deg, #38bdf8 0%, #818cf8 50%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        html:not(.dark) .text-gradient {
            background: linear-gradient(135deg, #0284c7 0%, #4f46e5 50%, #9333ea 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .dark .card-hover:hover {
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.35);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.7), 0 0 25px -5px rgba(56, 189, 248, 0.15);
        }
        html:not(.dark) .card-hover:hover {
            transform: translateY(-5px);
            border-color: rgba(2, 132, 199, 0.4);
            box-shadow: 0 20px 40px -10px rgba(148, 163, 184, 0.3), 0 0 25px -5px rgba(2, 132, 199, 0.15);
        }
    </style>
</head>
<body class="bg-[#080c14] dark:bg-[#080c14] html:not(.dark):bg-slate-50 text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-800 antialiased selection:bg-cyan-500 selection:text-slate-950">

    <!-- Ambient Glowing Orbs Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 dark:bg-cyan-500/10 html:not(.dark):bg-cyan-500/15 rounded-full blur-3xl animate-pulse-glow"></div>
        <div class="absolute top-1/3 -right-40 w-[30rem] h-[30rem] bg-indigo-600/10 dark:bg-indigo-600/10 html:not(.dark):bg-indigo-500/15 rounded-full blur-3xl animate-pulse-glow" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-10 left-1/4 w-96 h-96 bg-violet-600/10 dark:bg-violet-600/10 html:not(.dark):bg-violet-500/15 rounded-full blur-3xl animate-pulse-glow" style="animation-delay: 4s;"></div>
        <div class="absolute inset-0 bg-grid-pattern opacity-30 dark:opacity-30 html:not(.dark):opacity-20"></div>
    </div>

    <!-- Main Content Container -->
    <div class="relative z-10 min-h-screen flex flex-col justify-between">
        <!-- Navigation Bar -->
        @include('components.navbar')

        <!-- Page Body -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('components.footer')
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>
