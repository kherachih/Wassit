<div class="space-y-6">
    @section('title', 'Gestion des Commandes')

    @if (session()->has('message'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Toolbar: Filters & Actions -->
    <div class="bg-card rounded-lg shadow-sm border border-border p-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Search & Filters -->
            <div class="flex flex-wrap items-center gap-3">
                <input wire:model.live="search" type="text" placeholder="Recherche par ID ou Client..." class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                
                <select wire:model.live="filterStatus" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent bg-white">
                    <option value="">Tous les statuts</option>
                    <option value="En attente">En attente</option>
                    <option value="Confirmées">Confirmées</option>
                    <option value="En livraison">En livraison</option>
                    <option value="Livrées">Livrées</option>
                    <option value="Annulées">Annulées</option>
                </select>

                <select wire:model.live="filterWilaya" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent bg-white">
                    <option value="">Toutes les Wilayas</option>
                    <option value="Alger">Alger</option>
                    <option value="Blida">Blida</option>
                    <option value="Oran">Oran</option>
                </select>

                <div class="flex items-center space-x-2">
                    <input wire:model.live="dateFrom" type="date" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                    <span class="text-text-secondary text-sm">au</span>
                    <input wire:model.live="dateTo" type="date" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                </div>

                <button wire:click="resetFilters" class="text-sm text-text-secondary hover:text-accent underline">Réinitialiser</button>
            </div>

            <!-- New Order Button -->
            <div>
                <button wire:click="openCreateModal" class="bg-accent hover:bg-accent/90 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle commande
                </button>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if(count($selectedOrders) > 0)
    <div class="bg-accent/10 border border-accent/20 rounded-lg p-3 flex items-center justify-between">
        <span class="text-sm font-medium text-accent">{{ count($selectedOrders) }} commande(s) sélectionnée(s)</span>
        <div class="space-x-2 flex items-center">
            <button wire:click="bulkConfirm" class="bg-success hover:bg-success/90 text-white px-3 py-1.5 rounded-md text-xs font-medium transition-colors">Confirmer</button>
            <button wire:click="exportPdf" class="bg-primary hover:bg-primary/90 text-white px-3 py-1.5 rounded-md text-xs font-medium transition-colors flex items-center inline-flex">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Générer Bon de Commande (PDF)
            </button>
            <button wire:click="bulkCancel" class="bg-danger hover:bg-danger/90 text-white px-3 py-1.5 rounded-md text-xs font-medium transition-colors">Annuler</button>
        </div>
    </div>
    @endif

    <!-- Data Table -->
    <div class="bg-card rounded-lg shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-background">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left">
                            <input wire:model.live="selectAll" type="checkbox" class="rounded border-gray-300 text-accent focus:ring-accent">
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider cursor-pointer hover:text-text-primary">
                            N° Commande <span>&uarr;</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Client</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Wilaya</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase tracking-wider">Prévendeur</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase tracking-wider">Total (DA)</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase tracking-wider">Statut</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <input wire:model.live="selectedOrders" value="{{ $order['id'] }}" type="checkbox" class="rounded border-gray-300 text-accent focus:ring-accent">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-accent">
                                {{ $order['id'] }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-text-secondary">
                                {{ $order['date'] }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-text-primary">{{ $order['client'] }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-text-secondary">
                                {{ $order['wilaya'] }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-text-secondary">
                                {{ $order['preseller'] }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-text-primary text-right font-medium">
                                {{ number_format($order['amount'], 0, ',', ' ') }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order['status'] == 'Livrées') bg-success/10 text-success
                                    @elseif($order['status'] == 'En livraison') bg-accent/10 text-accent
                                    @elseif($order['status'] == 'Confirmées') bg-primary/10 text-primary
                                    @elseif($order['status'] == 'En attente') bg-warning/10 text-warning
                                    @else bg-danger/10 text-danger @endif">
                                    {{ $order['status'] }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <button wire:click="openDetailModal('{{ $order['id'] }}')" class="text-accent hover:text-accent/80 mx-1" title="Voir détails">
                                    <svg class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button class="text-text-secondary hover:text-primary mx-1" title="Télécharger PDF">
                                    <svg class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-text-secondary">
                                Aucune commande trouvée pour ces critères.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Placeholder -->
        <div class="px-4 py-3 border-t border-border bg-gray-50 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Affichage de 1 à 4 sur 4 commandes</span>
            <div class="flex space-x-1">
                <button class="px-3 py-1 border border-border rounded text-sm text-text-secondary bg-white cursor-not-allowed">Précédent</button>
                <button class="px-3 py-1 border border-border rounded text-sm text-white bg-accent">1</button>
                <button class="px-3 py-1 border border-border rounded text-sm text-text-secondary bg-white cursor-not-allowed">Suivant</button>
            </div>
        </div>
    </div>

    <!-- Modal: Détails Commande -->
    @if($showDetailModal && $selectedOrder)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeDetailModal"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-start border-b border-border pb-3 mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-text-primary" id="modal-title">
                                Commande {{ $selectedOrder['id'] }}
                            </h3>
                            <p class="text-sm text-text-secondary mt-1">Passée le {{ $selectedOrder['date'] }} par {{ $selectedOrder['client'] }}</p>
                        </div>
                        <button wire:click="closeDetailModal" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Fermer</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Info Client & Chauffeur -->
                        <div class="col-span-1 space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg border border-border">
                                <h4 class="text-sm font-semibold text-text-primary mb-2">Informations Client</h4>
                                <p class="text-sm text-text-secondary"><span class="font-medium text-text-primary">Nom:</span> {{ $selectedOrder['client'] }}</p>
                                <p class="text-sm text-text-secondary"><span class="font-medium text-text-primary">Wilaya:</span> {{ $selectedOrder['wilaya'] }}</p>
                                <p class="text-sm text-text-secondary"><span class="font-medium text-text-primary">Prévendeur:</span> {{ $selectedOrder['preseller'] }}</p>
                            </div>
                            
                            <div class="bg-gray-50 p-4 rounded-lg border border-border">
                                <h4 class="text-sm font-semibold text-text-primary mb-2">Assignation</h4>
                                <p class="text-sm text-text-secondary"><span class="font-medium text-text-primary">Livreur:</span> {{ $selectedOrder['status'] == 'En livraison' ? 'Ahmed Livreur' : 'Non assigné' }}</p>
                                <p class="text-sm text-text-secondary mt-2">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Statut Actuel: {{ $selectedOrder['status'] }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Articles & Timeline -->
                        <div class="col-span-2 space-y-4">
                            <h4 class="text-md font-semibold text-text-primary">Articles Commandés</h4>
                            <div class="border border-border rounded-lg overflow-hidden">
                                <table class="min-w-full divide-y divide-border">
                                    <thead class="bg-background">
                                        <tr>
                                            <th class="px-3 py-2 text-left text-xs font-medium text-text-secondary uppercase">Produit</th>
                                            <th class="px-3 py-2 text-right text-xs font-medium text-text-secondary uppercase">Qté</th>
                                            <th class="px-3 py-2 text-right text-xs font-medium text-text-secondary uppercase">P.U (DA)</th>
                                            <th class="px-3 py-2 text-right text-xs font-medium text-text-secondary uppercase">Total (DA)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-border bg-white">
                                        @foreach($selectedOrder['items'] as $item)
                                        <tr>
                                            <td class="px-3 py-2 text-sm text-text-primary">{{ $item['product_name'] }}</td>
                                            <td class="px-3 py-2 text-sm text-text-secondary text-right">{{ $item['quantity'] }}</td>
                                            <td class="px-3 py-2 text-sm text-text-secondary text-right">{{ number_format($item['unit_price'], 0, ',', ' ') }}</td>
                                            <td class="px-3 py-2 text-sm text-text-primary text-right font-medium">{{ number_format($item['total'], 0, ',', ' ') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-gray-50 font-bold">
                                        <tr>
                                            <td colspan="3" class="px-3 py-3 text-right text-sm text-text-primary">Total Général:</td>
                                            <td class="px-3 py-3 text-right text-sm text-accent">{{ number_format($selectedOrder['amount'], 0, ',', ' ') }} DA</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <h4 class="text-md font-semibold text-text-primary mt-6 mb-2">Historique (Timeline)</h4>
                            <ul class="space-y-3 pl-2">
                                @foreach($selectedOrder['timeline'] as $idx => $event)
                                <li class="relative pl-6 border-l-2 {{ $idx == count($selectedOrder['timeline'])-1 ? 'border-transparent' : 'border-border' }}">
                                    <span class="absolute -left-1.5 top-1 w-3 h-3 rounded-full bg-accent ring-4 ring-white"></span>
                                    <div class="text-sm">
                                        <span class="font-medium text-text-primary">{{ $event['status'] }}</span>
                                        <span class="text-text-secondary ml-2">— le {{ $event['date'] }} par {{ $event['by'] }}</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                    <button wire:click="closeDetailModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Fermer
                    </button>
                    @if($selectedOrder['status'] == 'En attente')
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-success text-base font-medium text-white hover:bg-success/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-success sm:ml-3 sm:w-auto sm:text-sm">
                        Confirmer Commande
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal: Nouvelle Commande -->
    @if($showCreateModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeCreateModal"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl w-full">
                <form wire:submit.prevent="saveNewOrder">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-start border-b border-border pb-3 mb-4">
                            <h3 class="text-xl font-bold text-text-primary" id="modal-title">Nouvelle Commande</h3>
                            <button type="button" wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Sélectionner le Client *</label>
                                <select wire:model="newOrder.client_id" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    <option value="">-- Choisir un client --</option>
                                    @foreach($clients as $c)
                                        <option value="{{ $c['id'] }}">{{ $c['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('newOrder.client_id') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Date de livraison souhaitée *</label>
                                <input wire:model="newOrder.scheduled_date" type="date" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('newOrder.scheduled_date') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <h4 class="text-md font-semibold text-text-primary mb-3">Produits</h4>
                        <div class="space-y-3">
                            @foreach($newOrder['items'] as $index => $item)
                            <div class="flex items-center gap-3 bg-gray-50 p-3 rounded border border-border">
                                <div class="flex-1">
                                    <select wire:model="newOrder.items.{{ $index }}.product_id" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                        <option value="">-- Choisir un produit --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p['id'] }}">{{ $p['name'] }} ({{ $p['price'] }} DA)</option>
                                        @endforeach
                                    </select>
                                    @error('newOrder.items.'.$index.'.product_id') <span class="text-danger text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div class="w-24">
                                    <input wire:model="newOrder.items.{{ $index }}.quantity" type="number" min="1" placeholder="Qté" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    @error('newOrder.items.'.$index.'.quantity') <span class="text-danger text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <button type="button" wire:click="removeOrderItem({{ $index }})" class="p-2 text-danger hover:bg-danger/10 rounded" title="Supprimer ligne">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-3">
                            <button type="button" wire:click="addOrderItem" class="text-sm font-medium text-accent hover:underline flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Ajouter un autre produit
                            </button>
                        </div>

                        <div class="mt-6">
                            <label class="block text-sm font-medium text-text-primary mb-1">Notes (Optionnel)</label>
                            <textarea wire:model="newOrder.notes" rows="2" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent" placeholder="Instructions spéciales de livraison..."></textarea>
                        </div>

                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-accent text-base font-medium text-white hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:ml-3 sm:w-auto sm:text-sm">
                            Créer la commande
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
</div>
