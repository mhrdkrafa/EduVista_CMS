@props([
    'section' => null,
    'config' => [],
    'albums' => collect(),
])

@if($albums->isNotEmpty())
    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <x-section-header 
                :kicker="$config['kicker'] ?? 'Dokumentasi Visual'" 
                :title="$section?->title ?? ($config['title'] ?? 'Galeri Foto Kegiatan')"
                :description="$config['description'] ?? 'Momen-momen inspiratif dari berbagai aktivitas dan prestasi sekolah.'"
            >
                <x-slot:actions>
                    <x-button href="{{ url('/gallery') }}" variant="ghost" size="sm">
                        <span>Buka Semua Album</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </x-button>
                </x-slot:actions>
            </x-section-header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($albums as $album)
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-200 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="h-48 bg-slate-200 relative overflow-hidden">
                                @if($album->cover_path)
                                    <img src="{{ asset('storage/' . $album->cover_path) }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-tr from-brand-600 to-slate-900 text-white">
                                        <svg class="w-12 h-12 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                                <div class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold">
                                    📷 {{ $album->photos->count() }} Foto
                                </div>
                            </div>

                            <div class="px-6 space-y-2">
                                <span class="text-xs text-slate-400 font-semibold">{{ $album->event_date ? date('d M Y', strtotime($album->event_date)) : '' }}</span>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition-colors line-clamp-2">
                                    <a href="{{ route('gallery.show', $album->slug) }}">{{ $album->title }}</a>
                                </h3>
                            </div>
                        </div>

                        <div class="p-6 pt-4 mt-2 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">{{ $album->institution?->name ?? 'Yayasan' }}</span>
                            <a href="{{ route('gallery.show', $album->slug) }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                                Lihat Album
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
