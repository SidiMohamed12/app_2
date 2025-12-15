<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📄 Liste des factures</h2>
        <a href="/factures/creer" wire:navigate class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            + Nouvelle facture
        </a>
    </div>

    <!-- Barre de recherche -->
    <div class="mb-6">
        <input type="text" wire:model.live="search" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
               placeholder="🔍 Rechercher par référence ou école...">
    </div>

    <!-- Table des factures -->
    @if($invoices->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Référence</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">École</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Montant</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Services</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Statut</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Paiement</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($invoices as $invoice)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono text-gray-900">{{ $invoice->reference }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $invoice->school->nom_ecole }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ number_format($invoice->montant, 2) }} MRU</td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($invoice->services as $service)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">{{ $service }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    @if($invoice->statut === 'paid') bg-green-100 text-green-800
                                    @elseif($invoice->statut === 'refused') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    @if($invoice->statut === 'paid') ✅ Payée
                                    @elseif($invoice->statut === 'refused') ❌ Refusée
                                    @else ⏳ En attente
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                @if($invoice->payment)
                                    <div class="text-xs">
                                        <div class="font-mono">{{ $invoice->payment->code_transaction }}</div>
                                        @if($invoice->payment->banque)
                                            <div class="text-gray-500">{{ $invoice->payment->banque }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $invoices->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">📄</div>
            <p class="text-gray-500 text-lg">Aucune facture trouvée</p>
            @if($search)
                <button wire:click="$set('search', '')" class="mt-4 text-indigo-600 hover:text-indigo-800">
                    Réinitialiser la recherche
                </button>
            @else
                <a href="/factures/creer" wire:navigate class="mt-4 inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Créer votre première facture
                </a>
            @endif
        </div>
    @endif
</div>
