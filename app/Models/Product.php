<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_image',
        'product_name',
        'product_description',
        'price',
        'product_performance',
        'product_control',
        'product_spin'
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}