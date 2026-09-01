<div class="w-full max-w-[350px] mx-auto">
    <style>
        .uiverse-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 1.8em 1.5em 1.2em 1.5em;
            background-color: #171717;
            border-radius: 25px;
            transition: .4s ease-in-out;
            border: 1px solid #2c2c2c;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            width: 100%;
        }

        .uiverse-form:hover {
            transform: scale(1.02);
            border: 1px solid #2e86de;
            box-shadow: 0 20px 40px rgba(46, 134, 222, 0.15);
        }

        #heading {
            text-align: center;
            margin: 0.2em 0 0.8em 0;
            color: rgb(255, 255, 255);
            font-size: 1.6em;
            font-weight: 800;
            letter-spacing: 0.05em;
        }

        .field {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5em;
            border-radius: 25px;
            padding: 0.6em 0.8em;
            border: 1px solid #2c2c2c;
            outline: none;
            color: white;
            background-color: #171717;
            box-shadow: inset 2px 5px 10px rgb(5, 5, 5);
            transition: border-color 0.2s ease-in-out;
        }

        .field:focus-within {
            border-color: #2e86de;
        }

        .input-icon {
            height: 1.1em;
            width: 1.1em;
            fill: #7f8c8d;
            transition: fill 0.2s ease-in-out;
        }

        .field:focus-within .input-icon {
            fill: #2e86de;
        }

        .input-field {
            background: none;
            border: none;
            outline: none;
            width: 100%;
            color: #d3d3d3;
            font-size: 0.85em;
        }

        .uiverse-form .btn {
            display: flex;
            justify-content: center;
            flex-direction: row;
            margin-top: 1em;
            gap: 8px;
        }

        .button1 {
            flex: 1;
            padding: 0.6em;
            border-radius: 25px;
            border: none;
            outline: none;
            transition: .4s ease-in-out;
            background-color: #252525;
            color: white;
            font-weight: 600;
            font-size: 0.85em;
            cursor: pointer;
        }

        .button1:hover {
            background-color: #2e86de;
            color: white;
            box-shadow: 0 4px 15px rgba(46, 134, 222, 0.4);
        }

        .button2 {
            padding: 0.6em 1.2em;
            border-radius: 25px;
            border: 1px solid #2c2c2c;
            outline: none;
            transition: .4s ease-in-out;
            background-color: transparent;
            color: #7f8c8d;
            font-weight: 600;
            font-size: 0.85em;
            cursor: pointer;
        }

        .button2:hover {
            background-color: #252525;
            color: white;
        }

        .button3 {
            margin-top: 0.3em;
            margin-bottom: 0.5em;
            padding: 0.3em;
            border-radius: 25px;
            border: none;
            outline: none;
            transition: .4s ease-in-out;
            background-color: transparent;
            color: #7f8c8d;
            font-size: 0.75em;
            cursor: pointer;
        }

        .button3:hover {
            color: #e74c3c;
        }

        .demo-section-title {
            text-align: center;
            color: #7f8c8d;
            font-size: 0.7em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 1em;
            margin-bottom: 0.6em;
        }

        .demo-grid {
            display: grid;
            grid-template-cols: 1fr 1fr;
            gap: 8px;
            margin-bottom: 0.5em;
        }

        .demo-card {
            display: flex;
            flex-direction: column;
            text-align: left;
            padding: 0.6em 0.8em;
            border-radius: 12px;
            background-color: #252525;
            border: 1px solid transparent;
            color: white;
            transition: .3s ease-in-out;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .demo-card:hover {
            background-color: #1f1f1f;
            border-color: #2e86de;
            box-shadow: 0 4px 12px rgba(46, 134, 222, 0.15);
            transform: translateY(-2px);
        }

        .demo-card .role-name {
            font-size: 0.75em;
            font-weight: 700;
            color: white;
        }

        .demo-card .role-email {
            font-size: 0.65em;
            color: #7f8c8d;
            margin-top: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .role-indicator {
            position: absolute;
            top: 0;
            right: 0;
            width: 12px;
            height: 12px;
            border-bottom-left-radius: 6px;
        }

        .role-indicator.admin { background-color: #e74c3c; }
        .role-indicator.comptable { background-color: #2e86de; }
        .role-indicator.superviseur { background-color: #27ae60; }
        .role-indicator.preseller { background-color: #f39c12; }

        .error-message {
            color: #e74c3c;
            font-size: 0.75em;
            margin-left: 0.8em;
            margin-top: 2px;
            font-weight: 500;
        }

        .forgot-password-alert {
            background-color: #252525;
            border: 1px solid #e74c3c;
            color: #e74c3c;
            padding: 0.6em;
            border-radius: 10px;
            font-size: 0.75em;
            text-align: center;
            margin-top: 0.3em;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <form wire:submit.prevent="login" class="uiverse-form" x-data="{ showForgotAlert: false }">
        <p id="heading">WASSIT</p>
        
        <!-- Email field -->
        <div>
            <div class="field">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M13.106 7.222c0-2.967-2.249-5.032-5.482-5.032-3.35 0-5.646 2.318-5.646 5.702 0 3.493 2.235 5.708 5.762 5.708.862 0 1.689-.123 2.304-.335v-.862c-.43.199-1.354.328-2.29.328-2.926 0-4.813-1.88-4.813-4.798 0-2.844 1.921-4.881 4.594-4.881 2.735 0 4.608 1.688 4.608 4.156 0 1.682-.554 2.769-1.416 2.769-.492 0-.772-.28-.772-.76V5.206H8.923v.834h-.11c-.266-.595-.881-.964-1.6-.964-1.4 0-2.378 1.162-2.378 2.823 0 1.737.957 2.906 2.379 2.906.8 0 1.415-.39 1.709-1.087h.11c.081.67.703 1.148 1.503 1.148 1.572 0 2.57-1.415 2.57-3.643zm-7.177.704c0-1.197.54-1.907 1.456-1.907.93 0 1.524.738 1.524 1.907S8.308 9.84 7.371 9.84c-.895 0-1.442-.725-1.442-1.914z"></path>
                </svg>
                <input wire:model="email" autocomplete="off" placeholder="Adresse E-mail" class="input-field" type="email">
            </div>
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password field -->
        <div>
            <div class="field">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"></path>
                </svg>
                <input wire:model="password" placeholder="Mot de passe" class="input-field" type="password">
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons group -->
        <div class="btn">
            <button type="submit" wire:loading.attr="disabled" class="button1">
                <span wire:loading.remove wire:target="login">Se connecter</span>
                <span wire:loading wire:target="login">En cours...</span>
            </button>
            <button type="button" wire:click.prevent="$set('email', ''); $set('password', '');" class="button2">Reset</button>
        </div>

        <!-- Forgot password -->
        <button type="button" @click="showForgotAlert = !showForgotAlert" class="button3">Mot de passe oublié ?</button>
        
        <div x-show="showForgotAlert" x-cloak class="forgot-password-alert">
            Contactez l'administrateur Wassit.
        </div>

        <!-- Demo accounts divider -->
        <div class="demo-section-title">Comptes de démonstration</div>

        <!-- Demo Grid -->
        <div class="demo-grid" wire:loading.class="opacity-50 pointer-events-none">
            <!-- Admin -->
            <button type="button" wire:click="selectDemoAccount('admin')" class="demo-card">
                <div class="role-indicator admin"></div>
                <span class="role-name">Admin</span>
                <span class="role-email">admin@toururworld.com</span>
            </button>

            <!-- Comptable -->
            <button type="button" wire:click="selectDemoAccount('comptable')" class="demo-card">
                <div class="role-indicator comptable"></div>
                <span class="role-name">Comptable</span>
                <span class="role-email">comptable@...</span>
            </button>

            <!-- Superviseur -->
            <button type="button" wire:click="selectDemoAccount('superviseur')" class="demo-card">
                <div class="role-indicator superviseur"></div>
                <span class="role-name">Superviseur</span>
                <span class="role-email">superviseur@...</span>
            </button>

            <!-- Prévendeur -->
            <button type="button" wire:click="selectDemoAccount('preseller')" class="demo-card">
                <div class="role-indicator preseller"></div>
                <span class="role-name">Prévendeur</span>
                <span class="role-email">preseller@...</span>
            </button>
        </div>
    </form>
</div>
