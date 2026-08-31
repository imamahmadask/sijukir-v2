<x-app-layout title="Analisa Rekap">
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">
        @if (request()->routeIs('analisa.bulan'))
            @livewire('analisa.analisa-rekap-korlap-bulan')
        @elseif(request()->routeIs('analisa.minggu'))
            @livewire('analisa.analisa-korlap-mingguan')
        @elseif(request()->routeIs('analisa.tahun'))
            @livewire('analisa.analisa-rekap-korlap-tahun')
        @elseif(request()->routeIs('analisa.potensi'))
            @livewire('analisa.analisa-korlap-with-potensi')
        @elseif(request()->routeIs('analisa.kategori'))
            @livewire('analisa.analisa-rekap-kategori')
        @endif
    </div>
</x-app-layout>
