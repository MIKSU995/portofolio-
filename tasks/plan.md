# Implementation Plan: Development & Polish of Fahmi Hartanto's Portfolio Website

## Overview
Proyek ini bertujuan untuk mengembangkan dan menyempurnakan website portofolio interaktif 3D milik **Fahmi Hartanto** (Mahasiswa S1 Teknik Informatika & Junior Web Developer) yang dibangun menggunakan Laravel 10, Blade Components, Tailwind CSS v4 / CDN, Alpine.js, dan Three.js. 

## Architecture Decisions
- **Blade Component Slicing**: Mempertahankan arsitektur modular Blade (`layouts.app`, `components.navbar`, `components.footer`, dan `portfolio.index`).
- **Alpine.js Dynamic State**: Menggunakan Alpine.js untuk state manajemen filter proyek, modal 3D tilt, typewriter effect, mode terang/gelap, dan submit kontak via AJAX.
- **Experience Timeline Section**: Menambahkan section Pengalaman Organisasi & Kerja (`#experience`) yang sebelumnya dipassing dari controller namun belum dirender di Blade.
- **Project Category Filter**: Mengimplementasikan filter kategori interaktif (Semua, GIS / AI, Laravel, Portal Edukasi) di section `#projects`.

## Task List

### Phase 1: Core Layout & Missing Experience Timeline Section
- [ ] **Task 1**: Implementasi Section Pengalaman (`#experience`) di `portfolio/index.blade.php` dengan desain Timeline 3D Glassmorphism.
- [ ] **Task 2**: Penyesuaian Navigasi & Anchor Links di `navbar.blade.php` & `footer.blade.php` agar pas menuju `#experience`.

### Phase 2: Interactive Features & UI Upgrades
- [ ] **Task 3**: Tambahkan Filter Kategori Proyek Interaktif (Alpine.js) di Section Proyek (`#projects`).
- [ ] **Task 4**: Sempurnakan Modal Detail Proyek 3D & Tombol Download CV / GitHub Quick Link.

### Phase 3: Visual Polish & Runtime Verification
- [ ] **Task 5**: Audit Aksesibilitas (WCAG) & Dark/Light Mode Visual Polish (Glassmorphism + Three.js background).
- [ ] **Task 6**: Uji Coba Runtime Verification & Penanganan Error Handling pada Form Kontak.

## Risks & Mitigations
| Risk | Impact | Mitigation |
|------|--------|------------|
| Tampilan Light Mode memiliki kontras kurang jelas pada teks terang | Medium | Gunakan class `html:not(.dark)` Tailwind secara presisi untuk warna slate-900 / slate-800. |
| Inisialisasi Lucide icons hilang setelah filter Alpine.js merender ulang item | Low | Panggil `lucide.createIcons()` saat event Alpine di-trigger. |
