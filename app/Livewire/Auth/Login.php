<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    protected $messages = [
        'email.required' => 'L\'adresse e-mail est requise.',
        'email.email' => 'L\'adresse e-mail doit être valide.',
        'password.required' => 'Le mot de passe est requis.',
    ];

    public function selectDemoAccount($role)
    {
        $emails = [
            'admin' => 'admin@toururworld.com',
            'comptable' => 'comptable@toururworld.com',
            'superviseur' => 'superviseur@toururworld.com',
            'preseller' => 'preseller@toururworld.com',
        ];

        if (array_key_exists($role, $emails)) {
            $this->email = $emails[$role];
            $this->password = 'password';
            $this->login();
        }
    }

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            $user = Auth::user();
            
            // Redirect based on Spatie roles
            if ($user->hasRole('SUPERVISEUR')) {
                return redirect()->to(route('supervisor'));
            } elseif ($user->hasRole('PREVENDEUR')) {
                return redirect()->to(route('preseller'));
            } else {
                return redirect()->to(route('dashboard'));
            }
        }

        $this->addError('email', 'Ces identifiants ne correspondent pas à nos enregistrements.');
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.guest');
    }
}
