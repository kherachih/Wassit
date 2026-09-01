<?php

namespace App\Services;

use App\Models\Client;
use App\Models\CompanySetting;
use App\Models\Order;

class TieringService
{
    /**
     * Recalculate client sales total & update Tier (Bronze, Silver, Gold).
     */
    public static function updateClientTier(Client $client): string
    {
        // Calculate total completed order amount
        $totalSales = Order::where('client_id', $client->id)
            ->where('status', 'Livrées')
            ->sum('amount');

        $settings = CompanySetting::first();
        $silverThreshold = $settings ? $settings->silver_threshold : 500000.00;
        $goldThreshold = $settings ? $settings->gold_threshold : 1500000.00;

        $newTier = 'Bronze';
        if ($totalSales >= $goldThreshold) {
            $newTier = 'Gold';
        } elseif ($totalSales >= $silverThreshold) {
            $newTier = 'Silver';
        }

        $client->update([
            'total_sales' => $totalSales,
            'tier' => $newTier
        ]);

        return $newTier;
    }
}
