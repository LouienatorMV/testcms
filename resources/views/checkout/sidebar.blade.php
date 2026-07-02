<!-- RIGHT -->

        <div>

            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-10">

                <h2 class="font-bold text-xl mb-6">
                    Order Summary
                </h2>

                <!-- Product -->

                <div class="space-y-5">

                    @forelse ($products ?? [] as $product)
                        <div class="flex gap-4">

                            <img src="{{ asset( 'images/' . ($product->image ?? $product->product_image ?? 'default.jpg') ) }}"
                            class="w-20 h-20 rounded-lg object-cover">

                            <div class="flex-1">

                                <h3 class="font-semibold">
                                    {{ $product->name ?? $product->product_name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Qty: {{ $product->quantity }}
                                </p>

                            </div>

                            <span class="font-bold">
                                ₱{{ number_format($product->price * $product->quantity, 2) }}
                            </span>

                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No products in cart</p>
                    @endforelse

                    {{-- <div class="flex gap-4">

                        <img src="images/shoes.jpg"
                        class="w-20 h-20 rounded-lg object-cover">

                        <div class="flex-1">

                            <h3 class="font-semibold">
                                Pro Shoes
                            </h3>

                            <p class="text-sm text-gray-500">
                                Qty: 1
                            </p>

                        </div>

                        <span class="font-bold">
                            ₱549
                        </span>

                    </div> --}}

                </div>

                <hr class="my-6">

                <div class="flex gap-3">

                    <input
                    placeholder="Promo code"
                    class="flex-1 border rounded-lg px-4">

                    <button class="border px-5 rounded-lg">
                        Apply
                    </button>

                </div>

                <hr class="my-6">

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span>₱{{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Shipping</span>
                        <span class="text-lime-600 font-semibold">
                            FREE
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span>Taxes</span>
                        <span>₱{{ number_format($tax, 2) }}</span>
                    </div>

                </div>

                <hr class="my-6">

                <div class="flex justify-between text-2xl font-bold">

                    <span>Total</span>

                    <span>₱{{ number_format($totalPrice, 2) }}</span>

                </div>

                <button class="mt-8 w-full bg-lime-400 hover:bg-lime-300 rounded-lg py-4 font-bold text-black transition">

                    PLACE ORDER

                </button>

                <p class="text-center text-xs text-gray-400 mt-5">

                    Secure SSL Encrypted Checkout

                </p>

            </div>

        </div>