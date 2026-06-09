<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CMS Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
.hero-bg{
    background: linear-gradient(
        rgba(4,29,58,.85),
        rgba(4,29,58,.85)
    ),
    url('https://images.unsplash.com/photo-1517649763962-0c623066013b');
    background-size: cover;
    background-position: center;
}
</style>

</head>
<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed md:relative z-50 -translate-x-full md:translate-x-0 transition-transform duration-300 w-72 bg-[#041D3A] text-white">

        <div class="p-8 border-b border-slate-700">
            <h1 class="text-3xl font-black">
                CMS<span class="text-[#D8FF00]">PRO</span>
            </h1>
        </div>

        <nav class="p-6 space-y-3">

            <a href="#" class="block bg-[#D8FF00] text-black px-4 py-3 rounded-xl font-bold">
                Dashboard
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-slate-800">
                Products
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-slate-800">
                Categories
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-slate-800">
                Users
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-slate-800">
                Settings
            </a>

        </nav>

        <div class="absolute bottom-0 w-full p-6">
            <button
                class="w-full bg-red-500 hover:bg-red-600 py-3 rounded-xl">
                Logout
            </button>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-1">

        <!-- Mobile Header -->
        <header class="bg-white md:hidden p-4 shadow flex justify-between">
            <h2 class="font-bold text-xl">CMS Dashboard</h2>

            <button id="menuBtn">
                ☰
            </button>
        </header>

        <!-- Hero Section -->
        <section class="hero-bg text-white p-8 md:p-16">

            <div class="max-w-3xl">

                <span
                    class="bg-[#D8FF00] text-black px-4 py-2 rounded-full text-xs font-bold">
                    PRODUCT MANAGEMENT SYSTEM
                </span>

                <h1
                    class="text-5xl md:text-7xl font-black mt-6 leading-none">
                    MANAGE YOUR PRODUCTS
                </h1>

                <p class="mt-6 text-slate-300 max-w-xl">
                    Add, edit and organize your inventory with a modern
                    dashboard built for speed and productivity.
                </p>

                <button
                    class="mt-8 bg-[#D8FF00] text-black font-bold px-8 py-4 rounded-xl">
                    + Add Product
                </button>

            </div>

        </section>

        <!-- Dashboard Content -->
        <div class="p-6 md:p-10">

            <!-- Stats -->
            <div class="grid md:grid-cols-3 gap-6 mb-10">

                <div class="bg-white rounded-3xl p-8 shadow">
                    <p class="text-slate-500">Total Products</p>
                    <h3 class="text-5xl font-black mt-2">{{ \App\Models\Product::count() }}</h3>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow">
                    <p class="text-slate-500">Categories</p>
                    <h3 class="text-5xl font-black mt-2">15</h3>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow">
                    <p class="text-slate-500">Inventory Value</p>
                    <h3 class="text-5xl font-black mt-2">$25K</h3>
                </div>

            </div>

            <!-- Product Header -->
            <div class="flex flex-col md:flex-row justify-between md:items-center mb-8 gap-4">

                <div>
                    <h2 class="text-4xl font-black text-[#041D3A]">
                        PRODUCT LIST
                    </h2>

                    <div class="w-20 h-1 bg-[#D8FF00] mt-2"></div>
                </div>

                <button
                    class="bg-[#041D3A] text-white px-6 py-3 rounded-xl">
                    + Add Product
                </button>

            </div>

            <!-- Product Grid -->
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-8">

                <!-- Product Card -->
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
                                {{ $product->price }}
                            </span>
                        </div>

                        <p class="text-slate-500 mt-3">
                            {{ $product->description }}
                        </p>

                        <div class="flex gap-3 mt-6">

                            <button
                                class="flex-1 border border-slate-300 py-3 rounded-lg hover:bg-slate-100">
                                Edit
                            </button>

                            <button
                                class="flex-1 bg-red-500 text-white py-3 rounded-lg">
                                Delete
                            </button>

                        </div>

                    </div>

                </div>


                @endforeach
                {{-- <!-- Product Card -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg">

                    <img
                        src="https://images.unsplash.com/photo-1517466787929-bc90951d0974"
                        class="h-72 w-full object-cover">

                    <div class="p-6">

                        <div class="flex justify-between">
                            <h3 class="font-black text-2xl">
                                Velocity X
                            </h3>

                            <span
                                class="text-[#7BA100] text-2xl font-black">
                                $219
                            </span>
                        </div>

                        <p class="text-slate-500 mt-3">
                            Optimized for speed and control.
                        </p>

                        <div class="flex gap-3 mt-6">

                            <button
                                class="flex-1 border border-slate-300 py-3 rounded-lg">
                                Edit
                            </button>

                            <button
                                class="flex-1 bg-red-500 text-white py-3 rounded-lg">
                                Delete
                            </button>

                        </div>

                    </div>

                </div>

                <!-- Product Card -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg">

                    <img
                        src="https://images.unsplash.com/photo-1511884642898-4c92249e20b6"
                        class="h-72 w-full object-cover">

                    <div class="p-6">

                        <div class="flex justify-between">
                            <h3 class="font-black text-2xl">
                                Stealth Pro
                            </h3>

                            <span
                                class="text-[#7BA100] text-2xl font-black">
                                $279
                            </span>
                        </div>

                        <p class="text-slate-500 mt-3">
                            Premium vibration damping technology.
                        </p>

                        <div class="flex gap-3 mt-6">

                            <button
                                class="flex-1 border border-slate-300 py-3 rounded-lg">
                                Edit
                            </button>

                            <button
                                class="flex-1 bg-red-500 text-white py-3 rounded-lg">
                                Delete
                            </button>

                        </div>

                    </div>

                </div> --}}

            </div>

        </div>

    </main>

</div>

<script>

const sidebar = document.getElementById('sidebar');
const menuBtn = document.getElementById('menuBtn');

menuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
});

</script>

</body>
</html>