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

        \App\Models\Tender::create([
            'title' => $this->newTender['title'],
            'description' => $this->newTender['description'],
            'deadline' => $this->newTender['deadline'],
            'target_wilaya' => $this->newTender['target_wilaya'] ?: 'Toutes',
            'status' => 'Actif',
        ]);
        
        session()->flash('message', 'Appel d\'offre publié avec succès.');
        $this->closeCreateModal();
    }

    public function openDetailModal($id)
    {
        // Parse from formatted ID AO-2023-xxx
        $rawId = intval(str_replace('AO-2023-', '', $id));
        $tender = \App\Models\Tender::with('responses.client')->find($rawId);
        
        if (!$tender) return;

        $responses = $tender->responses->map(function($res) {
            return [
                'id' => $res->id,
                'retailer' => $res->client->name,
                'wilaya' => $res->client->wilaya,
                'price_offer' => $res->price_offer,
                'date' => $res->created_at->diffForHumans(),
                'is_winner' => $res->is_winner,
            ];
        })->toArray();

        $this->selectedTender = [
            'id' => $tender->formatted_id,
            'title' => $tender->title,
            'description' => $tender->description,
            'deadline' => $tender->deadline->format('Y-m-d'),
            'target_wilaya' => $tender->target_wilaya,
            'status' => $tender->status,
            'responses_count' => $tender->responses->count(),
            'responses' => $responses,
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
        \Illuminate\Support\Facades\DB::transaction(function() use ($responseId) {
            $response = \App\Models\TenderResponse::find($responseId);
            if ($response) {
                $response->update(['is_winner' => true]);
                $tender = $response->tender;
                $tender->update([
                    'status' => 'Fermé',
                    'winner_response_id' => $response->id,
                ]);
            }
        });

        session()->flash('message', 'Appel d\'offre attribué avec succès. Les autres participants seront notifiés.');
        $this->closeDetailModal();
    }

    public function render()
    {
        $query = \App\Models\Tender::query();

        if ($this->activeTab === 'active') {
            $query->where('status', 'Actif');
        } else {
            $query->where('status', 'Fermé');
        }

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        $tenders = $query->latest()->get()->map(function($t) {
            return [
                'id' => $t->formatted_id,
                'title' => $t->title,
                'deadline' => $t->deadline->format('Y-m-d'),
                'target_wilaya' => $t->target_wilaya,
                'status' => $t->status,
                'responses_count' => $t->responses()->count(),
            ];
        });

        return view('livewire.tenders-management', [
            'tenders' => $tenders
        ])->layout('layouts.app');
    }
}
