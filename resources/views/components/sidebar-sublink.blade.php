@props(['active' => false, 'href' => '#'])

<li class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200">
    <a href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center w-full text-sm transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 ' . ($active ? 'font-semibold text-gray-800 dark:text-gray-100' : ''),
        ]) }}>
        <span class="ml-4 w-full">{{ $slot }}</span>
    </a>
</li>
