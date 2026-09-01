<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MagasinierLog extends Model
{
    protected $fillable = [
        'order_id',
        'magasinier_id',
        'driver_id',
        'ordered_qty',
        'loaded_qty',
        'discrepancy_alert',
        'notes',
    ];

    protected $casts = [
        'ordered_qty' => 'integer',
        'loaded_qty' => 'integer',
        'discrepancy_alert' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function magasinier()
    {
        return $this->belongsTo(User::class, 'magasinier_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
