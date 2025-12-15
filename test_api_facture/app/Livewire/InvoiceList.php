<?php

namespace App\Livewire;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceList extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $invoices = Invoice::with(['school', 'payment'])
            ->when($this->search, function ($query) {
                $query->where('invoice_reference', 'like', '%' . $this->search . '%')
                    ->orWhere('nom_ecole', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.invoice-list', compact('invoices'));
    }
}
