<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BPR Kerta Raharja') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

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
    </style>
</head>
<body class="antialiased selection:bg-primary/20 selection:text-primary">

    <x-layout.header />

    <main>
        {{ $slot }}
    </main>

    <x-layout.footer />

    <!-- Script for animations and navbar interaction -->
    <script>
        // Header scroll interaction
        const header = document.getElementById('main-header');
        window.addEventListener('scroll', () => {
            if (header) {
                if (window.scrollY > 40) {
                    header.classList.remove('py-6');
                    header.classList.add('py-3');
                } else {
                    header.classList.add('py-6');
                    header.classList.remove('py-3');
                }
            }
        });

        // Fade-in on scroll animation
        const revealElements = document.querySelectorAll('section > div');
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-active');
                }
            });
        }, observerOptions);

        revealElements.forEach(el => {
            el.style.opacity = "0";
            el.style.transform = "translateY(30px)";
            el.style.transition = "all 1s cubic-bezier(0.22, 1, 0.36, 1)";
            revealObserver.observe(el);
        });

        // Global reveal class style injector
        const style = document.createElement('style');
        style.innerHTML = `
            .reveal-active {
                opacity: 1 !important;
                transform: translateY(0) !important;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
