<?php

namespace App\Services;

use App\Models\User;
use App\Models\Client;
use App\Models\Order;

class CommuneAssignmentService
{
    /**
     * Find best driver for a client based on dedicated driver, commune, or wilaya.
     */
    public static function assignDriverForClient(Client $client): ?User
    {
        // 1. Dedicated driver for Gold / Silver tiers
        if ($client->dedicated_driver_id) {
            $dedicated = User::find($client->dedicated_driver_id);
            if ($dedicated && $dedicated->is_active) {
                return $dedicated;
            }
        }

        // 2. Look for drivers assigned to the client's commune
        $commune = $client->commune;
        if ($commune) {
            $drivers = User::role('LIVREUR')
                ->where('is_active', true)
                ->get()
                ->filter(function ($driver) use ($commune) {
                    $communes = $driver->assigned_communes ?? [];
                    return in_array($commune, $communes) || empty($communes);
                });

            if ($drivers->isNotEmpty()) {
                // Load balancing: pick driver with least active orders
                return $drivers->sortBy(function ($driver) {
                    return Order::where('driver_id', $driver->id)
                        ->whereIn('status', ['En attente', 'En livraison'])
                        ->count();
                })->first();
            }
        }

        // 3. Fallback: Any active driver in the client's Wilaya
        return User::role('LIVREUR')
            ->where('is_active', true)
            ->where('wilaya', $client->wilaya)
            ->first() ?? User::role('LIVREUR')->where('is_active', true)->first();
    }
}
