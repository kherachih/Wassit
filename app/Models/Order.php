<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'preseller_id',
        'driver_id',
        'supplier_id',
        'magasinier_id',
        'status',
        'notes',
        'scheduled_date',
        'scheduled_delivery_date',
        'loaded_quantity',
        'loading_status',
        'amount'
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'scheduled_delivery_date' => 'date',
        'amount' => 'decimal:2',
        'loaded_quantity' => 'integer',
    ];

    public function magasinier()
    {
        return $this->belongsTo(User::class, 'magasinier_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function preseller()
    {
        return $this->belongsTo(User::class, 'preseller_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Custom formatted ID accessor
    public function getFormattedIdAttribute()
    {
        return 'ORD-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
}
