@extends('components.default')

@section('header')
@endsection
<main class="pt-20">

<!-- Featured Products -->
<section class="py-24 bg-surface">
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
<div class="space-y-2">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface">The Pro-Series</h2>
<div class="h-1 w-24 bg-primary-container"></div>
</div>
<p class="font-body-md text-secondary max-w-md">Our signature collection used by top-ranked athletes across the global circuit.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">

        {{-- @foreach ($products as $product)
            <img src="{{ $product->product_image }}" alt="">
            <h4>{{ $product->product_name }}</h4>
            {{ $product->price }}
        @endforeach --}}

        <!-- Product 1 -->
        <div class="group bg-surface-container-lowest shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 hover:-translate-y-2">
        <div class="relative overflow-hidden aspect-[4/5]">
        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Close up studio shot of a premium black carbon fiber pickleball paddle with neon lime geometric patterns. The paddle rests on a clean light slate surface with soft, high-end ambient shadows. The image is crisp, showing the intricate weave of the carbon fiber texture. The overall aesthetic is professional, technical, and high-contrast Corporate Modern." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCcF4jUe5HcX_t76Bk_b72nAllGDA4SqQ01AwYvJT4v1vFKShXUK9Lm5sLB3YlqirzDi8KvIOdj85AvTq5xhA42-yqudnWTZrGqfFYinTOBMYR-4pOV97As759db2Navmks87MKwhvJEmp8Rs5Fzd8PaYcFXaA5RVGHFI2y4ibOv8kwGbDZuisauXllSjSUHxxfeZ3pToOsCfNSlb7yFAqe9MKAThCJzbQETNy9z4P6JomeYNmWiceELnTf5sPQFvMYDaa0-6RBsT0"/>
        <span class="absolute top-4 left-4 bg-on-surface text-primary-container font-label-bold text-caption px-3 py-1 uppercase">Best Seller</span>
        </div>
        <div class="p-8 space-y-4">
        <div class="flex justify-between items-start">
        <h3 class="font-headline-md text-headline-md uppercase text-on-surface leading-tight">Apex <br/> Carbon v3</h3>
        <span class="font-headline-md text-headline-md text-primary">$249</span>
        </div>
        <p class="font-body-md text-secondary">The ultimate balance of power and touch. Featuring our signature friction-grip surface.</p>
        <button class="w-full py-4 border border-on-surface font-label-bold text-label-bold uppercase hover:bg-on-surface hover:text-surface transition-colors">
                                        View Details
                                    </button>
        </div>
        </div>
        <!-- Product 2 -->
        <div class="group bg-surface-container-lowest shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 hover:-translate-y-2">
        <div class="relative overflow-hidden aspect-[4/5]">
        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A premium white and navy blue pickleball paddle photographed in a minimalist studio setting. The lighting is cinematic with soft highlights reflecting off the aerodynamic edges of the racket. The background is a subtle gradient of light grays to accentuate the clean, professional design of the athletic equipment. High-end, premium feel with a focus on precision engineering." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlhPi20Wd_TmTd2Tzm1LfCqYAuj5S5VLdYcgQIjIAKqSW_OYmCBy4EuR9lv3TTvJZQevYFD_FJ4pGBUQtJL1Y995w2BkQSnbqCUXXG5iCvZNGe06JJFqJQ9pJFbDAybcWKzDwWqAiY13dw8cMhwKXg7nWuFDxrFZviZDiPBTyq5jI1TsHDXrqM0POmVNd6mPq1nlzQrJn1i-Ohlmvcvr4SigA_fvu3w8hhcxX5Q3BczveMCKrT16YR-bgjsgcQBR6fo3-LZxLit5k"/>
        <span class="absolute top-4 left-4 bg-primary-container text-on-surface font-label-bold text-caption px-3 py-1 uppercase">New Release</span>
        </div>
        <div class="p-8 space-y-4">
        <div class="flex justify-between items-start">
        <h3 class="font-headline-md text-headline-md uppercase text-on-surface leading-tight">Velocity <br/> Aero-S</h3>
        <span class="font-headline-md text-headline-md text-primary">$219</span>
        </div>
        <p class="font-body-md text-secondary">Optimized for speed. Cut through the air with a redesigned aerodynamic frame.</p>
        <button class="w-full py-4 border border-on-surface font-label-bold text-label-bold uppercase hover:bg-on-surface hover:text-surface transition-colors">
                                        View Details
                                    </button>
        </div>
        </div>
        <!-- Product 3 -->
        <div class="group bg-surface-container-lowest shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 hover:-translate-y-2">
        <div class="relative overflow-hidden aspect-[4/5]">
        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Detail shot of a stealthy matte-black pickleball paddle with subtle textured finish. The lighting emphasizes the technical carbon fiber weave and the premium rubberized grip. The paddle is angled to show its slim profile against a deep navy background. The mood is aggressive, elite, and focused on high-performance athletic technology." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHHiaZfUaZ0yuRlqYH8tr6WlrBSWsXN63NgRQmNZ8ZEqVag24mgi066VVKAHGXbiYJ9ppbGZ9tr6TimkPAYGwtat2xWT_9sHtzEGJ0JEFFSemihhw92F_VBOGY3o2rsAKWPFjj3IhcCyprvpW4kx6B6crmL7zuIqv4volDL_EFxPFUlrS_k5Ua6-mdrHXfNiPBR4Tz1zbK9veVhPkThKfyQFOyDvvSQPZ_uu8wB0PxZ-iXMr9SF3MJWuRfDoMJzIB75RPs4iv0pNk"/>
        <span class="absolute top-4 left-4 bg-on-tertiary-container text-surface font-label-bold text-caption px-3 py-1 uppercase">Tour Edition</span>
        </div>
        <div class="p-8 space-y-4">
        <div class="flex justify-between items-start">
        <h3 class="font-headline-md text-headline-md uppercase text-on-surface leading-tight">Stealth <br/> Core X</h3>
        <span class="font-headline-md text-headline-md text-primary">$279</span>
        </div>
        <p class="font-body-md text-secondary">Maximum vibration dampening for players who demand the most consistent sweet spot.</p>
        <button class="w-full py-4 border border-on-surface font-label-bold text-label-bold uppercase hover:bg-on-surface hover:text-surface transition-colors">
                                        View Details
                                    </button>
        </div>
        </div>
</div>
</div>
</section>

<!-- Social Proof -->
<section class="py-24 bg-surface-container-low">
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="text-center mb-20">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface">The Pro Verdict</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Testimonial 1 -->
<div class="bg-surface-container-lowest p-10 space-y-8 flex flex-col justify-between border-b-4 border-primary-container shadow-sm">
<div class="space-y-6">
<div class="flex text-primary-container">
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
</div>
<p class="font-body-lg text-body-lg italic text-on-surface">"The switch to the Apex Carbon v3 completely transformed my backhand. The responsiveness is unlike anything I've played with in 10 years of pro play."</p>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center font-bold text-on-secondary-container">MW</div>
<div>
<h5 class="font-label-bold text-label-bold text-on-surface uppercase">Marcus Walsh</h5>
<p class="font-caption text-caption text-secondary">World Ranked #4</p>
</div>
</div>
</div>
<!-- Testimonial 2 -->
<div class="bg-surface-container-lowest p-10 space-y-8 flex flex-col justify-between border-b-4 border-on-surface shadow-sm">
<div class="space-y-6">
<div class="flex text-primary-container">
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
</div>
<p class="font-body-lg text-body-lg italic text-on-surface">"In high-stakes matches, control is everything. PRO-SPIN gives me the confidence to place the ball exactly where I need it, every single time."</p>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center font-bold text-on-secondary-container">SL</div>
<div>
<h5 class="font-label-bold text-label-bold text-on-surface uppercase">Sarah Lin</h5>
<p class="font-caption text-caption text-secondary">National Champion</p>
</div>
</div>
</div>
<!-- Testimonial 3 -->
<div class="bg-surface-container-lowest p-10 space-y-8 flex flex-col justify-between border-b-4 border-primary-container shadow-sm">
<div class="space-y-6">
<div class="flex text-primary-container">
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
<span class="material-symbols-outlined" data-icon="star" data-weight="fill">star</span>
</div>
<p class="font-body-lg text-body-lg italic text-on-surface">"The swing speed on the Velocity series is insane. It's almost unfair how much faster my resets and drives have become. A true game changer."</p>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center font-bold text-on-secondary-container">DT</div>
<div>
<h5 class="font-label-bold text-label-bold text-on-surface uppercase">David Thorne</h5>
<p class="font-caption text-caption text-secondary">PPA Tour Veteran</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Newsletter -->
<section class="py-24 bg-primary-container text-on-surface">
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="max-w-4xl mx-auto flex flex-col md:flex-row items-center gap-12">
<div class="flex-1 space-y-4">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight">Join the <br/> Pro-Series</h2>
<p class="font-body-lg text-body-lg font-medium">Get exclusive access to new releases, pro-tips from the circuit, and limited edition equipment drops.</p>
</div>
<div class="w-full md:w-auto flex-1">
<form class="flex flex-col sm:flex-row gap-0 group">
<input class="flex-1 p-6 bg-surface-container-lowest border-none focus:ring-on-surface font-body-md" placeholder="Your Email Address" type="email"/>
<button class="bg-on-surface text-surface uppercase font-label-bold text-label-bold px-12 py-6 hover:bg-secondary transition-colors">
                                Subscribe
                            </button>
</form>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-on-surface text-surface border-t border-secondary/20">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop py-16 max-w-container-max mx-auto">
<div class="space-y-6">
<div class="font-headline-md text-headline-md font-bold text-surface uppercase">PRO-SPIN</div>
<p class="font-body-md text-secondary-fixed-dim max-w-xs">Engineered for the elite. Designed for the obsessed. We are the future of pickleball performance.</p>
</div>
<div class="space-y-6">
<h4 class="font-label-bold text-label-bold uppercase text-primary-fixed">Explore</h4>
<ul class="space-y-4 font-body-md text-secondary-fixed-dim">
<li><a class="hover:text-primary-fixed transition-colors" href="#">About Us</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Pro-Series Rackets</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Technology Core</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Tour Schedule</a></li>
</ul>
</div>
<div class="space-y-6">
<h4 class="font-label-bold text-label-bold uppercase text-primary-fixed">Support</h4>
<ul class="space-y-4 font-body-md text-secondary-fixed-dim">
<li><a class="hover:text-primary-fixed transition-colors" href="#">Shipping &amp; Returns</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Warranty</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Contact</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Privacy Policy</a></li>
</ul>
</div>
<div class="space-y-6">
<h4 class="font-label-bold text-label-bold uppercase text-primary-fixed">Connect</h4>
<div class="flex space-x-4">
<button class="w-10 h-10 rounded-full border border-secondary/40 flex items-center justify-center hover:border-primary-fixed hover:text-primary-fixed transition-all" data-icon="public">
<span class="material-symbols-outlined text-sm">public</span>
</button>
<button class="w-10 h-10 rounded-full border border-secondary/40 flex items-center justify-center hover:border-primary-fixed hover:text-primary-fixed transition-all" data-icon="videocam">
<span class="material-symbols-outlined text-sm">videocam</span>
</button>
<button class="w-10 h-10 rounded-full border border-secondary/40 flex items-center justify-center hover:border-primary-fixed hover:text-primary-fixed transition-all" data-icon="share">
<span class="material-symbols-outlined text-sm">share</span>
</button>
</div>
</div>
</div>
<div class="border-t border-secondary/10 py-8 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
<p class="font-caption text-caption text-secondary-fixed-dim uppercase tracking-widest">© 2024 PRO-SPIN ATHLETICS. ENGINEERED FOR ELITE PERFORMANCE.</p>
<div class="flex gap-6 font-caption text-caption uppercase">
<span class="text-primary-fixed font-bold tracking-tighter">EST. 2020</span>
<span class="text-secondary-fixed-dim">LOS ANGELES, CA</span>
</div>
</div>
</footer>
<script>
        // Micro-interactions and atmospheric effects
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('opacity-100', 'translate-y-0');
                        entry.target.classList.remove('opacity-0', 'translate-y-10');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('section > div').forEach(el => {
                el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-10');
                observer.observe(el);
            });

            // Smooth scroll for nav links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body></html>

