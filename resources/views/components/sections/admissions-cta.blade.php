@props([
    'section' => null,
    'config' => [],
    'activeAdmission' => null,
])

<section class="py-16 sm:py-20 bg-gradient-to-r from-brand-600 to-brand-800 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
            {{ $section?->title ?? ($config['title'] ?? 'Siap Menjadi Bagian dari Keluarga Besar EduVista?') }}
        </h2>
        <p class="text-brand-100 max-w-2xl mx-auto text-base sm:text-lg leading-relaxed">
            {{ $config['description'] ?? 'Pendaftaran siswa baru (PMB) tahun ajaran 2026/2027 telah dibuka dengan berbagai jalur beasiswa prestasi dan fasilitas modern.' }}
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <x-button href="{{ url($config['cta_url'] ?? '/admissions') }}" variant="accent" size="lg" class="shadow-2xl">
                {{ $config['cta_text'] ?? 'Daftar PMB Sekarang' }}
            </x-button>
            <x-button href="{{ url('/contact') }}" variant="outline" size="lg" class="text-white border-white/50 hover:bg-white/10">
                Hubungi Panitia PMB
            </x-button>
        </div>
    </div>
</section>
