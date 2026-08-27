<x-layouts.public title="Kalender Akademik — Jadwal & Rencana Semester" description="Jadwal efektif belajar, penilaian tengah/akhir semester, libur sekolah, dan wisuda kelulusan.">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Jadwal Pembelajaran & Evaluasi</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Kalender Akademik</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Jadwal resmi semester ganjil dan genap untuk panduan pembelajaran peserta didik dan wali murid.
            </p>
        </div>
    </div>

    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($calendars as $cal)
                    <div class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-6 flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 font-bold text-xs border border-brand-200">
                                    {{ $cal->academic_year }}
                                </span>
                                <span class="text-xs font-semibold text-slate-400">
                                    {{ $cal->term }}
                                </span>
                            </div>

                            <div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $cal->title }}</h3>
                                <p class="text-xs text-brand-600 font-semibold mt-1">
                                    Periode: {{ $cal->start_date?->format('d M Y') }} s/d {{ $cal->end_date?->format('d M Y') }}
                                </p>
                                <p class="text-sm text-slate-600 mt-3 leading-relaxed whitespace-pre-line">
                                    {{ $cal->description }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">{{ $cal->institution?->name ?? 'Semua Unit (Yayasan)' }}</span>
                            @if($cal->file_path)
                                <a href="{{ asset('storage/' . $cal->file_path) }}" target="_blank" class="text-xs font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                                    Unduh Kalender PDF
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state title="Belum Ada Kalender Akademik" description="Jadwal kalender akademik akan segera diterbitkan." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
