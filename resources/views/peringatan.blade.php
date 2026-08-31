<x-app-layout title="Surat Peringatan & Klarifikasi">
    <div class="space-y-6">
        @if (isset($suratKlarifikasi))
            @livewire('klarifikasi.klarifikasi-detail', ['suratKlarifikasi' => $suratKlarifikasi])
        @else
            @livewire('klarifikasi.klarifikasi-index')
        @endif
    </div>
</x-app-layout>

