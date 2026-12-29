<?php

namespace App\Livewire\Pengaduan;

use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class UnreadBadge extends Component
{
    #[On('pengaduanRead')]
    public function refreshBadge(): void {}

    public function render()
    {
        $unreadCount = (Auth::check() && Auth::user()->role === 'admin')
            ? Pengaduan::unread()->count()
            : 0;

        return view('livewire.pengaduan.unread-badge', [
            'unreadCount' => $unreadCount,
        ]);
    }
}
