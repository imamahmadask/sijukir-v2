@props(['tone' => 'slate', 'dot' => false])

@php
    $tones = [
        'emerald' => ['badge' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50', 'dot' => 'bg-emerald-500'],
        'amber' => ['badge' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/50 dark:border-amber-800/50', 'dot' => 'bg-amber-500'],
        'blue' => ['badge' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50', 'dot' => 'bg-blue-500'],
        'rose' => ['badge' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/50 dark:border-rose-800/50', 'dot' => 'bg-rose-500'],
        'slate' => ['badge' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50', 'dot' => 'bg-slate-500'],
    ];
    $palette = $tones[$tone] ?? $tones['slate'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold '.$palette['badge']]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $palette['dot'] }}"></span>
    @endif
    {{ $slot }}
</span>
