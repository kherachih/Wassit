<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class UsersManagement extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $filterRole = '';
    public $filterStatus = '';

    // Modal State
    public $showUserModal = false;
    public $isEditing = false;
    public $editingUserId = null;

    public $userForm = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'password' => '',
        'role' => '',
        'wilaya' => '',
        'is_active' => true,
        'preseller_id' => '', // For drivers
        'supervisor_id' => '', // For presellers
    ];

    public function openCreateModal()
    {
        $this->reset('userForm', 'isEditing', 'editingUserId');
        $this->userForm['is_active'] = true;
        $this->showUserModal = true;
    }

    public function editUser($id)
    {
        $this->resetValidation();
        $u = \App\Models\User::find($id);
        if (!$u) return;

        $roleName = $u->roles->first() ? $u->roles->first()->name : '';

        $this->userForm = [
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'password' => '', // Empty for edit
            'role' => $roleName,
            'wilaya' => $u->wilaya,
            'is_active' => $u->is_active,
            'preseller_id' => $u->preseller_id,
            'supervisor_id' => $u->supervisor_id,
        ];

        $this->isEditing = true;
        $this->editingUserId = $id;
        $this->showUserModal = true;
    }

    public function saveUser()
    {
        $rules = [
            'userForm.name' => 'required|string|max:255',
            'userForm.email' => 'required|email',
            'userForm.role' => 'required|string',
            'userForm.phone' => 'required|string',
        ];

        if (!$this->isEditing) {
            $rules['userForm.password'] = 'required|min:8';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->userForm['name'],
            'email' => $this->userForm['email'],
            'phone' => $this->userForm['phone'],
            'wilaya' => $this->userForm['wilaya'] ?? null,
            'is_active' => $this->userForm['is_active'],
            'preseller_id' => $this->userForm['preseller_id'] ?: null,
            'supervisor_id' => $this->userForm['supervisor_id'] ?: null,
        ];

        if (!empty($this->userForm['password'])) {
            $data['password'] = bcrypt($this->userForm['password']);
        }

        if ($this->isEditing) {
            $user = \App\Models\User::find($this->editingUserId);
            if ($user) {
                $user->update($data);
                $user->syncRoles([$this->userForm['role']]);
            }
        } else {
            $user = \App\Models\User::create($data);
            $user->assignRole($this->userForm['role']);
        }

        session()->flash('message', $this->isEditing ? 'Utilisateur mis à jour avec succès.' : 'Utilisateur créé avec succès.');
        $this->showUserModal = false;
    }

    public function toggleActive($id, $currentStatus)
    {
        \App\Models\User::where('id', $id)->update(['is_active' => !$currentStatus]);
        session()->flash('message', 'Statut de l\'utilisateur modifié.');
    }

    public function render()
    {
        $query = \App\Models\User::with('roles');

        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('email', 'like', $searchTerm);
            });
        }
        
        if ($this->filterRole) {
            $query->role($this->filterRole);
        }
        
        if ($this->filterStatus !== '') {
            $isActive = $this->filterStatus == '1';
            $query->where('is_active', $isActive);
        }

        $users = $query->get()->map(function($u) {
            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'phone' => $u->phone,
                'role' => $u->roles->first()->name ?? 'N/A',
                'wilaya' => $u->wilaya ?? 'N/A',
                'is_active' => $u->is_active,
            ];
        });

        $supervisors = \App\Models\User::role('SUPERVISEUR')->get()->map(function($u) {
            return ['id' => $u->id, 'name' => $u->name];
        });
        
        $presellers = \App\Models\User::role('PREVENDEUR')->get()->map(function($u) {
            return ['id' => $u->id, 'name' => $u->name];
        });

        return view('livewire.users-management', [
            'users' => collect($users),
            'supervisors' => $supervisors,
            'presellers' => $presellers,
        ])->layout('layouts.app');
    }
}
