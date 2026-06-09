<?php

namespace App\Http\Controllers;

// use App\Models\cr;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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
        $totalPrice = $products->sum('price');
        $users = User::where('role', 'user')->get();
        return view('admin.dashboard', compact('productCount', 'products', 'totalPrice', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('admin.contents.addProduct', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->file('product_image')->getError() !== 0) {
            dd('Upload failed');
        } 

         $validated = $request->validate([
            'product_name' => 'required',
            'price' => 'required|numeric|max:99999.99',
            'product_image' => 'required|image',
            
            'product_performance' => 'required|integer|min:0|max:100',
            'product_control' => 'required|integer|min:0|max:100',
            'product_spin' => 'required|integer|min:0|max:100',
        ]);

        $filename = null;

        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');

            $filename = Str::random(4) . '_' . $file->getClientOriginalName();

            $file->move(public_path('images'), $filename);
        }

        Product::create([
            'product_image' => $filename,
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'price' => $request->price,
            'product_performance' => $request->product_performance,
            'product_control' => $request->product_control,
            'product_spin' => $request->product_spin,
        ]);

        return redirect('admin/dashboard')
            ->with('success', 'Product Added Successfully!');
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
        // dd(
        //     $request->all(), 
        //     $request->hasFile('product_image')
        // );

         $product = Product::findOrFail($id);

        $validated = $request->validate([
            'product_name' => 'required',
            'price' => 'required|numeric|max:99999.99',
            'product_image' => 'nullable|image',
        ]);

        // default: keep old image
        $filename = $product->product_image;

        // if new image uploaded, replace it
        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');

            $filename = Str::random(10) . '_' . $file->getClientOriginalName();

            $file->move(public_path('images'), $filename);
        }

        // UPDATE instead of CREATE
        $product->update([
            'product_image' => $filename,
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'price' => $request->price,
            'product_performance' => $request->product_performance,
            'product_control' => $request->product_control,
            'product_spin' => $request->product_spin,
        ]);

        return redirect()->route('dashboard', )->with('success', 'Product updated successfully!');

        // return redirect()->route('admin.dashboard', $product->id)
        //     ->with('success', 'Product updated successfully!');
            
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // $products = Product::findOrFail($id);
        // $products->delete();

        // return redirect()->back();

         $product = Product::findOrFail($id);

        // 1. Check if image exists
        if ($product->product_image) {

            $imagePath = public_path('images/' . $product->product_image);

            // 2. Delete file if it exists
            if (Storage::exists($imagePath)) {
                Storage::delete($imagePath);
            }
        }

        // 3. Delete product record
        $product->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Product deleted successfully!');
    }
}