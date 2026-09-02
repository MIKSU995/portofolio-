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
    <title>Fahmi Hartanto | 3D Web Developer & Informatics Student</title>
    <meta name="description" content="Portofolio 3D resmi Fahmi Hartanto - Mahasiswa S1 Teknik Informatika & Junior Web Developer berpengalaman dalam Laravel, PHP, MySQL, GIS, & 3D Interactive Web UI.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            base: '#030712',
                            surface: '#0b1120',
                            card: 'rgba(11, 17, 32, 0.8)',
                            border: 'rgba(56, 189, 248, 0.15)'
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
    
    <!-- Three.js 3D Engine CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Alpine.js CDN -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        /* 3D WebGL Canvas Layer */
        #webgl3d {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 1;
        }

        /* Dark Mode Glass 3D */
        .dark .glass-panel {
            background: rgba(11, 17, 32, 0.75);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(56, 189, 248, 0.18);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.8), 0 0 30px -5px rgba(56, 189, 248, 0.15);
        }
        .dark .glass-nav {
            background: rgba(3, 7, 18, 0.88);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
        }

        /* Light Mode Glass 3D */
        html:not(.dark) .glass-panel {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 30px 60px -15px rgba(148, 163, 184, 0.35);
        }
        html:not(.dark) .glass-nav {
            background: rgba(255, 255, 255, 0.95);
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
    </style>
</head>
<body class="bg-[#030712] dark:bg-[#030712] html:not(.dark):bg-slate-50 text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-800 antialiased selection:bg-cyan-500 selection:text-slate-950">

    <!-- Three.js 3D Interactive WebGL Canvas -->
    <canvas id="webgl3d"></canvas>

    <!-- Ambient Glowing Orbs Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-40 -left-40 w-[35rem] h-[35rem] bg-cyan-500/15 dark:bg-cyan-500/15 html:not(.dark):bg-cyan-500/20 rounded-full blur-3xl animate-pulse-glow-3d"></div>
        <div class="absolute top-1/3 -right-40 w-[40rem] h-[40rem] bg-indigo-600/15 dark:bg-indigo-600/15 html:not(.dark):bg-indigo-500/20 rounded-full blur-3xl animate-pulse-glow-3d" style="animation-delay: 3s;"></div>
        <div class="absolute bottom-10 left-1/4 w-[35rem] h-[35rem] bg-emerald-500/15 dark:bg-emerald-500/15 html:not(.dark):bg-emerald-500/20 rounded-full blur-3xl animate-pulse-glow-3d" style="animation-delay: 6s;"></div>
        <div class="absolute inset-0 bg-grid-pattern opacity-40 dark:opacity-40 html:not(.dark):opacity-25"></div>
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

    <!-- Three.js 3D WebGL Engine Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();

            // Three.js 3D WebGL Scene Setup
            const canvas = document.getElementById('webgl3d');
            if (canvas && typeof THREE !== 'undefined') {
                const scene = new THREE.Scene();
                const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
                camera.position.z = 30;

                const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
                renderer.setSize(window.innerWidth, window.innerHeight);
                renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

                // 3D Geometry Objects: Floating Wireframe Shapes
                const geometries = [
                    new THREE.IcosahedronGeometry(4, 1),
                    new THREE.TorusGeometry(3.5, 0.8, 16, 100),
                    new THREE.OctahedronGeometry(3, 0),
                    new THREE.TorusKnotGeometry(2.5, 0.6, 64, 16)
                ];

                const materials = [
                    new THREE.MeshBasicMaterial({ color: 0x38bdf8, wireframe: true, transparent: true, opacity: 0.35 }),
                    new THREE.MeshBasicMaterial({ color: 0x818cf8, wireframe: true, transparent: true, opacity: 0.3 }),
                    new THREE.MeshBasicMaterial({ color: 0x34d399, wireframe: true, transparent: true, opacity: 0.35 }),
                    new THREE.MeshBasicMaterial({ color: 0xc084fc, wireframe: true, transparent: true, opacity: 0.3 })
                ];

                const meshes = [];
                const positions = [
                    { x: -18, y: 10, z: -10 },
                    { x: 18, y: -8, z: -5 },
                    { x: -15, y: -12, z: -12 },
                    { x: 16, y: 14, z: -8 }
                ];

                for (let i = 0; i < 4; i++) {
                    const mesh = new THREE.Mesh(geometries[i], materials[i]);
                    mesh.position.set(positions[i].x, positions[i].y, positions[i].z);
                    scene.add(mesh);
                    meshes.push(mesh);
                }

                // 3D Particles Field
                const particlesGeometry = new THREE.BufferGeometry();
                const particlesCount = 250;
                const posArray = new Float32Array(particlesCount * 3);

                for (let i = 0; i < particlesCount * 3; i++) {
                    posArray[i] = (Math.random() - 0.5) * 80;
                }

                particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
                const particlesMaterial = new THREE.PointsMaterial({
                    size: 0.25,
                    color: 0x38bdf8,
                    transparent: true,
                    opacity: 0.7
                });
                const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
                scene.add(particlesMesh);

                // Mouse Parallax Interaction
                let targetX = 0;
                let targetY = 0;
                let mouseX = 0;
                let mouseY = 0;

                window.addEventListener('mousemove', (e) => {
                    mouseX = (e.clientX - window.innerWidth / 2) * 0.02;
                    mouseY = (e.clientY - window.innerHeight / 2) * 0.02;
                });

                window.addEventListener('resize', () => {
                    camera.aspect = window.innerWidth / window.innerHeight;
                    camera.updateProjectionMatrix();
                    renderer.setSize(window.innerWidth, window.innerHeight);
                });

                // Animation Loop
                function animate3D() {
                    requestAnimationFrame(animate3D);

                    targetX += (mouseX - targetX) * 0.05;
                    targetY += (mouseY - targetY) * 0.05;

                    camera.position.x = targetX * 0.5;
                    camera.position.y = -targetY * 0.5;
                    camera.lookAt(scene.position);

                    meshes.forEach((mesh, idx) => {
                        mesh.rotation.x += 0.005 * (idx % 2 === 0 ? 1 : -1);
                        mesh.rotation.y += 0.008 * (idx % 2 === 0 ? -1 : 1);
                        mesh.position.y += Math.sin(Date.now() * 0.001 + idx) * 0.02;
                    });

                    particlesMesh.rotation.y += 0.001;
                    particlesMesh.rotation.x += 0.0005;

                    renderer.render(scene, camera);
                }
                animate3D();
            }
        });
    </script>
</body>
</html>
