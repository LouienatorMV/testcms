@extends('components.default')

@section('header')
@endsection


<div class="max-w-7xl mx-auto px-5 lg:px-8 py-10" style="margin-top: 5em;">

    <p class="text-sm text-gray-500 mb-2">
        SHOP / CHECKOUT
    </p>

    <h1 class="text-4xl font-bold text-slate-900 mb-10">
        Checkout
    </h1>

    <div class="grid lg:grid-cols-3 gap-8">

        <!-- LEFT -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Contact -->

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="font-bold text-xl mb-5">
                    Contact Information
                </h2>

                <div class="grid md:grid-cols-2 gap-5">

                    <div>
                        <label>Email Address</label>

                        <input
                        type="email"
                        class="w-full mt-2 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-lime-400 outline-none">
                    </div>

                    <div>

                        <label>Phone Number</label>

                        <input
                        type="text"
                        class="w-full mt-2 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-lime-400 outline-none">

                    </div>

                </div>

            </div>

            <!-- Shipping -->

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="font-bold text-xl mb-5">
                    Shipping Address
                </h2>

                <div class="grid md:grid-cols-2 gap-5">

                    <input placeholder="First Name"
                    class="border rounded-lg px-4 py-3">

                    <input placeholder="Last Name"
                    class="border rounded-lg px-4 py-3">

                    <input placeholder="Email"
                    class="border rounded-lg px-4 py-3 md:col-span-2">

                    <input placeholder="Phone"
                    class="border rounded-lg px-4 py-3 md:col-span-2">

                    <input placeholder="Street Address"
                    class="border rounded-lg px-4 py-3 md:col-span-2">

                    <input placeholder="Apartment / Unit"
                    class="border rounded-lg px-4 py-3 md:col-span-2">

                    <input placeholder="City"
                    class="border rounded-lg px-4 py-3">

                    <input placeholder="Province"
                    class="border rounded-lg px-4 py-3">

                    <input placeholder="ZIP Code"
                    class="border rounded-lg px-4 py-3">

                    <select class="border rounded-lg px-4 py-3">
                        <option>Philippines</option>
                    </select>

                </div>

            </div>

            <!-- Delivery -->

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="font-bold text-xl mb-5">
                    Delivery Method
                </h2>

                <div class="space-y-4">

                    <label class="flex justify-between border rounded-lg p-4 cursor-pointer">

                        <div>

                            <p class="font-semibold">
                                Standard Delivery
                            </p>

                            <small>3-5 Business Days</small>

                        </div>

                        <span>FREE</span>

                    </label>

                    <label class="flex justify-between border rounded-lg p-4 cursor-pointer">

                        <div>

                            <p class="font-semibold">
                                Express Delivery
                            </p>

                            <small>1-2 Business Days</small>

                        </div>

                        <span>₱299</span>

                    </label>

                </div>

            </div>

            <!-- Payment -->

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="font-bold text-xl mb-5">
                    Payment Method
                </h2>

                <div class="space-y-4">

                    <label class="border rounded-lg p-4 flex items-center gap-3 cursor-pointer">

                        <input type="radio" name="payment">

                        Credit / Debit Card

                    </label>

                    <label class="border rounded-lg p-4 flex items-center gap-3 cursor-pointer">

                        <input type="radio" name="payment">

                        GCash

                    </label>

                    <label class="border rounded-lg p-4 flex items-center gap-3 cursor-pointer">

                        <input type="radio" name="payment">

                        Maya

                    </label>

                    <label class="border rounded-lg p-4 flex items-center gap-3 cursor-pointer">

                        <input type="radio" name="payment">

                        Cash on Delivery

                    </label>

                </div>

            </div>

            <!-- Billing -->

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="font-bold text-xl mb-5">
                    Billing Address
                </h2>

                <label class="flex gap-3 items-center">

                    <input type="checkbox">

                    Same as shipping address

                </label>

            </div>

            <!-- Notes -->

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="font-bold text-xl mb-5">
                    Order Notes
                </h2>

                <textarea
                rows="5"
                placeholder="Leave delivery instructions..."
                class="border rounded-lg w-full p-4"></textarea>

            </div>

        </div>

        @include('checkout.sidebar')

    </div>

</div>


@include('components.footer')
</body>
</html>