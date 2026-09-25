@props(['active' => false, 'href' => '#'])

@php
$classes = $active
    ? 'flex items-center gap-3 px-3 py-2 text-xs font-semibold rounded-lg transition-all bg-blue-600 text-white shadow-sm shadow-blue-500/25'
    : 'flex items-center gap-3 px-3 py-2 text-xs font-medium rounded-lg transition-all text-slate-700 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800/80';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
