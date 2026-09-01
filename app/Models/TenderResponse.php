<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderResponse extends Model
{
    protected $fillable = [
        'tender_id',
        'client_id',
        'price_offer',
        'is_winner'
    ];

    protected $casts = [
        'price_offer' => 'decimal:2',
        'is_winner' => 'boolean',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
