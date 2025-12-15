<?php

namespace App\Livewire;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\School;
use Livewire\Component;

class DashboardStats extends Component
{
    public function render()
    {
        $stats = [
            'total_invoices' => Invoice::count(),
            'total_amount' => Invoice::sum('montant'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'confirmed_payments' => Payment::where('status', 'confirmed')->count(),
            'refused_payments' => Payment::where('status', 'refused')->count(),
            'total_schools' => School::where('is_active', true)->count(),
        ];

        return view('livewire.dashboard-stats', compact('stats'));
    }
}
