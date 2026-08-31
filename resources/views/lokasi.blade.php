<x-app-layout title="Lokasi">
    <div class="space-y-6">
        @if (isset($lokasi))
            @livewire('lokasi.lokasi-detail', ['lokasi' => $lokasi, 'kordinat' => $kordinat])
        @else
            @livewire('lokasi.lokasi-index')
        @endif
    </div>
</x-app-layout>
