@props([
    'section' => null,
    'config' => [],
    'events' => collect(),
])

@if($events->isNotEmpty())
    <section class="py-16 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-accent-400">
                        {{ $config['kicker'] ?? 'Agenda Sekolah' }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">
                        {{ $section?->title ?? ($config['title'] ?? 'Kegiatan & Acara Mendatang') }}
                    </h2>
                </div>
                <a href="{{ url('/events') }}" class="text-sm font-semibold text-brand-400 hover:text-brand-300 flex items-center gap-1">
                    Lihat Seluruh Agenda &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($events as $evt)
                    <div class="p-6 rounded-2xl bg-slate-800/80 border border-slate-700 space-y-4 hover:border-brand-500 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="px-3 py-2 rounded-xl bg-brand-600/30 border border-brand-400/30 text-center">
                                <span class="block text-xs uppercase font-bold text-brand-300">{{ $evt->starts_at?->format('M') }}</span>
                                <span class="block text-xl font-black text-white">{{ $evt->starts_at?->format('d') }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-400">{{ $evt->institution?->name ?? 'Kegiatan Umum' }}</span>
                                <h4 class="text-base font-bold text-white line-clamp-1 hover:text-brand-400">
                                    <a href="{{ route('events.show', $evt->slug) }}">{{ $evt->title }}</a>
                                </h4>
                            </div>
                        </div>
                        <p class="text-xs text-slate-400 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                            <span>{{ $evt->location }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
