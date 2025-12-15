<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">&times;</button>
        </div>
    @endif

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">💳 Gestion des paiements</h2>
        <div class="flex items-center gap-4">
            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                ⏳ {{ $payments->where('status', 'pending')->count() }} en attente
            </span>
            <span class="text-sm text-gray-600">Total: {{ $payments->total() }}</span>
        </div>
    </div>

    <!-- Filtres -->
    <div class="flex flex-wrap gap-4 mb-6">
        <!-- Recherche -->
        <input type="text" wire:model.live.debounce.300ms="search" 
               class="flex-1 min-w-[250px] px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
               placeholder="🔍 Rechercher par code transaction ou référence facture...">

        <!-- Filtre statut -->
        <select wire:model.live="statusFilter" 
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-white">
            <option value="">📊 Tous les statuts</option>
            <option value="pending">⏳ En attente</option>
            <option value="confirmed">✅ Confirmés</option>
            <option value="refused">❌ Refusés</option>
        </select>

        @if($search || $statusFilter)
            <button wire:click="resetFilters" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                🔄 Réinitialiser
            </button>
        @endif
    </div>

    <!-- Table des paiements -->
    @if($payments->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Code Transaction</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Facture</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">École</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Montant</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Banque</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Statut</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50 {{ $payment->status === 'pending' ? 'bg-yellow-50' : '' }}">
                            <td class="px-4 py-3">
                                <span class="font-mono text-sm font-semibold text-gray-900">{{ $payment->code_transaction }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-sm text-indigo-600">{{ $payment->invoice->invoice_reference ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $payment->invoice->school->nom_ecole ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-sm font-bold text-gray-900">{{ number_format($payment->montant_payement, 2) }} MRU</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($payment->banque)
                                    <span class="px-2 py-1 rounded text-xs font-bold uppercase
                                        @if($payment->banque === 'bankily') bg-green-100 text-green-800
                                        @elseif($payment->banque === 'sedad') bg-blue-100 text-blue-800
                                        @else bg-purple-100 text-purple-800
                                        @endif">
                                        {{ $payment->banque }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    @if($payment->status === 'confirmed') bg-green-100 text-green-800
                                    @elseif($payment->status === 'refused') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    @if($payment->status === 'confirmed') ✅ Confirmé
                                    @elseif($payment->status === 'refused') ❌ Refusé
                                    @else ⏳ En attente
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($payment->status === 'pending')
                                    <div class="flex justify-center gap-2">
                                        <button wire:click="openConfirmModal({{ $payment->id }})"
                                                class="px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm font-medium flex items-center gap-1">
                                            ✅ Accepter
                                        </button>
                                        <button wire:click="openRefuseModal({{ $payment->id }})"
                                                class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm font-medium flex items-center gap-1">
                                            ❌ Refuser
                                        </button>
                                    </div>
                                @else
                                    <div class="text-center text-gray-400 text-sm">
                                        @if($payment->status === 'confirmed')
                                            <span class="text-green-600">Traité ✓</span>
                                        @else
                                            <span class="text-red-600">Traité ✓</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $payments->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">💳</div>
            <p class="text-gray-500 text-lg">Aucun paiement trouvé</p>
            @if($search || $statusFilter)
                <button wire:click="resetFilters" class="mt-4 text-indigo-600 hover:text-indigo-800">
                    Réinitialiser les filtres
                </button>
            @endif
        </div>
    @endif

    <!-- Modal de Confirmation -->
    @if($showConfirmModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all">
                <div class="text-center">
                    <div class="text-6xl mb-4">✅</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Confirmer le paiement ?</h3>
                    <p class="text-gray-600 mb-6">
                        Êtes-vous sûr de vouloir <strong class="text-green-600">accepter</strong> ce paiement ?
                        <br><br>
                        <span class="text-sm text-gray-500">Une notification sera automatiquement envoyée à l'école.</span>
                    </p>
                    
                    <div class="flex gap-3 justify-center">
                        <button wire:click="closeModals"
                                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
                            Annuler
                        </button>
                        <button wire:click="confirmPayment"
                                class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 font-medium flex items-center gap-2">
                            <span wire:loading.remove wire:target="confirmPayment">✅ Confirmer</span>
                            <span wire:loading wire:target="confirmPayment">⏳ Envoi...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal de Refus -->
    @if($showRefuseModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl p-6 max-w-md w-full mx-4 transform transition-all">
                <div class="text-center">
                    <div class="text-6xl mb-4">❌</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Refuser le paiement ?</h3>
                    <p class="text-gray-600 mb-4">
                        Êtes-vous sûr de vouloir <strong class="text-red-600">refuser</strong> ce paiement ?
                    </p>
                    
                    <!-- Raison du refus -->
                    <div class="mb-6 text-left">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Raison du refus (optionnel)</label>
                        <textarea wire:model="refusalReason" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                  placeholder="Ex: Montant incorrect, Transaction invalide..."></textarea>
                    </div>

                    <p class="text-sm text-gray-500 mb-6">
                        Une notification de refus sera automatiquement envoyée à l'école.
                    </p>
                    
                    <div class="flex gap-3 justify-center">
                        <button wire:click="closeModals"
                                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
                            Annuler
                        </button>
                        <button wire:click="refusePayment"
                                class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 font-medium flex items-center gap-2">
                            <span wire:loading.remove wire:target="refusePayment">❌ Refuser</span>
                            <span wire:loading wire:target="refusePayment">⏳ Envoi...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
