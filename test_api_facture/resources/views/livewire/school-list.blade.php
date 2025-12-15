<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">🏫 Liste des écoles</h2>
        <div class="text-sm text-gray-600">Total: {{ $schools->total() }}</div>
    </div>

    <!-- Barre de recherche -->
    <div class="mb-6">
        <input type="text" wire:model.live="search" 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
               placeholder="🔍 Rechercher une école...">
    </div>

    <!-- Liste des écoles -->
    @if($schools->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($schools as $school)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="font-bold text-lg text-gray-800">{{ $school->nom_ecole }}</h3>
                        <span class="px-2 py-1 text-xs rounded-full {{ $school->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $school->is_active ? '✅ Active' : '⏸️ Inactive' }}
                        </span>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600">
                        @if($school->email)
                            <div class="flex items-center gap-2">
                                <span>📧</span>
                                <span class="truncate">{{ $school->email }}</span>
                            </div>
                        @endif
                        
                        @if($school->telephone)
                            <div class="flex items-center gap-2">
                                <span>📱</span>
                                <span>{{ $school->telephone }}</span>
                            </div>
                        @endif

                        <div class="flex items-center gap-2 pt-2 border-t">
                            <span>📄</span>
                            <span class="font-semibold">{{ $school->invoices_count }} facture(s)</span>
                        </div>

                        @if($school->webhook_url)
                            <div class="flex items-center gap-2 text-xs">
                                <span>🔗</span>
                                <span class="truncate text-indigo-600">Webhook configuré</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $schools->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">🏫</div>
            <p class="text-gray-500 text-lg">Aucune école trouvée</p>
            @if($search)
                <button wire:click="$set('search', '')" class="mt-4 text-indigo-600 hover:text-indigo-800">
                    Réinitialiser la recherche
                </button>
            @endif
        </div>
    @endif
</div>
