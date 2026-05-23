<div class="space-y-6">
    @section('title', 'Catalogue & Produits')

    @if (session()->has('message'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        
        <!-- Left Column: Category Tree -->
        <div class="lg:col-span-1">
            <div class="bg-card rounded-lg shadow-sm border border-border p-4 h-full">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-md font-bold text-text-primary">Catégories</h3>
                    <button wire:click="openCategoryModal" class="text-accent hover:text-accent/80 p-1" title="Nouvelle catégorie">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                
                <div class="space-y-2">
                    <!-- Tree view mock -->
                    @foreach(collect($categories)->where('parent_id', null) as $parentCategory)
                        <div class="mb-1">
                            <div class="flex items-center text-sm font-medium text-text-primary hover:bg-gray-50 p-1 rounded cursor-pointer">
                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                {{ $parentCategory['name'] }}
                            </div>
                            <!-- Children -->
                            <div class="ml-5 pl-2 border-l border-border space-y-1 mt-1">
                                @foreach(collect($categories)->where('parent_id', $parentCategory['id']) as $childCategory)
                                    <div class="flex items-center text-sm text-text-secondary hover:bg-gray-50 p-1 rounded cursor-pointer hover:text-accent">
                                        {{ $childCategory['name'] }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Products List -->
        <div class="lg:col-span-3 space-y-4">
            
            <!-- Toolbar -->
            <div class="bg-card rounded-lg shadow-sm border border-border p-4">
                <div class="flex flex-col md:flex-row justify-between gap-4">
                    <div class="flex space-x-3">
                        <input wire:model.live="search" type="text" placeholder="Chercher un produit..." class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent w-64">
                        <select wire:model.live="filterCategory" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent bg-white">
                            <option value="">Toutes les catégories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex space-x-2">
                        <button wire:click="openImportModal" class="bg-white border border-border hover:bg-gray-50 text-text-primary font-medium py-2 px-3 rounded-md text-sm transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Importer CSV
                        </button>
                        <button wire:click="openCreateModal" class="bg-accent hover:bg-accent/90 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Ajouter Produit
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Table -->
            <div class="bg-card rounded-lg shadow-sm border border-border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-border">
                        <thead class="bg-background">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Produit</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Catégorie</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Prix (DA)</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Min. Qté</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-text-secondary uppercase">Stock</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Statut</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-white">
                            @forelse($products as $p)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0 bg-gray-100 rounded flex items-center justify-center">
                                                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-text-primary">{{ $p['name'] }}</p>
                                                <p class="text-xs text-text-secondary">Unité: {{ $p['unit'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-text-secondary">{{ $p['category'] }}</td>
                                    <td class="px-4 py-3 text-sm text-text-primary font-bold text-right">{{ number_format($p['price'], 0, ',', ' ') }}</td>
                                    <td class="px-4 py-3 text-sm text-text-secondary text-right">{{ $p['min_quantity'] }}</td>
                                    <td class="px-4 py-3 text-sm text-right">
                                        <span class="{{ $p['stock'] < 100 ? 'text-danger font-bold' : 'text-text-primary' }}">{{ $p['stock'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button wire:click="toggleActive({{ $p['id'] }}, {{ $p['is_active'] ? 'true' : 'false' }})" class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent {{ $p['is_active'] ? 'bg-success' : 'bg-gray-300' }}">
                                            <span class="sr-only">Toggle</span>
                                            <span class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 {{ $p['is_active'] ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                        </button>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm font-medium">
                                        <button wire:click="editProduct({{ $p['id'] }})" class="text-accent hover:text-accent/80 mx-1">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-text-secondary">Aucun produit trouvé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Add/Edit Product -->
    @if($showProductModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showProductModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
                <form wire:submit.prevent="saveProduct">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-bold text-text-primary border-b border-border pb-3 mb-4" id="modal-title">
                            {{ $isEditing ? 'Modifier le Produit' : 'Ajouter un Nouveau Produit' }}
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-text-primary mb-1">Nom du produit *</label>
                                <input wire:model="product.name" type="text" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('product.name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Catégorie *</label>
                                <select wire:model="product.category_id" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($categories as $c)
                                        <option value="{{ $c['id'] }}">{{ $c['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('product.category_id') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Prix unitaire (DA) *</label>
                                <input wire:model="product.price" type="number" step="0.01" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('product.price') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Unité de vente</label>
                                <select wire:model="product.unit" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    <option value="Unité">Unité</option>
                                    <option value="Bouteille">Bouteille</option>
                                    <option value="Fardeau">Fardeau</option>
                                    <option value="Carton">Carton</option>
                                    <option value="Kg">Kg</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Quantité Minimum</label>
                                <input wire:model="product.min_quantity" type="number" min="1" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Stock Initial</label>
                                <input wire:model="product.stock" type="number" min="0" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Image du Produit</label>
                                <input wire:model="productImage" type="file" accept="image/*" class="w-full text-sm text-text-secondary file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20">
                            </div>

                            <div class="md:col-span-2 pt-2 flex items-center">
                                <input wire:model="product.is_active" type="checkbox" id="isActive" class="rounded border-gray-300 text-accent focus:ring-accent h-4 w-4">
                                <label for="isActive" class="ml-2 text-sm font-medium text-text-primary">Produit actif (visible sur l'application)</label>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-accent text-base font-medium text-white hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:ml-3 sm:w-auto sm:text-sm">
                            Sauvegarder
                        </button>
                        <button type="button" wire:click="$set('showProductModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal: Add Category -->
    @if($showCategoryModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showCategoryModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                <form wire:submit.prevent="saveCategory">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-bold text-text-primary border-b border-border pb-3 mb-4" id="modal-title">
                            Ajouter une Nouvelle Catégorie
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Nom de la catégorie *</label>
                                <input wire:model="categoryForm.name" type="text" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('categoryForm.name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Catégorie parente (Optionnel)</label>
                                <select wire:model="categoryForm.parent_id" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    <option value="">-- Aucune --</option>
                                    @foreach(collect($categories)->where('parent_id', null) as $c)
                                        <option value="{{ $c['id'] }}">{{ $c['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('categoryForm.parent_id') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-accent text-base font-medium text-white hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:ml-3 sm:w-auto sm:text-sm">
                            Sauvegarder
                        </button>
                        <button type="button" wire:click="$set('showCategoryModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal: Import CSV -->
    @if($showImportModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showImportModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                <form wire:submit.prevent="importCsv">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg font-bold text-text-primary mb-4" id="modal-title">Importer des Produits (CSV)</h3>
                        
                        <div class="bg-blue-50 border border-blue-200 text-blue-800 text-xs p-3 rounded mb-4">
                            Le fichier CSV doit contenir les colonnes suivantes : 
                            <strong>nom, categorie_id, prix, unite, min_quantite, stock</strong>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text-primary mb-2">Fichier CSV *</label>
                            <input wire:model="csvFile" type="file" accept=".csv" class="w-full text-sm text-text-secondary file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            @error('csvFile') <span class="text-danger text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">
                            Lancer l'importation
                        </button>
                        <button type="button" wire:click="$set('showImportModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
