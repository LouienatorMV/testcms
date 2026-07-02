<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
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
                ];
            });
        } else {
            // Get cart items for authenticated user
            $cartItems = CartItem::with('product')
                ->where('user_id', auth()->id())
                ->get();

            // Transform to include all necessary data
            $products = $cartItems->map(function($item) {
                return (object)[
                    'id' => $item->id,
                    'product_id' => $item->product->id,
                    'name' => $item->product->product_name,
                    'image' => $item->product->product_image ?? 'default.jpg',
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ];
            });
        }

        $totalPrice = $products->sum(function($item) {
            return $item->price * $item->quantity;
        });
        $tax = $totalPrice * 0.12;
        $subtotal = $totalPrice - $tax;

        return view('checkout.checkout', compact('products', 'totalPrice', 'subtotal', 'tax'));
    }
}
