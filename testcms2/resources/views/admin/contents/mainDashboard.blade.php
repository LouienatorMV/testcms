<!-- Stats -->
<div class="grid md:grid-cols-3 gap-6 mb-10">

    <div class="bg-white rounded-3xl p-8 shadow">
        <p class="text-slate-500">Total Products</p>
        <h3 class="text-5xl font-black mt-2">{{ \App\Models\Product::count() }}</h3>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow">
        <p class="text-slate-500">Users</p>
        <h3 class="text-5xl font-black mt-2">{{ \App\Models\User::where('role', 'user')->count() }}</h3>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow">
        <p class="text-slate-500">Inventory Value</p>
        <h3 class="text-5xl font-black mt-2">₱{{ $totalPrice }}</h3>
    </div>

</div>

