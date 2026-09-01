<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    protected $fillable = [
        'title',
        'description',
        'deadline',
        'target_wilaya',
        'status',
        'winner_response_id'
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function responses()
    {
        return $this->hasMany(TenderResponse::class);
    }

    public function winnerResponse()
    {
        return $this->belongsTo(TenderResponse::class, 'winner_response_id');
    }

    // Custom formatted ID accessor
    public function getFormattedIdAttribute()
    {
        return 'AO-2023-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
}
