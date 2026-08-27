@props([
    'section' => null,
    'config' => [],
    'posts' => collect(),
])

<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <x-section-header 
            :kicker="$config['kicker'] ?? 'Warta & Informasi'" 
            :title="$section?->title ?? ($config['title'] ?? 'Kabar Terbaru & Prestasi')"
            :description="$config['description'] ?? 'Ikuti perkembangan aktivitas, capaian prestasi siswa, dan artikel edukatif terkini.'"
        >
            <x-slot:actions>
                <x-button href="{{ url('/news') }}" variant="ghost" size="sm">
                    <span>Lihat Semua Berita</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </x-button>
            </x-slot:actions>
        </x-section-header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-200 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="h-48 bg-slate-100 relative overflow-hidden">
                            @if($post->featured_image_path)
                                <img src="{{ asset('storage/' . $post->featured_image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-tr from-brand-600/10 via-brand-500/5 to-slate-100 text-brand-600">
                                    <svg class="w-12 h-12 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-white/90 backdrop-blur-md text-brand-700 shadow-sm">
                                    {{ $post->category?->name ?? ucfirst($post->type) }}
                                </span>
                            </div>
                        </div>

                        <div class="px-6 space-y-2">
                            <div class="text-xs text-slate-500 flex items-center gap-2">
                                <span>{{ $post->published_at?->format('d M Y') }}</span>
                                @if($post->institution)
                                    <span>&bull;</span>
                                    <span class="text-brand-600 font-semibold">{{ $post->institution->name }}</span>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition-colors line-clamp-2">
                                <a href="{{ route('posts.show', $post->slug) }}">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-600">Oleh: {{ $post->author?->name ?? 'Tim Redaksi' }}</span>
                        <a href="{{ route('posts.show', $post->slug) }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                            Baca Lengkap
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="Belum Ada Berita" description="Warta dan artikel terbaru akan segera ditayangkan." />
                </div>
            @endforelse
        </div>
    </div>
</section>
