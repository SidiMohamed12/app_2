<?php

namespace App\Livewire;

use App\Models\Payment;
use App\Services\PaymentService;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    
    // Modal properties
    public $showConfirmModal = false;
    public $showRefuseModal = false;
    public $selectedPaymentId = null;
    public $refusalReason = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    // Open confirm modal
    public function openConfirmModal($paymentId)
    {
        $this->selectedPaymentId = $paymentId;
        $this->showConfirmModal = true;
    }

    // Open refuse modal
    public function openRefuseModal($paymentId)
    {
        $this->selectedPaymentId = $paymentId;
        $this->refusalReason = '';
        $this->showRefuseModal = true;
    }

    // Close modals
    public function closeModals()
    {
        $this->showConfirmModal = false;
        $this->showRefuseModal = false;
        $this->selectedPaymentId = null;
        $this->refusalReason = '';
    }

    public function confirmPayment(PaymentService $paymentService)
    {
        if (!$this->selectedPaymentId) {
            return;
        }

        $payment = Payment::findOrFail($this->selectedPaymentId);
        
        if ($payment->status !== 'pending') {
            session()->flash('error', 'Ce paiement a déjà été traité.');
            $this->closeModals();
            return;
        }

        try {
            $paymentService->confirmPayment($payment);
            session()->flash('success', '✅ Paiement confirmé avec succès ! Notification envoyée à l\'école.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur: ' . $e->getMessage());
        }
        
        $this->closeModals();
    }

    public function refusePayment(PaymentService $paymentService)
    {
        if (!$this->selectedPaymentId) {
            return;
        }

        $payment = Payment::findOrFail($this->selectedPaymentId);
        
        if ($payment->status !== 'pending') {
            session()->flash('error', 'Ce paiement a déjà été traité.');
            $this->closeModals();
            return;
        }

        $reason = $this->refusalReason ?: 'Refusé depuis l\'interface';

        try {
            $paymentService->refusePayment($payment, $reason);
            session()->flash('success', '❌ Paiement refusé. Notification envoyée à l\'école.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur: ' . $e->getMessage());
        }
        
        $this->closeModals();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->resetPage();
    }

    public function render()
    {
        $payments = Payment::with(['invoice.school'])
            ->when($this->search, function ($query) {
                $query->where('code_transaction', 'like', '%' . $this->search . '%')
                    ->orWhereHas('invoice', function ($q) {
                        $q->where('invoice_reference', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.payment-list', compact('payments'));
    }
}
