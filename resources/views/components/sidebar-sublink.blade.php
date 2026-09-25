@props(['active' => false, 'href' => '#'])

@php
$classes = $active
    ? 'block px-2.5 py-1.5 text-xs rounded-md font-semibold text-blue-600 bg-blue-50 dark:bg-blue-950/60 dark:text-blue-300'
    : 'block px-2.5 py-1.5 text-xs rounded-md text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
