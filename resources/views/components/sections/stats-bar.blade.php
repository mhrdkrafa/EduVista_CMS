@props([
    'section' => null,
    'config' => [],
    'institutions' => collect(),
])

<section class="py-12 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-slate-800">
            <div class="space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-brand-400">{{ $institutions->count() }}</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Unit Pendidikan</p>
            </div>
            <div class="space-y-1 pt-4 md:pt-0">
                <span class="text-3xl sm:text-4xl font-black text-accent-400">{{ number_format($institutions->sum('student_count'), 0, ',', '.') }}</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Peserta Didik</p>
            </div>
            <div class="space-y-1 pt-4 md:pt-0">
                <span class="text-3xl sm:text-4xl font-black text-emerald-400">{{ $institutions->sum('teacher_count') }}</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Tenaga Pendidik</p>
            </div>
            <div class="space-y-1 pt-4 md:pt-0">
                <span class="text-3xl sm:text-4xl font-black text-purple-400">100%</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Terakreditasi</p>
            </div>
        </div>
    </div>
</section>
