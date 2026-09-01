<?php

namespace App\Livewire;

use Livewire\Component;

class DeliveriesTracking extends Component
{
    public $searchDriver = '';
    public $selectedDriverId = null;

    // Simulated real-time polling every 15s
    public function refreshLocations()
    {
        // Query DB for updated GPS coords
    }

    public function selectDriver($id)
    {
        $this->selectedDriverId = $id;
        // Dispatch browser event to center map on driver
        $this->dispatch('focus-driver-map', id: $id);
    }

    public function render()
    {
        // Query active drivers (users with role LIVREUR)
        $driversQuery = \App\Models\User::role('LIVREUR');

        if ($this->searchDriver) {
            $driversQuery->where('name', 'like', '%' . $this->searchDriver . '%');
        }

        $drivers = $driversQuery->get()->map(function($driver) {
            // Get today's orders for this driver to form stops
            $orders = \App\Models\Order::with('client')
                ->where('driver_id', $driver->id)
                ->whereDate('scheduled_date', \Carbon\Carbon::today())
                ->get();

            $stops = $orders->map(function($order) {
                $status = 'pending';
                if ($order->status === 'Livrées') {
                    $status = 'done';
                } elseif ($order->status === 'En livraison') {
                    $status = 'current';
                }
                return [
                    'name' => $order->client->name,
                    'status' => $status,
                ];
            })->toArray();

            // Calculate last seen string
            $lastSeenStr = 'En attente';
            if ($driver->last_seen) {
                $diff = $driver->last_seen->diffInMinutes();
                $lastSeenStr = $diff == 0 ? "À l'instant" : "Il y a $diff min";
            }

            return [
                'id' => $driver->id,
                'name' => $driver->name,
                'status' => $driver->driver_status ?? 'En pause',
                'current_stop' => $driver->current_stop ?? 'Aucune',
                'last_seen' => $lastSeenStr,
                'is_on_route' => $driver->is_on_route,
                'lat' => $driver->lat ?? 36.752887,
                'lng' => $driver->lng ?? 3.042048,
                'progress' => $driver->progress,
                'stops' => $stops,
            ];
        });

        return view('livewire.deliveries-tracking', [
            'drivers' => collect($drivers),
            'googleMapsKey' => env('GOOGLE_MAPS_API_KEY', 'PLACEHOLDER_KEY')
        ])->layout('layouts.app');
    }
}
