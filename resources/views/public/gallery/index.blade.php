<x-layouts.public title="Galeri Dokumentasi — Potret Kegiatan Sekolah" description="Koleksi foto dan dokumentasi kegiatan pembelajaran, perlombaan, dan perayaan sekolah.">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Dokumentasi Visual</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Galeri Kegiatan</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Momen-momen berkesan dari berbagai kegiatan akademik, pentas seni, expo sains, dan wisuda kelulusan.
            </p>
        </div>
    </div>

    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($albums as $album)
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-200 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="h-52 bg-slate-200 relative overflow-hidden">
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
                                <span class="text-xs text-slate-400 font-semibold">{{ $album->event_date ? date('d F Y', strtotime($album->event_date)) : '' }}</span>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition-colors line-clamp-2">
                                    <a href="{{ route('gallery.show', $album->slug) }}">{{ $album->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $album->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">{{ $album->institution?->name ?? 'Semua Unit' }}</span>
                            <a href="{{ route('gallery.show', $album->slug) }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                                Buka Album
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state title="Belum Ada Galeri Foto" description="Dokumentasi kegiatan akan segera diunggah oleh redaksi." />
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-6">
                {{ $albums->links() }}
            </div>
        </div>
    </section>
</x-layouts.public>
