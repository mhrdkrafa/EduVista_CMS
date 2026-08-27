@props([
    'kicker' => null,
    'title' => null,
    'subtitle' => null,
    'align' => 'left',
])

@php
    $isCenter = $align === 'center';
@endphp

<div {{ $attributes->merge(['class' => 'mb-10 sm:mb-12 ' . ($isCenter ? 'text-center max-w-3xl mx-auto' : 'flex flex-col md:flex-row md:items-end md:justify-between gap-4')]) }}>
    <div>
        @if ($kicker)
            <div class="mb-3">
                <x-badge color="primary" dot>{{ $kicker }}</x-badge>
            </div>
        @endif

        @if ($title)
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                {{ $title }}
            </h2>
        @endif

        @if ($subtitle)
            <p class="mt-3 text-base sm:text-lg text-slate-600 leading-relaxed {{ $isCenter ? 'max-w-2xl mx-auto' : 'max-w-3xl' }}">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if (isset($action) && !$isCenter)
        <div class="flex-shrink-0 pt-2 md:pt-0">
            {{ $action }}
        </div>
    @endif
</div>
