<span wire:poll.60s>
    @if ($unreadCount > 0)
        <span
            class="inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full"
            title="{{ $unreadCount }} pengaduan belum dibaca">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    @endif
</span>
