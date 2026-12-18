@extends('layouts.store')

@section('title', ($siteSettings['store_name'] ?? 'AURELIA') . ' — Curated Essentials')

@section('content')
    {{-- Premium Hero Slider --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
        @if($banners->isNotEmpty())
            <div id="hero-slider" class="relative rounded-3xl overflow-hidden bg-[#1C1A17] text-white min-h-[440px] lg:min-h-[540px] shadow-2xl">
                @foreach($banners as $idx => $banner)
                    <div data-hero-slide class="absolute inset-0 transition-opacity duration-700 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                        @if($banner->image_url)
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="absolute inset-0 w-full h-full object-cover">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-[#161513]/92 via-[#161513]/70 to-transparent"></div>
                        <div class="relative z-10 h-full flex items-center px-7 sm:px-14 lg:px-20 py-14">
                            <div class="max-w-xl animate-fade-up">
                                @if($banner->badge_text)
                                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold tracking-[0.18em] uppercase text-[#F3C6B4] mb-5">
                                        {{ $banner->badge_text }}
                                    </span>
                                @endif
                                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold leading-[1.06] tracking-tight text-white">
                                    {{ $banner->title }}
                                </h1>
                                @if($banner->subtitle)
                                    <p class="mt-5 text-base sm:text-lg text-stone-300 leading-relaxed max-w-lg">
                                        {{ $banner->subtitle }}
                                    </p>
                                @endif
                                <div class="mt-8 flex flex-wrap items-center gap-4">
                                    <a href="{{ $banner->button_link ?: route('shop.index') }}"
                                       class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-[#FAF8F5] text-[#161513] text-sm font-semibold hover:bg-[#B85D3B] hover:text-white transition-colors shadow-lg">
                                        <span>{{ $banner->button_text ?: 'Explore Collection' }}</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                    <a href="{{ route('categories.index') }}" class="inline-flex items-center px-6 py-3.5 rounded-full border border-white/25 text-sm font-medium text-white hover:bg-white/10 transition">
                                        View Categories
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($banners->count() > 1)
                    <div class="absolute bottom-6 left-7 sm:left-14 lg:left-20 z-20 flex items-center gap-2">
                        @foreach($banners as $idx => $banner)
                            <button type="button" data-hero-dot aria-label="Slide {{ $idx + 1 }}"
                                    class="h-2 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-8 bg-white' : 'w-2.5 bg-white/40' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- Brand Pillars Strip --}}
    <section class="border-y border-stone-200/80 bg-white/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#F2EDE4] flex items-center justify-center text-[#B85D3B] shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#161513]">Complimentary Express Shipping</p>
                    <p class="text-xs text-stone-500">On orders over {{ $currencySymbol }}{{ number_format((float) ($siteSettings['free_shipping_threshold'] ?? 150), 0) }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#F2EDE4] flex items-center justify-center text-[#B85D3B] shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#161513]">2-Year Craftsmanship Guarantee</p>
                    <p class="text-xs text-stone-500">Inspected before studio dispatch</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#F2EDE4] flex items-center justify-center text-[#B85D3B] shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#161513]">30-Day Seamless Returns</p>
                    <p class="text-xs text-stone-500">Prepaid courier collection</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#F2EDE4] flex items-center justify-center text-[#B85D3B] shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-[#161513]">Encrypted Checkout</p>
                    <p class="text-xs text-stone-500">Multiple flexible payment options</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Curated Categories --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Curated Departments</p>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#161513] mt-1">Shop by Category</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-[#161513] hover:text-[#B85D3B] inline-flex items-center gap-1.5 transition">
                All Categories
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}"
                   class="group rounded-2xl bg-white border border-stone-200/80 overflow-hidden hover:border-[#B85D3B]/50 hover:shadow-lg transition-all duration-300">
                    <div class="aspect-square bg-[#F2EDE4] overflow-hidden">
                        <img src="{{ $category->image_url ?? asset('images/placeholder-product.svg') }}"
                             alt="{{ $category->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-3.5 text-center">
                        <h3 class="text-sm font-semibold text-[#161513] group-hover:text-[#B85D3B] transition truncate">{{ $category->name }}</h3>
                        <p class="text-xs text-stone-500 mt-0.5">{{ $category->products_count }} {{ Str::plural('piece', $category->products_count) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Collection --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Signature Edit</p>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#161513] mt-1">Featured Objects</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-[#161513] hover:text-[#B85D3B] inline-flex items-center gap-1.5 transition">
                View Full Catalog
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" :wishlistIds="$wishlistProductIds ?? []" :currencySymbol="$currencySymbol ?? '$'" />
            @endforeach
        </div>
    </section>

    {{-- Editorial Feature Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
        <div class="rounded-3xl bg-[#2F5D50] text-white p-8 sm:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center overflow-hidden relative">
            <div class="lg:col-span-7 relative z-10">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">Responsible Materials</span>
                <h2 class="font-serif text-3xl sm:text-5xl font-semibold mt-3 leading-tight">
                    Designed in small runs.<br>Built for decades of daily use.
                </h2>
                <p class="mt-4 text-emerald-50/85 max-w-xl leading-relaxed">
                    {{ $siteSettings['about_story'] ?? 'Every garment, leather good, and lighting fixture is produced with traceable natural materials and timeless silhouettes.' }}
                </p>
                <div class="mt-7 flex flex-wrap gap-4">
                    <a href="{{ route('about') }}" class="px-6 py-3 rounded-full bg-white text-[#161513] text-sm font-semibold hover:bg-[#FAF8F5] transition">Read Our Story</a>
                    <a href="{{ route('shop.index', ['sort' => 'bestselling']) }}" class="px-6 py-3 rounded-full border border-white/30 text-white text-sm font-medium hover:bg-white/10 transition">Shop Best Sellers</a>
                </div>
            </div>
            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs p-5 border border-white/15">
                    <p class="font-serif text-4xl font-semibold">100%</p>
                    <p class="text-xs text-emerald-100 mt-1">Traceable natural wool, linen & full-grain hides</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs p-5 border border-white/15">
                    <p class="font-serif text-4xl font-semibold">24h</p>
                    <p class="text-xs text-emerald-100 mt-1">Studio quality inspection & fast dispatch</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs p-5 border border-white/15">
                    <p class="font-serif text-4xl font-semibold">4.9★</p>
                    <p class="text-xs text-emerald-100 mt-1">Average client satisfaction across collections</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs p-5 border border-white/15">
                    <p class="font-serif text-4xl font-semibold">30d</p>
                    <p class="text-xs text-emerald-100 mt-1">Complimentary exchanges & returns</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Best Sellers --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Most Coveted</p>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#161513] mt-1">Client Favorites</h2>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'bestselling']) }}" class="text-sm font-semibold text-[#161513] hover:text-[#B85D3B] inline-flex items-center gap-1.5 transition">
                Shop Best Sellers
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $product)
                <x-product-card :product="$product" :wishlistIds="$wishlistProductIds ?? []" :currencySymbol="$currencySymbol ?? '$'" />
            @endforeach
        </div>
    </section>
@endsection
