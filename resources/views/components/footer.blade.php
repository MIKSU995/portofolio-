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
                    <a href="https://github.com" target="_blank" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-400 hover:text-cyan-400 hover:border-cyan-500/40 transition-all duration-300">
                        <i data-lucide="github" class="w-4 h-4"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-400 hover:text-cyan-400 hover:border-cyan-500/40 transition-all duration-300">
                        <i data-lucide="linkedin" class="w-4 h-4"></i>
                    </a>
                    <a href="mailto:fahmihartanto@gmail.com" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-400 hover:text-cyan-400 hover:border-cyan-500/40 transition-all duration-300">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                    <a href="https://wa.me/6285283905537" target="_blank" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:border-emerald-500/40 transition-all duration-300">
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
