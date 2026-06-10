<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit/Update Product</title>

<script src="https://cdn.tailwindcss.com"></script>
</head>

<style>
    .range-wrapper {
    position: relative;
}

.range {
    width: 100%;
    position: relative;
    z-index: 2;
}

/* Background track */
.range-wrapper::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    height: 6px;
    background: rgba(255,255,255,0.1);
    transform: translateY(-50%);
    border-radius: 999px;
}

/* Glow fill */
.spec-bar-glow {
    position: absolute;
    top: 40%;
    left: 2px;
    height: 4px;
    width: 0%;
    transform: translateY(-50%);
    border-radius: 999px;
    background: #D8FF00;
    box-shadow: 0 0 12px #D8FF00;
    transition: width 0.2s ease;
    z-index: 1;
}

.spec-bar-glow {
    transition: width 0.25s ease;
}

.spec-bar-glow.active {
    animation: pulse 0.3s ease;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0px #D8FF00; }
    50% { box-shadow: 0 0 20px #D8FF00; }
    100% { box-shadow: 0 0 12px #D8FF00; }
}
</style>
<body class="bg-slate-100">

<!-- Hero Header -->
<section class="bg-[#041D3A] text-white">

    <div class="max-w-7xl mx-auto px-6 py-16">

        <span
            class="inline-block bg-[#D8FF00] text-black px-4 py-2 rounded-full text-xs font-bold tracking-wider">
            PRODUCT MANAGEMENT
        </span>

        <h1 class="text-5xl md:text-6xl font-black mt-6">
            EDIT/UPDATE PRODUCT
        </h1>

        <p class="text-slate-300 mt-4 max-w-xl">
            Create a new product and define its performance
            characteristics.
        </p>

    </div>

</section>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-6 py-10">

<form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
    <!-- Main Form -->
    <div
        class="grid lg:grid-cols-2 gap-8">

        <!-- Image Upload -->
        <div class="bg-white rounded-3xl shadow-lg p-8">

    <h2 class="text-2xl font-black text-[#041D3A] mb-6">
        FEATURED IMAGE
    </h2>
        <label
            class="border-4 border-dashed border-slate-300 rounded-2xl h-[400px] flex flex-col justify-center items-center cursor-pointer hover:border-[#D8FF00] transition relative overflow-hidden">

            @if($product->product_image)
                <img
                    id="imagePreview"
                    src="{{ asset('images/' . $product->product_image) }}"
                    alt="Current Product Image"
                    class="absolute inset-0 w-full h-full object-cover">
            @else
                <img
                    id="imagePreview"
                    src=""
                    alt="Preview"
                    class="hidden absolute inset-0 w-full h-full object-cover">
            @endif

            <div
                id="uploadPlaceholder"
                class="{{ $product->product_image ? 'hidden' : 'flex' }} flex-col items-center">

                <svg class="w-16 h-16 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M7 16a4 4 0 01-.88-7.9A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                    </path>
                </svg>

                <span class="mt-4 text-slate-500">
                    Click to change image
                </span>

            </div>

            <input
                id="productImage"
                name="product_image"
                type="file"
                accept="image/*"
                class="hidden">

        </label>

        </div>

                <!-- Product Information -->
                <div
                    class="bg-white rounded-3xl shadow-lg p-8">

                    <h2
                        class="text-2xl font-black text-[#041D3A] mb-6">
                        PRODUCT DETAILS
                    </h2>

                    <div class="space-y-6">

                        <div>
                            <label
                                class="block font-semibold mb-2">
                                Product Name
                            </label>

                            <input
                                name="product_name"
                                type="text"
                                value="{{ old('product_name', $product->product_name) }}"
                                class="w-full border border-slate-300 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-[#D8FF00]">
                        </div>

                        <div>
                            <label
                                class="block font-semibold mb-2">
                                Price
                            </label>

                            <input
                                name="price"
                                type="number"
                                step="0.01"
                                value="{{ old('price', $product->price) }}"
                                class="w-full border border-slate-300 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-[#D8FF00]">
                        </div>

                        <div>
                            <label
                                class="block font-semibold mb-2">
                                Product Description
                            </label>

                            <textarea
                                name="product_description"
                                rows="7"
                                class="w-full border border-slate-300 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-[#D8FF00]">{{ old('product_description', $product->product_description) }}</textarea>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Performance Section -->
            <div
                class="bg-[#041D3A] rounded-3xl p-8 text-white">

                <h2
                    class="text-4xl font-black mb-8">
                    PERFORMANCE METRICS
                </h2>

                <div
                    class="grid md:grid-cols-3 gap-6">

                    <!-- PERFORMANCE -->
<div class="stat-box bg-white/10 rounded-2xl p-6">
    <label class="font-bold text-[#D8FF00]">PERFORMANCE</label>

    <div class="range-wrapper mt-4">
        <input name="product_performance" type="range" min="1" max="100" value="90" class="range">
        <div class="spec-bar-glow"></div>
    </div>

    <input name="product_performance" type="number" value="{{ old('product_performance', $product->product_performance) }}"
        class="number mt-4 w-full bg-white text-black rounded-lg p-3">
</div>

<!-- CONTROL -->
<div class="stat-box bg-white/10 rounded-2xl p-6">
    <label class="font-bold text-[#D8FF00]">CONTROL</label>

    <div class="range-wrapper mt-4">
        <input name="product_control" type="range" min="1" max="100" value="85" class="range">
        <div class="spec-bar-glow"></div>
    </div>

    <input name="product_control" type="number" value="{{ old('product_control', $product->product_control) }}"
        class="number mt-4 w-full bg-white text-black rounded-lg p-3">
</div>

<!-- SPIN -->
<div class="stat-box bg-white/10 rounded-2xl p-6">
    <label class="font-bold text-[#D8FF00]">SPIN</label>

    <div class="range-wrapper mt-4">
        <input name="product_spin" type="range" min="1" max="100" value="92" class="range">
        <div class="spec-bar-glow"></div>
    </div>

    <input name="product_spin" type="number" value="{{ old('product_spin', $product->product_spin) }}"
        class="number mt-4 w-full bg-white text-black rounded-lg p-3">
</div>
                </div>

            </div>

            <!-- Buttons -->
            <div
                class="flex flex-col sm:flex-row gap-4 justify-end">

                <a href="{{ url('admin/dashboard') }}"
                    type="button"
                    class="px-8 py-4 border border-slate-300 rounded-xl bg-white">
                    Cancel
        </a>

                <button
                    type="submit"
                    class="px-10 py-4 bg-[#D8FF00] text-black font-black rounded-xl hover:opacity-90">
                    SAVE PRODUCT
                </button>

            </div>

</form>

</div>

<script>
document.getElementById('productImage').addEventListener('change', function(e) {

    
    const file = e.target.files[0];

    if (!file) return;

    const reader = new FileReader();

    reader.onload = function (event) {
        const preview = document.getElementById('imagePreview');

        preview.src = event.target.result;
        preview.classList.remove('hidden');

        document.getElementById('uploadPlaceholder').classList.add('hidden');
    };

    reader.readAsDataURL(file);

});

document.querySelectorAll('.stat-box').forEach(box => {
    const range = box.querySelector('.range');
    const number = box.querySelector('.number');
    const glow = box.querySelector('.spec-bar-glow');

    function update(value) {
        const val = Math.min(100, Math.max(1, value));

        range.value = val;
        number.value = val;

        glow.style.width = val + '%';
    }

    // init
    update(range.value);

    // range input
    range.addEventListener('input', e => {
        update(e.target.value);
    });

    // number input
    number.addEventListener('input', e => {
        update(e.target.value);
    });
});
</script>

</body>
</html>