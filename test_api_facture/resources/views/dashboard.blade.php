<x-layout>
    <x-slot name="title">Dashboard - API Facturation</x-slot>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">📊 Dashboard</h2>
        <p class="text-gray-600">Vue d'ensemble de votre système de facturation</p>
    </div>

    @livewire('dashboard-stats')

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">📋 Dernières factures</h3>
                @livewire('recent-invoices')
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">💳 Derniers paiements</h3>
                @livewire('recent-payments')
            </div>
        </div>
    </div>
</x-layout>
