@extends('components.default')

@section('header')
@endsection

<main class="px-margin-desktop max-w-container-max mx-auto mb-24">
<div class="flex flex-col md:grid md:grid-cols-12 gap-gutter" style="margin-top: 6em;">
<!-- Sidebar Filters -->
<aside class="md:col-span-3 space-y-10">
<div class="sticky top-28">
<!-- Filter Section: Weight -->
<div class="mb-8">
<h3 class="font-label-bold text-label-bold uppercase mb-4 flex items-center justify-between">
                            Weight
                            <span class="material-symbols-outlined text-sm">expand_more</span>
</h3>
<div class="space-y-3">
<label class="flex items-center gap-3 group cursor-pointer">
<input class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="font-body-md text-body-md group-hover:text-primary transition-colors">Lightweight (7.2 - 7.6oz)</span>
</label>
<label class="flex items-center gap-3 group cursor-pointer">
<input checked="" class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="font-body-md text-body-md group-hover:text-primary transition-colors text-on-surface">Midweight (7.8 - 8.3oz)</span>
</label>
<label class="flex items-center gap-3 group cursor-pointer">
<input class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="font-body-md text-body-md group-hover:text-primary transition-colors">Heavyweight (8.4oz+)</span>
</label>
</div>
</div>
<!-- Filter Section: Shape -->
<div class="mb-8">
<h3 class="font-label-bold text-label-bold uppercase mb-4 flex items-center justify-between">
                            Shape
                            <span class="material-symbols-outlined text-sm">expand_more</span>
</h3>
<div class="space-y-3">
<label class="flex items-center gap-3 group cursor-pointer">
<input checked="" class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="font-body-md text-body-md group-hover:text-primary transition-colors">Standard</span>
</label>
<label class="flex items-center gap-3 group cursor-pointer">
<input class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="font-body-md text-body-md group-hover:text-primary transition-colors">Elongated</span>
</label>
<label class="flex items-center gap-3 group cursor-pointer">
<input class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="font-body-md text-body-md group-hover:text-primary transition-colors">Wide Body</span>
</label>
</div>
</div>
<!-- Filter Section: Price Range -->
<div class="mb-8">
<h3 class="font-label-bold text-label-bold uppercase mb-4 flex items-center justify-between">
                            Price Range
                        </h3>
<div class="px-2">
<input class="w-full h-2 bg-secondary-container rounded-lg appearance-none cursor-pointer accent-primary" max="300" min="50" type="range"/>
<div class="flex justify-between mt-3 font-label-bold text-caption text-secondary">
<span>$50</span>
<span>$300</span>
</div>
</div>
</div>
<button class="w-full py-4 bg-on-surface text-primary-fixed font-headline-md text-sm tracking-widest uppercase hover:bg-primary hover:text-on-surface transition-all duration-300">
                        Clear Filters
                    </button>
</div>
</aside>
<!-- Product Grid -->
<div class="md:col-span-9" style="margin-top: 3em">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter">

    @foreach ($products as $product)

        <a href="{{ route('products.show', ['id' => $product->id]) }}" class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
            <div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
            <img alt="{{ $product->product_name }}" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="A professional-grade elongated pickleball racket featuring a sophisticated matte black finish with vibrant yellow highlights. The product is shot from a low angle on a minimalist high-key white background to emphasize its powerful aerodynamic shape. The lighting creates soft, navy-tinted ambient shadows, suggesting elite status and precision engineering." src="{{ asset('images/' . $product->product_image) }}" />
            <button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                            Quick Add
                                        </button>
            </div>
            <div class="p-6">
            <div class="flex items-center gap-1 mb-2">
            <span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
            <span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
            <span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
            <span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
            <span class="material-symbols-outlined text-secondary text-sm">star</span>
            <span class="text-caption text-secondary font-label-bold ml-1">(89)</span>
            </div>
            <h3 class="font-headline-md text-lg mb-1">{{ $product->name }}</h3>
            <p class="text-secondary font-body-md text-sm mb-4">High Power Core</p>
            <span class="font-headline-md text-xl">₱{{ $product->price }}</span>
            </div>
        </a>

    @endforeach

{{-- <!-- Product Card 1 -->
<div class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
<div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
<img alt="Apex Carbon 2.0" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="A premium carbon fiber pickleball paddle with sleek electric lime accents, positioned dynamically on a clean slate background. The lighting is crisp and studio-quality, highlighting the technical weave texture of the surface. The aesthetic is high-performance athletic, utilizing a deep navy and neon green color palette for a professional, high-velocity feel." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZrDDBmAvaCMLmo70AFFsljglPlpZXiMJQoGc6RLCBPZU4QzxvJv5tNMKeT348noI76kEDGn3ZoloP_qnxxlgFpnl_iAHwSGdoI4969k6Xx6WQbfoHq3cA1JqcKqU22kxdvQVYZuT0Gv3bjhLBp7NkVlUB9up1AP730SebU9HfbikRuYiaYVOfiIBnsHrt4LnKczWJVbIUH9AgheqKU4khU5EdteD2uJUqSZ-9WwJVh4iugywrKKU3WmOT1Oy3jQuOCeYkcLSx7eA"/>
<div class="absolute top-4 left-4 flex flex-col gap-2">
<span class="bg-on-surface text-primary-fixed font-label-bold text-caption px-3 py-1 uppercase">Pro-Series</span>
<span class="bg-primary text-on-surface font-label-bold text-caption px-3 py-1 uppercase">New</span>
</div>
<button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                Quick Add
                            </button>
</div>
<div class="p-6">
<div class="flex items-center gap-1 mb-2">
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-caption text-secondary font-label-bold ml-1">(124)</span>
</div>
<h3 class="font-headline-md text-lg mb-1 group-hover:text-primary transition-colors">Apex Carbon 2.0</h3>
<p class="text-secondary font-body-md text-sm mb-4">Control &amp; Spin Hybrid</p>
<span class="font-headline-md text-xl">$189.00</span>
</div>
</div>
<!-- Repeat Cards with varying data -->
<!-- Card 2 -->
<div class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
<div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
<img alt="Vortex Power Elongated" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="A professional-grade elongated pickleball racket featuring a sophisticated matte black finish with vibrant yellow highlights. The product is shot from a low angle on a minimalist high-key white background to emphasize its powerful aerodynamic shape. The lighting creates soft, navy-tinted ambient shadows, suggesting elite status and precision engineering." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgYEGTSnDsGSZVO8nKd0L4YgVXGsfC-QDRtXsrGiNlUSAzStNBM2TGYhmNZJYlNqwdp4f0d_kWJ-OMSxo3HLDjGBz9lqidsbZ7xhQeJXkCh52x3dFxsMHoF5y7jWrx1y2D3dC6yez3EhD6AjUQEcXMnpVx_-VEnv7dBMj4EY20sYQs7pRsXkUQSusNDYoWVE2Ix8dY7SMPU0B5RhZfvIcXA8yIsYEzvXmY2AtPKmvXqt6giVVqdcnjjChSySs5yj_E6ZpuvHC2BAw"/>
<button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                Quick Add
                            </button>
</div>
<div class="p-6">
<div class="flex items-center gap-1 mb-2">
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-secondary text-sm">star</span>
<span class="text-caption text-secondary font-label-bold ml-1">(89)</span>
</div>
<h3 class="font-headline-md text-lg mb-1">Vortex Power Elongated</h3>
<p class="text-secondary font-body-md text-sm mb-4">High Power Core</p>
<span class="font-headline-md text-xl">$145.00</span>
</div>
</div>
<!-- Card 3 -->
<div class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
<div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
<img alt="Spin Master Lite" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="Close-up shot of a technical pickleball paddle surface showing the intricate hexagonal grip pattern. The lighting is atmospheric and moody, with high-contrast electric lime glowing edges against a deep navy background. The image evokes a sense of high-technology equipment designed for the pro-sumer athlete who demands extreme spin control." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA4oGvSsBX4-FX90AT1pIcfCWF9Veq4u5VqslN8xc0KsZLhcWtEUVcJZ8Cyda-4sRB-oJqohGoSVEteJo6PS5fkXXmyI586Kryd93C8wZNwBhHQ15TEd68RHUUXrclFQm4LHqYdyOIcs_VLntuBkgULFh-O54LklqekI3hI4PkECx3-Du30BcXfPK2AbxcljoUQsyhTyuh9VSWlCgWn21aGIyBj3aFLk00Bc_N0skqYNVsjF7n7v7VLuPtV8YF_X-7V-GND-LYKWYM"/>
<div class="absolute top-4 left-4">
<span class="bg-secondary text-surface font-label-bold text-caption px-3 py-1 uppercase">Bestseller</span>
</div>
<button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                Quick Add
                            </button>
</div>
<div class="p-6">
<div class="flex items-center gap-1 mb-2">
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-caption text-secondary font-label-bold ml-1">(210)</span>
</div>
<h3 class="font-headline-md text-lg mb-1">Spin Master Lite</h3>
<p class="text-secondary font-body-md text-sm mb-4">Featherweight Control</p>
<span class="font-headline-md text-xl">$120.00</span>
</div>
</div>
<!-- Grid Item 4 -->
<div class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
<div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
<img alt="Ignite Pro" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="A premium pickleball paddle showcased in a high-contrast athletic studio setting. The paddle features a carbon fiber face with aggressive electric lime geometric patterns. Soft navy ambient shadows lift the product from the clean white surface, creating a modern corporate look for elite sporting equipment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA-GcIbOopngbIT0tuK1vgI--HiDkUcOHr7qvQzspURtfBS7zNRyYH8tnn49kv7w6eTyFATYAZB9zvSGvxtNeMpfB3fqi6yn4T8ukrl3Y6HO7lZ9AS-8TKWeOqb5k1FNqCVx0sPXZzlNzuRl6BPvJHhGh_f2Y2AYXlfmhF9CIadVCq93l_Okh5_s5slSVjax7RjGsJ7EsvDlfeALgyhwKEOm7JD2PmqBzKKyXEvaiVpF9Jf59xK1Bg5AZP48gOfqNrbx3vfwmtEUAQ"/>
<button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                Quick Add
                            </button>
</div>
<div class="p-6">
<div class="flex items-center gap-1 mb-2">
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-secondary text-sm">star</span>
<span class="text-caption text-secondary font-label-bold ml-1">(45)</span>
</div>
<h3 class="font-headline-md text-lg mb-1">Ignite Pro</h3>
<p class="text-secondary font-body-md text-sm mb-4">Precision Surface</p>
<span class="font-headline-md text-xl">$165.00</span>
</div>
</div>
<!-- Grid Item 5 -->
<div class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
<div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
<img alt="Carbon Flux" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="An elongated pickleball paddle design featuring a sleek metallic slate finish with neon yellow brand details. The lighting is high-key and professional, highlighting the aerodynamic contours. The overall vibe is futuristic and high-performance, designed for professional tournament players." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpZC_jt4fJolwEitd_BLg9Fmx7H1SFQnpjCSLTTFfgZkK4puGyT8SiFApfz_hXJvRCkbKU9N3ll0bIv7cU9icSFPiWQ7ry_1DgRryiQGxhOJZUL-5WunsM1BTwDxCst_DV_ghgYJt185DVdolcO-842VVfbuHZqQWBrGoLEyIskOGlZNJigXA0bPQon16cCWMChYjpFxlaOjKjiqZoZfFCs-ng1h-KhKtFVt29Kek2N-qlW4OGrDHq5dYzqf8mRQw_w26Tjk5Zlns"/>
<button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                Quick Add
                            </button>
</div>
<div class="p-6">
<div class="flex items-center gap-1 mb-2">
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="text-caption text-secondary font-label-bold ml-1">(156)</span>
</div>
<h3 class="font-headline-md text-lg mb-1">Carbon Flux</h3>
<p class="text-secondary font-body-md text-sm mb-4">Elite All-Court</p>
<span class="font-headline-md text-xl">$199.00</span>
</div>
</div>
<!-- Grid Item 6 -->
<div class="product-card group relative bg-surface-container-lowest transition-all duration-500 hover:-translate-y-2">
<div class="relative overflow-hidden aspect-[4/5] bg-surface-container-low p-8 flex items-center justify-center">
<img alt="WideBody Titan" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700" data-alt="A wide-body pickleball paddle with a vibrant lime green honeycomb core visible through a translucent carbon face. The photography uses dramatic side lighting to emphasize the depth and texture of the equipment. Set against a clean, modern athletic backdrop with soft ambient navy shadows." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAS2Nlubxj6jpEZTAtVw-peThrw5vgabhZNdQKHhZz3fH6elV4PjgbE9PCwz4krDsNQOZHacZEUwpIK5mSOi0sbXe3-rLOjUnjMIItd8lxL5E2DicktnsLYS47HHmWyIwMkkSiC-eiuaOySvD7ZVcI7Pq0czAzsapEgVJPF8DqZhov0BUvdla355y550q6DFI0VbFauArol_5dGOQEtYGETWeui_ion4iCNMWNkk-0Ghbk91WlX31w8P8Q-cq1qVjjZ4VQMKB-tYz4"/>
<button class="quick-add absolute bottom-0 left-0 w-full py-5 bg-primary text-on-surface font-headline-md text-sm tracking-widest uppercase opacity-0 translate-y-4 transition-all duration-300 z-10">
                                Quick Add
                            </button>
</div>
<div class="p-6">
<div class="flex items-center gap-1 mb-2">
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-primary text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-secondary text-sm">star</span>
<span class="material-symbols-outlined text-secondary text-sm">star</span>
<span class="text-caption text-secondary font-label-bold ml-1">(32)</span>
</div>
<h3 class="font-headline-md text-lg mb-1">WideBody Titan</h3>
<p class="text-secondary font-body-md text-sm mb-4">Max Sweet Spot</p>
<span class="font-headline-md text-xl">$115.00</span>
</div>
</div>
</div>
<!-- Pagination -->
<div class="mt-16 flex justify-center items-center gap-4">
<button class="p-2 border border-outline hover:border-primary hover:text-primary transition-all disabled:opacity-30" disabled="">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<div class="flex gap-2">
<button class="w-10 h-10 bg-on-surface text-primary-fixed font-label-bold">1</button>
<button class="w-10 h-10 border border-outline hover:border-primary hover:text-primary transition-all font-label-bold">2</button>
<button class="w-10 h-10 border border-outline hover:border-primary hover:text-primary transition-all font-label-bold">3</button>
</div>
<button class="p-2 border border-outline hover:border-primary hover:text-primary transition-all">
<span class="material-symbols-outlined">chevron_right</span>
</button>
</div> --}}
</div>
</div>
</main>
<!-- Footer -->
<footer class="bg-on-surface text-secondary-fixed-dim">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-16 max-w-container-max mx-auto">
<div>
<div class="font-headline-md text-headline-md font-bold text-surface uppercase mb-6">PRO-SPIN</div>
<p class="font-body-md text-body-md text-secondary-fixed-dim/70 max-w-xs">
                    Pioneering the next generation of pickleball performance through carbon technology and aerodynamic design.
                </p>
</div>
<div>
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase mb-6">Quick Links</h4>
<ul class="space-y-4 font-body-md text-body-md">
<li><a class="hover:text-primary-fixed transition-colors" href="#">About Us</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Shipping &amp; Returns</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Warranty</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Contact</a></li>
</ul>
</div>
<div>
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase mb-6">Support</h4>
<ul class="space-y-4 font-body-md text-body-md">
<li><a class="hover:text-primary-fixed transition-colors" href="#">FAQ</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Retailers</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Ambassador Program</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Privacy Policy</a></li>
</ul>
</div>
<div>
<h4 class="font-label-bold text-label-bold text-primary-fixed uppercase mb-6">Newsletter</h4>
<p class="font-body-md text-body-md mb-4">Join the pro list for exclusive drops.</p>
<form class="flex">
<input class="bg-surface-container-highest/10 border-none px-4 py-3 text-surface w-full focus:ring-1 focus:ring-primary-fixed outline-none" placeholder="Email Address" type="email"/>
<button class="bg-primary-fixed text-on-surface px-6 py-3 hover:bg-surface transition-all">
<span class="material-symbols-outlined">send</span>
</button>
</form>
</div>
</div>
<div class="border-t border-secondary/20 py-8 px-margin-desktop text-center">
<p class="font-label-bold text-caption tracking-widest">© 2024 PRO-SPIN ATHLETICS. ENGINEERED FOR ELITE PERFORMANCE.</p>
</div>
</footer>
<!-- Interactive Layer: Quick Add Toast -->
<div class="fixed bottom-10 right-10 bg-on-surface text-surface px-8 py-4 flex items-center gap-4 translate-y-24 opacity-0 transition-all duration-500 z-[100]" id="toast">
<span class="material-symbols-outlined text-primary-fixed">check_circle</span>
<span class="font-label-bold uppercase">Item Added to Cart</span>
</div>
<script>
        // Micro-interactions for Quick Add
        const quickAddButtons = document.querySelectorAll('.quick-add');
        const toast = document.getElementById('toast');

        quickAddButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                // Button feedback
                btn.innerText = "Added!";
                btn.classList.add('bg-on-surface', 'text-primary-fixed');
                
                // Show toast
                toast.classList.remove('translate-y-24', 'opacity-0');
                
                setTimeout(() => {
                    btn.innerText = "Quick Add";
                    btn.classList.remove('bg-on-surface', 'text-primary-fixed');
                    toast.classList.add('translate-y-24', 'opacity-0');
                }, 3000);
            });
        });

        // Toggle mobile filters (Concept)
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-md');
            } else {
                nav.classList.remove('shadow-md');
            }
        });
    </script>
</body></html>