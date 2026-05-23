<div class="space-y-6">
    @section('title', 'Gestion des Utilisateurs')

    @if (session()->has('message'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Toolbar -->
    <div class="bg-card rounded-lg shadow-sm border border-border p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative">
                <input wire:model.live="search" type="text" placeholder="Rechercher nom ou email..." class="w-full md:w-64 pl-9 pr-3 py-2 border border-border rounded-md text-sm focus:ring-accent focus:border-accent">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            <select wire:model.live="filterRole" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent bg-white">
                <option value="">Tous les rôles</option>
                <option value="Admin">Admin</option>
                <option value="Comptable">Comptable</option>
                <option value="Superviseur">Superviseur</option>
                <option value="Prévendeur">Prévendeur</option>
                <option value="Livreur">Livreur</option>
            </select>

            <select wire:model.live="filterStatus" class="border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent bg-white">
                <option value="">Tous les statuts</option>
                <option value="1">Actif</option>
                <option value="0">Inactif</option>
            </select>
        </div>

        <button wire:click="openCreateModal" class="bg-accent hover:bg-accent/90 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors flex items-center whitespace-nowrap">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvel Utilisateur
        </button>
    </div>

    <!-- Data Table -->
    <div class="bg-card rounded-lg shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-background">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Utilisateur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Contact</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Rôle</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-secondary uppercase">Wilaya</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Statut</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-text-secondary uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($user['name']) }}&background=random" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-text-primary">{{ $user['name'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-text-primary">{{ $user['email'] }}</div>
                                <div class="text-xs text-text-secondary mt-1">{{ $user['phone'] }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded bg-accent/10 text-accent border border-accent/20">
                                    {{ $user['role'] }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-text-secondary">
                                {{ $user['wilaya'] }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <button wire:click="toggleActive({{ $user['id'] }}, {{ $user['is_active'] ? 'true' : 'false' }})" class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent {{ $user['is_active'] ? 'bg-success' : 'bg-gray-300' }}">
                                    <span class="sr-only">Toggle</span>
                                    <span class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 {{ $user['is_active'] ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <button wire:click="editUser({{ $user['id'] }})" class="text-accent hover:text-accent/80 transition-colors">
                                    <svg class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-text-secondary">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal: Add/Edit User -->
    @if($showUserModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showUserModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
                <form wire:submit.prevent="saveUser">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-xl font-bold text-text-primary border-b border-border pb-3 mb-4" id="modal-title">
                            {{ $isEditing ? 'Modifier Utilisateur' : 'Créer un Utilisateur' }}
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Nom complet *</label>
                                <input wire:model="userForm.name" type="text" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('userForm.name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Email *</label>
                                <input wire:model="userForm.email" type="email" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('userForm.email') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Téléphone *</label>
                                <input wire:model="userForm.phone" type="text" placeholder="Ex: 0555000000" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('userForm.phone') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Mot de passe {{ $isEditing ? '(laisser vide pour ne pas changer)' : '*' }}</label>
                                <input wire:model="userForm.password" type="password" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                @error('userForm.password') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Rôle *</label>
                                <select wire:model.live="userForm.role" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Comptable">Comptable</option>
                                    <option value="Superviseur">Superviseur</option>
                                    <option value="Prévendeur">Prévendeur</option>
                                    <option value="Livreur">Livreur</option>
                                </select>
                                @error('userForm.role') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-primary mb-1">Wilaya</label>
                                <select wire:model="userForm.wilaya" class="w-full border border-border rounded-md px-3 py-2 text-sm focus:ring-accent focus:border-accent">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="Alger">Alger</option>
                                    <option value="Blida">Blida</option>
                                    <option value="Oran">Oran</option>
                                </select>
                            </div>

                            @if($userForm['role'] === 'Prévendeur')
                            <div class="md:col-span-2 bg-blue-50 p-4 rounded border border-blue-100">
                                <label class="block text-sm font-medium text-blue-800 mb-1">Assigner à un Superviseur</label>
                                <select wire:model="userForm.supervisor_id" class="w-full border border-blue-200 rounded-md px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Aucun --</option>
                                    @foreach($supervisors as $sup)
                                        <option value="{{ $sup['id'] }}">{{ $sup['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            @if($userForm['role'] === 'Livreur')
                            <div class="md:col-span-2 bg-green-50 p-4 rounded border border-green-100">
                                <label class="block text-sm font-medium text-green-800 mb-1">Assigner à un Prévendeur (Secteur)</label>
                                <select wire:model="userForm.preseller_id" class="w-full border border-green-200 rounded-md px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                                    <option value="">-- Aucun --</option>
                                    @foreach($presellers as $pre)
                                        <option value="{{ $pre['id'] }}">{{ $pre['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="md:col-span-2 pt-2 flex items-center">
                                <input wire:model="userForm.is_active" type="checkbox" id="userIsActive" class="rounded border-gray-300 text-accent focus:ring-accent h-4 w-4">
                                <label for="userIsActive" class="ml-2 text-sm font-medium text-text-primary">Compte actif (autorisé à se connecter)</label>
                            </div>
                        </div>

                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-border">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-accent text-base font-medium text-white hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:ml-3 sm:w-auto sm:text-sm">
                            Sauvegarder
                        </button>
                        <button type="button" wire:click="$set('showUserModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
