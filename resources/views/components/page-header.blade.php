@props(['title', 'eyebrow' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6']) }}>
    <div>
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ $title }}
        </h2>
        @if ($description)
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                {{ $description }}
            </p>
        @endif
    </div>

    @if (! $slot->isEmpty())
        <div class="flex flex-wrap items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
