<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class PaymentsManagement extends Component
{
    use WithPagination;

    // Filters
    public $searchClient = '';
    public $filterStatus = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $activeTab = 'today'; // today, history, balances

    // Real-time listener for new payments via Echo (Reverb)
    protected $listeners = ['echo:payments,PaymentReceived' => 'refreshPayments'];

    public function refreshPayments()
    {
        // Re-render to show new payments
    }

    public function validatePayment($paymentId)
    {
        $rawId = intval(str_replace('PAY-', '', $paymentId));
        $payment = \App\Models\Payment::find($rawId);
        
        if ($payment) {
            $comptable = \App\Models\User::role('COMPTABLE')->first();
            $validatorId = auth()->id() ?? ($comptable ? $comptable->id : null);

            $payment->update([
                'status' => 'Validé',
                'validated_by' => $validatorId,
                'validated_at' => now(),
            ]);

            // Recalculate client's overdue balance
            $client = $payment->client;
            if ($client) {
                $totalInvoiced = \App\Models\Order::where('client_id', $client->id)->where('status', '!=', 'Annulées')->sum('amount');
                $totalPaid = \App\Models\Payment::where('client_id', $client->id)->where('status', 'Validé')->sum('amount');
                $client->update(['overdue_balance' => max(0, $totalInvoiced - $totalPaid)]);
            }
        }
        
        session()->flash('message', "Le paiement #$paymentId a été validé avec succès.");
    }

    public function exportExcel()
    {
        session()->flash('message', 'Export Excel généré (Simulation).');
    }

    public function exportPdf()
    {
        session()->flash('message', 'Export PDF généré (Simulation).');
    }

    public function render()
    {
        // Real Data: Today's Pending Payments
        $todaysPayments = \App\Models\Payment::with(['client', 'preseller'])
            ->where('status', 'En attente')
            ->latest()
            ->get()
            ->map(function($p) {
                return [
                    'id' => $p->formatted_id,
                    'client' => $p->client->name,
                    'amount' => $p->amount,
                    'method' => $p->method,
                    'time' => $p->created_at->format('H:i'),
                    'status' => $p->status,
                    'preseller' => $p->preseller->name ?? 'N/A',
                ];
            });

        // Real Data: History (Validated Payments)
        $history = \App\Models\Payment::with(['client', 'preseller'])
            ->where('status', 'Validé')
            ->latest()
            ->get()
            ->map(function($p) {
                return [
                    'id' => $p->formatted_id,
                    'date' => $p->validated_at ? $p->validated_at->format('Y-m-d') : $p->created_at->format('Y-m-d'),
                    'client' => $p->client->name,
                    'amount' => $p->amount,
                    'method' => $p->method,
                    'status' => $p->status,
                    'preseller' => $p->preseller->name ?? 'N/A',
                ];
            });

        // Real Data: Client Balances
        $balances = \App\Models\Client::all()->map(function($client) {
            $totalInvoiced = \App\Models\Order::where('client_id', $client->id)->where('status', '!=', 'Annulées')->sum('amount');
            $totalPaid = \App\Models\Payment::where('client_id', $client->id)->where('status', 'Validé')->sum('amount');
            $balance = max(0, floatval($totalInvoiced) - floatval($totalPaid));

            // Sync overdue_balance column
            if (floatval($client->overdue_balance) != $balance) {
                $client->update(['overdue_balance' => $balance]);
            }

            return [
                'client' => $client->name,
                'wilaya' => $client->wilaya,
                'total_invoiced' => $totalInvoiced,
                'total_paid' => $totalPaid,
                'balance' => $balance,
            ];
        })->sortByDesc('balance');

        return view('livewire.payments-management', [
            'todaysPayments' => $todaysPayments,
            'history' => $history,
            'balances' => $balances,
        ])->layout('layouts.app');
    }
}
