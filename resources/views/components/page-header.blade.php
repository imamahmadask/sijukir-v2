@props(['title', 'eyebrow' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center justify-between gap-4']) }}>
    <div>
        @if ($eyebrow)
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>{{ $eyebrow }}</span>
            </div>
        @endif
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
            {{ $title }}
        </h2>
        @if ($description)
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ $description }}
            </p>
        @endif
    </div>

    @if (! $slot->isEmpty())
        <div class="flex items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
