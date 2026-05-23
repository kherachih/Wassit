<div class="space-y-6">
    @section('title', 'Appels d\'Offres')

    @if (session()->has('message'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <!-- Tabs -->
        <nav class="flex space-x-4 border-b border-border w-full md:w-auto">
            <button wire:click="$set('activeTab', 'active')" class="whitespace-nowrap pb-3 px-2 border-b-2 font-medium text-sm transition-colors {{ $activeTab == 'active' ? 'border-accent text-accent' : 'border-transparent text-text-secondary hover:text-text-primary' }}">
                En cours <span class="ml-2 bg-accent/10 text-accent py-0.5 px-2 rounded-full text-xs">2</span>
            </button>
            <button wire:click="$set('activeTab', 'closed')" class="whitespace-nowrap pb-3 px-2 border-b-2 font-medium text-sm transition-colors {{ $activeTab == 'closed' ? 'border-accent text-accent' : 'border-transparent text-text-secondary hover:text-text-primary' }}">
                Clôturés
            </button>
        </nav>

        <div class="flex items-center space-x-3 w-full md:w-auto">
            <div class="relative w-full md:w-64">
                <input wire:model.live="search" type="text" placeholder="Rechercher..." class="w-full pl-9 pr-3 py-2 border border-border rounded-md text-sm focus:ring-accent focus:border-accent">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            @hasanyrole('ADMIN|SUPERVISEUR')
            <button wire:click="openCreateModal" class="bg-accent hover:bg-accent/90 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors flex items-center whitespace-nowrap">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvel Appel d'Offre
            </button>
            @endhasanyrole
        </div>
    </div>

    <!-- Tenders Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tenders as $tender)
        <div class="bg-card rounded-lg shadow-sm border border-border flex flex-col transition-shadow hover:shadow-md">
            <div class="p-5 border-b border-border flex-1">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-bold text-text-secondary">{{ $tender['id'] }}</span>
                    <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $tender['status'] == 'Actif' ? 'bg-success/10 text-success' : 'bg-gray-200 text-gray-600' }}">
                        {{ $tender['status'] }}
                    </span>
                </div>
                <h3 class="text-lg font-bold text-text-primary mb-2 line-clamp-2">{{ $tender['title'] }}</h3>
                <div class="text-sm text-text-secondary space-y-1 mt-4">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Date limite: <strong class="ml-1 text-text-primary">{{ $tender['deadline'] }}</strong>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Zone: <strong class="ml-1 text-text-primary">{{ $tender['target_wilaya'] }}</strong>
                    </div>
                </div>
            </div>
            <div class="px-5 py-3 bg-gray-50 rounded-b-lg flex items-center justify-between">
                <span class="text-sm font-medium text-accent flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ $tender['responses_count'] }} Réponses
                </span>
                <button wire:click="openDetailModal('{{ $tender['id'] }}')" class="text-sm font-semibold text-text-primary hover:text-accent transition-colors">
                    Voir les offres &rarr;
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-full py-10 text-center text-text-secondary bg-card rounded-lg border border-border">
            Aucun appel d'offre trouvé.
        </div>
        @endforelse
    </div>

    <!-- Modal: Nouvelle Commande / Appel d'offre -->
    @if($showCreateModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeCreateModal"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
                <form wire:submit.prevent="saveTender">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-start border-b border-border pb-3 mb-4">
                            <h3 class="text-xl font-bold text-text-primary" id="modal-title">Lancer un Appel d'Offre</h3>
                            <button type="button" wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Titre de l'appel d'offre *</label>
                                <input wire:model="newTender.title" type="text" placeholder="Ex: Fourniture de 1000 Cartons..." class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('newTender.title') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Description détaillée *</label>
                                <textarea wire:model="newTender.description" rows="4" placeholder="Précisez les exigences, les quantités..." class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent"></textarea>
                                @error('newTender.description') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-text-primary mb-1">Date limite de réponse *</label>
                                    <input wire:model="newTender.deadline" type="date" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    @error('newTender.deadline') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-text-primary mb-1">Cibler une Wilaya (Optionnel)</label>
                                    <select wire:model="newTender.target_wilaya" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                        <option value="">-- Toutes les Wilayas --</option>
                                        <option value="Alger">Alger</option>
                                        <option value="Oran">Oran</option>
                                        <option value="Constantine">Constantine</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-accent text-base font-medium text-white hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:ml-3 sm:w-auto sm:text-sm">
                            Publier
                        </button>
                        <button type="button" wire:click="closeCreateModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal: Détails et Réponses (Tableau comparatif) -->
    @if($showDetailModal && $selectedTender)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeDetailModal"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-start border-b border-border pb-3 mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-text-primary" id="modal-title">
                                {{ $selectedTender['title'] }}
                            </h3>
                            <p class="text-sm text-text-secondary mt-1">ID: {{ $selectedTender['id'] }} — Clôture le {{ $selectedTender['deadline'] }}</p>
                        </div>
                        <button wire:click="closeDetailModal" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <h4 class="text-md font-bold text-text-primary mb-3">Offres Reçues ({{ count($selectedTender['responses']) }})</h4>
                    
                    <div class="border border-border rounded-lg overflow-hidden">
                        <table class="min-w-full divide-y divide-border">
                            <thead class="bg-background">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Grossiste / Détaillant</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Wilaya</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Date de soumission</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase tracking-wider">Offre (DA)</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border bg-white">
                                @forelse($selectedTender['responses'] as $response)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-medium text-text-primary">{{ $response['retailer'] }}</td>
                                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $response['wilaya'] }}</td>
                                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $response['date'] }}</td>
                                        <td class="px-4 py-3 text-sm font-bold text-accent text-right">{{ number_format($response['price_offer'], 0, ',', ' ') }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if($selectedTender['status'] == 'Actif')
                                                <button wire:click="awardTender({{ $response['id'] }})" class="bg-success text-white px-3 py-1 rounded text-xs font-medium hover:bg-success/90 transition-colors">
                                                    Accepter l'offre
                                                </button>
                                            @else
                                                <span class="text-xs text-text-secondary">Fermé</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-text-secondary">Aucune offre reçue pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                    <button wire:click="closeDetailModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:w-auto sm:text-sm">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
