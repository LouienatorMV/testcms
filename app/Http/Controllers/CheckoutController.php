<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $sessionCart = session()->get('cart', []);

        if (!empty($sessionCart)) {
            $products = collect($sessionCart)->map(function ($item, $productId) {
                return (object)[
                    'id' => $productId,
                    'product_id' => $item['id'] ?? $productId,
                    'name' => $item['name'] ?? $item['product_name'] ?? '',
                    'image' => $item['image'] ?? $item['product_image'] ?? 'default.jpg',
                    'price' => $item['price'] ?? 0,
                    'quantity' => $item['quantity'] ?? 1,
                    'user_name' => auth()->user()->name ?? 'Guest',
                ];
            });
        } else if (auth()->check()) {
            // Get user's cart and their items
            $userCart = Cart::where('user_id', auth()->id())->first();
            
            if ($userCart) {
                $cartItems = CartItem::where('cart_id', $userCart->id)
                    ->with(['product', 'user'])
                    ->get();
            } else {
                $cartItems = collect();
            }

            // Transform to include all necessary data
            $products = $cartItems->filter(function($item) {
                return $item->product !== null;
            })->map(function($item) {
                return (object)[
                    'id' => $item->id,
                    'product_id' => $item->product->id,
                    'name' => $item->product->product_name ?? 'Unknown Product',
                    'image' => $item->product->product_image ?? 'default.jpg',
                    'price' => $item->product->price ?? 0,
                    'quantity' => $item->quantity,
                    'user_name' => $item->user->name ?? 'Unknown',
                ];
            });
        } else {
            $products = collect();
        }

        $totalPrice = $products->sum(function($item) {
            return $item->price * $item->quantity;
        });
        $tax = $totalPrice * 0.12;
        $subtotal = $totalPrice - $tax;

        return view('checkout.checkout', compact('products', 'totalPrice', 'subtotal', 'tax'));
    }
}
