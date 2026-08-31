<x-app-layout title="Transaksi Non-Tunai">
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">
        @if (isset($merchant_id))
            @livewire('non-tunai.non-tunai-detail', ['merchant_id' => $merchant_id])
        @else
            @livewire('non-tunai.non-tunai-index')
        @endif
    </div>
</x-app-layout>
