<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Wuppi') - Premium Business Clothing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white text-gray-900 antialiased">
    <div id="scroll-progress"><div id="scroll-progress-inner"></div></div>
    <div class="preloader">
        <div class="preloader-text">WUPPI</div>
        <div class="preloader-bar-wrap">
            <div class="preloader-bar"></div>
        </div>
    </div>

    <nav class="bg-gray-950/95 text-white nav-fixed">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="text-2xl font-bold tracking-widest hover:opacity-80 transition">WUPPI</a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('shop.index') }}" class="nav-link text-sm uppercase tracking-wider">Shop</a>
                    <a href="{{ route('about') }}" class="nav-link text-sm uppercase tracking-wider">About</a>
                    <a href="{{ route('contact') }}" class="nav-link text-sm uppercase tracking-wider">Contact</a>
                    <a href="{{ route('tracking.index') }}" class="nav-link text-sm uppercase tracking-wider">Track</a>
                    <button id="search-btn" class="nav-link text-sm uppercase tracking-wider cursor-pointer bg-transparent text-white font-inherit">
                        Search
                    </button>
                    <a href="{{ route('cart.index') }}" class="relative nav-link text-sm uppercase tracking-wider">
                        Cart
                        @php $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->sum('quantity'); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-6 bg-white text-gray-950 text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none p-2 hover:bg-white/10 rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-800 backdrop-blur-xl bg-gray-950/95">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('shop.index') }}" class="block text-sm uppercase tracking-wider py-2 hover:text-gray-300 transition">Shop</a>
                <a href="{{ route('about') }}" class="block text-sm uppercase tracking-wider py-2 hover:text-gray-300 transition">About</a>
                <a href="{{ route('contact') }}" class="block text-sm uppercase tracking-wider py-2 hover:text-gray-300 transition">Contact</a>
                <a href="{{ route('tracking.index') }}" class="block text-sm uppercase tracking-wider py-2 hover:text-gray-300 transition">Track Order</a>
                <a href="{{ route('cart.index') }}" class="block text-sm uppercase tracking-wider py-2 hover:text-gray-300 transition">Cart @if($cartCount > 0)({{ $cartCount }})@endif</a>
            </div>
        </div>
    </nav>

    <div id="search-overlay">
        <div class="search-container">
            <div class="search-input-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="search-input" placeholder="Search products..." autocomplete="off">
            </div>
            <div id="search-results" class="search-results mt-4 hidden"></div>
            <div class="search-hints">
                Press <kbd>ESC</kbd> to close &middot; <kbd>Ctrl+K</kbd> to open
            </div>
        </div>
        <button class="search-close" aria-label="Close search">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-b border-green-200 fixed top-16 left-0 right-0 z-50" data-reveal="up">
            <div class="max-w-7xl mx-auto px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-950 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div data-reveal="up">
                    <h3 class="text-white text-lg font-bold tracking-widest mb-4">WUPPI</h3>
                    <p class="text-sm">Premium business clothing for the modern professional. Elevate your wardrobe with timeless style.</p>
                </div>
                <div data-reveal="up" data-delay="100">
                    <h4 class="text-white text-sm uppercase tracking-wider mb-4">Shop</h4>
                    <ul class="space-y-2 text-sm">
                        @foreach(\App\Models\Category::where('is_active', true)->get() as $cat)
                            <li><a href="{{ route('shop.category', $cat) }}" class="hover:text-white transition">{{ $cat->name }}</a></li>
                        @endforeach
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">All Products</a></li>
                    </ul>
                </div>
                <div data-reveal="up" data-delay="200">
                    <h4 class="text-white text-sm uppercase tracking-wider mb-4">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                        <li><a href="{{ route('tracking.index') }}" class="hover:text-white transition">Track Order</a></li>
                    </ul>
                </div>
                <div data-reveal="up" data-delay="300">
                    <h4 class="text-white text-sm uppercase tracking-wider mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm">
                        <li>hello@wuppi.com</li>
                        <li>+1 (555) 123-4567</li>
                        <li>New York, NY</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm">
                &copy; {{ date('Y') }} Wuppi. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
