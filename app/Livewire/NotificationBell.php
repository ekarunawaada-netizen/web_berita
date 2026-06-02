<?php

namespace App\Livewire;

use Livewire\Component;

class NotificationBell extends Component
{
    public int $count = 0;

    public function render()
    {
        return view('livewire.notification-bell');
    }
}
