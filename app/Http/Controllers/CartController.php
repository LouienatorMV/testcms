<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
    public function add(Request $request, Product $product, CartService $cartService)
    {
        $quantity = $request->input('quantity', 1);
        $cartService->add($product, $quantity);

        return back()->with('success', 'Product added to cart.');
    }

    public function list() {
         $cart = session()->get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))->get();
        $productCount = $products->count();
        $totalPrice = $products->sum('price');

        $cartItems = $products->map(function($product) {
            return (object)[
                'id' => $product->id,
                'product_id' => $product->id
            ];
        });

        return view('cart.list', compact(
            'products',
            'totalPrice',
            'productCount',
            'cartItems'
        ));
    }

    public function index()
{
    $cartItems = CartItem::all();

    return view('cart.list', compact('cartItems'));
}

   public function remove($id)
    {
        // For session-based cart
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return back()->with('success', 'Item removed from cart.');
        }

        // For database-based cart (CartItem model)
        $cartItem = CartItem::findOrFail($id);

        // Ensure the item belongs to the authenticated user
        if (auth()->check() && $cartItem->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        $cartItem->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}