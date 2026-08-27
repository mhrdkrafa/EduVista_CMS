@props([
    'section' => null,
    'config' => [],
    'slides' => collect(),
    'activeAdmission' => null,
    'institutions' => collect(),
    'siteSettings' => [],
])

<section class="relative bg-gradient-to-br from-slate-900 via-brand-950 to-slate-900 text-white overflow-hidden py-16 sm:py-24">
    <div class="absolute inset-0 opacity-15 pointer-events-none bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:24px_24px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                @if($activeAdmission)
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-500/20 border border-brand-400/30 text-brand-300 text-xs font-bold uppercase tracking-wider animate-pulse">
                        <span class="w-2 h-2 rounded-full bg-accent-400"></span>
                        PMB TA {{ $activeAdmission->academic_year }} Sedang Dibuka
                    </div>
                @endif

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight sm:leading-none">
                    {{ $config['headline_prefix'] ?? 'Membangun Generasi' }} <br class="hidden sm:inline">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 via-sky-300 to-accent-400">
                        {{ $config['headline_highlight'] ?? 'Cerdas, Berkarakter & Unggul' }}
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed mx-auto lg:mx-0">
                    {{ $config['subheadline'] ?? ($siteSettings['org_tagline'] ?? 'Platform portal pendidikan modern terintegrasi yang menghadirkan pembelajaran holistik berbasis sains, teknologi, dan akhlak mulia.') }}
                </p>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                    @if($config['show_cta'] ?? true)
                        <x-button href="{{ url($config['cta_url'] ?? '/admissions') }}" variant="accent" size="lg" class="shadow-xl shadow-accent-600/30">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>{{ $config['cta_text'] ?? 'Daftar PMB 2026/2027' }}</span>
                        </x-button>
                    @endif
                    <x-button href="{{ url('/institutions') }}" variant="outline" size="lg" class="text-white border-slate-600 hover:bg-slate-800">
                        <span>Jelajahi Unit Sekolah</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </x-button>
                </div>
            </div>

            <!-- Hero Interactive Cards -->
            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-2 transform hover:-translate-y-1 transition duration-200">
                    <div class="w-10 h-10 rounded-xl bg-brand-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ $institutions->count() }}
                    </div>
                    <h4 class="text-white font-bold text-base">Unit Pendidikan</h4>
                    <p class="text-xs text-slate-300">Jenjang TK, SD, SMP, SMA, dan SMK vokasi modern.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-2 transform hover:-translate-y-1 transition duration-200">
                    <div class="w-10 h-10 rounded-xl bg-accent-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ number_format($institutions->sum('student_count'), 0, ',', '.') }}
                    </div>
                    <h4 class="text-white font-bold text-base">Peserta Didik</h4>
                    <p class="text-xs text-slate-300">Generasi pembelajar aktif dan berprestasi.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-2 transform hover:-translate-y-1 transition duration-200">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ $institutions->sum('teacher_count') }}
                    </div>
                    <h4 class="text-white font-bold text-base">Pendidik Teladan</h4>
                    <p class="text-xs text-slate-300">Guru profesional berdedikasi tinggi.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-2 transform hover:-translate-y-1 transition duration-200">
                    <div class="w-10 h-10 rounded-xl bg-purple-500 flex items-center justify-center text-white font-bold text-lg">
                        100%
                    </div>
                    <h4 class="text-white font-bold text-base">Terakreditasi</h4>
                    <p class="text-xs text-slate-300">Standar mutu nasional & internasional.</p>
                </div>
            </div>
        </div>
    </div>
</section>
