@extends('components.default')

@section('header')
@endsection

<main class="pt-32 pb-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<!-- Breadcrumbs -->
<nav class="mb-8 flex items-center gap-2 text-secondary">
<a class="font-label-bold text-label-bold uppercase hover:text-primary" href="#">Shop</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="font-label-bold text-label-bold uppercase text-on-surface">Your Shopping Cart</span>
</nav>
<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg mb-12 tracking-tight">CART SUMMARY</h1>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<!-- Cart Items List -->
<div class="lg:col-span-8 space-y-gutter">
<!-- Item 1 -->
<div class="cart-item-hover flex flex-col md:flex-row bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 items-center gap-6 border border-outline/5">
<div class="w-full md:w-32 h-32 bg-surface-container-low rounded-lg overflow-hidden flex-shrink-0">
<img alt="Pro-Spin Stealth Paddle" class="w-full h-full object-cover" data-alt="A professional carbon fiber pickleball paddle with a sleek matte finish, featuring bold Electric Lime accents on the rim. The lighting is crisp and studio-quality, emphasizing the high-tech texture of the paddle surface against a clean, minimalist slate background. The image exudes high-performance athletic energy." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWmwlaWwoTJhrOkzpKLn2c4yjRdUXvNlrRttSrUVoTQF7IuBE4kdUp5LiDPts7rD1L2Xp6_r6TbedUX_vXhtg_pMwwft9htyZw774rnOkM0uitkDV1ASWBdfHThdpnFU-Cjopu48Dymt0yLFKZwUK8UwUSEh0cK23tAjhnwH87AJ3bw8KsrA8Qi-XDTc161Kigm5uiR07nOtfqYLyVvrx8k-ufdZDuXgyN92lLsfxI0VHQRMYEOQOTOXVp3F3shGjrJFhb-s1gbo8"/>
</div>
<div class="flex-grow text-center md:text-left">
<div class="flex flex-col md:flex-row md:justify-between items-center mb-2">
<h3 class="font-headline-md text-body-lg font-bold">STEALTH PRO-SERIES V2</h3>
<span class="font-headline-md text-body-lg text-primary">$189.00</span>
</div>
<p class="text-secondary font-body-md mb-4">Weight: 8.0oz | Grip Size: 4 1/4"</p>
<div class="flex flex-wrap justify-center md:justify-start items-center gap-4">
<div class="flex items-center border border-outline/20 rounded-lg bg-surface">
<button class="quantity-btn p-2 hover:bg-primary-container transition-colors rounded-l-lg">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<span class="px-6 font-bold text-on-surface">1</span>
<button class="quantity-btn p-2 hover:bg-primary-container transition-colors rounded-r-lg">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
<button class="flex items-center gap-1 text-secondary hover:text-error transition-colors font-label-bold text-caption uppercase">
<span class="material-symbols-outlined text-[18px]">delete</span>
                                Remove
                            </button>
</div>
</div>
</div>
<!-- Item 2 -->
<div class="cart-item-hover flex flex-col md:flex-row bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 items-center gap-6 border border-outline/5">
<div class="w-full md:w-32 h-32 bg-surface-container-low rounded-lg overflow-hidden flex-shrink-0">
<img alt="Pro-Spin Elite Balls" class="w-full h-full object-cover" data-alt="A pack of premium optic yellow pickleball balls, stacked neatly. The lighting is vibrant and energetic, highlighting the aerodynamic hole pattern and the high-visibility neon color. The background is a sophisticated deep navy, creating a strong athletic contrast that matches the Pro-Spin brand identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMoq0GxRzr64vOw6yo7ahczchgXzxb9U7hDZrNJzYE6NC9o_48sZR9KHzQdCyunI5d5zHMqiYU9cA220-C7hMMcvDvq4H3zFJX7iJYreouO0j28UA38tt40lEUlt4A7RIuDXTj08qq6DYhH39GEEfSsALy1sWYwHJtAe7YKAnnlmnjoMDZcTBmK7bVfQs3MB4hehOSVSqXYQmr1OTYeRT_OBNN6FfpbGIZIDReplTuBgI4Nnv5-QdNs1E-KaQAushZLkVj0nfajoE"/>
</div>
<div class="flex-grow text-center md:text-left">
<div class="flex flex-col md:flex-row md:justify-between items-center mb-2">
<h3 class="font-headline-md text-body-lg font-bold">HIGH-VIS ELITE BALLS (6-PACK)</h3>
<span class="font-headline-md text-body-lg text-primary">$24.00</span>
</div>
<p class="text-secondary font-body-md mb-4">Color: Neon Optic Yellow</p>
<div class="flex flex-wrap justify-center md:justify-start items-center gap-4">
<div class="flex items-center border border-outline/20 rounded-lg bg-surface">
<button class="quantity-btn p-2 hover:bg-primary-container transition-colors rounded-l-lg">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<span class="px-6 font-bold text-on-surface">2</span>
<button class="quantity-btn p-2 hover:bg-primary-container transition-colors rounded-r-lg">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
<button class="flex items-center gap-1 text-secondary hover:text-error transition-colors font-label-bold text-caption uppercase">
<span class="material-symbols-outlined text-[18px]">delete</span>
                                Remove
                            </button>
</div>
</div>
</div>
<!-- Trust Badges -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-unit pt-4">
<div class="flex items-center gap-3 p-4 bg-primary-container/30 rounded-xl">
<span class="material-symbols-outlined text-primary" data-weight="fill">local_shipping</span>
<div class="flex flex-col">
<span class="font-label-bold text-caption uppercase text-primary">Free Shipping</span>
<span class="text-[10px] text-on-surface/70">On orders over $100</span>
</div>
</div>
<div class="flex items-center gap-3 p-4 bg-tertiary-container/50 rounded-xl">
<span class="material-symbols-outlined text-tertiary">verified_user</span>
<div class="flex flex-col">
<span class="font-label-bold text-caption uppercase text-tertiary">Secure Payment</span>
<span class="text-[10px] text-on-surface/70">SSL Encrypted Checkout</span>
</div>
</div>
<div class="flex items-center gap-3 p-4 bg-tertiary-container/50 rounded-xl">
<span class="material-symbols-outlined text-tertiary">published_with_changes</span>
<div class="flex flex-col">
<span class="font-label-bold text-caption uppercase text-tertiary">30-Day Trial</span>
<span class="text-[10px] text-on-surface/70">Performance Guaranteed</span>
</div>
</div>
</div>
</div>
<!-- Order Summary Sidebar -->
<aside class="lg:col-span-4">
<div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0_4px_20px_rgba(15,23,42,0.08)] border border-outline/5 sticky top-24">
<h2 class="font-headline-md text-body-lg font-bold mb-6 border-b border-outline/10 pb-4">ORDER SUMMARY</h2>
<div class="space-y-4 mb-6">
<div class="flex justify-between items-center text-secondary font-body-md">
<span>Subtotal (3 items)</span>
<span class="text-on-surface font-medium">$213.00</span>
</div>
<div class="flex justify-between items-center text-secondary font-body-md">
<span>Shipping</span>
<span class="text-primary font-bold">FREE</span>
</div>
<div class="flex justify-between items-center text-secondary font-body-md">
<span>Estimated Taxes</span>
<span class="text-on-surface font-medium">$17.04</span>
</div>
</div>
<div class="border-t border-outline/10 pt-4 mb-8">
<div class="flex justify-between items-center mb-1">
<span class="font-headline-md text-body-lg font-bold">TOTAL</span>
<span class="font-headline-md text-headline-md text-on-surface">$230.04</span>
</div>
<p class="text-caption text-secondary">Currency: USD</p>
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
<button class="w-full bg-primary-fixed hover:bg-primary-fixed-dim text-on-primary-fixed font-headline-md text-body-lg py-4 rounded-lg uppercase tracking-wider transition-all duration-300 transform active:scale-95 shadow-lg shadow-primary-fixed/20 mb-6">
                        PROCEED TO CHECKOUT
                    </button>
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
<!-- Recommended / Upsell -->
<section class="mt-24">
<h2 class="font-headline-md text-body-lg font-bold mb-8 uppercase tracking-widest text-center">ADD-ONS FOR PEAK PERFORMANCE</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-gutter">
<div class="group cursor-pointer">
<div class="aspect-square bg-surface-container-low rounded-xl mb-4 overflow-hidden shadow-sm group-hover:shadow-md transition-all duration-300">
<img alt="Overgrip Pack" class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="A set of high-performance paddle overgrips in athletic white. The image focuses on the tactile texture of the grips, shown in a studio environment with soft directional lighting that highlights the anti-slip surface. The mood is clean, professional, and performance-driven." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBq0sQU_uWSg-dXYrYQFkpKybvXNb89nehWSX2EGwfz5RSSxZpg4p2u7YIZrGUJBY5vZdA72wIsRh2dkILAtJW9ehX7vWoV5lHxfMwvYr8MHlq027zgo8t4JDCJVi3VDgRCg2YpYjvv4NM_O0O5NPhLjhbQFG_4mZ8Rnww2V7EPC-AuHKyK_t6O6q0brNkVU4g-RcGQ_MwYBMdQsl2ECAm3Eo7xOHufKj7Pt2vhiuiPdiK_cDfAFXzpg7YpWnfRZ7dy3aQAZaXsZp8"/>
</div>
<h4 class="font-label-bold text-caption uppercase mb-1">PRO-GRIP OVERWRAPS</h4>
<span class="text-primary font-bold">$12.00</span>
</div>
<div class="group cursor-pointer">
<div class="aspect-square bg-surface-container-low rounded-xl mb-4 overflow-hidden shadow-sm group-hover:shadow-md transition-all duration-300">
<img alt="Hydro Bottle" class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="A sleek, insulated water bottle for athletes in deep navy blue with an Electric Lime logo. The bottle has condensation droplets to imply chilled hydration, set against a bright, modern athletic background. The composition is clean and focused on essential gear for the court." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDZkaI04PWwZAFwC3t2CNyfFoLAN6lgVGXSKSA0QQ-qWKvLnORb1fbF4nozDTBx9rVAm5NyKY2MDXuyVeFgdWx9xrE3RQO7LNLOmUOcb2bUB3kesd-Njiw8Nrl6jHQlTT85O7WSoyE85cQx51jGIMrAA0MA2-16x51W3xzLBJVsYALn-Hs9HQIOrOKq4Td9yVKVnrYI4IWgOAwsFcv6LI8z0XDZ2sZ2gfkQzfiAj5B-Lf6A78vMhhQZ2UyHvrxfuhfGKwDSzrJ3zY"/>
</div>
<h4 class="font-label-bold text-caption uppercase mb-1">HYDRO-CORE BOTTLE</h4>
<span class="text-primary font-bold">$35.00</span>
</div>
<div class="group cursor-pointer">
<div class="aspect-square bg-surface-container-low rounded-xl mb-4 overflow-hidden shadow-sm group-hover:shadow-md transition-all duration-300">
<img alt="Performance Socks" class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="High-quality athletic compression socks in a crisp white and navy color scheme. The lighting is bright and technical, showing the reinforced stitching and breathable mesh zones. The image emphasizes health, support, and professional athletic equipment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCt3YoGWZ8qmruNIPSXyBYi7FqhQjJTL3N2vw_5wMUwmfKvHvw_-KGh2WINZn6CoLzSV4Gej8A611Af-sr46ITDqGko4Mjgn39KRib9ZfjDUBk_-zzrV_qGK-aKuM06OnQvq7XdAZhGi6JdVET72iFJLCa-zAZqgiT00cy787-mRKomeNrkHrYZuOHTQUddE_lgOEmjQ8ioY3ktNvELrRWzFvxPmCND4_99vK8WzkJ6Sp-frXvfzg7o2SvFQydGfoPLXxHloFEtIgQ"/>
</div>
<h4 class="font-label-bold text-caption uppercase mb-1">COMPRESSION SOCKS</h4>
<span class="text-primary font-bold">$18.00</span>
</div>
<div class="group cursor-pointer">
<div class="aspect-square bg-surface-container-low rounded-xl mb-4 overflow-hidden shadow-sm group-hover:shadow-md transition-all duration-300">
<img alt="Vapor Headband" class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="A technical performance headband for racquet sports, crafted from moisture-wicking fabric in deep charcoal. The visual style is aggressive and athletic, with high-contrast studio lighting that reveals the fabric's technical weave against a minimal light gray backdrop." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDS_U0k217W8AjZzudP3LJZb71cT8HCkmJ71-3-1iHTjd2BdZ4MBBLcBzbOWjZ3KodtZ3qo_OrEnXfyAdIyDJKsaF3Y5Oo7rLZNEir9PEXbrHM2k7g24tve2Gkdd5Gwnp_wQHNwOWRvXlJ7tnUEz0sy5reJj7yGbeeEWG5Vs4Ae_tLWf92UK05KHmiTbuYPncVxxN8ps2PwKWZiL9jRrF9sMbu4r48EAIJktpL7erZO1a6BcQAhXzbXLbtCIkAfx-_NznOCOW5DQV8"/>
</div>
<h4 class="font-label-bold text-caption uppercase mb-1">VAPOR HEADBAND</h4>
<span class="text-primary font-bold">$15.00</span>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-on-surface text-surface py-16 border-t border-secondary/20">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="flex flex-col gap-6">
<span class="font-headline-md text-headline-md font-bold text-surface uppercase">PRO-SPIN</span>
<p class="text-secondary-fixed-dim font-body-md opacity-80">Engineered for elite performance on every court. The choice of champions.</p>
</div>
<div>
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase mb-6">Quick Links</h4>
<ul class="space-y-4">
<li><a class="text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">About Us</a></li>
<li><a class="text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Shipping &amp; Returns</a></li>
<li><a class="text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Warranty</a></li>
</ul>
</div>
<div>
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase mb-6">Support</h4>
<ul class="space-y-4">
<li><a class="text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Contact</a></li>
<li><a class="text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Privacy Policy</a></li>
<li><a class="text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Terms of Service</a></li>
</ul>
</div>
<div>
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase mb-6">Newsletter</h4>
<p class="text-caption text-secondary-fixed-dim mb-4">Get the latest on gear drops and pro tips.</p>
<div class="flex">
<input class="bg-surface/10 border-none px-4 py-2 text-body-md w-full focus:ring-1 focus:ring-primary-fixed" placeholder="Email address" type="email"/>
<button class="bg-primary-fixed text-on-primary-fixed px-4 font-bold">JOIN</button>
</div>
</div>
</div>
<div class="mt-16 text-center border-t border-surface/10 pt-8 px-margin-mobile">
<p class="text-caption text-secondary-fixed-dim opacity-50 uppercase tracking-widest">© 2024 PRO-SPIN ATHLETICS. ENGINEERED FOR ELITE PERFORMANCE.</p>
</div>
</footer>
<script>
        // Micro-interactions for quantity buttons
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const span = this.parentElement.querySelector('span');
                let count = parseInt(span.innerText);
                if (this.querySelector('.material-symbols-outlined').innerText === 'add') {
                    span.innerText = count + 1;
                } else if (count > 1) {
                    span.innerText = count - 1;
                }
            });
        });
    </script>
</body></html>