<x-layouts.public title="Beranda">
    <!-- Hero Section Foundation -->
    <section class="relative bg-gradient-to-b from-brand-50/60 via-white to-slate-50 py-16 sm:py-24 border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex">
                        <x-badge color="accent" dot>Sistem Manajemen Konten Institusi Pendidikan</x-badge>
                    </div>
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight">
                        Platform Digital Terpadu untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-700 via-brand-600 to-brand-500">Masa Depan Pendidikan</span>
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        EduVista CMS menghadirkan ekosistem portal modern, responsif, dan mudah dikelola untuk yayasan, sekolah, madrasah, dan lembaga pelatihan.
                    </p>
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-2">
                        <x-button href="{{ url('/admissions') }}" variant="accent" size="lg">
                            <span>Portal Pendaftaran (PMB)</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </x-button>
                        <x-button href="{{ url('/about') }}" variant="outline" size="lg">
                            <span>Jelajahi Profil</span>
                        </x-button>
                    </div>
                </div>

                <!-- Hero Interactive Visual Card Shell -->
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-brand-600 to-accent-500 opacity-20 blur-xl"></div>
                        <x-card class="relative bg-white/95 backdrop-blur shadow-premium border-slate-200">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                                        <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                        <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                    </div>
                                    <x-badge color="success" size="sm" dot>Foundation Active</x-badge>
                                </div>
                                <div class="space-y-3">
                                    <h3 class="text-lg font-bold text-slate-900">Arsitektur Modular EduVista</h3>
                                    <p class="text-sm text-slate-600">
                                        Fondasi desain sistem berbasis Tailwind CSS dan Blade Components siap digunakan untuk seluruh unit institusi.
                                    </p>
                                </div>
                                <div class="grid grid-cols-2 gap-3 pt-2">
                                    <div class="p-3 bg-brand-50/60 rounded-lg border border-brand-100">
                                        <span class="text-xs font-semibold text-brand-600 block">Frontend Stack</span>
                                        <span class="text-sm font-bold text-slate-800">Blade + Tailwind</span>
                                    </div>
                                    <div class="p-3 bg-accent-50/60 rounded-lg border border-accent-100">
                                        <span class="text-xs font-semibold text-accent-700 block">Admin Interface</span>
                                        <span class="text-sm font-bold text-slate-800">Filament v5</span>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Component Demonstration & Foundation Shell -->
    <section class="py-16 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header 
            kicker="Design System Tokens"
            title="Komponen UI Pondasi Utama"
            subtitle="Seluruh elemen antarmuka dibangun dengan prinsip modularitas, konsistensi token, dan aksesibilitas ramah pembaca."
        >
            <x-slot:action>
                <x-button href="{{ url('/admin') }}" variant="outline" size="sm">
                    Akses Dashboard CMS
                </x-button>
            </x-slot:action>
        </x-section-header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
            <!-- Card 1: Unit Lembaga -->
            <x-card hoverable>
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge color="primary">Multi-Unit</x-badge>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Struktur Lembaga Terpadu</h3>
                    <p class="text-sm text-slate-600">
                        Mendukung pengelolaan banyak unit pendidikan (TK, SD, SMP, SMA, SMK) dalam satu portal induk.
                    </p>
                </div>
            </x-card>

            <!-- Card 2: Publikasi & Berita -->
            <x-card hoverable>
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge color="success">Editorial CMS</x-badge>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Pusat Publikasi & Agenda</h3>
                    <p class="text-sm text-slate-600">
                        Pengelolaan berita terverifikasi, artikel wawasan, agenda kegiatan, galeri album, serta dokumen resmi.
                    </p>
                </div>
            </x-card>

            <!-- Card 3: Pendaftaran Siswa (PMB) -->
            <x-card hoverable>
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-accent-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge color="accent">Layanan PMB</x-badge>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Admisi & Registrasi Online</h3>
                    <p class="text-sm text-slate-600">
                        Alur pendaftaran siswa transparan lengkap dengan persyaratan, tahapan seleksi, biaya, dan FAQ.
                    </p>
                </div>
            </x-card>
        </div>

        <!-- Empty State Preview -->
        <div class="mt-12">
            <x-empty-state 
                title="Menunggu Konfigurasi Database & Modul Dinamis" 
                description="Fondasi layout dan komponen telah siap. Modul entitas dan data dinamis akan diimplementasikan pada fase berikutnya."
            >
                <x-slot:action>
                    <x-button href="{{ url('/admin') }}" variant="primary" size="sm">
                        Kelola di Filament Admin
                    </x-button>
                </x-slot:action>
            </x-empty-state>
        </div>
    </section>
</x-layouts.public>
