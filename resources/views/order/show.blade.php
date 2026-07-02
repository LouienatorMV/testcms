@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Order #{{ $order->id }}</h1>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-gray-600 text-sm">Order Date</p>
                    <p class="text-lg font-semibold">{{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Status</p>
                    <p class="text-lg font-semibold">{{ ucfirst($order->status ?? 'Pending') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Total Amount</p>
                    <p class="text-lg font-semibold">${{ number_format($order->total_amount ?? 0, 2) }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Payment Status</p>
                    <p class="text-lg font-semibold">{{ ucfirst($order->payment_status ?? 'Pending') }}</p>
                </div>
            </div>
        </div>

        <h2 class="text-2xl font-bold mb-4">Order Items</h2>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Product</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Quantity</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->items ?? [] as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $item->product->name ?? 'Product' }}</td>
                        <td class="px-6 py-4">{{ $item->quantity }}</td>
                        <td class="px-6 py-4">${{ number_format($item->price, 2) }}</td>
                        <td class="px-6 py-4">${{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No items in this order</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-between">
            <a href="/" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
