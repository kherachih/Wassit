<?php

namespace App\Livewire;

use Livewire\Component;

class PresellerDashboard extends Component
{
    public $myOrdersToday = 0;
    public $myActiveDrivers = 0;
    public $pendingPaymentsCount = 0;

    public function render()
    {
        $presellerId = auth()->id();
        $today = \Carbon\Carbon::today();

        // Count stats
        $this->myOrdersToday = \App\Models\Order::where('preseller_id', $presellerId)->whereDate('created_at', $today)->count();
        $this->myActiveDrivers = \App\Models\User::role('LIVREUR')->where('preseller_id', $presellerId)->where('driver_status', '!=', 'En pause')->count();
        $this->pendingPaymentsCount = \App\Models\Payment::where('preseller_id', $presellerId)->where('status', 'En attente')->count();

        // Pending payments for my clients
        $pendingPayments = \App\Models\Payment::with('client')
            ->where('preseller_id', $presellerId)
            ->where('status', 'En attente')
            ->latest()
            ->get()
            ->map(function($payment) {
                return [
                    'id' => $payment->formatted_id,
                    'client' => $payment->client->name,
                    'amount' => $payment->amount
                ];
            });

        // My recent orders
        $myRecentOrders = \App\Models\Order::with('client')
            ->where('preseller_id', $presellerId)
            ->latest()
            ->take(5)
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->formatted_id,
                    'client' => $order->client->name,
                    'status' => $order->status
                ];
            });

        // Dynamic alert if there's any pending payment
        $alerts = [];
        if ($this->pendingPaymentsCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'cash',
                'message' => 'Paiement en attente de validation',
                'time' => 'Il y a 5 min'
            ];
        }

        return view('livewire.preseller-dashboard', [
            'pendingPayments' => collect($pendingPayments),
            'myRecentOrders' => collect($myRecentOrders),
            'alerts' => collect($alerts),
        ])->layout('layouts.app');
    }
}
