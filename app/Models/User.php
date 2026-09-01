<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 
        'email', 
        'password',
        'phone',
        'wilaya',
        'is_active',
        'client_id',
        'preseller_id',
        'supervisor_id',
        'driver_status',
        'lat',
        'lng',
        'current_stop',
        'last_seen',
        'is_on_route',
        'progress',
        'assigned_wilayas',
        'assigned_communes',
        'domain_type'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen' => 'datetime',
            'is_active' => 'boolean',
            'is_on_route' => 'boolean',
            'assigned_wilayas' => 'array',
            'assigned_communes' => 'array',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function preseller()
    {
        return $this->belongsTo(User::class, 'preseller_id');
    }

    public function presellers()
    {
        return $this->hasMany(User::class, 'supervisor_id');
    }

    public function drivers()
    {
        return $this->hasMany(User::class, 'preseller_id');
    }

    public function ordersAsPreseller()
    {
        return $this->hasMany(Order::class, 'preseller_id');
    }

    public function ordersAsDriver()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    // Role mapping accessor
    public function getRoleAttribute()
    {
        $roleName = $this->roles->first()?->name;
        if (!$roleName) {
            return 'retailer'; // fallback default
        }
        
        $map = [
            'ADMIN' => 'admin',
            'COMPTABLE' => 'comptable',
            'SUPERVISEUR' => 'supervisor',
            'PREVENDEUR' => 'preseller',
            'LIVREUR' => 'driver',
            'RETAILER' => 'retailer',
            'DISTRIBUTOR' => 'distributor',
        ];
        
        return $map[$roleName] ?? strtolower($roleName);
    }

    // Avatar accessor
    public function getAvatarAttribute()
    {
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }
}

