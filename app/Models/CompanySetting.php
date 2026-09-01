<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'supplier_id',
        'subscription_type',
        'silver_threshold',
        'gold_threshold',
    ];

    protected $casts = [
        'silver_threshold' => 'decimal:2',
        'gold_threshold' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
}
