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
<li><a class="hover:text-primary-fixed transition-colors" href="#">Blog</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Pro-Series Rackets</a></li>
<li><a class="hover:text-primary-fixed transition-colors" href="#">Technology Core</a></li>
{{-- <li><a class="hover:text-primary-fixed transition-colors" href="#">Tour Schedule</a></li> --}}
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js"></script>

<script>
        Fancybox.bind("[data-fancybox]", {
            Toolbar: {
                display: {
                    left: [],
                    middle: [],
                    right: ["close"],
                },
            },
        });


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

