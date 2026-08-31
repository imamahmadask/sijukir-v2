<x-app-layout title="Parkir Insidentil">
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">
        @if (isset($insidentil))
            @livewire('insidentil.insidentil-detail', ['insidentil' => $insidentil])
        @else
            @livewire('insidentil.insidentil-index')
        @endif
    </div>
</x-app-layout>
