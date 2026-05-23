<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class SupervisorDashboard extends Component
{
    use WithPagination;

    public $supervisorZone = 'Région Alger';
    public $kpiOrdersToday = 45;
    public $kpiOrdersGrowth = 5.2;
    
    public $kpiActiveDrivers = 3;
    public $kpiTotalDrivers = 4;

    public $kpiOverdueAmount = 450000;
    public $kpiOverdueClients = 3;

    public function updateKpis()
    {
        // Query DB here based on auth()->user()->id as supervisor_id
    }

    public function render()
    {
        $topPresellers = [
            ['name' => 'Karim Benali', 'zone' => 'Alger', 'progress' => 85, 'orders' => 45],
            ['name' => 'Yacine Merad', 'zone' => 'Blida', 'progress' => 70, 'orders' => 32],
        ];

        $recentOrders = [
            ['id' => 'ORD-001', 'client' => 'Superette El Amel', 'wilaya' => 'Alger', 'preseller' => 'Karim', 'status' => 'Livrées'],
            ['id' => 'ORD-002', 'client' => 'Grossiste Plus', 'wilaya' => 'Blida', 'preseller' => 'Yacine', 'status' => 'En livraison'],
        ];

        $alerts = [
            ['type' => 'danger', 'icon' => 'exclamation', 'message' => 'Livreur Ahmed hors itinéraire', 'time' => 'Il y a 2 min'],
            ['type' => 'warning', 'icon' => 'cash', 'message' => 'Paiement non validé (ORD-001)', 'time' => 'Il y a 15 min'],
        ];

        return view('livewire.supervisor-dashboard', [
            'topPresellers' => collect($topPresellers),
            'recentOrders' => collect($recentOrders),
            'alerts' => collect($alerts),
        ])->layout('layouts.app');
    }
}
