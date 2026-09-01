<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Client;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $orders = Order::with(['items.product', 'supplier', 'driver'])
            ->when($user->role === 'retailer', function($q) use ($user) {
                $q->where('client_id', $user->client_id);
            })
            ->when($user->role === 'driver', function($q) use ($user) {
                $q->where('driver_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $formatted = $orders->map(function($order) {
            return $this->formatOrder($order);
        });

        return response()->json([
            'success' => true,
            'data' => $formatted
        ]);
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'supplier', 'driver', 'client'])->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Commande introuvable'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatOrder($order)
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
            'notes' => 'nullable|string',
            'items' => 'required|array',
            'items.*.product_id' => 'required',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        $user = $request->user();
        $clientId = $user->client_id;

        if (!$clientId) {
            // Create fallback client if missing
            $client = Client::firstOrCreate(
                ['name' => $user->name],
                [
                    'phone' => $user->phone ?? '055000000',
                    'wilaya' => $user->wilaya ?? 'Alger',
                    'overdue_balance' => 0.00
                ]
            );
            $user->client_id = $client->id;
            $user->save();
            $clientId = $client->id;
        }

        $presellerId = $user->client?->preseller_id;

        DB::beginTransaction();
        try {
            $amount = 0.0;
            $itemsToCreate = [];

            foreach ($request->items as $itemData) {
                $product = Product::find($itemData['product_id']);
                if (!$product) {
                    return response()->json([
                        'success' => false,
                        'message' => "Le produit avec l'ID {$itemData['product_id']} est introuvable."
                    ], 404);
                }

                $qty = (int)$itemData['quantity'];
                $price = (float)$product->price;
                $total = $qty * $price;
                $amount += $total;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total' => $total,
                ];
            }

            // Auto-assign driver based on commune / tier dedicated driver
            $client = Client::find($clientId);
            $assignedDriver = $client ? \App\Services\CommuneAssignmentService::assignDriverForClient($client) : null;
            $scheduledDeliveryDate = $request->scheduled_delivery_date ?? now()->addDays(2)->toDateString();

            // Create Order
            $order = Order::create([
                'client_id' => $clientId,
                'preseller_id' => $presellerId,
                'driver_id' => $assignedDriver?->id,
                'supplier_id' => $request->supplier_id,
                'status' => 'Passée',
                'notes' => $request->notes,
                'scheduled_date' => $request->scheduled_date ?? now()->toDateString(),
                'scheduled_delivery_date' => $scheduledDeliveryDate,
                'amount' => $amount,
            ]);

            // Create Order Items and decrement stock
            foreach ($itemsToCreate as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);

                $product = Product::find($item['product_id']);
                if ($product->stock >= $item['quantity']) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Commande passée avec succès.',
                'order_id' => (string)$order->id
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur de base de données : ' . $e->getMessage()
            ], 500);
        }
    }

    public function cancel($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Commande introuvable.'
            ], 404);
        }

        if (in_array($order->status, ['En livraison', 'Livrées', 'Annulées'])) {
            return response()->json([
                'success' => false,
                'message' => "Impossible d'annuler cette commande car son statut est : {$order->status}."
            ], 400);
        }

        $order->status = 'Annulées';
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Commande annulée avec succès.'
        ]);
    }

    // Helper to format order response for Flutter mobile app
    private function formatOrder(Order $order)
    {
        $statusMap = [
            'En attente' => 'Passée',
            'Confirmées' => 'Confirmée',
            'En livraison' => 'En livraison',
            'Livrées' => 'Livrée',
            'Annulées' => 'Annulée'
        ];
        
        $status = $statusMap[$order->status] ?? $order->status;

        return [
            'id' => (string)$order->id,
            'supplier_name' => $order->supplier?->name ?? 'Distributeur Wissla',
            'created_at' => $order->created_at?->toIso8601String() ?? '',
            'status' => $status,
            'total_amount' => (float)$order->amount,
            'items_count' => $order->items->count(),
            'items' => $order->items->map(function($item) {
                return [
                    'product_id' => (string)$item->product_id,
                    'product_name' => $item->product?->name ?? 'Produit inconnu',
                    'quantity' => (int)$item->quantity,
                    'unit_price' => (float)$item->unit_price,
                    'subtotal' => (float)$item->total,
                ];
            })->toArray(),
            'driver_name' => $order->driver?->name,
            'scheduled_delivery_date' => $order->scheduled_delivery_date?->format('Y-m-d') ?? $order->scheduled_date?->format('Y-m-d'),
            'eta' => $order->status === 'En livraison' ? 'Livraison prévue le ' . ($order->scheduled_delivery_date?->format('d/m/Y') ?? 'très bientôt') : null,
            'payment_status' => 'En attente',
            'notes' => $order->notes,
        ];
    }
}
