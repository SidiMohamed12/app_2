<x-layout>
    <x-slot name="title">Factures - API Facturation</x-slot>

    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">📄 Factures</h2>
            <p class="text-gray-600">Gérez vos factures scolaires</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
            + Nouvelle facture
        </a>
    </div>

    @livewire('invoice-list')
</x-layout>
