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
    public function add(Product $product, CartService $cartService)
    {
        $cartService->add($product);

        return back()->with('success', 'Product added to cart.');
    }

    public function list() {
         $cart = session()->get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))->get();
        $productCount = $products->count();
        $totalPrice = $products->sum('price');

        $cartItems = collect();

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
        CartItem::findOrFail($id)->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}