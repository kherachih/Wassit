<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category_id',
        'supplier_id',
        'price',
        'unit',
        'min_quantity',
        'stock',
        'is_active',
        'image_path',
        'pallet_size',
        'pallet_price_tiers'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'min_quantity' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'pallet_size' => 'integer',
        'pallet_price_tiers' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
}
