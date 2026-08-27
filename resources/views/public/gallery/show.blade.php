<x-layouts.public :title="$album->title . ' — Galeri Foto'" :description="$album->description ?? 'Dokumentasi foto kegiatan sekolah.'">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <div class="flex items-center justify-center gap-2 text-xs font-semibold text-accent-400 uppercase tracking-wider">
                <a href="{{ route('gallery.index') }}" class="hover:underline">Galeri Kegiatan</a>
                <span>/</span>
                <span>{{ $album->institution?->name ?? 'Yayasan' }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight max-w-4xl mx-auto">
                {{ $album->title }}
            </h1>

            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                {{ $album->description }}
            </p>
        </div>
    </div>

    <!-- Photos Grid -->
    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($album->photos as $photo)
                    <div class="group relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300">
                        <div class="aspect-square overflow-hidden">
                            <img 
                                src="{{ asset('storage/' . $photo->path) }}" 
                                alt="{{ $photo->alt_text ?? $photo->caption ?? $album->title }}" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                loading="lazy"
                            >
                        </div>
                        @if($photo->caption)
                            <div class="p-3 bg-white border-t border-slate-100 text-xs text-slate-700">
                                {{ $photo->caption }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state title="Belum Ada Foto dalam Album Ini" description="Foto-foto akan segera diunggah oleh admin dokumentasi." />
                    </div>
                @endforelse
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('gallery.index') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                    &larr; Kembali ke Daftar Album
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
