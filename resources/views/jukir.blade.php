<x-app-layout title="Jukir">
    <div class="space-y-6">
        @if (isset($jukir))
            @livewire('jukir.jukir-detail', ['jukir' => $jukir])
        @else
            @livewire('jukir.jukir-index')
        @endif
    </div>
</x-app-layout>
