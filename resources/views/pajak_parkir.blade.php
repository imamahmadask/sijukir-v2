<x-app-layout title="Pajak Parkir">
    <div class="space-y-6">
        @if (isset($pajakParkirId))
            @livewire('pajak-parkir.pajak-parkir-detail', ['id' => $pajakParkirId])
        @elseif(isset($editId))
            @livewire('pajak-parkir.pajak-parkir-edit', ['id' => $editId])
        @elseif(isset($isCreate))
            @livewire('pajak-parkir.pajak-parkir-create')
        @else
            @livewire('pajak-parkir.pajak-parkir-index')
        @endif
    </div>
</x-app-layout>
