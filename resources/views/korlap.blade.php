<x-app-layout title="Korlap">
    <div class="container grid px-6 mx-auto">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Data KORLAP
        </h2>

        <!-- Cards -->
        {{-- @livewire('korlap-index') --}}
        @if (isset($korlap))
            @livewire('korlap.korlap-detail', ['korlap' => $korlap])
        @else
            @livewire('korlap.korlap-index')
        @endif

    </div>
</x-app-layout>
