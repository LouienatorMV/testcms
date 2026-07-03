<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Models\Cart;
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
        $sessionCart = session()->get('cart', []);

        if (!empty($sessionCart)) {
            $products = collect($sessionCart)->map(function ($item, $productId) {
                return (object)[
                    'id' => $productId,
                    'product_id' => $item['id'] ?? $productId,
                    'product_name' => $item['name'] ?? $item['product_name'] ?? '',
                    'product_image' => $item['image'] ?? $item['product_image'] ?? 'default.jpg',
                    'price' => $item['price'] ?? 0,
                    'quantity' => $item['quantity'] ?? 1,
                    'product_performance' => $item['product_performance'] ?? null,
                    'product_control' => $item['product_control'] ?? null,
                    'product_spin' => $item['product_spin'] ?? null,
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

                $products = $cartItems->filter(function($item) {
                    return $item->product !== null;
                })->map(function($item) {
                    return (object)[
                        'id' => $item->id,
                        'product_id' => $item->product->id,
                        'product_name' => $item->product->product_name ?? 'Unknown Product',
                        'product_image' => $item->product->product_image ?? 'default.jpg',
                        'price' => $item->product->price ?? 0,
                        'quantity' => $item->quantity,
                        'product_performance' => $item->product->product_performance ?? null,
                        'product_control' => $item->product->product_control ?? null,
                        'product_spin' => $item->product->product_spin ?? null,
                        'user_name' => $item->user->name ?? 'Unknown',
                    ];
                });
            } else {
                $products = collect();
            }
        } else {
            $products = collect();
        }

        $productCount = $products->count();
        $totalPrice = $products->sum(function($item) {
            return $item->price * $item->quantity;
        });
        $tax = $totalPrice * 0.12;
        $subtotal = $totalPrice - $tax;

        return view('cart.list', compact(
            'products',
            'totalPrice',
            'productCount',
            'tax',
            'subtotal'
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

    public function update(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        // Try session-based cart first
        $cart = session()->get('cart', []);

        if (isset($cart[$validated['product_id']])) {
            $cart[$validated['product_id']]['quantity'] = $validated['quantity'];
            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => 'Cart updated',
                'quantity' => $validated['quantity']
            ]);
        }

        // For database-based cart - treat product_id as CartItem ID if it's a large number
        // Otherwise look up by product ID
        if (auth()->check()) {
            // First try to find CartItem by ID (passed as product_id for database items)
            $cartItem = CartItem::find($validated['product_id']);
            
            if ($cartItem && $cartItem->user_id === auth()->id()) {
                $cartItem->update(['quantity' => $validated['quantity']]);
                return response()->json([
                    'success' => true,
                    'message' => 'Cart updated',
                    'quantity' => $validated['quantity']
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Cart item not found'
        ], 404);
    }
}