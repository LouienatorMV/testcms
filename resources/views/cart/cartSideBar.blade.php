<!-- Order Summary Sidebar -->
<aside class="lg:col-span-4">
<div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_4px_20px_rgba(15,23,42,0.08)] border border-outline/5 sticky top-24">
<h2 class="font-headline-md text-body-lg font-bold mb-6 border-b border-outline/10 pb-4">ORDER SUMMARY</h2>
<div class="space-y-4 mb-6">
<div class="flex justify-between items-center text-secondary font-body-md">
<span>Subtotal ({{ $productCount }} items)</span>
<span class="text-on-surface font-medium">₱{{ $subtotal }}</span>
</div>
<div class="flex justify-between items-center text-secondary font-body-md">
<span>Shipping</span>
<span class="text-primary font-bold">FREE</span>
</div>
<div class="flex justify-between items-center text-secondary font-body-md">
<span>Estimated Taxes</span>
<span class="text-on-surface font-medium">₱{{ $tax }}</span>
</div>
</div>
<div class="border-t border-outline/10 pt-4 mb-8">
<div class="flex justify-between items-center mb-1">
<span class="font-headline-md text-body-lg font-bold">TOTAL</span>
<span class="font-headline-md text-headline-md text-on-surface">₱{{ $totalPrice }}</span>
</div>
<p class="text-caption text-secondary">Currency: PHP</p>
</div>
<!-- Promo Code -->
<div class="mb-8">
<label class="block font-label-bold text-caption uppercase text-secondary mb-2" for="promo">Promo Code</label>
<div class="flex gap-2">
<input class="flex-grow px-4 py-2 bg-surface border border-outline/20 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 text-body-md" id="promo" placeholder="Enter code" type="text"/>
<button class="px-4 py-2 border border-on-surface font-label-bold text-caption uppercase hover:bg-on-surface hover:text-surface transition-colors rounded-lg">Apply</button>
</div>
</div>
<!-- CTA -->
<a href="{{ route('checkout') }}"
    {{ $productCount == 0 ? 'disabled' : '' }}
    class="w-full bg-primary-fixed hover:bg-primary-fixed-dim text-on-primary-fixed font-headline-md text-body-lg py-4 rounded-lg uppercase tracking-wider transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
    PROCEED TO CHECKOUT
</a>
<!-- Payment Icons -->
<div class="flex flex-col items-center gap-4">
<p class="font-label-bold text-caption uppercase text-secondary/60">ACCEPTED PAYMENTS</p>
<div class="flex justify-center gap-4 opacity-50">
<span class="material-symbols-outlined text-[32px]">credit_card</span>
<span class="material-symbols-outlined text-[32px]">account_balance_wallet</span>
<span class="material-symbols-outlined text-[32px]">payments</span>
</div>
</div>
</div>
</aside>
</div>