<div wire:poll.30s="updateKpis" class="space-y-6">
    @section('title', 'Tableau de Bord Superviseur')

    <!-- Banner -->
    <div class="bg-primary/5 border border-primary/20 rounded-lg p-4 flex items-center justify-between">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-primary mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <div>
                <h2 class="text-lg font-bold text-text-primary">Vue Superviseur — {{ $supervisorZone }}</h2>
                <p class="text-sm text-text-secondary">Mon Équipe</p>
            </div>
        </div>
    </div>

    <!-- KPI Cards (No CA figures) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Commandes Aujourd'hui -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Commandes Mon Équipe</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ $kpiOrdersToday }}</h3>
                </div>
                <div class="p-3 bg-primary/10 rounded-full text-primary">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-success flex items-center font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    {{ $kpiOrdersGrowth }}%
                </span>
                <span class="text-text-secondary ml-2">vs hier</span>
            </div>
        </div>

        <!-- Livreurs Actifs -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Livreurs Équipe Actifs</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ $kpiActiveDrivers }} / {{ $kpiTotalDrivers }}</h3>
                </div>
                <div class="p-3 bg-accent/10 rounded-full text-accent">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-accent flex items-center font-medium">En direct via GPS</span>
            </div>
        </div>

        <!-- Impayés Équipe -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Impayés Clients Équipe</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ number_format($kpiOverdueAmount, 0, ',', ' ') }} DA</h3>
                </div>
                <div class="p-3 bg-danger/10 rounded-full text-danger">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-danger flex items-center font-medium">{{ $kpiOverdueClients }} clients</span>
                <span class="text-text-secondary ml-2">à relancer</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Map (Placeholder) -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 lg:col-span-2 flex flex-col h-96">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Livreurs de l'Équipe (Carte)</h3>
            <div class="flex-1 bg-gray-200 rounded-lg flex items-center justify-center">
                <p class="text-gray-500">Google Maps Integration Here</p>
            </div>
        </div>

        <!-- Alerts -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 flex flex-col h-96">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Alertes Équipe</h3>
            <div class="flex-1 overflow-y-auto space-y-4">
                @foreach($alerts as $alert)
                    <div class="flex items-start p-3 bg-{{ $alert['type'] }}/10 rounded-lg border border-{{ $alert['type'] }}/20">
                        <div class="mt-1"><span class="block w-2 h-2 rounded-full bg-{{ $alert['type'] }}"></span></div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-text-primary">{{ $alert['message'] }}</p>
                            <p class="text-xs text-text-secondary mt-1">{{ $alert['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders (No CA) -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Commandes Récentes (Équipe)</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Client</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Wilaya</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Prévendeur</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-accent">{{ $order['id'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary">{{ $order['client'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $order['wilaya'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $order['preseller'] }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $order['status'] == 'Livrées' ? 'bg-success/10 text-success' : 
                                      ($order['status'] == 'En livraison' ? 'bg-accent/10 text-accent' : 'bg-warning/10 text-warning') }}">
                                    {{ $order['status'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Team Performance -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Performance Équipe</h3>
            <div class="space-y-5">
                @foreach($topPresellers as $preseller)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($preseller['name']) }}&background=random" alt="">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-text-primary">{{ $preseller['name'] }}</p>
                            <p class="text-xs text-text-secondary">{{ $preseller['zone'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-text-primary">{{ $preseller['orders'] }} cmd</p>
                    </div>
                </div>
                <div class="w-full bg-background rounded-full h-1.5 mt-2">
                    <div class="bg-accent h-1.5 rounded-full" style="width: {{ $preseller['progress'] }}%"></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
