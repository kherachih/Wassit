<div wire:poll.30s="updateKpis" class="space-y-6">
    @section('title', 'Tableau de Bord Administrateur')

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Commandes Aujourd'hui -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Commandes Aujourd'hui</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ number_format($kpiOrdersToday) }}</h3>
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

        <!-- CA Ce Mois -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">CA Ce Mois (DA)</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ number_format($kpiRevenueMonth, 0, ',', ' ') }}</h3>
                </div>
                <div class="p-3 bg-success/10 rounded-full text-success">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-success flex items-center font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    {{ $kpiRevenueGrowth }}%
                </span>
                <span class="text-text-secondary ml-2">vs mois dernier</span>
            </div>
        </div>

        <!-- Livreurs Actifs -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Livreurs Actifs</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ $kpiActiveDrivers }} / {{ $kpiTotalDrivers }}</h3>
                </div>
                <div class="p-3 bg-accent/10 rounded-full text-accent">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-accent flex items-center font-medium">
                    En direct via GPS
                </span>
            </div>
        </div>

        <!-- Impayés Critiques -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Impayés Critiques (DA)</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ number_format($kpiOverdueAmount, 0, ',', ' ') }}</h3>
                </div>
                <div class="p-3 bg-danger/10 rounded-full text-danger">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-danger flex items-center font-medium">
                    {{ $kpiOverdueClients }} clients
                </span>
                <span class="text-text-secondary ml-2">à relancer</span>
            </div>
        </div>
    </div>

    <!-- Charts & Map Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- CA Evolution Chart -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Évolution du CA (6 derniers mois)</h3>
            <div id="caChart" class="h-72 w-full" wire:ignore></div>
        </div>

        <!-- Alerts Panel -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 flex flex-col">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Alertes en Direct</h3>
            <div class="flex-1 overflow-y-auto space-y-4">
                @foreach($alerts as $alert)
                    <div class="flex items-start p-3 bg-{{ $alert['type'] }}/10 rounded-lg border border-{{ $alert['type'] }}/20">
                        <div class="mt-1 text-{{ $alert['type'] }}">
                            <span class="block w-2 h-2 rounded-full bg-{{ $alert['type'] }}"></span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-text-primary">{{ $alert['message'] }}</p>
                            <p class="text-xs text-text-secondary mt-1">{{ $alert['time'] }}</p>
                        </div>
                        <div class="ml-auto">
                            <a href="#" class="text-xs font-medium text-accent hover:underline">Voir</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-text-primary">Commandes Récentes</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm bg-background border border-border rounded-md text-text-primary hover:bg-gray-100">Toutes</button>
                    <button class="px-3 py-1 text-sm border border-transparent text-text-secondary hover:text-text-primary">En attente</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Client</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Wilaya</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Prévendeur</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase tracking-wider">Montant (DA)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-accent">{{ $order['id'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary">{{ $order['client'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $order['wilaya'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $order['preseller'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary text-right font-medium">{{ number_format($order['amount'], 0, ',', ' ') }}</td>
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

        <!-- Top Presellers -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Top Prévendeurs</h3>
            <div class="space-y-5">
                @foreach($topPresellers as $index => $preseller)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="text-sm font-bold text-text-secondary w-4">{{ $index + 1 }}</span>
                        <img class="h-8 w-8 rounded-full ml-3" src="https://ui-avatars.com/api/?name={{ urlencode($preseller['name']) }}&background=random" alt="">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-text-primary">{{ $preseller['name'] }}</p>
                            <p class="text-xs text-text-secondary">{{ $preseller['zone'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-text-primary">{{ number_format($preseller['amount'], 0, ',', ' ') }} DA</p>
                        <p class="text-xs text-text-secondary">{{ $preseller['orders'] }} cmd</p>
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

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        // Init ApexChart for CA Evolution
        var options = {
            series: [{
                name: 'CA Réalisé (DA)',
                data: [12000000, 13500000, 11000000, 14200000, 15000000, 15400000]
            }],
            chart: {
                type: 'area',
                height: 280,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif'
            },
            colors: ['#2e86de'],
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            xaxis: {
                categories: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: { formatter: function (value) { return (value / 1000000).toFixed(1) + "M"; } }
            }
        };

        var chart = new ApexCharts(document.querySelector("#caChart"), options);
        chart.render();
    });
</script>
@endpush
