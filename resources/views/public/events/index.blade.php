<x-layouts.public title="Agenda & Kegiatan — Jadwal Acara Sekolah" description="Jadwal lengkap agenda kegiatan sekolah, seminar, expo inovasi, dan perlombaan.">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Kalender Agenda & Event</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Agenda & Kegiatan</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Informasi jadwal kegiatan sekolah, perlombaan, seminar parenting, dan workshop inovasi.
            </p>
        </div>
    </div>

    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <!-- Upcoming Events -->
            <div class="space-y-8">
                <h2 class="text-2xl font-bold text-slate-900">Agenda Mendatang</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($upcomingEvents as $evt)
                        <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-200 flex flex-col justify-between group">
                            <div class="space-y-4">
                                <div class="h-44 bg-gradient-to-tr from-slate-900 to-brand-900 p-6 flex flex-col justify-between text-white">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/20 backdrop-blur-md self-start">
                                        {{ $evt->institution?->name ?? 'Kegiatan Umum' }}
                                    </span>
                                    <div class="flex items-center gap-3">
                                        <div class="px-3 py-1.5 rounded-xl bg-brand-500 text-white text-center font-bold text-sm">
                                            {{ $evt->starts_at?->format('d M') }}
                                        </div>
                                        <span class="text-xs text-slate-300 font-mono">{{ $evt->starts_at?->format('H:i') }} WIB</span>
                                    </div>
                                </div>

                                <div class="px-6 space-y-2">
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition-colors line-clamp-2">
                                        <a href="{{ route('events.show', $evt->slug) }}">{{ $evt->title }}</a>
                                    </h3>
                                    <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                        <span>{{ $evt->location }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="p-6 pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs text-brand-600 font-semibold">Buka Informasi</span>
                                <x-button href="{{ route('events.show', $evt->slug) }}" variant="outline" size="sm">
                                    Detail Acara
                                </x-button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full">
                            <x-empty-state title="Belum Ada Acara Mendatang" description="Agenda dan jadwal kegiatan terbaru akan segera dirilis." />
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
