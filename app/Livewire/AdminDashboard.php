<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class AdminDashboard extends Component
{
    use WithPagination;

    public $kpiOrdersToday = 0;
    public $kpiOrdersGrowth = 0.0;
    
    public $kpiRevenueMonth = 0.0; // DA
    public $kpiRevenueGrowth = 0.0;

    public $kpiActiveDrivers = 0;
    public $kpiTotalDrivers = 0;

    public $kpiOverdueAmount = 0.0;
    public $kpiOverdueClients = 0;

    public function mount()
    {
        $this->updateKpis();
    }

    // Real-time polling every 30s
    public function updateKpis()
    {
        $today = \Carbon\Carbon::today();
        $yesterday = \Carbon\Carbon::yesterday();

        // Orders Today
        $ordersToday = \App\Models\Order::whereDate('created_at', $today)->count();
        $ordersYesterday = \App\Models\Order::whereDate('created_at', $yesterday)->count();
        $this->kpiOrdersToday = $ordersToday;
        $this->kpiOrdersGrowth = $ordersYesterday > 0 ? round((($ordersToday - $ordersYesterday) / $ordersYesterday) * 100, 1) : ($ordersToday > 0 ? 100.0 : 0.0);

        // Revenue (validated payments or non-cancelled orders this month)
        $this->kpiRevenueMonth = \App\Models\Order::where('status', '!=', 'Annulées')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        
        $lastMonthRevenue = \App\Models\Order::where('status', '!=', 'Annulées')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('amount');
        
        $this->kpiRevenueGrowth = $lastMonthRevenue > 0 ? round((($this->kpiRevenueMonth - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : ($this->kpiRevenueMonth > 0 ? 100.0 : 0.0);

        // Drivers
        $this->kpiActiveDrivers = \App\Models\User::role('LIVREUR')->where('driver_status', '!=', 'En pause')->count();
        $this->kpiTotalDrivers = \App\Models\User::role('LIVREUR')->count();

        // Overdue Clients
        $this->kpiOverdueAmount = \App\Models\Client::sum('overdue_balance');
        $this->kpiOverdueClients = \App\Models\Client::where('overdue_balance', '>', 0)->count();
    }

    public function render()
    {
        // Top Presellers
        $topPresellers = \App\Models\User::role('PREVENDEUR')
            ->withSum(['ordersAsPreseller as amount' => function($q) {
                $q->where('status', '!=', 'Annulées');
            }], 'amount')
            ->withCount(['ordersAsPreseller as orders'])
            ->get()
            ->map(function($user) {
                $amt = $user->amount ?? 0;
                return [
                    'name' => $user->name,
                    'zone' => $user->wilaya ?? 'Algérie',
                    'progress' => min(100, intval(($amt / 1000000) * 100)) ?: 0,
                    'orders' => $user->orders,
                    'amount' => $amt
                ];
            })
            ->sortByDesc('amount')
            ->values()
            ->take(3);

        // Recent Orders
        $recentOrders = \App\Models\Order::with(['client', 'preseller'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->formatted_id,
                    'client' => $order->client->name,
                    'wilaya' => $order->client->wilaya,
                    'preseller' => $order->preseller->name ?? 'N/A',
                    'amount' => $order->amount,
                    'status' => $order->status
                ];
            });

        // Alerts dynamically built from DB
        $alerts = [];

        // Magasinier loading discrepancy alert
        $discrepancyLog = \App\Models\MagasinierLog::where('discrepancy_alert', true)->latest()->first();
        if ($discrepancyLog) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'exclamation',
                'message' => "Écart de chargement Magasinier (Commande #{$discrepancyLog->order_id}): Chargé {$discrepancyLog->loaded_qty} / Demandé {$discrepancyLog->ordered_qty}",
                'time' => $discrepancyLog->created_at->diffForHumans()
            ];
        }

        $deviatedDriver = \App\Models\User::role('LIVREUR')->where('driver_status', 'Déviation')->first();
        if ($deviatedDriver) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'exclamation',
                'message' => "Livreur {$deviatedDriver->name} hors itinéraire",
                'time' => 'Il y a 2 min'
            ];
        }
        $pendingPayment = \App\Models\Payment::where('status', 'En attente')->first();
        if ($pendingPayment) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'cash',
                'message' => "Paiement non validé ({$pendingPayment->id})",
                'time' => 'Il y a 15 min'
            ];
        }
        $newestClient = \App\Models\Client::latest()->first();
        if ($newestClient) {
            $alerts[] = [
                'type' => 'accent',
                'icon' => 'user-add',
                'message' => "Nouveau distributeur ({$newestClient->wilaya})",
                'time' => 'Il y a 1h'
            ];
        }

        // 6-Month Chart Data
        $chartData = [];
        $chartCategories = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->translatedFormat('M'); // Jan, Fév, etc.
            $revenue = \App\Models\Order::where('status', '!=', 'Annulées')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('amount');
            $chartData[] = floatval($revenue);
            $chartCategories[] = ucfirst($monthName);
        }

        return view('livewire.admin-dashboard', [
            'topPresellers' => collect($topPresellers),
            'recentOrders' => collect($recentOrders),
            'alerts' => collect($alerts),
            'chartData' => $chartData,
            'chartCategories' => $chartCategories,
        ])->layout('layouts.app');
    }
}
