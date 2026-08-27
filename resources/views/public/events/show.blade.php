<x-layouts.public :title="$event->title . ' — Agenda & Acara'" :description="$event->description ?? 'Detail jadwal dan lokasi agenda acara.'">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="flex items-center gap-2 text-xs font-semibold text-accent-400 uppercase tracking-wider">
                <a href="{{ route('events.index') }}" class="hover:underline">Agenda & Acara</a>
                <span>/</span>
                <span>{{ $event->institution?->name ?? 'Yayasan' }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight">
                {{ $event->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-6 text-sm text-slate-300 pt-2">
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <strong>{{ $event->starts_at?->format('d F Y, H:i') }} WIB</strong>
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                    <span>{{ $event->location }}</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Details -->
    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if($event->featured_image_path)
                <div class="rounded-3xl overflow-hidden shadow-lg">
                    <img src="{{ asset('storage/' . $event->featured_image_path) }}" alt="{{ $event->title }}" class="w-full object-cover">
                </div>
            @endif

            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-slate-900">Rincian Kegiatan</h2>
                <div class="prose prose-lg prose-slate max-w-none text-slate-700 leading-relaxed">
                    {!! $event->description !!}
                </div>
            </div>

            <!-- Share & Back -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('events.index') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                    &larr; Kembali ke Daftar Agenda
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
