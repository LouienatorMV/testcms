@extends('components.default')

@section('header')
@endsection

@php
    $hero = null;
    $technology = null;
    $technologyFeatures = null;

    $pageSections = $page?->sections ?? collect();

    if ($pageSections->isNotEmpty()) {
        $hero = $pageSections->firstWhere('name', 'Hero Section');
        $technology = $pageSections->firstWhere('name', 'Technology Section');
        $technologyFeatures = $pageSections->firstWhere('name', 'Technology Features');
    }

    function fieldValue($section, $key)
    {
        if (! $section) {
            return null;
        }

        $field = $section?->fields?->firstWhere('field_key', $key);

        if (! $field) {
            return null;
        }

        $value = $field->value;

        // Try to decode JSON (for repeater fields)
        $decoded = json_decode($value, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        return $value;
    }
@endphp

<main class="pt-20 louie">
<!-- Hero Section -->
<section class="relative h-[921px] overflow-hidden flex items-center">
<div class="absolute inset-0 z-0">
<img class="w-full h-full object-cover" data-alt="A professional pickleball player in mid-action strike on a vibrant outdoor blue court. The lighting is bright afternoon sun, creating high-contrast shadows and a high-velocity athletic atmosphere. The player wears professional athletic gear in deep navy and electric lime accents, perfectly matching the PRO-SPIN brand identity. The background is slightly blurred to keep focus on the intense movement and precision of the sport." src="{{ asset(fieldValue($hero, 'hero_image')) }}"/>
<div class="absolute inset-0 bg-gradient-to-r from-on-surface/80 via-on-surface/40 to-transparent"></div>
</div>
<div class="relative z-10 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full">
<div class="max-w-2xl space-y-6">
<span class="inline-block px-4 py-1 bg-primary-container text-on-primary-container font-label-bold text-label-bold rounded-full uppercase tracking-widest">
                        {{ fieldValue($hero, 'badge_text') }}
                    </span>
                    
                        <h1 class="font-display-xl text-[48px] leading-[52px] md:text-display-xl text-surface uppercase font-extrabold tracking-tighter">
                            {{ fieldValue($hero, 'heading') }}
                        </h1>
<p class="font-body-lg text-body-lg text-surface-variant max-w-lg">
                        {{ fieldValue($hero, 'description') }}
                    </p>
<div class="flex flex-wrap gap-4 pt-4">
<a class="bg-primary-container text-on-surface font-headline-md text-body-md py-4 px-10 rounded-none font-bold uppercase transition-transform hover:-translate-y-1 active:scale-95" href="{{ fieldValue($hero, 'button1_link') }}">
                            {{ fieldValue($hero, 'button1_text') }}
</a>
<a data-fancybox href="{{ fieldValue($hero, 'button2_link') }}" class="border border-surface text-surface font-headline-md text-body-md py-4 px-10 rounded-none font-bold uppercase transition-all hover:bg-surface hover:text-on-surface active:scale-95">
                            {{ fieldValue($hero, 'button2_text') }}
</a>
</div>
</div>
</div>
</section>
<!-- Featured Products -->
<section class="py-24 bg-surface">
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
<div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
<div class="space-y-2">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface">
    {{ fieldValue($technologyFeatures, 'tf-title') }}
    {{-- The Pro-Series --}}
</h2>
<div class="h-1 w-24 bg-primary-container"></div>
</div>
<p class="font-body-md text-secondary max-w-md">
    {{-- Our signature collection used by top-ranked athletes across the global circuit. --}}
    {{ fieldValue($technologyFeatures, 'tf-description') }}
</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">

        @foreach($products as $product)
            <div class="group bg-surface-container-lowest shadow-[0_4px_20px_rgba(15,23,42,0.08)] transition-all duration-300 hover:-translate-y-2">
            <div class="relative overflow-hidden aspect-[4/5]">
            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Close up studio shot of a premium black carbon fiber pickleball paddle with neon lime geometric patterns. The paddle rests on a clean light slate surface with soft, high-end ambient shadows. The image is crisp, showing the intricate weave of the carbon fiber texture. The overall aesthetic is professional, technical, and high-contrast Corporate Modern." src="{{ asset('images/' . $product->product_image) }}"/>
            <span class="absolute top-4 left-4 bg-on-surface text-primary-container font-label-bold text-caption px-3 py-1 uppercase">Best Seller</span>
            </div>
            <div class="p-8 space-y-4">
            <div class="flex justify-between items-start">
            <h3 class="font-headline-md text-headline-md uppercase text-on-surface leading-tight">{{ $product->product_name }}</h3>
            <span class="font-headline-md text-headline-md text-primary">{{ $product->price }}</span>
            </div>
            <p style="margin-bottom: 1.4em;" class="font-body-md text-secondary">{{ \Illuminate\Support\Str::words($product->product_description, 16) }}</p>
            <a href="{{ route('products.show', ['id' => $product->id]) }}" class="w-full py-4 border border-on-surface font-label-bold text-label-bold uppercase hover:bg-on-surface hover:text-surface transition-colors">
                                            View Details
            </a>
            </div>
            </div>
        @endforeach
</div>
</div>
</section>
<!-- Technology Highlight -->
<section class="py-32 bg-on-surface text-surface relative overflow-hidden">
<div class="absolute right-0 top-0 w-1/2 h-full opacity-10 pointer-events-none">
<div class="w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary-container via-transparent to-transparent"></div>
</div>
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
<div class="space-y-12">
<div class="space-y-4">
<h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-none">
    {{ fieldValue($technology, 'technology_heading') }}
{{-- The Science of <br/><span class="text-primary-container">Superiority</span> --}}
</h2>
<p class="font-body-lg text-body-lg text-tertiary-fixed-dim max-w-lg">{{ fieldValue($technology, 'technology_description') }}</p>
</div>
<div class="grid grid-cols-1 gap-10">
<div class="flex gap-6">
<span class="material-symbols-outlined text-primary-container text-4xl" data-icon="layers">layers</span>
<div class="space-y-2">
<h4 class="font-label-bold text-label-bold uppercase text-surface">Multi-Stage Carbon Core</h4>
<p class="font-body-md text-tertiary-fixed-dim">Five layers of high-modulus Japanese carbon fiber fused under extreme pressure for explosive energy return.</p>
</div>
</div>
<div class="flex gap-6">
<span class="material-symbols-outlined text-primary-container text-4xl" data-icon="air">air</span>
<div class="space-y-2">
<h4 class="font-label-bold text-label-bold uppercase text-surface">Aero-Taper Edge Guard</h4>
<p class="font-body-md text-tertiary-fixed-dim">Minimized drag coefficient through a proprietary 3D-molded edge guard that increases swing speed by 14%.</p>
</div>
</div>
<div class="flex gap-6">
<span class="material-symbols-outlined text-primary-container text-4xl" data-icon="grain">grain</span>
<div class="space-y-2">
<h4 class="font-label-bold text-label-bold uppercase text-surface">Friction-Pro Texture</h4>
<p class="font-body-md text-tertiary-fixed-dim">Micro-grit surface engineering for maximum RPMs on every slice and drive. Spin that wins games.</p>
</div>
</div>
</div>
</div>
<div class="relative">
<div class="aspect-square bg-surface-container-highest/5 rounded-full absolute -inset-10 animate-pulse"></div>
<img class="relative z-10 w-full h-auto grayscale hover:grayscale-0 transition-all duration-700 shadow-2xl" data-alt="A highly detailed cross-section render of a pickleball racket showing the internal carbon fiber honeycomb structure. The lighting is technical and scientific with neon blue and lime green highlights tracing the structural lines. The aesthetic is futuristic and high-tech, emphasizing the precision engineering and advanced materials used in PRO-SPIN products. Minimalist dark background to make the core technology pop." src="{{ asset(fieldValue($technology, 'technology_image')) }}"/>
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
<p class="font-caption text-caption text-secondary" style="margin-bottom: 1.4em;">World Ranked #4</p>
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

@include('components.footer')