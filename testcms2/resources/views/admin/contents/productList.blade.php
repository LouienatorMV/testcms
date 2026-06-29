<!-- Product Header -->
<div class="flex flex-col md:flex-row justify-between md:items-center mb-8 gap-4">

    <div>
        <h2 class="text-4xl font-black text-[#041D3A]">
            PRODUCT LIST
        </h2>

        <div class="w-20 h-1 bg-[#D8FF00] mt-2"></div>
    </div>

    <a href="{{ route('addproduct') }}" class="bg-[#041D3A] text-white px-6 py-3 rounded-xl" >
        + Add Product
    </a>

</div>

<!-- Product Grid -->
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-8">

    

    <!-- Product Card -->
   @if ($products->isNotEmpty())
   
        @foreach ($products as $product)
    
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg">

        <img
            src="{{ asset('images/' . $product->product_image) }}"
            class="h-72 w-full object-cover">

        <div class="p-6">

            <div class="flex justify-between">
                <h3 class="font-black text-2xl">
                    {{ $product->product_name }}
                </h3>

                <span
                    class="text-[#7BA100] text-2xl font-black">
                    ₱{{ $product->price }}
                </span>
            </div>

            <p class="text-slate-500 mt-3">
                {{ $product->description }}
            </p>

            <div class="flex gap-3 mt-6">

                <a href="{{ route('product.update', $product->id) }}"
                    class="flex-1 border border-slate-300 py-3 rounded-lg hover:bg-slate-100" style="text-align: center">
                    Edit
            </a>

                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button class="flex-1 bg-red-500 text-white py-3 rounded-lg" type="submit" onclick="return confirm('Are you sure you want to delete?')" class="w-full border border-slate-300 py-3 rounded-lg hover:bg-slate-100" style="width: 100%">
                        Delete
                    </button>
                </form>

            </div>

        </div>

    </div>

    @endforeach
   @else
       No Products Available
   @endif
    
</div>