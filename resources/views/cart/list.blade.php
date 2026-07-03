@extends('components.default')

@section('header')
@endsection

<style>
    @media (min-width: 768px) {
        .power-metrics {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
    }
</style>

<main class="pt-32 pb-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<!-- Breadcrumbs -->
<nav class="mb-8 flex items-center gap-2 text-secondary">
<a class="font-label-bold text-label-bold uppercase hover:text-primary" href="#">Shop</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="font-label-bold text-label-bold uppercase text-on-surface">Your Shopping Cart</span>
</nav>
<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg mb-12 tracking-tight">CART SUMMARY</h1>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter" style="margin-top: 6em">
<!-- Cart Items List -->
<div class="lg:col-span-8 space-y-gutter">

    @if ($products->count() > 0)
        @foreach ($products as $product)
            
            <div class="cart-item-hover flex flex-col md:flex-row bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 items-center gap-6 border border-outline/5">
        <div class="w-full md:w-32 h-32 bg-surface-container-low rounded-lg overflow-hidden flex-shrink-0">
        <img alt="{{ $product->product_name }}" class="w-full h-full object-cover" data-alt="A professional carbon fiber pickleball paddle with a sleek matte finish, featuring bold Electric Lime accents on the rim. The lighting is crisp and studio-quality, emphasizing the high-tech texture of the paddle surface against a clean, minimalist slate background. The image exudes high-performance athletic energy." src="{{ asset( 'images/' . $product->product_image ) }}"/>
        </div>
        <div class="flex-grow text-center md:text-left">
        <div class="flex flex-col md:flex-row md:justify-between items-center mb-2">
        <h3 class="font-headline-md text-body-lg font-bold">{{ $product->product_name }}</h3>
        <span class="font-headline-md text-body-lg text-primary">₱{{ $product->price }}</span>
        </div>
        <ul class="text-secondary font-body-md mb-4 power-metrics">
            @if ($product->product_performance)
                <li>Performance: {{ $product->product_performance }}/100</li>
            @endif

            @if ($product->product_control)
                <li>Control: {{ $product->product_control }}/100</li>
            @endif

            @if ($product->product_spin)
                <li>Spin: {{ $product->product_spin }}/100</li>
            @endif
        </ul>
        <div class="flex flex-wrap justify-center md:justify-start items-center gap-4">
        <div class="flex items-center border border-outline/20 rounded-lg bg-surface">
        <button type="button" class="quantity-btn p-2 hover:bg-primary-container transition-colors rounded-l-lg flex items-center justify-center" data-action="decrease" data-cart-item-id="{{ $product->id }}" data-product-id="{{ $product->product_id }}">
        <span class="material-symbols-outlined text-[20px] leading-none">remove</span>
        </button>
        <input type="text" class="px-6 font-bold text-on-surface quantity-display text-center flex-1" data-quantity="{{ $product->quantity }}" value="{{ $product->quantity }}">
        <button type="button" class="quantity-btn p-2 hover:bg-primary-container transition-colors rounded-r-lg flex items-center justify-center" data-action="increase" data-cart-item-id="{{ $product->id }}" data-product-id="{{ $product->product_id }}">
            <span class="material-symbols-outlined text-[20px] leading-none">add</span>
        </button>
        </div>

        <form method="POST" action="{{ route('cart.remove', $product->id) }}">
            @csrf
            @method('DELETE')

            <button type="button" class="flex items-center gap-1 text-secondary hover:text-error transition-colors font-label-bold text-caption uppercase" onclick="this.closest('form').submit();">
                <span class="material-symbols-outlined text-[18px]">delete</span>
                Remove
            </button>
        </form>
        
        </div>
        </div>
        </div>

        @endforeach
    @else
        <div class="text-center py-12">
            <span class="material-symbols-outlined text-6xl text-secondary mb-4">shopping_cart</span>
            <h3 class="font-headline-md text-headline-md-mobile md:text-headline-md mb-4">Your cart is empty</h3>
            <p class="text-secondary font-body-md mb-8">Add some products to get started!</p>
            <a href="/" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-label-bold uppercase inline-block hover:bg-primary/90 transition-colors">Continue Shopping</a>
        </div>
    @endif

@include('cart.trustBadge')
@include('cart.cartSideBar')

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
    console.log('Cart script loaded');
    
    // Quantity button interactions
    const buttons = document.querySelectorAll('.quantity-btn');
    console.log('Found quantity buttons:', buttons.length);
    
    buttons.forEach((btn, index) => {
        console.log('Attaching click handler to button', index);
        
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Button clicked:', this.dataset.action);
            
            const cartItemId = this.dataset.cartItemId;
            const action = this.dataset.action;
            const flexContainer = this.closest('.flex');
            
            if (!flexContainer) {
                console.error('Could not find flex container');
                return;
            }
            
            const quantityInput = flexContainer.querySelector('.quantity-display');
            
            if (!quantityInput) {
                console.error('Could not find quantity input');
                return;
            }
            
            let currentQuantity = parseInt(quantityInput.value);
            console.log('Current quantity:', currentQuantity);
            
            let newQuantity = currentQuantity;
            
            if (action === 'increase') {
                newQuantity = currentQuantity + 1;
            } else if (action === 'decrease' && currentQuantity > 1) {
                newQuantity = currentQuantity - 1;
            } else if (action === 'decrease' && currentQuantity === 1) {
                console.log('Cannot decrease below 1');
                return;
            }
            
            console.log('New quantity:', newQuantity, 'Cart Item ID:', cartItemId);
            
            // Update UI optimistically
            quantityInput.value = newQuantity;
            
            // Send update to server
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                const response = await fetch('{{ route("cart.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        product_id: cartItemId,
                        quantity: newQuantity
                    })
                });
                
                const data = await response.json();
                console.log('Response:', data);
                
                if (!response.ok) {
                    console.error('Failed to update quantity:', data);
                    quantityInput.value = currentQuantity;
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
                quantityInput.value = currentQuantity;
            }
        });
    });

    // Handle direct input changes
    document.querySelectorAll('.quantity-display').forEach((input, index) => {
        console.log('Attaching change handler to input', index);
        
        input.addEventListener('change', async function(e) {
            console.log('Input changed:', this.value);
            
            let newQuantity = parseInt(this.value);
            
            if (isNaN(newQuantity) || newQuantity < 1) {
                this.value = 1;
                newQuantity = 1;
            }
            
            const flexContainer = this.closest('.flex');
            const buttons = flexContainer.querySelectorAll('.quantity-btn');
            const cartItemId = buttons[0].dataset.cartItemId;
            
            console.log('Updating from input - Cart Item ID:', cartItemId, 'Quantity:', newQuantity);
            
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                const response = await fetch('{{ route("cart.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        product_id: cartItemId,
                        quantity: newQuantity
                    })
                });
                
                const data = await response.json();
                console.log('Response:', data);
                
                if (!response.ok) {
                    console.error('Failed to update quantity:', data);
                    location.reload();
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
                location.reload();
            }
        });
    });
    
    console.log('Cart script setup complete');
</script>
</body></html>