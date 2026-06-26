@extends('components.default')

@section('header')
@endsection


<main class="pt-28 pb-16 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<!-- Product Hero Section -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter lg:gap-16">
<!-- Gallery Sidebar & Main Display -->
<div class="lg:col-span-7 flex flex-col-reverse md:flex-row gap-6">
<!-- Thumbnails -->
<div class="flex md:flex-col gap-4 overflow-x-auto md:overflow-y-visible">
<div class="active-thumb cursor-pointer flex-shrink-0">
<img alt="Thumbnail 1" class="w-20 h-20 object-cover" data-alt="A close-up studio shot of the PRO-SPIN Apex Carbon 2.0 pickleball paddle surface, showcasing the intricate T700 carbon fiber weave texture. The lighting is high-contrast and dramatic, highlighting the matte black finish and the subtle lime green branding elements. The overall aesthetic is professional, technical, and high-performance, reflecting a clean and modern sports equipment design." src="{{ asset( 'images/' . $products->product_image ) }}"/>
</div>


</div>
<!-- Main Image -->
<div class="flex-grow bg-white rounded-xl overflow-hidden shadow-[0_4px_20px_rgba(15,23,42,0.08)] group">
<img alt="PRO-SPIN Apex Carbon 2.0" class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-105" data-alt="A premium, full-frame hero shot of the PRO-SPIN Apex Carbon 2.0 pickleball paddle centered on a pristine white background. The paddle face features a sophisticated matte T700 carbon fiber texture with bold, electric lime green geometric decals and typography. Soft, diffused ambient shadows anchor the product, creating a sense of three-dimensional depth. The lighting is bright and clean, characteristic of elite high-performance sporting goods photography." id="main-image" src="{{ asset( 'images/' . $products->product_image ) }}"/>
</div>
</div>
<!-- Product Details -->
<div class="lg:col-span-5 flex flex-col gap-8">
<div class="space-y-4">
<div class="flex items-center gap-3">
<span class="bg-on-surface text-primary-fixed font-label-bold text-label-bold px-3 py-1 rounded-sm uppercase">Pro-Series</span>
<div class="flex text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star_half</span>
<span class="text-secondary text-caption ml-2 font-medium">(128 Reviews)</span>
</div>
</div>
<h1 class="font-headline-lg text-headline-lg tracking-tight uppercase">{{ $products->product_name }}</h1>
<p class="font-display-xl text-headline-md text-primary font-extrabold">₱{{ $products->price }}</p>
<p class="font-body-md text-body-md text-secondary leading-relaxed max-w-md">
                        {{ $products->product_description }}
                    </p>
</div>
<!-- Product Options -->
<div class="space-y-6 border-t border-secondary/10 pt-6">
<div>
<h3 class="font-label-bold text-label-bold text-on-surface mb-3 uppercase tracking-wider">Select Color</h3>
<div class="flex gap-4">
<button class="w-10 h-10 rounded-full bg-[#d4ff00] border-2 border-primary ring-2 ring-offset-2 ring-transparent transition-all hover:scale-110 active:scale-95" title="Neon Lime"></button>
<button class="w-10 h-10 rounded-full bg-[#131b2e] border-2 border-transparent transition-all hover:scale-110 active:scale-95" title="Stealth Black"></button>
<button class="w-10 h-10 rounded-full bg-[#3d5afe] border-2 border-transparent transition-all hover:scale-110 active:scale-95" title="Electric Blue"></button>
</div>
</div>
<div class="flex items-end gap-6">
<div class="flex flex-col gap-3">
<h3 class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Quantity</h3>
<div class="flex items-center border border-secondary/30 rounded-lg overflow-hidden h-14">
<button type="button" class="px-4 hover:bg-surface-container transition-colors material-symbols-outlined text-secondary" onclick="decrementQty()">remove</button>
<input class="w-12 text-center border-none focus:ring-0 font-bold bg-transparent" id="quantity" min="1" type="number" value="1" onchange="syncQuantity()"/>
<button type="button" class="px-4 hover:bg-surface-container transition-colors material-symbols-outlined text-secondary" onclick="incrementQty()">add</button>
</div>
</div>


            <form action="{{ route('cart.add', $products->id) }}" method="POST" onsubmit="syncQuantity()">
                @csrf
                <input type="hidden" name="quantity" id="quantity-input" value="1"/>
                <button type="submit" class="flex-grow h-14 bg-primary-fixed text-on-primary-fixed font-headline-md text-body-lg font-bold uppercase transition-all hover:-translate-y-1 hover:shadow-lg active:scale-95 flex items-center justify-center gap-3">
<span class="material-symbols-outlined">shopping_bag</span>
                            Add to Cart
                        </button>
            </form>
</div>
</div>
<!-- Technical Performance Specs -->
        <div class="space-y-4 pt-4">
            <h3 class="font-label-bold text-label-bold text-on-surface uppercase tracking-wider">Performance Profile</h3>
            <div class="space-y-4">
                <div class="space-y-2">
                    <div class="flex justify-between text-caption font-bold uppercase">
                        <span>Power</span>
                        <span class="text-primary">{{ $products->product_performance }}/100</span>
                    </div>
                    <div class="h-3 w-full bg-secondary/10 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-fixed spec-bar-glow rounded-full" style="width: {{ $products->product_performance }}%"></div>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between text-caption font-bold uppercase">
                        <span>Control</span>
                        <span class="text-primary">{{ $products->product_control }}/100</span>
                    </div>
                    <div class="h-3 w-full bg-secondary/10 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-fixed spec-bar-glow rounded-full" style="width: {{ $products->product_performance }}%"></div>
                        </div>
                    </div>
                <div class="space-y-2">
                    <div class="flex justify-between text-caption font-bold uppercase">
                        <span>Spin</span>
                        <span class="text-primary">{{ $products->product_spin }}/100</span>
                    </div>
                    <div class="h-3 w-full bg-secondary/10 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-fixed spec-bar-glow rounded-full" style="width: {{ $products->product_performance }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Specifications Bento Grid -->
<section class="mt-24 space-y-8">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-md uppercase text-center md:text-left">Engineered Excellence</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<div class="p-8 bg-on-surface text-surface rounded-xl flex flex-col justify-between hover:translate-y-[-4px] transition-transform duration-300">
<span class="material-symbols-outlined text-primary-fixed text-4xl mb-6">layers</span>
<div>
<h4 class="font-headline-md text-body-lg font-bold mb-2 uppercase">Surface Material</h4>
<p class="font-body-md text-secondary-fixed-dim">Military-grade T700 Carbon Fiber for ultimate durability and unmatched surface friction.</p>
</div>
</div>
<div class="p-8 bg-surface-container rounded-xl flex flex-col justify-between border border-secondary/5 hover:translate-y-[-4px] transition-transform duration-300">
<span class="material-symbols-outlined text-primary text-4xl mb-6">weight</span>
<div>
<h4 class="font-headline-md text-body-lg font-bold mb-2 uppercase">Weight Class</h4>
<p class="font-body-md text-secondary">Balanced 8.0oz design. Perfect weight distribution for quick re-sets and massive overheads.</p>
</div>
</div>
<div class="p-8 bg-surface-container rounded-xl flex flex-col justify-between border border-secondary/5 hover:translate-y-[-4px] transition-transform duration-300">
<span class="material-symbols-outlined text-primary text-4xl mb-6">straighten</span>
<div>
<h4 class="font-headline-md text-body-lg font-bold mb-2 uppercase">Grip Specs</h4>
<p class="font-body-md text-secondary">5.3" grip length with high-tack moisture-wicking technology for maximum control during sweat.</p>
</div>
</div>
</div>
</section>
<!-- Related Products Section -->
<section class="mt-32 space-y-10">
<div class="flex justify-between items-end border-b-4 border-on-surface pb-4">
<h2 class="font-headline-lg text-headline-md uppercase tracking-tighter">Complete Your Kit</h2>
<a class="font-label-bold text-label-bold text-primary hover:underline uppercase transition-all" href="#">View All Products →</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Related Item 1 -->
<div class="bg-white group cursor-pointer">
<div class="overflow-hidden mb-4 aspect-square bg-surface-container relative">
<img alt="Edge Shield Case" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A sleek, black hardshell carrying case for a pickleball paddle, presented in a minimalist studio environment. The case has a subtle carbon fiber texture and a premium metallic zipper. The lighting is focused and directional, highlighting the contours of the protective shell. The aesthetic is clean, professional, and high-end, aligned with premium sports travel gear." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBKzVUIAH9CFPgJiZMIGSpzJC7bwdhqAqq5IbKAlh4eZ75zywHv-4nq5Wl3i-mgbUx5kBA1ujXBVguew_1gF-b3UnJxn4mc5y_OBlJGv2GY_mh78kxjnEek7hBtaB575b8zQEU1Tq8EGBku4zeuWxpd4O-LEdUTP_hWlBF4UlNs5BTHt6b5A-XXAAV9VuFxblpqOSU47dnzz9DHPCCNziI7bwtLmbduRB2b4bvNsmXtHrpX0Jwl9U-pb-L7OVKTh4oFCHeSgv1cKg4"/>
<div class="absolute bottom-4 left-4">
<span class="bg-primary-fixed text-on-primary-fixed text-caption font-bold px-2 py-1 uppercase">Best Seller</span>
</div>
</div>
<h4 class="font-headline-md text-body-md font-bold uppercase group-hover:text-primary transition-colors">Apex Edge Shield</h4>
<p class="text-primary font-bold">$34.99</p>
</div>
<!-- Related Item 2 -->
<div class="bg-white group cursor-pointer">
<div class="overflow-hidden mb-4 aspect-square bg-surface-container relative">
<img alt="Performance Balls" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A macro shot of three high-visibility electric yellow pickleball balls with precision-drilled holes, resting on a matte dark surface. The lighting is crisp and bright, making the yellow color pop against the moody background. Each ball shows the fine texture of the durable plastic, emphasizing high-performance tournament-grade quality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4izJF-m-DEQO6Z2VZcBcLaM7qyYg3srfzOHBO9su8smRYl3DhHxNKrXwKit85-0v9pnFpAasvf_rDidTCEMu3lP8czoxsUHJLhNkCzVUtDxoumdjPmZYxKN3u5pW0EJtJp0dRimvswEzX1z4W1krooxpjMn4NTOVH8b4tkPUybA73SuoxSbR3CbQG23HMaWfbVsIO20yE1tAoIxNFJjb64URHzLwinoQRzpZiv3IB9kNRmLDrYKvzfXkfwZKXE2-WT_-1W7OCnXQ"/>
<div class="absolute bottom-4 left-4">
<span class="bg-on-surface text-surface text-caption font-bold px-2 py-1 uppercase">Elite-40</span>
</div>
</div>
<h4 class="font-headline-md text-body-md font-bold uppercase group-hover:text-primary transition-colors">Pro-Spin Precision 6pk</h4>
<p class="text-primary font-bold">$22.99</p>
</div>
<!-- Related Item 3 -->
<div class="bg-white group cursor-pointer">
<div class="overflow-hidden mb-4 aspect-square bg-surface-container relative">
<img alt="Performance Overgrip" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Three rolls of high-performance neon green overgrip tape for sports handles, arranged in a neat geometric pattern on a clean white surface. The texture of the perforated tape is visible, conveying high grip and moisture absorption qualities. The lighting is airy and soft, highlighting the vibrant color and technical utility of the product." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCvFg9FngGZ2_GJs9MBAl1Np0C8X9vGDENlDi-n1R7Wc8hggkJAqqri9DT6LQK83P6c0VFjepSeuA6Dz5vpOJK6Ovy-r0iT1E6K4gyqg6GUxbmZL-Q20MFhEkD7BulLTV8BB_Y8073akkrJOOmGRDqKD8-Mx7vL3FKDZnD1BB0fWZfUBMU79Yid9aVzKwCG2N-Fy-lbOySzU2V6VOobgaEteA6Cy_6NeFMjcGy-UlRDBBCRm4P1H_iXT5Mkx9AlGQnkehuAA9ZaqQQ"/>
</div>
<h4 class="font-headline-md text-body-md font-bold uppercase group-hover:text-primary transition-colors">Tack-Max Overgrip</h4>
<p class="text-primary font-bold">$12.99</p>
</div>
<!-- Related Item 4 -->
<div class="bg-white group cursor-pointer">
<div class="overflow-hidden mb-4 aspect-square bg-surface-container relative">
<img alt="Pro Series Cap" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A premium black athletic baseball cap with an embroidered electric lime 'PRO-SPIN' logo on the front. The hat is shot in profile in a high-key studio setting with sharp shadows. The fabric texture is a high-tech breathable mesh. The aesthetic is modern, athletic, and fits the professional pro-sumer sports brand identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCDnqs20KMh_u4dwbImqh3UoF2t4rJQBwcseFXxLqrwh6j8DNc2a_GW4y59Wj5yBzhGHC_SKVf6sLoh2omHrFPGqlU-a_GazOpHGaCOOQVlQkOCJMDS0vakVVE_IFy8xol9fC1yMEsQN9HuFgtkgsjC4BjO_pHbivnzHiM0TD_oqb8MZ8MRFzTZfqbibu5s2FwqNJRJ279cu8FHGr8FbqaIvGjZ2ZGZfDIfEild3FleNTfejHJTh06vzfAGCdRTGaTTklTBVG18btc"/>
</div>
<h4 class="font-headline-md text-body-md font-bold uppercase group-hover:text-primary transition-colors">Pro-Series Tech Cap</h4>
<p class="text-primary font-bold">$28.00</p>
</div>
</div>
</section>
</main>
<!-- Footer Navigation Shell -->
<footer class="w-full bg-on-surface dark:bg-surface-container-lowest border-t border-secondary/20">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-16 max-w-container-max mx-auto">
<div class="space-y-6">
<div class="font-headline-md text-headline-md font-bold text-surface dark:text-on-surface uppercase">PRO-SPIN</div>
<p class="font-body-md text-body-md text-secondary-fixed-dim max-w-xs leading-relaxed">
                    Engineering elite pickleball equipment for athletes who refuse to compromise on speed, power, or precision.
                </p>
<div class="flex gap-4">
<a class="w-10 h-10 flex items-center justify-center bg-surface/10 rounded-full text-surface hover:bg-primary-fixed hover:text-on-primary-fixed transition-all" href="#"><span class="material-symbols-outlined">public</span></a>
<a class="w-10 h-10 flex items-center justify-center bg-surface/10 rounded-full text-surface hover:bg-primary-fixed hover:text-on-primary-fixed transition-all" href="#"><span class="material-symbols-outlined">share</span></a>
<a class="w-10 h-10 flex items-center justify-center bg-surface/10 rounded-full text-surface hover:bg-primary-fixed hover:text-on-primary-fixed transition-all" href="#"><span class="material-symbols-outlined">video_library</span></a>
</div>
</div>
<div class="space-y-4">
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase">Performance</h4>
<ul class="space-y-3">
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Pro-Series Paddles</a></li>
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Elite-40 Balls</a></li>
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Tack-Max Grips</a></li>
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Apex Bags</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase">Company</h4>
<ul class="space-y-3">
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">About Us</a></li>
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Shipping &amp; Returns</a></li>
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Warranty</a></li>
<li><a class="font-body-md text-secondary-fixed-dim hover:text-primary-fixed transition-colors" href="#">Contact</a></li>
</ul>
</div>
<div class="space-y-6">
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase">The Pro Newsletter</h4>
<p class="font-body-md text-secondary-fixed-dim text-caption">Get elite training tips and early access to new releases.</p>
<div class="flex">
<input class="bg-surface/10 border-none rounded-l-lg text-surface px-4 py-3 w-full focus:ring-1 focus:ring-primary-fixed" placeholder="Email" type="email"/>
<button class="bg-primary-fixed text-on-primary-fixed px-4 py-3 rounded-r-lg font-bold uppercase transition-all hover:bg-white">Join</button>
</div>
</div>
</div>
<div class="px-margin-desktop py-8 border-t border-surface/10 max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4 text-secondary-fixed-dim font-body-md text-caption">
<span>© 2024 PRO-SPIN ATHLETICS. ENGINEERED FOR ELITE PERFORMANCE.</span>
<div class="flex gap-8">
<a class="hover:text-primary-fixed" href="#">Privacy Policy</a>
<a class="hover:text-primary-fixed" href="#">Terms of Service</a>
</div>
</div>
</footer>
<!-- FAB (Suppressed for detail page logic) -->
<script>
        function syncQuantity() {
            const input = document.getElementById('quantity');
            const hiddenInput = document.getElementById('quantity-input');
            hiddenInput.value = input.value;
        }

        function incrementQty() {
            const input = document.getElementById('quantity');
            input.value = parseInt(input.value) + 1;
            syncQuantity();
        }

        function decrementQty() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
            syncQuantity();
        }

        // Thumbnail Swap Interaction
        const thumbnails = document.querySelectorAll('.active-thumb, .cursor-pointer.flex-shrink-0');
        const mainImage = document.getElementById('main-image');

        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', () => {
                const img = thumb.querySelector('img');
                mainImage.style.opacity = '0';
                setTimeout(() => {
                    mainImage.src = img.src;
                    mainImage.dataset.alt = img.dataset.alt;
                    mainImage.style.opacity = '1';
                }, 150);

                // Update active states
                thumbnails.forEach(t => t.classList.remove('active-thumb'));
                thumbnails.forEach(t => t.classList.add('opacity-60'));
                thumb.classList.add('active-thumb');
                thumb.classList.remove('opacity-60');
            });
        });

        // Color Picker Interaction
        const colorButtons = document.querySelectorAll('[title]');
        colorButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                colorButtons.forEach(b => b.classList.remove('border-primary', 'ring-2', 'ring-offset-2', 'ring-primary/20'));
                btn.classList.add('border-primary', 'ring-2', 'ring-offset-2', 'ring-primary/20');
            });
        });

        // Simple Fade in for main image
        mainImage.style.transition = 'opacity 0.2s ease-in-out, transform 0.7s ease-out';
    </script>
</body></html>