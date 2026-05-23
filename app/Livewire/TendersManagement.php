<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class TendersManagement extends Component
{
    use WithPagination;

    // State for Tabs
    public $activeTab = 'active'; // active, closed

    // Search and filters
    public $search = '';

    // Create Tender State
    public $showCreateModal = false;
    public $newTender = [
        'title' => '',
        'description' => '',
        'deadline' => '',
        'target_wilaya' => '', // Empty for all
    ];

    // Tender Detail State
    public $showDetailModal = false;
    public $selectedTender = null;

    public function openCreateModal()
    {
        $this->reset('newTender');
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
    }

    public function saveTender()
    {
        $this->validate([
            'newTender.title' => 'required|string|max:255',
            'newTender.description' => 'required|string',
            'newTender.deadline' => 'required|date|after:today',
        ]);

        // Tender::create(...)
        
        session()->flash('message', 'Appel d\'offre publié avec succès.');
        $this->closeCreateModal();
    }

    public function openDetailModal($id)
    {
        $tenders = collect($this->getMockTenders());
        $this->selectedTender = $tenders->firstWhere('id', $id);
        
        // Mocking responses
        $this->selectedTender['responses'] = [
            ['id' => 1, 'retailer' => 'Superette El Amel', 'wilaya' => 'Alger', 'price_offer' => 450000, 'date' => 'Il y a 2h', 'is_winner' => false],
            ['id' => 2, 'retailer' => 'Grossiste Plus', 'wilaya' => 'Blida', 'price_offer' => 425000, 'date' => 'Il y a 5h', 'is_winner' => false],
        ];

        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedTender = null;
    }

    public function awardTender($responseId)
    {
        // Example logic:
        // TenderResponse::where('id', $responseId)->update(['is_winner' => true]);
        // Tender::where('id', $this->selectedTender['id'])->update(['status' => 'Fermé', 'winner_id' => $responseId]);

        session()->flash('message', 'Appel d\'offre attribué avec succès. Les autres participants seront notifiés.');
        $this->closeDetailModal();
    }

    private function getMockTenders()
    {
        return [
            ['id' => 'AO-2023-001', 'title' => 'Fourniture de 5000 Fardeaux Eau Minérale', 'deadline' => '2023-11-15', 'target_wilaya' => 'Toutes', 'status' => 'Actif', 'responses_count' => 12],
            ['id' => 'AO-2023-002', 'title' => 'Commande Groupée Produits Laitiers - Ouest', 'deadline' => '2023-11-05', 'target_wilaya' => 'Oran', 'status' => 'Actif', 'responses_count' => 4],
            ['id' => 'AO-2023-003', 'title' => 'Equipement de rayonnage Superette', 'deadline' => '2023-10-10', 'target_wilaya' => 'Alger', 'status' => 'Fermé', 'responses_count' => 8],
        ];
    }

    public function render()
    {
        $tenders = collect($this->getMockTenders());

        if ($this->activeTab === 'active') {
            $tenders = $tenders->where('status', 'Actif');
        } else {
            $tenders = $tenders->where('status', 'Fermé');
        }

        if ($this->search) {
            $tenders = $tenders->filter(function($t) {
                return stripos($t['title'], $this->search) !== false;
            });
        }

        return view('livewire.tenders-management', [
            'tenders' => $tenders
        ])->layout('layouts.app');
    }
}
