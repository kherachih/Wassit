<div class="space-y-6">
    @section('title', 'Gestion des Paiements')

    @if (session()->has('message'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Tabs -->
    <div class="border-b border-border">
        <nav class="-mb-px flex space-x-8">
            <button wire:click="$set('activeTab', 'today')" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-colors 
                {{ $activeTab == 'today' ? 'border-accent text-accent' : 'border-transparent text-text-secondary hover:text-text-primary hover:border-gray-300' }}">
                Paiements du Jour
                <span class="ml-2 bg-accent/10 text-accent py-0.5 px-2 rounded-full text-xs">2 Nouveau</span>
            </button>
            <button wire:click="$set('activeTab', 'history')" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-colors 
                {{ $activeTab == 'history' ? 'border-accent text-accent' : 'border-transparent text-text-secondary hover:text-text-primary hover:border-gray-300' }}">
                Historique
            </button>
            <button wire:click="$set('activeTab', 'balances')" class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm transition-colors 
                {{ $activeTab == 'balances' ? 'border-accent text-accent' : 'border-transparent text-text-secondary hover:text-text-primary hover:border-gray-300' }}">
                Soldes Clients (Impayés)
            </button>
        </nav>
    </div>

    <!-- Toolbar for History & Balances -->
    @if($activeTab != 'today')
    <div class="bg-card rounded-lg shadow-sm border border-border p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <input wire:model.live="searchClient" type="text" placeholder="Recherche Client..." class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
            @if($activeTab == 'history')
            <select wire:model.live="filterStatus" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent bg-white">
                <option value="">Tous les statuts</option>
                <option value="Validé">Validé</option>
                <option value="En attente">En attente</option>
            </select>
            <div class="flex items-center space-x-2">
                <input wire:model.live="dateFrom" type="date" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                <span class="text-text-secondary text-sm">au</span>
                <input wire:model.live="dateTo" type="date" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
            </div>
            @endif
        </div>
        <div class="flex space-x-2">
            <button wire:click="exportExcel" class="bg-background hover:bg-gray-200 border border-border text-text-primary px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </button>
            <button wire:click="exportPdf" class="bg-background hover:bg-gray-200 border border-border text-text-primary px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                PDF
            </button>
        </div>
    </div>
    @endif

    <!-- Content: Today's Payments -->
    @if($activeTab == 'today')
    <div class="bg-card rounded-lg shadow-sm border border-border overflow-hidden">
        <div class="p-4 border-b border-border bg-gray-50 flex items-center justify-between">
            <div class="flex items-center">
                <span class="w-2.5 h-2.5 rounded-full bg-success animate-pulse mr-2"></span>
                <h3 class="text-md font-semibold text-text-primary">En direct (Reverb)</h3>
            </div>
            <p class="text-sm text-text-secondary">Paiements collectés par les chauffeurs aujourd'hui</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-background">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">ID Paiement</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Heure</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Prévendeur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Méthode</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Montant (DA)</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Statut</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @forelse($todaysPayments as $payment)
                        <tr class="{{ $payment['status'] == 'En attente' ? 'bg-warning/5' : '' }}">
                            <td class="px-4 py-4 text-sm font-medium text-accent">{{ $payment['id'] }}</td>
                            <td class="px-4 py-4 text-sm text-text-secondary">{{ $payment['time'] }}</td>
                            <td class="px-4 py-4 text-sm text-text-primary font-medium">{{ $payment['client'] }}</td>
                            <td class="px-4 py-4 text-sm text-text-secondary">{{ $payment['preseller'] }}</td>
                            <td class="px-4 py-4 text-sm text-text-secondary">{{ $payment['method'] }}</td>
                            <td class="px-4 py-4 text-sm text-text-primary text-right font-bold">{{ number_format($payment['amount'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-4 text-center">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment['status'] == 'Validé' ? 'bg-success/10 text-success' : 'bg-warning/10 text-warning' }}">
                                    {{ $payment['status'] }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($payment['status'] == 'En attente')
                                    @hasanyrole('PREVENDEUR|COMPTABLE|ADMIN')
                                    <button wire:click="validatePayment('{{ $payment['id'] }}')" class="bg-success text-white px-3 py-1 rounded text-xs font-medium hover:bg-success/90 transition-colors">
                                        Valider
                                    </button>
                                    @endhasanyrole
                                @else
                                    <span class="text-text-secondary text-xs">Traité</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-text-secondary">Aucun paiement reçu aujourd'hui.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Content: History -->
    @if($activeTab == 'history')
    <div class="bg-card rounded-lg shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-background">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">ID Paiement</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Méthode</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Montant (DA)</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @foreach($history as $payment)
                        <tr>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $payment['date'] }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-accent">{{ $payment['id'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary">{{ $payment['client'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $payment['method'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary text-right font-medium">{{ number_format($payment['amount'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 inline-flex text-xs leading-4 font-semibold rounded-full bg-success/10 text-success">
                                    {{ $payment['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Content: Balances -->
    @if($activeTab == 'balances')
    <div class="bg-card rounded-lg shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-background">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Wilaya</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Total Facturé</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Total Payé</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Solde Impayé (DA)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @foreach($balances as $balance)
                        <tr class="{{ $balance['balance'] > 0 ? 'bg-danger/5' : '' }}">
                            <td class="px-4 py-3 text-sm font-bold text-text-primary">{{ $balance['client'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $balance['wilaya'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary text-right">{{ number_format($balance['total_invoiced'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary text-right">{{ number_format($balance['total_paid'], 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-right {{ $balance['balance'] > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($balance['balance'], 0, ',', ' ') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
