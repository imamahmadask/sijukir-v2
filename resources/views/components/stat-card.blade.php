@props([
    'label',
    'value',
    'hint' => null,
    'valueClass' => 'text-slate-900 dark:text-white',
    'hintClass' => 'text-slate-500 dark:text-slate-400',
])

<x-card {{ $attributes->merge(['class' => 'p-3.5']) }}>
    <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">{{ $label }}</span>
    <div class="mt-1 text-lg font-bold {{ $valueClass }} font-mono-num">{{ $value }}</div>
    @if ($hint)
        <span class="text-[10px] {{ $hintClass }} font-medium">{{ $hint }}</span>
    @endif
</x-card>
