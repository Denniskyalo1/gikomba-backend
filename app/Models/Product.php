<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'image',
        'price',
        'category',
        'status',
    ];

    protected $casts = [
    'price' => 'decimal:2',
    ];

    public function seller()
    {
        return $this->belongsTo(seller::class);
    }
}
