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
        // Mock active drivers
        $drivers = collect([
            [
                'id' => 1,
                'name' => 'Ahmed Livreur',
                'status' => 'En route',
                'current_stop' => 'Superette El Amel (Alger)',
                'last_seen' => 'Il y a 1 min',
                'is_on_route' => true,
                'lat' => 36.752887,
                'lng' => 3.042048,
                'progress' => 60, // percentage
                'stops' => [
                    ['name' => 'Grossiste Plus', 'status' => 'done'],
                    ['name' => 'Superette El Amel', 'status' => 'current'],
                    ['name' => 'Boutique Nassim', 'status' => 'pending'],
                ]
            ],
            [
                'id' => 2,
                'name' => 'Salim Benali',
                'status' => 'Déviation',
                'current_stop' => 'Alimentation Générale (Blida)',
                'last_seen' => 'Il y a 3 min',
                'is_on_route' => false,
                'lat' => 36.47004,
                'lng' => 2.8277,
                'progress' => 33,
                'stops' => [
                    ['name' => 'Mini-Market', 'status' => 'done'],
                    ['name' => 'Alimentation Générale', 'status' => 'current'],
                ]
            ],
            [
                'id' => 3,
                'name' => 'Omar Toumi',
                'status' => 'En pause',
                'current_stop' => 'Aucune',
                'last_seen' => 'Il y a 15 min',
                'is_on_route' => true,
                'lat' => 36.7111,
                'lng' => 3.1843,
                'progress' => 100,
                'stops' => []
            ]
        ]);

        if ($this->searchDriver) {
            $drivers = $drivers->filter(function($driver) {
                return stripos($driver['name'], $this->searchDriver) !== false;
            });
        }

        return view('livewire.deliveries-tracking', [
            'drivers' => $drivers,
            'googleMapsKey' => env('GOOGLE_MAPS_API_KEY', 'PLACEHOLDER_KEY')
        ])->layout('layouts.app');
    }
}
