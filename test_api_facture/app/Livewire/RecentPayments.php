<?php

namespace App\Livewire;

use App\Models\Payment;
use Livewire\Component;

class RecentPayments extends Component
{
    public function render()
    {
        $payments = Payment::with(['invoice'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('livewire.recent-payments', compact('payments'));
    }
}
