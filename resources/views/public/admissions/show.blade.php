<x-layouts.public :title="$program->title . ' — Detail PMB'" :description="$program->description ?? 'Rincian pendaftaran siswa baru.'">
    <!-- Header -->
    <div class="bg-gradient-to-br from-slate-900 via-brand-950 to-slate-900 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="flex items-center gap-2 text-xs font-semibold text-accent-400 uppercase tracking-wider">
                <a href="{{ route('admissions.index') }}" class="hover:underline">Penerimaan PMB</a>
                <span>/</span>
                <span>TA {{ $program->academic_year }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight">
                {{ $program->title }}
            </h1>

            <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                {{ $program->description }}
            </p>
        </div>
    </div>

    <!-- Details -->
    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Target Institutions -->
            @if($program->institutions->isNotEmpty())
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Unit Pendidikan Tersedia</span>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($program->institutions as $inst)
                            <a href="{{ route('institutions.show', $inst->slug) }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-brand-700 shadow-sm hover:border-brand-500">
                                {{ $inst->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Requirements -->
            @if($program->requirements->isNotEmpty())
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-slate-900">Persyaratan Pendaftaran</h3>
                    <div class="space-y-3">
                        @foreach($program->requirements as $req)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <h4 class="font-bold text-slate-900 text-sm">{{ $req->title }}</h4>
                                <p class="text-xs text-slate-600 mt-1">{{ $req->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Fees -->
            @if($program->fees->isNotEmpty())
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-slate-900">Rincian Biaya</h3>
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden bg-white">
                        @foreach($program->fees as $fee)
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <strong class="text-sm text-slate-900">{{ $fee->name }}</strong>
                                    <p class="text-xs text-slate-500">{{ $fee->description }}</p>
                                </div>
                                <span class="text-sm font-bold text-brand-600">{{ $fee->formatted_amount }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Action buttons -->
            <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('admissions.index') }}" class="text-sm font-bold text-brand-600 hover:underline">
                    &larr; Kembali ke Pusat PMB
                </a>
                @if($program->registration_url)
                    <x-button href="{{ $program->registration_url }}" target="_blank" variant="accent" size="md">
                        Daftar Sekarang
                    </x-button>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
