<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class OrdersManagement extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $filterWilaya = '';
    public $filterPreseller = '';
    public $filterStatus = '';
    public $dateFrom = '';
    public $dateTo = '';

    // Modals
    public $showCreateModal = false;
    public $showDetailModal = false;
    
    // Order Detail State
    public $selectedOrder = null;

    // Bulk Actions
    public $selectedOrders = [];
    public $selectAll = false;

    // Create Order Form State
    public $newOrder = [
        'client_id' => '',
        'notes' => '',
        'scheduled_date' => '',
        'items' => [
            ['product_id' => '', 'quantity' => 1, 'unit_price' => 0]
        ]
    ];

    public function updatedSelectAll($value)
    {
        if ($value) {
            // Mock taking all current page IDs (In reality, fetch from current paginator)
            $this->selectedOrders = collect($this->getMockOrders())->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedOrders = [];
        }
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterWilaya', 'filterPreseller', 'filterStatus', 'dateFrom', 'dateTo']);
    }

    public function openDetailModal($orderId)
    {
        $orders = collect($this->getMockOrders());
        $this->selectedOrder = $orders->firstWhere('id', $orderId);
        
        // Mocking order items
        $this->selectedOrder['items'] = [
            ['product_name' => 'Boisson Gazeuse 1L', 'quantity' => 50, 'unit_price' => 120, 'total' => 6000],
            ['product_name' => 'Jus d\'Orange 2L', 'quantity' => 30, 'unit_price' => 200, 'total' => 6000],
        ];
        
        // Mocking timeline
        $this->selectedOrder['timeline'] = [
            ['status' => 'Créée', 'date' => '2023-10-25 09:00', 'by' => 'Karim Benali'],
            ['status' => 'Confirmée', 'date' => '2023-10-25 10:30', 'by' => 'Admin'],
            ['status' => 'En livraison', 'date' => '2023-10-26 08:15', 'by' => 'Livreur Ahmed'],
        ];

        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedOrder = null;
    }

    public function openCreateModal()
    {
        $this->reset('newOrder');
        $this->newOrder['items'] = [['product_id' => '', 'quantity' => 1, 'unit_price' => 0]];
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
    }

    public function addOrderItem()
    {
        $this->newOrder['items'][] = ['product_id' => '', 'quantity' => 1, 'unit_price' => 0];
    }

    public function removeOrderItem($index)
    {
        unset($this->newOrder['items'][$index]);
        $this->newOrder['items'] = array_values($this->newOrder['items']);
    }

    public function saveNewOrder()
    {
        $this->validate([
            'newOrder.client_id' => 'required',
            'newOrder.scheduled_date' => 'required|date',
            'newOrder.items.*.product_id' => 'required',
            'newOrder.items.*.quantity' => 'required|numeric|min:1',
        ]);

        // Logic to save order...
        // Order::create(...)
        
        $this->closeCreateModal();
        session()->flash('message', 'Commande créée avec succès.');
    }

    public function exportPdf()
    {
        if (empty($this->selectedOrders)) {
            return;
        }
        
        // Example DomPDF generation logic:
        // $pdf = PDF::loadView('pdf.bon_commande', ['orders' => $this->selectedOrders]);
        // return response()->streamDownload(fn () => print($pdf->output()), 'bons_commande.pdf');

        session()->flash('message', 'PDFs exportés avec succès. (Simulation)');
        $this->selectedOrders = [];
        $this->selectAll = false;
    }

    public function bulkConfirm()
    {
        if (empty($this->selectedOrders)) return;
        // Order::whereIn('id', $this->selectedOrders)->update(['status' => 'Confirmées']);
        session()->flash('message', count($this->selectedOrders) . ' commandes confirmées.');
        $this->selectedOrders = [];
        $this->selectAll = false;
    }

    public function bulkCancel()
    {
        if (empty($this->selectedOrders)) return;
        // Order::whereIn('id', $this->selectedOrders)->update(['status' => 'Annulées']);
        session()->flash('message', count($this->selectedOrders) . ' commandes annulées.');
        $this->selectedOrders = [];
        $this->selectAll = false;
    }

    private function getMockOrders()
    {
        return [
            ['id' => 'ORD-001', 'date' => '2023-10-26', 'client' => 'Superette El Amel', 'wilaya' => 'Alger', 'preseller' => 'Karim Benali', 'amount' => 150000, 'status' => 'En livraison'],
            ['id' => 'ORD-002', 'date' => '2023-10-26', 'client' => 'Grossiste Plus', 'wilaya' => 'Blida', 'preseller' => 'Yacine Merad', 'amount' => 450000, 'status' => 'Confirmées'],
            ['id' => 'ORD-003', 'date' => '2023-10-25', 'client' => 'Alimentation Générale', 'wilaya' => 'Oran', 'preseller' => 'Nassim Aït', 'amount' => 80000, 'status' => 'Livrées'],
            ['id' => 'ORD-004', 'date' => '2023-10-27', 'client' => 'Boutique Nassim', 'wilaya' => 'Alger', 'preseller' => 'Karim Benali', 'amount' => 30000, 'status' => 'En attente'],
        ];
    }

    public function render()
    {
        $orders = collect($this->getMockOrders());

        // Apply filters in memory for mock
        if ($this->search) {
            $orders = $orders->filter(function($order) {
                return stripos($order['id'], $this->search) !== false || stripos($order['client'], $this->search) !== false;
            });
        }
        if ($this->filterStatus) {
            $orders = $orders->where('status', $this->filterStatus);
        }
        if ($this->filterWilaya) {
            $orders = $orders->where('wilaya', $this->filterWilaya);
        }

        return view('livewire.orders-management', [
            'orders' => $orders,
            'clients' => [
                ['id' => 1, 'name' => 'Superette El Amel'],
                ['id' => 2, 'name' => 'Grossiste Plus']
            ],
            'products' => [
                ['id' => 1, 'name' => 'Boisson Gazeuse 1L', 'price' => 120],
                ['id' => 2, 'name' => 'Jus d\'Orange 2L', 'price' => 200]
            ],
        ])->layout('layouts.app');
    }
}
