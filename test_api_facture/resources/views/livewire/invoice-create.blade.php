<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">📝 Créer une nouvelle facture</h2>
            <a href="/factures" wire:navigate class="text-indigo-600 hover:text-indigo-800">← Retour à la liste</a>
        </div>

        <form wire:submit="createInvoice">
            <!-- École -->
            <div class="mb-6">
                <label for="school_id" class="block text-sm font-medium text-gray-700 mb-2">🏫 École *</label>
                <select wire:model="school_id" id="school_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Sélectionner une école --</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}">{{ $school->nom_ecole }}</option>
                    @endforeach
                </select>
                @error('school_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Date -->
            <div class="mb-6">
                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">📅 Date *</label>
                <input type="date" wire:model="date" id="date" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Montant -->
            <div class="mb-6">
                <label for="montant" class="block text-sm font-medium text-gray-700 mb-2">💰 Montant (MRU) *</label>
                <input type="number" wire:model="montant" id="montant" step="0.01" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                       placeholder="Ex: 50000">
                @error('montant') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Services -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">🛍️ Services *</label>
                
                @foreach($services as $index => $service)
                    <div class="flex gap-2 mb-2">
                        <input type="text" wire:model="services.{{ $index }}" 
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="Ex: Scolarité, Cantine, Transport...">
                        @if($index > 0)
                            <button type="button" wire:click="removeService({{ $index }})"
                                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                ✕
                            </button>
                        @endif
                    </div>
                @endforeach

                <button type="button" wire:click="addService"
                        class="mt-2 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    + Ajouter un service
                </button>
                @error('services') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Boutons -->
            <div class="flex gap-3">
                <button type="submit" 
                        class="flex-1 px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                    ✅ Créer la facture
                </button>
                <a href="/factures" wire:navigate
                   class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold text-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
