<?php

namespace App\Services;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createProduct(Request $request)
    {
        // Lo$filename = null;
         $filename = 'high5.png';

        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $filename = Str::random(4) . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
        }

        return Product::create([
            'product_image' => $filename,
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'price' => $request->price,
            'product_performance' => $request->product_performance,
            'product_control' => $request->product_control,
            'product_spin' => $request->product_spin,
        ]);
    }

    // public function deleteProductWithImage(Product $product)
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        // delete image if exists
        if ($product->product_image) {
            $imagePath = public_path('images/' . $product->product_image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        // delete database record
        $product->delete();
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Keep the current image by default
        $filename = $product->product_image;

        // Upload a new image if provided
        if ($request->hasFile('product_image')) {

            // Delete the old image
            if ($filename) {
                $oldImage = public_path('images/' . $filename);

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $file = $request->file('product_image');
            $filename = Str::random(4) . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
        }

        $product->update([
            'product_image' => $filename,
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'price' => $request->price,
            'product_performance' => $request->product_performance,
            'product_control' => $request->product_control,
            'product_spin' => $request->product_spin,
        ]);

        return $product;
    }
}
