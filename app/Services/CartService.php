<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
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
        // If user is authenticated, save to database
        if (auth()->check()) {
            $this->addToDatabase($product, $quantity);
        } else {
            // Otherwise, store in session
            $this->addToSession($product, $quantity);
        }
    }

    private function addToDatabase(Product $product, $quantity = 1): void
    {
        // Get or create cart for the authenticated user
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        // Check if item already exists
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $cartItem->increment('quantity', $quantity);
        } else {
            // Create new cart item
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'user_id' => auth()->id(),
            ]);
        }
    }

    private function addToSession(Product $product, $quantity = 1): void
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
