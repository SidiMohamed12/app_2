<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-800">📄 Dernières factures</h3>
        <a href="/factures" wire:navigate class="text-sm text-indigo-600 hover:text-indigo-800">Voir tout →</a>
    </div>

    @if($invoices->count() > 0)
        <div class="space-y-3">
            @foreach($invoices as $invoice)
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div class="flex-1">
                        <div class="font-mono text-sm font-semibold text-gray-800">{{ $invoice->reference }}</div>
                        <div class="text-xs text-gray-600">{{ $invoice->school->nom_ecole }}</div>
                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900">{{ number_format($invoice->montant, 0) }} MRU</div>
                        <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs font-medium
                            @if($invoice->statut === 'paid') bg-green-100 text-green-800
                            @elseif($invoice->statut === 'refused') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            @if($invoice->statut === 'paid') ✅ Payée
                            @elseif($invoice->statut === 'refused') ❌ Refusée
                            @else ⏳ En attente
                            @endif
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8 text-gray-500">
            <div class="text-4xl mb-2">📄</div>
            <p class="text-sm">Aucune facture</p>
        </div>
    @endif
</div>
