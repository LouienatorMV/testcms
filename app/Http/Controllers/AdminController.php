<?php

namespace App\Http\Controllers;

// use App\Models\cr;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use App\Models\User;
use App\Services\PageSectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function dashboard()
    {
        $products = Product::all();
        $productCount = Product::count();
        $userCount = User::where('role', 'user')->count();
        $totalPrice = $products->sum('price');
        $users = User::where('role', 'user')->get();
        $page = Page::with('sections.fields')
            ->where('slug', 'home')
            ->first();

        return view('admin.dashboard', compact('productCount', 'products', 'totalPrice', 'users', 'page'));
        // return view('admin.dashboard', ['homePage' => $page], compact('productCount', 'products', 'totalPrice', 'users', 'page'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(cr $cr)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit($id)
    {        
        $product = Product::findOrFail($id);
        return view('admin.contents.editProduct', compact('product'));
    }

    /**sv
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
      //
    }

    public function profile()
    {
        return view('profile.user-profile');
    }
}