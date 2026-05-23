<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class AdminDashboard extends Component
{
    use WithPagination;

    public $kpiOrdersToday = 145;
    public $kpiOrdersGrowth = 12.5;
    
    public $kpiRevenueMonth = 15400000; // DA
    public $kpiRevenueGrowth = 8.2;

    public $kpiActiveDrivers = 6;
    public $kpiTotalDrivers = 8;

    public $kpiOverdueAmount = 3200000;
    public $kpiOverdueClients = 14;

    // Real-time polling every 30s
    public function updateKpis()
    {
        // Query DB here when hooked up
        // $this->kpiOrdersToday = \App\Models\Order::whereDate('created_at', today())->count();
    }

    public function render()
    {
        $topPresellers = [
            ['name' => 'Karim Benali', 'zone' => 'Alger', 'progress' => 85, 'orders' => 45, 'amount' => 5400000],
            ['name' => 'Yacine Merad', 'zone' => 'Blida', 'progress' => 70, 'orders' => 32, 'amount' => 3200000],
            ['name' => 'Nassim Aït', 'zone' => 'Oran', 'progress' => 60, 'orders' => 28, 'amount' => 2800000],
        ];

        $recentOrders = [
            ['id' => 'ORD-001', 'client' => 'Superette El Amel', 'wilaya' => 'Alger', 'preseller' => 'Karim', 'amount' => 150000, 'status' => 'Livrées'],
            ['id' => 'ORD-002', 'client' => 'Grossiste Plus', 'wilaya' => 'Blida', 'preseller' => 'Yacine', 'amount' => 450000, 'status' => 'En livraison'],
            ['id' => 'ORD-003', 'client' => 'Alimentation Générale', 'wilaya' => 'Oran', 'preseller' => 'Nassim', 'amount' => 80000, 'status' => 'Confirmées'],
        ];

        $alerts = [
            ['type' => 'danger', 'icon' => 'exclamation', 'message' => 'Livreur Ahmed hors itinéraire', 'time' => 'Il y a 2 min'],
            ['type' => 'warning', 'icon' => 'cash', 'message' => 'Paiement non validé (ORD-001)', 'time' => 'Il y a 15 min'],
            ['type' => 'accent', 'icon' => 'user-add', 'message' => 'Nouveau distributeur (Oran)', 'time' => 'Il y a 1h'],
        ];

        return view('livewire.admin-dashboard', [
            'topPresellers' => collect($topPresellers),
            'recentOrders' => collect($recentOrders),
            'alerts' => collect($alerts),
        ])->layout('layouts.app');
    }
}
