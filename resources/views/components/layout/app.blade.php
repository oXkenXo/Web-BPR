<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#004d4d">

    @php
        $seoTitle = trim($__env->yieldContent('title')) ?: config('seo.default_title');
        $seoDescription = trim($__env->yieldContent('meta_description')) ?: config('seo.default_description');
        $seoImageRaw = trim($__env->yieldContent('meta_image')) ?: config('seo.default_image');
        $seoImage = str_starts_with($seoImageRaw, 'http') ? $seoImageRaw : asset(ltrim($seoImageRaw, '/'));
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('seo.site_name') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <link rel="icon" type="image/png" href="{{ asset('images/KertaRaharja-cropped.png') }}">

    <!-- Preconnect to Google Fonts for faster load -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Google Fonts with display=swap for non-blocking -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&family=Allura&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <!-- Material Icons with display=swap for non-blocking -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&family=Allura&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    </noscript>

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Inline Styles for specific template elements -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #0a1a1a;
        }
        .font-sans {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-script {
            font-family: 'Allura', cursive;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .premium-gradient {
            background: radial-gradient(circle at top right, #004d4d 0%, #002b2b 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-balance {
            text-wrap: balance;
        }
        /* Custom smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        .reveal-active {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        img {
            /* Images load efficiently with lazy loading attributes */
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased selection:bg-primary/20 selection:text-primary">

    <x-layout.header />

    <main>
        {{ $slot }}
    </main>

    <x-layout.footer />

    @stack('scripts')
</body>
</html>
