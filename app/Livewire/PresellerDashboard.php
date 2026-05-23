<?php

namespace App\Livewire;

use Livewire\Component;

class PresellerDashboard extends Component
{
    public $myOrdersToday = 12;
    public $myActiveDrivers = 1;
    public $pendingPaymentsCount = 3;

    public function render()
    {
        $pendingPayments = [
            ['id' => 'PAY-010', 'client' => 'Superette El Amel', 'amount' => 45000],
            ['id' => 'PAY-011', 'client' => 'Alimentation Générale', 'amount' => 120000],
        ];

        $myRecentOrders = [
            ['id' => 'ORD-001', 'client' => 'Superette El Amel', 'status' => 'Livrées'],
            ['id' => 'ORD-003', 'client' => 'Alimentation Générale', 'status' => 'Confirmées'],
        ];

        $alerts = [
            ['type' => 'warning', 'icon' => 'cash', 'message' => 'Paiement en attente de validation', 'time' => 'Il y a 5 min'],
        ];

        return view('livewire.preseller-dashboard', [
            'pendingPayments' => collect($pendingPayments),
            'myRecentOrders' => collect($myRecentOrders),
            'alerts' => collect($alerts),
        ])->layout('layouts.app');
    }
}
