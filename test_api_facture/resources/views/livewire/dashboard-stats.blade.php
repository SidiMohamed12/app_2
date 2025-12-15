<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0"><div class="text-3xl">Ì≥Ñ</div></div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Factures</dt>
                        <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_invoices'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0"><div class="text-3xl">Ì≤∞</div></div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Montant Total</dt>
                        <dd class="text-3xl font-semibold text-gray-900">{{ number_format($stats['total_amount'], 0, ',', ' ') }} MRU</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0"><div class="text-3xl">Ìø´</div></div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">√âcoles Actives</dt>
                        <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_schools'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0"><div class="text-3xl">‚è≥</div></div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">En Attente</dt>
                        <dd class="text-3xl font-semibold text-yellow-600">{{ $stats['pending_payments'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0"><div class="text-3xl">‚úÖ</div></div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Confirm√©s</dt>
                        <dd class="text-3xl font-semibold text-green-600">{{ $stats['confirmed_payments'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0"><div class="text-3xl">‚ùå</div></div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Refus√©s</dt>
                        <dd class="text-3xl font-semibold text-red-600">{{ $stats['refused_payments'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
