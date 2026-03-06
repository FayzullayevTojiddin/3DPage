<!DOCTYPE html>
<html lang="uz" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Arxiform') — Arxiform</title>
    <meta name="description" content="@yield('description', '3D vizualizatsiya va arxitekturaviy dizayn studiyasi')">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Space Grotesk', 'Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f0f5fa',
                            100: '#dfe8f2',
                            200: '#c5d5e8',
                            300: '#9db7d6',
                            400: '#6e93c0',
                            500: '#4e76ab',
                            600: '#3c5f90',
                            700: '#324e75',
                            800: '#2c4362',
                            900: '#293a54',
                            950: '#1c2638',
                        },
                        surface: {
                            50: '#faf9f7',
                            100: '#f3f1ee',
                            200: '#e6e3dd',
                            300: '#d3cec5',
                            400: '#ada69b',
                            500: '#938a7e',
                            600: '#7c7268',
                            700: '#655d54',
                            800: '#4a4540',
                            900: '#302d2a',
                            950: '#1a1917',
                        }
                    },
                    borderRadius: {
                        'xl': '10px',
                        '2xl': '14px',
                        '3xl': '20px',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideDown: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                    }
                }
            }
        }
    </script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Smooth scroll */
        html { scroll-behavior: smooth; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #ada69b; border-radius: 3px; }
        .dark ::-webkit-scrollbar-thumb { background: #4a4540; }

        /* Gradient text — architectural steel-to-teal */
        .gradient-text {
            background: linear-gradient(135deg, #3c5f90 0%, #4e76ab 40%, #5a9ea8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .dark .gradient-text {
            background: linear-gradient(135deg, #6e93c0 0%, #9db7d6 40%, #7bc5c5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Glass morphism — frosted architectural panel */
        .glass {
            backdrop-filter: blur(24px) saturate(1.2);
            -webkit-backdrop-filter: blur(24px) saturate(1.2);
        }

        /* Glow effect — subtle architectural */
        .glow {
            box-shadow: 0 0 50px rgba(60, 95, 144, 0.12);
        }
        .dark .glow {
            box-shadow: 0 0 50px rgba(60, 95, 144, 0.08);
        }

        /* Card hover with 3D tilt */
        .card-hover {
            transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.3s ease;
            transform-style: preserve-3d;
        }
        .card-hover:hover {
            transform: translateY(-4px) perspective(800px) rotateX(1deg);
            box-shadow: 0 24px 48px -16px rgba(0, 0, 0, 0.08), 0 8px 16px -8px rgba(0, 0, 0, 0.04);
        }
        .dark .card-hover:hover {
            box-shadow: 0 24px 48px -16px rgba(0, 0, 0, 0.3), 0 8px 16px -8px rgba(0, 0, 0, 0.2);
        }

        /* 3D tilt on mousemove (applied via JS) */
        .tilt-card {
            transform-style: preserve-3d;
            transition: transform 0.25s ease-out, box-shadow 0.25s ease-out;
        }

        /* Architectural line accent */
        .arch-line {
            position: relative;
        }
        .arch-line::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(180deg, #3c5f90, #5a9ea8);
            border-radius: 2px;
        }

        /* Blueprint grid background */
        .blueprint-grid {
            background-image:
                linear-gradient(rgba(60, 95, 144, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(60, 95, 144, 0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .dark .blueprint-grid {
            background-image:
                linear-gradient(rgba(110, 147, 192, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(110, 147, 192, 0.06) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Layered surface — elevated panel */
        .surface-elevated {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        .dark .surface-elevated {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2), 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }
        .reveal-delay-5 { transition-delay: 0.5s; }

        /* Button press effect */
        .btn-press {
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s ease;
        }
        .btn-press:active {
            transform: scale(0.96);
        }

        /* Magnetic hover area */
        .magnetic {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Smooth image zoom */
        .img-zoom {
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .group:hover .img-zoom {
            transform: scale(1.05);
        }

        /* Stagger children animation */
        .stagger-children > * {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1), transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .stagger-children.visible > *:nth-child(1) { transition-delay: 0.05s; opacity: 1; transform: translateY(0); }
        .stagger-children.visible > *:nth-child(2) { transition-delay: 0.1s; opacity: 1; transform: translateY(0); }
        .stagger-children.visible > *:nth-child(3) { transition-delay: 0.15s; opacity: 1; transform: translateY(0); }
        .stagger-children.visible > *:nth-child(4) { transition-delay: 0.2s; opacity: 1; transform: translateY(0); }
        .stagger-children.visible > *:nth-child(5) { transition-delay: 0.25s; opacity: 1; transform: translateY(0); }
        .stagger-children.visible > *:nth-child(6) { transition-delay: 0.3s; opacity: 1; transform: translateY(0); }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-white dark:bg-surface-950 text-surface-900 dark:text-surface-100 transition-colors duration-200">

{{-- Navbar --}}
<nav x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
     :class="scrolled ? 'border-b border-surface-200/60 dark:border-surface-800/60 bg-white/80 dark:bg-surface-950/80 glass' : 'bg-transparent'"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-lg bg-primary-700 dark:bg-primary-600 flex items-center justify-center group-hover:bg-primary-600 dark:group-hover:bg-primary-500 transition-colors duration-200">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-lg font-bold tracking-tight">Arxiform</span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-1">
                @php
                    $navItems = [
                        ['route' => 'home', 'label' => 'Bosh sahifa', 'check' => 'home'],
                        ['route' => 'blog.index', 'label' => 'Jurnal', 'check' => 'blog.*'],
                        ['route' => 'projects.index', 'label' => 'Portfolio', 'check' => 'projects.*'],
                        ['route' => 'about', 'label' => 'Biz haqimizda', 'check' => 'about'],
                        ['route' => 'contact', 'label' => "Bog'lanish", 'check' => 'contact'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200
                              {{ request()->routeIs($item['check'])
                                  ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-950/50'
                                  : 'text-surface-600 dark:text-surface-400 hover:text-surface-900 dark:hover:text-surface-100 hover:bg-surface-100 dark:hover:bg-surface-800/50' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            {{-- Right side --}}
            <div class="flex items-center gap-2">
                {{-- Theme toggle --}}
                <button @click="darkMode = !darkMode"
                        class="relative w-9 h-9 rounded-lg flex items-center justify-center
                               text-surface-500 hover:text-surface-900 dark:hover:text-surface-100
                               hover:bg-surface-100 dark:hover:bg-surface-800 transition-all duration-200">
                    <svg x-show="!darkMode" x-transition class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                    <svg x-show="darkMode" x-transition class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </button>

                {{-- Mobile menu button --}}
                <button @click="open = !open" class="md:hidden w-9 h-9 rounded-lg flex items-center justify-center hover:bg-surface-100 dark:hover:bg-surface-800 transition-colors duration-200">
                    <svg x-show="!open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                    <svg x-show="open" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="md:hidden border-t border-surface-200 dark:border-surface-800 bg-white dark:bg-surface-950 glass">
        <div class="px-4 py-3 space-y-1">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="block px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200
                          {{ request()->routeIs($item['check'])
                              ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-950/50'
                              : 'text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800/50' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>

{{-- Main content --}}
<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="border-t border-surface-200 dark:border-surface-800 bg-surface-50 dark:bg-surface-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-16 grid grid-cols-2 md:grid-cols-4 gap-8">
            {{-- Brand --}}
            <div class="col-span-2 md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold">Arxiform</span>
                </a>
                <p class="text-sm text-surface-500 dark:text-surface-400 leading-relaxed">
                    Arxitekturaviy vizualizatsiya va 3D dizayn xizmatlari. G'oyangizni hayotga tatbiq etamiz.
                </p>
            </div>

            {{-- Links --}}
            <div>
                <h4 class="text-sm font-semibold mb-4">Sahifalar</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('home') }}" class="text-sm text-surface-500 dark:text-surface-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">Bosh sahifa</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-sm text-surface-500 dark:text-surface-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">Jurnal</a></li>
                    <li><a href="{{ route('projects.index') }}" class="text-sm text-surface-500 dark:text-surface-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">Portfolio</a></li>
                    <li><a href="{{ route('about') }}" class="text-sm text-surface-500 dark:text-surface-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">Biz haqimizda</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold mb-4">Bog'lanish</h4>
                <ul class="space-y-2.5">
                    <li class="text-sm text-surface-500 dark:text-surface-400">Toshkent, Shota Rustaveli ko'chasi</li>
                    <li class="text-sm text-surface-500 dark:text-surface-400">+998 90 123 45 67</li>
                    <li><a href="mailto:info@arxiform.uz" class="text-sm text-surface-500 dark:text-surface-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">info@arxiform.uz</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold mb-4">Ijtimoiy tarmoqlar</h4>
                <div class="flex gap-3">
                    @foreach(['telegram' => 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z', 'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z', 'facebook' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'] as $name => $path)
                        <a href="#" class="w-9 h-9 rounded-lg bg-surface-100 dark:bg-surface-800 flex items-center justify-center text-surface-500 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-950/50 transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom --}}
        <div class="py-6 border-t border-surface-200 dark:border-surface-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-surface-400">&copy; {{ date('Y') }} Arxiform. Barcha huquqlar himoyalangan.</p>
            <p class="text-xs text-surface-400">Tailored with care</p>
        </div>
    </div>
</footer>

{{-- Scroll reveal & micro-interactions --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Scroll reveal with IntersectionObserver
        const revealEls = document.querySelectorAll('.reveal, .stagger-children');
        if (revealEls.length) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
            revealEls.forEach(el => observer.observe(el));
        }

        // Magnetic button effect
        document.querySelectorAll('.magnetic').forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;
                btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate(0, 0)';
            });
        });

        // Parallax elements on mouse move (hero section only)
        const heroSection = document.querySelector('[data-parallax-container]');
        if (heroSection) {
            const orbs = heroSection.querySelectorAll('[data-parallax]');
            heroSection.addEventListener('mousemove', (e) => {
                const rect = heroSection.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                orbs.forEach(orb => {
                    const speed = parseFloat(orb.dataset.parallax) || 1;
                    orb.style.transform = `translate(${x * speed * 40}px, ${y * speed * 40}px)`;
                });
            });
        }

        // 3D tilt effect on cards
        document.querySelectorAll('.tilt-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width;
                const y = (e.clientY - rect.top) / rect.height;
                const rotateX = (0.5 - y) * 8;
                const rotateY = (x - 0.5) * 8;
                card.style.transform = `perspective(600px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
                card.style.boxShadow = `${-rotateY * 2}px ${rotateX * 2}px 30px rgba(0,0,0,0.08)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(600px) rotateX(0) rotateY(0) scale(1)';
                card.style.boxShadow = '';
            });
        });
    });
</script>

{{-- Counter animation --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('[data-count]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.counted) {
                    entry.target.dataset.counted = 'true';
                    const target = parseInt(entry.target.dataset.count);
                    const duration = 2000;
                    const start = performance.now();
                    const step = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        entry.target.textContent = Math.floor(eased * target);
                        if (progress < 1) requestAnimationFrame(step);
                        else entry.target.textContent = target;
                    };
                    requestAnimationFrame(step);
                }
            });
        }, { threshold: 0.3 });
        counters.forEach(el => observer.observe(el));
    });
</script>

@stack('scripts')
</body>
</html>
