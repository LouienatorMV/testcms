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
    
    public function add(Product $product, $quantity = 1): void
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            $cart[$product->id]['quantity'] += $quantity;

        } else {

            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->product_name,
                'price' => $product->price,
                'image' => $product->product_image,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);
    }
}
