@props([
    'section' => null,
    'config' => [],
    'institutions' => collect(),
])

<section class="py-16 sm:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <x-section-header 
            :kicker="$config['kicker'] ?? 'Pendidikan Berkelanjutan'" 
            :title="$section?->title ?? ($config['title'] ?? 'Pilihan Unit Pendidikan Kami')"
            :description="$config['description'] ?? 'Dari usia dini hingga kejuruan siap kerja, kami menyediakan ekosistem belajar yang menyeluruh.'"
        >
            <x-slot:actions>
                <x-button href="{{ url('/institutions') }}" variant="ghost" size="sm">
                    <span>Lihat Semua Unit</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </x-button>
            </x-slot:actions>
        </x-section-header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($institutions as $inst)
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-200 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200">
                                {{ $inst->type }}
                            </span>
                            @if($inst->code)
                                <span class="text-xs font-mono font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">
                                    {{ $inst->code }}
                                </span>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors">
                                <a href="{{ route('institutions.show', $inst->slug) }}">
                                    {{ $inst->name }}
                                </a>
                            </h3>
                            <p class="text-sm text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                                {{ $inst->short_description ?? 'Membentuk generasi pembelajar berkualitas dengan kurikulum unggulan.' }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                        <div class="flex items-center gap-4">
                            <span><strong>{{ $inst->student_count }}</strong> Siswa</span>
                            <span><strong>{{ $inst->teacher_count }}</strong> Guru</span>
                        </div>
                        <a href="{{ route('institutions.show', $inst->slug) }}" class="font-bold text-brand-600 hover:text-brand-700 flex items-center gap-1">
                            Profil
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="Belum Ada Unit Pendidikan" description="Data unit pendidikan akan segera diperbarui oleh admin." />
                </div>
            @endforelse
        </div>
    </div>
</section>
