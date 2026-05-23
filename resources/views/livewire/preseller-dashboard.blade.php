<div class="space-y-6">
    @section('title', 'Tableau de Bord Prévendeur')

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Mes Commandes -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Mes Commandes (Aujourd'hui)</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ $myOrdersToday }}</h3>
                </div>
                <div class="p-3 bg-primary/10 rounded-full text-primary">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
        </div>

        <!-- Mes Livreurs -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Mes Livreurs Actifs</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ $myActiveDrivers }}</h3>
                </div>
                <div class="p-3 bg-accent/10 rounded-full text-accent">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
            </div>
        </div>

        <!-- Paiements en attente -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Paiements à valider</p>
                    <h3 class="text-2xl font-bold text-text-primary mt-1">{{ $pendingPaymentsCount }}</h3>
                </div>
                <div class="p-3 bg-warning/10 rounded-full text-warning">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 lg:col-span-2 flex flex-col">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Mes Commandes Récentes</h3>
            <div class="overflow-x-auto flex-1">
                <table class="min-w-full divide-y divide-border">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Client</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($myRecentOrders as $order)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-accent">{{ $order['id'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary">{{ $order['client'] }}</td>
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

        <!-- Pending Payments Action List -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 flex flex-col">
            <h3 class="text-lg font-semibold text-text-primary mb-4">Paiements (Mes Clients)</h3>
            <div class="flex-1 overflow-y-auto space-y-4">
                @foreach($pendingPayments as $payment)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                        <div>
                            <p class="text-sm font-medium text-text-primary">{{ $payment['client'] }}</p>
                            <p class="text-xs text-text-secondary">{{ number_format($payment['amount'], 0, ',', ' ') }} DA</p>
                        </div>
                        <button class="px-3 py-1 bg-success text-white text-xs font-medium rounded hover:bg-success/90 transition-colors">
                            Valider
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
