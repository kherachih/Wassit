<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'client_id',
        'preseller_id',
        'amount',
        'method',
        'status',
        'validated_by',
        'validated_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'validated_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function preseller()
    {
        return $this->belongsTo(User::class, 'preseller_id');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    // Custom formatted ID accessor
    public function getFormattedIdAttribute()
    {
        return 'PAY-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
}
