<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $productService;

    public function index()
    {
        $products = Product::all();
        $page = Page::with('sections.fields')
            ->where('slug', 'home')
            ->first();

        return view('home', compact('products', 'page'));
    }

    public function all()
    {
        $products = Product::all();
        return view('product.allProduct', compact('products'));
    }

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd('controller reached');
        $products = Product::all();
        return view('admin.contents.addProduct', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product = $this->productService->createProduct($request);

        return redirect('admin/dashboard')->with('success', 'Product Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // $products = Product::all();
        $products = Product::findOrFail($id);
        return view('product.item', compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $product = Product::findOrFail($id);
        return view('admin.contents.editProduct', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->productService->updateProduct($request, $id);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Product updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
          $this->productService->deleteProduct($id);
          return back()->with('success', 'Product deleted successfully!');
    }
    
}
