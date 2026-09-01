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
        $order = \App\Models\Order::with(['client', 'preseller', 'items.product'])->find($orderId);
        if (!$order) return;

        $items = $order->items->map(function($item) {
            return [
                'product_name' => $item->product->name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total' => $item->total,
            ];
        })->toArray();

        $timeline = [
            ['status' => 'Créée', 'date' => $order->created_at->format('Y-m-d H:i'), 'by' => $order->preseller->name ?? 'Prévendeur'],
        ];
        if (in_array($order->status, ['Confirmées', 'En livraison', 'Livrées'])) {
            $timeline[] = ['status' => 'Confirmée', 'date' => $order->updated_at->format('Y-m-d H:i'), 'by' => 'Système'];
        }
        if (in_array($order->status, ['En livraison', 'Livrées'])) {
            $timeline[] = ['status' => 'En livraison', 'date' => $order->updated_at->format('Y-m-d H:i'), 'by' => $order->driver->name ?? 'Livreur'];
        }
        if ($order->status == 'Livrées') {
            $timeline[] = ['status' => 'Livrée', 'date' => $order->updated_at->format('Y-m-d H:i'), 'by' => $order->driver->name ?? 'Livreur'];
        }

        $this->selectedOrder = [
            'id' => $order->formatted_id,
            'client' => $order->client->name,
            'wilaya' => $order->client->wilaya,
            'preseller' => $order->preseller->name ?? 'N/A',
            'amount' => $order->amount,
            'status' => $order->status,
            'items' => $items,
            'timeline' => $timeline,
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
            'newOrder.client_id' => 'required|exists:clients,id',
            'newOrder.scheduled_date' => 'required|date',
            'newOrder.items.*.product_id' => 'required|exists:products,id',
            'newOrder.items.*.quantity' => 'required|numeric|min:1',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function() {
            // Find appropriate preseller (default to auth user, or first preseller in database if none)
            $presellerId = auth()->id();
            if (!auth()->user() || !auth()->user()->hasRole('PREVENDEUR')) {
                $p = \App\Models\User::role('PREVENDEUR')->first();
                $presellerId = $p ? $p->id : 1;
            }

            $order = \App\Models\Order::create([
                'client_id' => $this->newOrder['client_id'],
                'preseller_id' => $presellerId,
                'driver_id' => null,
                'status' => 'En attente',
                'notes' => $this->newOrder['notes'] ?? '',
                'scheduled_date' => $this->newOrder['scheduled_date'],
                'amount' => 0.00,
            ]);

            $total = 0;
            foreach ($this->newOrder['items'] as $item) {
                $p = \App\Models\Product::find($item['product_id']);
                if ($p) {
                    $itemTotal = floatval($p->price) * intval($item['quantity']);
                    $total += $itemTotal;
                    \App\Models\OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $p->id,
                        'quantity' => intval($item['quantity']),
                        'unit_price' => $p->price,
                        'total' => $itemTotal
                    ]);
                }
            }
            $order->update(['amount' => $total]);
        });
        
        $this->closeCreateModal();
        session()->flash('message', 'Commande créée avec succès.');
    }

    public function exportPdf()
    {
        if (empty($this->selectedOrders)) {
            return;
        }

        session()->flash('message', 'PDFs exportés avec succès. (Simulation)');
        $this->selectedOrders = [];
        $this->selectAll = false;
    }

    public function bulkConfirm()
    {
        if (empty($this->selectedOrders)) return;
        
        $rawIds = collect($this->selectedOrders)->map(fn($id) => intval(str_replace('ORD-', '', $id)))->toArray();
        \App\Models\Order::whereIn('id', $rawIds)->update(['status' => 'Confirmées']);
        
        session()->flash('message', count($this->selectedOrders) . ' commandes confirmées.');
        $this->selectedOrders = [];
        $this->selectAll = false;
    }

    public function bulkCancel()
    {
        if (empty($this->selectedOrders)) return;

        $rawIds = collect($this->selectedOrders)->map(fn($id) => intval(str_replace('ORD-', '', $id)))->toArray();
        \App\Models\Order::whereIn('id', $rawIds)->update(['status' => 'Annulées']);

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
        $query = \App\Models\Order::with(['client', 'preseller']);

        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $numericSearch = intval(str_replace('ORD-', '', $this->search));
            $query->where(function($q) use ($searchTerm, $numericSearch) {
                $q->where('id', $numericSearch)
                  ->orWhereHas('client', function($cq) use ($searchTerm) {
                      $cq->where('name', 'like', $searchTerm);
                  });
            });
        }
        
        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterWilaya) {
            $query->whereHas('client', function($cq) {
                $cq->where('wilaya', $this->filterWilaya);
            });
        }

        $orders = $query->latest()->get()->map(function($order) {
            return [
                'id' => $order->formatted_id,
                'date' => $order->scheduled_date->format('Y-m-d'),
                'client' => $order->client->name,
                'wilaya' => $order->client->wilaya,
                'preseller' => $order->preseller->name ?? 'N/A',
                'amount' => $order->amount,
                'status' => $order->status
            ];
        });

        if ($this->selectAll) {
            $this->selectedOrders = $orders->pluck('id')->map(fn($id) => (string)$id)->toArray();
        }

        $clients = \App\Models\Client::all()->map(function($c) {
            return ['id' => $c->id, 'name' => $c->name];
        })->toArray();

        $products = \App\Models\Product::where('is_active', true)->get()->map(function($p) {
            return ['id' => $p->id, 'name' => $p->name, 'price' => $p->price];
        })->toArray();

        return view('livewire.orders-management', [
            'orders' => $orders,
            'clients' => $clients,
            'products' => $products,
        ])->layout('layouts.app');
    }
}
