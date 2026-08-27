<x-layouts.public title="Unit Pendidikan — Pilihan Jenjang Sekolah & Kejuruan" description="Daftar unit pendidikan di bawah naungan Yayasan EduVista Nusantara: TK, SD, SMP, SMA, dan SMK.">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Ekosistem Pendidikan Terintegrasi</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Unit Pendidikan Kami</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Temukan jenjang pendidikan yang tepat untuk mengembangkan potensi, kecerdasan, dan akhlak putra-putri Anda.
            </p>
        </div>
    </div>

    <!-- Main List -->
    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Filter by type -->
            <div class="flex flex-wrap items-center justify-center gap-2">
                <a href="{{ route('institutions.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !request('type') ? 'bg-brand-600 text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                    Semua Jenjang
                </a>
                @foreach($types as $t)
                    <a href="{{ route('institutions.index', ['type' => $t]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('type') === $t ? 'bg-brand-600 text-white shadow-md' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                        {{ $t }}
                    </a>
                @endforeach
            </div>

            <!-- Units Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($institutions as $inst)
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-200 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="h-40 bg-gradient-to-tr from-slate-900 to-brand-900 relative p-6 flex flex-col justify-between text-white">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/20 backdrop-blur-md self-start">
                                    {{ $inst->type }}
                                </span>
                                <div>
                                    <h3 class="text-xl font-bold text-white group-hover:text-brand-300 transition-colors">
                                        {{ $inst->name }}
                                    </h3>
                                    <p class="text-xs text-slate-300 mt-1">{{ $inst->principal_name ? 'Kepala: ' . $inst->principal_name : '' }}</p>
                                </div>
                            </div>

                            <div class="px-6 space-y-3">
                                <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $inst->short_description ?? 'Membina fitrah kebaikan dan kecerdasan siswa.' }}
                                </p>
                                <div class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                    <span class="line-clamp-1">{{ $inst->address }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3 text-xs text-slate-500">
                                <span><strong>{{ $inst->student_count }}</strong> Siswa</span>
                                <span>&bull;</span>
                                <span><strong>{{ $inst->teacher_count }}</strong> Guru</span>
                            </div>
                            <x-button href="{{ route('institutions.show', $inst->slug) }}" variant="outline" size="sm">
                                Detail Profil
                            </x-button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state title="Unit Tidak Ditemukan" description="Tidak ada unit pendidikan pada filter yang dipilih." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
