<nav x-data="{ mobileOpen: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="{ 'glass-nav py-3 shadow-xl': scrolled, 'bg-transparent py-5': !scrolled }"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="#hero" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-indigo-600 p-[1px] shadow-lg shadow-cyan-500/20 group-hover:scale-105 transition-transform duration-300">
                    <div class="w-full h-full bg-[#080c14] rounded-[11px] flex items-center justify-center font-mono font-bold text-cyan-400 text-sm">
                        FH
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-slate-100 tracking-tight group-hover:text-cyan-400 transition-colors">
                        Fahmi Hartanto
                    </span>
                    <span class="text-[11px] font-mono text-slate-400 tracking-wider uppercase">
                        Web Developer
                    </span>
                </div>
            </a>

            <!-- Desktop Nav Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#about" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors flex items-center gap-1.5">
                    <i data-lucide="user" class="w-4 h-4 text-cyan-400"></i> Tentang
                </a>
                <a href="#skills" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors flex items-center gap-1.5">
                    <i data-lucide="code" class="w-4 h-4 text-indigo-400"></i> Keahlian
                </a>
                <a href="#experience" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors flex items-center gap-1.5">
                    <i data-lucide="briefcase" class="w-4 h-4 text-violet-400"></i> Pengalaman
                </a>
                <a href="#projects" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors flex items-center gap-1.5">
                    <i data-lucide="folder-git-2" class="w-4 h-4 text-emerald-400"></i> Project
                </a>
                <a href="#contact" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors flex items-center gap-1.5">
                    <i data-lucide="mail" class="w-4 h-4 text-amber-400"></i> Kontak
                </a>
            </div>

            <!-- Action Button -->
            <div class="hidden md:flex items-center gap-4">
                <a href="#contact" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-semibold text-xs tracking-wider uppercase shadow-lg shadow-cyan-500/25 hover:shadow-cyan-500/40 hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i> Hubungi Saya
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <button @click="mobileOpen = !mobileOpen" type="button" class="md:hidden p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/60 focus:outline-none">
                <i x-show="!mobileOpen" data-lucide="menu" class="w-6 h-6"></i>
                <i x-show="mobileOpen" data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden glass-panel mt-3 mx-4 rounded-2xl p-6 border border-slate-800 shadow-2xl">
        <div class="flex flex-col gap-4">
            <a href="#about" @click="mobileOpen = false" class="flex items-center gap-3 text-slate-200 hover:text-cyan-400 font-medium text-sm py-2">
                <i data-lucide="user" class="w-4 h-4 text-cyan-400"></i> Tentang
            </a>
            <a href="#skills" @click="mobileOpen = false" class="flex items-center gap-3 text-slate-200 hover:text-cyan-400 font-medium text-sm py-2">
                <i data-lucide="code" class="w-4 h-4 text-indigo-400"></i> Keahlian
            </a>
            <a href="#experience" @click="mobileOpen = false" class="flex items-center gap-3 text-slate-200 hover:text-cyan-400 font-medium text-sm py-2">
                <i data-lucide="briefcase" class="w-4 h-4 text-violet-400"></i> Pengalaman
            </a>
            <a href="#projects" @click="mobileOpen = false" class="flex items-center gap-3 text-slate-200 hover:text-cyan-400 font-medium text-sm py-2">
                <i data-lucide="folder-git-2" class="w-4 h-4 text-emerald-400"></i> Project
            </a>
            <a href="#contact" @click="mobileOpen = false" class="flex items-center gap-3 text-slate-200 hover:text-cyan-400 font-medium text-sm py-2">
                <i data-lucide="mail" class="w-4 h-4 text-amber-400"></i> Kontak
            </a>
            <div class="pt-4 border-t border-slate-800/80 flex flex-col gap-3">
                <a href="#contact" @click="mobileOpen = false" class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 text-white font-semibold text-center text-xs tracking-wider uppercase shadow-lg shadow-cyan-500/25 flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i> Hubungi Saya
                </a>
            </div>
        </div>
    </div>
</nav>
