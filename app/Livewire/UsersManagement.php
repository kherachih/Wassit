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
        $users = collect($this->getMockUsers());
        $u = $users->firstWhere('id', $id);

        $this->userForm = [
            'name' => $u['name'],
            'email' => $u['email'],
            'phone' => $u['phone'],
            'password' => '', // Empty for edit
            'role' => $u['role'],
            'wilaya' => $u['wilaya'],
            'is_active' => $u['is_active'],
            'preseller_id' => '',
            'supervisor_id' => '',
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

        // Logic to save user to DB, assign Spatie Role, hash password, etc.
        // if ($this->isEditing) { User::where('id', $this->editingUserId)->update(...); }

        session()->flash('message', $this->isEditing ? 'Utilisateur mis à jour avec succès.' : 'Utilisateur créé avec succès.');
        $this->showUserModal = false;
    }

    public function toggleActive($id, $currentStatus)
    {
        // User::where('id', $id)->update(['is_active' => !$currentStatus]);
        session()->flash('message', 'Statut de l\'utilisateur modifié.');
    }

    private function getMockUsers()
    {
        return [
            ['id' => 1, 'name' => 'Hafid Admin', 'email' => 'admin@wassit.dz', 'phone' => '0555000000', 'role' => 'Admin', 'wilaya' => 'Alger', 'is_active' => true],
            ['id' => 2, 'name' => 'Sara Comptable', 'email' => 'sara@wassit.dz', 'phone' => '0555111111', 'role' => 'Comptable', 'wilaya' => 'Alger', 'is_active' => true],
            ['id' => 3, 'name' => 'Amine Superviseur', 'email' => 'amine@wassit.dz', 'phone' => '0555222222', 'role' => 'Superviseur', 'wilaya' => 'Oran', 'is_active' => true],
            ['id' => 4, 'name' => 'Karim Benali', 'email' => 'karim@wassit.dz', 'phone' => '0555333333', 'role' => 'Prévendeur', 'wilaya' => 'Alger', 'is_active' => true],
            ['id' => 5, 'name' => 'Ahmed Livreur', 'email' => 'ahmed@wassit.dz', 'phone' => '0555444444', 'role' => 'Livreur', 'wilaya' => 'Alger', 'is_active' => false],
        ];
    }

    public function render()
    {
        $users = collect($this->getMockUsers());

        if ($this->search) {
            $users = $users->filter(function($u) {
                return stripos($u['name'], $this->search) !== false || stripos($u['email'], $this->search) !== false;
            });
        }
        if ($this->filterRole) {
            $users = $users->where('role', $this->filterRole);
        }
        if ($this->filterStatus !== '') {
            $isActive = $this->filterStatus == '1';
            $users = $users->where('is_active', $isActive);
        }

        return view('livewire.users-management', [
            'users' => $users,
            'supervisors' => collect($this->getMockUsers())->where('role', 'Superviseur'),
            'presellers' => collect($this->getMockUsers())->where('role', 'Prévendeur'),
        ])->layout('layouts.app');
    }
}
