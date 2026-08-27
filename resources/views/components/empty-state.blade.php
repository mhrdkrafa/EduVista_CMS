@props([
    'title' => 'Belum ada konten',
    'description' => 'Konten untuk bagian ini sedang disiapkan atau belum tersedia saat ini.',
])

<div {{ $attributes->merge(['class' => 'text-center py-12 px-6 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50']) }}>
    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-4">
        @if (isset($icon))
            {{ $icon }}
        @else
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        @endif
    </div>

    <h3 class="text-base font-bold text-slate-800 tracking-tight">{{ $title }}</h3>
    <p class="mt-1.5 text-sm text-slate-500 max-w-sm mx-auto">{{ $description }}</p>

    @if (isset($action))
        <div class="mt-6">
            {{ $action }}
        </div>
    @endif
</div>
