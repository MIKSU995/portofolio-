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
    <meta name="description" content="Portofolio resmi Fahmi Hartanto - Mahasiswa S1 Teknik Informatika & Junior Web Developer berpengalaman dalam Laravel, PHP, MySQL, GIS, & 3D Web UI.">
    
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
                            base: '#040711',
                            surface: '#0d1424',
                            card: 'rgba(13, 20, 36, 0.75)',
                            border: 'rgba(255, 255, 255, 0.09)'
                        },
                        brand: {
                            cyan: '#38bdf8',
                            indigo: '#6366f1',
                            violet: '#a855f7',
                            emerald: '#10b981'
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

        /* Dark Mode Glass 3D */
        .dark .glass-panel {
            background: rgba(13, 20, 36, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
        .dark .glass-nav {
            background: rgba(4, 7, 17, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        }

        /* Light Mode Glass 3D */
        html:not(.dark) .glass-panel {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 25px 50px -12px rgba(148, 163, 184, 0.3);
        }
        html:not(.dark) .glass-nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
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

        /* 3D Canvas Background */
        #canvas3d {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 1;
        }
    </style>
</head>
<body class="bg-[#040711] dark:bg-[#040711] html:not(.dark):bg-slate-50 text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-800 antialiased selection:bg-cyan-500 selection:text-slate-950">

    <!-- Interactive 3D Particle Canvas Background -->
    <canvas id="canvas3d"></canvas>

    <!-- Ambient Glowing Orbs Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-40 -left-40 w-[30rem] h-[30rem] bg-cyan-500/10 dark:bg-cyan-500/10 html:not(.dark):bg-cyan-500/15 rounded-full blur-3xl animate-pulse-glow-3d"></div>
        <div class="absolute top-1/3 -right-40 w-[35rem] h-[35rem] bg-indigo-600/10 dark:bg-indigo-600/10 html:not(.dark):bg-indigo-500/15 rounded-full blur-3xl animate-pulse-glow-3d" style="animation-delay: 3s;"></div>
        <div class="absolute bottom-10 left-1/4 w-[30rem] h-[30rem] bg-emerald-500/10 dark:bg-emerald-500/10 html:not(.dark):bg-emerald-500/15 rounded-full blur-3xl animate-pulse-glow-3d" style="animation-delay: 6s;"></div>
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

    <!-- 3D Particle Canvas & Icon Initializers -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();

            // 3D Canvas Interactive Node Constellation
            const canvas = document.getElementById('canvas3d');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                let width = canvas.width = window.innerWidth;
                let height = canvas.height = window.innerHeight;

                window.addEventListener('resize', () => {
                    width = canvas.width = window.innerWidth;
                    height = canvas.height = window.innerHeight;
                });

                const particles = [];
                const particleCount = Math.min(Math.floor(width / 25), 60);

                let mouseX = width / 2;
                let mouseY = height / 2;

                window.addEventListener('mousemove', (e) => {
                    mouseX = e.clientX;
                    mouseY = e.clientY;
                });

                for (let i = 0; i < particleCount; i++) {
                    particles.push({
                        x: Math.random() * width,
                        y: Math.random() * height,
                        z: Math.random() * 2 + 0.5,
                        radius: Math.random() * 1.8 + 1,
                        vx: (Math.random() - 0.5) * 0.4,
                        vy: (Math.random() - 0.5) * 0.4,
                        color: ['#38bdf8', '#818cf8', '#34d399', '#c084fc'][Math.floor(Math.random() * 4)]
                    });
                }

                function animate() {
                    ctx.clearRect(0, 0, width, height);

                    particles.forEach((p, index) => {
                        p.x += p.vx;
                        p.y += p.vy;

                        if (p.x < 0 || p.x > width) p.vx *= -1;
                        if (p.y < 0 || p.y > height) p.vy *= -1;

                        // Mouse Parallax Influence
                        const dx = mouseX - p.x;
                        const dy = mouseY - p.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.radius * p.z, 0, Math.PI * 2);
                        ctx.fillStyle = p.color;
                        ctx.globalAlpha = Math.min(0.6, p.z / 2);
                        ctx.fill();

                        // Connect close particles with 3D lines
                        for (let j = index + 1; j < particles.length; j++) {
                            const p2 = particles[j];
                            const pdx = p.x - p2.x;
                            const pdy = p.y - p2.y;
                            const pdist = Math.sqrt(pdx * pdx + pdy * pdy);

                            if (pdist < 130) {
                                ctx.beginPath();
                                ctx.moveTo(p.x, p.y);
                                ctx.lineTo(p2.x, p2.y);
                                ctx.strokeStyle = p.color;
                                ctx.globalAlpha = (1 - pdist / 130) * 0.25;
                                ctx.lineWidth = 0.8;
                                ctx.stroke();
                            }
                        }
                    });

                    requestAnimationFrame(animate);
                }
                animate();
            }
        });
    </script>
</body>
</html>
