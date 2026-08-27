@props([
    'hoverable' => false,
    'padding' => true,
])

@php
    $baseClasses = 'bg-white rounded-xl border border-slate-200/80 shadow-subtle overflow-hidden transition-all duration-200';
    $hoverClasses = $hoverable ? 'hover:shadow-premium hover:-translate-y-0.5 hover:border-slate-300' : '';
    $classes = "{$baseClasses} {$hoverClasses}";
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if (isset($header))
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            {{ $header }}
        </div>
    @endif

    <div class="{{ $padding ? 'p-6' : '' }}">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $footer }}
        </div>
    @endif
</div>
