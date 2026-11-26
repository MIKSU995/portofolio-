@extends('layouts.app')

@section('content')

<!-- Alpine Master Component State -->
<div x-data="{ 
    modalOpen: false,
    selectedProject: null,
    certModalOpen: false,
    selectedCertificate: null,
    certificateFilter: 'all',
    contactSubmitting: false,
    contactSuccess: false,
    contactMessage: '',
    projectFilter: 'all',
    
    // Typewriter State
    roles: {{ json_encode($profile['roles']) }},
    currentRole: '',
    roleIndex: 0,
    charIndex: 0,
    isDeleting: false,
    
    initTypewriter() {
        const typeSpeed = 90;
        const deleteSpeed = 45;
        const delayBetween = 2000;
        
        const type = () => {
            const currentFull = this.roles[this.roleIndex];
            
            if (this.isDeleting) {
                this.currentRole = currentFull.substring(0, this.charIndex - 1);
                this.charIndex--;
            } else {
                this.currentRole = currentFull.substring(0, this.charIndex + 1);
                this.charIndex++;
            }
            
            let speed = this.isDeleting ? deleteSpeed : typeSpeed;
            
            if (!this.isDeleting && this.charIndex === currentFull.length) {
                speed = delayBetween;
                this.isDeleting = true;
            } else if (this.isDeleting && this.charIndex === 0) {
                this.isDeleting = false;
                this.roleIndex = (this.roleIndex + 1) % this.roles.length;
                speed = 500;
            }
            
            setTimeout(type, speed);
        };
        type();
    },
    
    // Enhanced 3D Card Tilt Handler
    handleTilt(e) {
        const card = e.currentTarget;
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;
        
        const rotateX = ((y - centerY) / centerY) * -15;
        const rotateY = ((x - centerX) / centerX) * 15;
        
        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.03, 1.03, 1.03)`;
        card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
        card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
    },
    
    resetTilt(e) {
        const card = e.currentTarget;
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
    },

    openModal(project) {
        this.selectedProject = project;
        this.modalOpen = true;
        document.body.classList.add('overflow-hidden');
    },
    
    closeModal() {
        this.modalOpen = false;
        document.body.classList.remove('overflow-hidden');
    },

    openCertModal(cert) {
        this.selectedCertificate = cert;
        this.certModalOpen = true;
        document.body.classList.add('overflow-hidden');
    },

    closeCertModal() {
        this.certModalOpen = false;
        document.body.classList.remove('overflow-hidden');
    },
    
    submitContact(e) {
        e.preventDefault();
        this.contactSubmitting = true;
        
        const formData = new FormData(e.target);
        
        fetch('{{ route('contact.submit') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            this.contactSubmitting = false;
            if (data.status === 'success') {
                this.contactSuccess = true;
                this.contactMessage = data.message;
                e.target.reset();
                setTimeout(() => { this.contactSuccess = false; }, 8000);
            }
        })
        .catch(err => {
            this.contactSubmitting = false;
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
}" x-init="initTypewriter()">

    <!-- HERO SECTION -->
    <section id="hero" class="relative pt-32 pb-20 md:pt-44 md:pb-32 overflow-hidden perspective-1000">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                
                <!-- Left Hero Text Content -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    
                    <!-- 3D Environment Indicator Badge -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-cyan-950/80 dark:bg-cyan-950/80 html:not(.dark):bg-cyan-100/90 border border-cyan-400/50 text-cyan-300 dark:text-cyan-300 html:not(.dark):text-cyan-800 text-xs font-mono tracking-wide shadow-xl shadow-cyan-500/25 backdrop-blur-md">
                        <i data-lucide="box" class="w-4 h-4 text-cyan-400 animate-spin" style="animation-duration: 8s;"></i>
                        <span class="font-bold uppercase tracking-wider">3D WEB PORTOFOLIO</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    </div>

                    <!-- Main Name Heading -->
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-white dark:text-white html:not(.dark):text-slate-900 leading-none">
                        Halo, Saya <br/>
                        <span class="text-gradient">{{ $profile['name'] }}</span>
                    </h1>

                    <!-- Typewriter Dynamic Role -->
                    <div class="h-9 flex items-center font-mono text-lg sm:text-2xl text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700">
                        <span class="text-cyan-400 font-bold mr-2">&gt;</span>
                        <span x-text="currentRole" class="text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-900 font-bold"></span>
                        <span class="w-2.5 h-7 bg-cyan-400 inline-block ml-1 animate-pulse"></span>
                    </div>

                    <!-- Summary Bio -->
                    <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 text-base sm:text-lg leading-relaxed max-w-2xl font-light">
                        {{ $profile['bio'] }}
                    </p>

                    <!-- CTA Action Buttons -->
                    <div class="pt-4 flex flex-wrap items-center gap-4">
                        <a href="#projects" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-cyan-500 via-indigo-500 to-violet-600 text-white font-extrabold text-sm shadow-2xl shadow-cyan-500/40 hover:shadow-cyan-500/60 hover:-translate-y-1 transition-all duration-300 flex items-center gap-3 group">
                            <i data-lucide="layers" class="w-5 h-5 group-hover:rotate-45 transition-transform"></i> Jelajahi Project
                        </a>
                        <a href="#contact" class="px-8 py-4 rounded-2xl glass-panel text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-800 font-bold text-sm hover:border-cyan-500/50 hover:-translate-y-1 transition-all duration-300 flex items-center gap-3">
                            <i data-lucide="mail" class="w-5 h-5 text-cyan-400"></i> Hubungi Saya
                        </a>
                    </div>

                    <!-- Direct GitHub Profile Badge -->
                    <div class="pt-4 flex items-center gap-4 text-xs font-mono">
                        <a href="https://github.com/MIKSU995/portofolio-" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-200 border border-slate-700/80 dark:border-slate-700/80 html:not(.dark):border-slate-300 text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800 hover:text-cyan-400 dark:hover:text-cyan-400 hover:border-cyan-500/50 transition-all duration-300 flex items-center gap-2.5 font-medium">
                            <svg class="w-4 h-4 fill-current text-cyan-400" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                            GitHub Repository
                        </a>
                        <a href="mailto:{{ $profile['email'] }}" class="px-4 py-2.5 rounded-xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-200 border border-slate-700/80 dark:border-slate-700/80 html:not(.dark):border-slate-300 text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800 hover:text-cyan-400 dark:hover:text-cyan-400 hover:border-cyan-500/50 transition-all duration-300 flex items-center gap-2.5 font-medium">
                            <i data-lucide="mail" class="w-4 h-4 text-amber-400"></i> {{ $profile['email'] }}
                        </a>
                    </div>
                </div>

                <!-- Right Hero Image Card (Exaggerated 3D Tilt Card) -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative group w-full max-w-md tilt-card rounded-3xl cursor-pointer"
                         @mousemove="handleTilt($event)" 
                         @mouseleave="resetTilt($event)">
                        
                        <!-- Glowing Neon Aura -->
                        <div class="absolute -inset-3 bg-gradient-to-r from-cyan-500 via-indigo-500 to-emerald-500 rounded-3xl blur-2xl opacity-60 group-hover:opacity-100 transition duration-500 animate-pulse-glow-3d"></div>
                        
                        <!-- 3D Spatial Frame -->
                        <div class="relative glass-panel rounded-3xl p-4 border-2 border-cyan-400/40 overflow-hidden shadow-2xl preserve-3d">
                            <div class="relative aspect-[3/4] rounded-2xl overflow-hidden bg-slate-950">
                                <img src="{{ $profile['profile_image'] }}" 
                                     alt="{{ $profile['name'] }}" 
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-[#030712] via-transparent to-transparent opacity-85"></div>

                                <!-- Floating 3D Badge Top -->
                                <div class="absolute top-4 right-4 glass-panel px-3.5 py-1.5 rounded-xl border border-cyan-400/40 flex items-center gap-2 backdrop-blur-md shadow-2xl translate-z-30">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-cyan-400"></i>
                                    <span class="text-[11px] font-mono font-bold text-slate-100">3D Interactive UI</span>
                                </div>

                                <!-- Floating 3D Badge Bottom -->
                                <div class="absolute bottom-4 left-4 right-4 glass-panel p-4 rounded-xl border border-cyan-400/40 backdrop-blur-md translate-z-30 shadow-2xl">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h3 class="text-sm font-extrabold text-white">{{ $profile['name'] }}</h3>
                                            <p class="text-[11px] text-cyan-400 font-mono">Seketaris Umum UKM LDK IKMI &bull; S1 Informatika</p>
                                        </div>
                                        <div class="w-9 h-9 rounded-xl bg-cyan-500/20 border border-cyan-500/40 flex items-center justify-center text-cyan-400 shadow-lg">
                                            <i data-lucide="box" class="w-5 h-5"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- STATS METRICS COUNTER SECTION -->
    <section class="py-12 border-y border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200 bg-[#060c1d]/95 dark:bg-[#060c1d]/95 html:not(.dark):bg-slate-100/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                @foreach($stats as $stat)
                <div class="p-6 rounded-2xl glass-panel border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 tilt-card cursor-pointer"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white dark:text-white html:not(.dark):text-slate-900 font-mono flex items-center justify-center gap-1">
                        <span class="text-gradient">{{ $stat['value'] }}</span>
                        <span class="text-cyan-400 text-2xl sm:text-3xl">{{ $stat['suffix'] }}</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-600 mt-2 font-medium">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-white border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 text-cyan-400 font-mono text-xs uppercase tracking-wider shadow-md">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i> Profil & Latar Belakang
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 tracking-tight">
                    Tentang <span class="text-gradient">Fahmi Hartanto</span>
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-cyan-500 to-indigo-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Bio Card -->
                <div class="lg:col-span-7 glass-panel rounded-3xl p-8 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 flex flex-col justify-between space-y-6 tilt-card cursor-pointer"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 flex items-center gap-2">
                            <i data-lucide="book-open" class="w-5 h-5 text-cyan-400"></i> Ekspertis & Visi Karir
                        </h3>
                        <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 leading-relaxed text-sm sm:text-base font-light">
                            Saya adalah Mahasiswa S1 Teknik Informatika yang berfokus pada penguasaan ekosistem pengembangan web modern, sistem informasi GIS real-time, dan arsitektur database relasional. Sebagai seorang Junior Web Developer, saya terbiasa membangun solusi web yang tidak hanya estetik namun juga andal secara teknis.
                        </p>
                        <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 leading-relaxed text-sm sm:text-base font-light">
                            Selain aktif dalam pengembangan software, saya memegang amanah kepemimpinan sebagai <strong class="text-cyan-400 font-semibold">Sekretaris Umum</strong> dan mantan <strong class="text-indigo-400 font-semibold">Wakil Kepala Divisi Syiar UKM LDK IKMI</strong>. Pengalaman ini menggembleng ketelitian administrasi, manajemen tim, dan komunikasi pemangku kepentingan.
                        </p>
                    </div>

                    <!-- Highlight Badges -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-4">
                        <div class="p-3.5 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200">
                            <i data-lucide="code-2" class="w-4 h-4 text-cyan-400 mb-1"></i>
                            <div class="text-xs font-bold text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800">Laravel & GIS</div>
                            <div class="text-[10px] text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 font-mono">Backend Engine</div>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200">
                            <i data-lucide="database" class="w-4 h-4 text-indigo-400 mb-1"></i>
                            <div class="text-xs font-bold text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800">Database Relational</div>
                            <div class="text-[10px] text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 font-mono">MySQL Optimization</div>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200">
                            <i data-lucide="users" class="w-4 h-4 text-emerald-400 mb-1"></i>
                            <div class="text-xs font-bold text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800">Leadership</div>
                            <div class="text-[10px] text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 font-mono">Seketaris Umum UKM LDK IKMI</div>
                        </div>
                    </div>
                </div>

                <!-- Personal Info Card -->
                <div class="lg:col-span-5 glass-panel rounded-3xl p-8 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 flex flex-col justify-between space-y-6 tilt-card cursor-pointer"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    <h3 class="text-xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 flex items-center gap-2">
                        <i data-lucide="sparkles" class="w-5 h-5 text-indigo-400"></i> Rincian Biodata
                    </h3>

                    <div class="space-y-4 text-sm">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200">
                            <span class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 flex items-center gap-2"><i data-lucide="user-check" class="w-4 h-4 text-cyan-400"></i> Nama Lengkap</span>
                            <span class="font-bold text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-900">Fahmi Hartanto</span>
                        </div>
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200">
                            <span class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 flex items-center gap-2"><i data-lucide="graduation-cap" class="w-4 h-4 text-indigo-400"></i> Pendidikan</span>
                            <span class="font-bold text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-900">S1 Teknik Informatika</span>
                        </div>
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200">
                            <span class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 flex items-center gap-2"><i data-lucide="award" class="w-4 h-4 text-violet-400"></i> Peran Organisasi</span>
                            <span class="font-bold text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-900">Sekretaris Umum LDK</span>
                        </div>
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200">
                            <span class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-emerald-400"></i> Lokasi Domisili</span>
                            <span class="font-bold text-slate-100 dark:text-slate-100 html:not(.dark):text-slate-900">{{ $profile['location'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-amber-400"></i> Email</span>
                            <span class="font-mono text-xs text-cyan-400 font-semibold">{{ $profile['email'] }}</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="#contact" class="w-full py-3.5 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 hover:bg-slate-800 text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800 border border-slate-700 dark:border-slate-700 html:not(.dark):border-slate-300 text-xs font-mono font-bold uppercase tracking-wider text-center flex items-center justify-center gap-2 transition-all">
                            <i data-lucide="message-square" class="w-4 h-4 text-cyan-400"></i> Hubungi Saya Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SKILLS SECTION -->
    <section id="skills" class="py-24 bg-[#060c1d]/90 dark:bg-[#060c1d]/90 html:not(.dark):bg-slate-100/70 border-t border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-white border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 text-indigo-400 font-mono text-xs uppercase tracking-wider shadow-md">
                    <i data-lucide="cpu" class="w-3.5 h-3.5"></i> Technical Competencies
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 tracking-tight">
                    Keahlian & <span class="text-gradient">Teknologi</span>
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-indigo-500 to-cyan-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($skills as $category => $items)
                <div class="glass-panel rounded-3xl p-6 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 space-y-6 tilt-card cursor-pointer"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-500/10 border border-indigo-500/30 flex items-center justify-center text-indigo-400 shadow-md">
                            @if($loop->index == 0)
                                <i data-lucide="server" class="w-5 h-5"></i>
                            @elseif($loop->index == 1)
                                <i data-lucide="layout" class="w-5 h-5"></i>
                            @else
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            @endif
                        </div>
                        <h3 class="font-bold text-base text-white dark:text-white html:not(.dark):text-slate-900">{{ $category }}</h3>
                    </div>

                    <div class="space-y-4">
                        @foreach($items as $skill)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 flex items-center gap-2">
                                    <i data-lucide="{{ $skill['icon'] }}" class="w-3.5 h-3.5 text-cyan-400"></i>
                                    {{ $skill['name'] }}
                                </span>
                                <span class="font-mono text-cyan-400 font-semibold">{{ $skill['level'] }}%</span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-950 dark:bg-slate-950 html:not(.dark):bg-slate-200 rounded-full overflow-hidden p-0.5 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300">
                                <div class="h-full bg-gradient-to-r from-cyan-500 via-indigo-500 to-emerald-400 rounded-full transition-all duration-1000" style="width: {{ $skill['level'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- EXPERIENCE & LEADERSHIP SECTION -->
    <section id="experience" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-white border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 text-violet-400 font-mono text-xs uppercase tracking-wider shadow-md">
                    <i data-lucide="briefcase" class="w-3.5 h-3.5"></i> Track Record & Kepemimpinan
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 tracking-tight">
                    Pengalaman & <span class="text-gradient">Organisasi</span>
                </h2>
                <p class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-600 text-sm max-w-xl mx-auto">
                    Kombinasi pengalaman kepemimpinan organisasi, manajemen administrasi strategis, dan rekam jejak pengembangan software.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-violet-500 to-indigo-500 mx-auto rounded-full"></div>
            </div>

            <!-- Experience Vertical Timeline -->
            <div class="relative max-w-4xl mx-auto">
                <!-- Center Glowing Timeline Line -->
                <div class="hidden md:block absolute left-1/2 top-4 bottom-4 w-1 -translate-x-1/2 bg-gradient-to-b from-cyan-500 via-indigo-500 to-violet-600 rounded-full opacity-40"></div>

                <div class="space-y-10">
                    @foreach($experiences as $index => $exp)
                    <div class="relative flex flex-col md:flex-row items-center justify-between group">
                        
                        <!-- Timeline Node Circle -->
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-10 h-10 rounded-2xl bg-slate-950 border-2 border-indigo-400/60 shadow-xl shadow-indigo-500/30 items-center justify-center text-cyan-400 z-10 group-hover:scale-125 transition-transform duration-300">
                            @if($index == 0)
                                <i data-lucide="crown" class="w-5 h-5 text-amber-400"></i>
                            @elseif($index == 1)
                                <i data-lucide="megaphone" class="w-5 h-5 text-indigo-400"></i>
                            @else
                                <i data-lucide="code-2" class="w-5 h-5 text-emerald-400"></i>
                            @endif
                        </div>

                        <!-- Card Left or Right Slicing -->
                        <div class="w-full md:w-[calc(50%-2.5rem)] @if($index % 2 == 0) md:mr-auto @else md:ml-auto @endif">
                            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 space-y-4 tilt-card cursor-pointer group-hover:border-cyan-500/40 transition-all duration-300"
                                 @mousemove="handleTilt($event)" 
                                 @mouseleave="resetTilt($event)">
                                
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="px-3 py-1 rounded-full bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-200 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 text-[11px] font-mono font-semibold text-cyan-400 dark:text-cyan-400 html:not(.dark):text-cyan-700">
                                        {{ $exp['period'] }}
                                    </span>
                                    <span class="px-3 py-1 rounded-full bg-indigo-950/60 dark:bg-indigo-950/60 html:not(.dark):bg-indigo-100 border border-indigo-500/30 text-[11px] font-mono text-indigo-300 dark:text-indigo-300 html:not(.dark):text-indigo-800">
                                        {{ $exp['type'] }}
                                    </span>
                                </div>

                                <div>
                                    <h3 class="text-xl font-extrabold text-white dark:text-white html:not(.dark):text-slate-900 group-hover:text-cyan-400 transition-colors">
                                        {{ $exp['role'] }}
                                    </h3>
                                    <div class="text-sm font-semibold text-indigo-400 dark:text-indigo-400 html:not(.dark):text-indigo-600 font-mono mt-0.5">
                                        {{ $exp['organization'] }}
                                    </div>
                                </div>

                                <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 text-xs sm:text-sm leading-relaxed font-light">
                                    {{ $exp['description'] }}
                                </p>

                                <div class="pt-2 border-t border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200 space-y-2">
                                    <h4 class="text-[11px] font-mono font-semibold text-slate-400 uppercase tracking-wider">Highlight Pencapaian:</h4>
                                    <ul class="space-y-1.5">
                                        @foreach($exp['highlights'] as $highlight)
                                        <li class="flex items-start gap-2 text-xs text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-400 shrink-0 mt-0.5"></i>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED PROJECTS SECTION (ALL 3 PROJECTS DISPLAYED IN 3D CARDS) -->
    <section id="projects" class="py-24 bg-[#060c1d]/95 dark:bg-[#060c1d]/95 html:not(.dark):bg-slate-100/70 border-t border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-white border border-cyan-500/40 text-emerald-400 font-mono text-xs font-bold uppercase tracking-wider shadow-lg">
                    <i data-lucide="layers" class="w-4 h-4 text-emerald-400"></i> 3 Major Featured Projects
                </div>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white dark:text-white html:not(.dark):text-slate-900 tracking-tight">
                    Project Utama & <span class="text-gradient-emerald">Aplikasi Web</span>
                </h2>
                <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 text-sm sm:text-base max-w-2xl mx-auto font-light">
                    Koleksi 3 aplikasi web unggulan yang dibangun menggunakan Laravel, pemetaan GIS real-time, arsitektur database relasional MySQL, dan integrasi API.
                </p>
                <div class="w-24 h-1.5 bg-gradient-to-r from-emerald-500 via-cyan-500 to-indigo-500 mx-auto rounded-full"></div>
            </div>

            <!-- Interactive Category Filter Pills -->
            <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
                <button @click="projectFilter = 'all'" 
                        :class="projectFilter === 'all' ? 'bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-extrabold shadow-lg shadow-cyan-500/30 scale-105' : 'glass-panel text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 hover:text-cyan-400'"
                        class="px-5 py-2.5 rounded-2xl text-xs font-mono font-bold transition-all duration-300 flex items-center gap-2">
                    <i data-lucide="grid" class="w-4 h-4 text-cyan-400"></i> Semua Proyek (3)
                </button>
                <button @click="projectFilter = 'gis'" 
                        :class="projectFilter === 'gis' ? 'bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-extrabold shadow-lg shadow-cyan-500/30 scale-105' : 'glass-panel text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 hover:text-cyan-400'"
                        class="px-5 py-2.5 rounded-2xl text-xs font-mono font-bold transition-all duration-300 flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-emerald-400"></i> GIS & AI Logistics
                </button>
                <button @click="projectFilter = 'laravel'" 
                        :class="projectFilter === 'laravel' ? 'bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-extrabold shadow-lg shadow-cyan-500/30 scale-105' : 'glass-panel text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 hover:text-cyan-400'"
                        class="px-5 py-2.5 rounded-2xl text-xs font-mono font-bold transition-all duration-300 flex items-center gap-2">
                    <i data-lucide="film" class="w-4 h-4 text-indigo-400"></i> Flixora (Laravel 10)
                </button>
                <button @click="projectFilter = 'edu'" 
                        :class="projectFilter === 'edu' ? 'bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-extrabold shadow-lg shadow-cyan-500/30 scale-105' : 'glass-panel text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 hover:text-cyan-400'"
                        class="px-5 py-2.5 rounded-2xl text-xs font-mono font-bold transition-all duration-300 flex items-center gap-2">
                    <i data-lucide="globe" class="w-4 h-4 text-amber-400"></i> Palestine Knowledge Hub
                </button>
            </div>

            <!-- Project Cards Grid (3 Projects) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                @foreach($projects as $index => $project)
                <div x-show="projectFilter === 'all' || 
                            (projectFilter === 'gis' && '{{ $project['id'] }}' === 'disaster-response-gis') || 
                            (projectFilter === 'laravel' && '{{ $project['id'] }}' === 'bukan-cuma-nonton') || 
                            (projectFilter === 'edu' && '{{ $project['id'] }}' === 'palestine-hub')"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="glass-panel rounded-3xl border-2 border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 overflow-hidden tilt-card flex flex-col justify-between group cursor-pointer @if($index == 0) border-cyan-400/50 shadow-2xl shadow-cyan-500/20 @endif"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    
                    <div>
                        <!-- Image Showcase -->
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-950 border-b border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200">
                            <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover object-top group-hover:scale-108 transition-transform duration-700">

                            <!-- Category Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full bg-slate-950/90 backdrop-blur-md border border-slate-700 text-cyan-400 font-mono text-[10px] font-bold uppercase tracking-wider shadow-lg">
                                    {{ $project['category'] }}
                                </span>
                            </div>

                            @if($index == 0)
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full bg-emerald-950/90 backdrop-blur-md border border-emerald-500/60 text-emerald-300 font-mono text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-lg">
                                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-emerald-400"></i> Project Terbaru (GIS)
                                </span>
                            </div>
                            @endif
                        </div>

                        <!-- Details Section -->
                        <div class="p-6 space-y-4">
                            <h3 class="text-xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 group-hover:text-cyan-400 transition-colors leading-snug">
                                {{ $project['title'] }}
                            </h3>
                            <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 text-sm leading-relaxed line-clamp-4 font-light">
                                {{ $project['description'] }}
                            </p>

                            <!-- Tech Stack Pills -->
                            <div class="flex flex-wrap gap-1.5 pt-2">
                                @foreach($project['tech'] as $tech)
                                <span class="px-2.5 py-1 rounded-lg bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-200 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 text-[11px] font-mono font-medium text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700">
                                    {{ $tech }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="p-6 pt-0">
                        <button @click="openModal({{ json_encode($project) }})" 
                                type="button"
                                class="w-full py-3.5 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 hover:bg-gradient-to-r hover:from-cyan-500 hover:to-indigo-600 hover:text-white text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 font-bold text-xs tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-300 shadow-md">
                            <i data-lucide="external-link" class="w-4 h-4"></i> Detail Project 3D
                        </button>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PROJECT DETAIL MODAL -->
    <div x-show="modalOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 backdrop-blur-2xl bg-black/85">
        
        <div @click.away="closeModal()" 
             class="glass-panel max-w-3xl w-full rounded-3xl border border-slate-700 shadow-2xl overflow-hidden max-h-[92vh] flex flex-col justify-between">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-800 flex items-center justify-between bg-slate-950/70">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-cyan-500/20 border border-cyan-500/40 flex items-center justify-center text-cyan-400">
                        <i data-lucide="folder" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 x-text="selectedProject?.title" class="font-extrabold text-base sm:text-lg text-white leading-tight"></h3>
                        <span x-text="selectedProject?.category_label" class="text-xs font-mono text-cyan-400"></span>
                    </div>
                </div>
                <button @click="closeModal()" type="button" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 space-y-6 overflow-y-auto">
                <template x-if="selectedProject?.image">
                    <img :src="selectedProject?.image" :alt="selectedProject?.title" class="w-full aspect-video rounded-2xl object-cover object-top border border-slate-800 shadow-xl">
                </template>

                <div class="space-y-2">
                    <h4 class="text-xs font-mono font-semibold text-cyan-400 uppercase tracking-wider">Deskripsi Lengkap System</h4>
                    <p x-text="selectedProject?.long_description" class="text-slate-300 text-sm leading-relaxed font-light"></p>
                </div>

                <div class="space-y-2">
                    <h4 class="text-xs font-mono font-semibold text-cyan-400 uppercase tracking-wider">Teknologi & Framework Digunakan</h4>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="t in selectedProject?.tech">
                            <span x-text="t" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 font-mono text-xs text-slate-200"></span>
                        </template>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-900/90 border border-slate-800 flex items-center gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                    <span x-text="selectedProject?.metrics" class="text-xs font-mono text-slate-300"></span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 border-t border-slate-800 bg-slate-950/70 flex items-center justify-between gap-3">
                <template x-if="selectedProject?.github_url">
                    <a :href="selectedProject?.github_url" target="_blank" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-cyan-400 border border-slate-700 font-mono text-xs font-semibold flex items-center gap-2 transition-colors">
                        <svg class="w-4 h-4 fill-current text-cyan-400" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                        Lihat Code Repository
                    </a>
                </template>
                <button @click="closeModal()" type="button" class="px-6 py-2.5 rounded-xl bg-slate-900 text-slate-300 hover:text-white text-xs font-mono font-semibold">
                    Tutup Modal
                </button>
            </div>
        </div>
    </div>

    <!-- CERTIFICATES SECTION (CONSOLIDATED BY CATEGORY) -->
    <section id="certificates" class="py-24 relative border-t border-slate-800/80 dark:border-slate-800/80 html:not(.dark):border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-white border border-amber-500/40 text-amber-400 font-mono text-xs font-bold uppercase tracking-wider shadow-lg">
                    <i data-lucide="award" class="w-4 h-4 text-amber-400"></i> {{ count($certificates) }} Sertifikat Terverifikasi
                </div>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white dark:text-white html:not(.dark):text-slate-900 tracking-tight">
                    Sertifikat & <span class="text-gradient">Penghargaan</span>
                </h2>
                <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 text-sm sm:text-base max-w-2xl mx-auto font-light">
                    Kumpulan sertifikat pelatihan, organisasi, seminar nasional, dan kompetisi akademik yang dikelompokkan berdasarkan kategori.
                </p>
                <div class="w-24 h-1.5 bg-gradient-to-r from-amber-500 via-cyan-500 to-indigo-500 mx-auto rounded-full"></div>
            </div>

            <!-- Interactive Category Filter Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
                @foreach($certificateCategories as $key => $cat)
                @php
                    $count = $key === 'all' ? count($certificates) : collect($certificates)->where('category', $key)->count();
                @endphp
                <button @click="certificateFilter = '{{ $key }}'"
                        type="button"
                        :class="certificateFilter === '{{ $key }}' ? 'bg-gradient-to-r from-amber-500 via-cyan-500 to-indigo-600 text-white font-extrabold shadow-lg shadow-cyan-500/30 scale-105' : 'glass-panel text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 hover:text-cyan-400'"
                        class="px-5 py-2.5 rounded-2xl text-xs font-mono font-bold transition-all duration-300 flex items-center gap-2">
                    <i data-lucide="{{ $cat['icon'] }}" class="w-4 h-4"></i>
                    <span>{{ $cat['label'] }} ({{ $count }})</span>
                </button>
                @endforeach
            </div>

            <!-- Certificates Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                @foreach($certificates as $cert)
                <div x-show="certificateFilter === 'all' || certificateFilter === '{{ $cert['category'] }}'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="glass-panel rounded-3xl border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 overflow-hidden tilt-card flex flex-col justify-between group cursor-pointer"
                     @mousemove="handleTilt($event)"
                     @mouseleave="resetTilt($event)"
                     @click="openCertModal({{ json_encode($cert) }})">

                    <div>
                        <!-- Certificate Preview Thumbnail -->
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-950 border-b border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200">
                            @if($cert['is_pdf'])
                                <iframe src="{{ $cert['file_url'] }}#toolbar=0&navpanes=0&scrollbar=0&view=FitH"
                                        title="{{ $cert['title'] }}"
                                        class="w-full h-full pointer-events-none bg-white"
                                        loading="lazy"></iframe>
                            @else
                                <img src="{{ $cert['file_url'] }}"
                                     alt="{{ $cert['title'] }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                            @endif

                            <!-- Category Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 rounded-full bg-slate-950/90 backdrop-blur-md border border-slate-700 text-cyan-400 font-mono text-[10px] font-bold uppercase tracking-wider shadow-lg">
                                    {{ $cert['category_label'] }}
                                </span>
                            </div>

                            <!-- Format / Date Badge -->
                            <div class="absolute top-3 right-3">
                                <span class="px-2.5 py-1 rounded-full bg-slate-950/90 backdrop-blur-md border border-slate-700 text-amber-300 font-mono text-[10px] font-bold uppercase shadow-lg">
                                    {{ $cert['is_pdf'] ? 'PDF' : 'IMG' }}
                                </span>
                            </div>
                        </div>

                        <!-- Certificate Info -->
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between gap-2 text-[11px] font-mono text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500">
                                <span class="flex items-center gap-1.5">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-cyan-400"></i> {{ $cert['date'] }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-semibold">
                                    {{ $cert['role'] }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-white dark:text-white html:not(.dark):text-slate-900 group-hover:text-cyan-400 transition-colors leading-snug">
                                {{ $cert['title'] }}
                            </h3>

                            <p class="text-xs font-mono text-indigo-300 dark:text-indigo-300 html:not(.dark):text-indigo-600 flex items-start gap-1.5">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 shrink-0 mt-0.5"></i>
                                <span>{{ $cert['issuer'] }}</span>
                            </p>

                            <p class="text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-600 text-xs leading-relaxed line-clamp-3 font-light">
                                {{ $cert['description'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Card Action -->
                    <div class="p-6 pt-0">
                        <button type="button"
                                class="w-full py-3 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 group-hover:bg-gradient-to-r group-hover:from-amber-500 group-hover:to-cyan-600 group-hover:text-white text-slate-200 dark:text-slate-200 html:not(.dark):text-slate-800 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 font-bold text-xs tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-300 shadow-md">
                            <i data-lucide="eye" class="w-4 h-4"></i> Lihat Sertifikat
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CERTIFICATE PREVIEW MODAL -->
    <div x-show="certModalOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 backdrop-blur-2xl bg-black/85">

        <div @click.away="closeCertModal()"
             class="glass-panel max-w-4xl w-full rounded-3xl border border-slate-700 shadow-2xl overflow-hidden max-h-[92vh] flex flex-col justify-between">

            <!-- Modal Header -->
            <div class="p-5 sm:p-6 border-b border-slate-800 flex items-center justify-between bg-slate-950/70 gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/40 flex items-center justify-center text-amber-400 shrink-0">
                        <i data-lucide="award" class="w-5 h-5"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 x-text="selectedCertificate?.title" class="font-extrabold text-base sm:text-lg text-white leading-tight truncate"></h3>
                        <span x-text="selectedCertificate?.category_label" class="text-xs font-mono text-cyan-400"></span>
                    </div>
                </div>
                <button @click="closeCertModal()" type="button" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors shrink-0">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-5 sm:p-6 space-y-5 overflow-y-auto">
                <template x-if="selectedCertificate && !selectedCertificate.is_pdf">
                    <img :src="selectedCertificate.file_url"
                         :alt="selectedCertificate.title"
                         class="w-full max-h-[60vh] object-contain rounded-2xl border border-slate-800 bg-slate-950 shadow-xl">
                </template>
                <template x-if="selectedCertificate && selectedCertificate.is_pdf">
                    <iframe :src="selectedCertificate.file_url"
                            :title="selectedCertificate.title"
                            class="w-full h-[60vh] rounded-2xl border border-slate-800 bg-white shadow-xl"></iframe>
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs font-mono">
                    <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-800">
                        <div class="text-slate-400 uppercase text-[10px]">Penyelenggara</div>
                        <div x-text="selectedCertificate?.issuer" class="text-slate-100 font-semibold mt-1"></div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-800">
                        <div class="text-slate-400 uppercase text-[10px]">Tanggal & Peran</div>
                        <div class="text-slate-100 font-semibold mt-1">
                            <span x-text="selectedCertificate?.date"></span> • <span x-text="selectedCertificate?.role" class="text-emerald-400"></span>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-slate-800">
                        <div class="text-slate-400 uppercase text-[10px]">Nomor Sertifikat</div>
                        <div x-text="selectedCertificate?.certificate_no" class="text-cyan-300 font-semibold mt-1 break-all"></div>
                    </div>
                </div>

                <p x-text="selectedCertificate?.description" class="text-slate-300 text-sm leading-relaxed font-light"></p>
            </div>

            <!-- Modal Footer -->
            <div class="p-5 sm:p-6 border-t border-slate-800 bg-slate-950/70 flex items-center justify-between gap-3">
                <a :href="selectedCertificate?.file_url"
                   target="_blank"
                   class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-cyan-400 border border-slate-700 font-mono text-xs font-semibold flex items-center gap-2 transition-colors">
                    <i data-lucide="external-link" class="w-4 h-4"></i> Buka File Asli
                </a>
                <button @click="closeCertModal()" type="button" class="px-6 py-2.5 rounded-xl bg-slate-900 text-slate-300 hover:text-white text-xs font-mono font-semibold">
                    Tutup Modal
                </button>
            </div>
        </div>
    </div>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-white border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 text-amber-400 font-mono text-xs uppercase tracking-wider shadow-md">
                    <i data-lucide="mail" class="w-3.5 h-3.5"></i> Get In Touch
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 tracking-tight">
                    Hubungi <span class="text-gradient">Fahmi Hartanto</span>
                </h2>
                <p class="text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-600 text-sm max-w-xl mx-auto">
                    Tertarik berkolaborasi, diskusi proyek GIS/Laravel, atau penawaran posisi Junior Developer? Silakan kirim pesan Anda melalui formulir di bawah ini.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-amber-500 to-cyan-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 glass-panel rounded-3xl p-8 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 space-y-6 tilt-card cursor-pointer"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    <h3 class="text-xl font-bold text-white dark:text-white html:not(.dark):text-slate-900 flex items-center gap-2">
                        <i data-lucide="message-square" class="w-5 h-5 text-cyan-400"></i> Kontak Langsung
                    </h3>

                    <div class="space-y-4">
                        <a href="mailto:{{ $profile['email'] }}" class="p-4 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 hover:border-cyan-500/40 flex items-center gap-4 transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 group-hover:scale-110 transition-transform">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-[11px] font-mono text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 uppercase">Email Resmi</div>
                                <div class="text-sm font-bold text-white dark:text-white html:not(.dark):text-slate-900 group-hover:text-cyan-400 transition-colors">{{ $profile['email'] }}</div>
                            </div>
                        </a>

                        <a href="{{ $profile['whatsapp'] }}" target="_blank" class="p-4 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 hover:border-emerald-500/40 flex items-center gap-4 transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                                <i data-lucide="message-circle" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-[11px] font-mono text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 uppercase">WhatsApp Chat</div>
                                <div class="text-sm font-bold text-white dark:text-white html:not(.dark):text-slate-900 group-hover:text-emerald-400 transition-colors">{{ $profile['phone'] }}</div>
                            </div>
                        </a>

                        <!-- GitHub Contact Box with SVG Logo -->
                        <a href="https://github.com/MIKSU995/portofolio-" target="_blank" class="p-4 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 hover:border-cyan-500/40 flex items-center gap-4 transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-slate-800 dark:bg-slate-800 html:not(.dark):bg-slate-200 border border-slate-700 flex items-center justify-center text-cyan-400 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 fill-current text-cyan-400" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-[11px] font-mono text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 uppercase">GitHub Profile</div>
                                <div class="text-sm font-bold text-white dark:text-white html:not(.dark):text-slate-900 group-hover:text-cyan-400 transition-colors">MIKSU995/portofolio-</div>
                            </div>
                        </a>

                        <div class="p-4 rounded-2xl bg-slate-900/90 dark:bg-slate-900/90 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-violet-500/10 border border-violet-500/30 flex items-center justify-center text-violet-400">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-[11px] font-mono text-slate-400 dark:text-slate-400 html:not(.dark):text-slate-500 uppercase">Lokasi Domisili</div>
                                <div class="text-sm font-bold text-white dark:text-white html:not(.dark):text-slate-900">{{ $profile['location'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AJAX Contact Form -->
                <div class="lg:col-span-7 glass-panel rounded-3xl p-8 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-200 tilt-card cursor-pointer"
                     @mousemove="handleTilt($event)" 
                     @mouseleave="resetTilt($event)">
                    <form @submit="submitContact($event)" class="space-y-5">
                        
                        <div x-show="contactSuccess" 
                             x-transition 
                             class="p-4 rounded-2xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-300 text-sm flex items-center gap-3">
                            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0"></i>
                            <span x-text="contactMessage"></span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-xs font-mono text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 uppercase tracking-wider">Nama Anda</label>
                                <input type="text" name="name" required placeholder="Masukkan nama..." class="w-full px-4 py-3.5 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 text-white dark:text-white html:not(.dark):text-slate-900 placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-mono text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 uppercase tracking-wider">Email Anda</label>
                                <input type="email" name="email" required placeholder="name@example.com" class="w-full px-4 py-3.5 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 text-white dark:text-white html:not(.dark):text-slate-900 placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-mono text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 uppercase tracking-wider">Subjek / Topik</label>
                            <input type="text" name="subject" required placeholder="Topik diskusi atau penawaran..." class="w-full px-4 py-3.5 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 text-white dark:text-white html:not(.dark):text-slate-900 placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm">
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-mono text-slate-300 dark:text-slate-300 html:not(.dark):text-slate-700 uppercase tracking-wider">Pesan</label>
                            <textarea name="message" rows="4" required placeholder="Tuliskan detail pesan Anda..." class="w-full px-4 py-3.5 rounded-2xl bg-slate-900 dark:bg-slate-900 html:not(.dark):bg-slate-100 border border-slate-800 dark:border-slate-800 html:not(.dark):border-slate-300 text-white dark:text-white html:not(.dark):text-slate-900 placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm resize-none"></textarea>
                        </div>

                        <button type="submit" 
                                :disabled="contactSubmitting"
                                class="w-full py-4 rounded-2xl bg-gradient-to-r from-cyan-500 via-indigo-500 to-violet-600 text-white font-bold text-sm tracking-wider uppercase shadow-xl shadow-cyan-500/25 hover:shadow-cyan-500/40 hover:scale-[1.01] transition-all duration-300 flex items-center justify-center gap-2">
                            <span x-show="!contactSubmitting" class="flex items-center gap-2">
                                <i data-lucide="send" class="w-4 h-4"></i> Kirim Pesan Now
                            </span>
                            <span x-show="contactSubmitting" class="flex items-center gap-2">
                                <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Memproses...
                            </span>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
