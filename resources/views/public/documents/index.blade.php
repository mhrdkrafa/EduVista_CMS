<x-layouts.public title="Pusat Unduhan & Dokumen — Buku Panduan & Formulir" description="Unduh buku pedoman akademik, formulir izin, materi kurikulum, dan brosur pendaftaran.">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Repositori Berkas & Dokumen</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Pusat Unduhan Resmi</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Unduh buku panduan akademik, tata tertib sekolah, formulir administrasi, dan materi brosur pendaftaran siswa baru.
            </p>
        </div>
    </div>

    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Search & Filters -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                <!-- Categories -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('documents.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ !request('category') ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('documents.index', ['category' => $cat->slug]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('category') === $cat->slug ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                <!-- Search -->
                <form action="{{ route('documents.index') }}" method="GET" class="w-full md:w-auto flex items-center gap-2">
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ request('q') }}" 
                        placeholder="Cari dokumen..." 
                        class="px-4 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-500 w-full md:w-64"
                    >
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Documents Table / List -->
            <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
                <div class="divide-y divide-slate-100">
                    @forelse($documents as $doc)
                        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-6 hover:bg-slate-50/80 transition">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center flex-shrink-0 font-bold text-lg">
                                    📄
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-xs font-bold bg-brand-100 text-brand-700">
                                            {{ $doc->category?->name ?? 'Dokumen' }}
                                        </span>
                                        <span class="text-xs text-slate-400 font-mono">v{{ $doc->version }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900">{{ $doc->title }}</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed max-w-2xl">{{ $doc->description }}</p>
                                    <div class="flex items-center gap-3 text-xs text-slate-400 pt-1">
                                        <span>Ukuran: {{ $doc->formatted_size }}</span>
                                        <span>&bull;</span>
                                        <span>Unduhan: {{ $doc->download_count }} kali</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-shrink-0">
                                <a 
                                    href="{{ route('documents.download', $doc->slug) }}" 
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-md shadow-brand-600/20 transition"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    <span>Unduh Berkas</span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-12">
                            <x-empty-state title="Belum Ada Dokumen" description="Berkas publik akan segera diunggah oleh pihak sekolah." />
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination -->
            <div class="pt-6">
                {{ $documents->links() }}
            </div>
        </div>
    </section>
</x-layouts.public>
