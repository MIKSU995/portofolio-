<footer class="relative z-10 bg-[#060910] border-t border-slate-800/80 pt-16 pb-12 mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800/60">
            <!-- Col 1: Brand Info -->
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-cyan-500 to-indigo-600 p-[1px] shadow-lg shadow-cyan-500/20">
                        <div class="w-full h-full bg-[#080c14] rounded-[11px] flex items-center justify-center font-mono font-bold text-cyan-400 text-xs">
                            FH
                        </div>
                    </div>
                    <span class="font-bold text-lg text-slate-100 tracking-tight">Fahmi Hartanto</span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                    Mahasiswa S1 Teknik Informatika & Junior Web Developer. Berdomisili di Bekasi Utara, Indonesia.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <!-- Bright GitHub SVG Logo -->
                    <a href="https://github.com/MIKSU995/portofolio-" target="_blank" title="GitHub Repository" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-200 hover:text-cyan-400 hover:border-cyan-500/40 transition-all duration-300 group">
                        <svg class="w-4 h-4 fill-slate-200 group-hover:fill-cyan-400 transition-colors" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                    </a>
                    <a href="mailto:fahmihartanto@gmail.com" title="Send Email" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-200 hover:text-cyan-400 hover:border-cyan-500/40 transition-all duration-300">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                    <a href="https://wa.me/6285283905537" target="_blank" title="WhatsApp Chat" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-200 hover:text-emerald-400 hover:border-emerald-500/40 transition-all duration-300">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div>
                <h4 class="text-xs font-mono font-semibold text-cyan-400 uppercase tracking-wider mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><a href="#about" class="hover:text-cyan-400 transition-colors">Tentang Saya</a></li>
                    <li><a href="#skills" class="hover:text-cyan-400 transition-colors">Keahlian & Skills</a></li>
                    <li><a href="#experience" class="hover:text-cyan-400 transition-colors">Pengalaman</a></li>
                    <li><a href="#projects" class="hover:text-cyan-400 transition-colors">Portofolio Project</a></li>
                    <li><a href="#contact" class="hover:text-cyan-400 transition-colors">Hubungi Saya</a></li>
                </ul>
            </div>

            <!-- Col 3: Tech Stack & Contact -->
            <div>
                <h4 class="text-xs font-mono font-semibold text-cyan-400 uppercase tracking-wider mb-4">Kontak Utama</h4>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li class="flex items-center gap-2"><i data-lucide="mail" class="w-3.5 h-3.5 text-cyan-400"></i> fahmihartanto@gmail.com</li>
                    <li class="flex items-center gap-2"><i data-lucide="phone" class="w-3.5 h-3.5 text-emerald-400"></i> 085283905537</li>
                    <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-400"></i> Bekasi Utara, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} Fahmi Hartanto. Built with Laravel & Tailwind CSS.</p>
            <a href="#hero" class="flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors group">
                Kembali ke Atas <i data-lucide="arrow-up" class="w-3.5 h-3.5 group-hover:-translate-y-1 transition-transform"></i>
            </a>
        </div>
    </div>
</footer>
