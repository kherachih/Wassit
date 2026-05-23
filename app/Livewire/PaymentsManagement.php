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
        // Example authorization logic:
        // abort_unless(auth()->user()->hasAnyRole(['PREVENDEUR', 'COMPTABLE']), 403);
        
        // Payment::where('id', $paymentId)->update(['status' => 'Validé', 'validated_by' => auth()->id(), 'validated_at' => now()]);
        
        session()->flash('message', "Le paiement #$paymentId a été validé avec succès.");
    }

    public function exportExcel()
    {
        // return Excel::download(new PaymentsExport, 'paiements.xlsx');
        session()->flash('message', 'Export Excel généré (Simulation).');
    }

    public function exportPdf()
    {
        // return PDF::loadView('pdf.payments')->download('paiements.pdf');
        session()->flash('message', 'Export PDF généré (Simulation).');
    }

    public function render()
    {
        // Mock Data: Today's Payments
        $todaysPayments = collect([
            ['id' => 'PAY-100', 'client' => 'Superette El Amel', 'amount' => 45000, 'method' => 'Espèces', 'time' => '10:15', 'status' => 'En attente', 'preseller' => 'Karim Benali'],
            ['id' => 'PAY-101', 'client' => 'Grossiste Plus', 'amount' => 150000, 'method' => 'Chèque', 'time' => '11:30', 'status' => 'Validé', 'preseller' => 'Yacine Merad'],
        ]);

        // Mock Data: History
        $history = collect([
            ['id' => 'PAY-090', 'date' => '2023-10-25', 'client' => 'Alimentation Générale', 'amount' => 80000, 'method' => 'Virement', 'status' => 'Validé', 'preseller' => 'Nassim Aït'],
            ['id' => 'PAY-091', 'date' => '2023-10-24', 'client' => 'Boutique Nassim', 'amount' => 30000, 'method' => 'Espèces', 'status' => 'Validé', 'preseller' => 'Karim Benali'],
        ]);

        // Mock Data: Client Balances
        $balances = collect([
            ['client' => 'Superette El Amel', 'wilaya' => 'Alger', 'total_invoiced' => 850000, 'total_paid' => 600000, 'balance' => 250000],
            ['client' => 'Alimentation Générale', 'wilaya' => 'Oran', 'total_invoiced' => 450000, 'total_paid' => 450000, 'balance' => 0],
            ['client' => 'Grossiste Plus', 'wilaya' => 'Blida', 'total_invoiced' => 1200000, 'total_paid' => 800000, 'balance' => 400000],
        ])->sortByDesc('balance');

        return view('livewire.payments-management', [
            'todaysPayments' => $todaysPayments,
            'history' => $history,
            'balances' => $balances,
        ])->layout('layouts.app');
    }
}
