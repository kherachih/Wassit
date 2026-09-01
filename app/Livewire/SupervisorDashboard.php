<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class SupervisorDashboard extends Component
{
    use WithPagination;

    public $supervisorZone = '';
    public $kpiOrdersToday = 0;
    public $kpiOrdersGrowth = 0.0;
    
    public $kpiActiveDrivers = 0;
    public $kpiTotalDrivers = 0;

    public $kpiOverdueAmount = 0.0;
    public $kpiOverdueClients = 0;

    public function mount()
    {
        $this->supervisorZone = auth()->user()->wilaya ?? 'Région Alger';
        $this->updateKpis();
    }

    public function updateKpis()
    {
        $supervisorId = auth()->id();
        $presellerIds = \App\Models\User::where('supervisor_id', $supervisorId)->pluck('id');

        $today = \Carbon\Carbon::today();
        $yesterday = \Carbon\Carbon::yesterday();

        // Team Orders Today
        $ordersToday = \App\Models\Order::whereIn('preseller_id', $presellerIds)->whereDate('created_at', $today)->count();
        $ordersYesterday = \App\Models\Order::whereIn('preseller_id', $presellerIds)->whereDate('created_at', $yesterday)->count();
        $this->kpiOrdersToday = $ordersToday;
        $this->kpiOrdersGrowth = $ordersYesterday > 0 ? round((($ordersToday - $ordersYesterday) / $ordersYesterday) * 100, 1) : ($ordersToday > 0 ? 100.0 : 0.0);

        // Drivers of their team
        $this->kpiActiveDrivers = \App\Models\User::role('LIVREUR')
            ->whereIn('preseller_id', $presellerIds)
            ->where('driver_status', '!=', 'En pause')
            ->count();
        $this->kpiTotalDrivers = \App\Models\User::role('LIVREUR')
            ->whereIn('preseller_id', $presellerIds)
            ->count();

        // Clients under their team
        $clientIds = \App\Models\Order::whereIn('preseller_id', $presellerIds)->pluck('client_id')->unique();
        $this->kpiOverdueAmount = \App\Models\Client::whereIn('id', $clientIds)->sum('overdue_balance');
        $this->kpiOverdueClients = \App\Models\Client::whereIn('id', $clientIds)->where('overdue_balance', '>', 0)->count();
    }

    public function render()
    {
        $supervisorId = auth()->id();
        $presellerIds = \App\Models\User::where('supervisor_id', $supervisorId)->pluck('id');

        // Top Presellers under this supervisor
        $topPresellers = \App\Models\User::role('PREVENDEUR')
            ->where('supervisor_id', $supervisorId)
            ->withCount(['ordersAsPreseller as orders'])
            ->get()
            ->map(function($user) {
                return [
                    'name' => $user->name,
                    'zone' => $user->wilaya ?? 'Alger',
                    'progress' => min(100, intval(($user->orders / 10) * 100)) ?: 0, // mock target of 10 orders
                    'orders' => $user->orders,
                ];
            })
            ->sortByDesc('orders')
            ->values();

        // Recent Orders of their team
        $recentOrders = \App\Models\Order::with(['client', 'preseller'])
            ->whereIn('preseller_id', $presellerIds)
            ->latest()
            ->take(5)
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->formatted_id,
                    'client' => $order->client->name,
                    'wilaya' => $order->client->wilaya,
                    'preseller' => $order->preseller->name ?? 'N/A',
                    'status' => $order->status
                ];
            });

        // Team Alerts
        $alerts = [];
        $deviatedDriver = \App\Models\User::role('LIVREUR')
            ->whereIn('preseller_id', $presellerIds)
            ->where('driver_status', 'Déviation')
            ->first();
        if ($deviatedDriver) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'exclamation',
                'message' => "Livreur {$deviatedDriver->name} hors itinéraire",
                'time' => 'Il y a 2 min'
            ];
        }
        $pendingPayment = \App\Models\Payment::whereIn('preseller_id', $presellerIds)
            ->where('status', 'En attente')
            ->first();
        if ($pendingPayment) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'cash',
                'message' => "Paiement non validé ({$pendingPayment->formatted_id})",
                'time' => 'Il y a 15 min'
            ];
        }

        return view('livewire.supervisor-dashboard', [
            'topPresellers' => collect($topPresellers),
            'recentOrders' => collect($recentOrders),
            'alerts' => collect($alerts),
        ])->layout('layouts.app');
    }
}
