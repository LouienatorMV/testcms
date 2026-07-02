<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>PRO-SPIN ATHLETICS | Dominate the Court</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&amp;family=Hanken+Grotesk:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css">
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-tertiary-container": "#696c6e",
                    "inverse-on-surface": "#eaf1ff",
                    "secondary": "#565e74",
                    "on-tertiary": "#ffffff",
                    "on-secondary-container": "#5c647a",
                    "secondary-fixed": "#dae2fd",
                    "tertiary-container": "#eceef0",
                    "surface-container-highest": "#d3e4fe",
                    "on-secondary": "#ffffff",
                    "on-tertiary-fixed": "#191c1e",
                    "error-container": "#ffdad6",
                    "on-primary-fixed-variant": "#3e4c00",
                    "outline-variant": "#c5c9ac",
                    "on-primary-container": "#5f7400",
                    "secondary-container": "#dae2fd",
                    "primary-container": "#d4ff00",
                    "tertiary-fixed-dim": "#c4c7c9",
                    "secondary-fixed-dim": "#bec6e0",
                    "surface": "#f8f9ff",
                    "primary": "#536600",
                    "surface-variant": "#d3e4fe",
                    "surface-dim": "#cbdbf5",
                    "primary-fixed-dim": "#b0d500",
                    "on-primary": "#ffffff",
                    "on-secondary-fixed-variant": "#3f465c",
                    "on-secondary-fixed": "#131b2e",
                    "surface-tint": "#536600",
                    "inverse-primary": "#b0d500",
                    "background": "#f8f9ff",
                    "surface-container-high": "#dce9ff",
                    "on-primary-fixed": "#171e00",
                    "surface-bright": "#f8f9ff",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-fixed-variant": "#444749",
                    "inverse-surface": "#213145",
                    "tertiary-fixed": "#e0e3e5",
                    "on-surface-variant": "#444932",
                    "surface-container": "#e5eeff",
                    "error": "#ba1a1a",
                    "outline": "#757a60",
                    "on-error-container": "#93000a",
                    "primary-fixed": "#caf300",
                    "surface-container-low": "#eff4ff",
                    "on-surface": "#0b1c30",
                    "tertiary": "#5c5f61",
                    "on-error": "#ffffff",
                    "on-background": "#0b1c30"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "spacing": {
                    "margin-desktop": "64px",
                    "container-max": "1280px",
                    "gutter": "24px",
                    "unit": "8px",
                    "margin-mobile": "20px"
            },
            "fontFamily": {
                    "body-lg": ["Hanken Grotesk"],
                    "headline-md": ["Montserrat"],
                    "label-bold": ["Hanken Grotesk"],
                    "headline-lg-mobile": ["Montserrat"],
                    "display-xl": ["Montserrat"],
                    "headline-lg": ["Montserrat"],
                    "body-md": ["Hanken Grotesk"],
                    "caption": ["Hanken Grotesk"]
            },
            "fontSize": {
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "headline-md": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                    "label-bold": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "700"}],
                    "headline-lg-mobile": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                    "display-xl": ["72px", {"lineHeight": "80px", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                    "headline-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "caption": ["12px", {"lineHeight": "16px", "fontWeight": "500"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .text-glow:focus {
            box-shadow: 0 0 0 2px #d4ff00;
        }
        .perspective-1000 {
            perspective: 1000px;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md selection:bg-primary-container selection:text-on-primary-container">
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md shadow-sm">
<div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto h-20">
<div class="font-headline-md text-headline-md font-bold tracking-tighter text-on-surface uppercase">
                <a href="/">PRO-SPIN</a>
            </div>
<div class="hidden md:flex items-center space-x-8">
<a class="text-primary border-b-2 border-primary pb-1 font-label-bold text-label-bold" href="#">Home</a>
<a class="text-secondary hover:text-primary transition-colors font-label-bold text-label-bold hover:-translate-y-1 transition-all duration-300 ease-out" href="{{ route('allproduct') }}">Shop</a>
<a class="text-secondary hover:text-primary transition-colors font-label-bold text-label-bold hover:-translate-y-1 transition-all duration-300 ease-out" href="#">Pro-Series</a>
<a class="text-secondary hover:text-primary transition-colors font-label-bold text-label-bold hover:-translate-y-1 transition-all duration-300 ease-out" href="#">Technology</a>
</div>
<div class="flex items-center space-x-6">
<div class="hidden lg:block relative">
<input class="bg-surface-container-lowest border-outline-variant rounded-full px-4 py-1 text-caption focus:ring-primary focus:border-primary" placeholder="Search" type="text"/>
</div>
@auth
<a class="material-symbols-outlined text-on-surface hover:text-primary transition-colors active:scale-95 duration-150" data-icon="shopping_cart" href="{{ route('cart') }}">shopping_cart</a>
@else
<a class="disabled disabled:bg-gray-400 disabled:cursor-not-allowed disabled:opacity-50 material-symbols-outlined text-on-surface hover:text-primary transition-colors active:scale-95 duration-150" data-icon="shopping_cart" href="{{ route('cart') }}" style="color: rgba( 0, 0, 0, 0.4 ); pointer-events: none">shopping_cart</a>
@endauth
<a class="material-symbols-outlined text-on-surface hover:text-primary transition-colors active:scale-95 duration-150" data-icon="person" href="{{ route('register') }}">person</a>
<button class="md:hidden material-symbols-outlined" data-icon="menu">menu</button>
</div>
</div>
</nav>
@yield('header')
