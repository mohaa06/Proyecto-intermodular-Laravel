@props(['type' => 'success'])

@php
    $classes = match($type) {
        'success' => 'bg-green-50 text-green-700 border-green-200',
        'error' => 'bg-red-50 text-red-700 border-red-200',
        'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-50 text-slate-700 border-slate-200',
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-2xl border px-4 py-3 text-sm font-medium {$classes}"]) }}>
    {{ $slot }}
</div>