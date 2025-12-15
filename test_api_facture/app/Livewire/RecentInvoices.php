<?php

namespace App\Livewire;

use App\Models\Invoice;
use Livewire\Component;

class RecentInvoices extends Component
{
    public function render()
    {
        $invoices = Invoice::with(['school', 'payment'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('livewire.recent-invoices', compact('invoices'));
    }
}
