<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteSettings['store_name'] ?? 'AURELIA') — {{ $siteSettings['store_tagline'] ?? 'Modern Objects & Everyday Craft' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF8F5] text-[#161513] font-sans antialiased min-h-screen flex flex-col selection:bg-[#B85D3B] selection:text-white">

    {{-- Announcement Bar --}}
    @if(!empty($siteSettings['announcement_text']))
        <div class="bg-[#161513] text-[#FAF8F5] text-xs tracking-wide py-2.5 px-4 text-center">
            <p class="max-w-7xl mx-auto truncate">{{ $siteSettings['announcement_text'] }}</p>
        </div>
    @endif

    {{-- Sticky Glass Header --}}
    <header class="sticky top-0 z-40 bg-[#FAF8F5]/92 backdrop-blur-md border-b border-stone-200/80 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20 gap-4">

                {{-- Mobile Menu Button + Brand --}}
                <div class="flex items-center gap-3">
                    <button id="mobile-menu-toggle" type="button" class="lg:hidden p-2 -ml-2 rounded-lg text-stone-700 hover:bg-stone-200/60 transition" aria-label="Open menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <span class="w-8 h-8 rounded-full bg-[#161513] text-[#FAF8F5] flex items-center justify-center font-serif text-lg font-semibold tracking-wider group-hover:bg-[#B85D3B] transition-colors">
                            {{ substr($siteSettings['store_name'] ?? 'A', 0, 1) }}
                        </span>
                        <span class="font-serif text-2xl font-semibold tracking-[0.14em] text-[#161513]">
                            {{ $siteSettings['store_name'] ?? 'AURELIA' }}
                        </span>
                    </a>
                </div>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-stone-700">
                    <a href="{{ route('home') }}" class="hover:text-[#161513] transition {{ request()->routeIs('home') ? 'text-[#161513] underline underline-offset-8 decoration-[#B85D3B] decoration-2' : '' }}">Home</a>
                    <a href="{{ route('shop.index') }}" class="hover:text-[#161513] transition {{ request()->routeIs('shop.*') ? 'text-[#161513] underline underline-offset-8 decoration-[#B85D3B] decoration-2' : '' }}">Shop</a>
                    <a href="{{ route('categories.index') }}" class="hover:text-[#161513] transition {{ request()->routeIs('categories.*') ? 'text-[#161513] underline underline-offset-8 decoration-[#B85D3B] decoration-2' : '' }}">Categories</a>
                    <a href="{{ route('about') }}" class="hover:text-[#161513] transition {{ request()->routeIs('about') ? 'text-[#161513] underline underline-offset-8 decoration-[#B85D3B] decoration-2' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="hover:text-[#161513] transition {{ request()->routeIs('contact') ? 'text-[#161513] underline underline-offset-8 decoration-[#B85D3B] decoration-2' : '' }}">Contact</a>
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2 sm:gap-3">
                    <button id="search-overlay-toggle" type="button" class="p-2 rounded-full text-stone-700 hover:bg-stone-200/70 hover:text-[#161513] transition" aria-label="Search products">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z"/></svg>
                    </button>

                    @auth
                        <a href="{{ route('wishlist.index') }}" class="relative p-2 rounded-full text-stone-700 hover:bg-stone-200/70 hover:text-[#161513] transition" aria-label="Wishlist">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                            <span data-wishlist-badge class="{{ ($wishlistCount ?? 0) > 0 ? '' : 'hidden' }} absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#B85D3B] text-white text-[10px] font-semibold flex items-center justify-center">{{ $wishlistCount ?? 0 }}</span>
                        </a>

                        <div class="relative group">
                            <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2 py-1.5 px-2.5 rounded-full hover:bg-stone-200/70 transition text-sm font-medium text-stone-800">
                                <span class="w-7 h-7 rounded-full bg-stone-800 text-white text-xs flex items-center justify-center font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden md:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            </a>
                            <div class="hidden group-hover:block absolute right-0 top-full pt-2 w-52 z-50">
                                <div class="bg-white rounded-2xl shadow-xl border border-stone-200/80 py-2 text-sm">
                                    <div class="px-4 py-2 border-b border-stone-100">
                                        <p class="font-semibold text-[#161513] truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-stone-500 truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    <a href="{{ route('account.dashboard') }}" class="block px-4 py-2 hover:bg-stone-50 text-stone-700">My Account</a>
                                    <a href="{{ route('account.orders') }}" class="block px-4 py-2 hover:bg-stone-50 text-stone-700">My Orders</a>
                                    <a href="{{ route('account.profile') }}" class="block px-4 py-2 hover:bg-stone-50 text-stone-700">Profile & Addresses</a>
                                    <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 hover:bg-stone-50 text-stone-700">Wishlist</a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-indigo-50 text-indigo-700 font-medium border-t border-stone-100 mt-1 pt-2">Admin Portal</a>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}" class="border-t border-stone-100 mt-1 pt-1">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-rose-50 text-rose-700">Sign Out</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-stone-700 hover:bg-stone-200/70 transition">Sign In</a>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="relative flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#161513] text-white hover:bg-[#B85D3B] transition-colors text-sm font-medium" aria-label="Shopping cart">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                        <span class="hidden sm:inline">Bag</span>
                        <span data-cart-badge class="{{ ($cartCount ?? 0) > 0 ? '' : 'hidden' }} min-w-[20px] h-5 px-1.5 rounded-full bg-white text-[#161513] text-xs font-bold flex items-center justify-center">{{ $cartCount ?? 0 }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Expandable Search Bar --}}
        <div id="search-overlay" class="hidden border-t border-stone-200 bg-white/95 backdrop-blur-md">
            <div class="max-w-4xl mx-auto px-4 py-4">
                <form action="{{ route('search') }}" method="GET" class="flex items-center gap-3">
                    <div class="relative flex-1">
                        <svg class="w-5 h-5 text-stone-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z"/></svg>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search tailored coats, leather totes, timepieces, SKU..." class="w-full pl-12 pr-4 py-3 rounded-full border border-stone-300 bg-[#FAF8F5] text-sm focus:outline-none focus:border-[#161513] focus:bg-white transition">
                    </div>
                    <button type="submit" class="px-6 py-3 rounded-full bg-[#161513] text-white text-sm font-medium hover:bg-[#B85D3B] transition">Search</button>
                    <button id="search-overlay-close" type="button" class="p-2 text-stone-500 hover:text-[#161513]" aria-label="Close search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50 lg:hidden">
        <div data-backdrop class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative w-80 max-w-[85vw] bg-[#FAF8F5] h-full shadow-2xl flex flex-col p-6 overflow-y-auto">
            <div class="flex items-center justify-between pb-5 border-b border-stone-200">
                <span class="font-serif text-xl font-semibold tracking-[0.14em]">{{ $siteSettings['store_name'] ?? 'AURELIA' }}</span>
                <button id="mobile-drawer-close" type="button" class="p-1.5 rounded-lg text-stone-600 hover:bg-stone-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="py-5 space-y-1 text-base font-medium">
                <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-xl hover:bg-stone-200/60">Home</a>
                <a href="{{ route('shop.index') }}" class="block px-3 py-2.5 rounded-xl hover:bg-stone-200/60">Shop All</a>
                <a href="{{ route('categories.index') }}" class="block px-3 py-2.5 rounded-xl hover:bg-stone-200/60">Categories</a>
                <a href="{{ route('about') }}" class="block px-3 py-2.5 rounded-xl hover:bg-stone-200/60">About Us</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2.5 rounded-xl hover:bg-stone-200/60">Contact Us</a>
            </div>
            @if(($navCategories ?? collect())->isNotEmpty())
                <div class="pt-4 border-t border-stone-200">
                    <p class="px-3 text-xs font-semibold uppercase tracking-widest text-stone-500 mb-2">Collections</p>
                    <div class="space-y-1 text-sm">
                        @foreach($navCategories as $cat)
                            <a href="{{ route('categories.show', $cat->slug) }}" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-stone-200/60">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="mt-auto pt-6 border-t border-stone-200 space-y-2">
                @auth
                    <a href="{{ route('account.dashboard') }}" class="block w-full text-center py-2.5 rounded-full bg-[#161513] text-white text-sm font-medium">My Account</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-full border border-stone-300 text-sm font-medium text-stone-700">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 rounded-full bg-[#161513] text-white text-sm font-medium">Sign In</a>
                    <a href="{{ route('register') }}" class="block w-full text-center py-2.5 rounded-full border border-stone-300 text-sm font-medium text-stone-800">Create Account</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Session Flash Messages --}}
    @if(session('success') || session('error') || session('status'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success') || session('status'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-950 text-emerald-50 text-sm shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                        <span>{{ session('success') ?? session('status') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-950 text-rose-50 text-sm shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-rose-400 shrink-0"></span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-200 hover:text-white">&times;</button>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Toast Container --}}
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none max-w-sm"></div>

    {{-- Footer --}}
    <footer class="bg-[#161513] text-stone-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-8 h-8 rounded-full bg-[#FAF8F5] text-[#161513] flex items-center justify-center font-serif text-lg font-semibold">
                            {{ substr($siteSettings['store_name'] ?? 'A', 0, 1) }}
                        </span>
                        <span class="font-serif text-2xl font-semibold tracking-[0.14em] text-white">
                            {{ $siteSettings['store_name'] ?? 'AURELIA' }}
                        </span>
                    </div>
                    <p class="text-sm text-stone-400 leading-relaxed mb-4">
                        {{ $siteSettings['about_story'] ?? 'Curated objects crafted for enduring everyday utility and quiet architectural warmth.' }}
                    </p>
                    <p class="text-xs text-stone-500">{{ $siteSettings['store_address'] ?? '412 Mercer Street, New York' }}</p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-white mb-4">Shop</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">All Products</a></li>
                        <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Browse Categories</a></li>
                        @foreach(($navCategories ?? collect())->take(4) as $cat)
                            <li><a href="{{ route('categories.show', $cat->slug) }}" class="hover:text-white transition">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-white mb-4">Customer Care</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('account.dashboard') }}" class="hover:text-white transition">My Account</a></li>
                        <li><a href="{{ route('account.orders') }}" class="hover:text-white transition">Track Your Order</a></li>
                        <li><a href="{{ route('wishlist.index') }}" class="hover:text-white transition">Saved Wishlist</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Shopping Bag</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Concierge</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-white mb-4">Studio & Support</h3>
                    <ul class="space-y-2.5 text-sm text-stone-400">
                        <li>Email: <a href="mailto:{{ $siteSettings['contact_email'] ?? 'concierge@aurelia-store.com' }}" class="text-stone-200 hover:text-white">{{ $siteSettings['contact_email'] ?? 'concierge@aurelia-store.com' }}</a></li>
                        <li>Phone: {{ $siteSettings['contact_phone'] ?? '+1 (212) 555-0194' }}</li>
                        <li>Free Shipping Over {{ $currencySymbol ?? '$' }}{{ number_format((float) ($siteSettings['free_shipping_threshold'] ?? 150), 0) }}</li>
                    </ul>
                    <div class="mt-5 p-3.5 rounded-xl bg-white/5 border border-white/10">
                        <p class="text-xs text-stone-400">New Member Offer</p>
                        <p class="text-sm text-white font-medium mt-0.5">Code <span class="font-mono text-[#E39A7E]">WELCOME10</span> for 10% off</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} {{ $siteSettings['store_name'] ?? 'AURELIA' }}. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('about') }}" class="hover:text-stone-300">Our Story</a>
                    <a href="{{ route('contact') }}" class="hover:text-stone-300">Support</a>
                    <a href="{{ route('admin.login') }}" class="hover:text-stone-300">Admin Portal</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
