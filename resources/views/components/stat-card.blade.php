@props([
    'label',
    'value',
    'hint' => null,
    'color' => 'purple',
    'valueClass' => 'text-gray-700 dark:text-gray-200',
    'hintClass' => 'text-gray-500 dark:text-gray-400',
])

@php
    $iconColors = [
        'purple' => 'text-purple-500 bg-purple-100 dark:text-purple-100 dark:bg-purple-500',
        'blue' => 'text-blue-500 bg-blue-100 dark:text-blue-100 dark:bg-blue-500',
        'green' => 'text-green-500 bg-green-100 dark:text-green-100 dark:bg-green-500',
        'emerald' => 'text-green-500 bg-green-100 dark:text-green-100 dark:bg-green-500',
        'orange' => 'text-orange-500 bg-orange-100 dark:text-orange-100 dark:bg-orange-500',
        'amber' => 'text-orange-500 bg-orange-100 dark:text-orange-100 dark:bg-orange-500',
        'yellow' => 'text-yellow-500 bg-yellow-100 dark:text-yellow-100 dark:bg-yellow-500',
        'red' => 'text-red-500 bg-red-100 dark:text-red-100 dark:bg-red-500',
        'rose' => 'text-red-500 bg-red-100 dark:text-red-100 dark:bg-red-500',
        'teal' => 'text-teal-500 bg-teal-100 dark:text-teal-100 dark:bg-teal-500',
        'gray' => 'text-gray-500 bg-gray-100 dark:text-gray-100 dark:bg-gray-600',
    ];
    $circleClass = $iconColors[$color] ?? $iconColors['purple'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800']) }}>
    @isset($icon)
        <div class="p-3 mr-4 rounded-full shrink-0 {{ $circleClass }}">
            {{ $icon }}
        </div>
    @else
        <div class="p-3 mr-4 rounded-full shrink-0 {{ $circleClass }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </div>
    @endisset
    <div class="min-w-0">
        <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400 truncate">
            {{ $label }}
        </p>
        <p class="text-lg font-semibold {{ $valueClass }}">
            {{ $value }}
        </p>
        @if ($hint)
            <p class="text-xs {{ $hintClass }}">{{ $hint }}</p>
        @endif
    </div>
</div>
