@props([
    'color' => 'primary',
    'size' => 'md',
    'dot' => false,
])

@php
    $baseClasses = 'inline-flex items-center font-medium rounded-full transition-colors';

    $sizeClasses = match($size) {
        'sm' => 'px-2 py-0.5 text-xs gap-1',
        default => 'px-2.5 py-1 text-xs gap-1.5',
    };

    $colorClasses = match($color) {
        'accent' => 'bg-amber-100 text-amber-800 border border-amber-200/60',
        'secondary' => 'bg-indigo-100 text-indigo-800 border border-indigo-200/60',
        'success' => 'bg-emerald-100 text-emerald-800 border border-emerald-200/60',
        'warning' => 'bg-orange-100 text-orange-800 border border-orange-200/60',
        'danger' => 'bg-rose-100 text-rose-800 border border-rose-200/60',
        'neutral' => 'bg-slate-100 text-slate-700 border border-slate-200',
        default => 'bg-brand-50 text-brand-700 border border-brand-200/80',
    };

    $dotColor = match($color) {
        'accent' => 'bg-amber-500',
        'secondary' => 'bg-indigo-500',
        'success' => 'bg-emerald-500',
        'warning' => 'bg-orange-500',
        'danger' => 'bg-rose-500',
        'neutral' => 'bg-slate-400',
        default => 'bg-brand-500',
    };

    $classes = "{$baseClasses} {$sizeClasses} {$colorClasses}";
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
    @endif
    {{ $slot }}
</span>
