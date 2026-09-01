<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'wilaya',
        'commune',
        'overdue_balance',
        'rc_number',
        'second_rc_number',
        'rc_photo_path',
        'second_rc_photo_path',
        'client_type',
        'target_wilayas',
        'tier',
        'dedicated_driver_id',
        'total_sales',
        'preseller_id',
        'activities'
    ];

    protected $casts = [
        'overdue_balance' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'activities' => 'array',
        'target_wilayas' => 'array',
    ];

    public function dedicatedDriver()
    {
        return $this->belongsTo(User::class, 'dedicated_driver_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
