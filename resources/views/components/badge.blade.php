@props(['tone' => 'slate', 'dot' => false])

@php
    $tones = [
        'emerald' => ['badge' => 'text-green-700 bg-green-100 dark:bg-green-700 dark:text-green-100', 'dot' => 'bg-green-500'],
        'green' => ['badge' => 'text-green-700 bg-green-100 dark:bg-green-700 dark:text-green-100', 'dot' => 'bg-green-500'],
        'amber' => ['badge' => 'text-orange-700 bg-orange-100 dark:text-white dark:bg-orange-600', 'dot' => 'bg-orange-500'],
        'orange' => ['badge' => 'text-orange-700 bg-orange-100 dark:text-white dark:bg-orange-600', 'dot' => 'bg-orange-500'],
        'blue' => ['badge' => 'text-blue-700 bg-blue-100 dark:bg-blue-700 dark:text-blue-100', 'dot' => 'bg-blue-500'],
        'purple' => ['badge' => 'text-purple-700 bg-purple-100 dark:bg-purple-700 dark:text-purple-100', 'dot' => 'bg-purple-500'],
        'rose' => ['badge' => 'text-red-700 bg-red-100 dark:text-red-100 dark:bg-red-700', 'dot' => 'bg-red-500'],
        'red' => ['badge' => 'text-red-700 bg-red-100 dark:text-red-100 dark:bg-red-700', 'dot' => 'bg-red-500'],
        'slate' => ['badge' => 'text-gray-700 bg-gray-100 dark:text-gray-100 dark:bg-gray-700', 'dot' => 'bg-gray-500'],
        'gray' => ['badge' => 'text-gray-700 bg-gray-100 dark:text-gray-100 dark:bg-gray-700', 'dot' => 'bg-gray-500'],
    ];
    $palette = $tones[$tone] ?? $tones['slate'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold leading-tight rounded-full ' . $palette['badge']]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $palette['dot'] }}"></span>
    @endif
    {{ $slot }}
</span>
