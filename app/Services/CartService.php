<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    
    public function add(Product $product): void
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            $cart[$product->id]['quantity']++;

        } else {

            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->product_name,
                'price' => $product->price,
                'image' => $product->product_image,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);
    }
}
