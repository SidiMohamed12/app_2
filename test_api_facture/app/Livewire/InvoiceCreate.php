<?php

namespace App\Livewire;

use App\Models\School;
use App\Services\InvoiceService;
use Livewire\Component;

class InvoiceCreate extends Component
{
    public $school_id = '';
    public $date;
    public $montant;
    public $services = [''];

    public function mount()
    {
        $this->date = date('Y-m-d');
    }

    public function addService()
    {
        $this->services[] = '';
    }

    public function removeService($index)
    {
        unset($this->services[$index]);
        $this->services = array_values($this->services);
    }

    public function createInvoice(InvoiceService $invoiceService)
    {
        $this->validate([
            'school_id' => 'required|exists:schools,id',
            'date' => 'required|date',
            'montant' => 'required|numeric|min:0',
            'services' => 'required|array|min:1',
            'services.*' => 'required|string',
        ]);

        $school = School::findOrFail($this->school_id);

        $invoice = $invoiceService->createAndSendInvoice($school, [
            'nom_ecole' => $school->nom_ecole,
            'date' => $this->date,
            'montant' => $this->montant,
            'services' => array_filter($this->services),
        ]);

        session()->flash('success', 'Facture créée avec succès !');
        return redirect()->route('invoices.index');
    }

    public function render()
    {
        $schools = School::where('is_active', true)->get();
        return view('livewire.invoice-create', compact('schools'));
    }
}
